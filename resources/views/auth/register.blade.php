<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Duck In Library</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    {{-- CSS Asli lo --}}
    <link rel="stylesheet" href="{{ asset('css/loginregister.css') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
        }
        
        /* BOX UTAMA DENGAN SHADOW & BORDER TEBAL */
        .glass-card {
            background: rgba(255, 255, 255, 0.95); /* Lebih solid dikit biar kontras */
            backdrop-filter: blur(12px);
            
            /* BORDER TEBAL WARNA KUNING KHAS BEBEK */
            border: 4px solid #facc15; 
            
            /* SHADOW HITAM PEKAT BIAR JELAS PINGGIRANNYA */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
        }

        /* Shadow tambahan buat input biar dalem */
        .login-input-custom {
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="glass-card w-full max-w-md rounded-[50px] p-8 md:p-10 transition-all">
        
        {{-- Logo Bebek --}}
        <div class="text-center mb-6">
            <div class="inline-block p-1 bg-yellow-400 rounded-full shadow-lg mb-3">
                <img src="{{ asset('img/bebek.jpg') }}" alt="Logo" class="w-20 h-20 rounded-full object-cover border-4 border-white" />
            </div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tighter uppercase">Daftar Akun</h1>
            <div class="h-1 w-20 bg-yellow-400 mx-auto rounded-full mt-1"></div> {{-- Garis bawah judul --}}
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            
            {{-- Input Group --}}
            <div class="space-y-4">
                {{-- Nama --}}
                <div class="relative">
                    <span class="absolute inset-y-0 left-4 flex items-center text-yellow-600">
                        <i class="fas fa-user"></i>
                    </span>
                    <input name="name" type="text" placeholder="Nama Lengkap" value="{{ old('name') }}" required
                           class="login-input-custom w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 focus:border-yellow-400 focus:bg-white rounded-2xl outline-none transition-all font-bold text-sm">
                </div>

                {{-- Username --}}
                <div class="relative">
                    <span class="absolute inset-y-0 left-4 flex items-center text-yellow-600">
                        <i class="fas fa-at"></i>
                    </span>
                    <input name="username" type="text" placeholder="Username" value="{{ old('username') }}" required
                           class="login-input-custom w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 focus:border-yellow-400 focus:bg-white rounded-2xl outline-none transition-all font-bold text-sm">
                </div>

                {{-- Email --}}
                <div class="relative">
                    <span class="absolute inset-y-0 left-4 flex items-center text-yellow-600">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required
                           class="login-input-custom w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 focus:border-yellow-400 focus:bg-white rounded-2xl outline-none transition-all font-bold text-sm">
                </div>

                {{-- Password --}}
                <div class="grid grid-cols-2 gap-3">
                    <input name="password" type="password" placeholder="Password" required
                           class="login-input-custom w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 focus:border-yellow-400 focus:bg-white rounded-2xl outline-none transition-all font-bold text-sm">
                    <input name="password_confirmation" type="password" placeholder="Konfirmasi" required
                           class="login-input-custom w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 focus:border-yellow-400 focus:bg-white rounded-2xl outline-none transition-all font-bold text-sm">
                </div>
            </div>

            {{-- Tombol --}}
            <button type="submit" 
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-black py-4 rounded-2xl shadow-[0_10px_20px_rgba(250,204,21,0.4)] transition duration-300 transform hover:-translate-y-1 mt-4 text-sm tracking-widest uppercase border-b-4 border-yellow-600 active:border-b-0">
                DAFTAR SEKARANG
            </button>

            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-gray-500 hover:text-yellow-600 text-xs font-black uppercase tracking-widest transition">
                    Sudah punya akun? <span class="text-yellow-600 underline">Login</span>
                </a>
            </div>
        </form>
    </div>

</body>
</html>