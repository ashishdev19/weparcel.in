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
        Schema::create('parcelhub', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hub_id');
            $table->string('sender_name');
            $table->string('sender_phone', 10);
            $table->string('sender_pincode', 6);
            $table->string('sender_city');
            $table->text('sender_address');
            $table->string('receiver_name');
            $table->string('receiver_phone', 10);
            $table->string('receiver_pincode', 6);
            $table->string('receiver_city');
            $table->text('receiver_address');
            $table->string('invoice_no')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->decimal('weight', 8, 2);
            $table->decimal('length', 8, 2);
            $table->decimal('breadth', 8, 2);
            $table->decimal('height', 8, 2);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->boolean('fragile_liquid')->default(false);
            $table->tinyInteger('priority_id')->default(1); // 1 = Normal, 2 = Urgent
            $table->string('packaging_id')->nullable();
            $table->enum('parcel_payment_method', ['cod', 'prepaid'])->default('prepaid');
            $table->decimal('cash_collection', 10, 2)->nullable();
            $table->text('note')->nullable();
            $table->json('charge_details')->nullable();
            $table->string('tracking_id')->unique()->nullable();
            $table->tinyInteger('status')->default(1); // 1 = Active, 0 = Inactive
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('hub_id')->references('id')->on('hubs')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('deliverycategories')->onDelete('cascade');

            // Indexes
            $table->index(['hub_id', 'status']);
            $table->index('tracking_id');
            $table->index('invoice_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcelhub');
    }
};
