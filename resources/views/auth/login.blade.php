<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Management Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: 'Segoe UI', sans-serif;
    background:#0f172a;
    height:100vh;
    overflow:hidden;
}

/* Main Layout */

.main-container{
    display:flex;
    height:100vh;
}

/* Sidebar */

.sidebar{
    width:320px;
    background:linear-gradient(180deg,#1e293b,#0f172a);
    color:white;
    padding:40px 30px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    box-shadow:5px 0 20px rgba(0,0,0,0.3);
}

.logo{
    font-size:32px;
    font-weight:bold;
    margin-bottom:10px;
}

.logo span{
    color:#38bdf8;
}

.sidebar p{
    color:#cbd5e1;
    margin-bottom:40px;
    line-height:28px;
}

.menu{
    list-style:none;
    padding:0;
}

.menu li{
    margin:20px 0;
    font-size:17px;
    color:#e2e8f0;
}

.menu li i{
    margin-right:12px;
    color:#38bdf8;
}

/* Login Area */

.login-section{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(rgba(15,23,42,0.7),rgba(15,23,42,0.7)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
}

/* Login Card */

.login-card{
    width:420px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    color:white;
}

.login-card h1{
    text-align:center;
    margin-bottom:10px;
    font-weight:bold;
}

.login-card p{
    text-align:center;
    color:#cbd5e1;
    margin-bottom:30px;
}

/* Inputs */

.input-group-custom{
    position:relative;
    margin-bottom:20px;
}

.input-group-custom i{
    position:absolute;
    top:16px;
    left:15px;
    color:#94a3b8;
}

.input-group-custom input{
    width:100%;
    padding:14px 14px 14px 45px;
    border:none;
    border-radius:12px;
    outline:none;
    background:rgba(255,255,255,0.12);
    color:white;
    transition:0.3s;
}

.input-group-custom input::placeholder{
    color:#cbd5e1;
}

.input-group-custom input:focus{
    background:rgba(255,255,255,0.18);
    box-shadow:0 0 10px rgba(56,189,248,0.4);
}

/* Button */

.btn-login{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#0ea5e9,#38bdf8);
    color:white;
    font-weight:bold;
    transition:0.3s;
    font-size:16px;
}

.btn-login:hover{
    transform:translateY(-2px);
    background:linear-gradient(90deg,#0284c7,#0ea5e9);
}

/* Links */

.extra-links{
    text-align:center;
    margin-top:20px;
}

.extra-links a{
    color:#cbd5e1;
    text-decoration:none;
    transition:0.3s;
}

.extra-links a:hover{
    color:white;
}

/* Alerts */

.alert{
    border-radius:10px;
    font-size:14px;
}

/* Error */

.error-text{
    color:#fecaca;
    font-size:14px;
    margin-top:-10px;
    margin-bottom:10px;
}

/* Responsive */

@media(max-width:900px){

    .sidebar{
        display:none;
    }

    .login-card{
        width:90%;
    }

}

</style>

</head>

<body>

<div class="main-container">

    <!-- Sidebar -->

    <div class="sidebar">

        <div>
            <div class="logo">
                Student<span>MS</span>
            </div>

            <p>
                Professional Student Management System Dashboard for managing students, teachers, courses, attendance and results.
            </p>

            <ul class="menu">
                <li><i class="fa fa-user-graduate"></i> Student Records</li>
                <li><i class="fa fa-book"></i> Courses Management</li>
                <li><i class="fa fa-chalkboard-teacher"></i> Teachers Panel</li>
                <li><i class="fa fa-calendar-check"></i> Attendance System</li>
                <li><i class="fa fa-chart-line"></i> Results & Reports</li>
            </ul>
        </div>

    </div>

    <!-- Login Section -->

    <div class="login-section">

        <div class="login-card">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success text-dark">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <h1>Welcome Back</h1>

            <p>
                Login to access your dashboard
            </p>

            <form action="{{ route('loginuser') }}" method="post">

                @csrf

                <!-- Email -->

                <div class="input-group-custom">
                    <i class="fa fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter Email"
                        value="{{ old('email') }}">
                </div>

                @error('email')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

                <!-- Password -->

                <div class="input-group-custom">
                    <i class="fa fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter Password">
                </div>

                @error('password')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

                <!-- Button -->

                <button type="submit" class="btn-login">
                    Login Dashboard
                </button>

                <!-- Links -->

                <div class="extra-links mt-3">

                    <a href="#">
                        Forgot Password?
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
