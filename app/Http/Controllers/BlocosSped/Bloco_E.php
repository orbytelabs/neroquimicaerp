<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_E extends Controller
{
    public static $block_e = 0;
    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function montarBloco($sped, $input, $data_inicial, $data_final){
        $sped .= $this->B_E001();
        $sped .= $this->B_E100($data_inicial, $data_final);
        $sped .= $this->B_E110();
        $sped .= $this->B_E500($data_inicial, $data_final);
        $sped .= $this->B_E510();
        $sped .= $this->B_E990();
    }

    public function B_E001(){
        $this->block_e++;
        return '|E001|0|';
    }

    public function B_E100($data_inicial, $data_final){
        $this->block_e++;
        return '|E100|'.$data_inicial.'|'.$data_final.'|';
    }

    public function B_E110(){

    }

    public function B_E500($data_inicial, $data_final){
        $this->block_e++;
        return '|E500|'.$data_inicial.'|'.$data_final.'|';
    }

    public function B_E510(){}

    public function B_E990(){
        $this->block_e++;
        return '|E990|'.$this->block_e.'|'.PHP_EOL;
    }
}