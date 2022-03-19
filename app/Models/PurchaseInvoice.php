<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseInvoice extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_purchase_invoice';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'purchase_invoice_date',
            'purchase_invoice_model' ,
            'purchase_invoice_series',
            'purchase_invoice_number' ,
            'purchase_invoice_issue',
            'purchase_invoice_situation',
            'purchase_invoice_key',
            'purchase_invoice_bicms',
            'purchase_invoice_icmsvalue',
            'purchase_invoice_bicmsst',
            'purchase_invoice_icmsstvalue',
            'purchase_invoice_productsvalue' ,
            'purchase_invoice_value',
            'purchase_invoice_shippingvalue',
            'purchase_invoice_insurance',
            'purchase_invoice_outhersvalue',
            'purchase_invoice_ipivalue',
            'purchase_invoice_discount',
            'purchase_invoice_piscofins',
            'purchase_invoice_servicent',
            'purchase_invoice_icmsstcomp'
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
        
            'purchase_invoice_date' => 'decimal',
            'purchase_invoice_model'  =>  'intenger',
            'purchase_invoice_series' =>  'intenger',
            'purchase_invoice_number' =>  'intenger',
            'purchase_invoice_issue'    =>  'char',
            'purchase_invoice_situation'   =>  'intenger',
            'purchase_invoice_key'      =>  'char',
            'purchase_invoice_bicms'          => 'decimal',
            'purchase_invoice_icmsvalue'      => 'decimal',
            'purchase_invoice_bicmsst'        => 'decimal',
            'purchase_invoice_icmsstvalue'    => 'decimal',
            'purchase_invoice_productsvalue'  => 'decimal',
            'purchase_invoice_value'          => 'decimal',
            'purchase_invoice_shippingvalue'  => 'decimal',
            'purchase_invoice_insurance'      => 'decimal',
            'purchase_invoice_outhersvalue'   => 'decimal',
            'purchase_invoice_ipivalue'       => 'decimal',
            'purchase_invoice_discount'       => 'decimal',
            'purchase_invoice_piscofins'      => 'decimal',
            'purchase_invoice_servicent'      => 'decimal',
            'purchase_invoice_icmsstcomp'     => 'decimal',
];
}
