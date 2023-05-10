<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceImportationProducts extends Model
{
    use HasFactory;
    public $table = 'sys_invoice_importation_products';

    protected $primaryKey = 'id_invoice_importation_product';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_product',
        'invoice_importation_product_quantity',
        'invoice_importation_product_purchase_price',
        'invoice_importation_product_total_price',
        'invoice_importation_product_cfop',
        'invoice_importation_product_cst',
        'invoice_importation_product_icms',
        'invoice_importation_product_ipi',
        'id_invoice_importation',
        'invoice_importation_product_number',
        'invoice_importation_product_fabrication_code',
        'invoice_importation_product_drawback_number',
        'invoice_importation_product_discounts',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_product' => 'integer',
        'invoice_importation_product_quantity' => 'float',
        'invoice_importation_product_purchase_price' => 'float',
        'invoice_importation_product_total_price' => 'float',
        'invoice_importation_product_cfop' => 'string',
        'invoice_importation_product_cst' => 'string',
        'invoice_importation_product_icms' => 'float',
        'invoice_importation_product_ipi' => 'float',
        'invoice_importation_product_number' => 'string',
        'invoice_importation_product_fabrication_code' => 'string',
        'invoice_importation_product_drawback_number' => 'string',
        'invoice_importation_product_discounts' => 'float',
        'id_invoice_importation' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
