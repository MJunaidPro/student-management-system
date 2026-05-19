<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function Register(){
        return view('auth.register');
    }

    public function Login(){
        return view('auth.login');
    }

   public function Register_Submit(Request $req){

    $data = $req->validate([
        'name' => "required",
        'email' => "required|email|unique:users,email",
        'password' => "required"
    ]);

    $message="HELLO DEAR WELCOME TO OUR SCHOOL MANAGEMENT WEBSITE AND SOFTWARE";
    $subject="USER REGISTRATION DETAIL";
    Mail::to($req->email)->send(new WelcomeMail($message,$subject,$req->email,$req->password));

    // 🔥 IMPORTANT
    $data['password'] = Hash::make($data['password']);

    $insert = User::create($data);

    if($insert){
        return redirect()->route("login")->with("success","Account has been created");
    }
}
 public function loginuser(Request $req)
{
    $logindata = $req->validate([
        'email' => "required",
        'password' => "required"
    ]);

    if (Auth::attempt($logindata)) {

        $user = Auth::user(); // logged in user

        if ($user->role == 'admin') {
            return redirect()->route('admin.index');
        }

        if ($user->role == 'student') {
            return redirect()->route('student.dashboard');
        };
        if ($user->role == 'user') {
            return redirect()->route('user.index');
        }

    }

    return back()->with("error", "Account Does not exist");
}
    public function logout(){
         Auth::logout();
         
        return redirect()->route('login');
    }
    public function profile(){
        return view('admin.profile');
    }
}

