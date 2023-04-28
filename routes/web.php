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

Route::get('/sys/inner/invoices/queue', ["as" => 'queueInvoices', "uses" => 'CronController@checkNFe']);

// Webhook
Route::group(["prefix" => "webhook"], function () {
    Route::get("/nfe",                                                            ["as" => "weebhook.nfe",   "uses" => "WeebhookController@nfe"]);
});

Route::group(["middleware" => "auth"], function () {
    Route::get("/home", ["as" => "home", "uses" => "HomeController@index"]);
    Route::get('/consultar_cnpj', ["as" => "consultar_cnpj", "uses" => "GerenalController@consultarCnpj"]);

    // User
    Route::group(["prefix" => "users"], function () {
        Route::get("/",                                                           ["as" => "users.index",   "uses" => "UserController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                       ["as" => "users.list",   "uses" => "UserController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                     ["as" => "users.create",  "uses" => "UserController@create", 'middleware'  =>  ['hasPermission']]);
        Route::get("/{user_id}/edit",                                             ["as" => "users.edit",    "uses" => "UserController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::get('/hasPermission',                                              ["as" => "users.hasPermission", "uses" => "UserController@hasPermission"]);
        Route::get('/getSellers',                                                 ["as" => "users.getSellers", "uses" => "UserController@getSellers"]);
        Route::get('/functions',                                                  ["as" => "users.functions", "uses" => "UserController@functions", 'middleware'    =>  ['hasPermission']]);
        Route::get('/functions/{user_id}',                                        ["as" => "users.functions_id", "uses" => "UserController@functions", 'middleware'    =>  ['hasPermission']]);
        Route::get('/bodyFunctions/{user_id}',                                    ["as" => "users.bodyFunctions", "uses" => "UserController@getBodyFunctions", 'middleware'    =>  ['hasPermission']]);
        Route::post("/",                                                          ["as" => "users.store",   "uses" => "UserController@store", 'middleware'   =>  ['hasPermission']]);
        Route::post("/addFunctions",                                              ["as" => "users.addFunctions",   "uses" => "UserController@addFunctions", 'middleware'   =>  ['hasPermission']]);
        Route::post("/{user_id}",                                                 ["as" => "users.update",  "uses" => "UserController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{user_id}",                                               ["as" => "users.destroy", "uses" => "UserController@destroy", 'middleware' =>  ['hasPermission']]);
    });

    // Bank Accounts
    Route::group(["prefix" => "bank_accounts"], function () {
        Route::get("/",                                                           ["as" => "bank_accounts.index",   "uses" => "BankAccountsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                     ["as" => "bank_accounts.create",  "uses" => "BankAccountsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                          ["as" => "bank_accounts.store",   "uses" => "BankAccountsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{account_id}/show",                                          ["as" => "bank_accounts.show",    "uses" => "BankAccountsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{account_id}",                           ["as" => "bank_accounts.update",  "uses" => "BankAccountsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{account_id}",                                            ["as" => "bank_accounts.destroy", "uses" => "BankAccountsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{account_id}/edit",                                          ["as" => "bank_accounts.edit",    "uses" => "BankAccountsController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::get("/getBank",                                                    ["as" => "bank_accounts.getBank",    "uses" => "BankAccountsController@getBank"]);
        Route::post("/newTransfer",                                               ["as" => "bank_accounts.newTransfer",   "uses" => "BankAccountsController@newTransfer", 'middleware'   =>  ['hasPermission']]);
    });

    // Cost Center
    Route::group(["prefix" => "cost_center"], function () {
        Route::get("/",                                                            ["as" => "cost_center.index",   "uses" => "CostCenterController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                        ["as" => "cost_center.list",   "uses" => "CostCenterController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getToSelect",                                                 ["as" => "cost_center.getToSelect", "uses" => "CostCenterController@getToSelect"]);
        Route::get("/create",                                                      ["as" => "cost_center.create",  "uses" => "CostCenterController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                           ["as" => "cost_center.store",   "uses" => "CostCenterController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{cost_center_id}",                                            ["as" => "cost_center.show",    "uses" => "CostCenterController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{cost_center_id}",                        ["as" => "cost_center.update",  "uses" => "CostCenterController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{cost_center_id}",                                         ["as" => "cost_center.destroy", "uses" => "CostCenterController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{cost_center_id}/edit",                                       ["as" => "cost_center.edit",    "uses" => "CostCenterController@edit", 'middleware'    =>  ['hasPermission']]);
    });

    // Stock
    Route:: group(["prefix" => "stocks"], function (){
        Route::get("/",                                                             ["as" => "stocks.index", "uses" => "StockController@index", 'middleware' => ['hasPermission']]);
        Route::get("/getToSelect",                                                  ["as" => "stocks.getToSelect", "uses" => "StockController@getToSelect"]);
        Route::get("/list",                                                         ["as" => "stocks.list",   "uses" => "StockController@list", 'middleware'   =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "stocks.store", "uses" => "StockController@store", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_stock}",                               ["as" => "stocks.update", "uses" => "StockController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_stock}",                                                ["as" => "stocks.delete", "uses" => "StockController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id_stock}/show",                                              ["as" => "stocks.show", "uses" => "StockController@show"]);
        Route::get("/getByUserPermissionToPurchaseRequest",                         ["as" => "stocks.getByUserPermissionToPurchaseRequest",    "uses" => "StockController@getByUserPermissionToPurchaseRequest"]);
    });

    // Clients
    Route::group(["prefix" => "clients"], function () {
        Route::get("/",                                                             ["as" => "clients.index",   "uses" => "ClientsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                         ["as" => "clients.list",   "uses" => "ClientsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "clients.create",  "uses" => "ClientsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "clients.store",   "uses" => "ClientsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{client_id}/show",                                             ["as" => "clients.show",    "uses" => "ClientsController@show"]);
        Route::match(["put", "patch"], "/{client_id}",                              ["as" => "clients.update",  "uses" => "ClientsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{client_id}",                                               ["as" => "clients.destroy", "uses" => "ClientsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{client_id}/edit",                                             ["as" => "clients.edit",    "uses" => "ClientsController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::get("/getClients",                                                   ["as" => "clients.getClients",    "uses" => "ClientsController@getClients"]);

        Route::group(["prefix" => "{client_id}/contacts"], function () {
            Route::get("/",                                                         ["as" => "client_contacts.index",   "uses" => "ClientContactsController@index", 'middleware'   =>  ['hasPermission']]);
            Route::get("/list",                                                     ["as" => "client_contacts.list",   "uses" => "ClientContactsController@list", 'middleware'   =>  ['hasPermission']]);
            Route::get("/create",                                                   ["as" => "client_contacts.create",  "uses" => "ClientContactsController@create", 'middleware'  =>  ['hasPermission']]);
            Route::post("/",                                                        ["as" => "client_contacts.store",   "uses" => "ClientContactsController@store", 'middleware'   =>  ['hasPermission']]);
            Route::get("/{contact_id}",                                             ["as" => "client_contacts.show",    "uses" => "ClientContactsController@show", 'middleware'    =>  ['hasPermission']]);
            Route::match(["put", "patch"], "/{contact_id}",                         ["as" => "client_contacts.update",  "uses" => "ClientContactsController@update", 'middleware'  =>  ['hasPermission']]);
            Route::delete("/{contact_id}",                                          ["as" => "client_contacts.destroy", "uses" => "ClientContactsController@destroy", 'middleware' =>  ['hasPermission']]);
            Route::get("/{contact_id}/edit",                                        ["as" => "client_contacts.edit",    "uses" => "ClientContactsController@edit", 'middleware'    =>  ['hasPermission']]);
        });
    });


    // Provider
    Route:: group(["prefix" => "providers"], function (){
        Route::get("/",                                                             ["as" => "providers.index", "uses" => "ProvidersController@index", 'middleware' => ['hasPermission']]);
        Route::get("/list",                                                         ["as" => "providers.list",   "uses" => "ProvidersController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "providers.create", "uses" => "ProvidersController@create", 'middleware' => ['hasPermission']]);
        Route::post("/",                                                            ["as" => "providers.store", "uses" => "ProvidersController@store", 'middleware' => ['hasPermission']]);
        Route::get("/{id_provider}/show",                                           ["as" => "providers.show", "uses" => "ProvidersController@show"]);
        Route::get("/{id_provider}/show2",                                          ["as" => "providers.show2", "uses" => "ProvidersController@show2"]);
        Route::match(["put", "patch"], "/{id_provider}",                            ["as" => "providers.update", "uses" => "ProvidersController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_provider}",                                             ["as" => "providers.delete", "uses" => "ProvidersController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id_provider}/edit",                                           ["as" => "providers.edit", "uses" => "ProvidersController@edit", 'middleware' => ['hasPermission']]);
        Route::get("/getProviders",                                                 ["as" => "providers.getProviders",    "uses" => "ProvidersController@getProviders"]);

        Route::group(["prefix" => "{id_provider}/contacts"], function () {
        Route::get("/",                                                             ["as" => "provider_contacts.index",   "uses" => "ProviderContactsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                         ["as" => "provider_contacts.list",   "uses" => "ProviderContactsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "provider_contacts.create",  "uses" => "ProviderContactsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "provider_contacts.store",   "uses" => "ProviderContactsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{contact_id}",                                                 ["as" => "provider_contacts.show",    "uses" => "ProviderContactsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{contact_id}",                             ["as" => "provider_contacts.update",  "uses" => "ProviderContactsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{contact_id}",                                              ["as" => "provider_contacts.destroy", "uses" => "ProviderContactsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{contact_id}/edit",                                            ["as" => "provider_contacts.edit",    "uses" => "ProviderContactsController@edit", 'middleware'    =>  ['hasPermission']]);
        });

    });

    // Department
    Route:: group(["prefix" => "department"], function (){
        Route::get("/",                                                             ["as" => "department.index", "uses" => "DepartmentController@index", 'middleware' => ['hasPermission']]);
        Route::get("/getToSelect",                                                  ["as" => "department.getToSelect", "uses" => "DepartmentController@getToSelect"]);
        Route::get("/list",                                                         ["as" => "department.list",   "uses" => "DepartmentController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "department.create", "uses" => "DepartmentController@create", 'middleware' => ['hasPermission']]);
        Route::post("/",                                                            ["as" => "department.store", "uses" => "DepartmentController@store", 'middleware' => ['hasPermission']]);
        Route::get("/{id_department}",                                              ["as" => "department.show", "uses" => "DepartmentController@show", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_department}",                          ["as" => "department.update", "uses" => "DepartmentController@update", 'middleware' => ['hasPermission']]);
        Route::delete("/{id_department}",                                           ["as" => "department.delete", "uses" => "DepartmentController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id_department}/edit",                                         ["as" => "department.edit", "uses" => "DepartmentController@edit", 'middleware' => ['hasPermission']]);

    });

    // Transactions
    Route::group(["prefix" => "transations"], function () {
        Route::get("/{account_id}",                                                 ["as" => "transations.index",   "uses" => "BankAccountTransationsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{account_id}",                                            ["as" => "transations.list",   "uses" => "BankAccountTransationsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "transations.create",  "uses" => "BankAccountTransationsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "transations.store",   "uses" => "BankAccountTransationsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{transation_id}",                                              ["as" => "transations.show",    "uses" => "BankAccountTransationsController@show", 'middleware'    =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{transation_id}",                          ["as" => "transations.update",  "uses" => "BankAccountTransationsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{transation_id}",                                           ["as" => "transations.destroy", "uses" => "BankAccountTransationsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{transation_id}/edit",                                         ["as" => "transations.edit",    "uses" => "BankAccountTransationsController@edit", 'middleware'    =>  ['hasPermission']]);
    });

    // Products
    Route::group(["prefix" => "products"], function () {
        Route::get("/",                                                             ["as" => "products.index",   "uses" => "ProductsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{product_id}/show",                                            ["as" => "products.show",   "uses" => "ProductsController@show"]);
        Route::get("/list",                                                         ["as" => "products.list",   "uses" => "ProductsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "products.create",  "uses" => "ProductsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "products.store",   "uses" => "ProductsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{product_id}",                             ["as" => "products.update",  "uses" => "ProductsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{product_id}",                                              ["as" => "products.destroy", "uses" => "ProductsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{product_id}/edit",                                            ["as" => "products.edit",    "uses" => "ProductsController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::post("/{product_id}/copy",                                           ["as" => "products.copy",    "uses" => "ProductsController@copyProduct", 'middleware'    =>  ['hasPermission']]);
        Route::get("/getByStockPermission/{stock_id}",                              ["as" => "products.getByStockPermission",    "uses" => "ProductsController@getByStockPermission"]);
        Route::get("/getByPurchaseRequest/{purchase_request_id}",                   ["as" => "products.getByPurchaseRequest",    "uses" => "ProductsController@getByPurchaseRequest"]);
        Route::get("/getPackingProducts",                                           ["as" => "products.getPackingProducts",    "uses" => "ProductsController@getPackingProducts"]);
        Route::get("/getProductsToProduction",                                      ["as" => "products.getProductsToProduction",    "uses" => "ProductsController@getProductsToProduction"]);
        Route::get("/getProducts",                                                  ["as" => "products.getProducts",    "uses" => "ProductsController@getProducts"]);
        Route::get("/getProductsService",                                           ["as" => "products.getProductsService",    "uses" => "ProductsController@getProductsService"]);
        Route::get("/getFeedstock",                                                 ["as" => "products.getFeedstock",    "uses" => "ProductsController@getFeedstock"]);
        Route::get("/getProductsToSelling",                                         ["as" => "products.getProductsToSelling",    "uses" => "ProductsController@getProductsToSelling"]);
        Route::get("/{product_id}/getStateTax/{state}",                             ["as" => "products.getStateTax",    "uses" => "ProductsController@getStateTax"]);
        Route::get("/getProductPurchaseRequest/{id_request}/{id_product}",          ["as" => "products.getProductPurchaseRequest",    "uses" => "ProductsController@getProductPurchaseRequest"]);
    });

    // Shippings
    Route::group(["prefix" => "shippings"], function () {
        Route::get("/",                                                             ["as" => "shippings.index",   "uses" => "ShippingsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                         ["as" => "shippings.list",   "uses" => "ShippingsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                       ["as" => "shippings.create",  "uses" => "ShippingsController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                            ["as" => "shippings.store",   "uses" => "ShippingsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{shipping_id}/show",                                           ["as" => "shippings.show",    "uses" => "ShippingsController@show"]);
        Route::match(["put", "patch"], "/{shipping_id}",                            ["as" => "shippings.update",  "uses" => "ShippingsController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{shipping_id}",                                             ["as" => "shippings.destroy", "uses" => "ShippingsController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{shipping_id}/edit",                                           ["as" => "shippings.edit",    "uses" => "ShippingsController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::get("/getShippings",                                                 ["as" => "shippings.getShippings",    "uses" => "ShippingsController@getShippings"]);

        Route::group(["prefix" => "{shipping_id}/contacts"], function () {
            Route::get("/",                                                         ["as" => "shipping_contacts.index",   "uses" => "ShippingContactsController@index", 'middleware'   =>  ['hasPermission']]);
            Route::get("/list",                                                     ["as" => "shipping_contacts.list",   "uses" => "ShippingContactsController@list", 'middleware'   =>  ['hasPermission']]);
            Route::get("/create",                                                   ["as" => "shipping_contacts.create",  "uses" => "ShippingContactsController@create", 'middleware'  =>  ['hasPermission']]);
            Route::post("/",                                                        ["as" => "shipping_contacts.store",   "uses" => "ShippingContactsController@store", 'middleware'   =>  ['hasPermission']]);
            Route::get("/{contact_id}",                                             ["as" => "shipping_contacts.show",    "uses" => "ShippingContactsController@show", 'middleware'    =>  ['hasPermission']]);
            Route::match(["put", "patch"], "/{contact_id}",                         ["as" => "shipping_contacts.update",  "uses" => "ShippingContactsController@update", 'middleware'  =>  ['hasPermission']]);
            Route::delete("/{contact_id}",                                          ["as" => "shipping_contacts.destroy", "uses" => "ShippingContactsController@destroy", 'middleware' =>  ['hasPermission']]);
            Route::get("/{contact_id}/edit",                                        ["as" => "shipping_contacts.edit",    "uses" => "ShippingContactsController@edit", 'middleware'    =>  ['hasPermission']]);
        });
    });

    // Shipping rates
    Route::group(["prefix" => "shipping_rates"], function () {
        Route::get("/index/{shipping_id}",                                           ["as" => "shipping_rates.index",   "uses" => "ShippingRatesController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{shipping_id}",                                            ["as" => "shipping_rates.list",   "uses" => "ShippingRatesController@list", 'middleware'   =>  ['hasPermission']]);
    });

    // Provider rates
    Route::group(["prefix" => "provider_rates"], function () {
        Route::get("/index/{provider_id}",                                           ["as" => "provider_rates.index",   "uses" => "ProviderRatesController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{provider_id}",                                            ["as" => "provider_rates.list",   "uses" => "ProviderRatesController@list", 'middleware'   =>  ['hasPermission']]);
    });

    // Routes
    Route::group(["prefix" => "routes"], function () {
        Route::get("/getToSelect",                                                    ["as" => "routes.getToSelect",   "uses" => "RoutesController@getToSelect"]);
    });

    // Product Category
    Route::group(["prefix" => "product_category"], function () {
        Route::get("/getToSelect",                                                     ["as" => "product_category.getToSelect",   "uses" => "ProductCategorysController@getToSelect"]);
        Route::get("/",                                                                ["as" => "product_category.index", "uses" => "ProductCategorysController@index", 'middleware'   =>    ['hasPermission']]);
        Route::get("/list",                                                            ["as" => "product_category.list", "uses" => "ProductCategorysController@list", 'middleware'   =>      ['hasPermission']]);
        Route::get("/create",                                                          ["as" => "product_category.create",  "uses" => "ProductCategorysController@create" , 'middleware'  => ['hasPermission']]);
        Route::post("/store",                                                          ["as" => "product_category.store",   "uses" => "ProductCategorysController@store", 'middleware' =>    ['hasPermission']]);
        Route::delete("/{id_product_category}",                                        ["as" => "product_category.delete",   "uses" => "ProductCategorysController@destroy", 'middleware' => ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_product_category}",                       ["as" => "product_category.update",    "uses" => "ProductCategorysController@update", 'middleware' => ['hasPermission']]);
        Route::get("/{id_product_category}/edit",                                      ["as" => "product_category.edit",      "uses" => "ProductCategorysController@edit", 'middleware' => ['hasPermission']]);
    });

    // Product Type
    Route::group(["prefix" => "product_type"], function () {
        Route::get("/getToSelect",                                                     ["as" => "product_type.getToSelect",   "uses" => "ProductTypesController@getToSelect"]);
        Route::get("/",                                                                ["as" => "product_type.index", "uses" => "ProductTypesController@index", 'middleware'   =>                ['hasPermission']]);
        Route::get("/list",                                                            ["as" => "product_type.list", "uses" => "ProductTypesController@list", 'middleware'   =>                  ['hasPermission']]);
        Route::get("/create",                                                          ["as" => "product_type.create",  "uses" => "ProductTypesController@create" , 'middleware'  =>             ['hasPermission']]);
        Route::post("/",                                                               ["as" => "product_type.store",   "uses" => "ProductTypesController@store", 'middleware'   =>              ['hasPermission']]);
        Route::delete("/{id_product_type}",                                            ["as" => "product_type.destroy", "uses" => "ProductTypesController@destroy" , 'middleware' =>            ['hasPermission']]);
        Route::get("/{id_product_type}/edit",                                          ["as" => "product_type.edit",    "uses" => "ProductTypesController@edit", 'middleware'    =>              ['hasPermission']]);
        Route::match(["put", "patch"], "/{id_product_type}",                           ["as" => "product_type.update",  "uses" => "ProductTypesController@update", 'middleware'  =>              ['hasPermission']] );
    });

    // Notification Type
    Route::group(["prefix" => "notification_type"], function () {
        Route::get("/getToSelect",                                                     ["as" => "notification_type.getToSelect",   "uses" => "NotificationTypeController@getToSelect"]);
    });

    // MailModels
    Route::group(["prefix" => "mailModels"], function () {
        Route::get("/list",                                                            ["as" => "mailModels.list",   "uses" => "MailModelsController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{mail_model_id}/edit",                                            ["as" => "mailModels.edit",   "uses" => "MailModelsController@edit", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{mail_model_id}",                             ["as" => "mailModels.update",   "uses" => "MailModelsController@update", 'middleware'   =>  ['hasPermission']]);
    });

    // Notifications
    Route::group(["prefix" => "notifications"], function () {
        Route::get("/list",                                                            ["as" => "notifications.list",   "uses" => "NotificationsController@list"]);
        Route::get("/readAll",                                                         ["as" => "notifications.readAll",   "uses" => "NotificationsController@readAll"]);
        Route::get("/",                                                                ["as" => "notifications.index", "uses" => "NotificationsController@index"]);
    });

    // Configurações do sistema
    Route::group(["prefix" => "system_config"], function () {
        Route::get("/",                                                                ["as" => "system_config.index",   "uses" => "CompanyController@index", 'middleware'   =>  ['hasPermission']]);
        Route::post("/{id}",                                                           ["as" => "system_config.update",   "uses" => "CompanyController@update", 'middleware'   =>  ['hasPermission']]);
    });

    // Perfil do Usuario
    Route::group(["prefix" => "user_profile"], function () {
        Route::get("/",                                                                ["as" => "user_profile.index",   "uses" => "UserController@userProfileIndex"]);
        Route::post("/",                                                               ["as" => "user_profile.update",   "uses" => "UserController@userProfileUpdate"]);
        Route::get("/edit",                                                            ["as" => "user_profile.edit",   "uses" => "UserController@userProfileEdit"]);
        Route::get("/change_password",                                                 ["as" => "user_profile.change_password",   "uses" => "UserController@userProfileChangePassword"]);
        Route::post("/update_password",                                                ["as" => "user_profile.update_password",   "uses" => "UserController@userProfileUpdatePassword"]);
    });

    // Liberação de estoque por usuario
    Route::group(["prefix" => "stock_user"], function () {
        Route::get("/",                                                                ["as" => "stock_user.index",   "uses" => "StockUserAccessController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id}/get_stock",                                                  ["as" => "stock_user.get_stock",   "uses" => "StockUserAccessController@getStock"]);
        Route::post("/",                                                               ["as" => "stock_user.update",   "uses" => "StockUserAccessController@update", 'middleware'   =>  ['hasPermission']]);
    });

    // Motivo de compra
    Route::group(["prefix" => "purchase_reason"], function () {
        Route::get("/",                                                                ["as" => "purchase_reason.index",   "uses" => "PurchaseReasonController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                            ["as" => "purchase_reason.list",   "uses" => "PurchaseReasonController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                          ["as" => "purchase_reason.create",  "uses" => "PurchaseReasonController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                               ["as" => "purchase_reason.store",   "uses" => "PurchaseReasonController@store", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"], "/{product_id}",                                ["as" => "purchase_reason.update",  "uses" => "PurchaseReasonController@update", 'middleware'  =>  ['hasPermission']]);
        Route::delete("/{product_id}",                                                 ["as" => "purchase_reason.destroy", "uses" => "PurchaseReasonController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{product_id}/edit",                                               ["as" => "purchase_reason.edit",    "uses" => "PurchaseReasonController@edit", 'middleware'    =>  ['hasPermission']]);
        Route::get("/getToSelect",                                                     ["as" => "purchase_reason.getToSelect", "uses" => "PurchaseReasonController@getToSelect"]);
    });

    // Solicitação de compra
    Route::group(["prefix" => "purchase_request"], function () {
        Route::get("/",                                                                ["as" => "purchase_request.index",   "uses" => "PurchaseRequestController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/approve",                                                         ["as" => "purchase_request.indexToApprove",   "uses" => "PurchaseRequestController@indexToApprove", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                            ["as" => "purchase_request.list",   "uses" => "PurchaseRequestController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listToApprove",                                                   ["as" => "purchase_request.listToApprove",   "uses" => "PurchaseRequestController@listToApprove", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                          ["as" => "purchase_request.create",  "uses" => "PurchaseRequestController@create", 'middleware'  =>  ['hasPermission']]);
        Route::post("/",                                                               ["as" => "purchase_request.store",   "uses" => "PurchaseRequestController@store", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/{product_id}",                                                 ["as" => "purchase_request.destroy", "uses" => "PurchaseRequestController@destroy", 'middleware' =>  ['hasPermission']]);
        Route::get("/{id}/getData",                                                    ["as" => "purchase_request.getData",   "uses" => "PurchaseRequestController@getData", 'middleware'   =>  ['hasPermission']]);
        Route::post("/{id}/approvePurchaseRequest",                                    ["as" => "purchase_request.approvePurchaseRequest",   "uses" => "PurchaseRequestController@approvePurchaseRequest", 'middleware'   =>  ['hasPermission']]);
    });

    // Orçamento da solicitação de compra
    Route::group(["prefix" => "purchase_budget"], function () {
        Route::get("/",                                                                ["as" => "purchase_budget.index",   "uses" => "PurchaseBudgetsController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/indexApprove",                                                    ["as" => "purchase_budget.indexApprove",   "uses" => "PurchaseBudgetsController@indexApprove", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listToApproveBudget",                                             ["as" => "purchase_budget.listToApproveBudget",   "uses" => "PurchaseBudgetsController@listToApproveBudget", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listToBudget",                                                    ["as" => "purchase_budget.listToBudget",   "uses" => "PurchaseBudgetsController@listToBudget", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{purchase_request}/create",                                       ["as" => "purchase_budget.create",   "uses" => "PurchaseBudgetsController@create", 'middleware'   =>  ['hasPermission']]);
        Route::post("/{purchase_request}/store",                                       ["as" => "purchase_budget.store",   "uses" => "PurchaseBudgetsController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id_purchase_budget}/createApprovementBudget",                    ["as" => "purchase_budget.createApprovementBudget",   "uses" => "PurchaseBudgetsController@createApprovementBudget", 'middleware'   =>  ['hasPermission']]);
        Route::post("/approveBudget",                                                  ["as" => "purchase_budget.approveBudget",   "uses" => "PurchaseBudgetsController@approveBudget", 'middleware'   =>  ['hasPermission']]);
    });

    // Ordem de compra
    Route::group(["prefix" => "purchase_order"], function () {
        Route::get("/",                                                                ["as" => "purchase_order.index",   "uses" => "PurchaseOrderController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                            ["as" => "purchase_order.list",   "uses" => "PurchaseOrderController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id_order}/launch_nf",                                            ["as" => "purchase_order.launch_nf",   "uses" => "PurchaseOrderController@launchNF", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id_order}/conciliate",                                           ["as" => "purchase_order.conciliate",   "uses" => "PurchaseOrderController@conciliate", 'middleware'   =>  ['hasPermission']]);
        Route::post("/{id_order}/savePaymentOrder",                                    ["as" => "purchase_order.savePaymentOrder",   "uses" => "PurchaseOrderController@savePaymentOrder", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id_order}/barcode",                                              ["as" => "purchase_order.barcode",   "uses" => "PurchaseOrderController@barcode", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/{id_order}/cancelOrder",                                       ["as" => "purchase_order.cancelOrder",   "uses" => "PurchaseOrderController@cancelOrder", 'middleware'   =>  ['hasPermission']]);
    });

    // nota fiscal
    Route::group(["prefix" => "purchase_invoice"], function () {
        Route::post("/xml",                                                             ["as" => "purchase_invoice.xml",   "uses" => "PurchaseInvoiceController@xml"]);
        Route::post("/{id_order}/generateNF",                                           ["as" => "purchase_invoice.generateNF",   "uses" => "PurchaseInvoiceController@generateNF", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/{id_order}/cancelOrder",                                        ["as" => "purchase_invoice.cancelOrder",   "uses" => "PurchaseInvoiceController@cancelOrder"]);
    });

    // produção
    Route::group(["prefix" => "production"], function () {
        Route::get("/",                                                                 ["as" => "production.index",   "uses" => "ProductionController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                             ["as" => "production.list",   "uses" => "ProductionController@list"]);
        Route::get("/create",                                                           ["as" => "production.create",   "uses" => "ProductionController@create", 'middleware'   =>  ['hasPermission']]);
        Route::get("/viewProduction/{id}",                                              ["as" => "production.viewProduction",   "uses" => "ProductionController@viewProduction", 'middleware'   =>  ['hasPermission']]);
        Route::post("/store",                                                           ["as" => "production.store",   "uses" => "ProductionController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getProductComposition/{id}",                                       ["as" => "production.getProductComposition",   "uses" => "ProductionController@getProductComposition"]);
        Route::post("/requestMaterial/{id}",                                            ["as" => "production.requestMaterial",   "uses" => "ProductionController@requestMaterial", 'middleware'   =>  ['hasPermission']]);
        Route::post("/startProduction/{id}",                                            ["as" => "production.startProduction",   "uses" => "ProductionController@startProduction", 'middleware'   =>  ['hasPermission']]);
        Route::post("/endProduction/{id}",                                              ["as" => "production.endProduction",   "uses" => "ProductionController@endProduction", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/cancelProduction/{id}",                                         ["as" => "production.cancelProduction",   "uses" => "ProductionController@cancelProduction", 'middleware'   =>  ['hasPermission']]);
    });

    // composição dos produtos
    Route::group(["prefix" => "product_composition"], function () {
        Route::get("/create",                                                           ["as" => "product_composition.create",   "uses" => "ProductCompositionController@create", 'middleware'   =>  ['hasPermission']]);
        Route::post("/store",                                                           ["as" => "product_composition.store",   "uses" => "ProductCompositionController@store", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getComposition/{product_id}",                                      ["as" => "product_composition.getComposition",   "uses" => "ProductCompositionController@getComposition"]);
    });

    // lote
    Route::group(["prefix" => "product_batches"], function () {
        Route::get("/getProductBatches/{id_product}",                                   ["as" => "product_batches.getProductBatches",   "uses" => "ProductBatchesController@getProductBatches"]);
        Route::get("/getProductBatchesToSelling/{id_product}",                          ["as" => "product_batches.getProductBatchesToSelling",   "uses" => "ProductBatchesController@getProductBatchesToSelling"]);
        Route::get("/{id_batch}/show",                                                  ["as" => "product_batches.show",   "uses" => "ProductBatchesController@show"]);
        Route::get("/{id_batch}/getProductionValue",                                    ["as" => "product_batches.getProductionValue",   "uses" => "ProductBatchesController@getProductionValue"]);
    });

    // tombamento
    Route::group(["prefix" => "tippings"], function () {
        Route::get("/",                                                                 ["as" => "tippings.index",   "uses" => "ProductPatrimonyController@indexTipping", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listTipping",                                                      ["as" => "tippings.listTipping",   "uses" => "ProductPatrimonyController@listTipping", 'middleware'   =>  ['hasPermission']]);
        Route::get("/{id}/create",                                                      ["as" => "tippings.create",   "uses" => "ProductPatrimonyController@createTipping", 'middleware'   =>  ['hasPermission']]);
        Route::post("/store",                                                           ["as" => "tippings.store",   "uses" => "ProductPatrimonyController@storeTipping", 'middleware'   =>  ['hasPermission']]);
    });

    // produtos patrimoniados
    Route::group(["prefix" => "product_patrimony"], function () {
        Route::get("/",                                                                 ["as" => "product_patrimony.index",   "uses" => "ProductPatrimonyController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                             ["as" => "product_patrimony.list",   "uses" => "ProductPatrimonyController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("{id}/edit",                                                         ["as" => "product_patrimony.edit",   "uses" => "ProductPatrimonyController@edit", 'middleware'   =>  ['hasPermission']]);
        Route::post("/update",                                                          ["as" => "product_patrimony.update",   "uses" => "ProductPatrimonyController@update", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/{id}",                                                          ["as" => "product_patrimony.writeOff",   "uses" => "ProductPatrimonyController@writeOff", 'middleware'   =>  ['hasPermission']]);
    });

    // Solicitação de Estoque
    Route::group(["prefix" => "stock_request"], function(){
        Route::get("/",                                                                 ["as" => "stock_request.create", "uses" => "StockRequisitionProductsController@create", "middleware" => ["hasPermission"]]);
        Route::get("/stock_product/{id}/getStockProduct",                               ["as" => "stock_request.getStockProduct", "uses" => "StockRequisitionProductsController@getStockProduct"]);
        Route::get("/stock_product/{id}/getBatch",                                      ["as" => "stock_request.getBatch", "uses" => "StockRequisitionProductsController@getBatch"]);
        Route::post("/",                                                                ["as" => "stock_request.store", "uses" => "StockRequisitionProductsController@store", "middleware" => ["hasPermission"]]);
        Route::get("/indexrequest",                                                     ["as" => "stock_request.indexrequest", "uses" => "StockRequisitionProductsController@indexRequest", "middleware" => ["hasPermission"]]);
        Route::get("/list",                                                             ["as" => "stock_request.list",   "uses" => "StockRequisitionProductsController@ListRequest", 'middleware'   =>  ['hasPermission']]);
        Route::delete("/{id}",                                                          ["as" => "stock_request.delete", "uses" => "StockRequisitionProductsController@destroy", 'middleware' => ['hasPermission']]);
        Route::get("/{id}/approve",                                                     ["as" => "stock_request.approve",    "uses" => "StockRequisitionsController@approveRequest", "middleware" => ['hasPermission']]);
        Route::post("/approve",                                                         ["as" => "stock_request.approvestore",    "uses" => "StockRequisitionsController@ApproveStore", "middleware" => ['hasPermission']]);
    });

    // Gerenciar estoque

    Route::group(["prefix" => "stock_product"], function(){

        Route::get("/",                                                                 ["as" => "stock_product.index",   "uses" => "ProductStocksController@index", "middleware"   =>  ['hasPermission']]);
        Route::post("/listShowProduct",                                                 ["as" => "stock_product.listShowProduct", "uses" => "ProductStocksController@listShowProduct", 'middleware' => ['hasPermission']]);
        Route::get("/getStockAccess",                                                   ["as" => "stock_product.getStockAccess", "uses" => "ProductStocksController@getStockAccess"]);
    });

    // Serviços

    Route::group(["prefix" => "services"], function(){
        Route::get("/",                                                                 ["as" => "services.index", "uses" => "ServicesController@index", "middleware" => ["hasPermission"]]);
        Route::get("/create",                                                           ["as" => "services.create", "uses" => "ServicesController@create", "middleware" => ["hasPermission"]]);
        Route::post("/store",                                                           ["as" => "services.store", "uses" => "ServicesController@store", "middleware" => ["hasPermission"]]);
        Route::get("/getServiceFeedstock",                                              ["as" => "services.getServiceFeedstock", "uses" => "ServicesController@getServiceFeedstock"]);
        Route::get("/list",                                                             ["as" => "services.list", "uses" => "ServicesController@list"]);
        Route::get("{id_service}/edit",                                                 ["as" => "services.edit", "uses" => "ServicesController@edit", "middleware" => ["hasPermission"]]);
        Route::get("{id_service}/show",                                                 ["as" => "services.show", "uses" => "ServicesController@show"]);
        Route::get("getServices",                                                       ["as" => "services.getServices", "uses" => "ServicesController@getServices"]);
        Route::get("{id}/getProducts",                                                  ["as" => "services.getProducts", "uses" => "ServicesController@getProducts"]);
    });

    // Contratos
    Route::group(["prefix" => "contracts"], function(){
        Route::get("/",                                                                 ["as" => "contracts.index", "uses" => "ContractsController@index", 'middleware' => ["hasPermission"]]);
        Route::get("/create",                                                           ["as" => "contracts.create", "uses" => "ContractsController@create", 'middleware' => ["hasPermission"]]);
        Route::post("/store",                                                           ["as" => "contracts.store", "uses" => "ContractsController@store", 'middleware' => ["hasPermission"]]);
        Route::get("/list",                                                             ["as" => "contracts.list", "uses" => "ContractsController@list", 'middleware' => ["hasPermission"]]);
        Route::get("{id}/close",                                                        ["as" => "contracts.close", "uses" => "ContractsController@closeContract", 'middleware' => ["hasPermission"]]);
        Route::delete("{id}/closeDocument",                                             ["as" => "contracts.closeDocument", "uses" => "ContractsController@closeDocument", 'middleware' => ["hasPermission"]]);
        Route::delete("{id}/closeContract",                                             ["as" => "contracts.closeContract", "uses" => "ContractsController@closeContract", 'middleware' => ["hasPermission"]]);
        Route::get("/{id}/edit",                                                        ["as" => "contracts.edit",   "uses" => "ContractsController@edit", 'middleware'   =>  ['hasPermission']]);
        Route::match(["put", "patch"],"/{id_contract}",                                 ["as" => "contracts.update",   "uses" => "ContractsController@update", 'middleware'   =>  ['hasPermission']]);
        Route::get("{id}/billings",                                                     ["as" => "contracts.billings", "uses" => "ContractsController@billings", 'middleware'    =>  ['hasPermission']]);
        Route::post("/newFile/{id}",                                                    ["as" => "contracts.newFile", "uses" => "ContractsController@newFile"]);
        Route::put("/renew/{id}",                                                       ["as" => "contracts.renew", "uses" => "ContractsController@renewContract"]);
        Route::post("/billingsStore/{id}",                                              ["as" => "contracts.billingsStore", "uses" => "ContractsController@billingsStore"]);
        Route::put("/changeMainFile/{id}",                                              ["as" => "contracts.changeMainFile", "uses" => "ContractsController@changeMainFile"]);
    });

    // cotação de venda
    Route::group(["prefix" => "quotations"], function () {
        Route::get("/",                                                                 ["as" => "quotations.index",   "uses" => "QuotationController@index", "middleware" => ["hasPermission"]]);
        Route::get("/list",                                                             ["as" => "quotations.list",   "uses" => "QuotationController@list"]);
        Route::get("/create/{type}",                                                    ["as" => "quotations.create",   "uses" => "QuotationController@create", "middleware" => ["hasPermission"]]);
        Route::get("{id}/edit",                                                         ["as" => "quotations.edit",   "uses" => "QuotationController@edit", "middleware" => ["hasPermission"]]);
        Route::get("{id}/getQuotationClient",                                                         ["as" => "quotations.getQuotationClient",   "uses" => "QuotationController@getQuotationClient"]);
        Route::get("{id}/copy",                                                         ["as" => "quotations.copy",   "uses" => "QuotationController@copy", "middleware" => ["hasPermission"]]);
        Route::get("{id}/mirror",                                                       ["as" => "quotations.mirror",   "uses" => "QuotationController@showQuotationMirror", "middleware" => ["hasPermission"]]);
        Route::get("{id}/send",                                                         ["as" => "quotations.sendQuotationMail",   "uses" => "QuotationController@sendQuotationMail", "middleware" => ["hasPermission"]]);
        Route::post("{id}/update",                                                      ["as" => "quotations.update",   "uses" => "QuotationController@update", "middleware" => ["hasPermission"]]);
        Route::delete("/{id}",                                                          ["as" => "quotations.destroy",   "uses" => "QuotationController@destroy", "middleware" => ["hasPermission"]]);
        Route::post("/store",                                                           ["as" => "quotations.store",   "uses" => "QuotationController@store", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/storeCheck",                                                 ["as" => "quotations.storeCheck",   "uses" => "QuotationController@storeCheck"]);
        Route::post("/{id_quotation}/addProduct",                                       ["as" => "quotations.addProduct",   "uses" => "QuotationController@addProduct"]);
        Route::get("/{id_product}/editProduct",                                         ["as" => "quotations.editProduct",   "uses" => "QuotationController@editProduct"]);
        Route::post("/{id_product}/updateProduct",                                      ["as" => "quotations.updateProduct",   "uses" => "QuotationController@updateProduct"]);
        Route::delete("/{id_product}/deleteProduct",                                    ["as" => "quotations.deleteProduct",   "uses" => "QuotationController@deleteProduct"]);
        Route::get("/{id_product}/canStartOrder",                                       ["as" => "quotations.canStartOrder",   "uses" => "QuotationController@canStartOrder"]);
        Route::post("/{id_product}/startOrder",                                         ["as" => "quotations.startOrder",   "uses" => "QuotationController@startOrder"]);
    });

    // venda
    Route::group(["prefix" => "sales"], function () {
        Route::get("/",                                                                 ["as" => "sales.index",   "uses" => "SalesController@index", "middleware" => ["hasPermission"]]);
        Route::get("/list",                                                             ["as" => "sales.list",   "uses" => "SalesController@list"]);
        Route::get("/indexNFServices",                                                  ["as" => "sales.indexNFServices",   "uses" => "SalesController@indexNFServices", "middleware" => ["hasPermission"]]);
        Route::get("/listNFServices",                                                   ["as" => "sales.listNFServices",   "uses" => "SalesController@listNFServices"]);
        Route::get("/indexNFSingle",                                                    ["as" => "sales.indexNFSingle",   "uses" => "SalesController@indexNFSingle", "middleware" => ["hasPermission"]]);
        Route::get("/listNFSingle",                                                     ["as" => "sales.listNFSingle",   "uses" => "SalesController@listNFSingle", "middleware" => ["hasPermission"]]);
        Route::get("/{id}/createNF",                                                    ["as" => "sales.createNF",   "uses" => "SalesController@createNF", "middleware" => ["hasPermission"]]);
        Route::get("/{id}/mirrorNF",                                                    ["as" => "sales.mirrorNF",   "uses" => "SalesController@mirrorNF", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/generateNF",                                                 ["as" => "sales.generateNF",   "uses" => "SalesController@generateNF", "middleware" => ["hasPermission"]]);
        Route::delete("/{id}/cancelNF",                                                 ["as" => "sales.cancelNF",   "uses" => "SalesController@cancelNF", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/startShipping",                                              ["as" => "sales.startShipping",   "uses" => "SalesController@startShipping", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/finalizeShipping",                                           ["as" => "sales.finalizeShipping",   "uses" => "SalesController@finalizeShipping", "middleware" => ["hasPermission"]]);
        Route::get("/{id}/editNF",                                                      ["as" => "sales.editNF",   "uses" => "SalesController@editNF", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/correctionNF",                                               ["as" => "sales.correctionNF",   "uses" => "SalesController@correctionNF", "middleware" => ["hasPermission"]]);
        Route::get("/{id}/consultCorrectionNF",                                         ["as" => "sales.consultCorrectionNF",   "uses" => "SalesController@consultCorrectionNF", "middleware" => ["hasPermission"]]);
        Route::get("/{id}/consultXMLCorrectionNF",                                      ["as" => "sales.consultXMLCorrectionNF",   "uses" => "SalesController@consultXMLCorrectionNF", "middleware" => ["hasPermission"]]);
        Route::post("/{id}/generateBillet",                                             ["as" => "sales.generateBillet",   "uses" => "SalesController@generateBillet"]);
        Route::post("/storeService",                                                    ["as" => "sales.storeService",   "uses" => "SalesController@storeService"]);
        Route::post("/storeSingle",                                                     ["as" => "sales.storeSingle",   "uses" => "SalesController@storeSingle"]);
        Route::post("{id}/storeCheck",                                                  ["as" => "sales.storeCheck",   "uses" => "SalesController@storeCheck"]);
    });

    // sped
    Route::group(["prefix" => "sped"], function () {
        Route::get("/create",                                                           ["as" => "sped.create",   "uses" => "SpedController@create", "middleware" => ["hasPermission"]]);
        Route::post("/",                                                                ["as" => "sped.generateSped",   "uses" => "SpedController@generateSped", "middleware" => ["hasPermission"]]);
    });

    //Menu
    Route::group(["prefix" => "menu"], function(){
        Route::get("/",                                                                 ["as" => "menu.generateMenu","uses" => "RoutesController@generateMenu"]);
    });

    //financial
    Route::group(["prefix"=> "financial"], function(){
        Route::get("/",                                                                 ["as" => "financial.index","uses" => "FinancialController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/calendar",                                                         ["as" => "financial.calendar","uses" => "FinancialController@calendar", 'middleware'   =>  ['hasPermission']]);
        Route::get("/create",                                                           ["as" => "financial.create","uses" => "FinancialController@create", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getEvents",                                                        ["as" => "financial.getEvents","uses" => "FinancialController@getEvents"]);
        Route::get("/list",                                                             ["as" => "financial.list","uses" => "FinancialController@list", 'middleware'   =>  ['hasPermission']]);
        Route::get("/getAllCashbook",                                                   ["as" => "financial.getAllCashbook","uses" => "FinancialController@getAllCashbook"]);
        Route::get("cashbooks/{id}/edit",                                               ["as" => "financial.editCashbook","uses" => "FinancialController@editCashbook", 'middleware'   =>  ['hasPermission']]);
        Route::post("cashbooks/edit",                                                   ["as" => "financial.editCashbookStore","uses" => "FinancialController@editCashbookStore"]);
        Route::post("/storeCashbook",                                                   ["as" => "financial.storeCashbook","uses" => "FinancialController@storeCashbook", 'middleware'   =>  ['hasPermission']]);
        Route::post("/getCashbook",                                                     ["as" => "financial.getCashbook","uses" => "FinancialController@getCashbook"]);
        Route::delete("/{id}/removeCashbook",                                           ["as" => "financial.removeCashbook","uses" => "FinancialController@removeCashbook", 'middleware'   =>  ['hasPermission']]);

        Route::get("/checks",                                                           ["as" => "financial.Checks","uses" => "FinancialController@Checks", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listChecks",                                                       ["as" => "financial.listChecks","uses" => "FinancialController@listChecks"]);
        Route::get("/checks/{id}",                                                      ["as" => "financial.editCheck","uses" => "FinancialController@editChecks"]);
        Route::post("/checks/{id}",                                                     ["as" => "financial.editCheckStore","uses" => "FinancialController@editCheckStore"]);
        Route::post("/storeCheck",                                                      ["as" => "financial.storeCheck","uses" => "FinancialController@storeCheck"]);
        Route::delete("/{id}/removeChecks",                                             ["as" => "financial.removeChecks","uses" => "FinancialController@removeChecks"]);

        Route::get("/billets",                                                           ["as" => "financial.Billets","uses" => "FinancialController@Billets", 'middleware'   =>  ['hasPermission']]);
        Route::get("/listbillets",                                                       ["as" => "financial.listBillets","uses" => "FinancialController@listBillets"]);
        Route::get("/billets/{id}",                                                      ["as" => "financial.editBillet","uses" => "FinancialController@editBillets"]);
        Route::post("/storeBilelt",                                                      ["as" => "financial.storeBillet","uses" => "FinancialController@storeBillet"]);
        Route::post("/billets/{id}",                                                     ["as" => "financial.editBilletStore","uses" => "FinancialController@editBilletStore"]);
        Route::delete("/{id}/removeBillets",                                             ["as" => "financial.removeBillets","uses" => "FinancialController@removeBillets"]);
    });

    // Cashbook Registers
    Route::group(["prefix"=> "cashbook_register"], function(){
        Route::get("/",                                                                 ["as" => "cashbook_register.index","uses" => "CashbookRegisterController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list/{id}",                                                        ["as" => "cashbook_register.list","uses" => "CashbookRegisterController@list"]);
        Route::get("/create",                                                           ["as" => "cashbook_register.create","uses" => "CashbookRegisterController@create"]);
        Route::post("/store/{id}",                                                      ["as" => "cashbook_register.store","uses" => "CashbookRegisterController@store"]);
        Route::delete("/{id}/destroy",                                                  ["as" => "cashbook_register.destroy","uses" => "CashbookRegisterController@destroy"]);
    });

    // NF
    Route::group(["prefix"=> "invoices"], function(){
        Route::get("/",                                                                 ["as" => "invoices.index","uses" => "InvoicesController@index", 'middleware'   =>  ['hasPermission']]);
        Route::get("/list",                                                             ["as" => "invoices.list","uses" => "InvoicesController@list"]);
        Route::get("/nfe/{id}/sale",                                                    ["as" => "invoices.nfeSale","uses" => "InvoicesController@nfeSale"]);
        Route::post("/nfe/sale/{id_sale}/gen",                                          ["as" => "invoices.nfeSaleGen","uses" => "InvoicesController@genSale"]);
      
        
        Route::get("/nfe/single",                                                       ["as" => "invoices.nfeSingle","uses" => "InvoicesController@nfeSingle"]);
        Route::post("/nfe/single/gen",                                                  ["as" => "invoices.nfeSingleGen","uses" => "InvoicesController@genSingle"]);
        
        Route::get("/nfe/service",                                                      ["as" => "invoices.nfeService","uses" => "InvoiceServiceController@index"]);
        Route::post("/nfe/single/Pregen",                                               ["as" => "invoices.nfeSinglePreGen","uses" => "InvoicesController@genPreSingle"]);
        Route::post("/nfe/service/gen",                                                 ["as" => "invoices.nnfeServiceGen","uses" => "InvoiceServiceController@store"]);
        
        Route::get("/nfe/importation",                                                  ["as" => "invoices.nfeImportation","uses" => "InvoicesController@nfeImportation"]);
        Route::post("/nfe/importation/gen",                                             ["as" => "invoices.nfeImportation","uses" => "InvoicesController@nfeImportation"]);
        
        Route::get("/nfe/devolution",                                                   ["as" => "invoices.nfeDevolution","uses" => "InvoicesController@nfeDevolution"]);
        Route::post("/nfe/devolution/gen",                                              ["as" => "invoices.nfeDevolution","uses" => "InvoicesController@nfeDevolution"]);
    });

     // Relatorios
     Route::group(["prefix"=> "report"], function(){
        Route::get("/prevision",                                                                 ["as" => "report.prevision","uses" => "ReportController@viewPrevision", 'middleware'   =>  ['hasPermission']]);
        Route::post("/prevision/do",                                                             ["as" => "report.previsionDo","uses" => "ReportController@prevision", 'middleware'   =>  ['hasPermission']]);
        
        Route::get("/sales",                                                                     ["as" => "report.sales","uses" => "ReportController@viewSales", 'middleware'   =>  ['hasPermission']]);
        Route::post("/sales/do",                                                                 ["as" => "report.salesDo","uses" => "ReportController@sales", 'middleware'   =>  ['hasPermission']]);
       
        Route::get("/purchases",                                                                 ["as" => "report.purchases","uses" => "ReportController@viewPurchases", 'middleware'   =>  ['hasPermission']]);
        Route::post("/purchases/do",                                                             ["as" => "report.purchasesDo","uses" => "ReportController@purchases", 'middleware'   =>  ['hasPermission']]);
        
        Route::get("/nfe",                                                                       ["as" => "report.nfe","uses" => "ReportController@viewNfe", 'middleware'   =>  ['hasPermission']]);
        Route::post("/nfe/do",                                                                   ["as" => "report.nfeDo","uses" => "ReportController@nfe", 'middleware'   =>  ['hasPermission']]);

        Route::get("/toPay",                                                                       ["as" => "report.toPay","uses" => "ReportController@viewtoPay", 'middleware'   =>  ['hasPermission']]);
        Route::post("/toPay/do",                                                                   ["as" => "report.toPayDo","uses" => "ReportController@toPay", 'middleware'   =>  ['hasPermission']]);

        Route::get("/toRecive",                                                                       ["as" => "report.toRecive","uses" => "ReportController@viewtoRecive", 'middleware'   =>  ['hasPermission']]);
        Route::post("/toRecive/do",                                                                   ["as" => "report.toReciveDo","uses" => "ReportController@toRecive", 'middleware'   =>  ['hasPermission']]);

        Route::get("/bankAccounts",                                                                       ["as" => "report.bankAccounts","uses" => "ReportController@viewbankAccounts", 'middleware'   =>  ['hasPermission']]);
        Route::post("/bankAccounts/do",                                                                   ["as" => "report.bankAccountsDo","uses" => "ReportController@bankAccounts", 'middleware'   =>  ['hasPermission']]);

        Route::get("/checks",                                                                       ["as" => "report.checks","uses" => "ReportController@viewchecks", 'middleware'   =>  ['hasPermission']]);
        Route::post("/checks/do",                                                                   ["as" => "report.checksDo","uses" => "ReportController@checks", 'middleware'   =>  ['hasPermission']]);
        
        Route::get("/stock",                                                                     ["as" => "report.stock","uses" => "ReportController@viewStock", 'middleware'   =>  ['hasPermission']]);
        Route::post("/stock/do",                                                                 ["as" => "report.stockDo","uses" => "ReportController@stock", 'middleware'   =>  ['hasPermission']]);

        Route::get("/quotations",                                                                     ["as" => "report.quotations","uses" => "ReportController@viewQuotations", 'middleware'   =>  ['hasPermission']]);
        Route::post("/quotations/do",                                                                 ["as" => "report.quotationsDo","uses" => "ReportController@quotations", 'middleware'   =>  ['hasPermission']]);

        Route::get("/specificProfit",                                                                     ["as" => "report.specificProfit","uses" => "ReportController@viewSpecificProfit", 'middleware'   =>  ['hasPermission']]);
        Route::post("/specificProfit/do",                                                                 ["as" => "report.specificProfitDo","uses" => "ReportController@specificProfit", 'middleware'   =>  ['hasPermission']]);
       
    });

});
