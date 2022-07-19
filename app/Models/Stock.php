<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\StockUserAccess;

class Stock extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_stock';

    protected $primaryKey = 'id_stock';

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    protected $fillable = [

        'stock_name',
        'stock_description',
        'id_department',
        'stock_active',
        'deleted_at',
    
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
    
        'stock_name' => 'string',
        'stock_description' => 'string',
        'id_department' => 'integer',
        'stock_active' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function stockAccess(){
        return $this->belongsToMany(StockUserAccess::class, 'sys_stock_user_accesses', 'id_stock', 'id_user');
    }

    public static function getByUserPermissionToPurchaseRequest($user_id, $search){
        $routes = Stock::selectRaw('stock_name, sys_stock.id_stock, department_name')
        ->join('sys_departments', 'sys_stock.id_department', '=', 'sys_departments.id_department')
        ->join('sys_stock_user_accesses as ssua', 'sys_stock.id_stock', '=', 'ssua.id_stock')
        ->where('ssua.id_user', $user_id)
        ->whereIn('ssua.stock_user_access_permission', [1,3])
        ->whereNotIn('sys_stock.id_stock', [1, 2, 3])
        ->whereRaw('stock_name like "%'.$search.'%"')->get()->toArray();

        $groups = [];
        $posics = [];
        $i = 0;
        
        foreach($routes as $index => $data){
            $pos = array_search($data['department_name'], $posics);
            
            if(is_numeric($pos)){
                array_push($groups[$pos]['children'], [
                    "id" => $data['id_stock'],
                    "text" => $data['stock_name'],
                ]);
            }
            else{
                $i++;
                array_push($groups,[
                    "id" => $i,
                    "text" => $data['department_name'],
                    "children" => [
                        [
                            "id" => $data['id_stock'],
                            "text" => $data['stock_name'],
                        ]
                    ]
                ]);

                array_push($posics, $data['department_name']);
            }
        }

        return $groups;
    }
}
