<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voucher;
use App\Services\RSApiService;
use Carbon\Carbon;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apiService = app(RSApiService::class);
        $insurances = $apiService->getInsurance();
        
        if (empty($insurances)) {
            $this->command->error('Gagal mengambil asuransi dari API. Pastikan API berjalan.');
            return;
        }

        $insuranceIds = array_column($insurances, 'id');
        
        $vouchers = [];
        $types = ['percentage', 'fixed'];

        for ($i = 1; $i <= 15; $i++) {
            $type = $types[array_rand($types)];
            $startDate = Carbon::now()->addDays(rand(-30, 30));
            $endDate = (clone $startDate)->addDays(rand(10, 60));
            
            $value = $type === 'percentage' ? rand(5, 50) : rand(1, 100) * 10000;
            $maxDiscount = $type === 'percentage' ? rand(10, 50) * 10000 : null;

            $vouchers[] = [
                'insurance_id' => $insuranceIds[array_rand($insuranceIds)],
                'name' => 'Voucher Diskon Spesial ' . $i,
                'type' => $type,
                'value' => $value,
                'max_discount' => $maxDiscount,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Voucher::insert($vouchers);

        $this->command->info('15 Voucher berhasil di-seed!');
    }
}
