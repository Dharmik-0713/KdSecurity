<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login | KdSecurity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a' } } } } }
    </script>
</head>
<body class="bg-cyber-dark text-white font-sans h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8 border border-cyber-blue/25 bg-black/40 rounded-xl">
        <h1 class="text-2xl font-bold text-cyber-blue mb-6 text-center">Client Login</h1>

        @if($errors->any())
            <div class="bg-red-900/40 border border-red-700/50 text-red-400 p-3 rounded-lg text-sm mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-xs text-gray-400 mb-1">Email</label>
                <input type="email" name="email" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
            </div>
            <div class="mb-6">
                <label class="block text-xs text-gray-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
            </div>
            <button type="submit" class="w-full bg-cyber-blue text-black font-bold text-sm uppercase py-3 rounded-lg hover:bg-white transition">Login</button>
        </form>

        <div class="mt-8 text-center">
            <a href="/admin/login" class="text-cyber-blue hover:text-white text-sm">← Admin Login</a>
                <a href="{{ route('password.request') }}" class="text-cyber-blue hover:text-white text-sm ml-2">Forgot Password</a>
        </div>
    </div>
</body>
</html>