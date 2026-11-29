@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Daftar Transaksi Klaim Kuota</h4>
        <small class="text-muted">Tunjukkan kode pickup kepada mitra restoran untuk proses serah terima</small>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Pickup</th>
                    <th>Makanan & Mitra</th>
                    <th>Lembaga Penerima</th>
                    <th>Jumlah Klaim</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($claims as $claim)
                <tr>
                    <td><span class="badge bg-dark fs-6 font-monospace">{{ $claim->pickup_code }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $claim->foodSurplus->title }}</div>
                        <small class="text-muted">{{ $claim->foodSurplus->merchant->business_name }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $claim->recipient->organization_name }}</div>
                        <small class="text-muted">PIC: {{ $claim->recipient->user->name }} ({{ $claim->recipient->user->phone }})</small>
                    </td>
                    <td>
                        <strong>{{ $claim->claimed_portions }} Porsi</strong><br>
                        <small class="text-muted">({{ round(($claim->claimed_portions * $claim->foodSurplus->weight_per_portion)/1000, 2) }} Kg)</small>
                    </td>
                    <td>
                        @if($claim->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu Diambil</span>
                        @elseif($claim->status === 'completed')
                            <span class="badge bg-success">Sudah Disalurkan</span>
                        @else
                            <span class="badge bg-secondary">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        @if($claim->status === 'pending')
                            <a href="{{ route('distributions.create', ['claim_id' => $claim->id]) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-camera"></i> Catat Serah Terima
                            </a>
                            <form action="{{ route('claims.cancel', $claim) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Batalkan klaim ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Batal</button>
                            </form>
                        @elseif($claim->distribution)
                            <a href="{{ route('distributions.index') }}" class="btn btn-outline-primary btn-sm">
                                Lihat Bukti Distribusi
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi klaim makanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection