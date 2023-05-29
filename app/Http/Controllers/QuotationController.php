<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotations;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\QuotationProducts;
use App\Models\Production;
use App\Models\ProductionProducts;
use App\Models\Users;
use App\Models\Clients;
use App\Models\ClientContacts;
use App\Models\QuotationCheck;
use App\Models\SellerCommission;
use App\Models\MailModels;
use App\Http\Controllers\MailModelsController;
use Auth;

class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request){
        return view('quotations.index');
    }

    public function list(Request $request){
        $input = $request->all();
        // $search = $request->input('search')['value'];

        $data = Quotations::selectRaw('quotation_status, sys_quotations.id_quotation, client_name, client_cnpj, client_contact_phone, DATE_FORMAT(quotation_date, "%d/%m/%Y") as c_quotation_date, DATE_FORMAT(quotation_validation_date, "%d/%m/%Y") as c_validation_date')
                            ->selectRaw('sum(quotation_product_quantity * quotation_product_sale_price) as total_selling')
                            ->leftJoin('sys_clients as c', 'c.id_client', '=', 'sys_quotations.id_client')
                            ->leftJoin('sys_client_contacts as cc', 'c.id_client', '=', 'cc.id_client')
                            ->leftJoin('sys_quotation_products as qp', 'sys_quotations.id_quotation', '=', 'qp.id_quotation')
                            ->where(function($query){
                                $query->where('client_contact_main', 1)
                                    ->orWhereNull('id_client_contact');
                            })
                            ->groupBy('sys_quotations.id_quotation', 'cc.id_client_contact')
                            ->orderBy('sys_quotations.id_quotation', 'desc', 'client_contact_main', 'desc');
    
        // if($search != ""){
        //     $data = $data->where(function($query) use($input, $search){
        //         foreach($input['columns'] as $index => $value){
        //             if($value['name'] != null && $value['data'] != null){
        //                 $query = $query->orWhereRaw($value["name"].' like "%'.$search.'%"');
        //             }
        //         }
        //     });
        // }

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function create(Request $request, $type){
        return view('quotations.create', compact('type'));
    }

    public function store(Request $request){
        $input = $request->all();
        $input['has_seller'] = 'on';
        //dd($input);
        //Convertendo datas para o padrão americano.
        $date = str_replace('/', '-', $input['quotation_date']);
        $input['quotation_date'] = date('Y-m-d H:i:s', strtotime($date));

        $date = str_replace('/', '-', $input['quotation_validation_date']);
        $input['quotation_validation_date'] = date('Y-m-d H:i:s', strtotime($date));
        $method = null;
        $count = 0;
        //Fim
        
        if($input['id_quotation']){ // caso exista a cotação
            $Quotation = Quotations::find($input['id_quotation']);
            //$Sale = Sales::where('id_quotation', $input['id_quotation'])->first();

            $method = $Quotation->quotation_payment_method;
            $count = count(explode('/', $Quotation->quotation_payment_terms));

            // atualizando cotação.
            $Quotation->update([
                'quotation_code' => $input['quotation_code'],
                'quotation_date' => $input['quotation_date'],
                'quotation_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['has_seller'] == 'on' ? null :  $input['id_seller'],
                'quotation_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'quotation_delivery_method' => $input['quotation_delivery_method'],
                'quotation_delivery_time' => $input['quotation_delivery_time'],
                'quotation_delivery_price' => $input['quotation_delivery_price'],
                'quotation_payment_terms' => $input['quotation_payment_terms'],
                'quotation_payment_method' => $input['quotation_payment_method'],
                'quotation_payment_discount' => $input['quotation_payment_discount'],
                'quotation_net_weight' => $input['quotation_net_weight'],
                'quotation_gross_weight' => $input['quotation_gross_weight'],
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
            ]);
        }
        else{ // caso nao exista a cotação
            // criando cotação.
            $Quotation = Quotations::create([
                'quotation_code' => $input['quotation_code'],
                'quotation_date' => $input['quotation_date'],
                'quotation_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['has_seller'] == 'on' ? null :  $input['id_seller'],
                'quotation_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'quotation_delivery_method' => $input['quotation_delivery_method'],
                'quotation_delivery_time' => $input['quotation_delivery_time'],
                'quotation_delivery_price' => $input['quotation_delivery_price'],
                'quotation_payment_terms' => $input['quotation_payment_terms'],
                'quotation_payment_method' => $input['quotation_payment_method'],
                'quotation_payment_discount' => $input['quotation_payment_discount'],
                'quotation_net_weight' => $input['quotation_net_weight'],
                'quotation_gross_weight' => $input['quotation_gross_weight'],
                'quotation_status' => 1,
                'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : null,
                'quotation_type' => $input['quotation_type'],
            ]);

            // criando venda
            /*
            $Sale = Sales::create([
                'sale_code' => $input['quotation_code'],
                'sale_date' => $input['quotation_date'],
                'sale_validation_date' => $input['quotation_validation_date'],
                'id_seller' => $input['id_seller'],
                'sale_financial_regime' => $input['quotation_financial_regime'],
                'id_client' => isset($input['id_client']) ? $input['id_client'] : null,
                'sale_delivery_method' => $input['quotation_delivery_method'],
                'sale_delivery_time' => $input['quotation_delivery_time'],
                'sale_delivery_price' => $input['quotation_delivery_price'],
                'sale_payment_terms' => $input['quotation_payment_terms'],
                'sale_payment_method' => $input['quotation_payment_method'],
                'sale_payment_discount' => $input['quotation_payment_discount'],
                'quotation_status' => 1,
                'id_quotation' => $Quotation->id_quotation,
            ]); */
        }

        $count_terms = count(explode('/', $input['quotation_payment_terms']));

        if($method != $input['quotation_payment_method'] || $count != $count_terms){

            
            if($input['quotation_payment_method'] != 6){
                $Quotation->checks()->delete();
            }
        }

        return $Quotation->id_quotation;
    }

    public function storeCheck(Request $request, $id){
        $Quotation = Quotations::find($id);
        $input = $request->all();
        $checks = [];

        $Quotation->checks()->delete();

        foreach($input['check'] as $index => $data){
            $date = str_replace('/', '-', $input['check_date'][$index]);
            $input['check_date'][$index] = date('Y-m-d H:i:s', strtotime($date));

            $checks[] = [
                'quotation_check_number' => $data,
                'quotation_check_value' => $input['check_value'][$index],
                'quotation_check_maxdate' => $input['check_date'][$index],
            ];
        }

        $Quotation->checks()->createMany($checks);
    }

    public function addProduct(Request $request, $id){
        $input = $request->all();
        $Quotation = Quotations::find($id);
        $Sales = Sales::where('id_quotation', $input['id_quotation'])->first();

        $Quotation->products()->attach($input['id_product'], [
            'quotation_product_cest' => $input['quotation_product_cest'],
            'quotation_product_cfop' => $input['quotation_product_cfop'],
            'quotation_product_cst' => $input['quotation_product_cst'],
            'quotation_product_quantity' => $input['quotation_product_quantity'],
            'quotation_product_purchase_price' => $input['quotation_product_purchase_price'],
            'quotation_product_dilution' => $input['quotation_product_dilution'],
            'quotation_product_seller_commission' => $input['quotation_product_seller_commission'],
            'quotation_product_admin_tax' => $input['quotation_product_admin_tax'],
            'quotation_product_packing_price' => $input['quotation_product_packing_price'],
            'quotation_product_expenses' => $input['quotation_product_expenses'],
            'quotation_product_shipping_price' => $input['quotation_product_shipping_price'],
            'quotation_product_total_price' => $input['quotation_product_total_price'],
            'quotation_product_profit' => $input['quotation_product_profit'],
            'quotation_product_profit_percentage' => $input['quotation_product_profit_percentage'],
            'quotation_product_sale_price' => $input['quotation_product_sale_price'],
            'quotation_product_gtin' => $input['quotation_product_gtin'],
            'quotation_product_icms' => $input['quotation_product_icms'],
            'quotation_product_ipi' => $input['quotation_product_ipi'],
            'quotation_product_order_number' => ($input['quotation_product_order_number'] ? $input['quotation_product_order_number'] : ''),
            'quotation_product_number' => ($input['quotation_product_number'] ? $input['quotation_product_number'] : ''),
            'quotation_product_volume' => ($input['quotation_product_volume'] ? $input['quotation_product_volume'] : 0),
            'quotation_product_val_icms' => ($input['quotation_product_val_icms'] ? $input['quotation_product_val_icms'] : 0),
            'quotation_product_val_ipi' => ($input['quotation_product_val_ipi'] ? $input['quotation_product_val_ipi'] : 0),
            'quotation_product_observation' => ($input['quotation_product_observation'] ? $input['quotation_product_observation'] : ''),
            'id_product_batch' => $input['id_product_batch'] == 'produzir' ? null : $input['id_product_batch'],
        ]);

        /*
        $Sales->saleProducts()->attach($input['id_product'], [
            'sale_product_cest' => $input['quotation_product_cest'],
            'sale_product_cfop' => $input['quotation_product_cfop'],
            'sale_product_cst' => $input['quotation_product_cst'],
            'sale_product_quantity' => $input['quotation_product_quantity'],
            'sale_product_purchase_price' => $input['quotation_product_purchase_price'],
            'sale_product_dilution' => $input['quotation_product_dilution'],
            'sale_product_seller_commission' => $input['quotation_product_seller_commission'],
            'sale_product_admin_tax' => $input['quotation_product_admin_tax'],
            'sale_product_packing_price' => $input['quotation_product_packing_price'],
            'sale_product_expenses' => $input['quotation_product_expenses'],
            'sale_product_shipping_price' => $input['quotation_product_shipping_price'],
            'sale_product_total_price' => $input['quotation_product_total_price'],
            'sale_product_profit' => $input['quotation_product_profit'],
            'sale_product_profit_percentage' => $input['quotation_product_profit_percentage'],
            'sale_product_sale_price' => $input['quotation_product_sale_price'],
            'id_product_batch' => $input['id_product_batch'],
        ]); */

        return $Quotation->quotationProducts()->with('products', 'batchs')->get()->toArray();
    }

    public function editProduct($id){
        return QuotationProducts::with('products', 'batchs')->where('id_quotation_product', $id)->first();
    }

    public function updateProduct(Request $request, $id){
        $input = $request->all();
        $QuotationProduct = QuotationProducts::find($id);

        $QuotationProduct->update([
            'id_product' => $input['id_product'],
            'quotation_product_cest' => $input['quotation_product_cest'],
            'quotation_product_cfop' => $input['quotation_product_cfop'],
            'quotation_product_cst' => $input['quotation_product_cst'],
            'quotation_product_quantity' => $input['quotation_product_quantity'],
            'quotation_product_purchase_price' => $input['quotation_product_purchase_price'],
            'quotation_product_dilution' => $input['quotation_product_dilution'],
            'quotation_product_seller_commission' => $input['quotation_product_seller_commission'],
            'quotation_product_admin_tax' => $input['quotation_product_admin_tax'],
            'quotation_product_packing_price' => $input['quotation_product_packing_price'],
            'quotation_product_expenses' => $input['quotation_product_expenses'],
            'quotation_product_shipping_price' => $input['quotation_product_shipping_price'],
            'quotation_product_total_price' => $input['quotation_product_total_price'],
            'quotation_product_profit' => $input['quotation_product_profit'],
            'quotation_product_profit_percentage' => $input['quotation_product_profit_percentage'],
            'quotation_product_sale_price' => $input['quotation_product_sale_price'],
            'quotation_product_gtin' => $input['quotation_product_gtin'],
            'quotation_product_icms' => $input['quotation_product_icms'],
            'quotation_product_ipi' => $input['quotation_product_ipi'],
            'quotation_product_order_number' => ($input['quotation_product_order_number'] ? $input['quotation_product_order_number'] : ''),
            'quotation_product_number' => ($input['quotation_product_number'] ? $input['quotation_product_number'] : ''),
            'quotation_product_volume' => ($input['quotation_product_volume'] ? $input['quotation_product_volume'] : 0),
            'quotation_product_val_icms' => ($input['quotation_product_val_icms'] ? $input['quotation_product_val_icms'] : 0),
            'quotation_product_val_ipi' => ($input['quotation_product_val_ipi'] ? $input['quotation_product_val_ipi'] : 0),
            'quotation_product_observation' => ($input['quotation_product_observation'] ? $input['quotation_product_observation'] : ''),
            'id_product_batch' => $input['id_product_batch'] == 'produzir' ? null : $input['id_product_batch'],
        ]);

        $Quotation = Quotations::find($QuotationProduct->id_quotation);
        /*
        $Sale = Sales::where('id_quotation', $QuotationProduct->id_quotation)->first();
        $SaleProducts = SaleProducts::where('id_product', $QuotationProduct->id_product)->where('id_sale', $Sale->id_sale)->first();

        $SaleProducts->update([
            'sale_product_cest' => $input['quotation_product_cest'],
            'sale_product_cfop' => $input['quotation_product_cfop'],
            'sale_product_cst' => $input['quotation_product_cst'],
            'sale_product_quantity' => $input['quotation_product_quantity'],
            'sale_product_purchase_price' => $input['quotation_product_purchase_price'],
            'sale_product_dilution' => $input['quotation_product_dilution'],
            'sale_product_seller_commission' => $input['quotation_product_seller_commission'],
            'sale_product_admin_tax' => $input['quotation_product_admin_tax'],
            'sale_product_packing_price' => $input['quotation_product_packing_price'],
            'sale_product_expenses' => $input['quotation_product_expenses'],
            'sale_product_shipping_price' => $input['quotation_product_shipping_price'],
            'sale_product_total_price' => $input['quotation_product_total_price'],
            'sale_product_profit' => $input['quotation_product_profit'],
            'sale_product_profit_percentage' => $input['quotation_product_profit_percentage'],
            'sale_product_sale_price' => $input['quotation_product_sale_price'],
            'id_product_batch' => $input['id_product_batch'],
        ]);*/

        return $Quotation->quotationProducts()->with('products', 'batchs')->get()->toArray();
    }

    public function deleteProduct($id){
        $QuotationProduct = QuotationProducts::find($id);

        $Quotation = Quotations::find($QuotationProduct->id_quotation);
        /*
        $Sale = Sales::where('id_quotation', $QuotationProduct->id_quotation)->first();
        $SaleProducts = SaleProducts::where('id_product', $QuotationProduct->id_product)->where('id_sale', $Sale->id_sale)->first();

        $SaleProducts->delete(); */
        $QuotationProduct->delete();

        return $Quotation->quotationProducts()->with('products', 'batchs')->get()->toArray();
    }

    public function copy($id){
        $quotation = Quotations::find($id);
        $products = $quotation->quotationProducts()->get();

        $new_quotation = $quotation->replicate();
        $new_quotation->quotation_code = 'NQCV-'.strtoupper(substr(md5(date('Y-m-d H:i:s')), 0, 8));
        $new_quotation->created_at = date('Y-m-d H:i:s');
        $new_quotation->updated_at = date('Y-m-d H:i:s');
        $new_quotation->quotation_status = 1;
        $new_quotation->save();
        
        // produtos
        foreach($products as $index => $data){
            $new_product = $data->replicate();
            $new_product->id_quotation = $new_quotation->id_quotation;
            $new_product->created_at = date('Y-m-d H:i:s');
            $new_product->updated_at = date('Y-m-d H:i:s');
            $new_product->save();
        }
    
        return redirect()->route('quotations.edit', $new_quotation->id_quotation);
    }

    public function edit($id){
        $quotation = Quotations::where('sys_quotations.id_quotation', $id)->with('client', 'seller', 'shipping')->first();
        $products = Quotations::find($id)->quotationProducts()->with('products', 'batchs')->get()->toArray();
        
        return view('quotations.edit', compact('quotation', 'products'));
    }

    public function update(Request $request, $id){
        $input = $request->all();
        //dd($input);
        $input['has_seller'] = 'on';

        //Convertendo datas para o padrão americano.
        $date = str_replace('/', '-', $input['quotation_date']);
        $input['quotation_date'] = date('Y-m-d H:i:s', strtotime($date));

        $date = str_replace('/', '-', $input['quotation_validation_date']);
        $input['quotation_validation_date'] = date('Y-m-d H:i:s', strtotime($date));
        $method = null;
        $count = 0;
        //Fim
        
        $Quotation = Quotations::find($input['id_quotation']);
        $Sale = Sales::where('id_quotation', $input['id_quotation'])->first();

        $method = $Quotation->quotation_payment_method;
        $count = count(explode('/', $Quotation->quotation_payment_terms));

        // atualizando cotação.
        $Quotation->update([
            'quotation_date' => $input['quotation_date'],
            'quotation_validation_date' => $input['quotation_validation_date'],
            'id_seller' => $input['has_seller'] == 'on' ? null :  $input['id_seller'],
            'quotation_financial_regime' => $input['quotation_financial_regime'],
            'id_client' => isset($input['id_client']) ? $input['id_client'] : $Quotation->id_client,
            'quotation_delivery_method' => $input['quotation_delivery_method'],
            'quotation_delivery_time' => $input['quotation_delivery_time'],
            'quotation_delivery_price' => $input['quotation_delivery_price'],
            'quotation_payment_terms' => $input['quotation_payment_terms'],
            'quotation_payment_method' => $input['quotation_payment_method'],
            'quotation_payment_discount' => $input['quotation_payment_discount'],
            'quotation_net_weight' => $input['quotation_net_weight'],
            'quotation_gross_weight' => $input['quotation_gross_weight'],
            'id_shipping' => isset($input['id_shipping']) ? $input['id_shipping'] : $Quotation->id_shipping,
        ]);

        $count_terms = count(explode('/', $input['quotation_payment_terms']));

        if($method != $input['quotation_payment_method'] || $count != $count_terms){

            if($input['quotation_payment_method'] != 6){
                $Quotation->checks()->delete();
            }
        }

        return $Quotation->id_quotation;
    }

    public function destroy($id){
        $Quotation = Quotations::find($id);

        QuotationProducts::where('id_quotation', $id)->delete();
        $Quotation->checks()->delete();
        $Quotation->delete();
    }

    public function canStartOrder($id){
        $can = QuotationProducts::where('id_quotation', $id)->whereNull('id_product_batch')->exists();
        
        return ['can_start_order' => !$can];
    }

    public function startOrder(Request $request, $id){
        $input = $request->all();
        
        if($input['can_start'] == 'false'){
            $input['status'] = 2; // status de aguardando produção.
            $sale_status = 'Aguardando produção';

            $date = str_replace('/', '-', $input['max_date']);
            $input['max_date'] = date('Y-m-d H:i:s', strtotime($date));

            $Production = Production::create([
                'created_by' => Auth::user()->id_user,
                'production_description' => $input['description'],
                'production_number' => 'NQPRD-'.strtoupper(substr(md5(date('Y-m-d H:i:s')), 0, 8)),
                'production_maxdate' => $input['max_date'],
                'production_status' => 1,
                'id_stock' => $input['id_stock'],
                'id_quotation' => $id,
            ]);
        }
        else{
            $input['status'] = 3; // status de aguardando NF
            $sale_status = 'Aguardando NF';
        }
        
        $Quotation = Quotations::find($id);

        // atualiza o status da cotação.
        $Quotation->quotation_status = $input['status'];
        $Quotation->save();

        // cria a ordem de venda com o msm status da cotação.
        $Sale = Sales::create([
            'sale_code' => str_replace("NQCV", "NQOV", $Quotation->quotation_code),
            'sale_date' => date('Y-m-d H:i:s'),
            'sale_validation_date' => $Quotation->quotation_validation_date,
            'sale_financial_regime' => $Quotation->quotation_financial_regime,
            'sale_delivery_method' => $Quotation->quotation_delivery_method,
            'sale_delivery_time' => $Quotation->quotation_delivery_time,
            'sale_delivery_price' => $Quotation->quotation_delivery_price,
            'sale_payment_terms' => $Quotation->quotation_payment_terms,
            'sale_payment_method' => $Quotation->quotation_payment_method,
            'sale_payment_discount' => $Quotation->quotation_payment_discount,
            'sale_type' => $Quotation->quotation_type,
            'sale_status' => $sale_status,
            'id_quotation' => $Quotation->id_quotation,
            'id_client' => $Quotation->id_client,
            'id_seller' => $Quotation->id_seller,
            'id_shipping' => $Quotation->id_shipping,
        ]);

        $products = QuotationProducts::where('id_quotation', $id)->get();

        $specific_date = date('Y-m').'-05';

        foreach($products as $index => $data){

            if($Quotation->id_seller){
                foreach(explode('/', $Sale->sale_payment_terms) as $i => $dia){
                    SellerCommission::create([
                        'id_sale' => $Sale->id_sale,
                        'id_product' => $data->id_product,
                        'id_seller' => $Quotation->id_seller,
                        'value' => $data->quotation_product_total_price,
                        'percent' => $data->quotation_product_seller_commission,
                        'venciment_date' => date('Y-m-d', strtotime('+'.$dia.' days')),
                        'paid' => 0,
                    ]);
                }
            }

            SellerCommission::create([
                'id_sale' => $Sale->id_sale,
                'id_product' => $data->id_product,
                'id_seller' => 7,
                'value' => $data->quotation_product_total_price,
                'percent' => 5,
                'venciment_date' => $specific_date,
                'paid' => 0,
            ]);

            SaleProducts::create([
                'sale_product_cest' => $data->quotation_product_cest,
                'sale_product_cfop' => $data->quotation_product_cfop,
                'sale_product_cst' => $data->quotation_product_cst,
                'sale_product_quantity' => $data->quotation_product_quantity,
                'sale_product_shipping_price' => $data->quotation_product_shipping_price,
                'sale_product_total_price' => $data->quotation_product_total_price,
                'sale_product_purchase_price' => $data->quotation_product_purchase_price,
                'sale_product_dilution' => $data->quotation_product_dilution,
                'sale_product_seller_commission' => $data->quotation_product_seller_commission,
                'sale_product_admin_tax' => $data->quotation_product_admin_tax,
                'sale_product_packing_price' => $data->quotation_product_packing_price,
                'sale_product_expenses' => $data->quotation_product_expenses,
                'sale_product_profit' => $data->quotation_product_profit,
                'sale_product_profit_percentage' => $data->quotation_product_profit_percentage,
                'sale_product_sale_price' => $data->quotation_product_sale_price,
                'sale_product_gtin' => $data->quotation_product_gtin,
                'sale_product_icms' => $data->quotation_product_icms,
                'sale_product_ipi' => $data->quotation_product_ipi,
                'id_product_batch' => $data->id_product_batch,
                'id_sale' => $Sale->id_sale,
                'id_product' => $data->id_product,
            ]);

            if($input['can_start'] == 'false' && $data->id_product_batch == null){
                ProductionProducts::create([
                    'id_packing' => null,
                    'production_product_batch' => 'NQPL-'.strtoupper(substr(md5(date('Y-m-d H:i:s')), 0, 8)),
                    'production_product_qty' => $data->quotation_product_quantity,
                    'production_product_description' => '',
                    'production_product_status' => 1,
                    'production_product_remaining_qty' => $data->quotation_product_quantity,
                    'id_product' => $data->id_product,
                    'id_production' => $Production->id_production,
                ]);
            }
        }
    }

    public function getQuotationClient($quotation){
        $quotation = Quotations::find($quotation);
        $client = Clients::find($quotation->id_client);
        $contact = ClientContacts::where('id_client', $client->id_client)->first();
        
        return $contact;
    }

    public function sendQuotationMail(Request $request, $quotation){

        $quotation = Quotations::find($quotation);
        $client = Clients::find($quotation->id_client);
        $contact = ClientContacts::where('id_client', $client->id_client)->first();
        
        MailModelsController::sendEmail($request['email'],null,3, $data = array('quotation'=> $quotation->id_quotation));
        return redirect(route('quotations.index'));
    }

    public function showQuotationMirror($quotation){
        $mailModel = MailModels::where('mail_model_type', 3)->first();
        $message = MailModelsController::findVar($mailModel->mail_model_body, null, $quotation, 9999999, 9999999, 9999999);

        $quotation = Quotations::find($quotation);
        $quotation_id = $quotation->id_quotation;
        $client = Clients::find($quotation->id_client);
        $contacts = ClientContacts::where('id_client', $client->id_client)->get();
        
        return view('quotations.mirror', compact('message', 'contacts', 'quotation_id'));
    }
}
