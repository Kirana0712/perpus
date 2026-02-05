<?php 
    $pesan = ""; 
    if (isset($_POST['login'])) {
        $username=$_POST['username'];
        $password=$_POST['password'];

        if ($username=="kirana" && $password=="0707") {
            setcookie('login', "oke", time() + 3600, "/");

            header("location:./");
            exit;

        }else{
            $pesan="
                <div class='text-danger bg-danger-subtle px-4 py-3 rounded'>
                username dan password salah!
                </div>
            ";
        }
        
    }
 ?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .library-bg {
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
    </style>
</head>
<body class="library-bg min-h-screen flex items-center justify-center p-6 relative">

    <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm"></div>

    <div class="relative bg-white/95 backdrop-blur-md w-full max-w-md p-10 rounded-[2.5rem] shadow-2xl">
        
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center shadow-lg mb-4 transform -rotate-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">E-Library Access</h2>
            <p class="text-gray-500 text-sm italic text-center px-4">"Temukan inspirasi dalam setiap lembar halaman"</p>
        </div>
        
        <form action="" method="POST">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Username</label>
                <div class="relative">
                    <input type="text" placeholder="Masukkan username Anda" 
                        class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all bg-white shadow-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Pasword</label>
                <div class="relative">
                    <input type="password" placeholder="••••••••" 
                        class="w-full px-5 py-3.5 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all bg-white shadow-sm">
                </div>
            </div>

            <button type="submit" 
                class="btn-gradient w-full text-white py-4 rounded-2xl font-bold text-lg shadow-lg hover:shadow-emerald-200 transition-all active:scale-95 mt-2">
                Login
            </button>

            <div class="relative flex items-center py-4">
                <div class="flex-grow border-t border-gray-100"></div>
                <span class="flex-shrink mx-4 text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">Atau</span>
                <div class="flex-grow border-t border-gray-100"></div>
            </div>

            <button type="button" 
                class="w-full flex items-center justify-center gap-3 bg-white border border-gray-200 py-3.5 rounded-2xl hover:bg-gray-50 transition-all font-semibold text-gray-700 shadow-sm active:scale-95">
                <svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1