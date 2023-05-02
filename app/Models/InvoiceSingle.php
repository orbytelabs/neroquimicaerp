<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceSingle extends Model
{
    use HasFactory;

    public $table = 'sys_invoice_single';

    protected $primaryKey = 'id_invoice_single';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_single_code',
        'invoice_single_description',
        'invoice_single_nature',
        'invoice_single_total',
        'invoice_single_expenses',
        'invoice_single_weight',
        'invoice_single_liquid_weight',
        'invoice_single_nfe_key',
        'invoice_single_volume',
        'invoice_single_delivery_time',
        'invoice_single_payment_terms',
        'invoice_single_status',
        'invoice_single_delivery_method',
        'invoice_single_cancel_code',
        'invoice_single_correction_code',
        'invoice_single_correction_number',
        'invoice_single_correction_description',
        'invoice_single_disablement_code',
        'invoice_single_status_desc',
        'invoice_single_pdf',
        'invoice_single_xml',
        'invoice_single_number',
        'invoice_single_serie',
        'invoice_single_access_key',
        'invoice_single_auth_date',
        'invoice_single_protocol',
        'invoice_single_cancel_date',
        'invoice_single_cst_icms',
        'invoice_single_cst_ipi',
        'invoice_single_val_icms',
        'invoice_single_total',
        'invoice_single_type',
        'id_sale',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'invoice_single_code' => 'string',
        'invoice_single_description' => 'string',
        'invoice_single_nature' => 'string',
        'invoice_single_expenses' => 'float',
        'invoice_single_weight' => 'float',
        'invoice_single_liquid_weight' => 'float',
        'invoice_single_total' => 'float',
        'invoice_single_nfe_key' => 'string',
        'invoice_single_volume' => 'float',
        'invoice_single_delivery_time' => 'integer',
        'invoice_single_payment_terms' => 'string',
        'invoice_single_delivery_method' => 'string',
        'invoice_single_status' => 'string',
        'invoice_single_cancel_code' => 'string',
        'invoice_single_correction_code' => 'string',
        'invoice_single_correction_number' => 'integer',
        'invoice_single_correction_description' => 'string',
        'invoice_single_disablement_code' => 'string',
        'invoice_single_status_desc' => 'string',
        'invoice_single_pdf' => 'string',
        'invoice_single_xml' => 'string',
        'invoice_single_number' => 'string',
        'invoice_single_serie' => 'string',
        'invoice_single_access_key' => 'string',
        'invoice_single_auth_date' => 'datetime',
        'invoice_single_protocol' => 'string',
        'invoice_single_cancel_date' => 'datetime',
        'invoice_single_cst_icms' => 'integer',
        'invoice_single_cst_ipi' => 'integer',
        'invoice_single_val_icms' => 'float',
        'invoice_single_total' => 'float',
        'invoice_single_type' => 'string',
        'id_sale' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',


    ];
}
