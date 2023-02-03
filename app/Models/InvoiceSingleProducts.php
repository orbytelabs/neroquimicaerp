<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceSingleProducts extends Model
{
    use HasFactory;

    public $table = 'sys_invoice_single_products';

    protected $primaryKey = 'id_invoice_single_product';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_product',
        'invoice_single_product_qty',
        'invoice_single_product_cst',
        'invoice_single_product_cfop',
        'invoice_single_product_price',
        'invoice_single_product_total',
        'id_invoice_single',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_product' => 'integer',
        'invoice_single_product_qty' => 'float',
        'invoice_single_product_cst' => 'string',
        'invoice_single_product_cfop' => 'string',
        'invoice_single_product_price' => 'integer',
        'invoice_single_product_total' => 'integer',
        'id_invoice_single' => 'integer',


    ];
}
