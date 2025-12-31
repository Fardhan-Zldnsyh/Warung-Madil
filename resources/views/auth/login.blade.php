<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - E-Store</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
        }

        .left {
            width: 50%;
            background: linear-gradient(135deg, #5177ff, #4fc3f7);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
        }

        .left img {
            width: 200px;
            margin-bottom: 20px;
        }

        .left p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .left .signup-btn {
            background-color: white;
            color: #5177ff;
            padding: 12px 40px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        .right {
            width: 50%;
            background: #f0f4ff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 80%;
            max-width: 400px;
        }

        .form-container h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .form-container label {
            display: block;
            margin-bottom: 6px;
            color: #34495e;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .form-container .forgot {
            display: block;
            margin-bottom: 20px;
            font-size: 14px;
            color: #3498db;
            text-align: right;
            text-decoration: none;
        }

        .form-container button {
            width: 100%;
            background: #5177ff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        .estore-logo {
            font-size: 24px;
            font-weight: bold;
            color: #5177ff;
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            justify-content: center
        }

        .estore-logo i {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="left">
        <p>Get access to your Orders,<br>Wishlist and Recommendations</p>
        <a href="{{ route('register') }}">
            <button class="signup-btn">SIGN UP</button>
        </a>
    </div>
    <div class="right">
        <div class="form-container">
            <div class="estore-logo">
                 <span>Warung Madil</span>
            </div>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <label for="email">EMAIL</label>
                <input type="email" id="email" name="email" placeholder="name@addressmail.com" required>

                <label for="password">PASSWORD</label>
                <input type="password" id="password" name="password" required>

                <a href="#" class="forgot">Forgot password?</a>

                <button type="submit">LOG IN</button>
            </form>
        </div>
    </div>
</body>
</html>

