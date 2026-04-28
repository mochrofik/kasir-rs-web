<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Services\RSApiService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $apiService = app(RSApiService::class);
        $insurances = $apiService->getInsurance();
        $procedures = $apiService->getProcedures();
        

        if (empty($insurances) || empty($procedures)) {
            $this->command->error('Gagal mengambil data dari API. Menggunakan data mock.');
            $insuranceIds = ['1', '2', '3'];
            $procedurePool = [
                ['id' => 'P1', 'name' => 'Konsultasi Dokter Umum'],
                ['id' => 'P2', 'name' => 'Cek Darah Lengkap'],
                ['id' => 'P3', 'name' => 'Rontgen Thorax'],
            ];
        } else {
            $insuranceIds = array_column($insurances, 'id');
            $procedurePool = $procedures;
        }

        // Generate data for 2025 (10 items)
        $this->createInvoicesForYear(2025, 10, $insuranceIds, $procedurePool,  $apiService );

        // Generate data for 2026 (20 items)
        $this->createInvoicesForYear(2026, 20, $insuranceIds, $procedurePool,  $apiService );

        // Generate data for yesterday (5 items)
        $this->createInvoicesForSpecificDate(Carbon::now()->subDay(), 5, $insuranceIds, $procedurePool, $apiService);

        // Generate data for today (5 items)
        $this->createInvoicesForSpecificDate(Carbon::now(), 5, $insuranceIds, $procedurePool, $apiService);
    }

    private function createInvoicesForYear($year, $count, $insuranceIds, $procedurePool,  $apiService )
    {
        for ($i = 0; $i < $count; $i++) {
            $date = Carbon::create($year, rand(1, 4), rand(1, 28), rand(8, 20), rand(0, 59));
            
            $invoice = Invoice::factory()->create([
                'insurance_id' => collect($insuranceIds)->random(),
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // Add 1-5 random procedures
            $detailCount = rand(1, 5);
            $subtotal = 0;

            for ($j = 0; $j < $detailCount; $j++) {
                $proc = collect($procedurePool)->random();
                $price = rand(5, 150) * 10000;

                $dataPrice = $apiService->getProceduresPrice($proc['id']);

                $priceIds = array_column($dataPrice, 'id');
                
                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'procedure_id' => $proc['id'],
                    'procedure_name' => $proc['name'],
                    'procedure_price_id' => collect($priceIds)->random(),
                    'price' => $price,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                $subtotal += $price;
            }

         
            $invoice->update([
                'total_before_discount' => $subtotal,
                'discount_amount' => 0,
                'total_after_discount' => $subtotal,
            ]);
        }
    }

    private function createInvoicesForSpecificDate($baseDate, $count, $insuranceIds, $procedurePool, $apiService)
    {
        for ($i = 0; $i < $count; $i++) {
            // Random time for the specific date
            $date = $baseDate->copy()->setTime(rand(8, 20), rand(0, 59));
            
            $invoice = Invoice::factory()->create([
                'insurance_id' => collect($insuranceIds)->random(),
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            $detailCount = rand(1, 5);
            $subtotal = 0;

            for ($j = 0; $j < $detailCount; $j++) {
                $proc = collect($procedurePool)->random();
                $price = rand(5, 150) * 10000;
                

                  $dataPrice = $apiService->getProceduresPrice($proc['id']);

                $priceIds = array_column($dataPrice, 'id');


                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'procedure_id' => $proc['id'],
                    'procedure_name' => $proc['name'],
                    'procedure_price_id' => collect($priceIds)->random(),
                    'price' => $price,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                $subtotal += $price;
            }

            $invoice->update([
                'total_before_discount' => $subtotal,
                'discount_amount' => 0,
                'total_after_discount' => $subtotal,
            ]);
        }
    }
}
