<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleServiceExpenses extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_sale_service_expenses';

    protected $primaryKey = 'id_sale_service_expense';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_service_expense_quantity',
        'sale_service_expense_seller_commission',
        'sale_service_expense_admin_tax',
        'sale_service_expense_packing_price',
        'sale_service_expense_expenses',
        'sale_service_expense_total_price',
        'id_product_batch',
        'id_sale',
        'id_service_expense',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_service_expense_quantity' => 'float',
        'sale_service_expense_seller_commission' => 'float',
        'sale_service_expense_admin_tax' => 'float',
        'sale_service_expense_packing_price' => 'float',
        'sale_service_expense_expenses' => 'float',
        'sale_service_expense_total_price' => 'float',
        'id_product_batch' => 'integer',
        'id_sale' => 'integer',
        'id_service_expense' => 'integer',
    ];
}
