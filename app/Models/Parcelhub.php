<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Backend\Hub;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\Packaging;
use Milon\Barcode\DNS1D;

class Parcelhub extends Model
{
    use HasFactory;

    protected $table = 'parcelhub';

    protected $fillable = [
        'hub_id',
        'sender_name',
        'sender_phone',
        'sender_pincode',
        'sender_city',
        'sender_city_code',
        'sender_address',
        'receiver_name',
        'receiver_phone',
        'receiver_pincode',
        'receiver_city',
        'receiver_city_code',
        'receiver_address',
        'invoice_no',
        'category_id',
        'weight',
        'length',
        'breadth',
        'height',
        'delivery_charge',
        'fragile_liquid',
        'priority_id',
        'packaging_id',
        'parcel_payment_method',
        'cash_collection',
        'note',
        'charge_details',
        'status',
        'tracking_id',
    ];

    protected $casts = [
        'fragile_liquid' => 'boolean',
        'delivery_charge' => 'decimal:2',
        'cash_collection' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'breadth' => 'decimal:2',
        'height' => 'decimal:2',
        'charge_details' => 'array',
    ];

    /**
     * Get the hub that owns the parcel.
     */
    public function hub()
    {
        return $this->belongsTo(Hub::class, 'hub_id');
    }

    /**
     * Get the delivery category for the parcel.
     */
    public function category()
    {
        return $this->belongsTo(Deliverycategory::class, 'category_id');
    }

    /**
     * Get the packaging for the parcel.
     */
    public function packaging()
    {
        return $this->belongsTo(Packaging::class, 'packaging_id');
    }

    /**
     * Boot method to set tracking ID before creating
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($parcelhub) {
            if (!$parcelhub->tracking_id) {
                $parcelhub->tracking_id = generateGlobalTrackingId();
            }
        });
    }

    /**
     * Get priority name
     */
    public function getPriorityNameAttribute()
    {
        return $this->priority_id == 1 ? 'Normal' : 'Urgent';
    }

    /**
     * Get payment method name
     */
    public function getPaymentMethodNameAttribute()
    {
        return $this->parcel_payment_method == 'cod' ? 'COD' : 'Prepaid';
    }

    /**
     * Get status name
     */
    public function getStatusNameAttribute()
    {
        $statuses = [
            \App\Enums\ParcelStatus::PENDING => 'Pending',
            \App\Enums\ParcelStatus::PICKUP_ASSIGN => 'Pickup Assign',
            \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE => 'Pickup Re-Schedule',
            \App\Enums\ParcelStatus::RECEIVED_BY_PICKUP_MAN => 'Received By Pickup Man',
            \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE => 'Received Warehouse',
            \App\Enums\ParcelStatus::TRANSFER_TO_HUB => 'Transfer to hub',
            \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN => 'Delivery Man Assign',
            \App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE => 'Delivery Re-Schedule',
            \App\Enums\ParcelStatus::DELIVERED => 'Delivered',
            \App\Enums\ParcelStatus::DELIVER => 'Deliver',
            \App\Enums\ParcelStatus::RETURN_WAREHOUSE => 'Return Warehouse',
            \App\Enums\ParcelStatus::ASSIGN_MERCHANT => 'Assign Merchant',
            \App\Enums\ParcelStatus::RETURNED_MERCHANT => 'Returned Merchant',
            \App\Enums\ParcelStatus::PICKUP_ASSIGN_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::RECEIVED_BY_PICKUP_MAN_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::RECEIVED_WAREHOUSE_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::DELIVERY_RE_SCHEDULE_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::RECEIVED_BY_HUB => 'Received by hub',
            \App\Enums\ParcelStatus::TRANSFER_TO_HUB_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::RECEIVED_BY_HUB_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::DELIVERED_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::PICKUP_RE_SCHEDULE_CANCEL => 'Parcel Cancelled',
            \App\Enums\ParcelStatus::RETURN_TO_COURIER => 'Return to Courier',
            \App\Enums\ParcelStatus::RETURN_TO_COURIER_CANCEL => 'Return Cancelled',
            \App\Enums\ParcelStatus::RETURN_ASSIGN_TO_MERCHANT => 'Return assign to merchant',
            \App\Enums\ParcelStatus::RETURN_MERCHANT_RE_SCHEDULE => 'Return assign to merchant Re-Schedule',
            \App\Enums\ParcelStatus::RETURN_MERCHANT_RE_SCHEDULE_CANCEL => 'Return Cancelled',
            \App\Enums\ParcelStatus::RETURN_ASSIGN_TO_MERCHANT_CANCEL => 'Return Cancelled',
            \App\Enums\ParcelStatus::RETURN_RECEIVED_BY_MERCHANT => 'Return received by merchant',
            \App\Enums\ParcelStatus::RETURN_RECEIVED_BY_MERCHANT_CANCEL => 'Return Cancelled',
            \App\Enums\ParcelStatus::PARTIAL_DELIVERED => 'Partial Delivered',
            \App\Enums\ParcelStatus::PARTIAL_DELIVERED_CANCEL => 'Parcel Cancelled',
        ];

        return $statuses[$this->status] ?? 'Unknown';
    }

    /**
     * Scope for active parcels
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope for hub parcels
     */
    public function scopeForHub($query, $hub_id)
    {
        return $query->where('hub_id', $hub_id);
    }

    /**
     * Get barcode print attribute
     */
    public function getBarcodePrintAttribute()
    {
        return DNS1D::getBarcodeHTML($this->tracking_id, 'C128', 2, 25);
    }
}
