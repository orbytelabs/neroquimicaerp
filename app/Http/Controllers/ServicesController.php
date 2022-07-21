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
        $serviceProducts = Service::selectRaw('sys_services.id_product, sys_services.stock_service_product_qty, sys_services.service_total_products')
        ->get()->toArray();

        return view("services.edit", compact('services, serviceProduct'));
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
                } else if (isset($services['id_product'])){
                        
                    ServiceExpense::create([
                        'id_service' => $service->id_service,
                        'id_product' => $services['id_product'][$index],
                        'service_expense_total' => $services['service_expense_total'][$index],
                        'service_expense_qty' => $services['service_expense_qty'][$index],
                        'service_expense_medium' =>  $services['service_expense_medium'][$index],
                        'service_expense_unit' =>  $services['service_expense_unit'][$index],

                    ]);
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
        $services = Service::selectRaw('sys_services.id_service,sys_services.service_name, sys_services.service_percentage, (SELECT SUM(service_expense_total) as coust  FROM sys_service_expenses WHERE sys_service_expenses.id_service = sys_services.id_service) as coust sys_services.service_description')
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

}
