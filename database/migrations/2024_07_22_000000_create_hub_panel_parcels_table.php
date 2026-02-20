<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hub_panel_parcels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hub_id');
            $table->string('sender_name')->nullable();
            $table->string('pickup_phone');
            $table->string('pickup_address');
            $table->string('invoice_no')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->decimal('weight', 8, 2);
            $table->decimal('delivery_charge', 10, 2)->nullable();
            $table->boolean('fragile_liquid')->default(false);
            $table->unsignedBigInteger('priority_id')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_address');
            $table->string('packaging_id')->nullable();
            $table->string('parcel_payment_method');
            $table->decimal('cash_collection', 10, 2)->nullable();
            $table->text('note')->nullable();
            $table->json('charge_details')->nullable();
            $table->timestamps();

            $table->foreign('hub_id')->references('id')->on('hubs')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('deliverycategories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('hub_panel_parcels');
    }
}; 