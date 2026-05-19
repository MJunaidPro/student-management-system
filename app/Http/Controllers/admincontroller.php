<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\StudentClass;
use App\Models\admission;
use App\Models\course;
use App\Models\teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class admincontroller extends Controller
{
     public function adminindex(Request $req){
        $user=user::count();
        $admission=admission::count();
        $course=course::count();
        $teacher=teacher::count();
        return view ('admin.index',compact('user','admission','course','teacher'));

        }
        public function getuser(){
            $user=user::all();


            return view('admin.Alluser',['alluser'=>$user]);

        }
        public function delete($id){

$data=User::destroy($id);
if ($data) {
return redirect()->route('admin.alluser')->with("success","User Data Has Been Deleted") ;

}
else{
    return redirect()->route("admin.alluser")->with("error","User Data Does Not Deleted");
}
        }

        public function addstudent()
        {
            $classes = StudentClass::all();
            
            return view('admin.addstudent',compact('classes'));
            }
            public function storestudent(Request $req)
            {
                User::create([
                    
                    'name' => $req->name,
                    
                    'email' => $req->email,
                    
                    'password' => Hash::make($req->password),
                    
                    'role' => 'student',
                    
                    'class_id' => $req->class_id,
                    
                    ]);
                    
                    return back()->with('success','Student Added Successfully');
                    }
                    }
?>
