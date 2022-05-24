<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductTypes;
use App\Request\ProductTypesRequest;
use App\Request\UpdateProductTypes;
use App\Models\Users;

class ProductTypesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Produtos (possivelmente um datatable)
        return view("product_type.create"); // retornar para a index de Produtos
    }
    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductTypes::selectRaw('id_product_type as id, product_type_name as name')
        ->whereRaw('product_type_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

    public function store(ProductTypesRequest $requestt)
    {
        $input = $request->all();
        try{
            $productTypes = ProductTypes::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("product_type.index");
    }

    public function update(UpdateProductTypes $request, $productTypes_id)
    {
        $input = $request->all();

        $productTypes = ProductTypes::find($productTypes_id);

        try{
            $productTypes->update($input);
        }
        catch(Exception $e){
            return false;
        }

            return view("product_type.index");
    }

 
    public function show($productTypes_id){
        $productTypes = ProductTypes::find($productTypes_id);

        return view("product_type.show", compact('productTypes'));
    }

    public function destroy($productTypes_id)
    {
        $productTypes = ProductTypes::find($productTypes_id);

        try{
            $productTypes->delete();
        }
        catch(Exception $e){
        }
    }
}

