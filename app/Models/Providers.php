<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Providers extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_providers';

    protected $primaryKey = 'id_provider';
    /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
      
   'provider_name',             
   'provider_corporate_name',   
   'provider_ie',                
   'provider_cep',          
   'provider_ibge',              
   'provider_address_street',  
   'provider_address_number',  
   'provider_address_district',
   'provider_address_city',     
   'provider_address_state',     
   'provider_address_country',   
   'provider_cnpj',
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
   'provider_ie'                => 'string',
   'provider_cep'               => 'integer',
   'provider_address_street'   => 'string',
   'provider_address_number'   => 'integer',
   'provider_address_district'=> 'string',
   'provider_address_city'     => 'string',
   'provider_address_state'    => 'string',
   'provider_address_country'   => 'string',
   'provider_cnpj' => 'string',
   'provider_active'           => 'integer',
   'created_at'                => 'datetime',
   'created_by'                => 'integer',
    
  ];

  
}
