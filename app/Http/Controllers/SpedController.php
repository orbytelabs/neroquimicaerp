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
use File;
use Response;

// os blocos que tiverem muitos dados foram divididos em controllers para ficar mais facil a manutenção.
use App\Http\Controllers\BlocosSped\Bloco_0;
use App\Http\Controllers\BlocosSped\Bloco_C;
use App\Http\Controllers\BlocosSped\Bloco_D;
use App\Http\Controllers\BlocosSped\Bloco_E;
use App\Http\Controllers\BlocosSped\Bloco_K;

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
    }

    public function create(){
        return view('sped.create');
    }

    public function generateSped(Request $request){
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
        $participants = $this->participants($mes);
        $unidades = $this->generateUnits($gen_k, $mes);
        $products = $this->generateProducts($gen_k, $mes);
        $SaleInvoice = $this->saleInvoices($mes);
        $PurchaseInvoice = $this->purchaseInvoices($mes);
        $SingleInvoices = $this->singleInvoices($mes);
        $ImportInvoices = $this->importInvoices($mes);
        $serviceInvoices = $this->serviceInvoices($mes);
        $cteInvoice = $this->cteInvoice($mes);

        $sped = '';

        // iniciando sped.
        $sped = $this->bloco_0->montarBloco($sped, $input, $participants, $unidades, $products);
        $sped = $this->B_B($sped);
        $sped = $this->bloco_C->montarBloco($sped, $input, $SaleInvoice, $PurchaseInvoice, $SingleInvoices, $ImportInvoices, $serviceInvoices, $this->bloco_0->array_natures);
        $sped = $this->bloco_D->montarBloco($sped, $input, $cteInvoice);
        $sped = $this->bloco_E->montarBloco($sped, $input, $data_inicial, $data_final);
        $sped = $this->B_G($sped);
        $sped = $this->B_H($sped);
        $sped = $this->bloco_K->montarBloco($sped, $input, $gen_k, $mes, $data_inicial, $data_final);
        $sped = $this->B_1($sped);
        $sped = $this->bloco_9->montarBloco($sped, $gen_k, $this->bloco_0, $this->bloco_C, $this->bloco_D, $this->bloco_E, $this->bloco_K);
        
        $txt_name = 'sped_'.$data_inicial.'.txt';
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

    public function B_1($sped){
        $sped .= '|1001|0|'.PHP_EOL
                .'|1010|N|N|N|N|N|N|N|N|N|N|N|N|N|'.PHP_EOL
                .'|1990|3|'.PHP_EOL;

        return $sped;
    }

    private function saleInvoices($mes){
        $SaleInvoice = SaleInvoice::selectRaw('sys_sale_invoice.*, s.*, client_cnpj, (sum(sale_product_sale_price * sale_product_quantity)+sale_delivery_price+(if(sale_invoice_expenses is null, 0, sale_invoice_expenses))) as total')
        ->selectRaw('sum(sale_product_icms) as total_icms')
        ->join('sys_sales as s', 'sys_sale_invoice.id_sale', '=', 's.id_sale')
        ->join('sys_clients as c', 's.id_client', '=', 'c.id_client')
        ->leftJoin('sys_sale_products as sp', 's.id_sale', '=', 'sp.id_sale')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"')
        ->groupBy('s.id_sale', 'sys_sale_invoice.id_sale_invoice')
        ->get()->toArray();

        return $SaleInvoice;
    }

    private function purchaseInvoices($mes){
        $PurchaseInvoice = PurchaseInvoice::selectRaw('sys_purchase_invoice.*, provider_cnpj, pb.purchase_budget_paymentterm')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_purchase_invoice.id_provider')
        //->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
        ->join('sys_purchase_orders as po', 'sys_purchase_invoice.id_purchase_order', '=', 'po.id_purchase_order')
        ->join('sys_purchase_budgets as pb', 'po.id_purchase_budget', '=', 'pb.id_purchase_budget')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"')
        ->get()->toArray();

        return $PurchaseInvoice;
    }

    private function singleInvoices($mes){
        // Pega notas avulsas
        $SingleInvoices = InvoiceSingle::selectRaw('sys_invoice_single.*, client_cnpj')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_invoice_single.id_client')
        //->join('sys_purchase_invoice_products as pip', 'sys_purchase_invoice.id_purchase_invoice', '=', 'pip.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"')
        ->get()->toArray();

        return $SingleInvoices;
    }

    private function importInvoices($mes){
        // Pega notas de importação
        $importationInvoices = InvoiceImportation::selectRaw('sys_invoice_importation.*, client_cnpj')
        ->join('sys_clients as c', 'c.id_client', '=', 'sys_invoice_importation.id_client')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m") = "'.$mes.'"')
        ->get()->toArray();

        return $importationInvoices;
    }

    private function serviceInvoices($mes){
        // Pega notas de importação
        $serviceInvoices = InvoiceService::selectRaw('sys_invoice_service.*, provider_cnpj')
        ->join('sys_providers as p', 'p.id_provider', '=', 'sys_invoice_service.id_provider')
        ->whereRaw('DATE_FORMAT(sys_invoice_service.created_at, "%m") = "'.$mes.'"')
        ->get()->toArray();

        return $serviceInvoices;
    }

    private function cteInvoice($mes){
        $cteInvoices = CteInvoice::selectRaw('sys_cte_invoice.*, provider_cnpj, purchase_invoice_type_shipping')
        ->join('sys_purchase_invoice as pi', 'pi.id_purchase_invoice', 'sys_cte_invoice.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(sys_cte_invoice.created_at, "%m") = "'.$mes.'"')
        ->get()->toArray();
    }

    private function generateUnits($gen_k, $mes){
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
        
        return $unidades->get()->toArray();
    }

    private function generateProducts($gen_k, $mes){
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
    }

    private function getNature($mes){
        $saleInvoice = SaleInvoice::selectRaw('distinct(UPPER(sale_invoice_nature)) as nature')
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"')->get()->toArray();

        $PurchaseInvoice = PurchaseInvoice::selectRaw('distinct(UPPER(purchase_invoice_nature)) as nature')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"')->get()->toArray();

        $SingleInvoice = InvoiceSingle::selectRaw('distinct(UPPER(invoice_single_nature)) as nature')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"')->get()->toArray();

        
        $data = array_merge($saleInvoice, $PurchaseInvoice, $SingleInvoice);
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
        ->whereRaw('DATE_FORMAT(sale_invoice_auth_date, "%m") = "'.$mes.'"');

        $fornecedor_compra = PurchaseInvoice::selectRaw('provider_corporate_name as name, provider_ie as ie, provider_cnpj as cnpj')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_purchase_invoice.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"');   

        $transportadora_compra = PurchaseInvoice::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_purchase_invoice.id_shipping', '=', 'sh.id_shipping')
        ->join('sys_cte_invoice as ct', 'sys_purchase_invoice.id_purchase_invoice', '=', 'ct.id_purchase_invoice')
        ->whereRaw('DATE_FORMAT(purchase_invoice_emission_date, "%m") = "'.$mes.'"');  

        $fornecedor_importation = InvoiceImportation::selectRaw('provider_corporate_name as name, provider_ie as ie, provider_cnpj as cnpj')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_invoice_importation.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m") = "'.$mes.'"');   

        $transportadora_importation = InvoiceImportation::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_invoice_importation.id_shipping', '=', 'sh.id_shipping')
        ->whereRaw('DATE_FORMAT(invoice_importation_auth_date, "%m") = "'.$mes.'"');  

        $fornecedor_service = InvoiceService::selectRaw('provider_corporate_name as name, provider_ie as ie, provider_cnpj as cnpj')
        ->selectRaw('provider_address_street as street, provider_address_number as number, provider_address_district as district')
        ->join('sys_providers as p', 'sys_invoice_service.id_provider', '=', 'p.id_provider')
        ->whereRaw('DATE_FORMAT(sys_invoice_service.created_at, "%m") = "'.$mes.'"');   

        $transportadora_service = InvoiceService::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_invoice_service.id_shipping', '=', 'sh.id_shipping')
        ->whereRaw('DATE_FORMAT(sys_invoice_service.created_at, "%m") = "'.$mes.'"');  

        $clientes_single = InvoiceSingle::selectRaw('c.client_corporate_name as name, client_ie as ie, client_cnpj as cnpj')
        ->selectRaw('client_address_street as street, client_address_number as number, client_address_district as district')
        ->join('sys_clients as c', 'sys_invoice_single.id_client', '=', 'c.id_client')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"');

        $transportadora_single = InvoiceSingle::selectRaw('shipping_corporate_name as name, shipping_ie as ie, shipping_cnpj as cnpj')
        ->selectRaw('shipping_address_street as street, shipping_address_number as number, shipping_address_district as district')
        ->join('sys_shippings as sh', 'sys_invoice_single.id_shipping', '=', 'sh.id_shipping')
        ->whereRaw('DATE_FORMAT(invoice_single_auth_date, "%m") = "'.$mes.'"');  

        $data = array_merge($clientes_venda, $transportadora_venda, $fornecedor_compra, 
        $transportadora_compra, $fornecedor_importation, $transportadora_importation, 
        $fornecedor_service, $transportadora_service, $clientes_single, $transportadora_single);

        return array_map("unserialize", array_unique(array_map("serialize", $data)));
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