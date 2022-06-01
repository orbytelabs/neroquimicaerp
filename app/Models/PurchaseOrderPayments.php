<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderPayments extends Model
{
    use HasFactory;

    public $table = 'sys_purchase_order_payments';

    protected $primaryKey = 'id_purchase_order_payment';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'created_at',
        'id_purchase_order',
        'purchase_order_payment_number',
        'purchase_order_payment_value',
        'purchase_order_payment_type',
        'purchase_order_payment_user_name',
        'purchase_order_payment_date',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [        
        'created_at' => 'datetime',
        'id_purchase_order' => 'integer',
        'purchase_order_payment_number' => 'string',
        'purchase_order_payment_value' => 'float',
        'purchase_order_payment_type' => 'integer',
        'purchase_order_payment_user_name' => 'string',
        'purchase_order_payment_date' => 'datetime',
    ];
}
