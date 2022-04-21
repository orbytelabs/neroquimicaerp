<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MailModels;
use App\Models\User;
use App\Models\Company;
use App\Http\Requests\StoreMailModel;
use App\Http\Requests\UpdateMailModel;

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

    public function list(){
        $mailModel = MailModels::all();

        $table = [
            "draw" => 1,
            "recordsTotal" => count($mailModel),
            "recordsFiltered" => count($mailModel),
            'data' => $mailModel,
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
            Flash::success('Modelo criado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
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
            Flash::success('Modelo atualizado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("mail_model.create", $input));
        }
        

        return view("mail_model.create");
    }

    public function sendEmail($user_id, $type){
        $mailModel = MailModels::where('mail_model_type', $type);
        $mail = $this->connectToSMTP();

        $User = User::find($user_id);
        $sendTo = $User->user_email;
    
        $message = $mailModel->mail_model_body;
        $subject = $mailModel->mail_model_subject;

        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->addAddress($sendTo, $User->user_f_name);

        try{
            $mail->send();
        } catch(Exception $e){
            dd($mail->ErrorInfo);
        }        
    }

    private function connectToSMTP(){
        $Company = Company::find(1);

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $Company->company_smtp_host;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'tls';
        $mail->Username = $Company->company_email;
        $mail->Password = $Company->company_email_password;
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
            Flash::success('Modelo deletado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return view('mail_model.delete');
        }

        return view('mail_model.delete');
    }
}
