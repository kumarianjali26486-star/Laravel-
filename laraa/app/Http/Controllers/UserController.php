<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    //
    public function show($id){
        return "User ID is: ".$id;
    }
}
