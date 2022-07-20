<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseInvoice extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_purchase_invoice';

        protected $primaryKey = 'id_purchase_invoice';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [
            'id_purchase_order',
            'id_provider',
            'purchase_invoice_number',
            'purchase_invoice_serie',
            'purchase_invoice_access_key',
            'purchase_invoice_auth_protocol',
            'purchase_invoice_nature',
            'purchase_invoice_emission_date',
            'purchase_invoice_exit_date',
            'purchase_invoice_exit_hour',
            'id_shipping',
            'purchase_invoice_bc_icms',
            'purchase_invoice_val_icms',
            'purchase_invoice_bc_icms_st',
            'purchase_invoice_val_icms_st',
            'purchase_invoice_total_products',
            'purchase_invoice_shipping_price',
            'purchase_invoice_security_price',
            'purchase_invoice_discount',
            'purchase_invoice_val_ipi',
            'purchase_invoice_total',
            'purchase_invoice_expenses',
            'purchase_invoice_type_shipping',
            'purchase_invoice_antt',
            'purchase_invoice_vehicle_plate',
            'purchase_invoice_volume',
            'purchase_invoice_species',
            'purchase_invoice_gross_weight',
            'purchase_invoice_liquid_weight',
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            'id_purchase_order' => 'integer',
            'id_provider' => 'integer',
            'id_shipping' => 'integer',
            'purchase_invoice_number' => 'string',
            'purchase_invoice_serie' => 'integer',
            'purchase_invoice_access_key' => 'string',
            'purchase_invoice_auth_protocol' => 'string',
            'purchase_invoice_nature' => 'string',
            'purchase_invoice_emission_date' => 'datetime',
            'purchase_invoice_exit_date' => 'datetime',
            'purchase_invoice_exit_hour' => 'datetime',
            'purchase_invoice_bc_icms' => 'float',
            'purchase_invoice_val_icms' => 'float',
            'purchase_invoice_bc_icms_st' => 'float',
            'purchase_invoice_val_icms_st' => 'float',
            'purchase_invoice_total_products' => 'float',
            'purchase_invoice_shipping_price' => 'float',
            'purchase_invoice_security_price' => 'float',
            'purchase_invoice_discount' => 'float',
            'purchase_invoice_val_ipi' => 'float',
            'purchase_invoice_total' => 'float',
            'purchase_invoice_expenses' => 'float',
            'purchase_invoice_type_shipping' => 'string',
            'purchase_invoice_antt' => 'string',
            'purchase_invoice_vehicle_plate' => 'string',
            'purchase_invoice_volume' => 'integer',
            'purchase_invoice_species' => 'string',
            'purchase_invoice_gross_weight' => 'float',
            'purchase_invoice_liquid_weight' => 'float',
        ];
}
