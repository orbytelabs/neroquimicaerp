<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductBatches;
use App\Models\ProductTaxes;
use App\Models\TaxIcms;
use App\Models\PurchaseRequestProducts;
use App\Http\Controllers\Controller;


class ProductsController extends Controller
{
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("products.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = Products::selectRaw('sys_products.*, sys_product_categorys.product_category_name, sys_product_types.product_type_name')
                    ->join('sys_product_categorys', 'sys_product_categorys.id_product_category', '=', 'sys_products.id_product_category')
                    ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type');
        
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
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("products.create");
    }

    public function store(Request $request){
        $input = $request->all();
        $icms = TaxIcms::all();
        $input['product_active'] = isset($input['product_active']) && $input['product_active'] == 'on' ? true : false;

        try{
            $product = Products::create($input);

            if(isset($input['id_stock'])){
                $input['id_stock'][] = 1;
                $input['id_stock'][] = 2;
                $input['id_stock'][] = 3;
            }
            else{
                $input['id_stock'] = [1, 2, 3];
            }

            $product->stock()->attach($input['id_stock']);
            
            foreach($icms as $index => $data){
                ProductTaxes::create([
                    'id_product' => $product->id_product,
                    'product_tax_state' => $data->tax_icms_state,
                    'product_tax_value' => $data->tax_icms_aliquot,
                ]);
            }
        }
        catch(Exception $e){
            DB::rollback();
            return false;
        }

        return view("products.create");
    }

    public function edit($product_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        $product = Products::selectRaw('sys_products.*, sys_product_categorys.product_category_name, sys_product_types.product_type_name')
                    ->join('sys_product_categorys', 'sys_product_categorys.id_product_category', '=', 'sys_products.id_product_category')
                    ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
                    ->where('id_product', $product_id)
                    ->get()->first();

        $product_stock = Products::selectRaw('sys_stock.id_stock as id, stock_name as name')
                        ->leftJoin('sys_product_stocks', 'sys_product_stocks.id_product', '=', 'sys_products.id_product')
                        ->leftJoin('sys_stock', 'sys_product_stocks.id_stock', '=', 'sys_stock.id_stock')
                        ->where('sys_products.id_product', $product_id)
                        ->whereNotIn('sys_stock.id_stock', [1, 2, 3])
                        ->get()->toArray();

        $taxes = ProductTaxes::where('id_product', $product_id)->get()->toArray();

        return view("products.edit", compact('product', 'product_stock', 'taxes'));
    }

    public function update(Request $request, $product_id){
        $input = $request->all();
        $product = Products::find($product_id);

        $input['product_active'] = isset($input['product_active']) && $input['product_active'] == 'on' ? true : false;

        try{
            $product->update($input);
            $product->stock()->detach();

            if(isset($input['id_stock'])){
                $input['id_stock'][] = 1;
                $input['id_stock'][] = 2;
                $input['id_stock'][] = 3;
            }
            else{
                $input['id_stock'] = [1, 2, 3];
            }

            $product->stock()->attach($input['id_stock']);

            $product->productTaxes()->detach();
            if(isset($input['product_tax_state'])){
                foreach($input['product_tax_state'] as $index => $data){
                    $product->productTaxes()->attach($data, [
                        'product_tax_value' => ($input['product_tax_value'][$index] != '' ? $input['product_tax_value'][$index] : 0),
                    ]);
                }
            }
        }
        catch(Exception $e){
            DB::rollback();
            return redirect(route("products.create", $input));
        }

        return view("products.index");
    }

    public function show($product_id){
        $product = Products::find($product_id);
        $preco = ProductBatches::selectRaw('avg(product_batch_price) as preco_medio')->where('id_product', $product_id)->first();
        $product['preco_medio'] = 'R$ '.number_format($preco['preco_medio'],2,',','.');
        return $product;
    }

    public function getStateTax($product_id, $state){
        return ProductTaxes::where('id_product', $product_id)
        ->where('product_tax_state', $state)
        ->first();
    }

    public function destroy($product_id){
        $product = Products::find($product_id);

        try{
            $product->delete();
        }
        catch(Exception $e){
            return view('products.index');
        }

        return view('products.index');
    }

    public function getProducts(Request $request){ // pegar produtos
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT( product_sku, " - ", product_name) as name')
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')
        ->where('product_active', 1)->get()->toArray();

        return response()->json($data);
    }

    public function getProductsService(Request $request){ // pegar produtos serviço
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT( product_sku, " - ", product_name) as name')
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')
        ->join('sys_product_types','sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('product_active', 1)
        ->where('sys_product_types.is_service', 1)
        ->get()->toArray();
        
        return response()->json($data);
    }

    public function getByPurchaseRequest(Request $request, $purchase_request_id){ // pegar produtos que estejam na solicitação de compra
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = PurchaseRequestProducts::selectRaw(' id_purchase_request_product as id, CONCAT(product_sku, " - ", product_name) as name')
        ->join('sys_products', 'sys_products.id_product', '=', 'sys_purchase_request_products.id_product')
        ->where('sys_purchase_request_products.id_purchase_request', $purchase_request_id)
        ->whereRaw('CONCAT( product_sku, " - ", product_name) like "%'.$search.'%"')
        ->where('product_active', 1)->get()->toArray();

        return response()->json($data);
    }

    public function getProductPurchaseRequest($purchase_id, $product_id){
        $product = PurchaseRequestProducts::selectRaw('purchase_request_product_qty')
        ->join('sys_products', 'sys_products.id_product', '=', 'sys_purchase_request_products.id_product')
        ->where('sys_purchase_request_products.id_purchase_request_product', $product_id)
        ->where('id_purchase_request', $purchase_id)
        ->first();

        return $product;
    }

    public function getByStockPermission(Request $request, $stock_id){ // pegar produtos que possuem permissao no estoque
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT(product_sku, " - ", product_name) as name')
        ->leftJoin('sys_product_stocks', 'sys_products.id_product', '=', 'sys_product_stocks.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('sys_product_stocks.id_stock', $stock_id)
        ->where('sys_product_types.product_type_composition', '<>', 1)
        ->where('product_active', 1)
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function getProductsToProduction(Request $request){ // pegar produtos que possuam composição
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('DISTINCT(sys_products.id_product) as id, CONCAT(product_sku, " - ", product_name) as name')
        ->join('sys_product_stocks', 'sys_products.id_product', '=', 'sys_product_stocks.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('sys_product_types.product_type_composition', 1)
        ->where('product_active', 1)
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function getProductsToSelling(Request $request){ // pegar produtos que possuam composição
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT(product_sku, " - ", product_name) as name')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('sys_product_types.product_type_composition', 1)
        ->where('product_active', 1)
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function getFeedstock(Request $request){ // pegar produtos que possuam composição
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT(product_sku, " - ", product_name) as name')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('sys_product_types.product_type_composition', 0)
        ->where('sys_product_types.product_type_packing', 0)
        ->where('sys_product_types.is_service', 0)
        ->where('sys_product_types.product_consumption', 0)
        ->where('sys_product_types.product_patrimony', 0)
        ->where('product_active', 1)
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function getPackingProducts(Request $request){ // pegar apenas produtos que possuem embalagem
        $data = [];
        $search = $request->has('q') ? $request->q : '';
        
        $data = Products::selectRaw('sys_products.id_product as id, CONCAT(product_sku, " - ", product_name) as name')
        //->leftJoin('sys_product_stocks', 'sys_products.id_product', '=', 'sys_product_stocks.id_product')
        ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
        ->where('sys_product_types.product_type_packing', 1)
        ->where('product_active', 1)
        ->whereRaw('CONCAT(product_sku, " - ", product_name) like "%'.$search.'%"')->get()->toArray();

        return response()->json($data);
    }

    public function copyProduct(Request $request, $idProduct){
        $input = $request->all();
        for($a=0 ; $a < $input['qty']; $a++){
            $product = Products::find($idProduct);
            $icms = ProductTaxes::where('id_product', $idProduct)->get()->toArray();
            $stock = $product->stock()->get()->toArray();
            $newProduct = $product->replicate();
            if ($a <= 25){

                $newProduct->product_sku = $product->product_sku .' ' . chr(ord('A') + $a);
                
            }
            if($a >= 26 && $a <= 51){

                $newProduct->product_sku = $product->product_sku .' A' . chr(ord('A') + ($a-26));

            }
            if($a >= 52 && $a <= 78){

                $newProduct->product_sku = $product->product_sku .' B' . chr(ord('A') + ($a-52));

            }
            $newProduct->save();
            foreach($stock as $s){

                $newProduct->stock()->attach($s['id_stock']);

            }

            foreach ($icms as $i){
                unset($i['id_product_tax']);
                $i['id_product'] = $newProduct->id_product;
                ProductTaxes::create($i);

            }
        }        
    }
}
