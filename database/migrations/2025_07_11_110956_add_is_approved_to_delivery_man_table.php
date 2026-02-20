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
        Schema::table('delivery_man', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('hub_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_man', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
