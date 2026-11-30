<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | KdSecurity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a' } } } } }
    </script>
</head>
<body class="bg-cyber-dark text-white font-sans antialiased">
    <!-- Navigation -->
    <nav class="flex items-center justify-between p-6 bg-black/50 backdrop-blur-md border-b border-cyber-blue/20">
        <div class="text-2xl font-bold tracking-tighter text-cyber-blue"><a href="/">Kd<span class="text-white">Security</span></a></div>
        <div class="space-x-8 text-sm uppercase tracking-widest flex items-center">
            <a href="/" class="hover:text-cyber-blue transition">Home</a>
            <a href="/services" class="hover:text-cyber-blue transition">Services</a>
            <a href="/portfolio" class="text-cyber-blue font-bold border-b-2 border-cyber-blue pb-1">Portfolio</a>

            <a href="/contact" class="bg-cyber-blue text-black px-6 py-2 rounded-full font-bold hover:bg-white transition">Get Audit</a>
        </div>
    </nav>

    <!-- Portfolio Header -->
    <section class="py-16 text-center px-6">
        <h1 class="text-5xl font-black mb-4">OUR <span class="text-cyber-blue">PORTFOLIO</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">Live view of security audits we have delivered. Track what's completed, in progress, and pending.</p>
    </section>

    <!-- Stats -->
    <section class="py-6 px-10 max-w-6xl mx-auto grid md:grid-cols-4 gap-6 mb-10">
        <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider">Total Projects</p>
            <p class="text-3xl font-bold mt-2 text-cyber-blue">{{ $total }}</p>
        </div>
        <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider">Completed</p>
            <p class="text-3xl font-bold mt-2 text-green-400">{{ $completed }}</p>
        </div>
        <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider">In Progress</p>
            <p class="text-3xl font-bold mt-2 text-yellow-400">{{ $inProgress }}</p>
        </div>
        <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider">Pending</p>
            <p class="text-3xl font-bold mt-2 text-gray-400">{{ $pending }}</p>
        </div>
    </section>

    <!-- Projects Grid -->
    <section class="py-6 px-10 max-w-6xl mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-20">
        @forelse($projects as $project)
            <div class="p-6 border border-cyber-blue/20 rounded-xl bg-black/30 hover:border-cyber-blue transition flex flex-col">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-bold text-white">{{ $project->name }}</h3>
                    @if($project->status === 'completed')
                        <span class="text-xs font-bold px-2 py-1 rounded bg-green-900/40 text-green-400 border border-green-700/50">COMPLETED</span>
                    @elseif($project->status === 'active')
                        <span class="text-xs font-bold px-2 py-1 rounded bg-yellow-900/40 text-yellow-400 border border-yellow-700/50">IN PROGRESS</span>
                    @else
                        <span class="text-xs font-bold px-2 py-1 rounded bg-gray-800 text-gray-400 border border-gray-700">PENDING</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mb-4">{{ $project->domain }}</p>
                <p class="text-sm text-gray-400 mb-4 flex-1">{{ $project->package ?? 'Standard Audit' }}</p>

                <!-- Progress Bar -->
                <div class="mb-2">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Progress</span>
                        <span>{{ $project->overall_progress }}%</span>
                    </div>
                    <div class="w-full bg-gray-800 rounded-full h-2">
                        <div class="bg-cyber-blue h-2 rounded-full transition-all" style="width: {{ $project->overall_progress }}%"></div>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-3">Started: {{ $project->created_at->format('d M Y') }}</p>
            </div>
        @empty
            <div class="col-span-full text-center py-20 text-gray-500">
                No projects yet. Be the first to get audited!
            </div>
        @endforelse
    </section>

    <!-- Footer -->
    <footer class="text-center py-10 text-gray-500 text-sm border-t border-gray-900 mt-20">
        &copy; 2026 KdSecurity. All rights reserved.
    </footer>
</body>
</html>
