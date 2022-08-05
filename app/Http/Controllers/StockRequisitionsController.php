<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StockUserAccess;
use App\Models\ProductStocks;
use App\Models\Products;
use App\Models\ProductBatches;
use App\Models\StockRequisitions;
use App\Models\StockRequisitionProducts;
use App\Models\ProductionComposition;
use App\Models\ProductionProducts;
use Auth;



class StockRequisitionsController extends Controller
{
    
    public function approveRequest($id){
        $requesition = $this->approve($id);

        $products = StockRequisitionProducts::selectRaw('sys_stock_requisition_products.*, p.product_name, b.product_batch_name')
        ->join('sys_products as p', 'sys_stock_requisition_products.id_product', '=', 'p.id_product')
        ->join('sys_product_batches as b', 'sys_stock_requisition_products.id_product_batch', '=', 'b.id_product_batch')
        ->where('sys_stock_requisition_products.id_stock_requisition', $id)->get()->toArray();

        return view('stock_request.approve', compact('requesition', 'products'));
    }

    public function approve($id){
        $requesition = StockRequisitions::selectRaw('sys_stock_requisitions.id_stock_requisition, sys_stock_requisitions.created_at as date,sys_stock_requisitions.stock_requisition_requester, sys_stock_requisitions.stock_requisition_origin, sys_stock_requisitions.stock_requisition_destiny, o.stock_name as origin,  d.stock_name as destiny , stock_requisition_obs, CONCAT(u.user_f_name," ",u.user_s_name) as requester')
        ->leftJoin('sys_stock as o', 'sys_stock_requisitions.stock_requisition_origin', '=', 'o.id_stock')
        ->leftJoin('sys_stock as d', 'sys_stock_requisitions.stock_requisition_destiny', '=', 'd.id_stock')
        ->leftJoin('sys_users as u', 'sys_stock_requisitions.stock_requisition_requester', '=', 'u.id_user')
        ->where('sys_stock_requisitions.id_stock_requisition', $id)
        ->get()->first();

        return $requesition;
    }

    public function ApproveStore(Request $request)
    {
        //Recebe dados do post
        $input = $request->all();
        
        try{
            $StockRequisition = StockRequisitions::find($input['id_stock_requisition']);
            $StockRequisition->stock_requisition_status = 2;
            $quantity = 0; // variavel para armazenar a quantidade de produtos que o componente consegue fabricar.
            
            foreach($input['id_product_batch'] as $index => $data){
                //Consultar lotes do produto
                $batches = ProductBatches::find($data);

                // Atualizar quantidade atual
                $StockRequisitionProducts = StockRequisitionProducts::find($input['id_stock_requisition_product'][$index]);
                $StockRequisitionProducts->stock_requisition_approved_qty = $input['qtyNew'][$index];

                // condição se produto nao estiver no lote
                if($input['qtyNew'][$index] <= $batches->product_batch_act_qty){
                    $batches->product_batch_act_qty = $batches->product_batch_act_qty - $input['qtyNew'][$index];
                    $batches->updated_at = date('Y-m-d H:i:s');
                }else{
                    return false;
                }
                
                //update tabela lotes 
                $NewBatches = ProductBatches::create([
                    'product_batch_name' => $batches->product_batch_name,
                    'id_product' => $input['id_product'][$index],
                    'product_batch_price' => $batches->product_batch_price,
                    'product_batch_qty' => $input['qtyNew'][$index],
                    'product_batch_act_qty' => $input['qtyNew'][$index],
                    'product_batch_validity' => $batches->product_batch_validity,
                    'product_batch_ipi' => $batches->product_batch_ipi,
                    'product_batch_icms' => $batches->product_batch_icms,
                    'id_stock' => $input['stock_requisition_destiny'],
                ]);

                if($StockRequisition->is_production == 1){ // se for uma requisição criada por uma produção
                    // fazer o calculo para diminuir a quantidade q vai ser produzida
                    $composition = ProductionComposition::selectRaw('pc.product_composition_qty as qty, id_production_composition, pdp.id_production_product')
                    ->join('sys_production_products as pdp', 'pdp.id_production_product', '=', 'sys_production_compositions.id_production_product')
                    ->join('sys_product_composition as pc', 'pdp.id_product', '=', 'pc.id_product')
                    ->where('sys_production_compositions.id_stock_requisition', $input['id_stock_requisition'])
                    ->where('sys_production_compositions.id_product', $input['id_product'][$index])
                    ->where('pc.id_composition', $input['id_product'][$index])
                    ->where('sys_production_compositions.id_product_batch', $data)
                    ->get()->first();

                    $quantity = floor($input['qtyNew'][$index] / $composition->qty); // verificar quanto do produto consegue ser produzido com essa quantidade

                    $productionComposition = ProductionComposition::find($composition->id_production_composition);
                    $productionComposition->id_new_product_batch = $NewBatches->id_product_batch;
                    $productionComposition->production_composition_approved_qty = $input['qtyNew'][$index];
                    $productionComposition->save();

                    $ProductionProducts = ProductionProducts::find($composition->id_production_product);
                    $ProductionProducts->production_product_remaining_qty -= $quantity;
                    $ProductionProducts->save();
    
                    $NewBatches->product_batch_name = $ProductionProducts->production_product_batch.$NewBatches->id_product_batch;
                    $NewBatches->product_batch_price = $NewBatches->product_batch_price * (1-($batches->product_batch_icms/100));
                    $NewBatches->save();
                }
                
                $StockRequisitionProducts->save();
                $batches->save();
            }

            $StockRequisition->save();
        } catch(Exception $e){
            DB::rollback();
            return false;
        }

    }

    
}

