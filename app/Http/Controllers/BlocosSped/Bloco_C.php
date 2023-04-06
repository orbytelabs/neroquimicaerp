<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SaleProducts;
use App\Models\PurchaseInvoiceProducts;
use App\Models\InvoiceSingleProducts;
use App\Models\InvoiceImportation;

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

    public static function montarBloco($sped, $input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $ServiceInvoices, $array_natures){
        $sped .= $this->B_C001($input);
        $sped .= $this->B_C100($input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $array_natures);
        $sped .= $this->B_C500($ServiceInvoices);
        $sped .= $this->B_C990($input);

        return $sped;
    }

    private function B_C001(){
        $this->block_c++;
        return '|C001|0|'.PHP_EOL;
    }

    private function B_C100($input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $ServiceInvoices, $array_natures){
        foreach($SaleInvoice as $index => $data){
            $this->block_c++;
            $this->block_C100++;
            
            $cnpj = limpaCPF_CNPJ($data['client_cnpj']);
            $metodo = ($data['sale_payment_terms'] == '' || $data['sale_payment_terms'] == null ? 0 : 1);

            $text .= '|C100|1|1|parc-'.$cnpj.'|55|00|'.$data['sale_invoice_serie'].'|'.$data['sale_invoice_number'].'|'.substr($data['sale_invoice_access_key'],0,44).'|'.date('dmY', strtotime($data['sale_invoice_auth_date'])).'||'.number_format($data['total'], 2,',','').'|'.$metodo.'||||1|'.number_format($data['sale_delivery_price'], 2, ',', '').'||'.number_format($data['sale_invoice_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = tirarAcentos(strtoupper(str_replace(' ', '_', $data['sale_invoice_nature'])));

            // $nf_products = Sales::selectRaw('sp.*, product_sku, product_unit,product_name')
            // ->leftJoin('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
            // ->leftJoin('sys_products as p', 'sp.id_product', '=', 'p.id_product')
            // ->where('sys_sales.id_sale', $data['id_sale'])
            // ->orderBy('sp.id_sale_product', 'asc')
            // ->get()->toArray();

            // foreach($nf_products as $i => $val){
            //     $block_c++;
            //     $count_C170++;
            //     $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['sale_product_quantity'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['sale_product_sale_price'] * $val['sale_product_quantity'], 2,',','').'||0|000|'.$val['sale_product_cfop'].'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
            //     $cfop = $val['sale_product_cfop'];
            // }

            $sale_products = SaleProducts::selectRaw('sale_product_cst as cst, sale_product_cfop as cfop, sale_product_icms as icms, sale_product_ipi as ipi')
            ->where('id_sale', $data['id_sale'])
            ->groupBy('sale_product_cst', 'sale_product_cfop', 'sale_product_icms', 'sale_product_ipi')
            ->get()->toArray();

            foreach($sale_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cst = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);
                $text .= '|C190|'.$cst.'|'.$cfop.'|'.number_format($v['icms'], 2, ',', '').'|'.number_format($data['total'], 2,',','').'|'.number_format($data['total'], 2,',','').'|'.number_format($data['total_icms'], 2,',','').'|0|0|0|'.number_format($v['ipi'], 2, ',', '').'||'.PHP_EOL;
                $this->block_c++;
                $this->block_C190++;
            }
        }

        foreach($PurchaseInvoice as $index => $data){
            $this->block_c++;
            $this->block_C100++;
            
            $cnpj = limpaCPF_CNPJ($data['provider_cnpj']);
            $metodo = ($data['purchase_budget_paymentterm'] == '' || $data['purchase_budget_paymentterm'] == null ? 0 : 1);

            $text .= '|C100|0|0|parc-'.$cnpj.'|55|00|'.$data['purchase_invoice_serie'].'|'.$data['purchase_invoice_number'].'|'.substr($data['purchase_invoice_access_key'],0,44).'|'.date('dmY', strtotime($data['purchase_invoice_emission_date'])).'||'.number_format($data['purchase_invoice_total'], 2,',','').'|'.$metodo.'||||1|'.number_format($data['purchase_invoice_shipping_price'], 2, ',', '').'||'.number_format($data['purchase_invoice_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = tirarAcentos(strtoupper(str_replace(' ', '_', $data['purchase_invoice_nature'])));

            $nf_products = PurchaseInvoice::selectRaw('pip.*, product_sku, product_unit,product_name')
            ->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('sys_purchase_invoice.id_purchase_invoice', $data['id_purchase_invoice'])
            ->where('sys_purchase_invoice.deleted_at', Null)
            ->orderBy('pip.id_purchase_invoice_product', 'asc')
            ->get()->toArray();

            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    $this->block_c++;
                    $this->block_C170++;
                    $cst = str_pad($val['purchase_invoice_product_cst'] , 3 , '0' , STR_PAD_LEFT);
                    $cfop = str_pad($val['purchase_invoice_product_cfop'] , 4 , '0' , STR_PAD_LEFT);
                    $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['purchase_invoice_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['purchase_invoice_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                }
            }

            $purchase_products = PurchaseInvoiceProducts::selectRaw('
                sum(purchase_invoice_product_total) as total, sum(purchase_invoice_product_bcicms) val_bcicms, 
                sum(purchase_invoice_product_val_icms) val_icms, sum(purchase_invoice_product_bcicms_st) val_bcicmsst,
                sum(purchase_invoice_product_val_icms_st) val_icmsst
                purchase_invoice_product_cst as cst, purchase_invoice_product_cfop as cfop, purchase_invoice_product_alq_icms as icms, purchase_invoice_product_alq_ipi as ipi
            ')
            ->where('id_purchase_invoice', $data['id_purchase_invoice'])
            ->groupBy('purchase_invoice_product_cst', 'purchase_invoice_product_cfop', 'purchase_invoice_product_alq_icms', 'purchase_invoice_product_alq_ipi')
            ->get()->toArray();

            foreach($purchase_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cst = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);
                $text .= '|C190|'.$cst.'|'.$cfop.'|'.number_format($v['icms'], 2, ',', '').'|'.number_format($v['total'], 2,',','').'|'.number_format($v['val_bcicms'], 2,',','').'|'.number_format($v['val_icms'], 2,',','').'|'.number_format($v['val_bcicmsst'], 2,',','').'|'.number_format($v['val_icmsst'], 2,',','').'|0|'.number_format($v['ipi'], 2, ',', '').'||'.PHP_EOL;
                $this->block_c++;
                $this->block_C190++;
            }
        }

        foreach($SingleInvoices as $index => $data){
            $this->block_c++;
            $this->block_C100++;
            
            $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);

            $text .= '|C100|0|0|parc-'.$cnpj.'|55|00|'.$data['invoice_single_serie'].'|'.$data['invoice_single_number'].'|'.substr($data['invoice_single_access_key'],0,44).'|'.date('dmY', strtotime($data['invoice_single_auth_date'])).'||'.number_format($data['invoice_single_total'], 2,',','').'|0||||1|'.number_format($data['invoice_single_shipping_price'], 2, ',', '').'||'.number_format($data['invoice_single_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = tirarAcentos(strtoupper(str_replace(' ', '_', $data['invoice_single_nature'])));

            $nf_products = InvoiceSingle::selectRaw('pip.*, p.product_sku,p.product_name, p.product_unit')
            ->join('sys_invoice_single_products as pip', 'sys_invoice_single.id_invoice_single', '=', 'pip.id_invoice_single')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('id_invoice_single', $data['id_invoice_single'])
            ->where('invoice_single_status', 'Autorizada')
            ->whereNull('invoice_single_cancel_date')
            // ->where('sys_invoice_single.invoice_single_auth_date', $data['invoice_single_auth_date'])
            ->orderBy('pip.id_invoice_single_product', 'asc')
            ->get()->toArray();

            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    $this->block_c++;
                    $this->block_C170++;
                    $cst = str_pad($val['invoice_single_product_cst'] , 3 , '0' , STR_PAD_LEFT);
                    $cfop = str_pad($val['invoice_single_product_cfop'] , 4 , '0' , STR_PAD_LEFT);
                    $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['invoice_single_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['invoice_single_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                }
            }

            $single_products = InvoiceSingleProducts::selectRaw('invoice_single_product_cst as cst, invoice_single_product_cfop as cfop')
            ->where('id_invoice_single', $data['id_invoice_single'])
            ->groupBy('invoice_single_product_cst', 'invoice_single_product_cfop')
            ->get()->toArray();

            foreach($single_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cst = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);
                $text .= '|C190|'.$cst.'|'.$cfop.'||'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
                $this->block_c++;
                $this->block_C190++;
            }
        }

        $array_C120 = [];

        foreach($ImportInvoices as $index => $data){
            $this->block_c++;
            $this->block_C100++;
            $this->block_c++;
            $this->block_C120++;

            $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);

            $text .= '|C100|0|0|parc-'.$cnpj.'|55|00|'.$data['invoice_importation_serie'].'|'.$data['invoice_importation_number'].'|'.substr($data['invoice_importation_access_key'],0,44).'|'.date('dmY', strtotime($data['invoice_importation_auth_date'])).'||'.number_format($data['invoice_importation_total'], 2,',','').'|0||||1|'.number_format($data['invoice_importation_shipping_price'], 2, ',', '').'||'.number_format($data['invoice_importation_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            if(!isset($array_C120[$data['invoice_importation_number']]) || !isset($array_C120[$data['invoice_importation_number']][$data['invoice_importation_acdraw']])){
                $array_C120[$data['invoice_importation_number']][$data['invoice_importation_acdraw']] = true;
                $text .= '|C120|0|'.$data['invoice_importation_number'].'|'.number_format($data['invoice_importation_pis'], 2, ',', '').'|'.number_format($data['invoice_importation_cofins'], 2, ',', '').'|'.$data['invoice_importation_acdraw'].'|';
            }

            $nature = tirarAcentos(strtoupper(str_replace(' ', '_', $data['invoice_importation_nature'])));

            $nf_products = InvoiceImportation::selectRaw('pip.*, p.product_sku,p.product_name, p.product_unit')
            ->join('sys_invoice_importation_products as pip', 'sys_invoice_importation.id_invoice_importation', '=', 'pip.id_invoice_importation')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('id_invoice_importation', $data['id_invoice_importation'])
            ->where('invoice_importation_status', 'Autorizada')
            ->whereNull('invoice_importation_cancel_date')
            // ->where('sys_invoice_importation.invoice_importation_auth_date', $data['invoice_importation_auth_date'])
            ->orderBy('pip.id_invoice_importation_product', 'asc')
            ->get()->toArray();

            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    $this->block_c++;
                    $this->block_C170++;
                    $cst = str_pad($val['invoice_importation_product_cst'] , 3 , '0' , STR_PAD_LEFT);
                    $cfop = str_pad($val['invoice_importation_product_cfop'] , 4 , '0' , STR_PAD_LEFT);
                    $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['invoice_importation_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['invoice_importation_product_total'], 2,',','').'||0|'.$cst.'|'.$cfop.'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                }
            }

            $importation_products = InvoiceImportationProducts::selectRaw('invoice_importation_product_cfop as cfop, invoice_importation_product_cst as cst, invoice_importation_product_icms as icms, invoice_importation_product_ipi as ipi')
            ->where('id_invoice_importation', $data['id_invoice_importation'])
            ->groupBy('invoice_importation_product_cst', 'invoice_importation_product_cfop')
            ->get()->toArray();

            foreach($importation_products as $i => $v){
                $cst = str_pad($v['cst'] , 3 , '0' , STR_PAD_LEFT);
                $cst = str_pad($v['cfop'] , 4 , '0' , STR_PAD_LEFT);
                $text .= '|C190|'.$cst.'|'.$cfop.'||'.number_format($data['invoice_importation_total'], 2,',','').'|'.number_format($data['invoice_importation_total'], 2,',','').'|'.number_format($data['invoice_importation_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
                $this->block_c++;
                $this->block_C190++;
            }
        }
    }

    private function B_C500($ServiceInvoices){

        foreach($ServiceInvoices as $index => $data){
            $this->block_c++;
            $this->block_C500++;
            $this->block_c++;

            $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);

            $text .= '|C500|0|1|parc-'.$cnpj.'|06|00|'.$data['invoice_service_serie'].'||01|'.$data['invoice_service_number'].'|'.$data['created_at'].'|'.$data['created_at'].'|||||||||||||||||||||||||||||';

        }
    }

    private function B_C590(){
        $this->block_c++;
    }

    private function B_C990(){
        $this->block_c++;
        return '|C990|'.$this->block_c.'|'.PHP_EOL;
    }

}