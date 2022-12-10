<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Service;
use App\Models\ServiceExpense;

class ServicesController extends Controller
{
    
    function create(){

        return view('services.create');
    }

    public function edit($id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        $services = Service::find($id);

        $expenses = ServiceExpense::selectRaw('sys_service_expenses.* , sys_products.product_name as products')
                                    ->leftJoin('sys_products', 'sys_service_expenses.id_product', '=', 'sys_products.id_product')
                                    ->where('id_service', $services->id_service)
                                    ->get()->toArray();
        return view("services.edit", compact('services', 'expenses'));
    }

    public function show($id){
        $services = Service::find($id);

        return $services;
    }
    
    function store(Request $request){
        
        $services =  $request->all();
            try{
                $service = Service::create($services);

                if(isset($services['service_expense_name'])){
                
                    foreach($services['service_expense_name'] as $index => $data){
                
                            ServiceExpense::create([
                                'id_service' => $service->id_service,
                                'service_expense_name' => $services['service_expense_name'][$index],
                                'service_expense_total' => $services['service_expense_total'][$index],
                                'service_expense_qty' => $services['service_expense_qty'][$index],
                                'service_expense_medium' =>  $services['service_expense_medium'][$index],
                                'service_expense_unit' =>  $services['service_expense_unit'][$index],

                            ]);
                    }
                } 
                if (isset($services['products'])){
                    foreach($services['products'] as $index => $data){
                        ServiceExpense::create([
                            'id_service' => $service->id_service,
                            'id_product' => $services['products'][$index],
                            'service_expense_total' => str_replace(",",".",str_replace("R$ ","",$services['pservice_expense_total'][$index])),
                            'service_expense_qty' => $services['pservice_expense_qty'][$index],
                            'service_expense_medium' => str_replace(",",".",str_replace("R$ ","", $services['pservice_expense_medium'][$index])),
                            'service_expense_unit' =>  str_replace(",",".",str_replace("R$ ","",$services['pservice_expense_unit'][$index])),

                        ]);
                    }
                }

           
            }
            catch(Exception $e){
                DB::rollback();
                return false;
            }

        return view("services.index");       
    }

    public function index(){

        return view("services.index"); // retornar para a index de serviços
    }

    public function list(Request $request){
        $services = Service::selectRaw('sys_services.id_service,sys_services.service_name, sum(se.service_expense_total) as total_coust, sys_services.service_inss, sys_services.service_taxes, sys_services.service_percentage, sys_services.service_description')
                            ->selectRaw('sum(
                                    service_expense_total * service_percentage
                                ) as suggested_price')
                            ->leftJoin('sys_service_expenses as se', 'sys_services.id_service', '=', 'se.id_service')
                            ->groupBy('sys_services.id_service', 'se.id_service')
                            ->get()
                            ->toArray();

        
        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($services),
            "recordsFiltered" => count($services),
            'data' => $services,
        ];

        return $table;
    }
    

    public function getServices(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = Service::selectRaw('service_name as name, id_service as id')
        ->whereRaw('service_name like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function getProducts($id){
        $products = ServiceExpense::selectRaw('product_name, sys_service_expenses.*')
        ->leftJoin('sys_products as p', 'sys_service_expenses.id_product', '=', 'p.id_product')
        ->where('id_service', $id)->get()->toArray();

        return $products;
    }

    public function getServiceFeedstock(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = Products::selectRaw('product_name as name, id_product as id')
        ->whereRaw('product_name like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }
}
