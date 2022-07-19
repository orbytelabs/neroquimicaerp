<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleProducts extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_sale_products';

    protected $primaryKey = 'id_sale_product';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_product_cest',
        'sale_product_cfop',
        'sale_product_csosn',
        'sale_product_quantity',
        'sale_product_purchase_price',
        'sale_product_dilution',
        'sale_product_tax',
        'sale_product_seller_commission',
        'sale_product_admin_tax',
        'sale_product_packing_price',
        'sale_product_shipping_price',
        'sale_product_total_price',
        'sale_product_expenses',
        'sale_product_profit',
        'sale_product_profit_percentage',
        'sale_product_sale_price',
        'sale_product_gtin',
        'id_product_batch',
        'id_sale',
        'id_product',
        'sale_product_icms',
        'sale_product_ipi',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_product_cest' => 'string',
        'sale_product_cfop' => 'string',
        'sale_product_csosn' => 'string',
        'sale_product_quantity' => 'float',
        'sale_product_purchase_price' => 'float',
        'sale_product_dilution' => 'float',
        'sale_product_tax' => 'float',
        'sale_product_seller_commission' => 'float',
        'sale_product_admin_tax' => 'float',
        'sale_product_packing_price' => 'float',
        'sale_product_expenses' => 'float',
        'sale_product_shipping_price' => 'float',
        'sale_product_total_price' => 'float',
        'sale_product_profit' => 'float',
        'sale_product_profit_percentage' => 'float',
        'sale_product_sale_price' => 'float',
        'sale_product_gtin' => 'string',
        'id_product_batch' => 'integer',
        'id_sale' => 'integer',
        'id_product' => 'integer',
        'sale_product_icms' => 'float',
        'sale_product_ipi' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
