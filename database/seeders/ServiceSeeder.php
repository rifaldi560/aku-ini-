<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create laundry services
        Service::create([
            'name' => 'Cuci Kering',
            'unit' => 'kg',
            'price_per_unit' => 5000.00,
        ]);

        Service::create([
            'name' => 'Cuci Setrika',
            'unit' => 'kg',
            'price_per_unit' => 7000.00,
        ]);

        Service::create([
            'name' => 'Setrika Saja',
            'unit' => 'kg',
            'price_per_unit' => 4000.00,
        ]);

        Service::create([
            'name' => 'Cuci Sepatu',
            'unit' => 'pcs',
            'price_per_unit' => 15000.00,
        ]);

        Service::create([
            'name' => 'Cuci Topi',
            'unit' => 'pcs',
            'price_per_unit' => 8000.00,
        ]);

        Service::create([
            'name' => 'Cuci Boneka',
            'unit' => 'pcs',
            'price_per_unit' => 20000.00,
        ]);
    }
}
