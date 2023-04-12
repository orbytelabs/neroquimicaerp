<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use File;
use Response;
use App\Models\Company;
use App\Models\SaleInvoice;
use App\Models\PurchaseInvoice;
use App\Models\InvoiceSingle;
use Session;

class Bloco_0 extends Controller
{
    public static $block_0 = 0;
    public static $block_0150 = 0;
    public static $block_0190 = 0;
    public static $block_0200 = 0;
    public static $block_0400 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function count(){
        return [
            'block_0' => self::$block_0,
            'block_0150' => self::$block_0150,
            'block_0190' => self::$block_0190,
            'block_0200' => self::$block_0200,
            'block_0400' => self::$block_0400,
        ];
    }

    public static function montarBloco($sped, $input, $participants, $unidades, $products, $data_inicial, $data_final, $mes){
        $sped = self::B_0000($input, $data_inicial, $data_final);
        $sped .= self::B_0001($input);
        $sped .= self::B_0002($input);
        $sped .= self::B_0005($input);
        $sped .= self::B_0100($input);
        $sped .= self::B_0150($input, $participants);
        $sped .= self::B_0190($input, $unidades);
        $sped .= self::B_0200($input, $products);
        $sped .= self::B_0400($input, $mes);
        $sped .= self::B_0990($input);

        return $sped;
    }

    private static function B_0000($input, $data_inicial, $data_final){
        self::$block_0++;
        $company = Company::find(1);

        $text = 
        '|0000|'
        .'017|'
        .$input['finaliity_code'].'|'
        .$data_inicial.'|'
        .$data_final.'|'
        .$company->company_name.'|'
        .Controller::limpaCPF_CNPJ($company->company_cnpj).'|'
        .'|'
        .$company->company_state.'|'
        .$company->company_ie.'|'
        .'3140704|'
        .'|'
        .'|'
        .$input['tax_file_profile'].'|'
        .$input['activity_type'].'|'.PHP_EOL;

        return $text;
    }

    private static function B_0001($input){
        self::$block_0++;
        return '|0001|0|'.PHP_EOL;
    }

    private static function B_0002($input){
        if($input['activity_type'] == 0){
            self::$block_0++;
            return '|0002|'.$input['taxpayer_classification'].'|'.PHP_EOL;
        }
        return '';
    }

    private static function B_0005($input){
        self::$block_0++;
        $company = Company::find(1);
        $cep =  str_replace("-", "", $company->company_cep);

        return '|0005|'.
        'Nero Quimica|'.
        $cep.'|'.
        $company->company_street.'|'.
        $company->company_number.'|'.
        '|'.
        $company->company_district.'|'.
        '|'.
        '|'.
        '|'.PHP_EOL;
    }

    private static function B_0100($input){
        self::$block_0++;

        return '|0100|'.
        'Anita Assessoria Contábil|'.
        '04271307602|'.
        'MG-071616/O|'.
        '05988294000125|'.
        '35675000|'.
        'AV TANUS SALIBA|'.
        '487|'.
        '|'.
        'CENTRO|'.
        '3135358411|'.
        '|'.
        'veronica.cardoso@anitacontabil.com.br|'.
        '3136652|'.PHP_EOL;
    }

    private static function B_0150($input, $participants){
        $text = '';
        foreach($participants as $index => $data){
            self::$block_0++;
            self::$block_0150++;
            $cnpj = Controller::limpaCPF_CNPJ($data['cnpj']);

            // $cep = str_replace(array('.','-','/'), "", $data['cep']);
            
            // try{
            //     $data_cep = json_decode(file_get_contents("https://viacep.com.br/ws/".$cep."/json/"));
            //     $ibge = $data_cep->ibge;
            // }
            // catch(\Exception $e){
            //     $ibge = '';
            // }
            
            $text .= '|0150|parc-'.$cnpj.'|'.$data['name'].'|1058|'.$cnpj.'||'.$data['ie'].'|'.$data['ibge'].'||'.$data['street'].'|'.$data['number'].'||'.$data['district'].'|'.PHP_EOL;
        }

        return $text;
    }

    private static function B_0190($input, $unidades){
        $text = '';

        foreach($unidades as $index => $data){
            self::$block_0++;
            self::$block_0190++;

            $unit_desc = self::unitDesc($data['unit']);
            $text .= '|0190|'.$data['unit'].'|'.$unit_desc.'|'.PHP_EOL;
        }

        return $text;
    }

    private static function B_0200($input, $products){
        $text = '';
        
        foreach($products as $index => $data){
            self::$block_0++;
            self::$block_0200++;
            $cest = str_pad($data['product_cest'] , 7 , '0' , STR_PAD_LEFT);
            $text .= '|0200|'.$data['id_product'].'|'.$data['name'].'|||'.$data['product_unit'].'|00|'.$data['product_ncm'].'|||||'.$cest.'|'.PHP_EOL;
        }

        return $text;
    }

    private static function B_0400($input, $mes){
        $natures = self::generateNature($mes);
        $count_0400 = 0;
        $text = '';
        $array_natures = [];

        foreach($natures as $index => $data){
            self::$block_0++;
            self::$block_0400++;
            $code = substr(md5($data['nature']), 0, 10);
            $nature = Controller::tirarAcentos(strtoupper(str_replace(' ', '_', $data['nature'])));
            $text .= '|0400|'.$code.'|'.$data['nature'].'|'.PHP_EOL;

            $array_natures[$nature] = $code;
        }

        Session::put('array_natures', $array_natures);

        return $text;
    }

    private static function B_0990($input){
        self::$block_0++;
        return '|0990|'.(self::$block_0).'|'.PHP_EOL;
    }

    private static function generateNature($mes){
        $saleInvoice = SaleInvoice::selectRaw('distinct(UPPER(sale_invoice_nature)) as nature')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"')->get()->toArray();

        $PurchaseInvoice = PurchaseInvoice::selectRaw('distinct(UPPER(purchase_invoice_nature)) as nature')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"')->get()->toArray();

        $SingleInvoice = InvoiceSingle::selectRaw('distinct(UPPER(invoice_single_nature)) as nature')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"')->get()->toArray();

        
        $data = array_merge($saleInvoice, $PurchaseInvoice, $SingleInvoice);
        return array_map("unserialize", array_unique(array_map("serialize", $data)));
    }

    private static function unitDesc($unit){
        $units = [
            'AMPOLA' => 'AMPOLA',
            'BALDE' => 'BALDE',
            'BANDEJ' => 'BANDEJA',
            'BARRA' => 'BARRA',
            'BISNAG' => 'BISNAGA',
            'BLOCO' => 'BLOCO',
            'BOBINA' => 'BOBINA',
            'BOMB' => 'BOMBONA',
            'CAPS' => 'CAPSULA',
            'CART' => 'CARTELA',
            'CENTO' => 'CENTO',
            'CJ' => 'CONJUNTO',
            'CM' => 'CENTIMETRO',
            'CM2' => 'CENTIMETRO QUADRADO',
            'CX' => 'CAIXA',
            'CX2' => 'CAIXA COM 2 UNIDADES',
            'CX3' => 'CAIXA COM 3 UNIDADES',
            'CX5' => 'CAIXA COM 5 UNIDADES',
            'CX10' => 'CAIXA COM 10 UNIDADES',
            'CX15' => 'CAIXA COM 15 UNIDADES',
            'CX20' => 'CAIXA COM 20 UNIDADES',
            'CX25' => 'CAIXA COM 25 UNIDADES',
            'CX50' => 'CAIXA COM 50 UNIDADES',
            'CX100' => 'CAIXA COM 100 UNIDADES',
            'DISP' => 'DISPLAY',
            'DUZIA' => 'DUZIA',
            'EMBAL' => 'EMBALAGEM',
            'FARDO' => 'FARDO',
            'FOLHA' => 'FOLHA',
            'FRASCO' => 'FRASCO',
            'GALAO' => 'GALÃO',
            'GF' => 'GARRAFA',
            'GRAMAS' => 'GRAMAS',
            'JOGO' => 'JOGO',
            'KG' => 'QUILOGRAMA',
            'KIT' => 'KIT',
            'LATA' => 'LATA',
            'LITRO' => 'LITRO',
            'M' => 'METRO',
            'M2' => 'METRO QUADRADO',
            'M3' => 'METRO CÚBICO',
            'MILHEI' => 'MILHEIRO',
            'ML' => 'MILILITRO',
            'MWH' => 'MEGAWATT HORA',
            'PACOTE' => 'PACOTE',
            'PALETE' => 'PALETE',
            'PARES' => 'PARES',
            'PC' => 'PEÇA',
            'POTE' => 'POTE',
            'K' => 'QUILATE',
            'RESMA' => 'RESMA',
            'ROLO' => 'ROLO',
            'SACO' => 'SACO',
            'SACOLA' => 'SACOLA',
            'TAMBOR' => 'TAMBOR',
            'TANQUE' => 'TANQUE',
            'TON' => 'TONELADA',
            'TUBO' => 'TUBO',
            'UNID' => 'UNIDADE',
            'VASIL' => 'VASILHAME',
            'VIDRO' => 'VIDRO'
        ];

        return $units[$unit];
    }
}