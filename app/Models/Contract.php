<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ContractFile;
use App\Models\ContractExpense;



class Contract extends Model
{
    use HasFactory, SoftDeletes;

    public $table= 'sys_contracts';
    public $primaryKey= 'id_contract';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_client',
        'value_month_contract', 
        'contract_expiration',
        'contract_expiration_day',
        'id_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id_client' => 'integer',
        'value_month_contract' => 'float', 
        'contract_expiration' => 'datetime',
        'id_status' => 'integer',
    ];

    public function files(){
        return $this->hasMany(ContractFile::class);
    }
    public function expense(){
        return $this->hasMany(ContractExpense::class);
    }
}