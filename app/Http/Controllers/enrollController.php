<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\admission;
use App\Models\course;
use Illuminate\Http\Request;

class enrollController extends Controller
    {
     public function enrollnow($id){
    $data=course::find($id);
    return view('user.enrollform',compact('data'));


}
public function studentenroll(request $req)

    {
$admission=new admission();
$admission->user_id=$req['uid'];
$admission->course_id=$req['cid'];
$admission->date=$req['date'];
$admission->save();

if($admission){
    return redirect()->route('history');
}
else{
    return "Error";
}
    }
    }
