<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use App\Models\StockUserAccess;
use Illuminate\Support\Facades\DB;

use Auth;

class ProductStocksController extends Controller
{
    function index(){
        return view('stocks.stock_management');
    }
    
    function listShowProduct(Request $request)
    {
        $products = Products::selectRaw("sys_products.id_product, sys_products.product_name, sys_products.product_sku, sys_products.product_ncm, sys_products.product_cest, sys_products.product_stock_low, sys_products.id_product_type, sys_products.id_product_category, sys_products.product_description, sys_products.product_unit,sys_products.product_active, sys_product_categorys.product_category_name, sys_product_types.product_type_name, sum(sys_product_batches.product_batch_act_qty) as quantity")
                            ->join('sys_product_categorys', 'sys_product_categorys.id_product_category', '=', 'sys_products.id_product_category')
                            ->join('sys_product_batches', 'sys_product_batches.id_product', '=', 'sys_products.id_product')
                            ->join('sys_product_types', 'sys_product_types.id_product_type', '=', 'sys_products.id_product_type')
                            ->whereIn('sys_product_batches.id_stock', $request->input('ids_stock'))
                            ->groupBy('sys_products.id_product')
                            ->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($products),
            "recordsFiltered" => count($products),
            'data' => $products,
        ];
        
        return $table;

    }

    
    public function getStockAccess(Request $request){

        $search = $request->has('q') ? $request->q : '';

        $stocks = StockUserAccess::selectRaw('sys_stock_user_accesses.id_stock_user_access, stock_user_access_permission as permission, sys_stock.id_stock, sys_stock.stock_name')
                ->join('sys_stock', 'sys_stock.id_stock', '=', 'sys_stock_user_accesses.id_stock')
                ->where('sys_stock_user_accesses.id_user', Auth::user()->id_user)
                ->where('sys_stock_user_accesses.stock_user_access_permission', "<>", 2)
                ->whereRaw('stock_name like "%'.$search.'%"')
                ->get();


        return $stocks;
    }

}
