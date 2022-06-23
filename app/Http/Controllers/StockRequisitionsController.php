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

        //Buscar itens requistados

        dd($input);

      try{

        foreach($input['id_product_batch'] as $index => $data){
            
            //Consultar lotes do produto ATT
            $batches = ProductBatches::find($data);

            // Atualizar quantidade atual

            // condição se produto nao estiver no lote

            if($input['qtyNew'][$index] < $batches->product_batch_act_qty){
                
                $batches->product_batch_act_qty = $batches->product_batch_act_qty - $input['qtyNew'][$index];
                $batches->updated_at = date('Y-m-d H:i:s');

            }else{

                return false;

            }


            //update tabela lotes 

            $NewBatches = array(

                'product_batch_name' => $batches->product_batch_name,
                'id_product' => $input['id_product'][$index],
                'product_batch_price' => $batches->product_batch_price,
                'product_batch_qty' => $input['qtyNew'][$index],
                'product_batch_act_qty' => $input['qtyNew'][$index],
                'product_batch_validity' => $batches->product_batch_validity,
                'id_stock' => $input['stock_requisition_destiny'],

                
            ); 


            $batches->save();
            
            // Inserindo os dados do array para o novo lote

            ProductBatches::create($NewBatches);

         
    }
    } catch(Exception $e){
        DB::rollback();
        return false;
    }

    }

    
}

