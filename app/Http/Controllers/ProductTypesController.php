<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProductTypesRequest;
use App\Http\Requests\UpdateProductTypes;
use App\Models\Users;
use App\Models\ProductTypes;
use Auth;

class ProductTypesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Produtos (possivelmente um datatable)
        return view("product_type.index"); // retornar para a index de Produtos
    }

    public function getToSelect(Request $request)
    {
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductTypes::selectRaw('id_product_type as id, product_type_name as name')
        ->whereRaw('product_type_name like "%'.$search.'%"')
        ->where('product_type_active', 1)
        ->get();
        
        return response()->json($data);
    }

    public function create()
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro do tipo de produto
        // provavelmente serao dados necessarios nos selects
        return view("product_type.create");
    }


    public function store(ProductTypesRequest $request)
    {
        $input = $request->all();

        $input['product_type_active'] = isset($input['product_type_active']) && $input['product_type_active'] == 'on' ? true : false;
        $input['product_type_composition'] = isset($input['product_type_composition']) && $input['product_type_composition'] == 'on' ? true : false;
        $input['product_type_packing'] = isset($input['product_type_packing']) && $input['product_type_packing'] == 'on' ? true : false;
        $input['product_patrimony'] = isset($input['product_patrimony']) && $input['product_patrimony'] == 'on' ? true : false;
        $input['is_service'] = isset($input['is_service']) && $input['is_service'] == 'on' ? true : false;
        $input['product_consumption'] = isset($input['product_consumption']) && $input['product_consumption'] == 'on' ? true : false;

        $input['created_by'] = Auth::user()->id_user;
       
        try{
            $productTypes = ProductTypes::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("product_type.index");
    }

    public function list(Request $request)
    {
        $data = ProductTypes::selectRaw('*');

        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        // for($i=0; $i < count($data);$i++){
        //     $data[$i]['product_patrimony']= $this->getStatusShow($data[$i]['product_patrimony']);
        //     $data[$i]['product_type_composition']= $this->getStatusShow($data[$i]['product_type_composition']);
        //     $data[$i]['product_type_active']= $this->getStatus($data[$i]['product_type_active']);
        //     $data[$i]['product_type_packing']= $this->getStatusShow($data[$i]['product_type_packing']);
        // }

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];


        return $table;
    }
    public function update(UpdateProductTypes $request, $productTypes_id)
    {

        
        $input = $request->all();
        
        $input['product_type_active'] = isset($input['product_type_active']) && $input['product_type_active'] == 'on' ? true: false ;
        $input['product_type_composition'] =  isset($input['product_type_composition']) && $input['product_type_composition'] == 'on' ? true : false;
        $input['product_type_packing'] = isset($input['product_type_packing']) && $input['product_type_packing'] == 'on' ? true : false;
        $input['product_patrimony'] = isset($input['product_patrimony']) && $input['product_patrimony'] == 'on' ? true : false ;
        $input['is_service'] = isset($input['is_service']) && $input['is_service'] == 'on' ? true : false;
        $input['product_consumption'] = isset($input['product_consumption']) && $input['product_consumption'] == 'on' ? true : false;

        $productTypes = ProductTypes::find($productTypes_id);
       
        try{
            $productTypes->update($input);
        }
        catch(Exception $e){
            return false;
        }

            return view("product_type.index");
        
    }


 
    public function show($productTypes_id)
    {
        $productTypes = ProductTypes::find($productTypes_id);

        return view("product_type.show", compact('productTypes'));
    }

    public function edit($productTypes_id)
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $productTypes = ProductTypes::find($productTypes_id);

        return view("product_type.edit", compact('productTypes'));
    }

    public function destroy($id_product_type)
    {
        
        $productType = ProductTypes::find($id_product_type);
        try{
            $productType->delete();
        }
        catch(Exception $e){
            return view('product_type.index');
        }

        return view('product_type.index');

    }



    private function getStatusShow($status=1){
        $estados=array(
            0 => 'NÃO',
            1 => 'SIM'
        );
    
        if(isset($estados[$status])){
            return $estados[$status];
        }else{
            return '<em>indefinido</em>';
        }
    }

    
    private function getStatus($status=1){
        $estados=array(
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

