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

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductCategorys::selectRaw('id_product_category as id, product_category_name as name')
        ->whereRaw('product_category_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }
}

