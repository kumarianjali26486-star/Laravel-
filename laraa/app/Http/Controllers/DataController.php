<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\facades\DB;

class DataController extends Controller
{
    function users(){
        $users= DB::select('select * from users');
        return view('users',['xyz'=>$users]);
    }
}
