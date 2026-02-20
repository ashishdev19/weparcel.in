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
        Schema::create('pricings', function (Blueprint $table) {
            $table->id();
            $table->decimal('weight', 8, 2);
            $table->decimal('a_min', 10, 2);
            $table->decimal('a_max', 10, 2);
            $table->decimal('b_min', 10, 2);
            $table->decimal('b_max', 10, 2);
            $table->decimal('c_min', 10, 2);
            $table->decimal('c_max', 10, 2);
            $table->decimal('d_min', 10, 2);
            $table->decimal('d_max', 10, 2);
            $table->decimal('e_min', 10, 2);
            $table->decimal('e_max', 10, 2);
            $table->decimal('cod_min', 10, 2);
            $table->decimal('cod_max', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
