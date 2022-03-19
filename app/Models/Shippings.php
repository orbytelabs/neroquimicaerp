<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shippings extends Model
{
    use HasFactory, SoftDeletes;

    
    public $table = 'sys_shippings';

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
        'shipping_address_street',
        'shipping_addreess_number',
        'shipping_adderess_district',
        'shipping_address_city',
        'shipping_address_state',
        'shipping_address_coutry',
        'shipping_active',
        'created_at',
        'created_by'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'shipping_name'            => 'string' ,
        'shipping_corporate_name'  => 'string' ,
        'shipping_ie'               => 'integer',
        'shipping_cep'              => 'integer',
        'shipping_address_street'  => 'char',
        'shipping_addreess_number'   => 'integer',
        'shipping_adderess_district' => 'char',
        'shipping_address_city'    => 'char',
        'shipping_address_state'   => 'char' ,
        'shipping_address_coutry'  => 'char' ,
        'shipping_active'            => 'integer',
        'created_at'                => 'datetime',
        'created_by'                 => 'integer'
    ];
}
