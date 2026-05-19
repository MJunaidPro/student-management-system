<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentClass;
use App\Models\SAttendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{

    public function index(Request $request, $type = 'school')
    {

        $today = $request->date
            ?? Carbon::today()->toDateString();

        $classes = StudentClass::where(
            'type',
            $type
        )->get();

        $students = User::whereHas(
            'studentClass',
            function($q) use ($type){

                $q->where('type',$type);

            }
        )->get();

        // OLD ATTENDANCE

        $attendance = SAttendance::where(
            'date',
            $today
        )->get()->keyBy('student_id');

        return view(
            'admin.attendence',
            compact(
                'students',
                'classes',
                'today',
                'type',
                'attendance'
            )
        );
    }

    // SAVE ATTENDANCE

    public function save(Request $request)
    {

        foreach($request->attendance as $studentId => $status){

            $student = User::find($studentId);

       SAttendance::updateOrCreate(

    [
        'student_id' => $studentId,
        'date' => $request->date
    ],

    [
        'class_id' => $student->class_id,

        'course_id' => 1,

        'status' => $status
    ]

);

        }

        return back()->with(
            'success',
            'Attendance Saved Successfully'
        );
    }

}