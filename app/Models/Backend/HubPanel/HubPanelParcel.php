<?php

namespace App\Models\Backend\HubPanel;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HubPanelParcel extends Model
{
    use HasFactory;

    protected $table = 'hub_panel_parcels';

    protected $fillable = [
        'hub_id',
        'sender_name',
        'pickup_phone',
        'pickup_address',
        'pickup_pincode',
        'pickup_city',
        'invoice_no',
        'category_id',
        'weight',
        'delivery_charge',
        'fragile_liquid',
        'priority_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_pincode',
        'customer_city',
        'packaging_id',
        'parcel_payment_method',
        'cash_collection',
        'note',
        'charge_details',
    ];

    public function hub() {
        return $this->belongsTo(\App\Models\Backend\Hub::class, 'hub_id');
    }
    public function category() {
        return $this->belongsTo(\App\Models\Backend\Deliverycategory::class, 'category_id');
    }
} 