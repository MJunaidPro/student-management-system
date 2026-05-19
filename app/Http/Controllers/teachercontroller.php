<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\course;
use App\Models\teacher;
use Illuminate\Http\Request;

class teachercontroller extends Controller
{
    public function  teacherpage(){
        return view('admin.teacherpage');
    }
    public function  teacheradd(){
        $course=course::all();
        return view('admin.teacheradd' ,compact('course'));
    }
    public function teachersubmit(Request $req){
        $data = $req->validate([
            "name" => "required",
            "age" => "required",
            "qualification" => "required",
            "course_id" => "required",
            ]);

    $teacher = new teacher();
    $teacher->name = $data['name'];
    $teacher->age = $data['age'];
    $teacher->qualification = $data['qualification'];
    $teacher->course_id = $data['course_id'];
    $teacher->save();

    return redirect()->route('teacherview')
    ->with('success', 'Teacher has been added');
    }

    public function  teacherview(){
          $teacher = teacher::with('course')->get();
    return view('admin.teacherview', compact('teacher'));
    }
    public function teacherdel($id){
        $delete=teacher::destroy($id);
        if($delete){
        return redirect()->route("teacherview")->with("error","Teacher Has been Deleted");
        }
        else{
            return "Course Does'nt Deleted";
        }
    }
    public function teacheredit($id){
        $teacher=teacher::find($id);
        $course=course::all();
        return view('admin.teacheredit',compact('teacher','course'));
        return $id;
    }
    public function teacherupdate(Request $req, $id)

{
    $teacher=teacher::find($id);
$teacher->name=$req['name'];
$teacher->age=$req['age'];
$teacher->qualification=$req['qualification'];
$teacher->qualification=$req['qualification'];
$teacher->course_id=$req['course_id'];

$teacher->save();
if ($teacher) {
    return redirect()->route("teacherview")->with("success","Course Has Been Updated");
}

else{
return "data Does not Updated";
}
}
}
