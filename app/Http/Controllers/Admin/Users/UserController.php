<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
   
    public function __invoke()
    {
       
        $users = User::all();
        
        return view('content.admin.user.index', compact('users'));
    }
}