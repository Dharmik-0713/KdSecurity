<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Invoice - {{ $client->name }} | KdSecurity Admin</title>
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
                <a href="{{ route('admin.finance.index', $client->id) }}" class="block p-3 text-gray-400 hover:text-white transition">← Back to Finance</a>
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
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-1">Edit Invoice</h1>
            <p class="text-gray-400 text-sm mt-1">Client: <span class="text-cyber-blue font-medium">{{ $client->name }}</span></p>
        </div>

        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-8 max-w-xl">
            <form action="{{ route('admin.finance.update', [$client->id, $record->id]) }}" method="POST" class="space-y-6">
                @csrf @method('PUT')

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Invoice Number</label>
                    <input type="text" name="invoice_number" required value="{{ old('invoice_number', $record->invoice_number) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('invoice_number')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Amount ($)</label>
                    <input type="number" name="amount" step="0.01" required value="{{ old('amount', $record->amount) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                    @error('amount')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Status</label>
                    <select name="status" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                        <option value="pending" {{ old('status', $record->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status', $record->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="overdue" {{ old('status', $record->status) === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs text-gray-400 uppercase mb-2">Due Date</label>
                        <input type="date" name="due_date" required value="{{ old('due_date', $record->due_date) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                        @error('due_date')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase mb-2">Paid Date</label>
                        <input type="date" name="paid_date" value="{{ old('paid_date', $record->paid_date) }}" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                        @error('paid_date')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-gray-400 uppercase mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">{{ old('description', $record->description) }}</textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <a href="{{ route('admin.finance.index', $client->id) }}" class="px-4 py-2 text-gray-400 hover:text-white rounded bg-gray-800 text-sm font-medium">Cancel</a>
                    <button type="submit" class="bg-cyber-blue text-black px-6 py-2 rounded-lg font-bold hover:bg-white transition">Update Invoice</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
