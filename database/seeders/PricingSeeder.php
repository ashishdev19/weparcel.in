<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pricing;
use Maatwebsite\Excel\Facades\Excel;

class PricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Pricings
        Excel::import(new class implements \Maatwebsite\Excel\Concerns\ToModel {
            public function model(array $row)
            {
                return new Pricing([
                    'weight' => (float) $row[0],
                    'a_min' => (float) $row[1],
                    'a_max' => (float) $row[2],
                    'b_min' => (float) $row[3],
                    'b_max' => (float) $row[4],
                    'c_min' => (float) $row[5],
                    'c_max' => (float) $row[6],
                    'd_min' => (float) $row[7],
                    'd_max' => (float) $row[8],
                    'e_min' => (float) $row[9],
                    'e_max' => (float) $row[10],
                    'cod_min' => (float) $row[11],
                    'cod_max' => (float) $row[12],
                ]);
            }
        }, public_path('pricing.xlsx'));//
    }
}
