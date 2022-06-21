<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductBatches;
use App\Models\Products;

class ProductBatchesController extends Controller
{
    public function getProductBatches(Request $request, $id){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductBatches::selectRaw('id_product_batch as id, CONCAT(product_batch_name, " (qtd: ", product_batch_act_qty, ")") as name')
        ->where('id_product', $id)
        ->whereRaw('CONCAT(product_batch_name, " (qtd: ", product_batch_act_qty, ")") like "%'.$search.'%"')
        ->where('product_batch_act_qty', '>', 0)->get()->toArray();

        return response()->json($data);
    }

    public function listTipping(Request $request){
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

    public function index(Request $request){
        return view('tipping.index');
    }

    public function edit($id){
        $product = Products::find($id);
        return view('tipping.edit', compact('product'));
    }
}
