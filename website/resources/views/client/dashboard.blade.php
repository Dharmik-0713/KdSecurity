<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard | KdSecurity</title>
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
                <a href="/client/dashboard" class="block p-3 bg-cyber-blue/10 text-cyber-blue rounded-lg border-l-2 border-cyber-blue">Overview & Targets</a>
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
                <h1 class="text-3xl font-bold">Welcome, {{ $client->name }}</h1>
                <p class="text-gray-400 text-sm mt-1">Domain: <span class="text-cyber-blue">{{ $client->domain }}</span> | Package: <span class="text-cyber-blue">{{ $client->package }}</span></p>
            </div>
            <div class="text-right">
                <span class="text-xs text-gray-400 uppercase tracking-wider block">Overall Progress</span>
                <span class="text-2xl font-bold text-cyber-blue">{{ $client->overall_progress }}%</span>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Contract Value</p>
                <p class="text-3xl font-bold mt-2 text-white">₹{{ number_format($client->total_contract_value) }}</p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Payment Received</p>
                <p class="text-3xl font-bold mt-2 text-green-400">₹{{ number_format($client->payment_received) }}</p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Status</p>
                <p class="text-3xl font-bold mt-2 text-cyber-blue uppercase">{{ $client->status }}</p>
            </div>
        </div>

        <!-- Audit Targets Table -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10">
            <h2 class="text-xl font-bold mb-6">Assigned Audit Targets</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="pb-4">Target Name</th>
                            <th class="pb-4">Type</th>
                            <th class="pb-4">Endpoint / IP</th>
                            <th class="pb-4">Progress</th>
                            <th class="pb-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-sm">
                        @forelse($client->auditTargets as $target)
                            <tr>
                                <td class="py-4 font-semibold">{{ $target->name }}</td>
                                <td class="py-4 text-gray-400 uppercase text-xs">{{ $target->type }}</td>
                                <td class="py-4 text-cyber-blue font-mono text-xs">{{ $target->endpoint }}</td>
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-32 bg-gray-800 rounded-full h-2">
                                            <div class="bg-cyber-blue h-2 rounded-full" style="width: {{ $target->progress }}%"></div>
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $target->progress }}%</span>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <span class="px-2.5 py-1 rounded text-xs font-bold uppercase {{ $target->status === 'completed' ? 'bg-green-900/40 text-green-400 border border-green-700/50' : ($target->status === 'in_progress' ? 'bg-yellow-900/40 text-yellow-400 border border-yellow-700/50' : 'bg-gray-800 text-gray-400') }}">
                                        {{ str_replace('_', ' ', $target->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">No audit targets assigned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Audit Reports -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold mb-6">Security Audit Reports</h2>
            <div class="space-y-4">
                <p class="text-gray-500 text-sm">No reports generated yet. Reports will appear here once audits are finalized.</p>
            </div>
        </div>
    </main>

</body>
</html>