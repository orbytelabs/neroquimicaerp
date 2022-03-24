<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\Models\User;

class ResetPasswordController extends Controller
{
    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function resetPassword($token){
        $user_id = User::select('id')->where('user_verify_token', $token)->get()->toArray();

        if($user_id){
            return view("arrangements.show", compact('token')); // verificar com felipe qual a tela.
        }
        else{
            return route('login');
        }
    }

    public function changePassword($token, Request $request){
        $User = User::where('user_verify_token', $token);

        $input = $request->all();

        if($input['password'] != $input['re_password']){
            return back()->withErrors([
                'password' => 'As senhas digitas não batem.',
            ]);
        }

        try{
            $User->password = bycript($input['password']);
            $User->save();
        } catch(Exception $e){
            return back()->withErrors([
                'password' => 'Erro ao alterar senha.',
            ]);
        }

        return route('login')->with('message', 'Senha alterada com sucesso.');
    }
}
