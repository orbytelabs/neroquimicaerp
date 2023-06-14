<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceImportation extends Model
{
    use HasFactory;

    public $table = 'sys_invoice_importation';

    protected $primaryKey = 'id_invoice_importation';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_importation_type',
        'invoice_importation_shipping_price',
        'id_provider',
        'id_shipping',
        'invoice_importation_code',
        'invoice_importation_description',
        'invoice_importation_nature',
        'invoice_importation_total',
        'invoice_importation_expenses',
        'invoice_importation_weight',
        'invoice_importation_liquid_weight',
        'invoice_importation_nfe_key',
        'invoice_importation_volume',
        'invoice_importation_delivery_time',
        'invoice_importation_payment_terms',
        'invoice_importation_status',
        'invoice_importation_delivery_method',
        'invoice_importation_cancel_code',
        'invoice_importation_correction_code',
        'invoice_importation_correction_number',
        'invoice_importation_correction_description',
        'invoice_importation_disablement_code',
        'invoice_importation_status_desc',
        'invoice_importation_pdf',
        'invoice_importation_xml',
        'invoice_importation_number',
        'invoice_importation_serie',
        'invoice_importation_access_key',
        'invoice_importation_auth_date',
        'invoice_importation_protocol',
        'invoice_importation_cancel_date',
        'invoice_importation_cst_icms',
        'invoice_importation_cst_ipi',
        'invoice_importation_val_icms',
        'invoice_importation_total',
        'importation_number',
        'invoice_importation_date',
        'invoice_importation_clearance',
        'invoice_importation_uf_clearance',
        'invoice_importation_date_clearance',
        'invoice_importation_transport_route',
        'invoice_importation_value_afrmm',
        'invoice_importation_intermed_type',
        'invoice_importation_cnpj',
        'invoice_importation_uf_third',
        'invoice_importation_export_code',
        'invoice_importation_val_ipi',
        'invoice_importation_val_icms',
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
        'invoice_importation_code' => 'string',
        'invoice_importation_description' => 'string',
        'invoice_importation_nature' => 'string',
        'invoice_importation_expenses' => 'float',
        'invoice_importation_weight' => 'float',
        'invoice_importation_liquid_weight' => 'float',
        'invoice_importation_total' => 'float',
        'invoice_importation_nfe_key' => 'string',
        'invoice_importation_volume' => 'float',
        'invoice_importation_delivery_time' => 'integer',
        'invoice_importation_payment_terms' => 'string',
        'invoice_importation_delivery_method' => 'string',
        'invoice_importation_status' => 'string',
        'invoice_importation_cancel_code' => 'string',
        'invoice_importation_correction_code' => 'string',
        'invoice_importation_correction_number' => 'integer',
        'invoice_importation_correction_description' => 'string',
        'invoice_importation_disablement_code' => 'string',
        'invoice_importation_status_desc' => 'string',
        'invoice_importation_pdf' => 'string',
        'invoice_importation_xml' => 'string',
        'invoice_importation_number' => 'string',
        'invoice_importation_serie' => 'string',
        'invoice_importation_access_key' => 'string',
        'invoice_importation_auth_date' => 'datetime',
        'invoice_importation_protocol' => 'string',
        'invoice_importation_cancel_date' => 'datetime',
        'invoice_importation_cst_icms' => 'integer',
        'invoice_importation_cst_ipi' => 'integer',
        'invoice_importation_val_icms' => 'float',
        'invoice_importation_total' => 'float',
        'importation_number' => 'string',
        'invoice_importation_date' => 'datetime',
        'invoice_importation_clearance' => 'string',
        'invoice_importation_uf_clearance' => 'string',
        'invoice_importation_date_clearance' => 'datetime',
        'invoice_importation_transport_route' => 'string',
        'invoice_importation_value_afrmm' => 'float',
        'invoice_importation_intermed_type' => 'string',
        'invoice_importation_cnpj' => 'string',
        'invoice_importation_uf_third' => 'string',
        'invoice_importation_export_code' => 'string',
        'invoice_importation_val_ipi' => 'float',
        'invoice_importation_val_icms' => 'float',
        'invoice_importation_type' => 'integer',
        'invoice_importation_shipping_price' => 'float',
        'id_provider' => 'integer',
        'id_shipping' => 'integer',
        'id_sale' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',


    ];
}
