<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Http\Requests\StoreDepartment;
use App\Http\Requests\UpdateDepartment;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
         // puxar os dados necessarios para retornar junta da tela de Departamento (possivelmente um datatable)
        return view("department.index"); // retornar para a index de Departamentos
    }

    public function getToSelect(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = Department::selectRaw('id_department as id, department_name as name')
        ->whereRaw('department_name like "%'.$search.'%"')
        ->where('department_active', 1)
        ->get();
        
        return response()->json($data);
    }

    public function list(Request $request){
        $data = Department::selectRaw('id_department, department_name, department_description')
        ->selectRaw('cost_center_name, department_active')
        ->leftJoin('sys_cost_center as scc', 'scc.id_cost_center', '=', 'sys_departments.id_cost_center')
        ->where('id_department', '<>', 1);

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

    public function create()
    {
        // puxar os dados necessarios para retornar junta da tela de cadastro de Departamentos
        // provavelmente serao dados necessarios nos selects

        return view("department.create");
    }

    public function Store(StoreDepartment $request)
    {
        $input = $request->all();
        $input['department_active'] = $input['department_active'] == 'on' ? 1 : 0;

        try{
            $department = Department::create($input);
        }
        catch(Exception $e)
        {
            return false;
        }

        return view("department.index");
    }

    public function edit($department_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects

        return view("department.edit");
    }

    public function update(UpdateDepartment $request, $department_id)
    {
        $input = $request->all();
        $input['department_active'] = $input['department_active'] == 'on' ? 1 : 0;

        $department = Department::find($department_id);

        try{
            
            $department->update($input);
        }
        catch(Exception $e){

            return false;
        }

            return view("department.index");
    }

    public function show($department_id)
    {
        $department = Department::find($department_id);

        $departments = Department::selectRaw('id_department, department_name, department_description')
        ->selectRaw('cost_center_name, department_active, scc.id_cost_center')
        ->leftJoin('sys_cost_center as scc', 'scc.id_cost_center', '=', 'sys_departments.id_cost_center')
        ->where('id_department', $department_id)
        ->get()->first();

        return $departments;
    }

    public function destroy($department_id)
    {
        $department = Department::find($department_id);

        try{
            $department->delete();
        }
        catch(Exception $e){
        }
    }
}
