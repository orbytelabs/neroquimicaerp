<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccounts extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_bank_accounts';

    protected $primaryKey = 'id_bank_account';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bank_account_number',
        'bank_account_agency',
        'bank_account_desc',
        'bank_account_code',
        'bank_account_wallet',
        'bank_account_name',
        'bank_account_transfertax',
        'bank_account_withdrawtax',
        'bank_account_maintenance',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'bank_account_number' => 'integer',
        'bank_account_agency' => 'integer',
        'bank_account_desc' => 'string',
        'bank_account_name' => 'string',
        'bank_account_transfertax' => 'float',
        'bank_account_withdrawtax' => 'float',
        'bank_account_maintenance' => 'float',
        'bank_account_code' => 'string',
        'bank_account_wallet' => 'string',
    ];
}
