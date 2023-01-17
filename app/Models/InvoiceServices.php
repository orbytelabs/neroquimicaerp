<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceService extends Model
{
    use HasFactory;
    public $table = 'sys_invoice_service';

    protected $primaryKey = 'id_invoice_service';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_service_code',
        'invoice_service_number',
        'invoice_service_serie',
        'invoice_service_access_key',
        'invoice_service_payment_condition',
        'invoice_service_payment_method',
        'invoice_service_volume',
        'invoice_service_species',
        'invoice_service_brand',
        'invoice_service_numeration',
        'invoice_service_liquid',
        'invoice_service_brute',
        'id_shipping',
        'id_provider',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'invoice_service_code' => 'string',
        'invoice_service_payment_condition' => 'string',
        'invoice_service_payment_method' => 'string',
        'invoice_service_number' => 'integer',
        'invoice_service_serie' => 'integer',
        'invoice_service_access_key' => 'string',
        'invoice_service_volume' => 'integer',
        'invoice_service_species' => 'string',
        'invoice_service_brand' => 'string',
        'invoice_service_numeration' => 'integer',
        'invoice_service_liquid' => 'float',
        'invoice_service_brute' => 'float',
        'id_shipping' => 'integer',
        'id_provider' => 'integer',

        'invoice_service_status' => 'string',
        'invoice_service_cancel_code' => 'string',
        'invoice_service_correction_code' => 'string',
        'invoice_service_correction_number' => 'integer',
        'invoice_service_correction_description' => 'string',
        'invoice_service_disablement_code' => 'string',
        'invoice_service_status_desc' => 'string',
        'invoice_service_pdf' => 'string',
        'invoice_service_xml' => 'string',
        'invoice_service_number' => 'string',
        'invoice_service_serie' => 'string',
        'invoice_service_access_key' => 'string',
        'invoice_service_auth_date' => 'datetime',
        'invoice_service_protocol' => 'string',
        'invoice_service_cancel_date' => 'datetime',
        'invoice_service_cst_icms' => 'integer',
        'invoice_service_cst_ipi' => 'integer',
        'id_sale' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

