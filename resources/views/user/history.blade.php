@extends('user.sidebar')

@section('web')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="text-center">User History</h1>
        </div>
    </div>
</div>
<table class="table">
    <tr>
        <td> Id   </td>
        <td> User Name   </td>
        <td> Course Name   </td>
        <td> Date of Birth   </td>
        <td> Enroll Time   </td>
        <td> Download   </td>
    </tr>
    @foreach ($admission as $history )
    <tr>
       <td>{{ $history->id }}</td>
       <td>{{ $history->user->name }}</td>
       <td>{{ $history->course->name }}</td>
       <td>{{ $history->date }}</td>
       <td>{{ $history->created_at }}</td>
       <td><a href="{{ route('downloadpdf',$history->id) }}">Click To Download</a></td>
    </tr>
    @endforeach
</table>
@endsection
