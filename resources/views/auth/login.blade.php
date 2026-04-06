<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Login Admin - Perpustakaan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('css/loginregister.css') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="container1">
        <div class="container2">
            <img alt="Logo Duck" class="logo-duck" src="{{ asset('img/bebek.jpg') }}"/>
            
            <h1 class="judul-hal">Login Admin</h1>

            <form action="{{ route('login') }}" class="login-form" method="POST">
                @csrf <input class="login-input" 
                       name="email" 
                       placeholder="Username atau Email" 
                       value="{{ old('email') }}" 
                       required 
                       type="text" 
                       autofocus/>
                
                @error('email')
                    <p style="color: red; font-size: 12px; margin-top: -10px; margin-bottom: 10px;">{{ $message }}</p>
                @enderror

                <input class="login-input password" 
                       name="password" 
                       placeholder="Password" 
                       required 
                       type="password"/>
                
                @error('password')
                    <p style="color: red; font-size: 12px; margin-top: -10px; margin-bottom: 10px;">{{ $message }}</p>
                @enderror

                <button class="tombol-login" type="submit">
                    LOGIN
                </button>
                
                <div style="margin-top: 20px;">
                    <a href="{{ route('register') }}" class="text-link">Belum punya akun? Daftar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>