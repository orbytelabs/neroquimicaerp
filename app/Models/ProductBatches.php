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
        'id_product',
        'id_stock',
        'id_product_batch',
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
        'id_product_batch'  => 'integer',
        'id_stock' => 'integer',
        'created_at'          => 'datetime',
        'deleted_at'          => 'datetime',
    ];

}
