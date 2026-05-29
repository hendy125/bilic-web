<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — BILiC</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { primary: { DEFAULT:'#0f766e', dark:'#0d5c56', 50:'#f0fdfa', 100:'#ccfbf1', 900:'#134e4a' }, accent: { DEFAULT:'#d97706' } }, fontFamily: { serif: ['"DM Serif Display"',  'serif'], sans: ['"DM Sans"', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', system-ui, sans-serif; }
        .font-serif { font-family: 'DM Serif Display', serif; }
        .form-input { width:100%; padding:0.75rem 1rem; border:1.5px solid #e5e7eb; border-radius:12px; font-size:0.9rem; outline:none; transition:border-color 0.2s, box-shadow 0.2s; }
        .form-input:focus { border-color:#0f766e; box-shadow:0 0 0 3px rgba(15,118,110,0.15); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-900 via-primary to-primary-dark flex items-center justify-center p-4">

    <div class="w-full max-w-sm">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-4">
                @if($siteLogo)
                    <img src="{{ $siteLogo }}"
                         alt="BILiC – Bandung Independent Living Center"
                         class="h-20 w-20 object-cover rounded-2xl mx-auto">
                @else
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto backdrop-blur-sm">
                        <span class="text-white font-serif text-2xl font-bold">B</span>
                    </div>
                @endif
            </div>
            <h1 class="font-serif text-3xl text-white">Admin BILiC</h1>
            <p class="text-white/50 text-sm mt-1">Bandung Independent Living Center</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-3xl p-8 shadow-2xl shadow-black/30">
            <h2 class="font-semibold text-gray-900 text-lg mb-1">Masuk ke Panel Admin</h2>
            <p class="text-gray-500 text-sm mb-6">Gunakan akun admin yang sudah terdaftar.</p>

            @if(session('success'))
            <div class="flex items-center gap-2 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="flex items-center gap-2 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm mb-5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-input @error('email') border-red-400 @enderror"
                           placeholder="admin@bilic-indonesia.org" autocomplete="email" required>
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                               class="form-input pr-10 @error('password') border-red-400 @enderror"
                               placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-primary rounded">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary-dark transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-white/40 text-xs mt-6">
            © {{ date('Y') }} BILiC — Yayasan Muara Hati
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
