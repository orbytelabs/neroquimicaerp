<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_purchase_orders';

    protected $primaryKey = 'id_purchase_order';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'created_at',
        'purchase_order_justify',
        'id_status',
        'id_purchase_request',
        'id_purchase_budget',
        'purchase_order_discount',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [        
        'created_at' => 'datetime',
        'purchase_order_justify' => 'string',
        'id_status' => 'integer',
        'id_purchase_request' => 'integer',
        'id_purchase_budget' => 'integer',
        'purchase_order_discount' => 'float',
    ];
}
