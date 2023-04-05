<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_D extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function montarBloco(){

    }

    public function B_D001(){}

    public function B_D100(){}
    
    public function B_D190(){}

    public function B_D500(){}

    public function B_D590(){}

    public function B_D990(){}
}