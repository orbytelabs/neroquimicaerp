<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Request;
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
        $user = User::where('user_email', $request['email'])->get()->toArray();

        if($user){
            $token = random_bytes(16);
            $token_gerado = bin2hex($token);

            $user->user_verify_token = $token_gerado;
            $this->mail_model->sendEmail($user['id'], 1);
            return back()->with('message', 'Metodo de recuperação de senha enviado para seu email.');
        }
        else{
            return back()->withErrors([
                'email' => 'E-mail digitado não está cadastrado.',
            ]);
        }
    }
}
