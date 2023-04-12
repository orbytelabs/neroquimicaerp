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
use App\Models\InvoiceSingle;
use App\Models\InvoiceSingleProducts;
use App\Models\InvoiceImportation;
use App\Models\CteInvoice;
use App\Models\InvoiceServices;
use File;
use Response;
use Session;

// os blocos que tiverem muitos dados foram divididos em controllers para ficar mais facil a manutenção.
use App\Http\Controllers\BlocosSped\Bloco_0;
use App\Http\Controllers\BlocosSped\Bloco_C;
use App\Http\Controllers\BlocosSped\Bloco_D;
use App\Http\Controllers\BlocosSped\Bloco_E;
use App\Http\Controllers\BlocosSped\Bloco_K;
use App\Http\Controllers\BlocosSped\Bloco_9;

class SpedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->bloco_0 = new Bloco_0();
        $this->bloco_C = new Bloco_C();
        $this->bloco_D = new Bloco_D();
        $this->bloco_E = new Bloco_E();
        $this->bloco_K = new Bloco_K();
        $this->bloco_9 = new Bloco_9();
    }

    public function create(){
        return view('sped.create');
    }

    public function generateSped(Request $request){
        Session::put('erros', '');
        $input = $request->all();
        // verificando se é para gerar bloco K
        $gen_k = (isset($input['block_k']) && $input['block_k'] == 'on' ? true : false);

        // pegando datas necessarias
        $mes = date('m', strtotime($input['sped_reference_date'])); // Mês desejado
        $ano = date("Y"); // Ano atual
        $mes_ano = $mes.$ano;
        
        $ultimo_dia = date("t", mktime(0,0,0,$mes,'01',$ano));
        $data_final = $ultimo_dia.$mes.$ano;
        $data_inicial = '01'.$mes.$ano;

        // dados necessarios para os blocos
        $participants = $this->participants($mes_ano);
        $unidades = $this->generateUnits($gen_k, $mes_ano);
        $products = $this->generateProducts($gen_k, $mes_ano);
        $SaleInvoice = $this->saleInvoices($mes_ano);
        $PurchaseInvoice = $this->purchaseInvoices($mes_ano);
        $SingleInvoices = $this->singleInvoices($mes_ano);
        $ImportInvoices = $this->importInvoices($mes_ano);
        $serviceInvoices = $this->serviceInvoices($mes_ano);
        $cteInvoice = $this->cteInvoice($mes_ano);

        $sped = '';

        // iniciando sped.
        $sped = $this->bloco_0->montarBloco($sped, $input, $participants, $unidades, $products, $data_inicial, $data_final, $mes);
        $sped = $this->B_B($sped);
        $sped = $this->bloco_C->montarBloco($sped, $input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $serviceInvoices, Session::get('array_natures'));
        $sped = $this->bloco_D->montarBloco($sped, $input, $cteInvoice);
        $sped = $this->bloco_E->montarBloco($sped, $input, $data_inicial, $data_final);
        $sped = $this->B_G($sped);
        $sped = $this->B_H($sped);
        $sped = $this->bloco_K->montarBloco($sped, $input, $gen_k, $mes, $data_inicial, $data_final);
        $sped = $this->bloco_9->montarBloco($sped, $gen_k, $this->bloco_0, $this->bloco_C, $this->bloco_D, $this->bloco_E, $this->bloco_K);
        
        $txt_name = 'sped_'.$data_inicial.'.txt';

        $erros = Session::get('erros');
        // if($erros != ''){
        //     $txt_name = 'erros_sped_'.$data_inicial.'.txt';
        //     $sped = $erros;
        // }    
        
        File::put(public_path('/uploads/speds/'.$txt_name), $sped);

        return ['txt_name' => $txt_name, 'text' => $sped];
    }

    public function B_B($sped){
        $sped .= '|B001|1|'.PHP_EOL
                .'|B990|2|'.PHP_EOL;

        return $sped;
    }

    public function B_G($sped){
        $sped .= '|G001|1|'.PHP_EOL.
                '|G990|2|'.PHP_EOL;

        return $sped;
    }

    public function B_H($sped){
        $sped .= '|H001|1|'.PHP_EOL
                .'|H990|2|'.PHP_EOL;

        return $sped;
    }

    private function saleInvoices($mes){
        $SaleInvoice = SaleInvoice::selectRaw('sys_sale_invoice.*, s.*, client_cnpj, (sum(sale_product_sale_price * sale_product_quantity)+sale_delivery_price+(if(sale_invoice_expenses is null, 0, sale_invoice_expenses))) as total')
        ->selectRaw('sum(sale_product_icms) as total_icms')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->leftJoin('sys_sale_products as sp', 's.id_sale', '=', 'sp.id_sale')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'"')
        ->groupBy('s.id_sale', 'sys_sale_invoice.id_sale_invoice')
        ->get()->toArray();

        return $SaleInvoice;
    }

    private function purchaseInvoices($mes){
        $PurchaseInvoice = PurchaseInvoice::selectRaw('sys_purchase_invoice.*, provider_cnpj, pb.purchase_budget_paymentterm')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_purchase_invoice.id_provider')
        ->join('sys_purchase_orders as po', 'sys_purchase_invoice.id_purchase_order', '=', 'po.id_purchase_order')
        ->join('sys_purchase_invoice_products as pip', 'pip.id_purchase_invoice', '=', 'sys_purchase_invoice.id_purchase_invoice')
        ->join('sys_purchase_budgets as pb', 'po.id_purchase_budget', '=', 'pb.id_purchase_budget')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"')
        ->groupBy('sys_purchase_invoice.id_purchase_invoice')
        ->get()->toArray();

        return $PurchaseInvoice;
    }

    private function singleInvoices($mes){
        // Pega notas avulsas
        $SingleInvoices = InvoiceSingle::selectRaw('sys_invoice_single.*, client_cnpj')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_invoice_single.id_client')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m%Y") = "'.$mes.'"')
        ->get()->toArray();

        return $SingleInvoices;
    }

    private function importInvoices($mes){
        // Pega notas de importação
        $importationInvoices = InvoiceImportation::selectRaw('sys_invoice_importation.*, provider_cnpj as client_cnpj')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_invoice_importation.id_provider')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m%Y") = "'.$mes.'"')
        ->get()->toArray();

        return $importationInvoices;
    }

    private function serviceInvoices($mes){
        // Pega notas de importação
        $serviceInvoices = InvoiceServices::selectRaw('sys_invoice_service.*, provider_cnpj as client_cnpj')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_invoice_service.id_provider')
        ->whereRaw('DATE_FORMAT(sys_invoice_service.created_at, "%m%Y") = "'.$mes.'"')
        ->get()->toArray();

        return $serviceInvoices;
    }

    private function cteInvoice($mes){
        $cteInvoices = CteInvoice::selectRaw('sys_cte_invoice.*, provider_cnpj, purchase_invoice_type_shipping')
        ->join('sys_purchase_invoice as pi', 'pi.id_purchase_invoice', 'sys_cte_invoice.id_purchase_invoice')
        ->join('sys_providers as p', 'p.id_provider', '=', 'pi.id_provider')
        ->whereRaw('DATE_FORMAT(sys_cte_invoice.created_at, "%m%Y") = "'.$mes.'"')
        ->get()->toArray();

        return $cteInvoices;
    }

    private function generateUnits($gen_k, $mes){
        $unidades = Products::selectRaw('DISTINCT(product_unit) as unit')
        ->leftJoin('sys_purchase_invoice_products as pip', 'sys_products.id_product', '=', 'pip.id_product')
        ->leftJoin('sys_purchase_invoice as pi', 'pip.id_purchase_invoice', '=', 'pi.id_purchase_invoice')
        ->leftJoin('sys_sale_products as sp', 'sys_products.id_product', '=', 'sp.id_product')
        ->leftJoin('sys_sale_invoice as si', 'sp.id_sale', '=', 'si.id_sale')
        ->leftJoin('sys_invoice_single_products as isp', 'sys_products.id_product', '=', 'isp.id_product')
        ->leftJoin('sys_invoice_single as isg', 'isp.id_invoice_single', '=', 'isg.id_invoice_single')
        ->leftJoin('sys_invoice_importation_products as iip', 'sys_products.id_product', '=', 'iip.id_product')
        ->leftJoin('sys_invoice_importation as iit', 'iip.id_invoice_importation', '=', 'iit.id_invoice_importation')
        ->leftJoin('sys_invoice_service_products as ispt', 'sys_products.id_product', '=', 'ispt.id_product')
        ->leftJoin('sys_invoice_service as isv', 'ispt.id_invoice_service', '=', 'isv.id_invoice_service');

        if($gen_k){
            $unidades = $unidades->leftJoin('sys_product_batches as pbt', 'pbt.id_product', '=', 'sys_products.id_product')
            ->leftJoin('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
            ->leftJoin('sys_productions as pd', 'pp.id_production', '=', 'pd.id_production')
            ->leftJoin('sys_production_compositions as pct', 'pp.id_production_product', '=', 'pct.id_production_product')
            ->whereRaw('
            (DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'" 
            or DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(pd.created_at, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(iit.invoice_importation_auth_date, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(isv.created_at, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(isg.invoice_single_auth_date, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(pd.updated_at, "%m%Y") = "'.$mes.'")
            ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('pbt.id_product = sys_products.id_product')
                    ->orWhereRaw('pp.id_product = sys_products.id_product')
                    ->orWhereRaw('pct.id_product = sys_products.id_product')
                    ->orWhereRaw('isp.id_product = sys_products.id_product')
                    ->orWhereRaw('iip.id_product = sys_products.id_product')
                    ->orWhereRaw('ispt.id_product = sys_products.id_product');
            })
            ->whereIn('production_status', [2,3]);
        }
        else{
            $unidades = $unidades->whereRaw('
            (DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'" 
            or DATE_FORMAT(iit.invoice_importation_auth_date, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(isv.created_at, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(isg.invoice_single_auth_date, "%m%Y") = "'.$mes.'"
            or DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'")
            ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('isp.id_product = sys_products.id_product')
                    ->orWhereRaw('iip.id_product = sys_products.id_product')
                    ->orWhereRaw('ispt.id_product = sys_products.id_product');
            });
        }
        
        return $unidades->get()->toArray();
    }

    private function generateProducts($gen_k, $mes){
        $products = Products::selectRaw('DISTINCT(product_name) as name, sys_products.id_product, product_unit, product_sku, product_ncm, product_cest')
        ->leftJoin('sys_purchase_invoice_products as pip', 'sys_products.id_product', '=', 'pip.id_product')
        ->leftJoin('sys_purchase_invoice as pi', 'pip.id_purchase_invoice', '=', 'pi.id_purchase_invoice')
        ->leftJoin('sys_sale_products as sp', 'sys_products.id_product', '=', 'sp.id_product')
        ->leftJoin('sys_sale_invoice as si', 'sp.id_sale', '=', 'si.id_sale')
        ->leftJoin('sys_invoice_single_products as isp', 'sys_products.id_product', '=', 'isp.id_product')
        ->leftJoin('sys_invoice_single as isg', 'isp.id_invoice_single', '=', 'isg.id_invoice_single')
        ->leftJoin('sys_invoice_importation_products as iip', 'sys_products.id_product', '=', 'iip.id_product')
        ->leftJoin('sys_invoice_importation as iit', 'iip.id_invoice_importation', '=', 'iit.id_invoice_importation')
        ->leftJoin('sys_invoice_service_products as ispt', 'sys_products.id_product', '=', 'ispt.id_product')
        ->leftJoin('sys_invoice_service as isv', 'ispt.id_invoice_service', '=', 'isv.id_invoice_service');

        if($gen_k){
            $products = $products->leftJoin('sys_product_batches as pbt', 'pbt.id_product', '=', 'sys_products.id_product')
            ->leftJoin('sys_production_products as pp', 'sys_products.id_product', '=', 'pp.id_product')
            ->leftJoin('sys_productions as pd', 'pp.id_production', '=', 'pd.id_production')
            ->leftJoin('sys_production_compositions as pct', 'pp.id_production_product', '=', 'pct.id_production_product')
            ->whereRaw('
                (DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'" 
                or DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"
                or DATE_FORMAT(pd.created_at, "%m%Y") = "'.$mes.'"
                or DATE_FORMAT(iit.invoice_importation_auth_date, "%m%Y") = "'.$mes.'"
                or DATE_FORMAT(isv.created_at, "%m%Y") = "'.$mes.'"
                or DATE_FORMAT(isg.invoice_single_auth_date, "%m%Y") = "'.$mes.'"
                or pbt.deleted_at is null
                or pbt.created_at is not null
                or DATE_FORMAT(pp.updated_at, "%m%Y") = "'.$mes.'")            
            ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('pbt.id_product = sys_products.id_product')
                    ->orWhereRaw('pp.id_product = sys_products.id_product')
                    ->orWhereRaw('pct.id_product = sys_products.id_product')
                    ->orWhereRaw('isp.id_product = sys_products.id_product')
                    ->orWhereRaw('iip.id_product = sys_products.id_product')
                    ->orWhereRaw('ispt.id_product = sys_products.id_product')
                    ->orWhereNotIn('pbt.id_stock', [1,2,3])
                    ->orWhereIn('production_status', [2,3])
                    ->orWhere('product_batch_act_qty', '>', 0);
            });
        }
        else{
            $products = $products->whereRaw('(DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'" 
                    or DATE_FORMAT(iit.invoice_importation_auth_date, "%m%Y") = "'.$mes.'"
                    or DATE_FORMAT(isv.created_at, "%m%Y") = "'.$mes.'"
                    or DATE_FORMAT(isg.invoice_single_auth_date, "%m%Y") = "'.$mes.'"
                    or DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'")
                ')
            ->where(function($query){
                $query->whereRaw('pip.id_product = sys_products.id_product')
                    ->orWhereRaw('sp.id_product = sys_products.id_product')
                    ->orWhereRaw('isp.id_product = sys_products.id_product')
                    ->orWhereRaw('iip.id_product = sys_products.id_product')
                    ->orWhereRaw('ispt.id_product = sys_products.id_product');
            });
        }

        $products = $products
        ->whereNull('pip.deleted_at')
        ->WhereNull('sp.deleted_at')
        ->WhereNull('pbt.deleted_at')
        ->WhereNull('pp.deleted_at')
        ->WhereNull('pct.deleted_at')
        ->WhereNull('iip.deleted_at')
        ->WhereNull('ispt.deleted_at')
        ->get()->toArray();

        return $products;
    }

    private function getNature($mes){
        $saleInvoice = SaleInvoice::selectRaw('distinct(UPPER(sale_invoice_nature)) as nature')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $PurchaseInvoice = PurchaseInvoice::selectRaw('distinct(UPPER(purchase_invoice_nature)) as nature')
        ->join('sys_purchase_orders as po', 'sys_purchase_invoice.id_purchase_order', '=', 'po.id_purchase_order')
        ->join('sys_purchase_budgets as pb', 'po.id_purchase_budget', '=', 'pb.id_purchase_budget')
        ->join('sys_purchase_invoice_products as pip', 'pip.id_purchase_invoice', '=', 'sys_purchase_invoice.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $SingleInvoice = InvoiceSingle::selectRaw('distinct(UPPER(invoice_single_nature)) as nature')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $ImportInvoice = InvoiceImportation::selectRaw('distinct(UPPER(invoice_importation_nature)) as nature')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $data = array_merge($saleInvoice, $PurchaseInvoice, $SingleInvoice, $ImportInvoice);
        return array_map("unserialize", array_unique(array_map("serialize", $data)));
    }

    private function participants($mes){
        // pegar todos os clientes
        $clientes_venda = SaleInvoice::selectRaw('DISTINCT(client_cnpj) as cnpj, client_ibge as ibge, c.client_corporate_name as name, client_ie as ie')
        ->selectRaw('client_address_street as street, client_address_number as number, client_address_district as district')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $fornecedor_compra = PurchaseInvoice::selectRaw('DISTINCT(provider_cnpj) as cnpj, provider_ibge as ibge, provider_corporate_name as name, provider_ie as ie')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_purchase_invoice.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"')->get()->toArray();   

        $transportadora_compra = PurchaseInvoice::selectRaw('DISTINCT(shipping_cnpj) as cnpj, shipping_ibge as ibge, shipping_corporate_name as name, shipping_ie as ie')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_purchase_invoice.id_shipping', '=', 'sh.id_shipping')
        ->join('sys_cte_invoice as ct', 'sys_purchase_invoice.id_purchase_invoice', '=', 'ct.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m%Y") = "'.$mes.'"')->get()->toArray();  

        $fornecedor_importation = InvoiceImportation::selectRaw('DISTINCT(provider_cnpj) as cnpj, provider_ibge as ibge, provider_corporate_name as name, provider_ie as ie')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_invoice_importation.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();   

        $fornecedor_service = InvoiceServices::selectRaw('DISTINCT(provider_cnpj) as cnpj, provider_ibge as ibge, provider_corporate_name as name, provider_ie as ie')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_invoice_service.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(sys_invoice_service.created_at, "%m%Y") = "'.$mes.'"')->get()->toArray();   

        $clientes_single = InvoiceSingle::selectRaw('DISTINCT(client_cnpj) as cnpj, client_ibge as ibge, c.client_corporate_name as name, client_ie as ie')
        ->selectRaw('client_address_street as street, client_address_number as number, client_address_district as district')
        ->join('sys_clients as c', 'sys_invoice_single.id_client', '=', 'c.id_client')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m%Y") = "'.$mes.'"')->get()->toArray();

        $array = array_merge(
        $clientes_venda,
        $fornecedor_compra,
        $transportadora_compra,
        $fornecedor_importation,
        $fornecedor_service,
        $clientes_single);

        $cnpjs = array_column($array, "cnpj");
        $lastIndexes = array_flip($cnpjs);
        
        foreach ($array as $index => $article) {
            if ($lastIndexes[$article['cnpj']] !== $index) {
                unset($array[$index], $array[$lastIndexes[$article['cnpj']]]);
            }
        }

        return $array;
    }

    // public function limpaCPF_CNPJ($valor){
    //     $valor = trim($valor);
    //     $valor = str_replace(".", "", $valor);
    //     $valor = str_replace(",", "", $valor);
    //     $valor = str_replace("-", "", $valor);
    //     $valor = str_replace("/", "", $valor);
    //     return $valor;
    // }
}