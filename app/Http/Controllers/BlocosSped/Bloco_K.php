<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_K extends Controller
{

    public static $block_k = 0;
    public static $block_K200 = 0;
    public static $block_K230 = 0;
    public static $block_K235 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function montarBloco($sped, $input, $gen_k, $mes, $data_inicial, $data_final){
        $sped .= $this->B_K001($gen_k);

        if($gen_k){
            $sped .= $this->B_K010($input);
            $sped .= $this->B_K100($data_inicial, $data_final);
            $sped .= $this->B_K200();
            $sped .= $this->B_K230($mes);
        }

        $sped .= $this->B_K990();

        return $sped;
    }

    public function B_K001($gen_k){
        $this->block_k++;

        if($gen_k)
            return '|K001|1|'.PHP_EOL;
        else 
            return '|K001|0|'.PHP_EOL;
    }

    public function B_K010($input){
        $this->block_k++;
        return '|K010|0|'.PHP_EOL;;
    }

    public function B_K100($data_inicial, $data_final){
        $this->block_k++;
        return '|K100|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL;
    }

    public function B_K200(){
        $text = '';

        $products_stock = Products::selectRaw('product_sku, product_batch_act_qty, DATE_FORMAT(pb.updated_at, "%d%m%Y") as date')
        ->join('sys_product_batches as pb', 'sys_products.id_product', '=', 'pb.id_product')
        ->whereNotIn('pb.id_stock', [1,2,3])
        ->where('product_batch_act_qty', '>', 0)
        ->get()->toArray();

        foreach($products_stock as $index => $data){
            $this->block_k++;
            $this->block_K200++;

            $text .= '|K200|'.$data['date'].'|'.$data['product_sku'].'|'.$data['product_batch_act_qty'].'|0||'.PHP_EOL;
        }

        return $text;
    }

    public function B_K230($mes){
        $text = '';
        $products_production = Products::selectRaw('id_production_product, product_sku, production_product_status as status, production_number, DATE_FORMAT(pdt.created_at, "%d%m%Y") as created, DATE_FORMAT(pp.updated_at, "%d%m%Y") as finalize, production_product_qty')
        ->join('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
        ->join('sys_productions as pdt', 'pdt.id_production', '=', 'pp.id_production')
        ->whereRaw('(DATE_FORMAT(pdt.created_at, "%m") = "'.$mes.'" or DATE_FORMAT(pp.updated_at, "%m") = "'.$mes.'")')
        ->whereIn('production_status', [2,3])
        ->where('production_product_qty', '>', 0)
        ->get()->toArray();

        foreach($products_production as $index => $data){
            $this->block_k++;
            $this->block_K230++;

            $text .= '|K230|'.date('dmY', strtotime($data['created'])).'|'.($data['status'] == 3 ? $data['finalize'] : "").'|'.$data['production_number'].'|'.$data['product_sku'].'|'.($data['status'] == 3 ? $data['production_product_qty'] : "").'|'.PHP_EOL;
            
            $products_composition = ProductionComposition::selectRaw('product_sku, production_composition_approved_qty as qty, DATE_FORMAT(sys_production_compositions.updated_at, "%d%m%Y") as finalize')
            ->leftJoin('sys_products as p', 'sys_production_compositions.id_product', '=', 'p.id_product')
            ->where('id_production_product', $data['id_production_product'])->get()->toArray();

            foreach($products_composition as $i => $val){
                $this->block_k++;
                $this->block_K235++;

                $text .= '|K235|'.$val['finalize'].'|'.$val['product_sku'].'|'.($val['qty'] == '' || $val['qty'] == null ? 0 : $val['qty']).'||'.PHP_EOL;
            }
        }
    }

    public function B_K990(){
        $this->block_k++;
        return '|K990|'.$this->block_k.'|'.PHP_EOL;
    }
}