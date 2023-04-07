<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_E extends Controller
{
    public static $block_E = 0;
    public static $block_E110 = 0;
    public static $block_E510 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function count(){
        return [
            'block_E' => self::$block_E,
            'block_E110' => self::$block_E110,
            'block_E510' => self::$block_E510,
        ];
    }

    public static function montarBloco($sped, $input, $data_inicial, $data_final){
        $sped .= self::B_E001();
        // $sped .= self::B_E100($data_inicial, $data_final);
        // $sped .= self::B_E110();
        // $sped .= self::B_E500($data_inicial, $data_final);
        // $sped .= self::B_E510();
        $sped .= self::B_E990();

        return $sped;
    }

    public static function B_E001(){
        self::$block_E++;
        return '|E001|1|'.PHP_EOL;
    }

    public static function B_E100($data_inicial, $data_final){
        self::$block_E++;
        return '|E100|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL;
    }

    public static function B_E110(){

    }

    public static function B_E500($data_inicial, $data_final){
        self::$block_E++;
        return '|E500|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL;
    }

    public static function B_E510(){}

    public static function B_E990(){
        self::$block_E++;
        return '|E990|'.self::$block_E.'|'.PHP_EOL;
    }
}