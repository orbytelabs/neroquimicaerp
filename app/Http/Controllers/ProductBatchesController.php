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
}
