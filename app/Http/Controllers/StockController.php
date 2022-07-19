<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreStock;
use App\Http\Requests\UpdateStock;
use App\Models\Stock;
use Auth;

class StockController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Estoques (possivelmente um datatable)
        return view("stocks.index"); // retornar para a index de estoque
    }

    public function list(Request $request){
        $data = Stock::selectRaw("id_stock, stock_name, department_name, stock_description, stock_active")
                    ->leftJoin('sys_departments as dp', 'dp.id_department', '=', 'sys_stock.id_department')
                    ->whereNotIn('id_stock', [1, 2, 3]); // adicionar o 3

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

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = Stock::selectRaw('id_stock as id, stock_name as name')
        ->whereRaw('stock_name like "%'.$search.'%"')
        ->whereNotIn('id_stock', [1, 2, 3])
        ->get();
        
        return response()->json($data);
    }


    public function store(StoreStock $request)
    {
        $input = $request->all();
        $input['stock_active'] = $input['stock_active'] == 'on' ? 1 : 0;

        try{
            $stock = Stock::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("stocks.index");
    }

    public function update(UpdateStock $request, $stock_id)
    {
        $input = $request->all();
        $input['stock_active'] = $input['stock_active'] == 'on' ? 1 : 0;

        $stock = Stock::find($stock_id);

        try{
            $stock->update($input);
        }
        catch(Exception $e){
            return false;
        }

            return view("stocks.index");
    }

    public function show($stock_id)
    {
        $stock = Stock::selectRaw("id_stock, dp.id_department, stock_name, stock_description, stock_active, department_name")
                ->leftJoin('sys_departments as dp', 'dp.id_department', '=', 'sys_stock.id_department')
                ->where('id_stock', $stock_id)
                ->get()->first();

        return $stock;
    }

    public function destroy($stock_id)
    {
        $stock = Stock::find($stock_id);

        try{
            $stock->delete();
        }
        catch(Exception $e){
        }
    }

    public function getByUserPermissionToPurchaseRequest(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Stock::getByUserPermissionToPurchaseRequest(Auth::user()->id_user, $search);

        return response()->json($data);
    }
}
