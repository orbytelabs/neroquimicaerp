<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionProducts;
use App\Models\Production;
use App\Models\ProductComposition;
use App\Models\ProductionComposition;
use App\Models\ProductBatches;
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
                'production_status' => 1,
                'id_stock' => $input['id_stock'],
            ]);

            foreach($input['product_id'] as $index => $data){
                $production->products()->attach($data, [
                    'id_packing' => $input['packing_id'][$index],
                    'production_product_batch' => $input['product_batch'][$index],
                    'production_product_qty' => $input['product_qtd'][$index],
                    'production_product_description' => $input['product_description'][$index],
                    'production_product_status' => 1,
                ]);
            }

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function viewProduction(Request $request, $production_id){
        $production = Production::find($production_id);

        $products = ProductionProducts::selectRaw('sys_production_products.*, CONCAT("(", product.product_sku, ") ", product.product_name) as product_name, product.product_unit, CONCAT("(", packing.product_sku, ") ", packing.product_name) as packing_name')
        ->join('sys_products as product', 'sys_production_products.id_product', '=', 'product.id_product')
        ->join('sys_products as packing', 'sys_production_products.id_packing', '=', 'packing.id_product')
        ->where('id_production', $production_id)->get()->toArray();

        foreach($products as $index => $data){
            $products[$index]['composition'] = ProductComposition::selectRaw('id_composition, sys_products.id_product, product_composition_qty, CONCAT("(", product_sku, ") ", product_name) as composition_name, product_unit')
            ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
            ->where('sys_product_composition.id_product', $data['id_product'])->get()->toArray();

            $products[$index]['product_composition'] = ProductionComposition::selectRaw('CONCAT("(", product.product_sku, ") ", product.product_name) as composition_name, batch.product_batch_name, product.product_unit, production_composition_qty')
            ->join('sys_production_products as pdp', 'pdp.id_production_product', '=', 'sys_production_compositions.id_production_product')
            ->join('sys_products as product', 'sys_production_compositions.id_product', '=', 'product.id_product')
            ->join('sys_product_batches as batch', 'sys_production_compositions.id_product_batch', '=', 'batch.id_product_batch')
            ->where('pdp.id_product', $data['id_product'])->get()->toArray();
        }
        
        return view('production.start_production', compact('products', 'production'));
    }

    public function getProductComposition(Request $request, $id){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductComposition::selectRaw('sys_products.id_product as id, CONCAT("(", product_sku, ") ", product_name) as name')
        ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
        ->where('sys_product_composition.id_product', $id)
        ->whereRaw('CONCAT("(", product_sku, ") ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function startProduction(Request $request, $id){
        $input = $request->all();
        $requested_products = [];
        $composition_quantity = [];
        
        $ProductionProducts = ProductionProducts::find($id);
        $composition = ProductionProducts::selectRaw('pcp.*') // pegar a composição do produto.
        ->join('sys_product_composition as pcp', 'pcp.id_product', '=', 'sys_production_products.id_product')
        ->where('id_production_product', $id)->get()->toArray();

        $id_product = $ProductionProducts->id_product;

        foreach($input['product_id'][$id_product] as $index => $data){ // somar a quantidade dos componentes escolhidos no front
            if(isset($composition_quantity[$data]))
                $composition_quantity[$data] += $input['product_qtd'][$id_product][$index];
            else
                $composition_quantity[$data] = $input['product_qtd'][$id_product][$index];
        }

        foreach($composition as $index => $data){ // verificar se foi inserido a quantidade de componentes necessaria
            $requested_products = $ProductionProducts->production_product_qty * $data['product_composition_qty'];

            if(!isset($composition_quantity[$data['id_composition']]) || $requested_products != $composition_quantity[$data['id_composition']]){
                return response()->json([
                    'code' => 401,
                    'message' => 'O produto não possui todos os componentes necessários para ser produzido.',
                ], 401);
            }
        }

        try{
            foreach($input['product_id'][$id_product] as $index => $data){ 
                $batch = ProductBatches::find($input['batch_id'][$id_product][$index]);
    
                if($batch->product_batch_act_qty - $input['product_qtd'][$id_product][$index] >= 0){ // verificar se é possivel retirar a quantidade do lote escolhido
                    $batch->product_batch_act_qty -= $input['product_qtd'][$id_product][$index]; // retirar a quantidade do lote escolhido
                    
                    $new_batch = ProductBatches::create([ // criar um novo lote no estoque de produção para alocar os produtos.
                        'product_batch_name' => 'PROD'.$ProductionProducts->id_production_product.'-'.strtoupper(substr(md5(date('d/m/Y H:i:s'), null), 0, 8)),
                        'product_batch_price' => $batch->product_batch_price,
                        'product_batch_qty' => $input['product_qtd'][$id_product][$index],
                        'product_batch_act_qty' => $input['product_qtd'][$id_product][$index],
                        'product_batch_validity' => $batch->product_batch_validity,
                        'id_product' => $batch->id_product,
                        'id_stock' => 1,
                    ]);
    
                    ProductionComposition::create([ // 
                        'id_product' => $data,
                        'id_product_batch' => $input['batch_id'][$id_product][$index],
                        'id_new_product_batch' => $new_batch->id_product_batch,
                        'id_production_product' => $ProductionProducts->id_production_product,
                        'production_composition_qty' => $input['product_qtd'][$id_product][$index],
                    ]);

                    $batch->save();
                }
                else{
                    return response()->json([
                        'code' => 401,
                        'message' => 'Você não pode retirar mais que a quantidade que o estoque possuí',
                    ], 401);
                }
            }
    
            $ProductionProducts->production_product_status = 2; // status de em produção

            $Production = Production::find($ProductionProducts->id_production);
            $Production->production_status = 2; //status de em produção

            $ProductionProducts->save();
            $Production->save();

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function cancelProduction($id){
        $Production = Production::find($id);
        $Production->production_status = 4; // status de cancelado
        $Production->save();
    }
}