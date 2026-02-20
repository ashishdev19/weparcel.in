<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('parcelhub', function (Blueprint $table) {
        if (!Schema::hasColumn('parcelhub', 'sender_name')) {
            $table->string('sender_name')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'sender_phone')) {
            $table->string('sender_phone')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'sender_pincode')) {
            $table->string('sender_pincode')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'sender_city')) {
            $table->string('sender_city')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'sender_address')) {
            $table->text('sender_address')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'receiver_name')) {
            $table->string('receiver_name')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'receiver_phone')) {
            $table->string('receiver_phone')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'receiver_pincode')) {
            $table->string('receiver_pincode')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'receiver_city')) {
            $table->string('receiver_city')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'receiver_address')) {
            $table->text('receiver_address')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'invoice_no')) {
            $table->string('invoice_no')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'category_id')) {
            $table->unsignedBigInteger('category_id')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'weight')) {
            $table->decimal('weight', 8, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'length')) {
            $table->decimal('length', 8, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'breadth')) {
            $table->decimal('breadth', 8, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'height')) {
            $table->decimal('height', 8, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'delivery_charge')) {
            $table->decimal('delivery_charge', 10, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'fragile_liquid')) {
            $table->boolean('fragile_liquid')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'priority_id')) {
            $table->tinyInteger('priority_id')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'packaging_id')) {
            $table->string('packaging_id')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'parcel_payment_method')) {
            $table->string('parcel_payment_method')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'cash_collection')) {
            $table->decimal('cash_collection', 10, 2)->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'note')) {
            $table->text('note')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'charge_details')) {
            $table->json('charge_details')->nullable();
        }
        if (!Schema::hasColumn('parcelhub', 'status')) {
            $table->tinyInteger('status')->nullable();
        }
        // $table->string('tracking_id')->nullable();
    });
}

    public function down()
    {
        Schema::table('parcelhub', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('parcelhub', 'sender_name')) {
                $columnsToDrop[] = 'sender_name';
            }
            if (Schema::hasColumn('parcelhub', 'sender_phone')) {
                $columnsToDrop[] = 'sender_phone';
            }
            if (Schema::hasColumn('parcelhub', 'sender_pincode')) {
                $columnsToDrop[] = 'sender_pincode';
            }
            if (Schema::hasColumn('parcelhub', 'sender_city')) {
                $columnsToDrop[] = 'sender_city';
            }
            if (Schema::hasColumn('parcelhub', 'sender_address')) {
                $columnsToDrop[] = 'sender_address';
            }
            if (Schema::hasColumn('parcelhub', 'receiver_name')) {
                $columnsToDrop[] = 'receiver_name';
            }
            if (Schema::hasColumn('parcelhub', 'receiver_phone')) {
                $columnsToDrop[] = 'receiver_phone';
            }
            if (Schema::hasColumn('parcelhub', 'receiver_pincode')) {
                $columnsToDrop[] = 'receiver_pincode';
            }
            if (Schema::hasColumn('parcelhub', 'receiver_city')) {
                $columnsToDrop[] = 'receiver_city';
            }
            if (Schema::hasColumn('parcelhub', 'receiver_address')) {
                $columnsToDrop[] = 'receiver_address';
            }
            if (Schema::hasColumn('parcelhub', 'invoice_no')) {
                $columnsToDrop[] = 'invoice_no';
            }
            if (Schema::hasColumn('parcelhub', 'category_id')) {
                $columnsToDrop[] = 'category_id';
            }
            if (Schema::hasColumn('parcelhub', 'weight')) {
                $columnsToDrop[] = 'weight';
            }
            if (Schema::hasColumn('parcelhub', 'length')) {
                $columnsToDrop[] = 'length';
            }
            if (Schema::hasColumn('parcelhub', 'breadth')) {
                $columnsToDrop[] = 'breadth';
            }
            if (Schema::hasColumn('parcelhub', 'height')) {
                $columnsToDrop[] = 'height';
            }
            if (Schema::hasColumn('parcelhub', 'delivery_charge')) {
                $columnsToDrop[] = 'delivery_charge';
            }
            if (Schema::hasColumn('parcelhub', 'fragile_liquid')) {
                $columnsToDrop[] = 'fragile_liquid';
            }
            if (Schema::hasColumn('parcelhub', 'priority_id')) {
                $columnsToDrop[] = 'priority_id';
            }
            if (Schema::hasColumn('parcelhub', 'packaging_id')) {
                $columnsToDrop[] = 'packaging_id';
            }
            if (Schema::hasColumn('parcelhub', 'parcel_payment_method')) {
                $columnsToDrop[] = 'parcel_payment_method';
            }
            if (Schema::hasColumn('parcelhub', 'cash_collection')) {
                $columnsToDrop[] = 'cash_collection';
            }
            if (Schema::hasColumn('parcelhub', 'note')) {
                $columnsToDrop[] = 'note';
            }
            if (Schema::hasColumn('parcelhub', 'charge_details')) {
                $columnsToDrop[] = 'charge_details';
            }
            if (Schema::hasColumn('parcelhub', 'status')) {
                $columnsToDrop[] = 'status';
            }
            if (Schema::hasColumn('parcelhub', 'tracking_id')) {
                $columnsToDrop[] = 'tracking_id';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
