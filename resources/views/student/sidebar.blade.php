<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>

    <!-- Bootstrap -->

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fe;
            overflow-x: hidden;
        }

        /* Sidebar */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #4f46e5, #7c3aed);
            color: white;
            padding-top: 20px;
            left: 0;
            top: 0;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 10px;
            margin: 5px 10px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .sidebar i {
            margin-right: 10px;
        }

        /* Main Content */

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        /* Topbar */

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        /* Card */

        .card {
            border-radius: 18px;
        }

        /* Mobile */

        @media(max-width:768px){

            .sidebar{
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content{
                margin-left: 0;
            }
        }
    </style>

</head>

<body>

    <!-- Sidebar -->

    <div class="sidebar">

        <h3>Student Panel</h3>

        <a href="#">
            <i class="fas fa-home"></i>
            Dashboard
        </a>

        <a href="#">
            <i class="fas fa-user-check"></i>
            Attendance
        </a>

        <a href="#">
            <i class="fas fa-chart-line"></i>
            Progress
        </a>

        <a href="#">
            <i class="fas fa-tasks"></i>
            Tasks
        </a>

        <a href="#">
            <i class="fas fa-book"></i>
            Courses
        </a>

        <a href="#">
            <i class="fas fa-user"></i>
            Profile
        </a>

        <a href="{{ route('logout') }}">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>

    </div>

    <!-- Main Content -->

    <div class="main-content">

        <!-- Topbar -->

        <div class="topbar d-flex justify-content-between">

            <h4>
                Welcome,
                {{ Auth::user()->name }}
            </h4>

            <div>
                <i class="fas fa-bell"></i>
            </div>

        </div>

        @yield('content')

    </div>

</body>

</html>
