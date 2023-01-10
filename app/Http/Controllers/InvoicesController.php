<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Cashbooks;
use App\Models\Billets;
use App\Models\Checks;
use App\Models\Sales;
use App\Models\PurchaseOrder;
use App\Models\CashbookRegisters;
use App\Models\BankAccountTransations;
use App\Models\SaleInvoice;
use App\Models\PurshaseInvoice;
use Auth;
use URL;
use DB;


class InvoicesController extends Controller
{
    // Classe construtora
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        return view("invoices.index"); // retornar para a index de invoices

    }

    public function nfeSale(){

        return view("invoices.sale_invoice"); // retornar para a index de invoices

    }

    public function nfeSingle(){

        return view("invoices.general_invoice"); // retornar para a index de invoices

    }

    public function nfeImportation(){

        return view("invoices.importation_invoice"); // retornar para a index de invoices

    }

    public function nfeDevolution(){

        return view("invoices.devolution_invoice"); // retornar para a index de invoices

    }

    public function list(Request $request){
        $salesInvoices = Sales::selectRaw('sys_sales.sale_code,
                                           si.sale_invoice_number,si.sale_invoice_nature,si.sale_invoice_type,si.sale_invoice_status,si.id_sale_invoice,si.sale_invoice_pdf,si.sale_invoice_xml,
                                           c.client_corporate_name,
                                           DATE_FORMAT(si.sale_invoice_auth_date, "%d/%m/%Y %H:%i") as DATE_FORMATED')
                                ->join('sys_sale_invoice as si','si.id_sale', '=', 'sys_sales.id_sale')
                                ->join('sys_clients as c','c.id_client', '=', 'sys_sales.id_client')
                                ->where('si.sale_invoice_pdf','<>', null)->get()->toArray();

        $purchaseInvoices = PurchaseOrder::selectRaw('sys_purchase_orders.id_purchase_order,
                                                      pi.id_purchase_invoice,pi.purchase_invoice_number,pi.purchase_invoice_nature,pi.created_at,pi.id_shipping,pi.id_provider,
                                                      p.provider_corporate_name,
                                                      DATE_FORMAT(pi.created_at, "%d/%m/%Y %H:%i") as DATE_FORMATED')
                                ->join('sys_purchase_invoice as pi','pi.id_purchase_order', '=', 'sys_purchase_orders.id_purchase_order')
                                ->join('sys_purchase_budgets as pb','pb.id_purchase_budget', '=', 'sys_purchase_orders.id_purchase_budget')
                                ->join('sys_providers as p','p.id_provider', '=', 'pb.id_provider')
                                ->where('sys_purchase_orders.id_status', 5)->get()->toArray();

        $invoices = array_merge($salesInvoices , $purchaseInvoices);
        $pre_data = $invoices;

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }
}
