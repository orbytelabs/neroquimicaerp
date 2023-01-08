<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Stock;

class Products extends Model
{
    use HasFactory, SoftDeletes;
     
    public $table = 'sys_products';
    protected $primaryKey = 'id_product';

    /**
* The attributes that are mass assignable.
*
* @var array<int, string>
*/
    protected $fillable = [
        'product_name',
        'product_sku',
        'product_ncm',
        'product_cest',
        'id_product_type',
        'id_product_category',
        'product_description',
        'product_unit',
        'product_active',
        'product_stock_low',
        'product_ipi',
        'product_pis',
        'product_cfop',
        'product_cst',
        'product_cofins',
    ];

/**
* The attributes that should be cast.
*
* @var array<string, string>
*/
    protected $casts = [
        'product_name'        => 'string',
        'product_sku'         => 'string',
        'product_ncm'         => 'integer', 
        'product_cest'        => 'integer', 
        'id_product_type'     => 'integer', 
        'id_product_category' => 'integer', 
        'product_description' => 'string',
        'product_unit'        => 'string',
        'product_active'      => 'integer', 
        'product_stock_low'   => 'float',
        'product_ipi'         => 'float',
        'product_pis' => 'float',
        'product_cfop' => 'integer',
        'product_cst' => 'string',
        'product_cofins' => 'float',
    ];

    public function stock()
    {
        return $this->belongsToMany(Stock::class, 'sys_product_stocks', 'id_product', 'id_stock');
    }

    public function productTaxes()
    {
        return $this->belongsToMany(ProductTaxes::class, 'sys_product_taxes', 'id_product', 'product_tax_state');
    }

    public function purchaseProducts(){
        return $this->belongsToMany(PurchaseRequestProducts::class, 'sys_purchase_request_products', 'id_product', 'id_purchase_request');
    }

    public function purchaseBudgetProducts(){
        return $this->belongsToMany(PurchaseBudgetProducts::class, 'sys_purchase_budget_products', 'id_product', 'id_purchase_budget');
    }

    public function productComposition(){
        return $this->belongsToMany(ProductComposition::class, 'sys_product_composition', 'id_product', 'id_composition');
    }

    public function production(){
        return $this->belongsToMany(ProductionProducts::class, 'sys_production_products', 'id_product', 'id_production');
    }

    public function quotationProducts(){
        return $this->belongsToMany(Quotations::class, 'sys_quotation_products', 'id_product', 'id_quotation')->withPivot('id_quotation_product');
    }
}
