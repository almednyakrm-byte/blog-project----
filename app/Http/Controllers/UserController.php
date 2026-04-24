<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function register()
    {
        return response()->json(['true']);
    }
    public function login() {}
    public function logout() {}
}
