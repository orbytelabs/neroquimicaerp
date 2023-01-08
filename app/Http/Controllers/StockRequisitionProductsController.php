<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StockUserAccess;
use App\Models\ProductStocks;
use App\Models\ProductBatches;
use App\Models\StockRequisitions;
use App\Models\StockRequisitionProducts;

use Auth;


class StockRequisitionProductsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function indexRequest()
    {
        $users = User::all();
        $user = Auth::user()->id_user;
        $stocks = $this->getStock($user);
         // puxar os dados necessarios para retornar junta da tela de Estoque 
        return view("stock_request.indexrequest", compact('users','stocks')); // retornar para a index de estoque
    }

    public function create()
    {
        $users = User::all();
        $user = Auth::user()->id_user;
        $stocks = $this->getStock($user);
         // puxar os dados necessarios para retornar junta da tela de Estoque 
        return view("stock_request.create", compact('users','stocks')); // retornar para a index de estoque
    }

    public function store(Request $request)
    {
        $input = $request->all();
        
        try{
            $description = StockRequisitions::create([
                'created_by' => Auth::user()->id_user,
                'stock_requisition_origin' => $input['stock_requisition_origin'],
                'stock_requisition_destiny' => $input['stock_requisition_destiny'],
                'stock_requisition_obs' => $input['stock_requisition_obs'],
                'stock_requisition_requester' => Auth::user()->id_user,
                'is_production' => 0,
                'stock_requisition_status' => 1,
            ]);

            foreach($input['products'] as $index => $data){

                StockRequisitionProducts::create([
                    'id_product' => $input['products'][$index],
                    'stock_requisition_product_qty' => $input['stock_requisition_product_qty'][$index],
                    'id_stock_requisition' => $description['id_stock_requisition'],
                    'stock_requisition_approved_qty' => 0,
                    'id_product_batch' => $input['batches'][$index]
                ]);
            }
        } catch(Exception $e){
            DB::rollback();
            return false;
        }
    }

    public function destroy($request){
        
        $request = StockRequisitions::find($request);

        try{
            $request->delete();
        }
        catch(Exception $e){
            return view('stock_request.indexrequest');
        }

        return view('stock_request.indexrequest');
    }

    public function ListRequest(Request $request)
    {
        $data = StockRequisitions::selectRaw('sys_stock_requisitions.id_stock_requisition, stock_requisition_origin, sys_stock_requisitions.created_at as date, o.stock_name as origin,  d.stock_name as destiny, stock_requisition_destiny , stock_requisition_obs as obs, CONCAT(u.user_f_name," ",u.user_s_name) as requester')
        ->join('sys_stock_user_accesses as ssua', 'sys_stock_requisitions.stock_requisition_origin', '=', 'ssua.id_stock')
        ->join('sys_stock as o', 'sys_stock_requisitions.stock_requisition_origin', '=', 'o.id_stock')
        ->join('sys_stock as d', 'sys_stock_requisitions.stock_requisition_destiny', '=', 'd.id_stock')
        ->join('sys_users as u', 'sys_stock_requisitions.stock_requisition_requester', '=', 'u.id_user')
        ->where('ssua.id_user', Auth::user()->id_user)
        ->where('ssua.stock_user_access_permission', ">", 1)
        ->where('stock_requisition_status', 1);
        
        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function getStock($id){

        $stocks = StockUserAccess::selectRaw('sys_stock_user_accesses.id_stock_user_access, stock_user_access_permission as permission, sys_stock.id_stock, sys_stock.stock_name')
        ->join('sys_stock', 'sys_stock.id_stock', '=', 'sys_stock_user_accesses.id_stock')
        ->where('sys_stock_user_accesses.id_user', $id)
        ->where('sys_stock_user_accesses.stock_user_access_permission', "<>", 2)
        ->get();

        //->toArray();

        return $stocks;
    }

    public function getStockProduct($stockProduct){

        $stockProducts = ProductStocks::selectRaw('sys_product_stocks.id_product as id, CONCAT(sys_products.product_sku," - ", sys_products.product_name) as name')
        ->join('sys_products', 'sys_product_stocks.id_product', '=', 'sys_products.id_product')
        ->join('sys_product_types as pt', 'sys_products.id_product_type', '=', 'pt.id_product_type')
        ->where('sys_product_stocks.id_stock', $stockProduct)
        ->where('pt.is_service', 0)
        ->where('pt.product_patrimony', 0)
        ->where('sys_products.product_active', 1)
        ->where('sys_products.deleted_at', null)
        ->get();

        return $stockProducts;
    }

    public function getBatch(Request $request, $product_id){
        
        $input = $request->all();

        $Productbatches = ProductBatches::selectRaw('sys_product_batches.id_product, sys_product_batches.id_product_batch ,sys_product_batches.product_batch_name, sys_product_batches.product_batch_qty, sys_products.product_unit')
        ->join('sys_products', 'sys_product_batches.id_product', '=', 'sys_products.id_product')
        ->where('sys_product_batches.id_product', $product_id)
        ->where('sys_product_batches.id_stock', $input)
        ->get();

        $batch ='<option value="" disabled selected>Selecione um lote</option>';
        foreach($Productbatches as $Productbatch) {
            $batch .= '<option qtd="'.$Productbatch->product_batch_qty.'" unit="'.$Productbatch->product_unit.'" value="'.$Productbatch->id_product_batch.'">'.$Productbatch->product_batch_name.'</option>';
        }

        return $batch;
    }
}
