<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class CashbookRegisters extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_cashbook_registers';
    
    protected $primaryKey = 'id_cashbook_registers';

    protected $fillable = [
        'id_cashbook_register',
        'cashbook_register_paymentday',
        'cashbook_register_value',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_cashbook',
        'id_bank_account',
        'id_billet',
        'id_check'
    ];

     /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_cashbook_register' => 'integer',
        'cashbook_register_paymentday' => 'datetime',
        'cashbook_register_value' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_cashbook' => 'integer',
        'id_bank_account' => 'integer',
        'id_billet' => 'integer',
        'id_check' => 'integer'
    ];
}
