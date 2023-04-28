<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailModels;
use App\Models\User;
use App\Models\Company;
use App\Models\Products;
use App\Models\Shippings;
use App\Models\Quotations;
use App\Models\QuotationProducts;
use App\Models\Providers;
use App\Models\Clients;
use App\Models\MailModelVariables;
use App\Http\Requests\StoreMailModel;
use App\Http\Requests\UpdateMailModel;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailModelsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)
        return view("mail_model.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = MailModels::selectRaw('*');

        $pre_data = $data->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $pre_data,
        ];

        return $table;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("mail_model.create");
    }

    public function store(StoreMailModel $request){
        $input = $request->all();

        
        try{
            $MailModel = MailModels::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
        }
        catch(Exception $e){
            return redirect(route("mail_model.create", $input));
        }
        

        return view("mail_model.create");
    }

    public function edit($model_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $MailModel = MailModels::find($model_id);

        return view("mail_model.edit", compact('MailModel'));
    }

    public function update(UpdateMailModel $request, $model_id){
        $input = $request->all();
        $MailModel = MailModels::find($model_id);
        
        try{
            $MailModel->update($input);
        }
        catch(Exception $e){
            return false;
        }
        

        return view("mail_model.edit", compact('MailModel'));
    }

    public static function sendEmail($sendTo,$user_id = null, $type, $data){
        $mailModel = MailModels::where('mail_model_type', $type)->first();
        $mail = MailModelsController::connectToSMTP();
        $User = User::find($user_id);
        $sendTo = $sendTo;

        if(!isset($data['quotation'])){
            $data['quotation'] = 9999999;
        }
        if(!isset($data['client'])){
            $data['client'] = 9999999;
        }
        if(!isset($data['provider'])){
            $data['provider'] = 9999999;
        }
        if(!isset($data['shipping'])){
            $data['shipping'] = 9999999;
        }
        $quotation = $data['quotation'];
        $client = $data['client'];
        $provider = $data['provider'];
        $shipping = $data['shipping'];

        //Subistitui variáveis de contexto
        $message = MailModelsController::findVar($mailModel->mail_model_body, $User, $quotation, $client, $provider, $shipping);
        $subject = $mailModel->mail_model_subject;

        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->addAddress($sendTo);
        $mail->send();

        /* try{
        } catch(Exception $e){
            dd($mail->ErrorInfo);
        }  */      
    }

    private function mount_body($mail_body){
        // Regex (leia o final para entender!):
        $regex = '/\<\*(.*?)\*\>/';

        // Usa o REGEX:
        preg_match_all($regex, $mail_body, $resultado);


        foreach($resultado as $index => $data){
            $variables = MailModelVariables::where('variable', $data[1])->first();

            $texto = DB::table('users')->selectRaw($variables['column']." as texto")->where('user_id', Auth::user()->id_user)->first();
            $novo_texto = str_replace($data[0], $texto, $mail_body);
        }

        return $novo_texto;
    }

    private static function connectToSMTP(){
        $Company = Company::find(1);

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $Company->company_smtp_host;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'tls';
        $mail->Username = $Company->company_email;
        $mail->Password = $Company->company_email_password;
        $mail->Port = $Company->company_smtp_port;
        $mail->CharSet = 'UTF-8';
        
        $mail->setFrom($Company->company_email);
        $mail->addReplyTo($Company->company_email);
        $mail->isHTML(true);

        return $mail;
    }

    public function show($model_id){
        $MailModel = MailModels::find($model_id);

        return view("mail_model.show", compact('MailModel'));
    }

    public function destroy($model_id){
        $MailModel = MailModels::find($model_id);

        try{
            $MailModel->delete();
        }
        catch(Exception $e){
            return view('mail_model.delete');
        }

        return view('mail_model.delete');
    }

    public static function findVar($message = null, $user = null, $quotation = null, $client = null, $provider = null, $shipping = null){

        //Busca dados de usuários
        if(isset($user)){
            $message = str_replace('**--user_fname--**', $user->user_f_name, $message);
            $message = str_replace('**--user_sname--**', $user->user_s_name, $message);
            $message = str_replace('**--user_email--**', $user->user_email, $message);
            $message = str_replace('**--user_token--**', $user->user_verify_token, $message);
        }
        //Busca dados da cotação
        $quotation = Quotations::find($quotation);
        if(isset($quotation)){
        $producs = QuotationProducts::selectRaw('sys_quotation_products.*,CONCAT(p.product_sku," - ", p.product_name) as product_name')
                                      ->join('sys_products as p', 'p.id_product','=','sys_quotation_products.id_product')
                                      ->where('id_quotation',$quotation->id_quotation)
                                      ->get()->toArray();
        $client = Clients::find($quotation->id_client);


            if(strpos($message,'**--quotation_products_foreach--**') && isset($producs) && $producs){
                $body = explode('**--quotation_products_foreach--**', $message)[1];
                $body = explode('**--quotation_products_endforeach--**', $body)[0];
                $finalBody = '';
                foreach($producs as $p){
                    $finalBody .= str_replace('**--quotation_product_name--**', $p['product_name'], $body);
                    $finalBody = str_replace('**--quotation_product_quantity--**', $p['quotation_product_quantity'], $finalBody);
                    $finalBody = str_replace('**--quotation_product_price--**', $p['quotation_product_sale_price'], $finalBody);
                    $finalBody = str_replace('**--quotation_product_ipi--**', $p['quotation_product_val_ipi'], $finalBody);
                    $finalBody = str_replace('**--quotation_product_price--**', $p['quotation_product_sale_price'], $finalBody);
                    $finalBody = str_replace('**--quotation_product_total--**', 'R$ '.number_format(($p['quotation_product_sale_price']*$p['quotation_product_quantity']),2,',','.'), $finalBody);
                }
                $message = str_replace('**--quotation_products_foreach--**', $finalBody, $message);
                $message = str_replace('**--quotation_products_endforeach--**','',$message);
                $message = str_replace('**--quotation_product_name--**','',$message);
                $message = str_replace('**--quotation_product_quantity--**','',$message);
                $message = str_replace('**--quotation_product_price--**','',$message);
                $message = str_replace('**--quotation_product_total--**','',$message);
            }
            $message = str_replace('**--client_name--**', $client->client_corporate_name, $message);
            $message = str_replace('**--client_address--**', $client->client_address_street.', '.$client->client_address_number.', '.$client->client_address_district.', '.$client->client_address_city, $message);
            $message = str_replace('**--quotation_validt--**', $quotation->quotation_validation_date, $message);
            $message = str_replace('**--quotation_code--**', $quotation->quotation_code, $message);
            $message = str_replace('**--quotation_payment_term--**', $quotation->quotation_payment_terms, $message);
            $message = str_replace('**--quotation_shipping_type--**', $quotation->quotation_payment_method, $message);
            $message = str_replace('**--quotation_obs--**', $quotation->quotation_payment_method, $message);
            $client = null;
        }

        //Busca dados do cliente
        $client = Clients::find($client);

        if(isset($client)){
            $message = str_replace('**--client_name--**', $client->client_corporate_name, $message);
            $message = str_replace('**--client_address--**', $client->client_address_street.', '.$client->client_address_number.', '.$client->client_address_district.', '.$client->client_address_city, $message);
        }

        //Busca dados do Fornecedor
        $provider = Providers::find($provider);
        if(isset($provider)){
            $message = str_replace('**--provider_name--**', $provider->provider_name, $message);
        }

        //Busca dados da Transportadora
        $shipping = Shippings::find($shipping);
        if(isset($shipping)){
            $message = str_replace('**--shipping_name--**', $shipping->shipping_name, $message);
        }

        //Busca dados da empresa
        $Company = Company::find(1);
        $message = str_replace('**--company_name--**', $Company->company_name, $message);
        $message = str_replace('**--company_phone--**', $Company->company_phone, $message);
        $message = str_replace('**--company_address--**', $Company->company_address, $message);
        $message = str_replace('**--company_cnpj--**', $Company->company_cnpj, $message);


        return $message;
    }
}
