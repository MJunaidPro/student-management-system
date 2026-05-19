@extends('admin.sidebar')

@section('index')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<table border="2" class="table">
    <tr class="bg-dark text-white" >
     @if(session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
    @endif
    <td>Id</td>
    <td>Name</td>
    <td>Email</td>
    <td>Role</td>
    <td>Action</td>
    @yield('course')
    </tr>
<td>Id</td>
<td>Name</td>
<td>Email</td>
<td>Role</td>
<td>Action</td>
</tr>

@foreach ($alluser as $user)
<tr>
    <td>{{ $user->id }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->role }}</td>

    <td>
        Edit ||

        @if($user->role !== 'admin')
            <a href="{{ route('admin.userdel', $user->id) }}" class="text-danger">
                Delete
            </a>
        @endif

    </td>
</tr>
@endforeach
</table>


@endsection
