<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Cashbooks extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_cashbooks';

    protected $primaryKey = 'id_cashbook';

    protected $fillable = [
        'id_cashbook',
        'cashbook_title',
        'cashbook_description',
        'cashbook_type',
        'cashbook_date',
        'cashbook_value',
        'cashbook_recurrence',
        'cashbook_recurrencetime',
        'cashbook_paymentinfo',
        'cashbook_paymentinfotype',
        'cashbook_pixkey',
        'cashbook_pibank',
        'cashbook_piagency',
        'cashbook_piaccount',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_sale',
        'id_purchase_order',
        'id_invoice_service'
    ];

     /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_cashbook' => 'integer',
        'cashbook_title' => 'string',
        'cashbook_description' => 'string',
        'cashbook_type' => 'integer',
        'cashbook_date' => 'datetime',
        'cashbook_value' => 'float',
        'cashbook_recurrence' => 'integer',
        'cashbook_recurrencetime' => 'integer',
        'cashbook_paymentinfo' => 'integer',
        'cashbook_paymentinfotype' => 'integer',
        'cashbook_pixkey' => 'string',
        'cashbook_pibank' => 'string',
        'cashbook_piagency' => 'string',
        'cashbook_piaccount' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_sale' => 'integer',
        'id_purchase_order' => 'integer',
        'id_invoice_service' => 'integer'
    ];
}
