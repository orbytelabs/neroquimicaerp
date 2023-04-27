<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestProducts;
use App\Models\User;
use Auth;
use App\Http\Controllers\Controller;
use DB;

class PurchaseRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)
        
        return view("purchase_request.index"); // retornar para a index de users
    }

    public function indexToApprove(){
        return view("approve_purchase_request.index");
    }

    public function list(Request $request){
        
        $data = PurchaseRequest::selectRaw('sys_purchase_requests.*,spi.purchase_invoice_number ,spo.id_purchase_order, spr.purchase_reason_name, DATE_FORMAT(sys_purchase_requests.purchase_request_maxdate, "%d/%m/%Y") as custom_max_data, stock_name, CONCAT(buyer.user_f_name, " ", buyer.user_s_name) as buyer_name, CONCAT(u.user_f_name, " ", u.user_s_name) as u_name')
                            ->join('sys_stock_user_accesses as ssua', 'sys_purchase_requests.id_stock', '=', 'ssua.id_stock')
                            ->join('sys_stock', 'sys_purchase_requests.id_stock', '=', 'sys_stock.id_stock')
                            ->join('sys_purchase_reasons as spr', 'sys_purchase_requests.id_purchase_reason', '=', 'spr.id_purchase_reason')
                            ->leftJoin('sys_users as buyer', 'sys_purchase_requests.purchase_request_buyer', '=', 'buyer.id_user')
                            ->leftJoin('sys_users as u', 'sys_purchase_requests.created_by', '=', 'u.id_user')
                            ->leftJoin('sys_purchase_orders as spo', 'spo.id_purchase_request', '=', 'sys_purchase_requests.id_purchase_request')
                            ->leftJoin('sys_purchase_invoice as spi', 'spi.id_purchase_order', '=', 'spo.id_purchase_order');

                            if(Auth::user()->id_user != 1)
                                $data = $data->where('sys_purchase_requests.created_by', Auth::user()->id_user);

                            $data = $data->where('ssua.id_user', Auth::user()->id_user)
                            ->whereIn('ssua.stock_user_access_permission', [1,3]);
        
        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function listToApprove(Request $request){
        $data = PurchaseRequest::selectRaw('sys_purchase_requests.*, spr.purchase_reason_name, DATE_FORMAT(sys_purchase_requests.purchase_request_maxdate, "%d/%m/%Y") as custom_max_data, stock_name, CONCAT(buyer.user_f_name, " ", buyer.user_s_name) as buyer_name, CONCAT(u.user_f_name, " ", u.user_s_name) as u_name')
                            ->join('sys_stock', 'sys_purchase_requests.id_stock', '=', 'sys_stock.id_stock')
                            ->join('sys_purchase_reasons as spr', 'sys_purchase_requests.id_purchase_reason', '=', 'spr.id_purchase_reason')
                            ->leftJoin('sys_users as buyer', 'sys_purchase_requests.purchase_request_buyer', '=', 'buyer.id_user')
                            ->leftJoin('sys_users as u', 'sys_purchase_requests.created_by', '=', 'u.id_user')
                            ->whereNull('purchase_request_approved');
        
        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];
        
        return $table;
    }

    public function getData($id){
        $data = PurchaseRequest::selectRaw('sys_purchase_requests.*, spr.purchase_reason_name, DATE_FORMAT(sys_purchase_requests.purchase_request_maxdate, "%d/%m/%Y") as custom_max_data, stock_name, CONCAT(buyer.user_f_name, " ", buyer.user_s_name) as buyer_name, CONCAT(u.user_f_name, " ", u.user_s_name) as u_name')
                            ->join('sys_stock', 'sys_purchase_requests.id_stock', '=', 'sys_stock.id_stock')
                            ->join('sys_purchase_reasons as spr', 'sys_purchase_requests.id_purchase_reason', '=', 'spr.id_purchase_reason')
                            ->leftJoin('sys_users as buyer', 'sys_purchase_requests.purchase_request_buyer', '=', 'buyer.id_user')
                            ->leftJoin('sys_users as u', 'sys_purchase_requests.created_by', '=', 'u.id_user')
                            ->where('sys_purchase_requests.id_purchase_request', $id)->first();

        $data['products'] = PurchaseRequestProducts::
        selectRaw('purchase_request_product_qty as quantity, product_name, product_unit, ppb.provider_name, ppb.budget_product_price')
        ->join('sys_products', 'sys_purchase_request_products.id_product', '=', 'sys_products.id_product')
        ->leftJoin(
            DB::raw('(select id_product, provider_name, budget_product_price from 
            sys_purchase_budget_products as pbp
            left join sys_purchase_budgets as pb on pbp.id_purchase_budget = pb.id_purchase_budget
            left join sys_providers as pr on pb.id_provider = pr.id_provider
            order by pb.created_at desc
            limit 1) as ppb'),
            function($query){
                $query->on('sys_products.id_product', '=', 'ppb.id_product');
            }
        )
        ->where('id_purchase_request', $id)->get()->toArray();
        
        return $data;                                                    
    }

    public function approvePurchaseRequest(Request $request, $id){
        $input = $request->all();
        $purchaseRequest = PurchaseRequest::find($id);

        try{
            $purchaseRequest->purchase_request_approved_by = Auth::user()->id_user;
            $purchaseRequest->purchase_request_status = 1;
            $purchaseRequest->purchase_request_approved = ($input['is_approved'] == 'true' ? 1 : 0);
            $purchaseRequest->save();
        } catch(Exception $e){

        }
    }

    public function create(){
        $users = User::selectRaw('sys_users.*')
        ->join('sys_users_access as ua', 'sys_users.id_user', '=', 'ua.id_user')
        ->join('sys_routes as r', 'ua.id_route', '=', 'r.id_route')
        ->where(function($query){
            $query->where('r.route', 'purchase_budget.index')
            ->orWhere('r.route', 'all');
        })
        ->where('sys_users.id_status', 2)
        ->where('sys_users.id_user', '<>', 1)
        ->get();
        
        return view("purchase_request.create", compact('users'));
    }

    public function store(Request $request){
        $input = $request->all();

        $input['created_by'] = Auth::user()->id_user;

        $date = str_replace('/', '-', $input['purchase_request_maxdate']);
        $input['purchase_request_maxdate'] = date('Y-m-d H:i:s', strtotime($date));
        $input['purchase_request_status'] = 0;

        try{
            $purchaseRequest = PurchaseRequest::create($input);
            
            foreach($input['product_id'] as $index => $data){
                $purchaseRequest->purchaseProducts()->attach($data, ['purchase_request_product_qty' => $input['quantity'][$index]]);
            }
        }
        catch(Exception $e){
            DB::rollback();
            return false;
        }

        return view("purchase_request.index");
    }

    public function destroy($purchase_reason_id){
        $purchaseRequest = PurchaseRequest::find($purchase_reason_id);

        try{
            $purchaseRequest->purchaseProducts()->detach();
            $purchaseRequest->delete();
        }
        catch(Exception $e){
            return view('purchase_request.index');
        }

        return view('purchase_request.index');
    }
}
