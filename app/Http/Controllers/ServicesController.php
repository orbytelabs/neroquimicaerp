<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Service;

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
                $services->Expense()->attach([
                     
                    'id_product' => $sevices['id_product'],
                    'service_product_qty' => $service['stock_requisition_product_qty'],
                    'service_total_product' => $service['service_total_product'],
                    'service_manual' => $service['services'],
                    'service_manual_qty'    => $service['services_qty'],
                    'service_manual_total'  => $service['service_manual_total'],  
                    'service_manual_value'  =>  $service['service_value'],
                    'service_manual_unit'   => $service['unit_service'],
    
                ]);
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
        $services = Service::selectRaw('sys_services.id, sys_services.service_name, sys_services.service_description, sys_services.service_percentage')
                    ->get()->toArray();
        
        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($services),
            "recordsFiltered" => count($services),
            'data' => $services,
        ];

        return $table;
    }
    


    public function getServiceFeedstock(Request $request){ // pegar produtos que possuam composição
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.*, sum(sys_product_batches.product_batch_act_qty) as quantity, median(sys_product_batches.product_batch_price) as medium')
                        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
                        ->join('sys_product_batches', 'sys_product_batches.id_product', '=', 'sys_products.id_product')
                        ->where('sys_product_types.product_type_composition', 0)
                        ->where('sys_product_types.product_type_packing', 0)
                        ->where('sys_product_types.product_patrimony', 0)
                        ->whereRaw('CONCAT("(", product_sku, ") ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }
}
