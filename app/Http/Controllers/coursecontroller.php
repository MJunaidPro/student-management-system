<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\course;
use Illuminate\Support\Facades\File;

class coursecontroller extends Controller
{

 public function allcourses(){
            return view("admin.Courses");


            }

            public function insertcourse(){
                return view("admin.insertcourse");
            }
            public function courseview(){
                $data=course::all();
                return view("admin.courseview",compact('data'));
            }
            public function addcourse(Request $req){
$data=$req->validate([
"name"=>"required",
"amount"=>"required",
"desc"=>"required",
"picture"=>"required|image|mimes:jpg,jpeg,png,gif",
]);
$file=$req->file('picture')->store("course","public");
$path=basename($file);
$course=new course();
$course->name=$data['name'];
$course->amount=$data['amount'];
$course->desc=$data['desc'];
$course->picture=$path;

  if ($course->save()) {
return redirect()->route('courseview')->with("success","Course has been Inserted");
  } else {
        return "data doesn't inserted";
    }
            }

    public function coursedel($id){

$del=course::destroy($id);
if($del){
    return redirect()->route("courseview")->with('error',"Course has been deleted");
}
else{
    return "course does'nt deleted";

}
}
public function courseedit($id){
    $data=course::find($id);
    return view('admin.courseview1',compact('data'));
}
public function courseupdate(Request $req, $id)
{
    $course = course::find($id);

    $course->name = $req->name;
    $course->amount = $req->amount;
    $course->desc = $req->desc;

    if ($req->hasFile('picture')) {

        // delete old image
        $oldpath = storage_path("app/public/course/" . $course->picture);
        if (File::exists($oldpath)) {
            File::delete($oldpath);
        }

        // upload new image
        $file = $req->file('picture')->store("course", "public");
        $path = basename($file);

        // update only picture (NO new object)
        $course->picture = $path;
    }

    $course->save();

    return redirect()->route('courseview')->with('success1', "Course has been updated");
}
}


