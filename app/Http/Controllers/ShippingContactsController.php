<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shippings;
use App\Models\ShippingContacts;
use Auth;

class ShippingContactsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($shipping_id){
        return view("shipping_contacts.index", compact('shipping_id')); // retornar para a index de contacts
    }

    public function list(Request $request, $shipping_id){
        $data = ShippingContacts::selectRaw('sys_shipping_contacts.*, DATE_FORMAT(sys_shipping_contacts.created_at, "%d/%m/%Y") as created_at_format')
        ->where('id_shipping', $shipping_id);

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

    public function create($shipping_id){
        return view("shipping_contacts.create", compact('shipping_id'));
    }

    public function store(Request $request, $shipping_id){
        $input = $request->all();
        $input['created_by'] = Auth::user()->id_user;
        $input['shipping_contact_main'] = isset($input['shipping_contact_main']) && $input['shipping_contact_main'] == 'on' ? true : false;

        if(isset($input['shipping_contact_main']) && $input['shipping_contact_main'] == 'on'){
            ShippingContacts::where('shipping_contact_main', 1)->where('id_shipping', $shipping_id)->update(['shipping_contact_main' => 0]);
        }

        $input['id_shipping'] = intval($shipping_id);
        // $input['shipping_contact_phone'] =  str_replace(")", "", str_replace("(", "", str_replace(" ", "", str_replace("-", "", $input['shipping_contact_phone']))));
        
        try{
            $Contact = ShippingContacts::create($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($shipping->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("shipping_contacts.index", compact('shipping_id'));
    }

    public function edit($shipping_id, $id){
        $contact = ShippingContacts::find($id);

        return view('shipping_contacts.edit', compact('shipping_id', 'contact'));
    }

    public function update(Request $request, $shipping_id, $id){
        $input = $request->all();
        $input['shipping_contact_main'] = isset($input['shipping_contact_main']) && $input['shipping_contact_main'] == 'on' ? true : false;
        
        if(isset($input['shipping_contact_main']) && $input['shipping_contact_main'] == 'on'){
            ShippingContacts::where('shipping_contact_main', 1)->where('id_shipping', $shipping_id)->update(['shipping_contact_main' => 0]);
        }

        $Contact = ShippingContacts::find($id);
        
        try{
            $Contact->update($input);
            // chamar a função para enviar o email de confirmação de cadastro
            // MailModelsController::sendEmail($shipping->id, 1);
        }
        catch(Exception $e){
            return false;
        }
        
        return view("shipping_contacts.index", compact('shipping_id'));
    }

    public function destroy($shipping_id, $id){
        $Contact = ShippingContacts::find($id);

        try{
            $Contact->delete();
        } catch(Exception $e){
            return false;
        }

        return view("shipping_contacts.index", compact('shipping_id'));
    }
}
