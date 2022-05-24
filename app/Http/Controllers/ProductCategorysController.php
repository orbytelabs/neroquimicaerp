<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategorys;
use App\Models\Users;

class ProductCategorysController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Produtos Categoria 
        return view("product_category.create"); // retornar para a index de  Produtos Categoria
    }

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductCategorys::selectRaw('id_product_category as id, product_category_name as name')
        ->whereRaw('product_category_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }
    public function store(ProductCategoryRequest $requestt)
    {
        $input = $request->all();
        try{
            $productCategory = ProductCategorys::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("product_category.index");
    }

    public function update(UpdateProductCategory $request, $productCategory_id)
    {
        $input = $request->all();

        $productCategory = ProductTypes::find($productCategory_id);

        try{
            $productCategory->update($input);
        }
        catch(Exception $e){
            return false;
        }

            return view("product_category.index");
    }

 
    public function show($productCategory_id){

        $productCategory = ProductCategorys::find($productCategory_id);

        return view("product_category.show", compact('productCategory'));
    }

    public function destroy($productCategory_id)
    {
        $productCategory = ProductCategorys::find($productCategory_id);

        try{
            $productCategory->delete();
        }
        catch(Exception $e){
        }
    }
}

