<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\Models\User;
use Illuminate\Routing\Route;
use Redirect;

class ResetPasswordController extends Controller
{
    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function resetPassword($token){
        $user = User::where('user_verify_token', $token)->first();

        if($user){
            //return redirect(route("reset_password_view"), compact('token')); // verificar com felipe qual a tela.
            return Redirect::route('reset_password_view', ['token' => $token]);
        }
        else{
            return redirect(route("login"));
        }
    }

    public function resetPasswordView(Request $request){
        $token = $request->input('token');
        return view("auth.change_password", compact('token'));
    }

    public function changePassword(Request $request){
        $input = $request->all();
        $User = User::where('user_verify_token', $input['token'])->first();

        if($input['password'] != $input['confirm_password']){
            return back()->withErrors([
                'password' => 'As senhas digitas não batem.',
            ]);
        }

        try{
            $User->password = bcrypt($input['password']);
            $User->user_verify_token = null;
            $User->id_status = 2;
            $User->user_attempts = 0;

            $User->save();
        } catch(Exception $e){
            return back()->withErrors([
                'password' => 'Erro ao alterar senha.',
            ]);
        }

        return redirect(route("login"))->with('message', 'Senha alterada com sucesso.');
    }
}
