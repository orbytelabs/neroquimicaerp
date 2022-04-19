<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Facades\Schema;

class SetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currentTimestamp = DB::raw("CURRENT_TIMESTAMP");

        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Criar usuarios
        $users = [
            [
                'user_f_name'               => 'root',
                "user_s_name"              => "roor",
                'user_cpf'          => '123456789',
                "user_email"             => "super@admin.com",
                'username'              => 'root',
                "password"          => bcrypt("123456"),
                'user_attempts'         => 1,
                'user_api_token'        => '1234123',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
                'created_by' => 1,
            ],
        ];
        DB::table("sys_users")->insert($users);

        $route = [[
            'route' => 'all',
            'route_method' => 'all',
            "created_at"        => $currentTimestamp,
            "updated_at"        => $currentTimestamp,
        ]];

        DB::table('sys_routes')->insert($route);

        $user_permission = [[
            'id_user' => 1,
            'id_route' => 1,
            "created_at"        => $currentTimestamp,
            "updated_at"        => $currentTimestamp,
        ]];

        DB::table('sys_users_access')->insert($user_permission);

        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Schema::enableForeignKeyConstraints();
    }
}
