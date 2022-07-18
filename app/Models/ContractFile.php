<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractFile extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_contract_files';
    public $primaryKey = 'id_contract_file';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'contract_file',
        'status',
        'id_contract'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        
        'contract_file' => 'string',
        'status' => 'integer',
        'id_contract' => 'integer',
    ];

    public function files()
        {
            return $this->belongsTo(Contract::class);
        }  


}
