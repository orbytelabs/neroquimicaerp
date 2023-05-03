<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Models\ProductionComposition;

class Bloco_K extends Controller
{

    public static $block_K = 0;
    public static $block_K200 = 0;
    public static $block_K230 = 0;
    public static $block_K235 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function count(){
        return [
            'block_K' => self::$block_K,
            'block_K200' => self::$block_K200,
            'block_K230' => self::$block_K230,
            'block_K235' => self::$block_K235,
        ];
    }

    public static function montarBloco($sped, $input, $gen_k, $mes, $data_inicial, $data_final){
        $sped .= self::B_K001($gen_k);

        if($gen_k){
            $sped .= self::B_K010($input);
            $sped .= self::B_K100($data_inicial, $data_final);
            $sped .= self::B_K200($data_final);
            $sped .= self::B_K230($mes);
        }

        $sped .= self::B_K990();

        return $sped;
    }

    public static function B_K001($gen_k){
        self::$block_K++;

        if($gen_k)
            return '|K001|0|'.PHP_EOL;
        else 
            return '|K001|1|'.PHP_EOL;
    }

    public static function B_K010($input){
        self::$block_K++;
        return '|K010|0|'.PHP_EOL;;
    }

    public static function B_K100($data_inicial, $data_final){
        self::$block_K++;
        return '|K100|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL;
    }

    public static function B_K200($data_final){
        $text = '';

        $products_stock = Products::selectRaw('product_sku, pb.id_product, sum(product_batch_act_qty) as act_qty, DATE_FORMAT(pb.updated_at, "%d%m%Y") as date')
        ->join('sys_product_batches as pb', 'sys_products.id_product', '=', 'pb.id_product')
        ->whereNotIn('pb.id_stock', [1,2,3])
        ->where('product_batch_act_qty', '>', 0)
        ->whereNull('pb.deleted_at')
        ->where('product_active', 1)
        ->whereNotIn('id_product_type', [3,5,6,8,9])
        ->groupBy('pb.id_product')
        ->get()->toArray();

        foreach($products_stock as $index => $data){
            self::$block_K++;
            self::$block_K200++;

            $text .= '|K200|'.$data_final.'|'.$data['id_product'].'|'.number_format($data['act_qty'], 3, ',', '').'|0||'.PHP_EOL;
        }

        return $text;
    }

    public static function B_K230($mes){
        $text = '';
        $products_production = Products::selectRaw('id_production_product, pp.id_product, product_sku, production_product_status as status, production_number, DATE_FORMAT(pdt.created_at, "%d%m%Y") as created, DATE_FORMAT(pp.updated_at, "%d%m%Y") as finalize, production_product_qty')
        ->join('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
        ->join('sys_productions as pdt', 'pdt.id_production', '=', 'pp.id_production')
        ->whereRaw('(DATE_FORMAT(pdt.created_at, "%m") = "'.$mes.'" or DATE_FORMAT(pp.updated_at, "%m") = "'.$mes.'")')
        ->whereIn('production_status', [2,3])
        ->where('production_product_qty', '>', 0)
        ->WhereNull('pdt.deleted_at')
        ->where('product_active', 1)
        ->get()->toArray();

        foreach($products_production as $index => $data){
            self::$block_K++;
            self::$block_K230++;

            $text .= '|K230|'.date('dmY', strtotime($data['created'])).'|'.($data['status'] == 3 ? $data['finalize'] : "").'|'.$data['production_number'].'|'.$data['id_product'].'|'.($data['status'] == 3 ? number_format($data['production_product_qty'], 6, ',', '') : 0).'|'.PHP_EOL;
            
            $products_composition = ProductionComposition::selectRaw('product_sku, p.id_product, production_composition_approved_qty as qty, DATE_FORMAT(sys_production_compositions.updated_at, "%d%m%Y") as finalize')
            ->leftJoin('sys_products as p', 'sys_production_compositions.id_product', '=', 'p.id_product')
            ->where('id_production_product', $data['id_production_product'])
            ->where('production_composition_approved_qty', '>', 0)
            ->WhereNull('sys_production_compositions.deleted_at')
            ->where('product_active', 1)
            ->get()->toArray();

            foreach($products_composition as $i => $val){
                self::$block_K++;
                self::$block_K235++;

                $text .= '|K235|'.$val['finalize'].'|'.$val['id_product'].'|'.($val['qty'] == '' || $val['qty'] == null ? 0 : number_format($val['qty'], 6, ',', '')).'||'.PHP_EOL;
            }
        }

        return $text;
    }

    public static function B_K990(){
        self::$block_K++;
        return '|K990|'.self::$block_K.'|'.PHP_EOL;
    }
}