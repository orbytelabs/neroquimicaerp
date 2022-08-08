<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Billets extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_billets';
    
    protected $primaryKey = 'id_billet';

    protected $fillable = [
        'billet_number',
        'billet_recipient',
        'billet_payer',
        'billet_number_barcode',
        'billet_value',
        'billet_maxdate',
        'billet_status',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_sale',
        'id_purchase_order',
        'id_cashbook'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'billet_number' => 'string',
        'billet_recipient' => 'string',
        'billet_payer' => 'string',
        'billet_number_barcode' => 'string',
        'billet_value' => 'float',
        'billet_maxdate' => 'datetime',
        'billet_status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'id_sale' => 'integer',
        'id_purchase_order' => 'integer',
        'id_cashbook' => 'integer'
    ];
}
