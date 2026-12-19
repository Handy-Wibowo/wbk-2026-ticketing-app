<?php

namespace Database\Seeders;

use App\Models\TipePembayaran;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $paymentTypes = [
            'Transfer Bank',
            'E-Wallet',
            'Cash',
        ];

        foreach ($paymentTypes as $nama) {
            TipePembayaran::create(['nama' => $nama]);
        }
    }
}
