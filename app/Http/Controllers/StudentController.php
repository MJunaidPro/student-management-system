<?php

namespace App\Http\Controllers;

use App\Models\SAttendance;
use App\Models\SProgress;
use App\Models\STask;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user();

        $attendance = SAttendance::where('student_id', $student->id)->get();

        $progress = SProgress::where('student_id', $student->id)->get();

        $tasks = STask::where('student_id', $student->id)->latest()->get();

        return view('student.dashboard', compact(
            'attendance',
            'progress',
            'tasks'
        ));
    }
}