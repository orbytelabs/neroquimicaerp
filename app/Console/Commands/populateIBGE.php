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

        $clients = Clients::selectRaw('id_client as id, client_cnpj as cnpj')->whereNull('client_cep')->whereNull('deleted_at')->get()->toArray();
        $providers = Providers::selectRaw('id_provider as id, provider_cnpj as cnpj')->whereNull('provider_cep')->whereNull('deleted_at')->get()->toArray();
        $shippings = Shippings::selectRaw('id_shipping as id, shipping_cnpj as cnpj')->whereNull('shipping_cep')->whereNull('deleted_at')->get()->toArray();
        
        $count = 0;
        foreach($clients as $index => $data){
            $count++;
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://publica.cnpj.ws/cnpj/".$cnpj));
                
                try{
                    $cep = $data_cnpj->estabelecimento->cep;
                    $ibge = $data_cnpj->estabelecimento->cidade->ibge_id;

                    Clients::find($data['id'])->update([
                        'client_cep' => $cep,
                        'client_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }

                if($count == 3){
                    sleep(60);
                    $count = 0;
                }
            }
            catch(\Exception $e){
                continue;
            }
        }

        sleep(60);
        $count = 0;
        foreach($providers as $index => $data){
            $count++;
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://publica.cnpj.ws/cnpj/".$cnpj));

                try{
                    $cep = $data_cnpj->estabelecimento->cep;
                    $ibge = $data_cnpj->estabelecimento->cidade->ibge_id;

                    Providers::find($data['id'])->update([
                        'provider_cep' => $cep,
                        'provider_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }

                if($count == 3){
                    sleep(60);
                    $count = 0;
                }
            }
            catch(\Exception $e){
                continue;
            }
        }

        sleep(60);
        $count = 0;
        foreach($shippings as $index => $data){
            $count++;
            $cnpj = str_replace(array('.','-','/'), "", $data['cnpj']);
            try{
                $data_cnpj = json_decode(file_get_contents("https://publica.cnpj.ws/cnpj/".$cnpj));

                try{
                    $cep = $data_cnpj->estabelecimento->cep;
                    $ibge = $data_cnpj->estabelecimento->cidade->ibge_id;

                    Shippings::find($data['id'])->update([
                        'shipping_cep' => $cep,
                        'shipping_ibge' => $ibge,
                    ]);
                }
                catch(\Exception $e){
                    $ibge = '';
                }

                if($count == 3){
                    sleep(60);
                    $count = 0;
                }
            }
            catch(\Exception $e){
                continue;
            }
        }
    }
}
