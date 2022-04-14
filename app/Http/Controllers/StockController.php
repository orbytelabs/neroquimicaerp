<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Request\StoreStock;
use App\Request\UpdateStock;
use App\Models\Stock;

class StockController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Estoques (possivelmente um datatable)
        $stock = Stock::all();
        return view("stocks.index", compact('stock')); // retornar para a index de estoque
    }

    public function list(){
        $stocks = Stock::all();

        $table = [
            "draw" => 1,
            "recordsTotal" => count($stocks),
            "recordsFiltered" => count($stocks),
            'data' => $stocks,
        ];

        return $table;
    }

    public function getToSelect(){
        
    }


    public function Store(StoreStock $request)
    {
        $input = $request->all();

        try{
            $stock = Stock::create($input);
            Flash::success('Estoque criado com sucesso.');
        }
        catch(Exception $e)
        {
            Flash::error('Houve um erro, tente novamente.');
            return redirect(route('stocks.create', $input));
        }

        return view("stocks.create");
    }

    public function update(UpdateStock $request, $stock_id)
    {
        $input = $request->all();

        $stock = Stock::find($stock_id);

        try{
            $stock->update($input);
            Flash::success("Estoque editado com sucesso. ");
        }
        catch(Exception $e){
            Flash::error("Houve um erro, tente novamente.");
            return redirect(route("stocks.edit", $input));
        }

            return view("stocks.edit");
    }

    public function show($stock_id)
    {
        $stock = Stock::find($stock_id);

        return view("stocks.show", compact("stock"));
    }

    public function destroy($stock_id)
    {
        $stock = Stock::find($stock_id);

        try{
            $stock->delete();
            Flash::success("Estoque deletado com sucesso.");
        }
        catch(Exception $e){
            Flash::error("Houve um erro, tente novamente.");
        }
    }
}
