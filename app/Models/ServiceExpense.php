<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\service;


class ServiceExpense extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_service_expenses';

    protected $primaryKey = 'id_service_expense';

     /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [

        'id_product',
        'service_product_qty',
        'service_product_medium',
        'service_total_product',
        'service_manual',
        'service_manual_qty',
        'service_manual_total',
        'service_medium_value',
        'service_manual_value',
        'service_manual_unit'

    
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
         
        'id_product' => 'integer',
        'service_product_qty' => 'integer',
        'service_manual' => 'string',
        'service_manual_qty'    => 'integer',
        'service_total'  => 'integer',  
        'service_manual_value'  => 'float',
        'service_manual_unit'   => 'integer',


    ];

    public function Expense()
    {
        return $this->belongsTo(Service::class);
    }  

}
