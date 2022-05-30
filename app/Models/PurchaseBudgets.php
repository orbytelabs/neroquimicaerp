<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseBudgets extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_purchase_budgets';

    protected $primaryKey = 'id_purchase_budget';


    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'id_provider',
        'id_purchase_request',
        'purchase_budget_maxdate',
        'purchase_budget_deliverytime' ,
        'purchase_budget_shippingprice',
        'purchase_budget_paymentterm' ,
        'purchase_budget_paymentmethod'
    
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'id_provider' => 'integer',
        'id_purchase_request' => 'integer',
        'purchase_budget_maxdate' => 'datetime',
        'purchase_budget_deliverytime'  => 'integer',
        'purchase_budget_shippingprice' => 'float',
        'purchase_budget_paymentterm'  => 'string',
        'purchase_budget_paymentmethod' => 'integer',
    ];

    public function purchaseBudgetProducts(){
        return $this->belongsToMany(PurchaseBudgetProducts::class, 'sys_purchase_budget_products', 'id_purchase_budget', 'id_product');
    }
}
