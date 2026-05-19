<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Student Management System - Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Tailwind Dashboard -->
    <link href="./assets/css/soft-ui-dashboard-tailwind.css?v=1.0.5" rel="stylesheet" />

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.08);
            z-index: 999;
            overflow-y: auto;
            transition: 0.3s;
            border-radius: 0 20px 20px 0;
        }

        .sidebar-header {
            padding: 25px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 0 20px 0 0;
            color: white;
        }

        .sidebar-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 15px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            margin-bottom: 10px;
            border-radius: 14px;
            text-decoration: none;
            color: #64748b;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar-menu a:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .sidebar-menu i {
            font-size: 16px;
        }

        /* ================= MAIN ================= */

        .main-content {
            margin-left: 260px;
            padding: 25px;
            transition: 0.3s;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
        }

        /* ================= MOBILE ================= */

        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: #667eea;
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 10px;
        }

        @media(max-width:991px) {

            .sidebar {
                left: -260px;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }

            .menu-toggle {
                display: block;
            }
        }

        /* Scrollbar */

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <!-- MOBILE BUTTON -->

    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-header">
            <h5>Welcome</h5>
            <small>{{ Auth::user()->name }}</small>
        </div>

        <div class="sidebar-menu">

            <a href="{{ route('admin.index') }}" class="active">
                <i class="fas fa-home"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.alluser') }}">
                <i class="fas fa-users"></i>
                All Users
            </a>

            <a href="{{ route('coursepage') }}">
                <i class="fas fa-book"></i>
                All Courses
            </a>

            <a href="{{ route('teacherpage') }}">
                <i class="fas fa-chalkboard-teacher"></i>
                All Teachers
            </a>

            <a href="{{ route('profile') }}">
                <i class="fas fa-user"></i>
                Profile
            </a>

            <a href="{{ route('login') }}">
                <i class="fas fa-sign-in-alt"></i>
                Sign In
            </a>

            <a href="{{ route('register') }}">
                <i class="fas fa-user-plus"></i>
                Sign Up
            </a>
            <a href="{{ route('logout') }}">
                <i class="fas fa-user-plus"></i>
                Logout
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-0 font-weight-bold">Dashboard</h4>
            </div>

            <div class="d-flex align-items-center">

                <div class="mr-3">
                    <input type="text" class="form-control" placeholder="Search here...">
                </div>

                <i class="fas fa-bell fa-lg mr-3"></i>

                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                    width="45"
                    height="45"
                    class="rounded-circle">

            </div>

        </div>

        <!-- CONTENT -->

        <div class="dashboard-card">

            @yield('index')
            @yield('content')

        </div>

        <!-- FOOTER -->

        <footer class="mt-4 text-center text-muted">

            © {{ date('Y') }} Made By ❤️ Muhammad Junaid

        </footer>

    </main>

    <!-- JS -->

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>

    <!-- Bootstrap -->

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

</body>

</html>
