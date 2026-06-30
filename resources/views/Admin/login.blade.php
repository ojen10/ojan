<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            background: url("{{ asset('images/desa.jpg') }}") no-repeat center center;
            background-size: cover;
        }

        /* OVERLAY BIRU */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                rgba(0, 123, 255, 0.6),
                rgba(0, 0, 128, 0.7)
            );
        }

        /* CONTAINER LOGIN */
        .login-container {
            position: relative;
            z-index: 2;
            width: 320px;
            margin: auto;
            top: 50%;
            transform: translateY(-50%);
            padding: 30px;
            border-radius: 12px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus {
            border-color: #007bff;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #555;
        }

        /* RESPONSIVE */
        @media(max-width: 500px) {
            .login-container {
                width: 90%;
            }
        }
    </style>
</head>

<body>

    <!-- Overlay -->
    <div class="overlay"></div>

    <!-- Login Box -->
    <div class="login-container">
        <h2>Login</h2>

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Masuk</button>
        </form>

        <div class="footer">
            © 2026 Sistem Informasi Desa
        </div>
    </div>

</body>
</html>