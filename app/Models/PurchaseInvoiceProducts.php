<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseInvoiceProducts extends Model
{
    use HasFactory, SoftDeletes;


        public $table = 'sys_purchase_invoice_products';

        protected $primaryKey = 'id_purchase_invoice_product';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [
            'id_purchase_invoice',
            'id_product',
            'id_product_batch',
            'purchase_invoice_product_total',
            'purchase_invoice_product_qty',
            'purchase_invoice_product_price',
            'purchase_invoice_product_ncmsh',
            'purchase_invoice_product_cst',
            'purchase_invoice_product_cfop',
            'purchase_invoice_product_alq_ipi',
            'purchase_invoice_product_bcicms',
            'purchase_invoice_product_alq_icms',
            'purchase_invoice_product_val_icms',
            'purchase_invoice_product_bcicms_st',
            'purchase_invoice_product_alq_icms_st',
            'purchase_invoice_product_val_icms_st',
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            'id_purchase_invoice' => 'integer',
            'id_product' => 'integer',
            'id_product_batch' => 'integer',
            'purchase_invoice_product_total' => 'float',
            'purchase_invoice_product_qty' => 'float',
            'purchase_invoice_product_price' => 'float',
            'purchase_invoice_product_ncmsh' => 'string',
            'purchase_invoice_product_cst' => 'string',
            'purchase_invoice_product_cfop' => 'string',
            'purchase_invoice_product_alq_ipi' => 'float',
            'purchase_invoice_product_bcicms' => 'float',
            'purchase_invoice_product_alq_icms' => 'float',
            'purchase_invoice_product_val_icms' => 'float',
            'purchase_invoice_product_bcicms_st' => 'float',
            'purchase_invoice_product_alq_icms_st' => 'float',
            'purchase_invoice_product_val_icms_st' => 'float',
        ];
}
