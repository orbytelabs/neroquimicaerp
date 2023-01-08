<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\service;


class ServiceExpense extends Model
{
    use HasFactory;

    public $table = 'sys_service_expenses';

    protected $primaryKey = 'id_service_expense';

     /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'id_service',
        'id_product',
        'service_expense_name',
        'service_expense_total',
        'service_expense_qty',
        'service_expense_medium',
        'service_expense_unit',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'id_service' => 'integer',
        'id_product' => 'integer',
        'service_expense_name' => 'string',
        'service_expense_total'=> 'float',
        'service_expense_qty'=> 'integer',
        'service_expense_medium'=> 'integer',
        'service_expense_unit' => 'string',
    ];

    public function Expense()
    {
        return $this->belongsTo(Service::class);
    }  

}
