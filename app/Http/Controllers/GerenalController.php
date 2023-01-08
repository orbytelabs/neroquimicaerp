<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GerenalController extends Controller
{

    function getCep($cep){
        // formatar o cep removendo caracteres nao numericos
        $cep = preg_replace("/[^0-9]/", "", $cep);
        $url = "http://viacep.com.br/ws/$cep/xml/";
        
        $resp = simplexml_load_file($url);
        return $resp;
    }

    public function __construct()
    {
        $this->middleware('auth');
    }

    function consultarCnpj(Request $request) {
        $input = $request->all();

        $input['cnpj'] = str_replace('/', '', str_replace('.', '', str_replace("-", "", $input['cnpj'])));
        $cnpj = $input['cnpj'];
        /* 
            method responsible for getting at CNPJ in api WS.

        */
        
        if($cnpj != '' && !is_null($cnpj)){

            return $this->get("https://comercial.cnpj.ws/cnpj/". $cnpj);
        }
    }    

    public function get($url) {

           /* 
            method responsible for execute at CNPJ in api WS.
            @param string $resource
            @return array
        */
    
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $headers = array(
            "x_api_token: 1kDBcwWcm5q1CKRzRCfh6E4tFZzzPLVEyRwpjWuCbvoq",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);

        $resp = json_decode($resp,true);
        
        // if(isset($resp['status']) && $resp['status'] == 400){
            // return false;
        // }
        // else{
            return $resp;
        // }
    }
}
