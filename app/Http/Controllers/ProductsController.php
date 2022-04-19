<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\StoreUser;
use App\Http\Requests\UpdateUser;
use App\Http\Controllers\Controller;

class ProductsController extends Controller
{
    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("products.index"); // retornar para a index de users
    }

    public function list(){
        $users = User::selectRaw('id_user, user_f_name, user_s_name, user_email, user_cpf, DATE_FORMAT(created_at, "%d/%m/%Y") as created_at_format')->get()->toArray();
        
        $table = [
            "draw" => 1,
            "recordsTotal" => count($users),
            "recordsFiltered" => count($users),
            'data' => $users,
        ];

        return $table;
    }

    public function create(){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        return view("products.create");
    }

    public function store(Request $request){
        $input = $request->all();

        // criptografia basica do laravel
        $input['password'] = bcrypt($input['password']);

        // retirar mascara de cpf
        $input['user_cpf'] =  str_replace('.', '', str_replace("-", "", $input['user_cpf']));

        try{
            $user = User::create($input);
        }
        catch(Exception $e){
            return redirect(route("products.create", $input));
        }

        return view("products.create");
    }

    public function edit($user_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $user = User::find($user_id);

        return view("products.edit", compact('user'));
    }

    public function update(Request $request, $user_id){
        $input = $request->all();
        $user = Users::find($user_id);

        try{
            $user->update($input);
        }
        catch(Exception $e){
            return redirect(route("products.create", $input));
        }


        return view("products.edit", compact('user'));
    }

    public function show($user_id){
        $user = User::find($user_id);

        return view("products.show", compact('user'));
    }

    public function destroy($user_id){
        $user = User::find($user_id);

        try{
            $user->delete();
        }
        catch(Exception $e){
            return view('products.index');
        }

        return view('products.index');
    }
}
