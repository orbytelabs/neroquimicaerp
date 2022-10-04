<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\NotificationTypes;
use App\Http\Requests\StoreUser;
use App\Http\Requests\UpdateUser;
use App\Http\Controllers\MailModelsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\Controller;
use App\Models\NotificationTypesUsers;
use App\Models\StockUserAccess;
use App\Models\UsersAccess;
use App\Models\Routes;
use Auth;
use DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        // puxar os dados necessarios para retornar junta da tela de usuarios (possivelmente um datatable)

        return view("users.index"); // retornar para a index de users
    }

    public function list(Request $request){
        $data = User::selectRaw('id_user, user_f_name, user_img, user_s_name, user_email, user_cpf, DATE_FORMAT(sys_users.created_at, "%d/%m/%Y") as created_at_format')
        ->selectRaw('status_description')
        ->leftJoin('sys_status', 'sys_users.id_status', '=', 'sys_status.id_status')
        ->where('id_user', '<>', 1);
        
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
        return view("users.create");
    }

    public function store(StoreUser $request){
        $input = $request->all();

        // criptografia basica do laravel
        $input['password'] = bcrypt(strtoupper(substr(bin2hex(random_bytes(32)), 1)));

        // retirar mascara de cpf
        $input['user_cpf'] =  str_replace('.', '', str_replace("-", "", $input['user_cpf']));
        if($input['user_cpf'][0] == '0')
            $input['user_cpf'] = '1'.$input['user_cpf'];

        $input['created_by'] =  Auth::user()->id_user;
        $input['user_attempts'] = 0;

        // setando o status do user
        $input['id_status'] = 1; // status padrão para usuario recem criado.

        //Gerando token de criação de primeira senha
        $input['user_verify_token'] = md5(date('d/m/Y H:i:s') . $input['user_f_name']);

        // subir imagem do usuario.
        if($request->hasFile('user_img')) {
            $file = $request->file('user_img') ;
            $new_name = rand() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path().'/images/users' ;
            $file->move($destinationPath, $new_name);
            $input['user_img'] = $new_name;
        }

        try{
            $user = User::create($input);

            // if(isset($input['user_routes']))
            //     $user->routes()->attach($input['user_routes']);

            if(isset($input['user_notifications'])){
                $user->notificationTypes()->attach($input['user_notifications']);
            }
            
            $user->stockAccess()->attach([1,2,3], ['stock_user_access_permission' => 3]);

            $users = NotificationTypesUsers::select('id_user')->where('notification_type', 1)->get()->toArray();

            $notification = [
                'notification_title' => 'Novo Usuario.',
                'notification_body' => $input['user_f_name'].' '.$input['user_s_name'].' foi cadastrado.',
                'notification_url' => 'users/'.$user->id_user.'/edit',
                'notifications_icon' => 'mdi mdi-account-plus',
                'notification_read' => 0,
                'notification_type' => 1,
                'created_by' => Auth::user()->id_user,
            ];
            
            $notification = NotificationsController::generateNotifications($notification, $users);
            MailModelsController::sendEmail($user->id_user, 1, $data = array(''));
            
        }
        catch(Exception $e){
            DB::rollback();
            return redirect(route("users.create", $input));
        }

        return $user->id_user;
    }

    public function edit($user_id){
        // puxar os dados necessarios para retornar junta da tela de cadastro
        // provavelmente serao dados necessarios nos selects
        $user = User::find($user_id);
        $user_routes = User::find($user_id)->routes()->get();
        $user_notification_types = User::find($user_id)->notificationTypes()->get();

        return view("users.edit", compact('user', 'user_routes', 'user_notification_types'));
    }

    public function update(UpdateUser $request, $user_id){
        $input = $request->all();
        $user = User::find($user_id);

        // retirar mascara de cpf
        $input['user_cpf'] = str_replace('.', '', str_replace("-", "", $input['user_cpf']));
        if($input['user_cpf'][0] == '0')
            $input['user_cpf'] = '1'.$input['user_cpf'];

        // subir imagem do usuario.
        if($request->hasFile('user_img')) {
            if($user->user_img)
                unlink(public_path().'/images/users/'.$user->user_img);

            $file = $request->file('user_img') ;
            $new_name = rand() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path().'/images/users' ;
            $file->move($destinationPath, $new_name);
            $input['user_img'] = $new_name;
        }

        try{
            $user->update($input);
            // $user->routes()->detach();

            // if(isset($input['user_routes']))
            //     $user->routes()->attach($input['user_routes']);

            $user->notificationTypes()->detach();

            if(isset($input['user_notifications'])){
                $user->notificationTypes()->attach($input['user_notifications']);
            }
        }
        catch(Exception $e){
            DB::rollback();
            return redirect(route("users.create", $input));
        }

        $user_routes = User::find($user_id)->routes()->get();
        $user_notification_types = User::find($user_id)->notificationTypes()->get();
        return view("users.edit", compact('user', 'user_routes', 'user_notification_types'));
    }

    public function show($user_id){
        $user = User::find($user_id);

        return view("users.show", compact('user'));
    }

    public function destroy($user_id){
        $user = User::find($user_id);

        if($user->user_img)
            unlink(public_path().'/images/users/'.$user->user_img);

        try{
            //$user->routes()->delete();
            $user->delete();
        }
        catch(Exception $e){
            return view('users.index');
        }

        return view('users.index');
    }

    public function hasPermission(Request $request){
        $route = $request->input('route');
        $method = $request->input('method');

        return User::hasPermission($route, $method);
    }

    // user profile

    public function userProfileIndex(){
        $user = User::find(Auth::user()->id_user);
        return view('user_profile.index', compact('user'));
    }

    public function userProfileEdit(){
        $user = User::find(Auth::user()->id_user);
        return view('user_profile.edit', compact('user'));
    }

    public function userProfileUpdate(Request $request){
        $user = User::find(Auth::user()->id_user);
        $input = $request->all();

        // retirar mascara de cpf
        $input['user_cpf'] = str_replace('.', '', str_replace("-", "", $input['user_cpf']));
        if($input['user_cpf'][0] == '0')
            $input['user_cpf'] = '1'.$input['user_cpf'];

        // subir imagem do usuario.
        if($request->hasFile('user_img')) {
            if($user->user_img)
                unlink(public_path().'/images/users/'.$user->user_img);

            $file = $request->file('user_img') ;
            $new_name = rand() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path().'/images/users' ;
            $file->move($destinationPath, $new_name);
            $input['user_img'] = $new_name;
        }

        try{
            $user->update($input);
        }
        catch(Exception $e){
            return redirect(route("users.create", $input));
        }

        return view("user_profile.edit", compact('user'));
    }

    public function userProfileChangePassword(){
        return view('user_profile.change_password');
    }

    public function userProfileUpdatePassword(Request $request){
        $user = User::find(Auth::user()->id_user);
        $input = $request->all();

        if($input['password'] === $input['co_password']){
            $input['password'] = bcrypt($input['password']);
                       
            try{
                $user->update($input);
            }
            catch(Exception $e){
                return redirect(route("users.create", $input));
            }

            return view("user_profile.change_password");
        }

        return false;
    }

    public function getSellers(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = User::selectRaw('sys_users.id_user as id, CONCAT(user_f_name, " ",user_s_name) as name')
        ->join('sys_users_access as ua', 'ua.id_user', '=', 'sys_users.id_user')
        ->join('sys_routes as r', 'r.id_route', '=', 'ua.id_route')
        ->whereRaw('CONCAT(user_f_name, " ",user_s_name) like "%'.$search.'%"')
        ->where(function($query){
            $query->where('route', 'quotations.create')
            ->orWhere('route', 'all')->where('user_f_name','<>','root');
        })
        // -
        ->get();
        
        return response()->json($data);
    }

    public function functions($user_id = null){
        $users = User::where('id_user', '<>', 1)->get();
        return view("users.functions", compact('users', 'user_id'));
    }

    public function getBodyFunctions(Request $request, $user_id){
        $rotas = Routes::all();

        $body = '';
        foreach($rotas as $index => $Route){
            if(!str_contains($body,$Route->route_group)){
                $body .= '<div class="col-lg-6 d-flex align-items-stretch">
                            <div class="card w-100">
                                <div class="border-bottom title-part-padding">
                                    <h4 class="card-title mb-0">'.$Route->route_group.'</h4>
                                </div>
                                <div class="card-body">
                                    --'.$Route->route_group.'--
                                </div>
                            </div>
                          </div>';
            }
        }
        foreach($rotas as $index => $Route){
            $has = UsersAccess::where('id_user', $user_id)->where('id_route', $Route->id_route)->exists();
            
            $finder = '--'.$Route->route_group.'--';
            $item = '<div class="form-check form-switch">
                        <input class="form-check-input"'.($has ? "checked" : "").' type="checkbox" name="id_route[]" id="'.$Route->route.'" value="'.$Route->id_route.'">
                        <label class="form-check-label" for="'.$Route->route.'">'.$Route->route_name.'</label>
                    </div>--'.$Route->route_group.'--';

            $body = str_replace($finder,$item,$body); 
        }
                                
        foreach($rotas as $index => $Route){
            $finder = '--'.$Route->route_group.'--';
            $body = str_replace($finder,'',$body);
        }     
        
        return $body;
    }

    public function addFunctions(Request $request){
        $input = $request->all();
        $user_id = $input['id_user'];
        $user = User::find($user_id);

        $user->routes()->detach();
        $user->routes()->attach($input['id_route']);
    }
}
