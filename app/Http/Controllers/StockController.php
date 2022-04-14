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
        $stock = Stocks::all();
        return view("stock.index", compact('stock')); // retornar para a index de estoque
    }

    public function list(){
        $stocks = Stocks::all();

        $table = [
            "draw" => 1,
            "recordsTotal" => count($stocks),
            "recordsFiltered" => count($stocks),
            'data' => $stocks,
        ];

        return $table;
    }

    public function create()
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro de estoque
        // provavelmente serao dados necessarios nos selects

        return view("stock.create");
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
            return redirect(route('stock.create', $input));
        }

        return view("stock.create");
    }

    public function edit($stock_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("stock.edit");
    }

    public function update(UpdateStock $request, $stock_id)
    {
        $input = $request->all();

        $stock = Stock::find($stock_id);

        try{
            $stock = Stock::update($input);
            Flash::success("Estoque editado com sucesso. ");
        }
        catch(Exception $e){
            Flash::error("Houve um erro, tente novamente.");
            return redirect(route("stock.edit", $input));
        }

            return view("stock.edit");
    }

    public function show($stock_id)
    {
        $stock = Stock::find($stock_id);

        return view("stock.show", compact("stock"));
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
