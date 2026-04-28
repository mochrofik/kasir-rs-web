<?php

namespace Database\Factories;

use App\Models\InvoiceDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceDetailFactory extends Factory
{
    protected $model = InvoiceDetail::class;

    public function definition(): array
    {
        return [
            'procedure_id' => $this->faker->bothify('PROC-####'),
            'procedure_name' => $this->faker->words(3, true),
            'procedure_price_id' => $this->faker->bothify('PRICE-####'),
            'price' => $this->faker->numberBetween(5, 200) * 10000,
        ];
    }
}
