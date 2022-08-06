<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailModels;
use App\Models\User;
use App\Models\Company;
use App\Models\Products;
use App\Models\Shippings;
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
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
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

    public static function sendEmail($user_id, $type, $data){
        $mailModel = MailModels::where('mail_model_type', $type)->first();
        $mail = MailModelsController::connectToSMTP();
        $User = User::find($user_id);
        $sendTo = $User->user_email;

        if(!isset($data['product'])){
            $data['product'] = 9999999;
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
        $product = $data['product'];
        $client = $data['client'];
        $provider = $data['provider'];
        $shipping = $data['shipping'];

        //Subistitui variáveis de contexto
        $message = MailModelsController::findVar($mailModel->mail_model_body, $User, $product, $client, $provider, $shipping);
        $subject = $mailModel->mail_model_subject;

        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->addAddress($sendTo, $User->user_f_name);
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
        // $mail->Username = 'bhhenriquefma@gmail.com';
        $mail->Password = $Company->company_email_password;
        // $mail->Password = 'de252577';
        $mail->Port = $Company->company_smtp_port;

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

    public static function findVar($message = null, $user = null, $product = null, $client = null, $provider = null, $shipping = null){

        //Busca dados de usuários
        $message = str_replace('**--user_fname--**', $user->user_f_name, $message);
        $message = str_replace('**--user_sname--**', $user->user_s_name, $message);
        $message = str_replace('**--user_email--**', $user->user_email, $message);
        $message = str_replace('**--user_toke--**', $user->user_verify_token, $message);

        //Busca dados de produto
        $product = Products::find($product);
        if(isset($product)){
            $message = str_replace('**--product_name--**', $product->product_name, $message);
        }

        //Busca dados do cliente
        $client = Clients::find($client);
        if(isset($product)){
            $message = str_replace('**--client_name--**', $client->client_name, $message);
        }

        //Busca dados do Fornecedor
        $provider = Providers::find($provider);
        if(isset($product)){
            $message = str_replace('**--provider_name--**', $provider->provider_name, $message);
        }

        //Busca dados da Transportadora
        $shipping = Shippings::find($shipping);
        if(isset($product)){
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
