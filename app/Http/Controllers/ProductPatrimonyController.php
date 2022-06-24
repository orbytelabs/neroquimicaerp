<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductBatches;
use App\Models\ProductPatrimony;
use App\Models\Products;

class ProductPatrimonyController extends Controller
{
    public function index(){
        return view('products_patrimony.index');
    }

    public function list(Request $request){ // listar produtos patrimoniados
        $data = ProductPatrimony::selectRaw('CONCAT("(", product_sku, ") ", product_name) as p_name, department_name, DATE_FORMAT(product_patrimony_date, "%d/%m/%Y") as custom_date')
                ->selectRaw('id_product_patrimony, product_patrimony_serial, product_patrimony_brand')
                ->join('sys_products as p', 'p.id_product', '=', 'sys_product_patrimony.id_product')
                ->join('sys_departments as d', 'd.id_department', '=', 'sys_product_patrimony.id_department')
                ->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            'data' => $data,
        ];

        return $table;
    }

    public function view($id){
        $patrimony = ProductPatrimony::selectRaw('sys_product_patrimony.*, CONCAT("(", product_sku, ") ", product_name) as p_name, department_name, DATE_FORMAT(product_patrimony_date, "%d/%m/%Y") as custom_date')
        ->join('sys_products as p', 'p.id_product', '=', 'sys_product_patrimony.id_product')
        ->join('sys_departments as d', 'd.id_department', '=', 'sys_product_patrimony.id_department')
        ->where('id_product_patrimony', $id)
        ->first();

        return view('products_patrimony.view', compact('patrimony'));
    }

    public function listTipping(Request $request){ // listar produtos para tombamento
        $data = ProductBatches::selectRaw('pd.id_product, CONCAT("(", pd.product_sku, ") ", pd.product_name) as name_product, sum(product_batch_act_qty) as quantity')
        ->join('sys_products as pd', 'pd.id_product', '=', 'sys_product_batches.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'pd.id_product_type')
        ->where('sys_product_types.product_patrimony', 1)
        ->where('product_batch_act_qty', '>', 0)
        ->groupBy('sys_product_batches.id_product')
        ->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            'data' => $data,
        ];

        return $table;
    }

    public function indexTipping(Request $request){ // index tombamento
        return view('tipping.index');
    }

    public function editTipping($id){ // tela para criar tombamento
        $product = Products::find($id);
        return view('tipping.edit', compact('product'));
    }

    public function storeTipping(Request $request){ // cadastrar tombamento
        $input = $request->all();

        $batch = ProductBatches::
        join('sys_products as pd', 'pd.id_product', '=', 'sys_product_batches.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'pd.id_product_type')
        ->where('sys_product_types.product_patrimony', 1)
        ->where('sys_product_batches.id_product', $input['id_product'])
        ->where('product_batch_act_qty', '>', 0)->first();

        try{
            $batch->product_batch_act_qty -= 1;
            $batch->save();
    
            $date = str_replace('/', '-', $input['product_patrimony_date']);
            $input['product_patrimony_date'] = date('Y-m-d H:i:s', strtotime($date));
    
            $input['id_product_batch'] = $batch->id_product_batch;
            ProductPatrimony::create($input);
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }
}
