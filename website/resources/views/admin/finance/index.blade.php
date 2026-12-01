<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Records - {{ $client->name }} | KdSecurity Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a', sidebar: '#111111' } } } } }
    </script>
</head>
<body class="bg-cyber-dark text-white font-sans flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-cyber-sidebar border-r border-cyber-blue/10 p-6 flex flex-col justify-between">
        <div>
            <div class="text-2xl font-bold mb-10 text-white">Kd<span class="text-cyber-blue">Security</span> <span class="text-xs bg-red-600 text-white px-2 py-0.5 rounded uppercase">Admin</span></div>
            <nav class="space-y-4">
                <a href="/admin" class="block p-3 text-cyber-blue hover:text-white transition underline-offset-2 hover:underline">← Back to All Clients</a>
                <a href="{{ route('admin.client-detail', $client->id) }}" class="block p-3 text-gray-400 hover:text-white transition">← Client Details</a>
                <a href="/admin/contact-requests" class="block p-3 text-gray-400 hover:text-white transition">Contact Requests</a>
                <a href="/dashboard" class="block p-3 text-gray-400 hover:text-white transition">Dashboard</a>
            </nav>
        </div>
        <div class="text-xs text-gray-500">
            Logged in as <span class="text-cyber-blue">{{ session('user.name') }}</span>
        </div>
        <a href="/logout" class="text-xs text-red-400 hover:text-red-300 mt-2">Logout</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold mb-1">Finance Records</h1>
                <p class="text-gray-400 text-sm mt-1">Client: <span class="text-cyber-blue font-medium">{{ $client->name }}</span></p>
            </div>
            <a href="{{ route('admin.finance.create', $client->id) }}" class="bg-cyber-blue text-black px-5 py-2 rounded-lg font-bold hover:bg-white transition">+ Add Invoice</a>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider mb-3">Total Invoiced</p>
                <p class="text-3xl font-bold text-cyber-blue">${{ number_format($records->sum('amount'), 2) }}</p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider mb-3">Paid</p>
                <p class="text-3xl font-bold text-green-400">${{ number_format($records->where('status', 'paid')->sum('amount'), 2) }}</p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider mb-3">Pending</p>
                <p class="text-3xl font-bold text-yellow-400">${{ number_format($records->where('status', 'pending')->sum('amount'), 2) }}</p>
            </div>
        </div>

        <!-- Records Table -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6">
            <h2 class="text-xl font-bold mb-6">Invoices</h2>
            @if(session('success'))
                <div class="bg-green-900/30 border border-green-700/50 text-green-400 px-4 py-3 rounded mb-6">{{ session('success') }}</div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="pb-4">Invoice #</th>
                            <th class="pb-4">Amount</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Due Date</th>
                            <th class="pb-4">Paid Date</th>
                            <th class="pb-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse($records as $record)
                            <tr>
                                <td class="py-4 font-semibold text-cyber-blue">{{ $record->invoice_number }}</td>
                                <td class="py-4">${{ number_format($record->amount, 2) }}</td>
                                <td class="py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($record->status === 'paid') bg-green-900/40 text-green-400 border border-green-700/50
                                        @elseif($record->status === 'pending') bg-yellow-900/40 text-yellow-400 border border-yellow-700/50
                                        @else bg-red-900/40 text-red-400 border border-red-700/50 @endif">
                                        {{ ucfirst($record->status) }}
                                    </span>
                                </td>
                                <td class="py-4 text-gray-300">{{ $record->due_date }}</td>
                                <td class="py-4 text-gray-400">{{ $record->paid_date ? $record->paid_date : '—' }}</td>
                                <td class="py-4 text-right space-x-2">
                                    <a href="{{ route('admin.finance.edit', [$client->id, $record->id]) }}" class="text-cyber-blue hover:underline text-sm">Edit</a>
                                    <form action="{{ route('admin.finance.destroy', [$client->id, $record->id]) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 hover:underline text-sm" onclick="return confirm('Delete this invoice?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">No finance records yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
