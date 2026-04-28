<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'invoice_number' => 'INV/' . now()->format('Ymd') . '/' . strtoupper($this->faker->unique()->bothify('??###')),
            'patient_name' => $this->faker->name(),
            'user_id' => User::first()?->id ?? User::factory(),
            'insurance_id' => $this->faker->randomElement(['1', '2', '3', '4', null]),
            'voucher_id' => null,
            'voucher_name' => null,
            'total_before_discount' => 0,
            'discount_amount' => 0,
            'total_after_discount' => 0,
            'status' => $this->faker->randomElement(['pending', 'paid', 'cancelled']),
        ];
    }
}
