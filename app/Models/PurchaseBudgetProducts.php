<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseBudgetProducts extends Model
{
    use HasFactory, SoftDeletes;


        public $table = 'sys_purchase_budget_products';
        protected $primaryKey = 'id_purchase_budget_products';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'budget_product_price',
            'budget_product_qty'
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
        
            'budget_product_price'  => 'float',
            'budget_product_qty'   => 'float',
];
}
