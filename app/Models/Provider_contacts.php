<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Provider_contacts extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_provider_contacts';
        
                /**
                * The attributes that are mass assignable.
                *
                * @var array<int, string>
                */
                protected $fillable = [

                    'provider_contact_name',
                    'provider_contact_email',
                    'provider_contact_phone',
                    'provider_contact_main',
                    'provider_contact_description',
                    'id_provider',
                    'created_at',
                    'created_by',
                
                ];

                /**
                * The attributes that should be cast.
                *
                * @var array<string, string>
                */
                protected $casts = [
                
                    'provider_contact_name' => 'char',
                    'provider_contact_email' => 'char',
                    'provider_contact_phone'  => 'integer',
                    'provider_contact_main' => 'integer',
                    'provider_contact_description' => 'char',
                    'id_provider' => 'integer',
                    'created_at' => 'datetime',
                    'created_by' => 'integer',

        ];
}
