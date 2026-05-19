<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\AttendanceController;

use App\Http\Middleware\validrole;
use App\Http\Middleware\validuser;

/*
|--------------------------------------------------------------------------
| MAIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('login',
[AuthController::class,'Login'])
->name('login');

Route::get('register',
[AuthController::class,'Register'])
->name('register');

Route::post('register_submit',
[AuthController::class,'Register_Submit'])
->name('Register_Submit');

Route::post('login_user',
[AuthController::class,'loginuser'])
->name('loginuser');

Route::get('logout',
[AuthController::class,'logout'])
->name('logout');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::get('profile',
[AuthController::class,'profile'])
->name('profile');

/*
|--------------------------------------------------------------------------
| USER WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('user.index',
[UserController::class,'userindex'])
->name('user.index');

Route::get('coursedetail/{id}',
[UserController::class,'coursedetail'])
->name('coursedetail');

Route::get('maincourse',
[CourseController::class,'maincourse'])
->name('maincourse');

Route::get('userhistory',
[HistoryController::class,'history'])
->name('history');

Route::get('downloadpdf/{id}',
[PdfController::class,'downloadpdf'])
->name('downloadpdf');

/*
|--------------------------------------------------------------------------
| ENROLL
|--------------------------------------------------------------------------
*/

Route::get('enrollnow/{id}',
[EnrollController::class,'enrollnow'])
->name('enrollnow');

Route::post('studentenroll',
[EnrollController::class,'studenenroll'])
->name('studentenroll');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware([validrole::class])->group(function(){

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('admin.index',
    [AdminController::class,'adminindex'])
    ->name('admin.index');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */

    Route::get('admin.alluser',
    [AdminController::class,'getuser'])
    ->name('admin.alluser');

    Route::get('admin.userdel/{id}',
    [AdminController::class,'delete'])
    ->name('admin.userdel');

    /*
    |--------------------------------------------------------------------------
    | COURSES
    |--------------------------------------------------------------------------
    */

    Route::get('admin/coursespage',
    [CourseController::class,'AllCourses'])
    ->name('coursepage');

    Route::get('courseview',
    [CourseController::class,'courseview'])
    ->name('courseview');

    Route::get('admin/insertcourse',
    [CourseController::class,'insertcourse'])
    ->name('insertcourse');

    Route::post('admin/addcourse',
    [CourseController::class,'addcourse'])
    ->name('addcourse');

    Route::get('admin/coursedel/{id}',
    [CourseController::class,'coursedel'])
    ->name('coursedel');

    Route::get('admin/courseedit/{id}',
    [CourseController::class,'courseedit'])
    ->name('courseedit');

    Route::post('admin/courseupdate/{id}',
    [CourseController::class,'courseupdate'])
    ->name('courseupdate');

    /*
    |--------------------------------------------------------------------------
    | TEACHERS
    |--------------------------------------------------------------------------
    */

    Route::get('admin/teacherpage',
    [TeacherController::class,'teacherpage'])
    ->name('teacherpage');

    Route::get('teachersview',
    [TeacherController::class,'teacherview'])
    ->name('teacherview');

    Route::get('admin/teachersadd',
    [TeacherController::class,'teacheradd'])
    ->name('teacheradd');

    Route::post('admin/teachersubmit',
    [TeacherController::class,'teachersubmit'])
    ->name('teachersubmit');

    Route::get('admin/teacherdel/{id}',
    [TeacherController::class,'teacherdel'])
    ->name('teacherdel');

    Route::get('admin/teacheredit/{id}',
    [TeacherController::class,'teacheredit'])
    ->name('teacheredit');

    Route::post('admin/teacherupdate/{id}',
    [TeacherController::class,'teacherupdate'])
    ->name('teacherupdate');

    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE SYSTEM
    |--------------------------------------------------------------------------
    */

    Route::get('/attendance/{type?}',
    [AttendanceController::class,'index'])
    ->name('attendance');
    Route::post(
    '/attendance/save',
    [AttendanceController::class,'save']
)->name('attendance.save');

});

/*
|--------------------------------------------------------------------------
| STUDENT PANEL
|--------------------------------------------------------------------------
*/

Route::middleware([validuser::class])->group(function(){

    Route::get('/student/dashboard',
    [StudentController::class,'dashboard'])
    ->name('student.dashboard');


    Route::get('/admin/addstudent',[admincontroller::class,'addstudent'])->name('addstudent');

Route::post('/admin/storestudent',[admincontroller::class,'storestudent'])->name('storestudent');

});
