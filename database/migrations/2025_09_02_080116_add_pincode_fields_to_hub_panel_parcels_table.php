<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('hub_panel_parcels', function (Blueprint $table) {
            $table->string('pickup_pincode', 6)->nullable()->after('pickup_address');
            $table->string('pickup_city')->nullable()->after('pickup_pincode');
            $table->string('customer_pincode', 6)->nullable()->after('customer_address');
            $table->string('customer_city')->nullable()->after('customer_pincode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hub_panel_parcels', function (Blueprint $table) {
            $table->dropColumn(['pickup_pincode', 'pickup_city', 'customer_pincode', 'customer_city']);
        });
    }
};
