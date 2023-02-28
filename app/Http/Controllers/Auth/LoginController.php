<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\MailModelsController;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    // */

    // use AuthenticatesUsers;

    // /**
    //  * Where to redirect users after login.
    //  *
    //  * @var string
    //  */
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
        
    // }

    public function __construct()
    {
        $this->mail_model = new MailModelsController() ;
    }

    public function login(){

        if (Auth::check())
        {
            return redirect()->route('home');
        }
        
        return view('auth/login');
    }

    public function authenticate(Request $request)
    {
        // dd($request->password);
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        $password = $request->password;
        $username = $request->username;

        $User = User::where('username', $username)->first();

        if(!$User)
            return back()->withErrors([
                'email' => 'Credenciais inválidas.',
            ]);

        if($User->id_status == 3){
            
            $this->mail_model->sendEmail($User->user_email,$User->id_user, 5, $data = array());

            return back()->withErrors([
                'email' => 'Usuario bloqueado por excesso de tentativas.',
            ]);
        }

        if (Auth::attempt(['username' => $username, 'password' => $password, 'deleted_at' => null])) {
            // resetando as tentativas.
            $User->user_attempts = 0;
            $User->save();

            return redirect()->route('home');
        }
        
        // aumentando o numero de tentativas
        $User->user_attempts = $User->user_attempts + 1;


        if($User->user_attempts >= 5)
        {
            $User->id_status = 3;
            $token_gerado = strtoupper(substr(bin2hex(random_bytes(16)), 1));
            $User->user_verify_token = $token_gerado;
            $User->save();
            
            $this->mail_model->sendEmail($User->user_email,$User->id_user, 5, $data = array());

            return back()->withErrors([
                'email' => 'Usuario bloqueado por excesso de tentativas. Foi enviado uma e-mail de recuperação de senha para reaver seu acessso!',
            ]);
        }

        $User->save();

        return back()->withErrors([
            'email' => 'Credenciais inválidas. Tentativas: '. $User->user_attempts . ' de 5',
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
 
        $request->session()->invalidate();
     
        $request->session()->regenerateToken();
     
        return redirect('/');
    }
}
