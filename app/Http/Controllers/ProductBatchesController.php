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
        //->whereNotIn('id_stock', [1,2])
        ->where('product_batch_act_qty', '>', 0)->get()->toArray();

        return response()->json($data);
    }
    
    public function getProductBatchesToSelling(Request $request, $id){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductBatches::selectRaw('id_product_batch as id, CONCAT(product_batch_name, " (qtd: ", product_batch_act_qty, ")") as name')
        ->where('id_product', $id)
        ->whereRaw('CONCAT(product_batch_name, " (qtd: ", product_batch_act_qty, ")") like "%'.$search.'%"')
        //->whereNotIn('id_stock', [1,2])
        ->where('product_batch_act_qty', '>', 0)->get()->toArray();

        $data[] = ["id" => 'produzir', "name" => "Produzir"];

        return response()->json($data);
    }

    public function getProductionValue($id){
        $batch = ProductBatches::selectRaw('sum(pb.product_batch_price * pc.product_composition_qty) as production_value')
        ->leftJoin('sys_product_composition as pc', 'pc.id_product', '=', 'sys_product_batches.id_product')
        ->leftJoin('sys_product_batches as pb', 'pb.id_product', '=', 'pc.id_composition')
        ->where('sys_product_batches.id_product_batch', $id)
        ->groupBy('pc.id_product')->get()->first();
        
        return $batch;
    }

    public function show($id){
        return ProductBatches::find($id);
    }
}
