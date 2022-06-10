<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifications;
use App\Http\Requests\GenerateNotifications;
use Auth;

class NotificationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $notifications = Notifications::selectRaw('
                        case
                            when DATE_FORMAT(created_at, "%d/%m/%Y") = DATE_FORMAT(now(), "%d/%m/%Y") then DATE_FORMAT(created_at, "%H:%i:%s")
                            else DATE_FORMAT(created_at, "%d/%m/%Y %H:%i:%s")
                        end as created_at_custom,
                        notifications.*'
                        )->where('id_user', Auth::user()->id_user)->get()->toArray();
        return view('notifications.index', compact('notifications'));
    }

    public static function generateNotifications($notification_array, $users){
        try{
            foreach($users as $index => $data){
                $notification_array['id_user'] = $data['id_user'];
                $notification = Notifications::create($notification_array);
            }
        } catch(Exception $e){
            return false;
        }
    }

    public function list(){ // retornar as notificações pro front
        return Notifications::where('id_user', Auth::user()->id_user)->where('notification_read', 0)->get()->toArray();
    }

    public function readAll(){
        try
        {
            Notifications::where('id_user', Auth::user()->id_user)->update(['notification_read' => 1]);
        } catch(Exception $e){
            return $e;
        }

        return true;
    }
}
