<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Facades\Schema;

class mailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currentTimestamp = DB::raw("CURRENT_TIMESTAMP");

        $mail_model = [
            [
                'mail_model_subject' => 'Confirmação de cadastro',
                'mail_model_body' => 'Email de confirmação de cadastro teste. <br /> acesse o link para criar sua senha: http://186.248.195.195/resetPassword/**--user_token--**',
                'mail_model_type' => 1,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'mail_model_subject' => 'Recuperação de senha',
                'mail_model_body' => 'Email de recuperação de senha, seu token é: **--user_token--** <br /> acesse o link para desbloquear: http://186.248.195.195/resetPassword/**--user_token--**',
                'mail_model_type' => 2,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'mail_model_subject' => 'Cotação Neroquimica',
                'mail_model_body' => 'Email de confirmação da cotação.',
                'mail_model_type' => 3,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'mail_model_subject' => 'Cópia de venda Neroquimica',
                'mail_model_body' => 'Email de cópia da venda.',
                'mail_model_type' => 4,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'mail_model_subject' => 'Conta Bloqueada',
                'mail_model_body' => 'Olá! **--user_fname--** por segurança bloqueamos sua conta após 5 tentativa invalidas e esse de recuperação de senha foi gerado automaticamente. <br /> seu token é: **--user_token--** <br /> acesse o link para desbloquear: http://186.248.195.194/resetPassword/**--user_token--**',
                'mail_model_type' => 5,
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ]
        ];

        DB::table('sys_mail_models')->insert($mail_model);

    }
}
