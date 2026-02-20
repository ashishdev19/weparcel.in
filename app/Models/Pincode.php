<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pincode extends Model
{
    use HasFactory;

    protected $fillable = ['pincode', 'zone', 'circle_name', 'city', 'city_code', 'post_office_name'];

    protected $casts = [
        'pincode' => 'integer',
    ];
}
