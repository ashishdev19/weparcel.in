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
        Schema::table('hubs', function (Blueprint $table) {
            if (!Schema::hasColumn('hubs', 'company_name')) {
                $table->string('company_name')->nullable();
            }
            if (!Schema::hasColumn('hubs', 'owner_name')) {
                $table->string('owner_name')->nullable();
            }
            if (!Schema::hasColumn('hubs', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('hubs', 'photo')) {
                $table->string('photo')->nullable();
            }
            if (!Schema::hasColumn('hubs', 'gst_no')) {
                $table->string('gst_no')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hubs', function (Blueprint $table) {
            $table->dropColumn(['company_name', 'owner_name', 'email', 'photo', 'gst_no']);
        });
    }
};
