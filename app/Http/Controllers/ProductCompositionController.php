<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductComposition;
use App\Models\Products;
use Auth;
use DB;

class ProductCompositionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(){
        return view("product_composition.create");
    }

    public function store(Request $request){
        $input = $request->all();

        try{
            $Product = Products::find($input['id_product']);
            $Product->productComposition()->detach();

            foreach($input['id_composition'] as $index => $data){
                $Product->productComposition()->attach($data, [
                    'id_product' => $input['id_product'],
                    'product_composition_qty' => $input['product_composition_qty'][$index]
                ]);
            }
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function getComposition($id_product){
        $composition = ProductComposition::selectRaw('id_composition, product_composition_qty, CONCAT("(", product_sku, ") ", product_name) as composition_name, product_unit')
        ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
        ->where('sys_product_composition.id_product', $id_product)->get()->toArray();

        return $composition;
    }
}