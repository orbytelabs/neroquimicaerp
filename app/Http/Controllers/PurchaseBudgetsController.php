<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestProducts;
use App\Models\PurchaseBudgets;
use App\Models\PurchaseBudgetProducts;
use App\Models\User;
use App\Models\Providers;
use App\Models\PurchaseOrder;
use Auth;
use App\Http\Controllers\Controller;
use DB;

class PurchaseBudgetsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("purchase_budget.index"); // retornar para a index de users
    }

    public function indexApprove(){
        return view("approve_purchase_budget.index"); // retornar para a index de users
    }

    public function createApprovementBudget($purchase_request_id){
        $purchaseBudget = PurchaseBudgets::selectRaw('sys_purchase_budgets.*, shipping_name, DATE_FORMAT(sys_purchase_budgets.purchase_budget_maxdate, "%d/%m/%Y") as max_date, provider_name')
                            ->selectRaw('sum(budget_product_price * budget_product_qty) as budget_product_total')
                            ->selectRaw('avg(provider_rate_product) as avg_provider_rate_product, avg(provider_rate_delivery) as avg_provider_rate_delivery, avg(provider_rate_attendance) as avg_provider_rate_attendance')
                            ->selectRaw('avg(shipping_rate_time) as avg_shipping_rate_time, avg(shipping_rate_attendance) as avg_shipping_rate_attendance')
                            ->leftJoin('sys_providers', 'sys_purchase_budgets.id_provider', '=', 'sys_providers.id_provider')
                            ->leftJoin('sys_shippings', 'sys_purchase_budgets.id_shipping', '=', 'sys_shippings.id_shipping')
                            ->leftJoin('sys_purchase_budget_products', 'sys_purchase_budgets.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
                            ->leftJoin('provider_rates', 'sys_providers.id_provider', '=', 'provider_rates.id_provider')
                            ->leftJoin('shipping_rates', 'sys_shippings.id_shipping', '=', 'shipping_rates.id_shipping')
                            ->where('sys_purchase_budgets.id_purchase_request', $purchase_request_id)
                            ->groupBy('sys_purchase_budgets.id_purchase_budget')
                            ->orderBy('budget_product_total', 'asc')
                            ->get()->toArray();

        $budgets = [];

        foreach($purchaseBudget as $index => $data){
            $budgets[$index] = $data;
            $budgets[$index]['products'] = PurchaseBudgets::selectRaw('CONCAT(product_sku, " - ", product_name) as custom_product, budget_product_price, budget_product_qty')
                                ->leftJoin('sys_purchase_budget_products', 'sys_purchase_budgets.id_purchase_budget', '=', 'sys_purchase_budget_products.id_purchase_budget')
                                ->leftJoin('sys_products', 'sys_purchase_budget_products.id_product', '=', 'sys_products.id_product')
                                ->where('sys_purchase_budgets.id_purchase_request', $purchase_request_id)
                                ->where('sys_purchase_budgets.id_purchase_budget', $data['id_purchase_budget'])
                                ->get()->toArray();
        }

        $purchase_request = PurchaseRequest::selectRaw('purchase_request_justify_provider')->where('id_purchase_request', $purchase_request_id)->first();
        
        return view("approve_purchase_budget.approve", compact('budgets', 'purchase_request', 'purchase_request_id'));
    }

    public function approveBudget(Request $request){
        try{
            PurchaseBudgets::where('id_purchase_request', $request->input('purchase_request_id'))->update([
                'purchase_budget_approved' => 0,
                'purchase_budget_approvedby' => Auth::user()->id_user,
            ]);

            $purchaseRequest = PurchaseRequest::find($request->input('purchase_request_id'));
            $purchaseRequest->purchase_request_status = 3;
    
            if($request->input('is_approved') == 1){
                $purchaseBudget = PurchaseBudgets::find($request->input('id'));
                $purchaseBudget->purchase_budget_approved = 1;
                $purchaseBudget->save();

                PurchaseOrder::create([
                    'id_status' => 4,
                    'purchase_order_justify' => $request->input('justify'),
                    'id_purchase_request' => $request->input('purchase_request_id'),
                    'id_purchase_budget' => $request->input('id'),
                ]);
            }
            else{
                $purchaseRequest->purchase_request_status = 1;
                $budgets = PurchaseBudgets::where('id_purchase_request', $request->input('purchase_request_id'))->get();
                foreach ($budgets as $key => $value) {
                    PurchaseBudgetsProducts::where('id_purchase_budget', $value['id_purchase_budget'])->forceDelete();
                }
                PurchaseBudgets::where('id_purchase_request', $request->input('purchase_request_id'))->forceDelete();

            }

            $purchaseRequest->save();
        } catch(Exception $e){
            return false;
        }
        
        return view("approve_purchase_budget.index");
    }

    public function listToApproveBudget(Request $request){
        $data = PurchaseRequest::selectRaw('DISTINCT(sys_purchase_requests.id_purchase_request), spr.purchase_reason_name, DATE_FORMAT(sys_purchase_requests.purchase_request_maxdate, "%d/%m/%Y") as custom_max_data, stock_name, CONCAT(buyer.user_f_name, " ", buyer.user_s_name) as buyer_name, CONCAT(u.user_f_name, " ", u.user_s_name) as u_name')
        ->join('sys_stock', 'sys_purchase_requests.id_stock', '=', 'sys_stock.id_stock')
        ->join('sys_purchase_reasons as spr', 'sys_purchase_requests.id_purchase_reason', '=', 'spr.id_purchase_reason')
        ->leftJoin('sys_users as buyer', 'sys_purchase_requests.purchase_request_buyer', '=', 'buyer.id_user')
        ->leftJoin('sys_users as u', 'sys_purchase_requests.created_by', '=', 'u.id_user')
        ->join('sys_purchase_budgets as pb', 'sys_purchase_requests.id_purchase_request', '=', 'pb.id_purchase_request')
        ->where('purchase_request_status', 2)
        ->where('purchase_request_approved', 1);

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function listToBudget(Request $request){
        $data = PurchaseRequest::selectRaw('sys_purchase_requests.*, spr.purchase_reason_name, DATE_FORMAT(sys_purchase_requests.purchase_request_maxdate, "%d/%m/%Y") as custom_max_data, stock_name, CONCAT(buyer.user_f_name, " ", buyer.user_s_name) as buyer_name, CONCAT(u.user_f_name, " ", u.user_s_name) as u_name')
                            ->join('sys_stock', 'sys_purchase_requests.id_stock', '=', 'sys_stock.id_stock')
                            ->join('sys_purchase_reasons as spr', 'sys_purchase_requests.id_purchase_reason', '=', 'spr.id_purchase_reason')
                            ->leftJoin('sys_users as buyer', 'sys_purchase_requests.purchase_request_buyer', '=', 'buyer.id_user')
                            ->leftJoin('sys_users as u', 'sys_purchase_requests.created_by', '=', 'u.id_user')
                            ->where('purchase_request_status', 1)
                            //->whereRaw('sys_purchase_requests.id_purchase_request != pb.id_purchase_request')
                            ->where('purchase_request_approved', 1)
                            ->where('purchase_request_buyer', Auth::user()->id_user);
        
        $pre_data = $data->get()->toArray();
                    
        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function create($purchase_request_id){
        $providers = Providers::selectRaw('id_provider, provider_name')->get();

        return view('purchase_budget.create', compact('providers', 'purchase_request_id'));
    }

    public function store(Request $request, $purchase_request_id){
        $input = $request->all();

        try{
            $purchase_request = PurchaseRequest::find($purchase_request_id);
            $purchase_request->update([
                'purchase_request_status' => 2,
                'purchase_request_justify_provider' => ($input['justify'] != '' && $input['justify'] != null ? $input['justify'] : null),
            ]);
            
            foreach($input['id_provider'] as $index => $data){
                $date = str_replace('/', '-', $input['purchase_budget_maxdate'][$index]);
                $custom_date = date('Y-m-d H:i:s', strtotime($date));
                
                $purchaseBudget = PurchaseBudgets::create([
                    'id_provider' => $data,
                    'id_shipping' => $input['id_shipping'][$index],
                    'id_purchase_request' => $purchase_request_id,
                    'purchase_budget_deliverytime' => $input['purchase_budget_deliverytime'][$index],
                    'purchase_budget_maxdate' => $custom_date,
                    'purchase_budget_shippingprice' => ($input['purchase_budget_shippingprice'][$index] ? $input['purchase_budget_shippingprice'][$index] : 0),
                    'purchase_budget_pix_key' => $input['purchase_budget_pix_key'][$index],
                    'purchase_budget_paymentterm' => ($input['purchase_budget_paymentterm'][$index] ? $input['purchase_budget_paymentterm'][$index]: 0),
                    'purchase_budget_paymentmethod' => $input['purchase_budget_paymentmethod'][$index],
                    'purchase_budget_paymentbank' => $input['purchase_budget_paymentbank'][$index],
                    'purchase_budget_paymentagency' => $input['purchase_budget_paymentagency'][$index],
                    'purchase_budget_paymentaccount' => $input['purchase_budget_paymentaccount'][$index],
                ]);

                foreach($input['id_product'][$index] as $i => $val){
                    $val = PurchaseRequestProducts::find($val);
                    $val = $val->id_product;
                    $purchaseBudget->purchaseBudgetProducts()
                    ->attach($val, [
                        'budget_product_qty' => $input['quantity'][$index][$i],
                        'budget_product_price' => $input['price'][$index][$i],
                    ]);    
                }
            }
        }
        catch(Exception $e){
            DB::rollback();
            return false;
        }

        return view("purchase_request.index");
    }
}
