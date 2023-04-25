<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Routes;
use App\Models\Users;
use App\Models\UsersAccess;
use Auth;

class RoutesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getToSelect(Request $request){
        $data = Routes::getToSelect(($request->has('q') ? $request->input('q') : ''));
        return response()->json($data);
    }

    public function generateMenu(){
        //Pega os acessos
        $Access = UsersAccess::select('id_route')->where("id_user", Auth::user()->id_user)->get();

        if($Access[0]->id_route === 1)
            $Routes = Routes::whereNotNull("id_route")->where('route_menu', 1)->orderBy('route_menu_order')->get();
        else
            $Routes = Routes::whereIn("id_route", $Access)->where('route_menu', 1)->orderBy('route_menu_order')->get();


        //Verifica se tem todos os acessos
        // if($Access[0]->id_route === 1){

        //     return ['full' => 'yes'];
        // }else{
            //Configura menu
            
            $Menu = '<li class="nav-small-cap">
                        <i class="mdi mdi-dots-horizontal"></i>
                        <span class="hide-menu">Acessos Rápidos </span>
                    </li>
                    <li class="sidebar-item" id="'.route('home').'">
                        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="/home" aria-expanded="false">
                            <i class="fas fa-home"></i>
                            <span class="hide-menu">&nbsp;&nbsp;Home</span>
                        </a>
                    </li>';

            //Pega Classes
            foreach($Routes->where('route_menu_class','<>','') as $index => $Route){
                if(!str_contains($Menu,$Route->route_menu_class)){
                    $Menu .= '<li class="nav-small-cap">
                                    <i class="mdi mdi-dots-horizontal"></i>
                                    <span class="hide-menu">'.$Route->route_menu_class.'</span>
                                </li>
                                --'.$Route->route_menu_class.'--';
                }
            }
            
            //Pega grupos
            foreach($Routes->where('route_menu_group','<>','') as $index => $Route){
                if(!str_contains($Menu,$Route->route_menu_group)){
                    $finder = '--'.$Route->route_menu_class.'--';
                    $item = '<li class="sidebar-item">
                                <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                    <i class="'.$Route->route_menu_icon.'"></i>
                                    <span class="hide-menu">&nbsp;&nbsp;'.$Route->route_menu_group.' </span>
                                </a>
                                <ul aria-expanded="false" class="collapse first-level">
                                    item-'.$Route->route_menu_group.'-item
                                </ul>
                            </li>
                            --'.$Route->route_menu_class.'--';

                    $Menu = str_replace($finder,$item,$Menu); 
                }
            }

            //Desenha menu
            foreach($Routes as $index => $Route){
                $finder = 'item-'.$Route->route_menu_group.'-item';
                $item = '<li class="sidebar-item">
                            <a href="'.route($Route->route).'" class="sidebar-link">
                                <span class="hide-menu"> '.$Route->route_menu_name.' </span>
                            </a>
                        </li>
                        item-'.$Route->route_menu_group.'-item';

                $Menu = str_replace($finder,$item,$Menu);
            }

            //remove marcadores
            foreach($Routes as $index => $Route){

                $finder = '--'.$Route->route_menu_class.'--';
                $finder2 = '--'.$Route->route_menu_group.'--';
                $finder3 = 'item-'.$Route->route_menu_group.'-item';
                $Menu = str_replace($finder,' ',$Menu);
                $Menu = str_replace($finder2,' ',$Menu);
                $Menu = str_replace($finder3,' ',$Menu);
            }
            return $Menu;

        
        // return $Access;
    }
}