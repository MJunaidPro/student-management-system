<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Login_Controller extends Controller
{
    public function Login(){
        return view('auth.login');
    }

}
