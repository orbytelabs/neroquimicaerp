<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipping_contacts extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_shipping_contacts';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'shipping_contact_name' ,
            'shipping_contact_email' ,
            'shipping_contact_phone',
            'shipping_contact_main',
            'shipping_contact_description',
            'created_at',
            'created_by'
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
            'shipping_contact_name' => 'string',
            'shipping_contact_email' => 'string',
            'shipping_contact_phone'  => 'integer',
            'shipping_contact_main'    => 'integer',
            'shipping_contact_description' => 'string',
            'id_shipping'   => 'integer',
            'created_at'  => 'datetime',
            'created_by'  => 'integer',

];
}
