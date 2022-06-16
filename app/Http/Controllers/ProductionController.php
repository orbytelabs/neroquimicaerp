<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionProducts;
use App\Models\Production;
use Auth;
use DB;

class ProductionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        return view("production.index");
    }

    public function list(Request $request){
        $transations = Production::
        selectRaw('sys_productions.*, DATE_FORMAT(production_maxdate, "%d/%m/%Y") as custom_date, stock_name, user_f_name, user_s_name')
        ->join('sys_stock', 'sys_productions.id_stock', '=', 'sys_stock.id_stock')
        ->join('sys_users', 'sys_productions.created_by', '=', 'sys_users.id_user')
        ->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($transations),
            "recordsFiltered" => count($transations),
            'data' => $transations,
        ];

        return $table;
    }

    public function create(){
        return view("production.create");
    }

    public function store(Request $request){
        $input = $request->all();

        try{
            $date = str_replace('/', '-', $input['solicitation_maxdate']);
            $input['solicitation_maxdate'] = date('Y-m-d H:i:s', strtotime($date));

            $production = Production::create([
                'created_by' => Auth::user()->id_user,
                'production_description' => $input['description'],
                'production_number' => $input['solicitation_number'],
                'production_maxdate' => $input['solicitation_maxdate'],
                'id_stock' => $input['id_stock'],
            ]);

            foreach($input['product_id'] as $index => $data){
                $production->products()->attach($data, [
                    'id_packing' => $input['packing_id'][$index],
                    'production_product_batch' => $input['product_batch'][$index],
                    'production_product_qty' => $input['product_qtd'][$index],
                    'production_product_description' => $input['product_description'][$index],
                ]);
            }

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function viewProduction(Request $request, $production_id){
        $products = ProductionProducts::where('id_production', $production_id)->get()->toArray();

        foreach($products as $index => $data){
            ProductComposition::selectRaw('id_composition, product_composition_qty, CONCAT("(", product_sku, ") ", product_name) as composition_name, product_unit')
            ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
            ->where('sys_product_composition.id_product', $id_product)->get()->toArray();
        }
        
        dd($products);
        return view('production.start_production');
    }
}