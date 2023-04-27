<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shippings extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'sys_shippings';

    protected $primaryKey = 'id_shipping';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'shipping_name',
        'shipping_corporate_name',
        'shipping_ie',
        'shipping_cep',
        'shipping_ibge',
        'shipping_address_street',
        'shipping_address_number',
        'shipping_address_district',
        'shipping_address_city',
        'shipping_address_state',
        'shipping_address_country',
        'shipping_active',
        'created_at',
        'created_by',
        'shipping_cnpj',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'shipping_name'            => 'string' ,
        'shipping_corporate_name'  => 'string' ,
        'shipping_ie'               => 'string',
        'shipping_cep'              => 'integer',
        'shipping_address_street'  => 'string',
        'shipping_address_number'   => 'integer',
        'shipping_address_district' => 'string',
        'shipping_address_city'    => 'string',
        'shipping_address_state'   => 'string' ,
        'shipping_address_country'  => 'string' ,
        'shipping_active'            => 'integer',
        'created_at'                => 'datetime',
        'created_by'                 => 'integer',
        'shipping_cnpj' => 'string',
    ];
}
