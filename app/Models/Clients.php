<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clients extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_clients';

    protected $primaryKey = 'id_client';

    protected $fillable = [
        'client_name',
        'client_corporate_name',
        'client_ie',
        'client_cep',
        'client_ibge',
        'client_address_street',
        'client_address_number',
        'client_address_district',
        'client_address_city',
        'client_address_state',
        'client_address_country',
        'client_active' ,
        'client_cnpj',
        'created_at',
        'created_by',
        'deleted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [

        'client_name' => 'string',
        'client_corporate_name' => 'string',
        'client_ie' => 'string',
        'client_cep' => 'integer',
        'client_address_street' => 'string',
        'client_address_number' => 'integer',
        'client_address_district' => 'string',
        'client_address_city' => 'string',
        'client_address_state'  => 'string',
        'client_address_country' => 'string',
        'client_cnpj' => 'string',
        'client_active' =>  'integer',
        'created_at' => 'datetime',
        'created_by' => 'integer',
        'deleted_at' => 'datetime',
    ];


 
}
