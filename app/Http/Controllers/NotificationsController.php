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

    public static function generateNotifications($notification_array){
        try{
            $notification = Notifications::create($notification_array);
        } catch(Exception $e){
            return false;
        }
    }

    public function list(){ // retornar as notificações pro front
        return Notifications::where('id_user', Auth::user()->id_user)->get()->toArray();
    }
}
