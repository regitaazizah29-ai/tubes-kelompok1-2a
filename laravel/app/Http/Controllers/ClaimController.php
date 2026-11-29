<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodSurplus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClaimController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Claim::with(['foodSurplus.merchant', 'recipient.user', 'distribution'])->latest();

        if ($user->role === 'recipient') {
            $recipientId = $user->recipient?->id ?? 0;
            $query->where('recipient_id', $recipientId);
        } elseif ($user->role === 'merchant') {
            $merchantId = $user->merchant?->id ?? 0;
            $query->whereHas('foodSurplus', fn($q) => $q->where('merchant_id', $merchantId));
        }

        $claims = $query->get();
        return view('claims.index', compact('claims'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'recipient', 403);

        $recipient = auth()->user()->recipient;
        if (!$recipient) {
            return redirect()->route('recipients.create')
                ->withErrors(['recipient' => 'Lengkapi profil lembaga penerima terlebih dahulu sebelum mengklaim.']);
        }

        if (!$recipient->is_verified) {
            return back()->withErrors(['recipient' => 'Akun lembaga penerima Anda belum diverifikasi Admin.']);
        }

        $validated = $request->validate([
            'food_surplus_id' => 'required|exists:food_surpluses,id',
            'claimed_portions' => 'required|integer|min:1|max:' . $recipient->beneficiary_count,
        ], [
            'claimed_portions.max' => 'Jumlah klaim maksimal sesuai kapasitas warga binaan lembaga Anda (' . $recipient->beneficiary_count . ' porsi).',
        ]);

        return DB::transaction(function () use ($validated, $recipient) {
            $surplus = FoodSurplus::lockForUpdate()->findOrFail($validated['food_surplus_id']);

            if ($surplus->expired_at->isPast() || $surplus->remaining_portions < $validated['claimed_portions']) {
                return back()->withErrors([
                    'claimed_portions' => 'Kuota makanan tidak mencukupi atau sudah melewati batas waktu konsumsi.'
                ]);
            }

            $surplus->decrement('remaining_portions', $validated['claimed_portions']);

            Claim::create([
                'food_surplus_id' => $surplus->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => $validated['claimed_portions'],
                'pickup_code' => 'FS-' . strtoupper(Str::random(6)),
                'status' => 'pending',
            ]);

            return redirect()->route('claims.index')
                ->with('success', 'Klaim kuota berhasil dibuat. Tunjukkan kode pickup saat pengambilan.');
        });
    }

    public function cancel(Claim $claim)
    {
        abort_if($claim->status !== 'pending', 400);

        DB::transaction(function () use ($claim) {
            $claim->foodSurplus()->increment('remaining_portions', $claim->claimed_portions);
            $claim->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Klaim dibatalkan dan kuota porsi telah dikembalikan ke katalog.');
    }
}