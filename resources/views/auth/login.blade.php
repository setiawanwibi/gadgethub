<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login GadgetHub</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .card {
            display: flex;
            width: 900px;
            height: 500px;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .image-section {
            flex: 1;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #ddd;
            padding: 20px;
        }
        .image-section img {
            width: 90%;
            border-radius: 10px;
        }
        .form-section {
            flex: 1;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .logo-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #e53935;
            object-fit: cover;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #111;
            margin-bottom: 8px;
        }
        .logo span {
            color: #e53935;
        }
        p {
            margin-bottom: 25px;
            color: #555;
            font-size: 15px;
        }
        form input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        form button {
            background-color: #e53935;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .bottom-links {
            display: flex;
            justify-content: space-between;
            margin-top: 14px;
            font-size: 13px;
        }
        .bottom-links a {
            text-decoration: none;
            color: #e53935;
        }
        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #444;
        }
        .register-text a {
            color: #e53935;
            text-decoration: none;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .card {
                flex-direction: column;
                width: 95%;
                height: auto;
            }
            .image-section {
                border-right: none;
                border-bottom: 1px solid #ddd;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <div class="image-section">
        <img src="{{ asset('images/gadgethub.jpg') }}" alt="Gadget Store">
    </div>
    <div class="form-section">
        <img src="{{ asset('images/logo gadgethub.png') }}" alt="Logo GH" class="logo-image">
        <div class="logo">Login Gadget<span>Hub</span></div>
        <p>Masukkan akun anda</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
        </form>

        <div class="register-text">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>
    </div>
</div>

</body>
</html>
