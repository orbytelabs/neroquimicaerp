<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Purchase_requests extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_purchase_requests';
        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'created_at',
            'purchase_request_maxdate',
            'purchase_request_buyer' ,
            'purshase_request_aprroved',
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
            'created_at' => 'datetime',
            'purchase_request_maxdate' => 'datetime',
            'purchase_request_buyer' => 'integer',
            'purshase_request_aprroved' => 'integer',

];
}
