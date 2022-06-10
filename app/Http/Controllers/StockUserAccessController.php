<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StockUserAccess;
use App\Http\Controllers\Controller;
use Auth;

class StockUserAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $users = User::all();
        return view('stock_user.index', compact('users'));
    }

    public function update(Request $request){
        $input = $request->all();
        $user = User::find($input['user_id']);
        
        try{
            $user->stockAccess()->detach();
            
            foreach($input['stock_id'] as $index => $data){
                $user->stockAccess()->attach($data, ['stock_user_access_permission' => $input['permission'][$index]]);
            }
        }
        catch(Exception $e){

        }
        
        $users = User::all();
        return view('stock_user.index', compact('users'));
    }

    public function getStock($id){
        $stocks = StockUserAccess::selectRaw('sys_stock_user_accesses.id_stock_user_access, stock_user_access_permission as permission, sys_stock.id_stock, stock_name')
        ->join('sys_stock', 'sys_stock.id_stock', '=', 'sys_stock_user_accesses.id_stock')
        ->where('sys_stock_user_accesses.id_user', $id)
        ->get()->toArray();

        return $stocks;
    }
}
