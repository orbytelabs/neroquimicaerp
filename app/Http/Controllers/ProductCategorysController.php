<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategorys;
use App\Http\Requests\ProductCategoryRequest;
use App\Http\Requests\UpdateProductCategory;
use App\Models\Users;
use Auth;

class ProductCategorysController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Produtos Categoria 
        return view("product_category.index"); // retornar para a index de  Produtos Categoria
    }

    public function create()
    
    {
        
        return view("product_category.create");
    }

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductCategorys::selectRaw('id_product_category as id, product_category_name as name')
        ->whereRaw('product_category_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }

    public function store(ProductCategoryRequest $request)
    {
        $input = $request->all();

        $input['product_category_active'] = isset($input['product_category_active']) && $input['product_category_active'] == 'on' ? true : false;
        $input['created_by'] = Auth::user()->id_user;

        try{
            $productCategory = ProductCategorys::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("product_category.index");
        
    }

    public function edit($productCategory_id){
        $product_categorys = ProductCategorys::find($productCategory_id);

        return view("product_category.edit", compact("product_categorys"));
    }

    public function list(Request $request)
    
    {
        $data = ProductCategorys::selectRaw('*');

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

    public function update(UpdateProductCategory $request, $productCategory_id)
    {
        $input = $request->all();

        $input['product_category_active'] = isset($input['product_category_active']) && $input['product_category_active'] == 'on' ? true : false;

        $productCategory = ProductCategorys::find($productCategory_id);

        try{
            $productCategory->update($input);
        }
        catch(Exception $e){
            return false;
        }

            return view("product_category.index");
    }

    public function destroy($productCategory_id)
    {
        $productCategory = ProductCategorys::find($productCategory_id);

        try{
            $productCategory->delete();
        }
        catch(Exception $e){
            return view('product_category.index');
        }

        return view('product_category.index');
    }

    private function getStatus($status=1)
    {

        $estados = array(
            
            0 => 'INATIVO',
            1 => 'ATIVO'
        );
    
        if(isset($estados[$status])){
            return $estados[$status];
        }else{
            return '<em>indefinido</em>';
        }
    }
}

