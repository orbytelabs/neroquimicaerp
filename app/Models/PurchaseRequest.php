<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseRequest extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_purchase_requests';

    protected $primaryKey = 'id_purchase_request';
    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'purchase_request_maxdate',
        'purchase_request_created_by',
        'id_stock',
        'purchase_request_buyer' ,
        'purshase_request_approved',
        'purshase_request_approved_by',
        'purchase_request_justify_provider',
        'purchase_request_status',
        'id_purchase_reason',
        'created_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'purchase_request_maxdate' => 'datetime',
        'purchase_request_created_by' => 'integer',
        'id_stock' => 'integer',
        'purchase_request_buyer'  => 'integer',
        'purshase_request_approved' => 'integer',
        'purshase_request_approved_by' => 'integer',
        'purchase_request_justify_provider' => 'string',
        'id_purchase_reason' => 'integer',
        'purchase_request_status' => 'integer',
        'created_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function purchaseProducts(){
        return $this->belongsToMany(PurchaseRequestProducts::class, 'sys_purchase_request_products', 'id_purchase_request', 'id_product');
    }
}
