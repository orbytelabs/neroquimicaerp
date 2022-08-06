<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Facades\Schema;

class routeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currentTimestamp = DB::raw("CURRENT_TIMESTAMP");

        $route = [
            [
                'route' => 'all',
                'route_method' => 'all',
                'route_group' => 'Todas',
                'route_name' => 'Todas',
                'route_menu_group' => null,
                'route_menu_icon' => null,
                'route_menu' => 0,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'route' => 'users.create',
                'route_method' => 'get',
                'route_group' => 'Usuarios',
                'route_name' => 'Tela de Criação de Usuarios',
                'route_menu_group' => null,
                'route_menu_icon' => null,
                'route_menu' => 0,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'route' => 'users.store',
                'route_method' => 'post',
                'route_group' => 'Usuarios',
                'route_name' => 'Criação de Usuarios',
                'route_menu_group' => null,
                'route_menu_icon' => null,
                'route_menu' => 0,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'route' => 'purchase_budget.index',
                'route_method' => 'get',
                'route_group' => 'Orçamento de Compra',
                'route_name' => 'Realizar Orçamento',
                'route_menu_group' => null,
                'route_menu_icon' => null,
                'route_menu' => 0,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ]
        ];

        DB::table('sys_routes')->insert($route);
    }
}
