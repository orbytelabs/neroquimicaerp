<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionProducts;
use App\Models\Production;
use App\Models\ProductComposition;
use App\Models\ProductionComposition;
use App\Models\ProductBatches;
use App\Models\Products;
use App\Models\StockRequisitions;
use App\Models\StockRequisitionProducts;
use App\Models\Quotations;
use App\Models\QuotationProducts;
use App\Models\Sales;
use App\Models\SaleProducts;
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
        $data = Production::
        selectRaw('sys_productions.*, DATE_FORMAT(production_maxdate, "%d/%m/%Y") as custom_date, stock_name, user_f_name, user_s_name, sale_code, client_corporate_name')
        ->join('sys_stock', 'sys_productions.id_stock', '=', 'sys_stock.id_stock')
        ->leftjoin('sys_sales', 'sys_productions.id_quotation', '=', 'sys_sales.id_quotation')
        ->leftjoin('sys_clients', 'sys_sales.id_client', '=', 'sys_clients.id_client')
        ->join('sys_users', 'sys_productions.created_by', '=', 'sys_users.id_user')
        ->orderBy('id_production', 'DESC');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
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
                    'production_product_remaining_qty' => $input['product_qtd'][$index],
                ]);
            }

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function viewProduction(Request $request, $production_id){
        $production = Production::find($production_id);

        $products = ProductionProducts::selectRaw('sys_production_products.*, CONCAT(product.product_sku, " - ", product.product_name) as product_name, product.product_unit, CONCAT(packing.product_sku, " - ", packing.product_name) as packing_name')
        ->join('sys_products as product', 'sys_production_products.id_product', '=', 'product.id_product')
        ->leftJoin('sys_products as packing', 'sys_production_products.id_packing', '=', 'packing.id_product')
        ->where('id_production', $production_id)->get()->toArray();

        foreach($products as $index => $data){
            $products[$index]['composition'] = ProductComposition::selectRaw('id_composition, sys_products.id_product, product_composition_qty, CONCAT(product_sku, " - ", product_name) as composition_name, product_unit')
            ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
            ->where('sys_product_composition.id_product', $data['id_product'])->get()->toArray();
            
            $stockRequisition = StockRequisitions::selectRaw('DISTINCT sys_stock_requisitions.id_stock_requisition, pc.production_composition_status, stock_requisition_status')
            ->join('sys_production_compositions as pc', 'pc.id_stock_requisition', '=', 'sys_stock_requisitions.id_stock_requisition')
            ->where('id_production_product', $data['id_production_product'])->get()->toArray();

            $products[$index]['solicitation'] = [];

            foreach($stockRequisition as $i => $value){
                $products[$index]['solicitation'][$value['id_stock_requisition']]['id_stock_requisition'] = $value['id_stock_requisition'];
                $products[$index]['solicitation'][$value['id_stock_requisition']]['composition_status'] = $value['production_composition_status'];
                $products[$index]['solicitation'][$value['id_stock_requisition']]['requisition_status'] = $value['stock_requisition_status'];
                
                $products[$index]['solicitation'][$value['id_stock_requisition']]['product_composition'] = 
                ProductionComposition::selectRaw('DISTINCT(id_production_composition), CONCAT(product.product_sku, " - ", product.product_name) as composition_name, batch.product_batch_name, product.product_unit')
                ->selectRaw('production_composition_qty, production_composition_approved_qty as approved_quantity, stock_requisition_status')
                ->join('sys_stock_requisitions as str', 'sys_production_compositions.id_stock_requisition', '=', 'str.id_stock_requisition')
                ->join('sys_production_products as pdp', 'pdp.id_production_product', '=', 'sys_production_compositions.id_production_product')
                ->join('sys_products as product', 'sys_production_compositions.id_product', '=', 'product.id_product')
                ->join('sys_product_batches as batch', 'sys_production_compositions.id_product_batch', '=', 'batch.id_product_batch')
                ->where('pdp.id_product', $data['id_product'])
                ->where('str.id_stock_requisition', $value['id_stock_requisition'])
                ->get()->toArray();
            }

        }
        
        return view('production.start_production', compact('products', 'production'));
    }

    public function getProductComposition(Request $request, $id){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = ProductComposition::selectRaw('sys_products.id_product as id, CONCAT(product_sku, " - ", product_name) as name')
        ->join('sys_products', 'sys_product_composition.id_composition', '=', 'sys_products.id_product')
        ->where('sys_product_composition.id_product', $id)
        ->whereRaw('CONCAT( product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function requestMaterial(Request $request, $id){
        $input = $request->all();
        $requested_products = [];
        $composition_quantity = [];
        
        $ProductionProducts = ProductionProducts::find($id);
        $Production = Production::find($ProductionProducts->id_production);
        $Product = Products::find($ProductionProducts->id_product);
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
            $requested_products = $ProductionProducts->production_product_remaining_qty * $data['product_composition_qty'];

            if(!isset($composition_quantity[$data['id_composition']]) || $requested_products != $composition_quantity[$data['id_composition']]){
                if(isset($composition_quantity[$data['id_composition']]) && $requested_products % $composition_quantity[$data['id_composition']] != 0){
                    $requested_products = $ProductionProducts->production_product_remaining_qty * $data['product_composition_qty'];
                    
                    
                    // return response()->json([
                    //     'code' => 401,
                    //     'message' => 'O produto não possui todos os componentes necessários para ser produzido.',
                    // ], 401);
                }
            }
        }

        try{
            $stockRequisition = StockRequisitions::create([
                'created_by' => Auth::user()->id_user,
                'stock_requisition_origin' => $Production->id_stock,
                'stock_requisition_destiny' => 1,
                'stock_requisition_obs' => 'Solicitação de materia prima para a produção do item: ('.$Product->product_sku.') '.$Product->product_name,
                'stock_requisition_requester' => Auth::user()->id_user,
                'is_production' => 1,
                'stock_requisition_status' => 1,
            ]);
    
            foreach($input['product_id'][$id_product] as $index => $data){ 
                $batch = ProductBatches::find($input['batch_id'][$id_product][$index]);
    
                if($batch->product_batch_act_qty - $input['product_qtd'][$id_product][$index] >= 0){ // verificar se é possivel retirar a quantidade do lote escolhido
                    //$batch->product_batch_act_qty -= $input['product_qtd'][$id_product][$index]; // retirar a quantidade do lote escolhido
            
                    StockRequisitionProducts::create([
                        'id_product' => $data,
                        'id_product_batch' => $input['batch_id'][$id_product][$index],
                        'stock_requisition_product_qty' => $input['product_qtd'][$id_product][$index],
                        'id_stock_requisition' => $stockRequisition['id_stock_requisition'],
                        'stock_requisition_approved_qty' => 0,
                    ]);
                    
                    ProductionComposition::create([ // 
                        'id_product' => $data,
                        'id_product_batch' => $input['batch_id'][$id_product][$index],
                        'id_stock_requisition' => $stockRequisition['id_stock_requisition'],
                        'id_production_product' => $ProductionProducts->id_production_product,
                        'production_composition_status' => 1,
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
    
            $ProductionProducts->production_product_status = 2; // status de aguardando materiais.

            $Production = Production::find($ProductionProducts->id_production);
            $Production->production_status = 2; //status de em produção

            $ProductionProducts->save();
            $Production->save();

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function startProduction($id){
        try{
            $compositions = ProductionComposition::where('id_stock_requisition', $id)->update([
                'production_composition_status' => 2,
            ]);

            $compositions = ProductionComposition::where('id_stock_requisition', $id)->get();
            
            foreach($compositions as $index => $data){
                $batch = ProductBatches::find($data->id_new_product_batch);
                $batch->product_batch_act_qty = 0;
                $batch->save();
            }

        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function endProduction($id){
        try{
            $ProductionCompositions = ProductionComposition::where('id_stock_requisition', $id)->get();
            
            foreach($ProductionCompositions as $index => $data){
                $composition = ProductionComposition::selectRaw('sys_production_compositions.id_new_product_batch, sys_production_compositions.production_composition_approved_qty, pc.product_composition_qty as qty, pdp.id_production_product')
                ->join('sys_production_products as pdp', 'pdp.id_production_product', '=', 'sys_production_compositions.id_production_product')
                ->join('sys_product_composition as pc', 'pdp.id_product', '=', 'pc.id_product')
                ->where('sys_production_compositions.id_product', $data->id_product)
                ->where('sys_production_compositions.id_stock_requisition', $id)
                ->where('pc.id_composition', $data->id_product)
                ->where('id_production_composition', $data->id_production_composition)
                ->get()->first();

                // verificar quanto do produto consegue ser produzido com essa quantidade
                if(isset($quantity[$data->id_product]))
                    $quantity[$data->id_product] += floor($composition->production_composition_approved_qty / $composition->qty); 
                else
                    $quantity[$data->id_product] = floor($composition->production_composition_approved_qty / $composition->qty); 
            }
            
            $lower_quantity = min($quantity);

            $ProductionProducts = ProductionProducts::find($composition->id_production_product);
            $Production = Production::find($ProductionProducts->id_production);
            $oldBatch = ProductBatches::find($composition->id_new_product_batch);

            $total = ProductionComposition::selectRaw('sum(product_batch_price * production_composition_approved_qty) as total')
            ->leftJoin('sys_product_batches as pb', 'sys_production_compositions.id_new_product_batch', '=', 'pb.id_product_batch')
            ->where('id_production_product', $composition->id_production_product)->first();
            
            if($ProductionProducts->id_product_batch){
                $batch = ProductBatches::find($ProductionProducts->id_product_batch);
                $batch->product_batch_act_qty += $lower_quantity;
                $batch->product_batch_qty += $lower_quantity;
                $batch->product_batch_price = $total->total / $batch->product_batch_qty;
                $batch->save();
            }
            else{
                $batch = ProductBatches::create([
                    'product_batch_name' => $Production->production_number,
                    'id_product' => $ProductionProducts->id_product,
                    'product_batch_price' => $total->total / $lower_quantity,
                    'product_batch_qty' => $lower_quantity,
                    'product_batch_act_qty' => $lower_quantity,
                    'product_batch_validity' => $oldBatch->product_batch_validity,
                    'product_batch_ipi' => null,
                    'product_batch_icms' => null,
                    'id_stock' => $Production->id_stock,
                ]);

                $ProductionProducts->id_product_batch = $batch->id_product_batch;
                $ProductionProducts->save();
            }

            if($ProductionProducts->production_product_qty <= $batch->product_batch_qty){ //caso a quantidade requerida do numero tenha sido atingida
                // finaliza a produção do produto
                $ProductionProducts->production_product_status = 3;
                $ProductionProducts->save();

                // caso a produção tenha o id_quotation
                if($Production->id_quotation){
                    // atualiza o id do lote dos produtos.
                    QuotationProducts::where('id_quotation', $Production->id_quotation)
                    ->where('id_product', $ProductionProducts->id_product)
                    ->update(['id_product_batch' => $batch->id_product_batch]);

                    $Sale = Sales::where('id_quotation', $Production->id_quotation)->first();
                    SaleProducts::where('id_sale', $Sale->id_sale)
                    ->where('id_product', $ProductionProducts->id_product)
                    ->update([
                        'id_product_batch' => $batch->id_product_batch
                    ]);
                }
            }

            $quantity_products = ProductionProducts::selectRaw('count(*) as total, sum(if(production_product_status = 3, 1, 0)) as total_end')
            ->where('id_production', $Production->id_production)->first();
            
            if($quantity_products->total == $quantity_products->total_end){ // caso todos os produtos tenham sido finalizado
                // finaliza a produção
                $Production->production_status = 3;
                $Production->save();

                // caso a produção tenha sido finalizada e tenha o id_quotation
                if($Production->id_quotation){
                    // passa a cotação para o proximo passo.
                    $Quotation = Quotations::find($Production->id_quotation);

                    Sales::where('id_quotation', $Production->id_quotation)
                    ->update([
                        'sale_status' => 'Aguardando NF',
                    ]);

                    $Quotation->quotation_status = 3;
                    $Quotation->save();
                }
            }

            $ProductionCompositions = ProductionComposition::where('id_stock_requisition', $id)->update([
                'production_composition_status' => 3,
            ]);
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function cancelProduction($id){
        $Production = Production::find($id);
        $Production->production_status = 4; // status de cancelado
        $Production->save();
        
        // $products = ProductionProducts::where('id_production', $id)->get()->toArray();
        // foreach($products as $v => $p){
        //     $compositions = ProductionComposition::where('id_production_product', $p->id_production_product)->get()->toArray();
        //     foreach($compositions as $index => $data){
        //         $new_b = ProductBatches::find($data['id_product_batch']);
        //         $b = ProductBatches::find($data['id_new_product_batch']);
    
        //         $b->product_batch_act_qty += $new_b->product_batch_qty;
        //         $b->save();
    
        //         $composition = ProductionComposition::find($data['id_production_composition']);
        //         $composition->id_new_product_batch = null;
        //         $composition->save();
    
        //         $new_b->delete();
        //     }
        // }

    }
}