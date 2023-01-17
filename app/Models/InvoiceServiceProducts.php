<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceServiceProducts extends Model
{
    use HasFactory;
    public $table = 'sys_invoice_service_products';

    protected $primaryKey = 'id_invoice_service_product';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_product',
        'invoice_service_product_quantity',
        'invoice_service_product_purchase_price',
        'invoice_service_product_total_price',
        'invoice_service_product_cfop',
        'invoice_service_product_cst',
        'invoice_service_product_icms',
        'invoice_service_product_ipi',
        'id_invoice_service',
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
        'invoice_service_product_quantity' => 'float',
        'invoice_service_product_purchase_price' => 'float',
        'invoice_service_product_total_price' => 'float',
        'invoice_service_product_cfop' => 'string',
        'invoice_service_product_cst' => 'string',
        'invoice_service_product_icms' => 'float',
        'invoice_service_product_ipi' => 'float',
        'id_invoice_service' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
