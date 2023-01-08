<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sales extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_sales';

    protected $primaryKey = 'id_sale';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_code',
        'sale_date',
        'sale_validation_date',
        'sale_financial_regime',
        'sale_delivery_method',
        'sale_delivery_time',
        'sale_delivery_price',
        'sale_payment_terms',
        'sale_payment_method',
        'sale_payment_discount',
        'sale_status',
        'sale_shipping_code',
        'id_quotation',
        'id_client',
        'id_seller',
        'id_shipping',
        'created_at',
        'updated_at',
        'sale_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_code' => 'string',
        'sale_date' => 'datetime',
        'sale_validation_date' => 'datetime',
        'sale_financial_regime' => 'integer',
        'sale_delivery_method' => 'integer',
        'sale_delivery_time' => 'integer',
        'sale_delivery_price' => 'float',
        'sale_payment_terms' => 'string',
        'sale_payment_method' => 'integer',
        'sale_payment_discount' => 'float',
        'sale_shipping_code' => 'string',
        'sale_status' => 'string',
        'id_client' => 'integer',
        'id_seller' => 'integer',
        'id_quotation' => 'integer',
        'id_shipping' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'sale_type' => 'integer',
    ];


    public function saleProducts(){
        return $this->belongsToMany(Products::class, 'sys_sale_products', 'id_sale', 'id_product');
    }

    public function checks(){
        return $this->hasMany(Checks::class, 'id_sale', 'id_sale');
    }
}
