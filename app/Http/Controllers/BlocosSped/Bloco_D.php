<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CteInvoice;

class Bloco_D extends Controller
{
    public static $block_D = 0;
    public static $block_D100 = 0;
    public static $block_D190 = 0;
    public static $block_D500 = 0;
    public static $block_D590 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function count(){
        return [
            'block_D' => self::$block_D,
            'block_D100' => self::$block_D100,
            'block_D190' => self::$block_D190,
            'block_D500' => self::$block_D500,
            'block_D590' => self::$block_D590,
        ];
    }

    public static function montarBloco($sped, $input, $cteInvoice){
        $sped .= self::B_D001(count($cteInvoice));
        // $sped .= self::B_D100($cteInvoice);
        // $sped .= self::B_D190();
        // $sped .= self::B_D500();
        // $sped .= self::B_D590();
        $sped .= self::B_D990();

        return $sped;
    }

    public static function B_D001($count){
        self::$block_D++;
        $count = 0;
        return '|D001|'.($count > 0 ? '0' : '1').'|'.PHP_EOL;
    }

    public static function B_D100($cteInvoice){
        $text = '';

        foreach($cteInvoice as $index => $data){
            $type = $data['purchase_invoice_type_shipping'];
            // falta adicionar o codigo ibge(acho que teremos que fazer uma query populando o banco inteiro com os dados do ibge)
            $text .= '|D100|0|1|07|00|'.$data['cte_invoice_serie'].'|'.$data['cte_invoice_subserie'].'|'.$data['cte_invoice_number'].'|'.substr($data['cte_invoice_access_key'],0,44).'|'.date('dmY', strtotime($data['cte_invoice_data'])).'|'.date('dmY', strtotime($data['cte_invoice_data'])).'||'.number_format($data['cte_invoice_total'], 2, ',', '').'||'.$type.'|'.number_format($data['cte_invoice_total'], 2, ',', '').'|'.number_format($data['cte_invoice_bc_icms'], 2, ',', '').'|'.number_format($data['cte_invoice_icms_value'], 2, ',', '').'||||||||'.PHP_EOL;

            // dados insuficientes para montar o D190
            // e sem sentido
            
        }
    }

    public static function B_D500(){

    } //não possui dado suficiente para montar

    public static function B_D590(){

    }

    public static function B_D990(){
        self::$block_D++;
        return '|D990|'.self::$block_D.'|'.PHP_EOL;
    }
}