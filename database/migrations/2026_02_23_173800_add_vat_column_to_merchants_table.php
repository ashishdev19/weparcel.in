<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('merchants', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('merchants', 'vat')) {
                $table->decimal('vat', 16, 2)->default(0)->after('wallet_balance')->comment('GST/VAT Percentage');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('merchants', function (Blueprint $table) {
            if (Schema::hasColumn('merchants', 'vat')) {
                $table->dropColumn('vat');
            }
        });
    }
};
