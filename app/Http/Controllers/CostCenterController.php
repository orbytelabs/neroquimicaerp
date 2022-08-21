<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CostCenter;
use App\Http\Requests\StoreCostCenter;
use App\Http\Requests\UpdateCostCenter;


class CostCenterController extends Controller
{
    //

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de centro de custo (possivelmente um datatable)
        return view("cost_center.index"); // retornar para a index de users
    }

    public function getToSelect(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = CostCenter::selectRaw('id_cost_center as id, cost_center_name as name')
        ->whereRaw('cost_center_name like "%'.$search.'%"')
        ->where('cost_center_active', 1)
        ->get();
        
        return response()->json($data);
    }

    public function list(Request $request){
        $data = costCenter::selectRaw("*")->where('id_cost_center', '<>', 1);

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
        return view("cost_center.create");
    }

    public function store(StoreCostCenter $request){
        $input = $request->all();
        $input['cost_center_active'] = isset($input['cost_center_active']) && $input['cost_center_active'] == 'on' ? 1 : 0;
        
        try{
            $costCenter = CostCenter::create($input);
        }
        catch(Exception $e){
            return false;
        }

        return view("cost_center.index");
    }

    
    public function edit($cost_center_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        $cost_center = CostCenter::find($cost_center_id);

        return view("cost_center.edit", compact('cost_center'));
    }

    public function update(UpdateCostCenter $request, $cost_center_id){
        $input = $request->all();
        $input['cost_center_active'] = isset($input['cost_center_active']) && $input['cost_center_active'] == 'on' ? 1 : 0;
        
        $costCenter = CostCenter::find($cost_center_id);

        try{
            $costCenter->update($input);
        }
        catch(Exception $e){
            return redirect(route("cost_center.edit", $input));
        }

        return view("cost_center.index");
    }

    public function show($cost_center_id){
        $cost = CostCenter::find($cost_center_id);

        return $cost;
    }

    public function destroy($cost_center_id){
        $costCenter = CostCenter::find($cost_center_id);

        try{
            $costCenter->delete();
        }
        catch(Exception $e){
            return view('cost_center.delete');
        }

        return view("cost_center.index");
    }

}
