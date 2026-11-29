<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\FoodSurplus;
use App\Models\Recipient;
use Illuminate\Database\Seeder;

class ClaimSeeder extends Seeder
{
    public function run(): void
    {
        $recipient = Recipient::first();
        $surplus = FoodSurplus::first();

        if ($recipient && $surplus) {
            // Klaim 1: sudah selesai terdistribusi (untuk sampel laporan CSR)
            Claim::create([
                'food_surplus_id' => $surplus->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => 8,
                'pickup_code' => 'FS-DONE01',
                'status' => 'completed',
            ]);

            // Klaim 2: masih menunggu pengambilan
            Claim::create([
                'food_surplus_id' => $surplus->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => 5,
                'pickup_code' => 'FS-PEND02',
                'status' => 'pending',
            ]);
        }
    }
}