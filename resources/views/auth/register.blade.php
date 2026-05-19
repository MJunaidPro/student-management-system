<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Management Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', sans-serif;
    background:#0f172a;
    overflow:hidden;
}

/* Main Layout */

.main-container{
    display:flex;
    min-height:100vh;
}

/* Left Panel */

.left-panel{
    width:35%;
    background:linear-gradient(180deg,#1e293b,#0f172a);
    color:white;
    padding:60px 40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    box-shadow:5px 0 25px rgba(0,0,0,0.4);
}

.left-panel h1{
    font-size:42px;
    font-weight:bold;
    margin-bottom:20px;
}

.left-panel h1 span{
    color:#38bdf8;
}

.left-panel p{
    color:#cbd5e1;
    line-height:30px;
    margin-bottom:40px;
}

.features{
    list-style:none;
    padding:0;
}

.features li{
    margin:20px 0;
    font-size:18px;
}

.features li i{
    margin-right:12px;
    color:#38bdf8;
}

/* Right Panel */

.right-panel{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(rgba(15,23,42,0.75),rgba(15,23,42,0.75)),
    url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1200&auto=format&fit=crop');

    background-size:cover;
    background-position:center;
}

/* Register Card */

.register-card{
    width:430px;
    padding:40px;
    border-radius:25px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    box-shadow:0 10px 40px rgba(0,0,0,0.5);
    color:white;
}

.register-card h2{
    text-align:center;
    margin-bottom:10px;
    font-weight:bold;
}

.register-card p{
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
    box-shadow:0 0 12px rgba(56,189,248,0.4);
}

/* Button */

.btn-register{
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

.btn-register:hover{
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

/* Error */

.error-text{
    color:#fecaca;
    font-size:14px;
    margin-top:-10px;
    margin-bottom:10px;
}

/* Responsive */

@media(max-width:900px){

    .left-panel{
        display:none;
    }

    .register-card{
        width:90%;
    }

}

</style>

</head>

<body>

<div class="main-container">

    <!-- Left Side -->

    <div class="left-panel">

        <h1>
            Student<span>MS</span>
        </h1>

        <p>
            Create your account to access the Student Management System dashboard and manage students, teachers, attendance and courses professionally.
        </p>

        <ul class="features">

            <li>
                <i class="fa fa-user-graduate"></i>
                Student Records Management
            </li>

            <li>
                <i class="fa fa-book"></i>
                Courses & Subjects
            </li>

            <li>
                <i class="fa fa-calendar-check"></i>
                Attendance Tracking
            </li>

            <li>
                <i class="fa fa-chart-line"></i>
                Results & Reports
            </li>

            <li>
                <i class="fa fa-chalkboard-teacher"></i>
                Teacher Management
            </li>

        </ul>

    </div>

    <!-- Right Side -->

    <div class="right-panel">

        <div class="register-card">

            <form action="{{ route('Register_Submit') }}" method="post">

                @csrf

                <h2>Create Account</h2>

                <p>
                    Register your account to continue
                </p>

                <!-- Name -->

                <div class="input-group-custom">

                    <i class="fa fa-user"></i>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter Your Name"
                        value="{{ old('name') }}">

                </div>

                @error('name')
                    <div class="error-text">
                        {{ $message }}
                    </div>
                @enderror

                <!-- Email -->

                <div class="input-group-custom">

                    <i class="fa fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter Your Email"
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

                <button type="submit" class="btn-register">
                    Create Account
                </button>

                <!-- Links -->

                <div class="extra-links">

                    <a href="{{ route('login') }}">
                        Already have an account?
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
