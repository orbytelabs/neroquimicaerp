<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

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

        // Criar usuarios
        $users = [
            [
                'user_f_name'               => 'super_admin',
                "user_s_name"              => "Super Admin",
                'user_cpf'          => '123456789',
                "user_email"             => "super@admin.com",
                'username'              => 'super_admin',
                "user_password"          => bcrypt("123456"),
                'user_attempts'         => 1,
                'user_api_token'        => '1234123',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
                'created_by' => 1,
                // 'id_status' => 1,
                // 'id_department' => 1,
            ],
            // [
            //     "user_f_name"              => "Teste",
            //     "user_s_name"              => "Teste",
            //     'user_cpf'          => '123456789',
            //     "user_email"             => "teste@email.com",
            //     'username'              => 'user_teste',
            //     "user_password"          => bcrypt("123456"),
            //     'user_attempts'         => 1,
            //     'user_api_token'        => '1234123',
            //     "created_at"        => $currentTimestamp,
            //     "updated_at"        => $currentTimestamp,
            //     'created_by' => 1,
            //     'id_status' => 1,
            //     // 'id_department' => 1,
            // ],
        ];
        DB::table("sys_users")->insert($users);
    }
}
