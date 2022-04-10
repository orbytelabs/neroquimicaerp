<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Providers extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_providers';
    /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
      
   'provider_name',             
   'provider_corporate_name',   
   'provader_ie',                
   'provider_cep',              
   'provider_address_street',  
   'provider_addreess_number',  
   'provider_adderess_district',
   'provider_address_city',     
   'provider_address_state',     
   'provider_address_coutry',   
   'provider_active',           
   'created_at',              
   'created_by'               
  ];

  /**
   * The attributes that should be cast.
   *
   * @var array<string, string>
   */
  protected $casts = [
      
   'provider_name'             => 'string',
   'provider_corporate_name'   => 'string',
   'provader_ie'                => 'integer',
   'provider_cep'               => 'integer',
   'provider_address_street'   => 'string',
   'provider_addreess_number'   => 'integer',
   'provider_adderess_district'=> 'string',
   'provider_address_city'     => 'char',
   'provider_address_state'    => 'char',
   'provider_address_coutry'   => 'char',
   'provider_active'           => 'integer',
   'created_at'                => 'datetime',
   'created_by'                => 'integer',
    
  ];

  
}
