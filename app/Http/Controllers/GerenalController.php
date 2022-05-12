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
      
    function getCNPJ($cnpj) {

        /* 
            method responsible for getting at CNPJ in api WS.

        */
        
        if($cnpj !== '' && !is_null($cnpj)){

            return $this->get("https://publica.cnpj.ws/cnpj/". $cnpj);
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

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);

        $resp = json_decode($resp,true);
        
        if(
            
            $resp['status'] !== 429
            && $resp['status'] !== 401
            && $resp['status'] !== 403
            && $resp['status'] !== 404
            && $resp['status'] !== 429
            && $resp['status'] !== 500
        
        ){
            echo $resp['razao_social'];
        }else{
            echo'Erro ao consultar: '.$resp['detalhes'];
        }

    }
}
