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
        if (!Schema::hasColumn('parcelhub', 'hub_id')) {
            Schema::table('parcelhub', function (Blueprint $table) {
                $table->unsignedBigInteger('hub_id')->nullable()->after('id');
                // If you want to enforce foreign key:
                // $table->foreign('hub_id')->references('id')->on('hubs')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('parcelhub', 'hub_id')) {
            Schema::table('parcelhub', function (Blueprint $table) {
                // If you added a foreign key, drop it first:
                // $table->dropForeign(['hub_id']);
                $table->dropColumn('hub_id');
            });
        }
    }
};
