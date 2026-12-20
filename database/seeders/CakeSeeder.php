<?php

namespace Database\Seeders;

use App\Models\Cake;
use Illuminate\Database\Seeder;

class CakeSeeder extends Seeder
{
    public function run(): void
    {
        $cakes = [
            [
                'name' => 'Red Velvet Slice',
                'flavor' => 'Cream Cheese & Cocoa',
                'price' => 35000,
            ],
            [
                'name' => 'Matcha Mille Crepe',
                'flavor' => 'Uji Matcha',
                'price' => 42000,
            ],
            [
                'name' => 'Classic Tiramisu',
                'flavor' => 'Espresso & Mascarpone',
                'price' => 45000,
            ],
            [
                'name' => 'Choco Lava Cake',
                'flavor' => 'Dark Chocolate',
                'price' => 30000,
            ],
            [
                'name' => 'Strawberry Shortcake',
                'flavor' => 'Vanilla & Fresh Strawberry',
                'price' => 38000,
            ],
        ];

        foreach ($cakes as $cake) {
            Cake::create($cake);
        }
    }
}
