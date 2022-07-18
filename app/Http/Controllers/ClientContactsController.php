<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clients;
use App\Models\Providers;
use App\Models\ClientContacts;
use Auth;

class ClientContactsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($client_id){
        return view("client_contacts.index", compact('client_id')); // retornar para a index de contacts
    }

    public function list(Request $request, $client_id){
        $contacts = ClientContacts::selectRaw('sys_client_contacts.*, DATE_FORMAT(sys_client_contacts.created_at, "%d/%m/%Y") as created_at_format')->where('id_client', $client_id);

        $pre_data = $contacts->get()->toArray();
        $data = $contacts->offset($request->input(['start']))->limit(10)->get()->toArray();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($pre_data),
            "recordsFiltered" => count($pre_data),
            'data' => $data,
        ];
        
        return $table;
    }

    public function create($client_id){
        return view("client_contacts.create", compact('client_id'));
    }

    public function store(Request $request, $client_id){
        $input = $request->all();
        $input['created_by'] = Auth::user()->id_user;
        $input['client_contact_main'] = isset($input['client_contact_main']) && $input['client_contact_main'] == 'on' ? true : false;

        if(isset($input['client_contact_main']) && $input['client_contact_main'] == 'on'){
            ClientContacts::where('client_contact_main', 1)->where('id_client', $client_id)->update(['client_contact_main' => 0]);
        }

        $input['id_client'] = intval($client_id);
        // $input['client_contact_phone'] =  str_replace(")", "", str_replace("(", "", str_replace(" ", "", str_replace("-", "", $input['client_contact_phone']))));
        
        try{
            $Contact = ClientContacts::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($Client->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("client_contacts.index", compact('client_id'));
    }

    public function edit($client_id, $id){
        $contact = ClientContacts::find($id);

        return view('client_contacts.edit', compact('client_id', 'contact'));
    }

    public function update(Request $request, $client_id, $id){
        $input = $request->all();
        $input['client_contact_main'] = isset($input['client_contact_main']) && $input['client_contact_main'] == 'on' ? true : false;
        
        if(isset($input['client_contact_main']) && $input['client_contact_main'] == 'on'){
            ClientContacts::where('client_contact_main', 1)->where('id_client', $client_id)->update(['client_contact_main' => 0]);
        }

        $Contact = ClientContacts::find($id);
        
        try{
            $Contact->update($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($Client->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("client_contacts.index", compact('client_id'));
    }

    public function destroy($client_id, $id){
        $Contact = ClientContacts::find($id);

        try{
            $Contact->delete();
        } catch(Exception $e){
            return false;
        }

        return view("client_contacts.index", compact('client_id'));
    }
}
