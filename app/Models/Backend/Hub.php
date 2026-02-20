<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Hub extends Model
{
    use HasFactory, LogsActivity;
    protected $fillable = [
        'user_id',
        'company_name', 'phone', 'owner_name', 'email', 'photo', 'gst_no', 'address',
        'hub_lat', 'hub_long', 'current_balance', 'status'
    ];

    /**
    * Activity Log
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->useLogName('Hub')
        ->logOnly(['company_name', 'phone', 'address'])
        ->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    public function getMyStatusAttribute()
    {
        return trans('status.' . $this->status);
    }

    public function parcels(){
        return $this->hasMany(Parcel::class,'hub_id','id');
    }
}
