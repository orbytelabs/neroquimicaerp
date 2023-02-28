<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\MailModelsController;

class ForgotPasswordController extends Controller
{
    // use SendsPasswordResetEmails;

    public function __construct()
    {
        $this->mail_model = new MailModelsController() ;
    }

    public function forgotPassword(Request $request){
        $user = User::where('user_email', $request->input('email'))->first();

        if($user){
            if($user->id_status == 3){
                
                $this->mail_model->sendEmail($user->user_email, $user->id_user, 5, $data = array());

                return back()->withErrors([
                    'email' => 'Conta bloqueada por excesso de tentativas. Um email com os dados para realizar o desbloqueio foi enviado!',
                ]);
            }
            $token_gerado = strtoupper(substr(bin2hex(random_bytes(16)), 1));

            $user->user_verify_token = $token_gerado;
            $user->save();

            $this->mail_model->sendEmail($user->user_email, $user->id_user, 2, $data = array());

            return back()->withErrors(['success' => 'Metodo de recuperação de senha enviado para seu email.']);
        }
        else{
            return back()->withErrors([
                'email' => 'E-mail digitado não está cadastrado.',
            ]);
        }
    }
}
