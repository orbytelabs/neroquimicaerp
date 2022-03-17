<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifications;
use App\Http\Requests\GenerateNotifications;

class NotificationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function generateNotifications($notification_array){
        try{
            $notification = Notifications::create($notification_array);
            Flash::success('Notificação criada com sucesso.');
        } catch(Exception $e){
            Flash::error('HOUVE ALGUM ERRO, TENTE NOVAMENTE.');
            return false;
        }
    }

    public function getUserNotifications(){ // retornar as notificações pro front
        return "notificaçoes";
    }
}
