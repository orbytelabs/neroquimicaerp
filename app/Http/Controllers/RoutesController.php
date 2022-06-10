<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Routes;
use App\Models\Users;

class RoutesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getToSelect(Request $request){
        $data = Routes::getToSelect(($request->has('q') ? $request->input('q') : ''));
        return response()->json($data);
    }
}
