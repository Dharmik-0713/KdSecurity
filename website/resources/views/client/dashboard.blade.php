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
                <a href="/client/dashboard" class="block p-3 rounded-lg transition {{ request()->routeIs('client.dashboard') ? 'bg-cyber-blue/10 text-cyber-blue border-l-2 border-cyber-blue' : 'text-gray-400 hover:text-cyber-blue' }}">Overview & Targets</a>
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
                            <th class="pb-4">Label</th>
                            <th class="pb-4">Vulnerabilities</th>
                            <th class="pb-4">Progress</th>
                            <th class="pb-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-sm">
                        @forelse($client->auditTargets as $target)
                            <tr>
                                <td class="py-4 font-semibold">{{ $target->name }}</td>
                                <td class="py-4 text-gray-400 uppercase text-xs">{{ $target->label ?? '—' }}</td>
                                <td class="py-4 text-xs">
                                    <span class="text-red-400">{{ $target->critical }}C</span>
                                    <span class="text-yellow-400 ml-1">{{ $target->high }}H</span>
                                    <span class="text-gray-400 ml-1">{{ $target->medium }}M</span>
                                    <span class="text-gray-500 ml-1">{{ $target->low }}L</span>
                                </td>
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
                @forelse($client->auditReports as $report)
                    <div class="p-4 bg-black/40 border border-gray-800 rounded-xl flex items-center justify-between">
                        <div>
                            <p class="font-bold text-cyber-blue">{{ $report->report_title }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                Target: {{ $report->auditTarget->name ?? 'N/A' }} |
                                <span class="text-red-400">{{ $report->critical_count }} Critical</span>,
                                <span class="text-yellow-400">{{ $report->high_count }} High</span>,
                                <span class="text-gray-400">{{ $report->medium_count }} Medium</span>,
                                <span class="text-gray-500">{{ $report->low_count }} Low</span>
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($report->status === 'generated') bg-green-900/40 text-green-400 border border-green-700/50
                                @elseif($report->status === 'sent') bg-cyber-blue/10 text-cyber-blue border border-cyber-blue/40
                                @else bg-gray-800 text-gray-400 @endif">
                                {{ ucfirst($report->status) }}
                            </span>
                            <a href="{{ route('client.reports.show', $report->id) }}" target="_blank" class="bg-cyber-blue/10 border border-cyber-blue/40 text-cyber-blue px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-cyber-blue hover:text-black transition">View Report</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No reports generated yet. Reports will appear here once audits are finalized.</p>
                @endforelse
            </div>
        </div>
        <!-- Account Status -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mt-10">
            <h2 class="text-xl font-bold mb-4">Account Status</h2>
            <div class="flex flex-wrap gap-8">
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider">Overall Progress</p>
                    <p class="text-2xl font-bold text-cyber-blue mt-1">{{ $client->overall_progress }}%</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider">Account Status</p>
                    <p class="text-2xl font-bold mt-1 uppercase {{ $client->status === 'completed' ? 'text-green-400' : 'text-cyber-blue' }}">{{ $client->status }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs uppercase tracking-wider">Assets Audited</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ $client->auditTargets->count() }}</p>
                </div>
            </div>

            @if($client->status === 'completed')
                <div class="mt-6 p-4 bg-green-900/30 border border-green-700/50 rounded-lg">
                    <p class="text-green-400 font-bold text-sm">✓ Your engagement with KdSecurity is complete.</p>
                    <p class="text-green-400/70 text-xs mt-1">All audit reports are available above for download. Thank you for working with us.</p>
                </div>
            @endif
        </div>
    </main>

</body>
</html>