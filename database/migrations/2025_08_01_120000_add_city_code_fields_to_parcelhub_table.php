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
        Schema::table('parcelhub', function (Blueprint $table) {
            $table->string('sender_city_code', 10)->nullable()->after('sender_city');
            $table->string('receiver_city_code', 10)->nullable()->after('receiver_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parcelhub', function (Blueprint $table) {
            $table->dropColumn(['sender_city_code', 'receiver_city_code']);
        });
    }
}; 