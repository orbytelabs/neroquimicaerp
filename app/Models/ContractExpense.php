<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Contract;


class ContractExpense extends Model
{
    use HasFactory;

    public $table = 'sys_contract_expense';
    public $primaryKey = 'id_contract_file';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [

        'name_expense_product',
        'name_expense_service',
        'batch_expense',
        'date_expense',
        'qty_expense',
        'value_expense',
        'id_contract',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name_expense_product' => 'string',
        'name_expense_service' => 'string',
        'batch_expense' => 'integer',
        'date_expense' => 'datetime',
        'qty_expense' => 'integer',
        'value_expense' => 'float',
        'id_contract' => 'integer',
    ];

    public function expense()
    {
        return $this->belongsTo(Contract::class);
    }  
}