<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationBillet extends Model
{
    use HasFactory;

    public $table = 'sys_quotation_billet';

    protected $primaryKey = 'id_quotation_billet';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'quotation_billet_number',
        'quotation_billet_value',
        'quotation_billet_maxdate',
        'id_quotation',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quotation_billet_number' => 'string',
        'quotation_billet_value' => 'float',
        'quotation_billet_maxdate' => 'datetime',
        'id_quotation' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
