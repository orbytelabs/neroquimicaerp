<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Providers;
use App\Models\ProviderContacts;
use Auth;

class ProviderContactsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($provider_id){
        return view("provider_contacts.index", compact('provider_id')); // retornar para a index de contacts
    }

    public function list(Request $request, $provider_id){
        $data = ProviderContacts::selectRaw('sys_provider_contacts.*, DATE_FORMAT(sys_provider_contacts.created_at, "%d/%m/%Y") as created_at_format')->where('id_provider', $provider_id);

        $pre_data = $data->get()->toArray();
        $data = $data->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];

        return $table;
    }

    public function create($provider_id){
        return view("provider_contacts.create", compact('provider_id'));
    }

    public function store(Request $request, $provider_id){
        $input = $request->all();
        $input['created_by'] = Auth::user()->id_user;
        $input['provider_contact_main'] = isset($input['provider_contact_main']) && $input['provider_contact_main'] == 'on' ? true : false;

        if(isset($input['provider_contact_main']) && $input['provider_contact_main'] == 'on'){
            ProviderContacts::where('provider_contact_main', 1)->where('id_provider', $provider_id)->update(['provider_contact_main' => 0]);
        }

        $input['id_provider'] = intval($provider_id);
        // $input['provider_contact_phone'] =  str_replace(")", "", str_replace("(", "", str_replace(" ", "", str_replace("-", "", $input['provider_contact_phone']))));
        
        try{
            $Contact = ProviderContacts::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($provider->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("provider_contacts.index", compact('provider_id'));
    }

    public function edit($provider_id, $id){
        $contact = ProviderContacts::find($id);

        return view('provider_contacts.edit', compact('provider_id', 'contact'));
    }

    public function update(Request $request, $provider_id, $id){
        $input = $request->all();
        $input['provider_contact_main'] = isset($input['provider_contact_main']) && $input['provider_contact_main'] == 'on' ? true : false;
        
        if(isset($input['provider_contact_main']) && $input['provider_contact_main'] == 'on'){
            ProviderContacts::where('provider_contact_main', 1)->where('id_provider', $provider_id)->update(['provider_contact_main' => 0]);
        }

        $Contact = ProviderContacts::find($id);
        
        try{
            $Contact->update($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($provider->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("provider_contacts.index", compact('provider_id'));
    }

    public function destroy($provider_id, $id){
        $Contact = ProviderContacts::find($id);

        try{
            $Contact->delete();
        } catch(Exception $e){
            return false;
        }

        return view("provider_contacts.index", compact('provider_id'));
    }
}
