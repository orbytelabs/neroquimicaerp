<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ProductBatches extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_product_batches';

        /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [

        'product_batch_name',
        'product_batch_price',
        'product_batch_qty',
        'product_bacth_validity',
        'id_product',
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
        'product_batch_price' =>  'decimal',
        'product_batch_qty'   =>  'decimal',
        'product_bacth_validity' => 'datetime',
        'id_product'          => 'integer',
        'created_at'          => 'datetime',
        'deleted_at'          => 'datetime',
    ];

}
