<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleBillet extends Model
{
    use HasFactory;

    public $table = 'sys_sale_billet';

    protected $primaryKey = 'id_sale_billet';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_billet_number',
        'sale_billet_recipient',
        'sale_billet_payer',
        'sale_billet_number_barcode',
        'sale_billet_value',
        'sale_billet_maxdate',
        'created_at',
        'updated_at',
        'id_sale'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sale_billet_number' => 'string',
        'sale_billet_recipient' => 'string',
        'sale_billet_payer' => 'string',
        'sale_billet_number_barcode' => 'string',
        'sale_billet_value' => 'float',
        'sale_billet_maxdate' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'id_sale' => 'integer'
    ];
}
