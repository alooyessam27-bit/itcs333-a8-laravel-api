<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Notebook',
            'price' => 3.5,
            'stock' => 10
        ]);

        Item::create([
            'name' => 'Pen',
            'price' => 1,
            'stock' => 20
        ]);

        Item::create([
            'name' => 'Pencil',
            'price' => 0.5,
            'stock' => 30
        ]);

        Item::create([
            'name' => 'Eraser',
            'price' => 0.75,
            'stock' => 15
        ]);

        Item::create([
            'name' => 'Ruler',
            'price' => 2,
            'stock' => 10
        ]);
    }
}