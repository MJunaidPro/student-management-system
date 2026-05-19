<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\course;

use Illuminate\Http\Request;

class usercontroller extends Controller
{
    public function userindex(){
    $course=course::limit(6)->get();

    return view ('user.index',compact('course'));



    }
    public function coursedetail(Request $req,$id){
    $detail = course::find($id);

    return view ('user.detail',compact('detail'));

    }
}
