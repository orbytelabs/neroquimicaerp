<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReason extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_purchase_reasons';

    protected $primaryKey = 'id_purchase_reason';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [

        'purchase_reason_name',
        'purchase_reason_description',
        'created_by',
        'deleted_at',
        'created_at',
        'updated_at',
    
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [

        'purchase_reason_name' => 'string',
        'purchase_reason_description' => 'string',
        'created_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}
