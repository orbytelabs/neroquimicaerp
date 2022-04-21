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

Route::get('/', ["as" => 'index', "uses" => 'Auth\LoginController@login']);
Route::get('/login', ["as" => 'login', "uses" => 'Auth\LoginController@login']);
Route::post('/login', ["as" => 'authenticate', "uses" => 'Auth\LoginController@authenticate']);
Route::post('/forgot_password/{token}', ["as" => 'forgotPassword', "uses" => 'Auth\ForgotPasswordController@forgotPassword']);
Route::get('/alterar_senha', ["as" => 'resetPassword', "uses" => 'Auth\ResetPasswordController@resetPassword']);
Route::post('/change_password', ["as" => 'changePassword', "uses" => 'Auth\ResetPasswordController@changePassword']);

Route::group(["middleware" => "auth"], function () {
    Route::get("/home", ["as" => "home", "uses" => "HomeController@index"]);

    // User
    Route::group(["prefix" => "users"], function () {
        Route::get("/",                                            ["as" => "users.index",   "uses" => "UserController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                        ["as" => "users.list",   "uses" => "UserController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                      ["as" => "users.create",  "uses" => "UserController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                           ["as" => "users.store",   "uses" => "UserController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{user_id}",                                   ["as" => "users.show",    "uses" => "UserController@show", 'middleware'    =>  ['hasPermission']]);
        Route::post("/{user_id}",               ["as" => "users.update",  "uses" => "UserController@update", 'middleware'  =>  ['hasPermission']]);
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
        Route::get("/getToSelect",                                            ["as" => "stocks.getToSelect", "uses" => "StockController@getToSelect", 'middleware' => ['hasPermission']]);
        Route::get("/list",                                            ["as" => "stocks.list",   "uses" => "StockController@list", 'middleware'   =>  ['hasPermission']]);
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
    });
    
    // Routes
    Route::group(["prefix" => "routes"], function () {
        Route::get("/getToSelect",                                            ["as" => "routes.getToSelect",   "uses" => "RoutesController@getToSelect", 'middleware'   =>  ['hasPermission']]);
    });

    // MailModels
    Route::group(["prefix" => "mailModels"], function () {
        Route::get("/",                                            ["as" => "mailModels.index",   "uses" => "MailModelsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                            ["as" => "mailModels.list",   "uses" => "MailModelsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{mail_model_id}/edit",                                            ["as" => "mailModels.edit",   "uses" => "MailModelsController@edit", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{mail_model_id}",                                            ["as" => "mailModels.update",   "uses" => "MailModelsController@update", 'middleware'   =>  ['hasPermission']]);
    });

    // Notifications
    Route::group(["prefix" => "notifications"], function () {
        Route::get("/list",                                            ["as" => "notifications.list",   "uses" => "NotificationsController@list", 'middleware'   =>  ['hasPermission']]);
    });
});
