<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ProductBatches extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_batches';
    protected $primaryKey = 'id_product_batch';

        /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'product_batch_name',
        'product_batch_price',
        'product_batch_qty',
        'product_batch_validity',
        'product_batch_ipi',
        'product_batch_icms',
        'id_product',
        'id_purchase_order',
        'id_stock',
        'product_batch_act_qty',
        'created_at',
        'deleted_at',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'product_batch_name'  =>  'string',
        'product_batch_price' =>  'float',
        'product_batch_qty'   =>  'float',
        'product_batch_act_qty' => 'float',
        'product_batch_validity' => 'datetime',
        'id_product'          => 'integer',
        'id_purchase_order' => 'integer',
        'product_batch_ipi' => 'float',
        'product_batch_icms' => 'float',
        'id_stock' => 'integer',
        'created_at'          => 'datetime',
        'deleted_at'          => 'datetime',
    ];

}
