<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationProducts extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_quotation_products';

    protected $primaryKey = 'id_quotation_product';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'quotation_product_cest',
        'quotation_product_cfop',
        'quotation_product_cst',
        'quotation_product_quantity',
        'quotation_product_purchase_price',
        'quotation_product_dilution',
        'quotation_product_seller_commission',
        'quotation_product_admin_tax',
        'quotation_product_packing_price',
        'quotation_product_expenses',
        'quotation_product_shipping_price',
        'quotation_product_total_price',
        'quotation_product_profit',
        'quotation_product_profit_percentage',
        'quotation_product_sale_price',
        'quotation_product_gtin',
        'quotation_product_icms',
        'quotation_product_ipi',
        'quotation_product_order_number',
        'quotation_product_number',
        'quotation_product_volume',
        'quotation_product_val_icms',
        'quotation_product_val_ipi',
        'quotation_product_observation',
        'id_product_batch',
        'id_quotation',
        'id_product',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quotation_product_cest' => 'string',
        'quotation_product_cfop' => 'string',
        'quotation_product_cst' => 'string',
        'quotation_product_quantity' => 'float',
        'quotation_product_purchase_price' => 'float',
        'quotation_product_dilution' => 'float',
        'quotation_product_seller_commission' => 'float',
        'quotation_product_admin_tax' => 'float',
        'quotation_product_packing_price' => 'float',
        'quotation_product_expenses' => 'float',
        'quotation_product_shipping_price' => 'float',
        'quotation_product_total_price' => 'float',
        'quotation_product_profit' => 'float',
        'quotation_product_profit_percentage' => 'float',
        'quotation_product_sale_price' => 'float',
        'quotation_product_gtin' => 'string',
        'quotation_product_icms' => 'float',
        'quotation_product_ipi' => 'float',
        'quotation_product_order_number' => 'string',
        'quotation_product_number' => 'string',
        'quotation_product_volume' => 'integer',
        'quotation_product_val_icms' => 'float',
        'quotation_product_val_ipi' => 'float',
        'quotation_product_observation' => 'string',
        'id_product_batch' => 'integer',
        'id_quotation' => 'integer',
        'id_product' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function products(){
        return $this->belongsTo(Products::class, 'id_product', 'id_product');
    }

    public function batchs(){
        return $this->belongsTo(ProductBatches::class, 'id_product_batch', 'id_product_batch');
    }
}
