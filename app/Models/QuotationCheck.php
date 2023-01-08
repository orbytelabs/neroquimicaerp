<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationCheck extends Model
{
    use HasFactory;

    public $table = 'sys_quotation_check';

    protected $primaryKey = 'id_quotation_check';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'quotation_check_number',
        'quotation_check_value',
        'quotation_check_maxdate',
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
        'quotation_check_number' => 'string',
        'quotation_check_value' => 'float',
        'quotation_check_maxdate' => 'datetime',
        'id_quotation' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
