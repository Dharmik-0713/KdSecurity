<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | KdSecurity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        cyber: {
                            blue: '#00f2ff',
                            dark: '#0a0a0a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@400;600&display=swap');
        .font-cyber { font-family: 'Orbitron', 'Rajdhani', sans-serif; }
    </style>
</head>
<body class="bg-cyber-dark text-white font-sans antialiased min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 p-6 bg-black/60 backdrop-blur-md border-b border-cyber-blue/20">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4">
            <div class="text-2xl font-black tracking-tighter text-cyber-blue font-cyber">
                Kd<span class="text-white">Security</span>
            </div>
            <a href="/login" class="text-sm text-gray-300 hover:text-cyber-blue transition">← Back to Login</a>
        </div>
    </nav>

    <!-- Reset Password Form -->
    <section class="flex-1 flex items-center justify-center px-4 pt-20">
        <div class="max-w-md w-full bg-black/40 backdrop-blur-md p-8 rounded-2xl border border-cyber-blue/20 shadow-[0_0_30px_rgba(0,242,255,0.1)]">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-black font-cyber mb-2 text-cyber-blue">Reset Password</h1>
                <p class="text-gray-400 text-sm">Enter your email to receive a reset link</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-900/20 border border-red-700/50">
                    <ul class="text-sm text-red-300 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-6 p-4 rounded-lg bg-green-900/20 border border-green-700/50 text-sm text-green-300">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 rounded-lg bg-black/50 border border-cyber-blue/30 text-white focus:border-cyber-blue focus:outline-none focus:ring-1 focus:ring-cyber-blue transition"
                           placeholder="admin@kdsecurity.com"
                           value="{{ old('email') }}">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Account Type</label>
                    <select name="user_type" class="w-full px-4 py-3 rounded-lg bg-black/50 border border-cyber-blue/30 text-white focus:border-cyber-blue focus:outline-none focus:ring-1 focus:ring-cyber-blue transition">
                        <option value="admin">Admin Account</option>
                        <option value="client">Client Account</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full py-4 bg-cyber-blue text-black font-bold rounded-lg hover:bg-white transition-all glow transform hover:scale-105 font-cyber uppercase tracking-widest">
                    Send Reset Link
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-400">
                    Already have access?
                    <a href="/login" class="text-cyber-blue hover:text-white font-medium">Login here</a>
                </p>
            </div>
        </div>
    </section>

</body>
</html>