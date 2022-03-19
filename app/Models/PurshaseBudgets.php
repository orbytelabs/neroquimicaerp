<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurshaseBudgets extends Model
{
    use HasFactory, SoftDeletes;


    /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'purshase_budget_maxdate',
            'purshase_budget_deliverytime' ,
            'purshase_budget_shippingprice',
            'purshase_budget_paymentterm' ,
            'purshase_budget_paymentmethod'
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
            'purshase_budget_maxdate' => 'datetime',
            'purshase_budget_deliverytime'  => 'integer',
            'purshase_budget_shippingprice' => 'decimal',
            'purshase_budget_paymentterm'  => 'string',
            'purshase_budget_paymentmethod' => 'integer',

];
}
