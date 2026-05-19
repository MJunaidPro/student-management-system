@extends('admin.sidebar')

@section('index')

<style>
    .container {
        padding: 30px;
    }

    .title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #333;
    }

    .card-container {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .card {
        width: 300px;
        padding: 20px;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .card h3 {
        margin: 0;
        font-size: 22px;
        color: #222;
    }

    .card p {
        color: #666;
        margin: 10px 0;
    }

    .btn {
        display: inline-block;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        color: #fff;
        margin-top: 10px;
    }

    .btn-add {
        background-color: #007bff;
    }

    .btn-add:hover {
        background-color: #0056b3;
    }

    .btn-view {
        background-color: #28a745;
    }

    .btn-view:hover {
        background-color: #1e7e34;
    }
</style>

<div class="container">

    <div class="title">Course Management</div>

    <div class="card-container">

        <!-- Add Course -->
        <div class="card">
            <h3>➕ Add Course</h3>
            <p>Create a new course and add it to your system.</p>
            <a href="{{ route('insertcourse') }}" class="btn btn-add">Add Course</a>
        </div>

        <!-- All Courses -->
        <div class="card">
            <h3>📚 All Courses</h3>
            <p>View and manage all available courses.</p>
            <a href="{{ route('courseview') }}" class="btn btn-view">View Courses</a>
        </div>

    </div>

</div>

@endsection
