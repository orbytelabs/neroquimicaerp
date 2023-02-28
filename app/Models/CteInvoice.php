<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CteInvoice extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_cte_invoice';
        
    protected $primaryKey = 'id_cte_invoice';


    protected $fillable = [
        'cte_invoice_serie',
        'cte_invoice_subserie',
        'cte_invoice_number',
        'cte_invoice_access_key',
        'cte_invoice_data',
        'cte_invoice_total',
        'cte_invoice_bc_icms',
        'cte_invoice_icms_value',
        'cte_invoice_cfop',
        'id_purchase_invoice'
    ];

    protected $casts = [
        
        'cte_invoice_serie' => 'integer',
        'cte_invoice_subserie' => 'integer',
        'cte_invoice_number' => 'integer',
        'cte_invoice_access_key' => 'integer',
        'cte_invoice_data' => 'datetime',
        'cte_invoice_total' => 'float',
        'cte_invoice_bc_icms' => 'float',
        'cte_invoice_icms_value' => 'float',
        'cte_invoice_cfop' => 'float',
        'id_purchase_invoice' => 'integer'

    ];
}
