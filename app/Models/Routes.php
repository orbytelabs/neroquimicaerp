<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Routes extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_routes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'route',
        'route_method',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'route' => 'string',
        'route_method' => 'string',
    ];

    public static function getToSelect(){
        $routes = Routes::selectRaw('route, id_route, route_method')->get()->toArray();
        $groups = [];
        $posics = [];
        
        foreach($routes as $index => $data){
            $pos = array_search($data['route'], $posics);
            
            if(is_numeric($pos)){
                array_push($groups[$pos]['children'], [
                    "id" => $data['id_route'],
                    "text" => $data['route']." - ".$data['route_method'],
                ]);
            }
            else{
                array_push($groups,[
                    "text" => $data['route'],
                    "children" => [
                        [
                            "id" => $data['id_route'],
                            "text" => $data['route']." - ".$data['route_method'],
                        ]
                    ]
                ]);

                array_push($posics, $data['route']);
            }
        }

        return $groups;
    }
}
