<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Sales;
use App\Models\SaleProducts;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceProducts;
use App\Models\InvoiceSingle;
use App\Models\InvoiceSingleProducts;
use App\Models\InvoiceImportation;
use App\Models\InvoiceImportationProducts;
use Session;

class Bloco_C extends Controller
{
    public static $block_C = 0;
    public static $block_C100 = 0;
    public static $block_C120 = 0;
    public static $block_C170 = 0;
    public static $block_C190 = 0;
    public static $block_C500 = 0;
    public static $block_C590 = 0;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function count(){
        return [
            'block_C' => self::$block_C,
            'block_C100' => self::$block_C100,
            'block_C120' => self::$block_C120,
            'block_C170' => self::$block_C170,
            'block_C190' => self::$block_C190,
            'block_C500' => self::$block_C500,
            'block_C590' => self::$block_C590,
        ];
    }

    public static function montarBloco($sped, $input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $ServiceInvoices, $array_natures){
        $sped .= self::B_C001($input);
        $sped .= self::B_C100($input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $ServiceInvoices, $array_natures);
        // $sped .= self::B_C500($ServiceInvoices);
        $sped .= self::B_C990($input);

        return $sped;
    }

    private static function B_C001(){
        self::$block_C++;
        return '|C001|0|'.PHP_EOL;
    }

    private static function B_C100($input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $ServiceInvoices, $array_natures){
        $text = '';
        $erros = Session::get('erros');

        foreach($SaleInvoice as $index => $data){
            self::$block_C++;
            self::$block_C100++;
            
            $cnpj = Controller::limpaCPF_CNPJ($data['client_cnpj']);
            $metodo = ($data['sale_payment_terms'] == '' || $data['sale_payment_terms'] == null ? 0 : 1);

            if(strlen($data['sale_invoice_access_key']) != 44)
                $erros .= 'Chave da nota fiscal de venda com tamanho incorreto, tamanho ideal: 44.Chave da nota fiscal: '.$data['sale_invoice_nfe_key'].PHP_EOL;;

            $text .= '|C100|1|0|parc-'.$cnpj.'|55|00|'.$data['sale_invoice_serie'].'|'.$data['sale_invoice_number'].'|'.substr($data['sale_invoice_nfe_key'],0,44).'|'.date('dmY', strtotime($data['sale_invoice_auth_date'])).'|'.date('dmY', strtotime($data['sale_invoice_auth_date'])).'|'.number_format($data['total'], 2,',','').'|'.$metodo.'|||'.number_format($data['total_products'], 2,',','').'|1|'.number_format($data['sale_delivery_price'], 2, ',', '').'||'.number_format($data['sale_invoice_expenses'], 2, ',', '').'|'.number_format($data['total'], 2, ',', '').'|'.number_format($data['total_icms'], 2, ',', '').'|0|0||||||'.PHP_EOL;

            $nature = Controller::tirarAcentos(strtoupper(str_replace(' ', '_', $data['sale_invoice_nature'])));

            $sale_products = SaleProducts::selectRaw('sale_product_cst as cst, sale_product_cfop as cfop, sale_product_icms as icms, sale_product_ipi as ipi')
            ->where('id_sale', $data['id_sale'])
            ->groupBy('sale_product_cst', 'sale_product_cfop', 'sale_product_icms')
            ->get()->toArray();

            foreach($sale_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cfop = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);

                if(strlen($cst) != 3)
                    $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal de venda: '.$data['id_sale'].PHP_EOL;

                if(strlen($cfop) != 4)
                    $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal de venda: '.$data['id_sale'].PHP_EOL;

                $text .= '|C190|'.$cst.'|'.$cfop.'|'.number_format($v['icms'], 2, ',', '').'|'.number_format($data['total'], 2,',','').'|'.number_format($data['total'], 2,',','').'|'.number_format($data['total_icms'], 2,',','').'|0|0|0|'.number_format($v['ipi'], 2, ',', '').'||'.PHP_EOL;
                self::$block_C++;
                self::$block_C190++;
            }
        }

        foreach($PurchaseInvoice as $index => $data){
            self::$block_C++;
            self::$block_C100++;
            
            $cnpj = Controller::limpaCPF_CNPJ($data['provider_cnpj']);
            $metodo = ($data['purchase_budget_paymentterm'] == '' || $data['purchase_budget_paymentterm'] == null ? 0 : 1);

            
            if(strlen($data['purchase_invoice_access_key']) != 44)
                $erros .= 'Chave da nota fiscal de compra com tamanho incorreto, tamanho ideal: 44. Chave da nota fiscal: '.$data['purchase_invoice_access_key'].PHP_EOL;

            $text .= '|C100|0|1|parc-'.$cnpj.'|55|00|'.$data['purchase_invoice_serie'].'|'.$data['purchase_invoice_number'].'|'.substr($data['purchase_invoice_access_key'],0,44).'|'.date('dmY', strtotime($data['purchase_invoice_emission_date'])).'|'.date('dmY', strtotime($data['purchase_invoice_exit_date'])).'|'.number_format($data['purchase_invoice_total'], 2,',','').'|'.$metodo.'|||'.number_format($data['purchase_invoice_total_products'], 2,',','').'|1|'.number_format($data['purchase_invoice_shipping_price'], 2, ',', '').'||'.number_format($data['purchase_invoice_expenses'], 2, ',', '').'|'.number_format($data['purchase_invoice_bc_icms'], 2, ',', '').'|'.number_format($data['purchase_invoice_val_icms'], 2, ',', '').'|0|0||||||'.PHP_EOL;

            $nature = Controller::tirarAcentos(strtoupper(str_replace(' ', '_', $data['purchase_invoice_nature'])));

            $nf_products = PurchaseInvoice::selectRaw('pip.*, product_sku, product_unit,product_name')
            ->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('sys_purchase_invoice.id_purchase_invoice', $data['id_purchase_invoice'])
            ->where('sys_purchase_invoice.deleted_at', Null)
            ->orderBy('pip.id_purchase_invoice_product', 'asc')
            ->get()->toArray();

            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    self::$block_C++;
                    self::$block_C170++;
                    $cst = str_pad($val['purchase_invoice_product_cst'] , 3 , '0' , STR_PAD_LEFT);
                    $cfop = str_pad($val['purchase_invoice_product_cfop'] , 4 , '0' , STR_PAD_LEFT);
                    
                    if(strlen($cst) != 3)
                        $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal de compra: '.$val['id_purchase_invoice'].', id do produto: '.$val['id_product'].PHP_EOL;

                    if(strlen($cfop) != 4)
                        $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal de compra: '.$val['id_purchase_invoice'].', id do produto: '.$val['id_product'].PHP_EOL;
                        
                    $text .= '|C170|'.($i+1).'|'.$val['id_product'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['purchase_invoice_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['purchase_invoice_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|'.number_format($val['purchase_invoice_product_bcicms'], 2,',','').'|'.number_format($val['purchase_invoice_product_alq_icms'], 2,',','').'|'.number_format($val['purchase_invoice_product_val_icms'], 2,',','').'||||||||||||||||||||||||'.PHP_EOL;
                }
            }

            $purchase_products = PurchaseInvoiceProducts::selectRaw('
                sum(purchase_invoice_product_bcicms) val_bcicms, 
                sum(purchase_invoice_product_val_icms) val_icms, sum(purchase_invoice_product_bcicms_st) val_bcicmsst,
                sum(purchase_invoice_product_val_icms_st) val_icmsst,
                purchase_invoice_product_cst as cst, purchase_invoice_product_cfop as cfop, purchase_invoice_product_alq_icms as icms, purchase_invoice_product_alq_ipi as ipi
            ')
            ->where('id_purchase_invoice', $data['id_purchase_invoice'])
            ->groupBy('purchase_invoice_product_cst', 'purchase_invoice_product_cfop', 'purchase_invoice_product_alq_icms')
            ->get()->toArray();

            $purchase_products2 = PurchaseInvoiceProducts::selectRaw('
            sum(purchase_invoice_product_total) as total,sum(purchase_invoice_product_bcicms) val_bcicms, 
            sum(purchase_invoice_product_val_icms) val_icms, sum(purchase_invoice_product_bcicms_st) val_bcicmsst,
            sum(purchase_invoice_product_val_icms_st) val_icmsst,
            purchase_invoice_product_cst as cst, purchase_invoice_product_cfop as cfop, purchase_invoice_product_alq_icms as icms, purchase_invoice_product_alq_ipi as ipi')
            ->where('id_purchase_invoice', $data['id_purchase_invoice'])
            ->groupBy('purchase_invoice_product_cst', 'purchase_invoice_product_cfop', 'purchase_invoice_product_alq_icms')
            ->get()->toArray();

            foreach($purchase_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cfop = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);

                if(strlen($cst) != 3)
                    $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal de compra: '.$data['id_purchase_invoice'].PHP_EOL;

                if(strlen($cfop) != 4)
                    $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal de compra: '.$data['id_purchase_invoice'].PHP_EOL;

                $text .= '|C190|'.$cst.'|'.$cfop.'|'.number_format($v['icms'], 2, ',', '').'|'.number_format($purchase_products2[$i]['total'], 2,',','').'|'.number_format($v['val_bcicms'], 2,',','').'|'.number_format($v['val_icms'], 2,',','').'|'.number_format($v['val_bcicmsst'], 2,',','').'|'.number_format($v['val_icmsst'], 2,',','').'|0|'.number_format($v['ipi'], 2, ',', '').'||'.PHP_EOL;
                self::$block_C++;
                self::$block_C190++;
            }
        }

        foreach($SingleInvoices as $index => $data){
            self::$block_C++;
            self::$block_C100++;
            
            $cnpj = Controller::limpaCPF_CNPJ($data['client_cnpj']);

            if(strlen($data['invoice_single_access_key']) != 44)
                $erros .= 'Chave da nota fiscal avulsa com tamanho incorreto, tamanho ideal: 44.Chave da nota fiscal: '.$data['invoice_single_nfe_key'].PHP_EOL;

            $text .= '|C100|'.$data['invoice_single_type'].'|0|parc-'.$cnpj.'|55|00|'.$data['invoice_single_serie'].'|'.$data['invoice_single_number'].'|'.substr($data['invoice_single_nfe_key'],0,44).'|'.date('dmY', strtotime($data['invoice_single_auth_date'])).'|'.date('dmY', strtotime($data['invoice_single_auth_date'])).'|'.number_format($data['invoice_single_total'], 2,',','').'|0|||'.number_format($data['total_products'], 2, ',', '').'|1|'.number_format($data['invoice_single_shipping_price'], 2, ',', '').'||'.number_format($data['invoice_single_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = Controller::tirarAcentos(strtoupper(str_replace(' ', '_', $data['invoice_single_nature'])));

            $nf_products = InvoiceSingle::selectRaw('pip.*, p.product_sku,p.product_name, p.product_unit')
            ->join('sys_invoice_single_products as pip', 'sys_invoice_single.id_invoice_single', '=', 'pip.id_invoice_single')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('sys_invoice_single.id_invoice_single', $data['id_invoice_single'])
            ->where('invoice_single_status', 'Autorizada')
            ->whereNull('invoice_single_cancel_date')
            // ->where('sys_invoice_single.invoice_single_auth_date', $data['invoice_single_auth_date'])
            ->orderBy('pip.id_invoice_single_product', 'asc')
            ->get()->toArray();

            // if(count($nf_products) > 0){
            //     foreach($nf_products as $i => $val){
            //         self::$block_C++;
            //         self::$block_C170++;
            //         $cst = str_pad($val['invoice_single_product_cst'] , 3 , '0' , STR_PAD_LEFT);
            //         $cfop = str_pad($val['invoice_single_product_cfop'] , 4 , '0' , STR_PAD_LEFT);

            //         if(strlen($cst) != 3)
            //         $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal avulsa: '.$v['id_invoice_single'].', id do produto: '.$v['id_product'].PHP_EOL;

            //         if(strlen($cfop) != 4)
            //             $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal avulsa: '.$v['id_invoice_single'].', id do produto: '.$v['id_product'].PHP_EOL;

            //         $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['invoice_single_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['invoice_single_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
            //     }
            // }

            $single_products = InvoiceSingleProducts::selectRaw('invoice_single_product_cst as cst, invoice_single_product_cfop as cfop')
            ->where('id_invoice_single', $data['id_invoice_single'])
            ->groupBy('invoice_single_product_cst', 'invoice_single_product_cfop')
            ->get()->toArray();

            foreach($single_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cfop = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);

                if(strlen($cst) != 3)
                    $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal avulsa: '.$data['id_invoice_single'].PHP_EOL;

                if(strlen($cfop) != 4)
                    $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal avulsa: '.$data['id_invoice_single'].PHP_EOL;

                $text .= '|C190|'.$cst.'|'.$cfop.'||'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
                self::$block_C++;
                self::$block_C190++;
            }
        }

        $array_C120 = [];

        foreach($ImportInvoices as $index => $data){
            self::$block_C++;
            self::$block_C100++;
            self::$block_C++;
            self::$block_C120++;

            $cnpj = Controller::limpaCPF_CNPJ($data['client_cnpj']);

            if(strlen($data['invoice_importation_access_key']) != 44)
                $erros .= 'Chave da nota fiscal de importação com tamanho incorreto, tamanho ideal: 44.Chave da nota fiscal: '.$data['invoice_importation_access_key'].PHP_EOL;

            $text .= '|C100|0|0|parc-'.$cnpj.'|55|00|'.$data['invoice_importation_serie'].'|'.$data['invoice_importation_number'].'|'.substr($data['invoice_importation_access_key'],0,44).'|'.date('dmY', strtotime($data['invoice_importation_auth_date'])).'|'.date('dmY', strtotime($data['invoice_importation_auth_date'])).'|'.number_format($data['invoice_importation_total'], 2,',','').'|0|||'.number_format($data['total_products'], 2, ',', '').'|1|'.number_format($data['invoice_importation_shipping_price'], 2, ',', '').'||'.number_format($data['invoice_importation_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            if(!isset($array_C120[$data['invoice_importation_number']]) || !isset($array_C120[$data['invoice_importation_number']][$data['invoice_importation_acdraw']])){
                $array_C120[$data['invoice_importation_number']][$data['invoice_importation_acdraw']] = true;
                $text .= '|C120|0|'.$data['invoice_importation_number'].'|'.number_format($data['invoice_importation_pis'], 2, ',', '').'|'.number_format($data['invoice_importation_cofins'], 2, ',', '').'|'.$data['invoice_importation_acdraw'].'|';
            }

            $nature = Controller::tirarAcentos(strtoupper(str_replace(' ', '_', $data['invoice_importation_nature'])));

            // $nf_products = InvoiceImportation::selectRaw('pip.*, p.product_sku,p.product_name, p.product_unit')
            // ->join('sys_invoice_importation_products as pip', 'sys_invoice_importation.id_invoice_importation', '=', 'pip.id_invoice_importation')
            // ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            // ->where('id_invoice_importation', $data['id_invoice_importation'])
            // ->where('invoice_importation_status', 'Autorizada')
            // ->whereNull('invoice_importation_cancel_date')
            // // ->where('sys_invoice_importation.invoice_importation_auth_date', $data['invoice_importation_auth_date'])
            // ->orderBy('pip.id_invoice_importation_product', 'asc')
            // ->get()->toArray();

            // if(count($nf_products) > 0){
            //     foreach($nf_products as $i => $val){
            //         self::$block_C++;
            //         self::$block_C170++;
            //         $cst = str_pad($val['invoice_importation_product_cst'] , 3 , '0' , STR_PAD_LEFT);
            //         $cfop = str_pad($val['invoice_importation_product_cfop'] , 4 , '0' , STR_PAD_LEFT);

            //         if(strlen($cst) != 3)
            //             $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal de importação: '.$val['id_invoice_importation'].', id do produto: '.$val['id_product'].PHP_EOL;

            //         if(strlen($cfop) != 4)
            //             $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal de importação: '.$val['id_invoice_importation'].', id do produto: '.$val['id_product'].PHP_EOL;

            //         $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['invoice_importation_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['invoice_importation_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
            //     }
            // }

            $importation_products = InvoiceImportationProducts::selectRaw('invoice_importation_product_cfop as cfop, invoice_importation_product_cst as cst, invoice_importation_product_icms as icms, invoice_importation_product_ipi as ipi')
            ->where('id_invoice_importation', $data['id_invoice_importation'])
            ->groupBy('invoice_importation_product_cst', 'invoice_importation_product_cfop')
            ->get()->toArray();

            foreach($importation_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cfop = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);

                if(strlen($cst) != 3)
                    $erros .= 'CST com tamanho incorreto! tamanho ideal: 3. id da nota fiscal de importação: '.$data['id_invoice_importation'].PHP_EOL;

                if(strlen($cfop) != 4)
                    $erros .= 'CFOP com tamanho incorreto! tamanho ideal: 4. id da nota fiscal de importação: '.$data['id_invoice_importation'].PHP_EOL;

                $text .= '|C190|'.$cst.'|'.$cfop.'||'.number_format($data['invoice_importation_total'], 2,',','').'|'.number_format($data['invoice_importation_total'], 2,',','').'|'.number_format($data['invoice_importation_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
                self::$block_C++;
                self::$block_C190++;
            }
        }

        Session::put('erros', $erros);

        return $text;
    }

    private static function B_C500($ServiceInvoices){

        foreach($ServiceInvoices as $index => $data){
            self::$block_C++;
            self::$block_C500++;
            self::$block_C++;

            $cnpj = Controller::limpaCPF_CNPJ($data['client_cnpj']);

            $text .= '|C500|0|1|parc-'.$cnpj.'|06|00|'.$data['invoice_service_serie'].'||01|'.$data['invoice_service_number'].'|'.$data['created_at'].'|'.$data['created_at'].'|||||||||||||||||||||||||||||';

        }

        return $text;
    }

    private static function B_C590(){
        self::$block_C++;
    }

    private static function B_C990(){
        self::$block_C++;
        return '|C990|'.self::$block_C.'|'.PHP_EOL;
    }

}