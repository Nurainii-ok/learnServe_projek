<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
        }
        .login-wrapper {
            height: 500px;
            max-width: 900px;
            margin: 50px auto;
            display: flex;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #fff;
        }
        .login-left {
            flex: 1;
            padding: 40px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            background: #fff;
            box-shadow: inset -3px 0 6px rgb(0 0 0 / 0.05);
        }
        .login-left h1 {
            font-weight: 600;
            margin-bottom: 25px;
            font-size: 1.5rem;
            color: #333;
            text-align: center;
        }
        .form-control {
            border-radius: 10px;
            padding-left: 40px;
            height: 44px;
            font-size: 0.9rem;
        }
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 18px;
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }
        .remember-forgot a {
            text-decoration: none;
            font-weight: 600;
            color: #0056b3;
        }
        .btn-login {
            background-color: #0056b3;
            border: none;
            color: white;
            padding: 10px 0;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-login:hover {
            background-color: #004494;
        }

        .login-right {
            flex: 1;
            background: linear-gradient(135deg, #004a99 0%, #0066ff 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 35px;
            font-weight: 600;
            border-radius: 0 12px 12px 0;
            box-shadow: inset 3px 0 6px rgb(255 255 255 / 0.15);
            text-align: center;
        }
        .login-right h2 {
            margin-bottom: 15px;
            font-size: 1.7rem;
        }
        .login-right p {
            margin-bottom: 25px;
            font-weight: 400;
            font-size: 1rem;
        }
        .btn-signup {
            background-color: #003d99;
            border: none;
            color: white;
            padding: 10px 35px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        .btn-signup:hover {
            background-color: #002d70;
            text-decoration: none;
            color: white;
        }
    </style>
    <!-- Icon CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
    <div class="container">
        <div class="login-wrapper">
            <!-- Left side login form -->
            <div class="login-left">
                <h1>Login please</h1>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($errors->has('loginError'))
                    <div class="alert alert-danger">
                        {{ $errors->first('loginError') }}
                    </div>
                @endif

                <form action="" method="POST" novalidate>
                    @csrf
                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" value="{{ old('email') }}" name="email" placeholder="Input your user ID or Email" class="form-control" />
                    </div>
                    <div class="input-group">
                        <i class="fa-solid fa-key input-icon"></i>
                        <input type="password" name="password" placeholder="Input your password" class="form-control" />
                    </div>

                    <div class="remember-forgot">
                        <div>
                            <input type="checkbox" id="remember" name="remember" />
                            <label for="remember" class="ms-1" style="user-select:none;">Remember me</label>
                        </div>
                        <div>
                            <a href="#" tabindex="-1">Forgot Password?</a>
                        </div>
                    </div>

                    <button type="submit" class="btn-login w-100"><i class="fa-solid fa-right-to-bracket me-2"></i>Log In</button>
                </form>
            </div>

            <!-- Right side welcome panel -->
            <div class="login-right">
                <h2>WELCOME!</h2>
                <p>Enter your details and start journey with us</p>
                <a href="#" class="btn-signup">SIGNUP</a>
            </div>
        </div>
    </div>
</body>
</html>
