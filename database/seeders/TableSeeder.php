<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        Table::create(['number' => 1, 'seats' => 2, 'location' => 'У окна']);
        Table::create(['number' => 2, 'seats' => 4, 'location' => 'В зале']);
        Table::create(['number' => 3, 'seats' => 6, 'location' => 'В зале']);
        Table::create(['number' => 4, 'seats' => 2, 'location' => 'У окна']);
    }
}