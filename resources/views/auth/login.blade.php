<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Préstamos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen w-full flex items-center justify-center bg-slate-100 p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden my-auto transition-all duration-300 hover:shadow-2xl">
        <div class="h-2 w-full bg-[#269ad5] animate-pulse"></div>
        <div class="p-8 sm:p-10">
            <div class="text-center mb-8">
                <div class="mx-auto inline-flex items-center justify-center w-14 h-14 rounded-xl bg-[#269ad5]/15 text-[#269ad5] mb-4 animate-bounce">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight transition-transform duration-300 hover:scale-[1.02]">
                    Sistema de <span class="text-[#269ad5]">Préstamos</span>
                </h1>
                <p class="text-slate-500 text-sm mt-1.5">Inicia sesión en tu cuenta</p>
            </div>
            @if ($errors->any())
                <div class="mb-5 p-3.5 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg text-sm flex items-center gap-2.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-red-500 animate-bounce" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-slate-700 text-sm font-semibold mb-1.5">Correo electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@gmail.com" requiredautofocus
                        class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#269ad5] focus:ring-2 focus:ring-[#269ad5]/25 focus:-translate-y-0.5 transition-all duration-200">
                    </div>
                </div>
                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-slate-700 text-sm font-semibold mb-1.5">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" type="password" name="password"  placeholder="Ingresa tu contraseña"required
                        class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-[#269ad5] focus:ring-2 focus:ring-[#269ad5]/25 focus:-translate-y-0.5 transition-all duration-200">
                    </div>
                </div>
                <!-- Recordar sesión -->
                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#269ad5] focus:ring-[#269ad5] transition duration-150">
                        <span class="ml-2 text-sm text-slate-600">Recordar sesión</span>
                    </label>
                </div>
                <!-- Botón con movimiento en el ícono -->
                <button type="submit" class="group w-full bg-[#269ad5] hover:bg-[#1e82b5] hover:-translate-y-0.5 text-white font-semibold py-3 px-4 rounded-xl shadow-md hover:shadow-lg active:translate-y-0 active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer" >
                    <span>Iniciar sesión</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
            <div class="mt-4 pt-6 border-t border-slate-100 text-center space-y-4">
                <div class="flex items-center justify-center gap-3">
                    <a href="#" aria-label="Google" class="group inline-flex items-center justify-center w-10 h-10 rounded-full bg-slate-50 border border-slate-200 hover:border-[#269ad5]/50 hover:bg-[#269ad5]/10 hover:-translate-y-0.5 hover:scale-105 shadow-sm hover:shadow transition-all duration-200" >
                        <svg class="w-5 h-5 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.54-1.14 2.85-2.4 3.72v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.22z" />
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                        </svg>
                    </a>
                    <a href="#" aria-label="Facebook" class="group inline-flex items-center justify-center w-10 h-10 rounded-full bg-slate-50 border border-slate-200 hover:border-[#269ad5]/50 hover:bg-[#269ad5]/10 hover:-translate-y-0.5 hover:scale-105 shadow-sm hover:shadow transition-all duration-200" >
                        <svg class="w-5 h-5 text-[#1877F2] transition-transform duration-200 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </a>
                </div>
                <p class="text-slate-400 text-xs">
                    © {{ date('Y') }} Sistema de Préstamos
                </p>
            </div>
        </div>
    </div>
</body>
</html>