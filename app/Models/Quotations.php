<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotations extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_quotations';

    protected $primaryKey = 'id_quotation';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'quotation_code',
        'quotation_date',
        'quotation_validation_date',
        'quotation_financial_regime',
        'quotation_delivery_method',
        'quotation_delivery_time',
        'quotation_delivery_price',
        'quotation_payment_terms',
        'quotation_payment_method',
        'quotation_payment_discount',
        'quotation_status',
        'quotation_net_weight',
        'quotation_gross_weight',
        'id_client',
        'id_seller',
        'id_shipping',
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
        'quotation_code' => 'string',
        'quotation_date' => 'datetime',
        'quotation_validation_date' => 'datetime',
        'quotation_financial_regime' => 'integer',
        'quotation_delivery_method' => 'integer',
        'quotation_delivery_time' => 'integer',
        'quotation_delivery_price' => 'float',
        'quotation_payment_terms' => 'string',
        'quotation_payment_method' => 'integer',
        'quotation_payment_discount' => 'float',
        'quotation_status' => 'integer',
        'quotation_net_weight' => 'float',
        'quotation_gross_weight' => 'float',
        'id_client' => 'integer',
        'id_seller' => 'integer',
        'id_shipping' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'quotation_type' => 'integer',
    ];

    public function checks(){
        return $this->hasMany(QuotationCheck::class, 'id_quotation', 'id_quotation');
    }

    public function products(){
        return $this->belongsToMany(Products::class, 'sys_quotation_products', 'id_quotation', 'id_product')->withPivot('id_quotation_product');
    }

    public function client(){
        return $this->belongsTo(Clients::class, 'id_client', 'id_client');
    }

    public function seller(){
        return $this->belongsTo(User::class, 'id_seller', 'id_user');
    }

    public function shipping(){
        return $this->belongsTo(Shippings::class, 'id_shipping', 'id_shipping');
    }

    public function quotationProducts(){
        return $this->hasMany(QuotationProducts::class, 'id_quotation', 'id_quotation');
    }
}
