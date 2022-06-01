<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes(["verify" => true]);

// Route::get("/", function () {
//     return redirect(route("home"));
// });

Route::get('/logout', ['as' => 'logout', 'uses' => 'Auth\LoginController@logout']);
Route::get('/', ["as" => 'index', "uses" => 'Auth\LoginController@login']);
Route::get('/login', ["as" => 'login', "uses" => 'Auth\LoginController@login']);
Route::post('/login', ["as" => 'authenticate', "uses" => 'Auth\LoginController@authenticate']);
Route::post('/forgot_password', ["as" => 'forgotPassword', "uses" => 'Auth\ForgotPasswordController@forgotPassword']);
Route::get('/resetPassword/{token}', ["as" => 'resetPassword', "uses" => 'Auth\ResetPasswordController@resetPassword']);
Route::post('/change_password', ["as" => 'changePassword', "uses" => 'Auth\ResetPasswordController@changePassword']);
Route::get('/alterar_senha', ["as" => 'reset_password_view', "uses" => 'Auth\ResetPasswordController@resetPasswordView']);

Route::group(["middleware" => "auth"], function () {
    Route::get("/home", ["as" => "home", "uses" => "HomeController@index"]);
    Route::get('/consultar_cnpj', ["as" => "consultar_cnpj", "uses" => "GerenalController@consultarCnpj"]);

    // User
    Route::group(["prefix" => "users"], function () {
        Route::get("/",                                            ["as" => "users.index",   "uses" => "UserController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                        ["as" => "users.list",   "uses" => "UserController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "users.create",  "uses" => "UserController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "users.store",   "uses" => "UserController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{user_id}",                                   ["as" => "users.show",    "uses" => "UserController@show", 'middleware'    =>  ['hasPermission']]);
        Route::post("/{user_id}",                                  ["as" => "users.update",  "uses" => "UserController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{user_id}",                                ["as" => "users.destroy", "uses" => "UserController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{user_id}/edit",                              ["as" => "users.edit",    "uses" => "UserController@edit", 'middleware'    =>  ['hasPermission']]);        
        Route::get('/hasPermission',                               ["as" => "users.hasPermission", "uses" => "UserController@hasPermission", 'middleware' => ['hasPermission']]);
    });

    // Bank Accounts
    Route::group(["prefix" => "bank_accounts"], function () {
        Route::get("/",                                            ["as" => "bank_accounts.index",   "uses" => "BankAccountsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "bank_accounts.create",  "uses" => "BankAccountsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "bank_accounts.store",   "uses" => "BankAccountsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{account_id}",                                   ["as" => "bank_accounts.show",    "uses" => "BankAccountsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{account_id}",               ["as" => "bank_accounts.update",  "uses" => "BankAccountsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{account_id}",                                ["as" => "bank_accounts.destroy", "uses" => "BankAccountsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{account_id}/edit",                              ["as" => "bank_accounts.edit",    "uses" => "BankAccountsController@edit", 'middleware'    =>  ['hasPermission']]);        
    });

    // Cost Center
    Route::group(["prefix" => "cost_center"], function () {
        Route::get("/",                                            ["as" => "cost_center.index",   "uses" => "CostCenterController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                            ["as" => "cost_center.list",   "uses" => "CostCenterController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getToSelect",                                            ["as" => "cost_center.getToSelect", "uses" => "CostCenterController@getToSelect", 'middleware' => ['hasPermission']]);
        Route::get("/create",                                      ["as" => "cost_center.create",  "uses" => "CostCenterController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "cost_center.store",   "uses" => "CostCenterController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{cost_center_id}",                                   ["as" => "cost_center.show",    "uses" => "CostCenterController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{cost_center_id}",               ["as" => "cost_center.update",  "uses" => "CostCenterController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{cost_center_id}",                                ["as" => "cost_center.destroy", "uses" => "CostCenterController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{cost_center_id}/edit",                              ["as" => "cost_center.edit",    "uses" => "CostCenterController@edit", 'middleware'    =>  ['hasPermission']]);        
    });

    // Stock
    Route:: group(["prefix" => "stocks"], function (){
        Route::get("/",                                            ["as" => "stocks.index", "uses" => "StockController@index", 'middleware' => ['hasPermission']]);
        Route::get("/getToSelect",                                 ["as" => "stocks.getToSelect", "uses" => "StockController@getToSelect", 'middleware' => ['hasPermission']]);
        Route::get("/list",                                        ["as" => "stocks.list",   "uses" => "StockController@list", 'middleware'   =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "stocks.store", "uses" => "StockController@store", 'middleware' => ['hasPermission']]);
        Route::get("/{id_stock}",                                  ["as" => "stocks.show", "uses" => "StockController@show", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_stock}",              ["as" => "stocks.update", "uses" => "StockController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_stock}",                               ["as" => "stocks.delete", "uses" => "StockController@destroy", 'middleware' => ['hasPermission']]);
    });

    // Clients
    Route::group(["prefix" => "clients"], function () {
        Route::get("/",                                            ["as" => "clients.index",   "uses" => "ClientsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                            ["as" => "clients.list",   "uses" => "ClientsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "clients.create",  "uses" => "ClientsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "clients.store",   "uses" => "ClientsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{client_id}",                                   ["as" => "clients.show",    "uses" => "ClientsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{client_id}",               ["as" => "clients.update",  "uses" => "ClientsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{client_id}",                                ["as" => "clients.destroy", "uses" => "ClientsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{client_id}/edit",                              ["as" => "clients.edit",    "uses" => "ClientsController@edit", 'middleware'    =>  ['hasPermission']]);        

        Route::group(["prefix" => "{client_id}/contacts"], function () {
            Route::get("/",                                            ["as" => "client_contacts.index",   "uses" => "ClientContactsController@index", 'middleware'   =>  ['hasPermission']]);
            Route::get("/list",                                            ["as" => "client_contacts.list",   "uses" => "ClientContactsController@list", 'middleware'   =>  ['hasPermission']]);
            Route::get("/create",                                      ["as" => "client_contacts.create",  "uses" => "ClientContactsController@create", 'middleware'  =>  ['hasPermission']]);
            Route::post("/",                                           ["as" => "client_contacts.store",   "uses" => "ClientContactsController@store", 'middleware'   =>  ['hasPermission']]);
            Route::get("/{contact_id}",                                   ["as" => "client_contacts.show",    "uses" => "ClientContactsController@show", 'middleware'    =>  ['hasPermission']]);
            Route::match(["put", "patch"], "/{contact_id}",               ["as" => "client_contacts.update",  "uses" => "ClientContactsController@update", 'middleware'  =>  ['hasPermission']]);
            Route::delete("/{contact_id}",                                ["as" => "client_contacts.destroy", "uses" => "ClientContactsController@destroy", 'middleware' =>  ['hasPermission']]);
            Route::get("/{contact_id}/edit",                              ["as" => "client_contacts.edit",    "uses" => "ClientContactsController@edit", 'middleware'    =>  ['hasPermission']]);        
        });
    });

    
    // Provider
    Route:: group(["prefix" => "providers"], function (){
        Route::get("/",                                            ["as" => "providers.index", "uses" => "ProvidersController@index", 'middleware' => ['hasPermission']]);
        Route::get("/list",                                            ["as" => "providers.list",   "uses" => "ProvidersController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "providers.create", "uses" => "ProvidersController@create", 'middleware' => ['hasPermission']]);
        Route::post("/",                                           ["as" => "providers.store", "uses" => "ProvidersController@store", 'middleware' => ['hasPermission']]);
        Route::get("/{id_provider}",                                  ["as" => "providers.show", "uses" => "ProvidersController@show", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_provider}",              ["as" => "providers.update", "uses" => "ProvidersController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_provider}",                               ["as" => "providers.delete", "uses" => "ProvidersController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id_provider}/edit",                             ["as" => "providers.edit", "uses" => "ProvidersController@edit", 'middleware' => ['hasPermission']]);

        Route::group(["prefix" => "{id_provider}/contacts"], function () {
            Route::get("/",                                            ["as" => "provider_contacts.index",   "uses" => "ProviderContactsController@index", 'middleware'   =>  ['hasPermission']]);
            Route::get("/list",                                            ["as" => "provider_contacts.list",   "uses" => "ProviderContactsController@list", 'middleware'   =>  ['hasPermission']]);
            Route::get("/create",                                      ["as" => "provider_contacts.create",  "uses" => "ProviderContactsController@create", 'middleware'  =>  ['hasPermission']]);
            Route::post("/",                                           ["as" => "provider_contacts.store",   "uses" => "ProviderContactsController@store", 'middleware'   =>  ['hasPermission']]);
            Route::get("/{contact_id}",                                   ["as" => "provider_contacts.show",    "uses" => "ProviderContactsController@show", 'middleware'    =>  ['hasPermission']]);
            Route::match(["put", "patch"], "/{contact_id}",               ["as" => "provider_contacts.update",  "uses" => "ProviderContactsController@update", 'middleware'  =>  ['hasPermission']]);
            Route::delete("/{contact_id}",                                ["as" => "provider_contacts.destroy", "uses" => "ProviderContactsController@destroy", 'middleware' =>  ['hasPermission']]);
            Route::get("/{contact_id}/edit",                              ["as" => "provider_contacts.edit",    "uses" => "ProviderContactsController@edit", 'middleware'    =>  ['hasPermission']]);        
        });
        
    });

    // Department
    Route:: group(["prefix" => "department"], function (){
        Route::get("/",                                            ["as" => "department.index", "uses" => "DepartmentController@index", 'middleware' => ['hasPermission']]);
        Route::get("/getToSelect",                                            ["as" => "department.getToSelect", "uses" => "DepartmentController@getToSelect", 'middleware' => ['hasPermission']]);
        Route::get("/list",                                            ["as" => "department.list",   "uses" => "DepartmentController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "department.create", "uses" => "DepartmentController@create", 'middleware' => ['hasPermission']]);
        Route::post("/",                                           ["as" => "department.store", "uses" => "DepartmentController@store", 'middleware' => ['hasPermission']]);
        Route::get("/{id_department}",                                  ["as" => "department.show", "uses" => "DepartmentController@show", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_department}",              ["as" => "department.update", "uses" => "DepartmentController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_department}",                               ["as" => "department.delete", "uses" => "DepartmentController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id_department}/edit",                             ["as" => "department.edit", "uses" => "DepartmentController@edit", 'middleware' => ['hasPermission']]);
        
    });

    // Transactions
    Route::group(["prefix" => "transations"], function () {
        Route::get("/{account_id}",                                            ["as" => "transations.index",   "uses" => "BankAccountTransationsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{account_id}",                                            ["as" => "transations.list",   "uses" => "BankAccountTransationsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "transations.create",  "uses" => "BankAccountTransationsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "transations.store",   "uses" => "BankAccountTransationsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{transation_id}",                                   ["as" => "transations.show",    "uses" => "BankAccountTransationsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{transation_id}",               ["as" => "transations.update",  "uses" => "BankAccountTransationsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{transation_id}",                                ["as" => "transations.destroy", "uses" => "BankAccountTransationsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{transation_id}/edit",                              ["as" => "transations.edit",    "uses" => "BankAccountTransationsController@edit", 'middleware'    =>  ['hasPermission']]);        
    });

    // Products
    Route::group(["prefix" => "products"], function () {
        Route::get("/",                                            ["as" => "products.index",   "uses" => "ProductsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                            ["as" => "products.list",   "uses" => "ProductsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "products.create",  "uses" => "ProductsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "products.store",   "uses" => "ProductsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{product_id}",                                   ["as" => "products.show",    "uses" => "ProductsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{product_id}",               ["as" => "products.update",  "uses" => "ProductsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{product_id}",                                ["as" => "products.destroy", "uses" => "ProductsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{product_id}/edit",                              ["as" => "products.edit",    "uses" => "ProductsController@edit", 'middleware'    =>  ['hasPermission']]);        
    });

    // Shippings
    Route::group(["prefix" => "shippings"], function () {
        Route::get("/",                                            ["as" => "shippings.index",   "uses" => "ShippingsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                            ["as" => "shippings.list",   "uses" => "ShippingsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "shippings.create",  "uses" => "ShippingsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "shippings.store",   "uses" => "ShippingsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{shipping_id}",                                   ["as" => "shippings.show",    "uses" => "ShippingsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{shipping_id}",               ["as" => "shippings.update",  "uses" => "ShippingsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{shipping_id}",                                ["as" => "shippings.destroy", "uses" => "ShippingsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{shipping_id}/edit",                              ["as" => "shippings.edit",    "uses" => "ShippingsController@edit", 'middleware'    =>  ['hasPermission']]);        

        Route::group(["prefix" => "{shipping_id}/contacts"], function () {
            Route::get("/",                                            ["as" => "shipping_contacts.index",   "uses" => "ShippingContactsController@index", 'middleware'   =>  ['hasPermission']]);
            Route::get("/list",                                            ["as" => "shipping_contacts.list",   "uses" => "ShippingContactsController@list", 'middleware'   =>  ['hasPermission']]);
            Route::get("/create",                                      ["as" => "shipping_contacts.create",  "uses" => "ShippingContactsController@create", 'middleware'  =>  ['hasPermission']]);
            Route::post("/",                                           ["as" => "shipping_contacts.store",   "uses" => "ShippingContactsController@store", 'middleware'   =>  ['hasPermission']]);
            Route::get("/{contact_id}",                                   ["as" => "shipping_contacts.show",    "uses" => "ShippingContactsController@show", 'middleware'    =>  ['hasPermission']]);
            Route::match(["put", "patch"], "/{contact_id}",               ["as" => "shipping_contacts.update",  "uses" => "ShippingContactsController@update", 'middleware'  =>  ['hasPermission']]);
            Route::delete("/{contact_id}",                                ["as" => "shipping_contacts.destroy", "uses" => "ShippingContactsController@destroy", 'middleware' =>  ['hasPermission']]);
            Route::get("/{contact_id}/edit",                              ["as" => "shipping_contacts.edit",    "uses" => "ShippingContactsController@edit", 'middleware'    =>  ['hasPermission']]);        
        });
    });

    // Shipping rates
    Route::group(["prefix" => "shipping_rates"], function () {
        Route::get("/index/{shipping_id}",                                            ["as" => "shipping_rates.index",   "uses" => "ShippingRatesController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{shipping_id}",                                            ["as" => "shipping_rates.list",   "uses" => "ShippingRatesController@list", 'middleware'   =>  ['hasPermission']]);
    });

    // Provider rates
    Route::group(["prefix" => "provider_rates"], function () {
        Route::get("/index/{provider_id}",                                            ["as" => "provider_rates.index",   "uses" => "ProviderRatesController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{provider_id}",                                            ["as" => "provider_rates.list",   "uses" => "ProviderRatesController@list", 'middleware'   =>  ['hasPermission']]);
    });
    
    // Routes
    Route::group(["prefix" => "routes"], function () {
        Route::get("/getToSelect",                                            ["as" => "routes.getToSelect",   "uses" => "RoutesController@getToSelect", 'middleware'   =>  ['hasPermission']]);
    });

    // Product Category
    Route::group(["prefix" => "product_category"], function () {
        Route::get("/getToSelect",                                            ["as" => "product_category.getToSelect",   "uses" => "ProductCategorysController@getToSelect", 'middleware'   =>  ['hasPermission']]);
        Route::get("/",                                                       ["as" => "product_category.index", "uses" => "ProductCategorysController@index", 'middleware'   =>    ['hasPermission']]);
        Route::get("/list",                                                   ["as" => "product_category.list", "uses" => "ProductCategorysController@list", 'middleware'   =>      ['hasPermission']]);
        Route::get("/create",                                                 ["as" => "product_category.create",  "uses" => "ProductCategorysController@create" , 'middleware'  => ['hasPermission']]);
        Route::post("/store",                                                 ["as" => "product_category.store",   "uses" => "ProductCategorysController@store", 'middleware' =>    ['hasPermission']]);
        Route::delete("/{id_product_category}",                               ["as" => "product_category.delete",   "uses" => "ProductCategorysController@destroy", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_product_category}",              ["as" => "product_category.update",    "uses" => "ProductCategorysController@update", 'middleware' => ['hasPermission']]);
        Route::get("/{id_product_category}/edit",                             ["as" => "product_category.edit",      "uses" => "ProductCategorysController@update", 'middleware' => ['hasPermission']]);
    });

    // Product Type
    Route::group(["prefix" => "product_type"], function () {
        Route::get("/getToSelect",                                            ["as" => "product_type.getToSelect",   "uses" => "ProductTypesController@getToSelect", 'middleware'   =>  ['hasPermission']]);
        Route::get("/",                                                       ["as" => "product_type.index", "uses" => "ProductTypesController@index", 'middleware'   =>                ['hasPermission']]);
        Route::get("/list",                                                   ["as" => "product_type.list", "uses" => "ProductTypesController@list", 'middleware'   =>                  ['hasPermission']]);
        Route::get("/create",                                                 ["as" => "product_type.create",  "uses" => "ProductTypesController@create" , 'middleware'  =>             ['hasPermission']]);
        Route::post("/",                                                      ["as" => "product_type.store",   "uses" => "ProductTypesController@store", 'middleware'   =>              ['hasPermission']]);
        Route::delete("/{id_product_type}",                                   ["as" => "product_type.destroy", "uses" => "ProductTypesController@destroy" , 'middleware' =>            ['hasPermission']]);
        Route::get("/{id_product_type}/edit",                                 ["as" => "product_type.edit",    "uses" => "ProductTypesController@edit", 'middleware'    =>              ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_product_type}",                  ["as" => "product_type.update",  "uses" => "ProductTypesController@update", 'middleware'  =>              ['hasPermission']] );
    });

    // Notification Type
    Route::group(["prefix" => "notification_type"], function () {
        Route::get("/getToSelect",                                            ["as" => "notification_type.getToSelect",   "uses" => "NotificationTypeController@getToSelect", 'middleware'   =>  ['hasPermission']]);
    });

    // MailModels
    Route::group(["prefix" => "mailModels"], function () {
        Route::get("/list",                                            ["as" => "mailModels.list",   "uses" => "MailModelsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{mail_model_id}/edit",                                            ["as" => "mailModels.edit",   "uses" => "MailModelsController@edit", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{mail_model_id}",                                            ["as" => "mailModels.update",   "uses" => "MailModelsController@update", 'middleware'   =>  ['hasPermission']]);
    });

    // Notifications
    Route::group(["prefix" => "notifications"], function () {
        Route::get("/list",                                            ["as" => "notifications.list",   "uses" => "NotificationsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/readAll",                                            ["as" => "notifications.readAll",   "uses" => "NotificationsController@readAll", 'middleware'   =>  ['hasPermission']]);
    });
});
