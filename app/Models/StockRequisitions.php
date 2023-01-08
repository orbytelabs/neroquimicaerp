<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockRequisitions extends Model
{
    use HasFactory, SoftDeletes;

        public $table = 'sys_stock_requisitions';


        protected $primaryKey = 'id_stock_requisition';

        /**
        * The attributes that are mass assignable.
        *
        * @var array<int, string>
        */
        protected $fillable = [

            'stock_requisition_origin' ,
            'stock_requisition_destiny',
            'stock_requisition_requester',
            'stock_requisition_obs',
            'created_at',
            'is_production',
            'stock_requisition_status',
        
        ];

        /**
        * The attributes that should be cast.
        *
        * @var array<string, string>
        */
        protected $casts = [
        
        
            'stock_requisition_origin' => 'integer',
            'stock_requisition_destiny'  => 'integer',
            'stock_requisition_requester'  => 'integer',
            'stock_requisition_obs' => 'string',
            'created_at' => 'datetime',
            'is_production' => 'integer',
            'stock_requisition_status' => 'integer',
        ];
}
