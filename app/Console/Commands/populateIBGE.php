<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;
use App\Models\Clients;
use App\Models\Providers;
use App\Models\Shippings;

class populateIBGE extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:populate_ibge';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $token = '3178|qyzPYa9nXwT3uxpSLbPpCqWzZbD7WhbF';

        $clients = Clients::selectRaw('id_client as id, client_cnpj as cnpj')->whereNull('deleted_at')->get()->toArray();
        $providers = Providers::selectRaw('id_provider as id, provider_cnpj as cnpj')->whereNull('deleted_at')->get()->toArray();
        $shippings = Shippings::selectRaw('id_shipping as id, shipping_cnpj as cnpj')->whereNull('deleted_at')->get()->toArray();
        
        foreach($clients as $index => $data){
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://api.invertexto.com/v1/cnpj/".$cnpj."?token=".$token));
                
                try{
                    $cep = $data_cnpj->endereco->cep;
                    $data_cep = json_decode(file_get_contents("https://viacep.com.br/ws/".$cep."/json/"));
                    $ibge = $data_cep->ibge;

                    Clients::find($data['id'])->update([
                        'client_cep' => $cep,
                        'client_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }
            }
            catch(\Exception $e){
                continue;
            }
        }

        foreach($providers as $index => $data){
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://api.invertexto.com/v1/cnpj/".$cnpj."?token=".$token));

                try{
                    $cep = $data_cnpj->endereco->cep;
                    $data_cep = json_decode(file_get_contents("https://viacep.com.br/ws/".$cep."/json/"));
                    $ibge = $data_cep->ibge;

                    Providers::find($data['id'])->update([
                        'provider_cep' => $cep,
                        'provider_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }
            }
            catch(\Exception $e){
                continue;
            }
        }

        foreach($shippings as $index => $data){
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://api.invertexto.com/v1/cnpj/".$cnpj."?token=".$token));

                try{
                    $cep = $data_cnpj->endereco->cep;
                    $data_cep = json_decode(file_get_contents("https://viacep.com.br/ws/".$cep."/json/"));
                    $ibge = $data_cep->ibge;

                    Shippings::find($data['id'])->update([
                        'shipping_cep' => $cep,
                        'shipping_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }
            }
            catch(\Exception $e){
                continue;
            }
        }
    }
}
