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

        $status = [
            [
                'status_description' => 'Aguardando Confirmação',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'status_description' => 'Ativo',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'status_description' => 'Inativo',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'status_description' => 'Aguardando dados de pagamento',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ],
            [
                'status_description' => 'NF Gerada',
                "created_at"        => $currentTimestamp,
                "updated_at"        => $currentTimestamp,
            ]
        ];

        DB::table("sys_status")->insert($status);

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
                'id_status' => 2,
            ],
        ];
        DB::table("sys_users")->insert($users);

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

        $user_permission = [[
            'id_user' => 1,
            'id_route' => 1,
            "created_at"        => $currentTimestamp,
            "updated_at"        => $currentTimestamp,
        ]];

        DB::table('sys_users_access')->insert($user_permission);

        $mail_model = [[
            'mail_model_subject' => 'Confirmação de cadastro',
            'mail_model_body' => 'Email de confirmação de cadastro teste.',
            'mail_model_type' => 1,
            "created_at"        => $currentTimestamp,
            "updated_at"        => $currentTimestamp,
        ]];

        DB::table('sys_mail_models')->insert($mail_model);

        $shipping = [[
            'shipping_name' => 'teste',
            'shipping_corporate_name' => 'teste',
            'shipping_ie' => 123,
            'shipping_cep' => 31370210,
            'shipping_address_street' => 'Rua Arnoldo Wolff Gaensly',
            'shipping_address_number' => 514,
            'shipping_address_district' => 'Atuba',
            'shipping_address_city' => 'Curitiba',
            'shipping_address_state' => 'PR',
            'shipping_address_country' => 'Brasil',
            'shipping_active' => 1,
            'created_by' => 1,
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('sys_shippings')->insert($shipping);

        $provider = [[
            'provider_name' => 'teste',
            'provider_corporate_name' => 'teste',
            'provider_ie' => 123,
            'provider_cep' => 31370210,
            'provider_address_street' => 'Rua Arnoldo Wolff Gaensly',
            'provider_address_number' => 514,
            'provider_address_district' => 'Atuba',
            'provider_address_city' => 'Curitiba',
            'provider_address_state' => 'PR',
            'provider_address_country' => 'Brasil',
            'provider_active' => 1,
            'created_by' => 1,
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('sys_providers')->insert($provider);

        $provider_rate =[[
            'provider_rate_product' => 1,
            'provider_rate_delivery' => 4,
            'provider_rate_attendance' => 5,
            'id_provider' => 1,
            'created_by' => 1,
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('provider_rates')->insert($provider_rate);

        $shipping_rate = [[
            'shipping_rate_time' => 3,
            'shipping_rate_attendance' => 5,
            'id_shipping' => 1,
            'created_by' => 1,
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('shipping_rates')->insert($shipping_rate);

        $product_category = [[
            'product_category_name' => 'teste',
            'product_category_active' => 1,
            'product_category_depreciation' => 20,
            'product_category_lifespan' => 20,
            'created_by' => 1,
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('sys_product_categorys')->insert($product_category);

        $product_type = [
            [
                'product_type_name' => 'Produto Final',
                'product_type_active' => 1,
                'product_type_composition' => 1,
                'product_patrimony' => 0,
                'product_type_packing' => 0,
                'created_by' => 1,
                "created_at" => $currentTimestamp,
                "updated_at" => $currentTimestamp,
            ],
            [
                'product_type_name' => 'Embalagem',
                'product_type_active' => 1,
                'product_type_composition' => 0,
                'product_patrimony' => 0,
                'product_type_packing' => 1,
                'created_by' => 1,
                "created_at" => $currentTimestamp,
                "updated_at" => $currentTimestamp,
            ],
            [
                'product_type_name' => 'Patrimônio',
                'product_type_active' => 1,
                'product_type_composition' => 0,
                'product_patrimony' => 1,
                'product_type_packing' => 0,
                'created_by' => 1,
                "created_at" => $currentTimestamp,
                "updated_at" => $currentTimestamp,
            ],
            [
                'product_type_name' => 'Composição',
                'product_type_active' => 1,
                'product_type_composition' => 0,
                'product_patrimony' => 0,
                'product_type_packing' => 0,
                'created_by' => 1,
                "created_at" => $currentTimestamp,
                "updated_at" => $currentTimestamp,
            ]
        ];
        

        DB::table('sys_product_types')->insert($product_type);

        $notification_type = [[
            'notification_type_name' => 'Cadastrar'
        ]];

        DB::table('notification_types')->insert($notification_type);

        $company = [[
            'company_name' => 'Nero Química Produtos e Serviços',
            'company_phone' => '3135351880',
            'company_address' => 'R. Oito, 197 - Londrina, Mateus Leme - MG, 35670-000',
            'company_smtp_port' => '587', //465
            'company_smtp_host' => 'smtp.gmail.com',
            'company_email' => 'teste',
            'company_email_password' => 'teste',
            'company_cnpj' => '21.959.857/0001-03',
            'company_ie' => 1,
            'company_service_charge' => 1,
            'company_pis' => 1,
            'company_irpj' => 1,
            'company_csll' => 1,
            'company_cofins' => 1,
            'company_cep' => '35670-000',
            'company_street' => 'R. Oito',
            'company_city' => 'Mateus Leme',
            'company_number' => 197,
            'company_district' => 'Londrina',
            'company_state' => 'MG',
            'company_country' => 'Brasil',
            "created_at" => $currentTimestamp,
            "updated_at" => $currentTimestamp,
        ]];

        DB::table('sys_company')->insert($company);

        $cost_center = [
            
            [
                'cost_center_name' => 'Sistema',
                'cost_center_active' => 1, 
                'cost_center_spending_goal' => 0,
                'cost_center_profit_goal' => 0,
                'cost_center_description' => 'Centro de custo do Sistema',
            ],
            [
                'cost_center_name' => 'Almoxarifado',
                'cost_center_active' => 1, 
                'cost_center_spending_goal' => 0,
                'cost_center_profit_goal' => 0,
                'cost_center_description' => 'Centro de custo do Almoxarifado',
            ]
        ];

        DB::table('sys_cost_center')->insert($cost_center);

        $department = [
            [
                'department_name' => 'Sistema',
                'department_active' => 1,
                'department_description' => 'Sistema',
                'id_cost_center' => 1,
            ],
            [
                'department_name' => 'Almoxarifado',
                'department_active' => 1,
                'department_description' => 'Almoxarifado',
                'id_cost_center' => 2,
            ]
        ];

        DB::table('sys_departments')->insert($department);

        $stock = [
            [
                'stock_name' => 'Produção',
                'stock_description' => 'Estoque de produção',
                'id_department' => 1,
                'stock_active' => 1,
            ],
            [
                'stock_name' => 'Venda',
                'stock_description' => 'Estoque de venda',
                'id_department' => 1,
                'stock_active' => 1,
            ],
            [
                'stock_name' => 'Estoque de descarte',
                'stock_description' => 'Descarte',
                'id_department' => 1,
                'stock_active' => 1,
            ],
            [
                'stock_name' => 'Almoxarifado Central',
                'stock_description' => 'Almoxarifado',
                'id_department' => 2,
                'stock_active' => 1,
            ]
        ];

        DB::table('sys_stock')->insert($stock);
    }
}
