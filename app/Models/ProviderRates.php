<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProviderRates extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'provider_rates';
    protected $primaryKey = 'id_provider_rate';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'provider_rate_product',
        'provider_rate_delivery',
        'provider_rate_attendance',
        'id_provider',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */

    protected $casts = [
        'provider_rate_product' => 'integer',
        'provider_rate_delivery' => 'integer',
        'provider_rate_attendance' => 'integer',
        'id_provider' => 'integer',
        'created_by' => 'integer',
    ];
}
