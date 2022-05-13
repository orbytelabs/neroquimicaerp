<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductTypes;
use App\Models\Users;

class ProductTypesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductTypes::selectRaw('id_product_type as id, product_type_name as name')
        ->whereRaw('product_type_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }
}

