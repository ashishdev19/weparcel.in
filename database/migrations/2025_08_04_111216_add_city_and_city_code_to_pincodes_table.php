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
        Schema::table('pincodes', function (Blueprint $table) {
            if (!Schema::hasColumn('pincodes', 'city')) {
                $table->string('city')->nullable()->after('circle_name');
            }
            if (!Schema::hasColumn('pincodes', 'city_code')) {
                $table->string('city_code')->nullable()->after('city');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pincodes', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('pincodes', 'city')) {
                $columnsToDrop[] = 'city';
            }
            if (Schema::hasColumn('pincodes', 'city_code')) {
                $columnsToDrop[] = 'city_code';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
