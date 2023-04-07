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
        $text = '';

        $bc0 = $bloco_0->count();
        $bcC = $bloco_C->count();
        $bcD = $bloco_D->count();
        $bcE = $bloco_E->count();
        $bcK = $bloco_K->count();

        $total_linhas = $bc0['block_0'] + $bcC['block_C'] + $bcD['block_D'] + $bcE['block_E'];
        $total_linhas += 9; // blocos que não declaramos pois não fazem uso de repetição

        $text .=
        '|1001|0|'.PHP_EOL
        .'|1010|N|N|N|N|N|N|N|N|N|N|N|N|N|'.PHP_EOL
        .'|1990|3|'.PHP_EOL
        .'|9001|0|'.PHP_EOL
        .'|9900|0000|1|'.PHP_EOL
        .'|9900|0001|1|'.PHP_EOL
        .'|9900|0002|1|'.PHP_EOL
        .'|9900|0005|1|'.PHP_EOL
        .'|9900|0100|1|'.PHP_EOL
        .($bc0['block_0150'] != 0 ? '|9900|0150|'.$bc0['block_0150'].'|'.PHP_EOL : '')
        .($bc0['block_0190'] != 0 ? '|9900|0190|'.$bc0['block_0190'].'|'.PHP_EOL : '')
        .($bc0['block_0200'] != 0 ? '|9900|0200|'.$bc0['block_0200'].'|'.PHP_EOL : '')
        .($bc0['block_0400'] != 0 ? '|9900|0400|'.$bc0['block_0400'].'|'.PHP_EOL : '')
        .'|9900|0990|1|'.PHP_EOL
        .'|9900|B001|1|'.PHP_EOL
        .'|9900|B990|1|'.PHP_EOL
        .'|9900|C001|1|'.PHP_EOL
        .($bcC['block_C100'] != 0 ? '|9900|C100|'.$bcC['block_C100'].'|'.PHP_EOL : '')
        .($bcC['block_C120'] != 0 ? '|9900|C120|'.$bcC['block_C120'].'|'.PHP_EOL : '')
        .($bcC['block_C170'] != 0 ? '|9900|C170|'.$bcC['block_C170'].'|'.PHP_EOL : '')
        .($bcC['block_C190'] != 0 ? '|9900|C190|'.$bcC['block_C190'].'|'.PHP_EOL : '')
        .($bcC['block_C500'] != 0 ? '|9900|C500|'.$bcC['block_C500'].'|'.PHP_EOL : '')
        .($bcC['block_C590'] != 0 ? '|9900|C590|'.$bcC['block_C590'].'|'.PHP_EOL : '')
        .'|9900|C990|1|'.PHP_EOL
        .'|9900|D001|1|'.PHP_EOL
        .($bcD['block_D100'] != 0 ? '|9900|D100|'.$bcD['block_D100'].'|'.PHP_EOL : '')
        .($bcD['block_D190'] != 0 ? '|9900|D190|'.$bcD['block_D190'].'|'.PHP_EOL : '')
        .($bcD['block_D500'] != 0 ? '|9900|D500|'.$bcD['block_D500'].'|'.PHP_EOL : '')
        .($bcD['block_D590'] != 0 ? '|9900|D590|'.$bcD['block_D590'].'|'.PHP_EOL : '')
        .'|9900|D990|1|'.PHP_EOL
        .'|9900|E001|1|'.PHP_EOL
        // .'|9900|E100|1|'.PHP_EOL
        .($bcE['block_E110'] != 0 ? '|9900|E110|'.$bcE['block_E110'].'|'.PHP_EOL : '')
        // .'|9900|E500|1|'.PHP_EOL
        .($bcE['block_E510'] != 0 ? '|9900|E510|'.$bcE['block_E510'].'|'.PHP_EOL : '')
        .'|9900|E990|1|'.PHP_EOL
        .'|9900|G001|1|'.PHP_EOL
        .'|9900|G990|1|'.PHP_EOL
        .'|9900|H001|1|'.PHP_EOL
        .'|9900|H990|1|'.PHP_EOL
        .'|9900|K001|1|'.PHP_EOL;

        if($gen_k){
            $text .= '|9900|K010|1|'.PHP_EOL
            .'|9900|K100|1|'.PHP_EOL
            .($bcK['block_K200'] != 0 ? '|9900|K200|'.$bcK['block_K200'].'|'.PHP_EOL : '')
            .($bcK['block_K230'] != 0 ? '|9900|K230|'.$bcK['block_K230'].'|'.PHP_EOL : '')
            .($bcK['block_K235'] != 0 ? '|9900|K235|'.$bcK['block_K235'].'|'.PHP_EOL : '');

            $total_linhas += $bcK['block_K'];
        }

        $text .= '|9900|K990|1|'.PHP_EOL
        .'|9900|1001|1|'.PHP_EOL
        .'|9900|1010|1|'.PHP_EOL
        .'|9900|1990|1|'.PHP_EOL
        .'|9900|9001|1|'.PHP_EOL
        .'|9900|9990|1|'.PHP_EOL
        .'|9900|9999|1|'.PHP_EOL;

        $block_9 = substr_count($text, '|9900|') + 4;
        
        $text .=
        '|9900|9900|'.($block_9-3).'|'.PHP_EOL
        .'|9990|'.$block_9.'|'.PHP_EOL
        .'|9999|'.($total_linhas+$block_9).'|'.PHP_EOL;

        $sped .= $text;
        return $sped;
    }

}