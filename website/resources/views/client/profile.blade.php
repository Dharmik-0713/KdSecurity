<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings | KdSecurity Client Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a', sidebar: '#111111' } } } } }
    </script>
</head>
<body class="bg-cyber-dark text-white font-sans flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-cyber-sidebar border-r border-cyber-blue/10 p-6 flex flex-col justify-between">
        <div>
            <div class="text-2xl font-bold mb-10 text-white">Kd<span class="text-cyber-blue">Security</span> <span class="text-xs bg-cyber-blue text-black px-2 py-0.5 rounded uppercase font-bold">Portal</span></div>
            <nav class="space-y-4">
                <a href="/client/dashboard" class="block p-3 rounded-lg transition {{ request()->routeIs('client.dashboard') ? 'bg-cyber-blue/10 text-cyber-blue border-l-2 border-cyber-blue' : 'text-gray-400 hover:text-cyber-blue' }}">← Back to Dashboard</a>
                <a href="/client/profile" class="block p-3 rounded-lg transition {{ request()->routeIs('client.profile.*') ? 'bg-cyber-blue/10 text-cyber-blue border-l-2 border-cyber-blue' : 'text-gray-400 hover:text-cyber-blue' }}">Profile Settings</a>
            </nav>
        </div>
        <div>
            <div class="text-xs text-gray-500 mb-2">
                Logged in as <span class="text-cyber-blue">{{ $client->name }}</span>
            </div>
            <a href="/logout" class="text-xs text-red-400 hover:text-red-300 block">Logout</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10 overflow-y-auto">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Profile Settings</h1>
                <p class="text-gray-400 text-sm mt-1">Update your account information and change your password.</p>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900/30 border border-green-700/50 text-green-400 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-900/30 border border-red-700/50 text-red-400 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Information -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10 max-w-2xl">
            <h2 class="text-xl font-bold mb-6">Account Information</h2>

            <form action="{{ route('client.profile.update') }}" method="POST" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Full Name</label>
                    <input type="text" name="name" required value="{{ old('name', $client->name) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email', $client->email) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Domain</label>
                    <input type="text" name="domain" value="{{ old('domain', $client->domain) }}" placeholder="e.g. clientdomain.com" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                    @error('domain')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-cyber-blue text-black px-6 py-2 rounded-lg font-bold hover:bg-white transition">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 max-w-2xl">
            <h2 class="text-xl font-bold mb-6">Change Password</h2>

            <form action="{{ route('client.profile.password') }}" method="POST" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Current Password</label>
                    <input type="password" name="current_password" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('current_password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">New Password</label>
                    <input type="password" name="password" required minlength="8" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    <p class="text-[11px] text-gray-500 mt-1">Your new password must be at least 8 characters long.</p>
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('password_confirmation')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-cyber-blue text-black px-6 py-2 rounded-lg font-bold hover:bg-white transition">Change Password</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
