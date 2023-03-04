<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sped;
use App\Models\Company;
use Auth;
use App\Models\SaleInvoice;
use App\Models\Sales;
use App\Models\PurchaseInvoice;
use App\Models\Products;
use App\Models\ProductionComposition;
use File;
use Response;

class SpedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

    }

    public function create(){
        return view('sped.create');
    }

    public function generateSped(Request $request){
        $input = $request->all();
        $gen_k = (isset($input['block_k']) && $input['block_k'] == 'on' ? true : false);
        $erros = '';
        
        // pegando datas necessarias
        $mes = date('m', strtotime($input['sped_reference_date'])); // Mês desejado
        $ano = date("Y"); // Ano atual
        $ultimo_dia = date("t", mktime(0,0,0,$mes,'01',$ano));
        $data_final = $ultimo_dia.$mes.$ano;
        $data_inicial = '01'.$mes.$ano;
        $mes_ano = $mes.$ano;

        // pegando dados do banco
        $company = Company::find(1);
        $cep =  str_replace("-", "", $company->company_cep);

        $text = '|0000|017|0|'.$data_inicial.'|'.$data_final.'|'.$company->company_name.'|'.$this->limpaCPF_CNPJ($company->company_cnpj).'||'.$company->company_state.'|'.$company->company_ie.'|3140704|||B|1|'.PHP_EOL
        .'|0001|0|'.PHP_EOL
        .'|0005|Nero Quimica|'.$cep.'|'.$company->company_street.'|'.$company->company_number.'||'.$company->company_district.'||||'.PHP_EOL
        .'|0100|Anita Assessoria Contábil|04271307602|MG-071616/O|05988294000125|35675000|AV TANUS SALIBA|487||CENTRO|3135358411||veronica.cardoso@anitacontabil.com.br|3136652|'.PHP_EOL;

        $block_0 = 4;
        $count_0150 = 0;

        // pegar todos os participantes
        $participants = $this->participants($mes);

        foreach($participants as $index => $data){
            $block_0++;
            $count_0150++;
            $cnpj = $this->limpaCPF_CNPJ($data['cnpj']);
            $text .= '|0150|parc-'.$cnpj.'|'.$data['name'].'|1058|'.$cnpj.'||'.$data['ie'].'|||'.$data['street'].'|'.$data['number'].'||'.$data['district'].'|'.PHP_EOL;
        }

        $unidades = Products::selectRaw('DISTINCT(product_unit) as unit')
        ->leftJoin('sys_purchase_invoice_products as pip', 'sys_products.id_product', '=', 'pip.id_product')
        ->leftJoin('sys_purchase_invoice as pi', 'pip.id_purchase_invoice', '=', 'pi.id_purchase_invoice')
        ->leftJoin('sys_sale_products as sp', 'sys_products.id_product', '=', 'sp.id_product')
        ->leftJoin('sys_sale_invoice as si', 'sp.id_sale', '=', 'si.id_sale');

        if($gen_k){
            $unidades = $unidades->leftJoin('sys_product_batches as pbt', 'pbt.id_product', '=', 'sys_products.id_product')
            ->leftJoin('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
            ->leftJoin('sys_productions as pd', 'pp.id_production', '=', 'pd.id_production')
            ->leftJoin('sys_production_compositions as pct', 'pp.id_production_product', '=', 'pct.id_production_product')
            ->whereRaw('
            (DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'" 
            or DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"
            or DATE_FORMAT(pd.created_at, "%m") = "'.$mes.'"
            or DATE_FORMAT(pd.updated_at, "%m") = "'.$mes.'")
            ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('pbt.id_product = sys_products.id_product')
                    ->orWhereRaw('pp.id_product = sys_products.id_product')
                    ->orWhereRaw('pct.id_product = sys_products.id_product');
            })
            ->whereIn('production_status', [2,3]);
        }
        else{
            $unidades = $unidades->whereRaw('(DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'" or DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'")')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product');
            });
        }
        
        $unidades = $unidades->get()->toArray();

        $count_0190 = 0;
        foreach($unidades as $index => $data){
            $block_0++;
            $count_0190++;
            $unit_desc = $this->unitDesc($data['unit']);
            $text .= '|0190|'.$data['unit'].'|'.$unit_desc.'|'.PHP_EOL;
        }

        $products = Products::selectRaw('DISTINCT(product_name) as name, product_unit, product_sku, product_ncm, product_cest')
        ->leftJoin('sys_purchase_invoice_products as pip', 'sys_products.id_product', '=', 'pip.id_product')
        ->leftJoin('sys_purchase_invoice as pi', 'pip.id_purchase_invoice', '=', 'pi.id_purchase_invoice')
        ->leftJoin('sys_sale_products as sp', 'sys_products.id_product', '=', 'sp.id_product')
        ->leftJoin('sys_sale_invoice as si', 'sp.id_sale', '=', 'si.id_sale');

        if($gen_k){
            $products = $products->leftJoin('sys_product_batches as pbt', 'pbt.id_product', '=', 'sys_products.id_product')
            ->leftJoin('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
            ->leftJoin('sys_productions as pd', 'pp.id_production', '=', 'pd.id_production')
            ->leftJoin('sys_production_compositions as pct', 'pp.id_production_product', '=', 'pct.id_production_product')
            ->whereRaw('
            (DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'" 
            or DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"
            or DATE_FORMAT(pd.created_at, "%m") = "'.$mes.'"
            or DATE_FORMAT(pp.updated_at, "%m") = "'.$mes.'")
            ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('pbt.id_product = sys_products.id_product')
                    ->orWhereRaw('pp.id_product = sys_products.id_product')
                    ->orWhereRaw('pct.id_product = sys_products.id_product');
            })
            ->whereIn('production_status', [2,3]);
        }
        else{
            $products = $products->whereRaw('(DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'" or DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'")')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product');
            });
        }

        $products = $products->get()->toArray();

        $count_0200 = 0;
        
        foreach($products as $index => $data){
            $block_0++;
            $count_0200++;
            if(strlen($data['product_ncm']) != 8)
                $erros .= 'O tamanho do codigo ncm deve ser igual que 8, codigo do produto: '.$data['product_sku'].PHP_EOL;

            if(strlen($data['product_cest']) != 7)
                $erros .= 'O tamanho do codigo ncm deve ser igual que 7, codigo do produto: '.$data['product_sku'].PHP_EOL;

            if(strlen($data['product_sku']) > 60)
                $erros .= 'O tamanho do codigo sku deve ser menor que 61, codigo do produto: '.$data['product_sku'].PHP_EOL;

            $text .= '|0200|'.$data['product_sku'].'|'.$data['name'].'|||'.$data['product_unit'].'|00|'.$data['product_ncm'].'|||||'.$data['product_cest'].'|'.PHP_EOL;
        }

        $natures = $this->getNature($mes);
        $array_natures = [];
        $count_0400 = 0;

        foreach($natures as $index => $data){
            $block_0++;
            $count_0400++;
            $code = substr(md5($data['nature']), 0, 10);
            $nature = $this->tirarAcentos(strtoupper(str_replace(' ', '_', $data['nature'])));
            $text .= '|0400|'.$code.'|'.$data['nature'].'|'.PHP_EOL;

            $array_natures[$nature] = $code;
        }

        $text .= '|0990|'.($block_0+1).'|'.PHP_EOL
        .'|B001|1|'.PHP_EOL
        .'|B990|2|'.PHP_EOL
        .'|C001|0|'.PHP_EOL;

        $block_c = 2;

        $SaleInvoice = SaleInvoice::selectRaw('sys_sale_invoice.*, s.*, client_cnpj, (sum(sale_product_sale_price * sale_product_quantity)+sale_delivery_price+(if(sale_invoice_expenses is null, 0, sale_invoice_expenses))) as total')
        ->selectRaw('sum(sale_product_icms) as total_icms')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->leftJoin('sys_sale_products as sp', 's.id_sale', '=', 'sp.id_sale')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"')
        ->groupBy('s.id_sale', 'sys_sale_invoice.id_sale_invoice')
        ->get()->toArray();

        $count_C100 = 0;
        $count_C170 = 0;
        $count_C190 = 0;
        
        foreach($SaleInvoice as $index => $data){
            $block_c++;
            $count_C100++;
            $count_C190++;
            
            $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);
            $metodo = ($data['sale_payment_terms'] == '' || $data['sale_payment_terms'] == null ? 0 : 1);

            $acess_key = substr($data['sale_invoice_access_key'],0,44);

            if(strlen($data['sale_invoice_access_key']) < 44)
                $erros .= 'tamanho da chave da nota fiscal de venda deve ser igual a 44, numero da NF: '.$data['sale_invoice_number'];

            $text .= '|C100|1|0|parc-'.$cnpj.'|55|00|'.$data['sale_invoice_serie'].'|'.$data['sale_invoice_number'].'|'.$acess_key.'|'.date('dmY', strtotime($data['sale_invoice_auth_date'])).'||'.number_format($data['total'], 2,',','').'|'.$metodo.'||||1|'.number_format($data['sale_delivery_price'], 2, ',', '').'||'.number_format($data['sale_invoice_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = $this->tirarAcentos(strtoupper(str_replace(' ', '_', $data['sale_invoice_nature'])));
            
            $nf_products = Sales::selectRaw('sp.*, product_sku, product_unit,product_name')
            ->leftJoin('sys_sale_products as sp', 'sys_sales.id_sale', '=', 'sp.id_sale')
            ->leftJoin('sys_products as p', 'sp.id_product', '=', 'p.id_product')
            ->where('sys_sales.id_sale', $data['id_sale'])
            ->orderBy('sp.id_sale_product', 'asc')
            ->get()->toArray();

            foreach($nf_products as $i => $val){
                $block_c++;
                $count_C170++;

                // $cst = strlen($val['sale_product_cst']) == 2 ? '0'.$val['sale_product_cst'] : $val['sale_product_cst'];
                $cst = str_pad($val['sale_product_cst'] , 3 , '0' , STR_PAD_LEFT);

                if(strlen($val['sale_product_cfop']) != 4)
                    $erros .= 'O tamanho do cfop deve ser igual a 4, codigo do produto: '.$val['product_sku'].PHP_EOL;

                $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['sale_product_quantity'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['sale_product_sale_price'] * $val['sale_product_quantity'], 2,',','').'||0|'.$cst.'|'.$val['sale_product_cfop'].'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                $cfop = $val['sale_product_cfop'];
            }

            $text .= '|C190|000|'.$cfop.'||'.round($data['total'], 2).'|'.round($data['total'], 2).'|'.round($data['total_icms'], 2).'|0|0|0|0||'.PHP_EOL;
            $block_c++;
        }

        $PurchaseInvoice = PurchaseInvoice::selectRaw('sys_purchase_invoice.*, provider_cnpj, pb.purchase_budget_paymentterm')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_purchase_invoice.id_provider')
        //->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
        ->join('sys_purchase_orders as po', 'sys_purchase_invoice.id_purchase_order', '=', 'po.id_purchase_order')
        ->join('sys_purchase_budgets as pb', 'po.id_purchase_budget', '=', 'pb.id_purchase_budget')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"')
        ->get()->toArray();
        
        foreach($PurchaseInvoice as $index => $data){
            $block_c++;
            $count_C100++;
            $count_C190++;
            $cnpj = $this->limpaCPF_CNPJ($data['provider_cnpj']);
            $metodo = ($data['purchase_budget_paymentterm'] == '' || $data['purchase_budget_paymentterm'] == null ? 0 : 1);

            $acess_key = substr($data['purchase_invoice_access_key'],0,44);

            if(strlen($data['purchase_invoice_access_key']) < 44)
                $erros .= 'tamanho da chave da nota fiscal de compra deve ser igual a 44, numero da NF: '.$data['purchase_invoice_number'];

            $text .= '|C100|0|1|parc-'.$cnpj.'|55|00|'.$data['purchase_invoice_serie'].'|'.$data['purchase_invoice_number'].'|'.$acess_key.'|'.date('dmY', strtotime($data['purchase_invoice_emission_date'])).'|'.date('dmY', strtotime($data['purchase_invoice_exit_date'])).'|'.number_format($data['purchase_invoice_total'], 2,',','').'|'.$metodo.'||||1|'.number_format($data['purchase_invoice_shipping_price'], 2, ',', '').'||'.number_format($data['purchase_invoice_expenses'], 2, ',', '').'|0|0|0|0||||||'.PHP_EOL;

            $nature = $this->tirarAcentos(strtoupper(str_replace(' ', '_', $data['purchase_invoice_nature'])));

            $nf_products = PurchaseInvoice::selectRaw('pip.*, product_sku, product_unit')
            ->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            ->where('sys_purchase_invoice.id_purchase_invoice', $data['id_purchase_invoice'])
            ->orderBy('pip.id_purchase_invoice_product', 'asc')
            ->get()->toArray();
            
            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    $block_c++;
                    $count_C170++;

                    // $cst = strlen($val['purchase_invoice_product_cst']) == 2 ? '0'.$val['purchase_invoice_product_cst'] : $val['purchase_invoice_product_cst'];
                    $cst = str_pad($val['purchase_invoice_product_cst'] , 3 , '0' , STR_PAD_LEFT);

                    if(strlen($val['purchase_invoice_product_cfop']) != 4)
                        $erros .= 'O tamanho do cfop deve ser igual a 4, codigo do produto: '.$val['product_sku'].PHP_EOL;

                    $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['purchase_invoice_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['purchase_invoice_product_total'], 2,',','').'||0|'.$cst.'|'.$val['purchase_invoice_product_cfop'].'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                    $cfop = $val['purchase_invoice_product_cfop'];
                }
                
            }

            $text .= '|C190|000|'.$cfop.'||'.number_format($data['purchase_invoice_total'], 2,',','').'|'.number_format($data['purchase_invoice_total'], 2,',','').'|'.number_format($data['purchase_invoice_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
            $block_c++;
        }
        // Pega notas avulsas
        $SingleInvoices = InvoiceSingle::selectRaw('sys_invoice_single.*, client_cnpj')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_invoice_single.id_client')
        //->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"')
        ->get()->toArray();

        foreach($SingleInvoices as $index => $data){
            $block_c++;
            $count_C100++;
            $count_C190++;
            $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);
            // $metodo = ($data['purchase_budget_paymentterm'] == '' || $data['purchase_budget_paymentterm'] == null ? 0 : 1);
            $acess_key = substr($data['invoice_single_access_key'],0,44);

            if(strlen($data['invoice_single_access_key']) < 44)
                $erros .= 'tamanho da chave da nota fiscal unica deve ser igual a 44, numero da NF: '.$data['invoice_single_number'];

            $text .= '|C100|0|1|parc-'.$cnpj.'|55|00|'.$data['invoice_single_serie'].'|'.$data['invoice_single_number'].'|'.$acess_key.'|'.date('dmY', strtotime($data['invoice_single_auth_date'])).'|'.date('dmY', strtotime($data['created_at'])).'|'.number_format($data['invoice_single_total'], 2,',','').'|0||||1|'.number_format($data['invoice_single_shipping_price'], 2,',','').'||'.number_format($data['invoice_single_expenses'], 2,',','').'|0|0|0|0||||||'.PHP_EOL;

            $nature = strtoupper($this->tirarAcentos(str_replace(' ', '_', $data['invoice_single_nature'])));

            $nf_products = InvoiceSingle::selectRaw('pip.*, p.product_sku,p.product_name, p.product_unit')
            ->join('sys_invoice_single_products as pip', 'sys_invoice_single.id_invoice_single', '=', 'pip.id_invoice_single')
            ->leftJoin('sys_products as p', 'pip.id_product', '=', 'p.id_product')
            // ->where('sys_invoice_single.invoice_single_auth_date', $data['invoice_single_auth_date'])
            ->orderBy('pip.id_invoice_single_product', 'asc')
            ->get()->toArray();
            if(count($nf_products) > 0){
                foreach($nf_products as $i => $val){
                    $block_c++;
                    $count_C170++;

                    // $cst = strlen($val['invoice_single_product_cst']) == 2 ? '0'.$val['invoice_single_product_cst'] : $val['invoice_single_product_cst'];
                    $cst = str_pad($val['invoice_single_product_cst'] , 3 , '0' , STR_PAD_LEFT);
                    
                    if(strlen($val['invoice_single_product_cfop']) != 4)
                        $erros .= 'O tamanho do cfop deve ser igual a 4, codigo do produto: '.$val['product_sku'].PHP_EOL;

                    $text .= '|C170|'.($i+1).'|'.$val['product_sku'].'|'.$val['product_sku'].' - ' .$val['product_name'].'|'.number_format($val['invoice_single_product_qty'],2,',','').'|'.$val['product_unit'].'|'.number_format($val['invoice_single_product_total'], 2,',','').'||0|'.$cst.'|'.$val['invoice_single_product_cfop'].'|'.$array_natures[$nature].'|||||||||||||||||||||||||||'.PHP_EOL;
                    $cfop = $val['invoice_single_product_cfop'];
                }
                
            }

            $text .= '|C190|000|'.$cfop.'||'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_total'], 2,',','').'|'.number_format($data['invoice_single_val_icms'], 2,',','').'|0|0|0|0||'.PHP_EOL;
            $block_c++;
        }

        $block_d = 2;
        $text .= '|C990|'.$block_c.'|'.PHP_EOL
        .'|D001|1|'.PHP_EOL;

        // REVER COM FELIPE
        // $block_d = 2;

        // foreach($SaleInvoice as $index => $data){
        //     $block_d++;
        //     $cnpj = $this->limpaCPF_CNPJ($data['client_cnpj']);
        //     $metodo = ($data['sale_payment_terms'] == '' || $data['sale_payment_terms'] == null ? 0 : 1);

        //     $text .= '|D100|1|0|parc-'.$cnpj.'||||||||||||||||||||||';

        //     $text .= '|D190|000|'.$cfop.'||'.round($data['total'], 2).'|'.round($data['total'], 2).'|'.round($data['total_icms'], 2).'|0|0|0|0||';
        //     $block_d++;
        // }

        // foreach($PurchaseInvoice as $index => $data){
        //     $block_d++;
        //     $cnpj = $this->limpaCPF_CNPJ($data['provider_cnpj']);
        //     $metodo = ($data['purchase_budget_paymentterm'] == '' || $data['purchase_budget_paymentterm'] == null ? 0 : 1);

        //     $text .= '|D100|0|1|parc-'.$cnpj.'|55|00|'.$data['purchase_invoice_serie'].'|'.$data['purchase_invoice_number'].'|'.$data['purchase_invoice_access_key'].'|'.$data['purchase_invoice_emission_date'].'||'.round($data['purchase_invoice_total'], 2).'|'.$metodo.'||||1|'.$data['purchase_invoice_shipping_price'].'||'.$data['purchase_invoice_expenses'].'|0|0|0|0||||||';

        //     $text .= '|D190|000|'.$cfop.'||'.round($data['purchase_invoice_total'], 2).'|'.round($data['purchase_invoice_total'], 2).'|'.round($data['purchase_invoice_val_icms'], 2).'|0|0|0|0||';
        //     $block_d++;
        // }

        // REVER COM FELIPE (RELACIONADO AO E110 E E116)
        $text .= '|D990|'.$block_d.'|'.PHP_EOL
        .'|E001|0|'.PHP_EOL
        .'|E100|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL
        .'|E110|0|0|0|0|0|0|0|0|0|0|0|0|0|0|'.PHP_EOL
        // .'|E116|0|0|0|0|0|0|0|0|'.$mes_ano.'|'.PHP_EOL
        .'|E990|4|'.PHP_EOL // se descomentar a E116 tem que voltar para 5
        .'|G001|1|'.PHP_EOL
        .'|G990|2|'.PHP_EOL
        .'|H001|1|'.PHP_EOL
        .'|H990|2|'.PHP_EOL;

        // fazer o K
        $block_k = 2;
        $count_K100 = 1;
        $count_K200 = 0;
        $count_K230 = 0;
        $count_K235 = 0;

        
        if($gen_k){
            $text .= '|K001|0|'.PHP_EOL;
            $block_k++;
            $text .= '|K100|'.$data_inicial.'|'.$data_final.'|'.PHP_EOL;

            $products_stock = Products::selectRaw('product_sku, product_batch_act_qty, DATE_FORMAT(pb.updated_at, "%d%m%Y") as date')
                            ->join('sys_product_batches as pb', 'sys_products.id_product', '=', 'pb.id_product')
                            ->where('product_batch_act_qty', '>', 0)
                            ->whereNotNull('pb.updated_at')
                            ->whereNull('pb.deleted_at')
                            ->get()->toArray();
            
            foreach($products_stock as $index => $data){
                $block_k++;
                $count_K200++;

                $text .= '|K200|'.$data['date'].'|'.$data['product_sku'].'|'.number_format($data['product_batch_act_qty'], 3,',', '').'|0||'.PHP_EOL;
            }

            $products_production = Products::selectRaw('id_production_product, product_sku, production_product_status as status, production_number, DATE_FORMAT(pdt.created_at, "%d%m%Y") as created, DATE_FORMAT(pp.updated_at, "%d%m%Y") as finalize, production_product_qty')
                                    ->join('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
                                    ->join('sys_productions as pdt', 'pdt.id_production', '=', 'pp.id_production')
                                    ->whereRaw('(DATE_FORMAT(pdt.created_at, "%m") = "'.$mes.'" or DATE_FORMAT(pp.updated_at, "%m") = "'.$mes.'")')
                                    ->whereIn('production_status', [2,3])
                                    ->where('production_product_qty', '>', 0)
                                    ->get()->toArray();

            foreach($products_production as $index => $data){
                $block_k++;
                $count_K230++;

                if(strlen($data['production_number']) > 30)
                    $erros .= 'O codigo de produção do produto não pode ter mais que 30 caracteres, produto: '.$data['product_sku'];

                $text .= '|K230|'.date('dmY', strtotime($data['created'])).'|'.($data['status'] == 3 ? $data['finalize'] : "").'|'.$data['production_number'].'|'.$data['product_sku'].'|'.($data['status'] == 3 ? number_format($data['production_product_qty'], 6, ',', '') : 0).'|'.PHP_EOL;
                
                $products_composition = ProductionComposition::selectRaw('product_sku, production_composition_approved_qty as qty, DATE_FORMAT(sys_production_compositions.updated_at, "%d%m%Y") as finalize')
                ->leftJoin('sys_products as p', 'sys_production_compositions.id_product', '=', 'p.id_product')
                ->where('id_production_product', $data['id_production_product'])->get()->toArray();

                foreach($products_composition as $i => $val){
                    $block_k++;
                    $count_K235++;

                    $text .= '|K235|'.$val['finalize'].'|'.$val['product_sku'].'|'.($val['qty'] == '' || $val['qty'] == null ? 0 : number_format($val['qty'], 6, ',', '')).'||'.PHP_EOL;
                }
            }
        }
        else
            $text .= '|K001|1|'.PHP_EOL;

        $text .= '|K990|'.$block_k.'|'.PHP_EOL;

        $block_9 = 39;

        $total_linhas = $block_0+$block_c+$block_k+$block_d+14;

        if($gen_k)
            $block_9 += 4;

        $total_linhas += $block_9;

        $text .=
        '|1001|0|'.PHP_EOL
        .'|1010|N|N|N|N|N|N|N|N|N|N|N|N|N|'.PHP_EOL
        .'|1990|3|'.PHP_EOL
        .'|9001|0|'.PHP_EOL
        .'|9900|0000|1|'.PHP_EOL
        .'|9900|0001|1|'.PHP_EOL
        .'|9900|0005|1|'.PHP_EOL
        .'|9900|0100|1|'.PHP_EOL
        .'|9900|0150|'.$count_0150.'|'.PHP_EOL
        .'|9900|0190|'.$count_0190.'|'.PHP_EOL
        .'|9900|0200|'.$count_0200.'|'.PHP_EOL
        .'|9900|0400|'.$count_0400.'|'.PHP_EOL
        .'|9900|0990|1|'.PHP_EOL
        .'|9900|B001|1|'.PHP_EOL
        .'|9900|B990|1|'.PHP_EOL
        .'|9900|C001|1|'.PHP_EOL
        .'|9900|C100|'.$count_C100.'|'.PHP_EOL
        .'|9900|C170|'.$count_C170.'|'.PHP_EOL
        .'|9900|C190|'.$count_C190.'|'.PHP_EOL
        .'|9900|C990|1|'.PHP_EOL
        .'|9900|D001|1|'.PHP_EOL
        .'|9900|D990|1|'.PHP_EOL
        .'|9900|E001|1|'.PHP_EOL
        .'|9900|E100|1|'.PHP_EOL
        .'|9900|E110|1|'.PHP_EOL
        .'|9900|E116|0|'.PHP_EOL
        .'|9900|E990|1|'.PHP_EOL
        .'|9900|G001|1|'.PHP_EOL
        .'|9900|G990|1|'.PHP_EOL
        .'|9900|H001|1|'.PHP_EOL
        .'|9900|H990|1|'.PHP_EOL
        .'|9900|K001|1|'.PHP_EOL;

        if($gen_k){
            $text .= '|9900|K100|'.$count_K100.'|'.PHP_EOL
            .'|9900|K200|'.$count_K200.'|'.PHP_EOL
            .'|9900|K230|'.$count_K230.'|'.PHP_EOL
            .'|9900|K235|'.$count_K235.'|'.PHP_EOL;
        }

        $text .= '|9900|K990|1|'.PHP_EOL
        .'|9900|1001|1|'.PHP_EOL
        .'|9900|1010|1|'.PHP_EOL
        .'|9900|1990|1|'.PHP_EOL
        .'|9900|9001|1|'.PHP_EOL
        .'|9900|9990|1|'.PHP_EOL
        .'|9900|9999|1|'.PHP_EOL
        .'|9900|9900|'.($block_9-3).'|'.PHP_EOL
        .'|9990|'.$block_9.'|'.PHP_EOL
        .'|9999|'.$total_linhas.'|';

        if($erros != ''){
            $txt_name = 'erros_sped_'.$data_inicial.'.txt';
            File::put(public_path('/uploads/speds/'.$txt_name), $erros);

            return ['txt_name' => $txt_name, 'text' => $erros];
        }

        $txt_name = 'sped_'.$data_inicial.'.txt';
        File::put(public_path('/uploads/speds/'.$txt_name), $text);

        return ['txt_name' => $txt_name, 'text' => $text];
    }

    private function getNature($mes){
        $saleInvoice = SaleInvoice::selectRaw('distinct(sale_invoice_nature) as nature')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"')->get()->toArray();

        $PurchaseInvoice = PurchaseInvoice::selectRaw('distinct(purchase_invoice_nature) as nature')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"')->get()->toArray();

        $data = array_merge($saleInvoice, $PurchaseInvoice);
        
        return array_map("unserialize", array_unique(array_map("serialize", $data)));
    }

    private function participants($mes){
        // pegar todos os clientes
        $clientes_venda = SaleInvoice::selectRaw('c.client_corporate_name as name, client_ie as ie, client_cnpj as cnpj')
        ->selectRaw('client_address_street as street, client_address_number as number, client_address_district as district')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');

        // pegar todas as transportadoras relacionadas a venda
        $transportadora_venda = SaleInvoice::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_shippings as sh', 's.id_shipping', '=', 'sh.id_shipping')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->whereRaw('client_cnpj != shipping_cnpj')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');

        $fornecedor_compra = PurchaseInvoice::selectRaw('provider_corporate_name as name, provider_ie as ie, provider_cnpj as cnpj')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_purchase_invoice.id_provider', '=', 'p.id_provider')
        ->whereNotIn('p.provider_cnpj', function($query) use ($mes){
            $query->select('c.client_cnpj')
            ->from('sys_sale_invoice')
            ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
            ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
            ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');
        })
        ->whereNotIn('p.provider_cnpj', function($query) use ($mes){
            $query->select('shipping_cnpj')
            ->from('sys_sale_invoice')
            ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
            ->join('sys_shippings as sh', 's.id_shipping', '=', 'sh.id_shipping')
            ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');
        })
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"');   

        $transportadora_compra = PurchaseInvoice::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_purchase_invoice.id_shipping', '=', 'sh.id_shipping')
        ->join('sys_providers as p', 'sys_purchase_invoice.id_provider', '=', 'p.id_provider')
        ->whereNotIn('sh.shipping_cnpj', function($query) use ($mes){
            $query->select('c.client_cnpj')
            ->from('sys_sale_invoice')
            ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
            ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
            ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');
        })
        ->whereNotIn('sh.shipping_cnpj', function($query) use ($mes){
            $query->select('shipping_cnpj')
            ->from('sys_sale_invoice')
            ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
            ->join('sys_shippings as sh', 's.id_shipping', '=', 'sh.id_shipping')
            ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');
        })
        ->whereRaw('shipping_cnpj != provider_cnpj')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"');  

        $data = $clientes_venda->union($transportadora_venda)->union($fornecedor_compra)->union($transportadora_compra)->get()->toArray();
        
        return $data;
    }

    private function unitDesc($unit){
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

    public function limpaCPF_CNPJ($valor){
        $valor = trim($valor);
        $valor = str_replace(".", "", $valor);
        $valor = str_replace(",", "", $valor);
        $valor = str_replace("-", "", $valor);
        $valor = str_replace("/", "", $valor);
        return $valor;
    }

    public function tirarAcentos($string){
        $return = preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/"),explode(" ","a A e E i I o O u U n N"),$string);

        return str_replace("Ç", "C", str_replace("ç", "C", $return));
    }
}