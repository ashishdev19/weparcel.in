<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'weight',
        'a_min', 'a_max',
        'b_min', 'b_max',
        'c_min', 'c_max',
        'd_min', 'd_max',
        'e_min', 'e_max',
        'cod_min', 'cod_max',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'a_min' => 'decimal:2',
        'a_max' => 'decimal:2',
        'b_min' => 'decimal:2',
        'b_max' => 'decimal:2',
        'c_min' => 'decimal:2',
        'c_max' => 'decimal:2',
        'd_min' => 'decimal:2',
        'd_max' => 'decimal:2',
        'e_min' => 'decimal:2',
        'e_max' => 'decimal:2',
        'cod_min' => 'decimal:2',
        'cod_max' => 'decimal:2',
    ];
}
