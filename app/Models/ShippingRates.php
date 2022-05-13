<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingRates extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'shipping_rates';
    protected $primaryKey = 'id_shipping_rate';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'shipping_rate_time',
        'shipping_rate_attendance',
        'id_shipping',
        'created_at',
        'updated_at',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */

    protected $casts = [

        'shipping_rate_time' => 'integer',
        'shipping_rate_attendance' => 'integer',
        'id_shipping' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'created_by' => 'integer',
    ];
}
