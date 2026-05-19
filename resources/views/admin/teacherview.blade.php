@extends('admin.sidebar')
@section('index')
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1>View All Teacher</h1>
        @if (session('success'))
        <div class="alert alert-success text-dark">
            {{ session('success') }}
        </div>
        @endif

        @if (session('success1'))
        <div class="alert alert-success text-dark">
            {{ session('success1') }}
        </div>
    @endif
        @if (session('error'))
        <div class="alert alert-danger text-dark">
            {{ session('error') }}
        </div>
    @endif
        </div>
    </div>
</div>
<table class="table">
    <tr>
        <td>Teacher Name</td>
        <td>Teacher Age</td>
        <td>Teacher Qualification</td>
        <td>Teacher Select Which Course</td>
        <td>Action</td>
    </tr>
     @foreach ($teacher as $data  )
    <tr>
  <td>{{ $data->name }}</td>
  <td>{{ $data->age }}</td>
  <td>{{ $data->qualification }}</td>
  <td>{{ $data->course->name }}</td>


<td>
            <a href="{{ route('teacherdel', $data->id) }}" class="" onclick="alert('Are you Sure This Teacher Has been Deleted')">
                Delete
                |
                <a href="{{ route('teacheredit', $data->id) }}">Edit </a>
            </a>

</td>
@endforeach
</tr>
</table>
@endsection

