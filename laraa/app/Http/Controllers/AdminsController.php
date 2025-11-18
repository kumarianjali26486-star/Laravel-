<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\admins;

class AdminsController extends Controller
{
    //
    function login(Request $request){
       $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|min:4|string',
        ]);
       session::put('admin', $validatedData);
       return redirect('dashboard');
    }
    public function dashboard(){
       $admin = Session::get('admin');
       return view('admin', ["name"=>$admin['name']]);
    }
}