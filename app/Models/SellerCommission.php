<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SellerCommission extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_seller_commission';

    protected $primaryKey = 'id_seller_commission';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_id',
        'seller_id',
        'product_id',
        'value',
        'percent',
        'venciment_date',
        'paid',
        'created_at',
        'updated_at',
        'quotation_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_id' => 'integer',
        'seller_id' => 'integer',
        'product_id' => 'integer',
        'value' => 'float',
        'percent' => 'float',
        'venciment_date' => 'datetime',
        'paid' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'quotation_type' => 'integer',
    ];
}
