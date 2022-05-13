<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotificationTypes;

class NotificationTypeController extends Controller
{
    public function getToSelect(Request $request){
        $data = [];
        
        $search = $request->has('q') ? $request->q : '';

        $data = NotificationTypes::selectRaw('id_notification_type as id, notification_type_name as name')
        ->whereRaw('notification_type_name like "%'.$search.'%"')
        ->get();
        
        return response()->json($data);
    }
}
