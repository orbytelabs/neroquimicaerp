<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class QueueInvoices extends Model
{
    use HasFactory, SoftDeletes;
    
    public $table = 'sys_queue_invoices';
    
    protected $primaryKey = 'id_queue_invoice';


    protected $fillable = [
        'queue_invoice_id',
        'queue_invoice_description',
        'queue_invoice_nature',
        'queue_invoice_expenses',
        'queue_invoice_weight',
        'queue_invoice_liquid_weight',
        'queue_invoice_nfe_key',
        'queue_invoice_delivery_method',
        'queue_invoice_volume',
        'queue_invoice_delivery_time',
        'queue_invoice_payment_terms',
        'queue_invoice_status_desc',
        'queue_invoice_pdf',
        'queue_invoice_xml',
        'queue_invoice_number',
        'queue_invoice_serie',
        'queue_invoice_access_key',
        'queue_invoice_auth_date',
        'queue_invoice_protocol',
        'queue_invoice_cst_icms',
        'queue_invoice_cst_ipi',
        'queue_invoice_status',
        'id_sale',
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'queue_invoice_id'  => 'string',
        'queue_invoice_description' => 'string',
        'queue_invoice_nature' => 'string',
        'queue_invoice_expenses' => 'integer',
        'queue_invoice_weight' => 'integer',
        'queue_invoice_liquid_weight' => 'integer',
        'queue_invoice_nfe_key' => 'string',
        'queue_invoice_delivery_method' => 'integer',
        'queue_invoice_volume' => 'integer',
        'queue_invoice_delivery_time' => 'integer',
        'queue_invoice_payment_terms' => 'string',
        'queue_invoice_status_desc' => 'string',
        'queue_invoice_pdf' => 'string',
        'queue_invoice_xml' => 'string',
        'queue_invoice_number' => 'string',
        'queue_invoice_serie' => 'string',
        'queue_invoice_access_key' => 'string',
        'queue_invoice_auth_date' => 'datetime',
        'queue_invoice_protocol' => 'string',
        'queue_invoice_cst_icms' => 'integer',
        'queue_invoice_cst_ipi' => 'integer',
        'queue_invoice_status' => 'string',
        'id_sale' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];
}