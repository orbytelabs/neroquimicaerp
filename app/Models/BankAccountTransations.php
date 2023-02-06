<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccountTransations extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'bank_account_transations';

    protected $primaryKey = 'id_bank_account_transation';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bank_account_transation_description',
        'bank_account_transation_date',
        'bank_account_transation_value',
        'bank_account_transation_type',
        'id_bank_account',
        'id_cashbook_register',
        'updated_at',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'bank_account_transation_description' => 'string',
        'bank_account_transation_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'bank_account_transation_value' => 'float',
        'bank_account_transation_type' => 'integer',
        'id_bank_account' => 'integer',
        'id_cashbook_register' => 'integer',
    ];
}
