<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseInvoiceProducts extends Model
{
    use HasFactory, SoftDeletes;


        public $table = 'sys_purchase_invoice_products';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [


            'purchase_invoice_product_qty',
            'purchase_invoice_product_cfop',
            'purchase_invoice_product_cst' ,
            'purchase_invoice_product_value' ,
            'purchase_invoice_product_percentipi' ,
            'purchase_invoice_product_percenticms',
            'purchase_invoice_product_discount' ,
           

        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
            'purchase_invoice_product_qty'         => 'decimal' ,
            'purchase_invoice_product_cfop'        => 'integer' ,
            'purchase_invoice_product_cst'         => 'integer' ,
            'purchase_invoice_product_value'       => 'decimal' ,
            'purchase_invoice_product_percentipi'  => 'decimal' ,
            'purchase_invoice_product_percenticms' => 'decimal' ,
            'purchase_invoice_product_discount'    => 'decimal' ,
           
        

];
}
