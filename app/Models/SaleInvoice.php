<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleInvoice extends Model
{
    use HasFactory;

    public $table = 'sys_sale_invoice';

    protected $primaryKey = 'id_sale_invoice';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_invoice_code',
        'sale_invoice_description',
        'sale_invoice_nature',
        'sale_invoice_expenses',
        'sale_invoice_weight',
        'sale_invoice_liquid_weight',
        'sale_invoice_nfe_key',
        'sale_invoice_volume',
        'sale_invoice_delivery_time',
        'sale_invoice_payment_terms',
        'sale_invoice_status',
        'sale_invoice_delivery_method',
        'sale_invoice_cancel_code',
        'sale_invoice_correction_code',
        'sale_invoice_correction_number',
        'sale_invoice_correction_description',
        'sale_invoice_disablement_code',
        'sale_invoice_status_desc',
        'sale_invoice_pdf',
        'sale_invoice_xml',
        'sale_invoice_number',
        'sale_invoice_serie',
        'sale_invoice_access_key',
        'sale_invoice_auth_date',
        'sale_invoice_protocol',
        'sale_invoice_cancel_date',
        'sale_invoice_cst_icms',
        'sale_invoice_cst_ipi',
        'id_sale',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_invoice_code' => 'string',
        'sale_invoice_description' => 'string',
        'sale_invoice_nature' => 'string',
        'sale_invoice_expenses' => 'float',
        'sale_invoice_weight' => 'float',
        'sale_invoice_liquid_weight' => 'float',
        'sale_invoice_nfe_key' => 'string',
        'sale_invoice_volume' => 'float',
        'sale_invoice_delivery_time' => 'integer',
        'sale_invoice_payment_terms' => 'string',
        'sale_invoice_delivery_method' => 'string',
        'sale_invoice_status' => 'string',
        'sale_invoice_cancel_code' => 'string',
        'sale_invoice_correction_code' => 'string',
        'sale_invoice_correction_number' => 'integer',
        'sale_invoice_correction_description' => 'string',
        'sale_invoice_disablement_code' => 'string',
        'sale_invoice_status_desc' => 'string',
        'sale_invoice_pdf' => 'string',
        'sale_invoice_xml' => 'string',
        'sale_invoice_number' => 'string',
        'sale_invoice_serie' => 'string',
        'sale_invoice_access_key' => 'string',
        'sale_invoice_auth_date' => 'datetime',
        'sale_invoice_protocol' => 'string',
        'sale_invoice_cancel_date' => 'datetime',
        'sale_invoice_cst_icms' => 'integer',
        'sale_invoice_cst_ipi' => 'integer',
        'id_sale' => 'integer',
    ];
}
