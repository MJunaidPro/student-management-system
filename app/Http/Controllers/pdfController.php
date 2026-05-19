<?php

namespace App\Http\Controllers;
use App\Models\admission;
   use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class pdfController extends Controller
{
    public function downloadpdf($id){
        $history = admission::with(['user','course'])
        ->where('user_id', Auth::id())->where('id',$id) // ya Auth::user()->id
        ->get();


$data=[
    "title"=>"Student Enroll and Admission Voucher",
    "date" => date('d/y/m'),
    "history"=>$history
];
    $pdf = Pdf::loadView('user.pdf', $data);
    return $pdf->download('Studentdata.pdf');
        return view('user.pdf');
    }
}
