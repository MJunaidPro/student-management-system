@extends('admin.sidebar')
@section('index')
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1>View All Course</h1>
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
        <td>Id</td>
        <td>Course Name</td>
        <td>Amount</td>
        <td>Description</td>
        <td>Picture</td>
        <td>Action</td>
    </tr>
    @foreach ($data as $data  )
    <tr>
  <td>{{ $data->id }}</td>
  <td>{{ $data->name }}</td>
  <td>{{ $data->Amount }}</td>
  <td>{{ $data->desc }}</td>W
  <td style="height:100px;width:100px">

    <img src="{{ url('storage/course/'.$data->picture) }}" width="100%" height="100%">
</td>
<td>
            <a href="{{ route('coursedel', $data->id) }}" class="">
                Delete
                |
                <a href="{{ route('courseedit', $data->id) }}">Edit </a>
            </a>

</td>
@endforeach
    </tr>
</table>

@endsection
