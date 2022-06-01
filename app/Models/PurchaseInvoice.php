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
            'purchase_invoice_issuer_name',
            'purchase_invoice_issuer_nf_cod',
            'purchase_invoice_issuer_access_key',
            'purchase_invoice_issuer_operation_nature',
            'purchase_invoice_issuer_authorization_protocol',
            'purchase_invoice_ie',
            'purchase_invoice_issuer_subst_tributary',
            'purchase_invoice_issuer_cnpj',
            'purchase_invoice_sender_name',
            'purchase_invoice_sender_document',
            'purchase_invoice_emition_date',
            'purchase_invoice_sender_address',
            'purchase_invoice_sender_district',
            'purchase_invoice_sender_cep',
            'purchase_invoice_entrace_date',
            'purchase_invoice_sender_city',
            'purchase_invoice_sender_phone',
            'purchase_invoice_sender_uf',
            'purchase_invoice_sender_ie',
            'purchase_invoice_left_time',
            'purchase_invoice_base_calc_icms',
            'purchase_invoice_icms_value',
            'purchase_invoice_base_calc_icms_subst',
            'purchase_invoice_icms_value_subst',
            'purchase_invoice_total_value_products',
            'purchase_invoice_shipping_price',
            'purchase_invoice_security_price',
            'purchase_invoice_discount',
            'purchase_invoice_other_expenses',
            'purchase_invoice_npi_price',
            'purchase_invoice_total_price_note',
            'purchase_invoice_shipping_name',
            'purchase_invoice_shipping_price_count',
            'purchase_invoice_code_antt',
            'purchase_invoice_license_plate',
            'purchase_invoice_shipping_uf',
            'purchase_invoice_shipping_document',
            'purchase_invoice_shipping_address',
            'purchase_invoice_shipping_city',
            'purchase_invoice_shipping_uf_2',
            'purchase_invoice_shipping_ie',
            'purchase_invoice_shipping_quantity',
            'purchase_invoice_shipping_specie',
            'purchase_invoice_shipping_mark',
            'purchase_invoice_shipping_number',
            'purchase_invoice_shipping_gross_weight',
            'purchase_invoice_shipping_net_weight',
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
            'id_purchase_order' => 'integer',
            'purchase_invoice_issuer_name' => 'string',
            'purchase_invoice_issuer_nf_cod' => 'string',
            'purchase_invoice_issuer_access_key' => 'string',
            'purchase_invoice_issuer_operation_nature' => 'string',
            'purchase_invoice_issuer_authorization_protocol' => 'string',
            'purchase_invoice_ie' => 'string',
            'purchase_invoice_issuer_subst_tributary' => 'string',
            'purchase_invoice_issuer_cnpj' => 'string',
            'purchase_invoice_sender_name' => 'string',
            'purchase_invoice_sender_document' => 'string',
            'purchase_invoice_emition_date' => 'string',
            'purchase_invoice_sender_address' => 'string',
            'purchase_invoice_sender_district' => 'string',
            'purchase_invoice_sender_cep' => 'string',
            'purchase_invoice_entrace_date' => 'string',
            'purchase_invoice_sender_city' => 'string',
            'purchase_invoice_sender_phone' => 'string',
            'purchase_invoice_sender_uf' => 'string',
            'purchase_invoice_sender_ie' => 'string',
            'purchase_invoice_left_time' => 'string',
            'purchase_invoice_base_calc_icms' => 'string',
            'purchase_invoice_icms_value' => 'string',
            'purchase_invoice_base_calc_icms_subst' => 'string',
            'purchase_invoice_icms_value_subst' => 'string',
            'purchase_invoice_total_value_products' => 'string',
            'purchase_invoice_shipping_price' => 'string',
            'purchase_invoice_security_price' => 'string',
            'purchase_invoice_discount' => 'string',
            'purchase_invoice_other_expenses' => 'string',
            'purchase_invoice_npi_price' => 'string',
            'purchase_invoice_total_price_note' => 'string',
            'purchase_invoice_shipping_name' => 'string',
            'purchase_invoice_shipping_price_count' => 'string',
            'purchase_invoice_code_antt' => 'string',
            'purchase_invoice_license_plate' => 'string',
            'purchase_invoice_shipping_uf' => 'string',
            'purchase_invoice_shipping_document' => 'string',
            'purchase_invoice_shipping_address' => 'string',
            'purchase_invoice_shipping_city' => 'string',
            'purchase_invoice_shipping_uf_2' => 'string',
            'purchase_invoice_shipping_ie' => 'string',
            'purchase_invoice_shipping_quantity' => 'string',
            'purchase_invoice_shipping_specie' => 'string',
            'purchase_invoice_shipping_mark' => 'string',
            'purchase_invoice_shipping_number' => 'string',
            'purchase_invoice_shipping_gross_weight' => 'string',
            'purchase_invoice_shipping_net_weight' => 'string',
        ];
}
