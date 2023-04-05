<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_9 extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function montarBloco($sped, $gen_k, $bloco_0, $bloco_C, $bloco_D, $bloco_E, $bloco_K){
        // falta adicionar os novos blocos (B_C120, B_C500, B_C590, B_D001, B_D100, B_D190, B_D500, B_D590, B_D990, B_E001, B_E100 , B_E110, B_E500, B_E510, B_E990, B_K010)

        $block_9 = 40;

        if($gen_k)
            $block_9 += 4;

        $total_linhas = $bloco_0->block_0 + $bloco_C->block_c + $bloco_D->block_d + $bloco_E->block_e + $block_9;

        $text .=
        '|1001|0|'.PHP_EOL
        .'|1010|N|N|N|N|N|N|N|N|N|N|N|N|N|'.PHP_EOL
        .'|1990|3|'.PHP_EOL
        .'|9001|0|'.PHP_EOL
        .'|9900|0000|1|'.PHP_EOL
        .'|9900|0001|1|'.PHP_EOL
        .'|9900|0005|1|'.PHP_EOL
        .'|9900|0100|1|'.PHP_EOL
        .'|9900|0150|'.$bloco_0->block_0150.'|'.PHP_EOL
        .'|9900|0190|'.$bloco_0->block_0190.'|'.PHP_EOL
        .'|9900|0200|'.$bloco_0->block_0200.'|'.PHP_EOL
        .'|9900|0400|'.$bloco_0->block_0400.'|'.PHP_EOL
        .'|9900|0460|1|'.PHP_EOL
        .'|9900|0990|1|'.PHP_EOL
        .'|9900|B001|1|'.PHP_EOL
        .'|9900|B990|1|'.PHP_EOL
        .'|9900|C001|1|'.PHP_EOL
        .'|9900|C100|'.$bloco_C->block_C100.'|'.PHP_EOL
        .'|9900|C170|'.$bloco_C->block_C170.'|'.PHP_EOL
        .'|9900|C190|'.$bloco_C->block_C190.'|'.PHP_EOL
        .'|9900|C990|1|'.PHP_EOL
        .'|9900|D001|1|'.PHP_EOL
        .'|9900|D990|1|'.PHP_EOL
        .'|9900|E001|1|'.PHP_EOL
        .'|9900|E100|1|'.PHP_EOL
        .'|9900|E110|1|'.PHP_EOL
        .'|9900|E116|1|'.PHP_EOL
        .'|9900|E990|1|'.PHP_EOL
        .'|9900|G001|1|'.PHP_EOL
        .'|9900|G990|1|'.PHP_EOL
        .'|9900|H001|1|'.PHP_EOL
        .'|9900|H990|1|'.PHP_EOL
        .'|9900|K001|1|'.PHP_EOL;

        if($gen_k){
            $text .= '|9900|K100|'.$bloco_K->block_K100.'|'.PHP_EOL
            .'|9900|K200|'.$bloco_K->block_K200.'|'.PHP_EOL
            .'|9900|K230|'.$bloco_K->block_K230.'|'.PHP_EOL
            .'|9900|K235|'.$bloco_K->block_K235.'|'.PHP_EOL;

            $total_linhas += $bloco_K->block_k;
        }

        $text .= '|9900|K990|1|'.PHP_EOL
        .'|9900|1001|1|'.PHP_EOL
        .'|9900|1010|1|'.PHP_EOL
        .'|9900|1990|1|'.PHP_EOL
        .'|9900|9001|1|'.PHP_EOL
        .'|9900|9990|1|'.PHP_EOL
        .'|9900|9999|1|'.PHP_EOL
        .'|9900|9900|'.($block_9-2).'|'.PHP_EOL
        .'|9990|'.$block_9.'|'.PHP_EOL
        .'|9999|'.$total_linhas.'|'.PHP_EOL;
    }

}