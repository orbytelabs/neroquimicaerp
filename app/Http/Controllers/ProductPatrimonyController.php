<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductPatrimonyController extends Controller
{
    //

    public function index(){
        return view('products_patrimony.index');
    }
}
