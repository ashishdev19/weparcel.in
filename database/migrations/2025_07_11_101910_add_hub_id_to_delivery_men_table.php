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
            $table->unsignedBigInteger('hub_id')->nullable()->after('id');
            // Uncomment if you want a foreign key constraint:
            // $table->foreign('hub_id')->references('id')->on('hubs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_man', function (Blueprint $table) {
            // Uncomment if you added a foreign key constraint:
            // $table->dropForeign(['hub_id']);
            $table->dropColumn('hub_id');
        });
    }
};
