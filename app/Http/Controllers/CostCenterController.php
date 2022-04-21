<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\CostCenter;
use App\Request\StoreCostCenter;
use App\Request\UpdateCostCenter;


class CostCenterController extends Controller
{
    //

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de centro de custo (possivelmente um datatable)
        return view("cost_center.index"); // retornar para a index de users
    }

    public function list(){
        $cost = costCenter::all();
        return $cost;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("cost_center.create");
    }

    public function store(StoreCostCenter $request){
        $input = $request->all();
        
        try{
            $costCenter = CostCenter::create($input);
            Flash::success('Centro de custo criada com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("cost_center.create", $input));
        }
    }

    
    public function edit($cost_center_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("cost_center.edit");
    }

    public function update(UpdateCostCenter $request, $cost_center_id){

        $input = $request->all();

        $costCenter = CostCenter::find($cost_center_id);

        try{
            $costCenter = $costCenter::update($input);
            Flash::success('Centro de Custo atualizado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return redirect(route("cost_center.edit", $input));
        }

        return view("cost_center.create");
    }

    public function show($cost_center_id){
        $cost = CostCenter::find($cost_center_id);

        return view("cost_center.show", compact('cost'));

    }

    public function destroy($cost_center_id){
        $costCenter = CostCenter::find($cost_center_id);

        try{
            $costCenter->delete();
            Flash::success('Centro de custo deletado com sucesso.');
        }
        catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return view('cost_center.delete');
        }

        return view('cost_center.delete');
    }

}
