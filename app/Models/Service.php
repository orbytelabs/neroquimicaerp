<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ServiceExpense;


class Service extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_services';

    protected $primaryKey = 'id_service';

     /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [
        'service_name',
        'service_description',
        'service_percentage',
        'service_taxes',
        'service_inss',
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'service_name' => 'string',
        'service_description' => 'string',
        'service_percentage' => 'integer',
        'service_taxes' => 'float',
        'service_inss' => 'float',
    ];

    public function Expense(){
        return $this->hasMany(ServiceExpense::class);
    }
}
