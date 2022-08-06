<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Routes extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'sys_routes';

    protected $primaryKey = 'id_route';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'route',
        'route_method',
        'group',
        'route_menu',
        'route_menu_class',
        'route_menu_group',
        'route_menu_icon',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'route' => 'string',
        'route_method' => 'string',
        'route_group' => 'string',
        'route_name' => 'string',
        'route_menu_class' => 'string',
        'route_menu_group' => 'string',
        'route_menu_icon' => 'string',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'sys_users_access', 'id_route', 'id_user');
    }

    public static function getToSelect($search){
        $routes = Routes::selectRaw('route, id_route, route_method, route_group, route_name')
        ->whereRaw('route_name like "%'.$search.'%"')->get()->toArray();

        $groups = [];
        $posics = [];
        $i = 0;
        
        foreach($routes as $index => $data){
            $pos = array_search($data['route_group'], $posics);
            
            if(is_numeric($pos)){
                array_push($groups[$pos]['children'], [
                    "id" => $data['id_route'],
                    "text" => $data['route_name'],
                ]);
            }
            else{
                $i++;
                array_push($groups,[
                    "id" => $i,
                    "text" => $data['route_group'],
                    "children" => [
                        [
                            "id" => $data['id_route'],
                            "text" => $data['route_name'],
                        ]
                    ]
                ]);

                array_push($posics, $data['route_group']);
            }
        }

        return $groups;
    }
}
