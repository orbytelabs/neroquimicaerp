<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseReason;
use App\Http\Controllers\Controller;
use Auth;

class PurchaseReasonController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("purchase_reason.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = PurchaseReason::selectRaw('*');
        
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

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("purchase_reason.create");
    }

    public function store(Request $request){
        $input = $request->all();
        $input['created_by'] = Auth::user()->id_user;

        try{
            $purchaseReason = PurchaseReason::create($input);
        }
        catch(Exception $e){
            return false;
        }

        return view("purchase_reason.create");
    }

    public function edit($purchase_reason_id){
        $purchaseReason = PurchaseReason::find($purchase_reason_id);

        return view("purchase_reason.edit", compact('purchaseReason'));
    }

    public function update(Request $request, $purchase_reason_id){
        $input = $request->all();
        $purchaseReason = PurchaseReason::find($purchase_reason_id);

        try{
            $purchaseReason->update($input);
        }
        catch(Exception $e){
            return redirect(route("purchase_reason.create", $input));
        }

        return view("purchase_reason.index");
    }

    public function destroy($purchase_reason_id){
        $purchaseReason = PurchaseReason::find($purchase_reason_id);

        try{
            $purchaseReason->delete();
        }
        catch(Exception $e){
            return view('purchase_reason.index');
        }

        return view('purchase_reason.index');
    }

    public function getToSelect(Request $request){
        $data = [];
        $search = $request->has('q') ? $request->q : '';

        $data = PurchaseReason::selectRaw('id_purchase_reason as id, purchase_reason_name as text')
        ->whereRaw('purchase_reason_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }
}
