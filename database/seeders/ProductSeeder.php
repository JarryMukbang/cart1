<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create 6 phone-style products with names and random prices
        $phones = [
            'Aurelia X1',
            'Nimbus One Pro',
            'Orion Mini',
            'Vega Plus',
            'Atlas Pro Max',
            'Pulse Neo'
        ];

        foreach ($phones as $phone) {
            Product::create([
                'name' => $phone,
                'price' => rand(1999, 19999) / 100,
            ]);
        }
    }
}
