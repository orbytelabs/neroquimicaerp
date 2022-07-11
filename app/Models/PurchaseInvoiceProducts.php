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
            'purchase_invoice_product_cod',
            'purchase_invoice_product_desc',
            'purchase_invoice_product_ncmsh',
            'purchase_invoice_product_cson',
            'purchase_invoice_product_cfop',
            'purchase_invoice_product_un',
            'purchase_invoice_product_qty',
            'purchase_invoice_product_val_un',
            'purchase_invoice_product_val_total',
            'purchase_invoice_product_scims',
            'purchase_invoice_product_val_icms',
            'purchase_invoice_product_alo_icms',
            'purchase_invoice_product_alo_ipi',
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            'id_purchase_invoice' => 'integer',
            'id_product' => 'integer',
            'purchase_invoice_product_cod' => 'string',
            'purchase_invoice_product_desc' => 'string',
            'purchase_invoice_product_ncmsh' => 'string',
            'purchase_invoice_product_cson' => 'string',
            'purchase_invoice_product_cfop' => 'string',
            'purchase_invoice_product_un' => 'string',
            'purchase_invoice_product_qty' => 'string',
            'purchase_invoice_product_val_un' => 'string',
            'purchase_invoice_product_val_total' => 'string',
            'purchase_invoice_product_scims' => 'string',
            'purchase_invoice_product_val_icms' => 'string',
            'purchase_invoice_product_alo_icms' => 'string',
            'purchase_invoice_product_alo_ipi' => 'string',
        ];
}
