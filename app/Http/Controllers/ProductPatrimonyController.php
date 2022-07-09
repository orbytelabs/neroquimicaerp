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
        $input = $request->all();
        $search = $request->input('search')['value'];

        $data = ProductPatrimony::selectRaw('sys_product_patrimony.*, pc.product_category_depreciation, CONCAT("(", product_sku, ") ", product_name) as p_name, department_name, DATE_FORMAT(product_patrimony_date, "%d/%m/%Y") as patrimony_date, DATE_FORMAT(product_patrimony_acquisition_date, "%d/%m/%Y") as acquisition_date')
                ->selectRaw('TIMESTAMPDIFF(YEAR, product_patrimony_acquisition_date, CURDATE()) as time_different')
                ->join('sys_products as p', 'p.id_product', '=', 'sys_product_patrimony.id_product')
                ->join('sys_departments as d', 'd.id_department', '=', 'sys_product_patrimony.id_department')
                ->join('sys_product_categorys as pc', 'pc.id_product_category', '=', 'p.id_product_category');
    
        if($search != ""){
            $data = $data->where(function($query) use($input, $search){
                foreach($input['columns'] as $index => $value){
                    if($value['name'] != null && $value['data'] != null){
                        $query = $query->orWhereRaw($value["name"].' like "%'.$search.'%"');
                    }
                }
            });
        }

        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];

        return $table;
    }

    public function edit($id){
        $patrimony = ProductPatrimony::selectRaw('pc.*, sys_product_patrimony.*, CONCAT("(", product_sku, ") ", product_name) as p_name, department_name, DATE_FORMAT(product_patrimony_date, "%d/%m/%Y") as custom_date')
        ->selectRaw('TIMESTAMPDIFF(YEAR, product_patrimony_acquisition_date, CURDATE()) as time_different')
        ->join('sys_products as p', 'p.id_product', '=', 'sys_product_patrimony.id_product')
        ->leftJoin('sys_product_categorys as pc', 'pc.id_product_category', '=', 'p.id_product_category')
        ->join('sys_departments as d', 'd.id_department', '=', 'sys_product_patrimony.id_department')
        ->where('id_product_patrimony', $id)
        ->first();

        return view('products_patrimony.edit', compact('patrimony'));
    }

    public function update(Request $request){
        $input = $request->all();
        $ProductPatrimony = ProductPatrimony::find($input['id_product_patrimony']);

        try{
            $ProductPatrimony->update($input);
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function writeOff(Request $request, $id){
        $input = $request->all();
        $ProductPatrimony = ProductPatrimony::find($id);

        $ProductPatrimony->product_patrimony_status = $input['status'];
        $ProductPatrimony->save();
    }

    public function listTipping(Request $request){ // listar produtos para tombamento
        $data = ProductBatches::selectRaw('pd.id_product, CONCAT("(", pd.product_sku, ") ", pd.product_name) as name_product, sum(product_batch_act_qty) as quantity')
        ->join('sys_products as pd', 'pd.id_product', '=', 'sys_product_batches.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'pd.id_product_type')
        ->where('sys_product_types.product_patrimony', 1)
        ->where('product_batch_act_qty', '>', 0)
        ->groupBy('sys_product_batches.id_product');

        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];

        return $table;
    }

    public function indexTipping(Request $request){ // index tombamento
        return view('tipping.index');
    }

    public function createTipping($id){ // tela para criar tombamento
        $product = Products::selectRaw('pc.*, sys_products.id_product, product_sku, product_name, pb.id_product_batch, pb.product_batch_price')
        ->selectRaw('TIMESTAMPDIFF(YEAR, pb.created_at, CURDATE()) as time_different')
        ->leftJoin('sys_product_categorys as pc', 'pc.id_product_category', '=', 'sys_products.id_product_category')
        ->join('sys_product_batches as pb', 'sys_products.id_product', '=', 'pb.id_product')
        ->join('sys_product_types as pt', 'pt.id_product_type', '=', 'sys_products.id_product_type')
        ->where('pt.product_patrimony', 1)
        ->where('product_batch_act_qty', '>', 0)
        ->where('sys_products.id_product', $id)->first();

        return view('tipping.create', compact('product'));
    }

    public function storeTipping(Request $request){ // cadastrar tombamento
        $input = $request->all();

        $batch = ProductBatches::
        join('sys_products as pd', 'pd.id_product', '=', 'sys_product_batches.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'pd.id_product_type')
        ->where('sys_product_types.product_patrimony', 1)
        ->where('sys_product_batches.id_product', $input['id_product'])
        ->where('sys_product_batches.id_product_batch', $input['id_product_batch'])
        ->where('product_batch_act_qty', '>', 0)->first();

        try{
            $batch->product_batch_act_qty -= 1;
            $batch->save();
    
            $date = str_replace('/', '-', $input['product_patrimony_date']);
            $input['product_patrimony_date'] = date('Y-m-d H:i:s', strtotime($date));
            $input['product_patrimony_acquisition_date'] = $batch->created_at;
            $input['product_patrimony_price'] = $batch->product_batch_price;
            $input['product_patrimony_status'] = 'Ativo';
    
            $input['id_product_batch'] = $batch->id_product_batch;
            ProductPatrimony::create($input);
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }
}
