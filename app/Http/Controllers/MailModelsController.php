<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailModels;
use App\Models\User;
use App\Models\Company;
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

    public static function sendEmail($user_id, $type){
        $mailModel = MailModels::where('mail_model_type', $type)->first();
        $mail = MailModelsController::connectToSMTP();
        $User = User::find($user_id);
        
        $sendTo = $User->user_email;
    
        //$message = $this->mount_body($mailModel->mail_model_body);
        $message = $mailModel->mail_model_body;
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
        //$mail->Username = $Company->company_email;
        $mail->Username = 'bhhenriquefma@gmail.com';
        //$mail->Password = $Company->company_email_password;
        $mail->Password = 'de252577';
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
}
