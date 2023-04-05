<?php

namespace App\Http\Controllers\BlocosSped;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Bloco_E extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public static function montarBloco(){

    }

    public function B_E001(){}

    public function B_E100(){}

    public function B_E110(){}

    public function B_E500(){}

    public function B_E510(){}

    public function B_E990(){}
}