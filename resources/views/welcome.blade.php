<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome Page</title>

    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Modern Gradient Background */
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 350px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 600;
        }

        /* Button Container */
        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        button {
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
            padding: 0; /* Anchor covers full button area */
        }

        button a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: white;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Login Button Styling */
        .btn-login {
            background-color: #4e54c8;
        }

        .btn-login:hover {
            background-color: #3f44a3;
            transform: translateY(-2px);
        }

        /* Register Button Styling */
        .btn-register {
            background-color: #f8f9fa;
            border: 2px solid #4e54c8;
        }

        .btn-register a {
            color: #4e54c8;
        }

        .btn-register:hover {
            background-color: #4e54c8;
        }

        .btn-register:hover a {
            color: white;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Welcome</h1>

        <div class="btn-container">
            <button class="btn-login">
                <a href="{{route('login')}}">Login</a>
            </button>

            <button class="btn-register">
                <a href="{{route('register')}}">Register</a>
            </button>
        </div>
    </div>

</body>
</html>
