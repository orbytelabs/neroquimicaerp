<?php

namespace App\Http\Controllers;
use App\Models\Verify;

use Illuminate\Http\Request;

class VerifyController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($token){
        $verify = Verify::where('verify_token', $token)->first();

        if($verify){
           return view('verify.success', compact("verify"));
        }else{
            
            return view('verify.error');
        }
    }

}
