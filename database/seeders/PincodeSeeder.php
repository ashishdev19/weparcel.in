<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pincode;
use Maatwebsite\Excel\Facades\Excel;
class PincodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Pincodes
        Excel::import(new class implements \Maatwebsite\Excel\Concerns\ToModel {
            public function model(array $row)
            {
                return new Pincode([
                    'pincode' => (int) $row[5], // PinCode
                    'zone' => trim($row[0]), // Zones
                    'circle_name' => trim($row[1]), // Circle Name
                    'city' => trim($row[2]), // City
                    'city_code' => trim($row[3]), // City Code
                    'post_office_name' => trim($row[4]), // Post Office Name
                ]);
            }
        }, public_path('pincode.xlsx'));
    }
}
