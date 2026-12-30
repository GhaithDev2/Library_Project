<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #EAF3EF;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Arial, sans-serif;
    }

    .login-card {
        background-color: #FFFFFF;
        width: 100%;
        max-width: 430px;
        padding: 40px;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(40, 91, 77, 0.10);
    }

    .brand {
        color: #285B4D;
        font-size: 27px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 8px;
    }

    .brand-subtitle {
        color: #7A8982;
        text-align: center;
        font-size: 14px;
        margin-bottom: 30px;
    }

    .login-title {
        color: #343D39;
        text-align: center;
        font-size: 25px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .login-description {
        color: #89948F;
        text-align: center;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .form-label {
        color: #343D39;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 12px 15px;
        border-radius: 10px;
        border: 1px solid #D9E2DD;
    }

    .form-control:focus {
        border-color: #4D9B88;
        box-shadow: 0 0 0 3px rgba(77, 155, 136, 0.13);
    }

    .btn-login {
        background-color: #4D9B88;
        color: white;
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        margin-top: 12px;
        transition: 0.2s;
    }

    .btn-login:hover {
        background-color: #285B4D;
        color: white;
    }

    .book-icon {
        color: #4D9B88;
        font-size: 35px;
        text-align: center;
        margin-bottom: 10px;
    }
</style>


<div class="login-card">

    <div class="book-icon">
        <i class="bi bi-book-half"></i>
    </div>

    <div class="brand">Book Library</div>
    <div class="brand-subtitle">Library Management System</div>

    <h2 class="login-title">Welcome Back</h2>
    <p class="login-description">Login to manage your library</p>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <button type="submit" class="btn btn-login">
            Login
        </button>

    </form>

</div>



</body>
</html>
