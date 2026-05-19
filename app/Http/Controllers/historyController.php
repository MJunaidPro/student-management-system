<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class historyController extends Controller
{
   public function history(){
    $admission = admission::with(['user','course'])
        ->where('user_id', Auth::id()) // ya Auth::user()->id
        ->get();

    return view('user.history', compact('admission'));
}
}
