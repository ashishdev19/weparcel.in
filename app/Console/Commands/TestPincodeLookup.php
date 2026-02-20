<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestPincodeLookup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-pincode-lookup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pincode = '110001';
        $this->info("Testing pincode lookup for: $pincode");
        
        try {
            $pincodeData = \App\Models\Pincode::where('pincode', $pincode)->first();
            
            if ($pincodeData) {
                $this->info("Raw data from database:");
                $this->info("Pincode: " . $pincodeData->pincode);
                $this->info("City: " . ($pincodeData->city ?: 'NULL'));
                $this->info("Post Office: " . ($pincodeData->post_office_name ?: 'NULL'));
                $this->info("Circle Name: " . ($pincodeData->circle_name ?: 'NULL'));
                $this->info("City Code: " . ($pincodeData->city_code ?: 'NULL'));
                
                // Priority: city first, then post_office_name, ignore circle_name
                $displayName = '';
                if ($pincodeData->city && trim($pincodeData->city) !== '') {
                    $displayName = trim($pincodeData->city);
                    $this->info("Using city: $displayName");
                } elseif ($pincodeData->post_office_name && trim($pincodeData->post_office_name) !== '') {
                    $displayName = trim($pincodeData->post_office_name);
                    $this->info("Using post_office_name: $displayName");
                } else {
                    $this->info("No valid city or post office found");
                }
                
                $this->info("Final Display Name: $displayName");
            } else {
                $this->error("Pincode not found in database");
            }
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
        }
    }
}
