<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //get all users
    public function user_all(){
        $user= User::all();
        return view('admin/users', ['user' => $user]);
    }
}
