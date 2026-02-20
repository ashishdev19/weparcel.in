<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcelhub extends Model
{
    use HasFactory;

    protected $fillable = ['hub_id', 'user_id', 'parcel_name'];

    public function hub()
    {
        return $this->belongsTo(Hub::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
