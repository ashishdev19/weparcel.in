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
        Schema::table('parcels', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('parcels', 'product_name')) {
                $table->string('product_name')->after('merchant_shop_id')->nullable();
            }
            if (!Schema::hasColumn('parcels', 'length')) {
                $table->decimal('length', 8, 2)->after('weight')->nullable();
            }
            if (!Schema::hasColumn('parcels', 'breadth')) {
                $table->decimal('breadth', 8, 2)->after('length')->nullable();
            }
            if (!Schema::hasColumn('parcels', 'height')) {
                $table->decimal('height', 8, 2)->after('breadth')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parcels', function (Blueprint $table) {
            $table->dropColumn(['product_name', 'length', 'breadth', 'height']);
        });
    }
};
