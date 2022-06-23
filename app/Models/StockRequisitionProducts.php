<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockRequisitionProducts extends Model
{
    use HasFactory, SoftDeletes;
    
        public $table = 'sys_stock_requisition_products';
        
        protected $primaryKey = 'id_stock_requisition_product';


        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'stock_requisition_product_qty',
            'id_product',
            'id_product_batch',
            'id_stock_requisition'

        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
            'stock_requisition_product_qty' => 'float',
            'id_product' => 'integer',
            'id_product_batch' => 'integer',


        ];
}
