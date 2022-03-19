<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipping_rates extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'sys_shipping_rates';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'shipping_rate_time',
        'shipping_rate_attendance'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */

    protected $casts = [

        'shipping_rate_time' => 'integer',
        'shipping_rate_attendance' => 'integer',
        
    ];
}
