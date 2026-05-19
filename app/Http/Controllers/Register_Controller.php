<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Register_Controller extends Controller
{
    public function Register(){
        return view('auth.register');
    }
}
