<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequestProducts extends Model
{
    use HasFactory, SoftDeletes;


    public $table = 'sys_purchase_request_products';

    protected $primaryKey = 'id_purchase_request_product';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'id_purchase_request',
        'purchase_request_product_qty',
        'id_product'
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'purchase_request_products' => 'integer',
        'purchase_request_product_qty' => 'float',
    ];
}
