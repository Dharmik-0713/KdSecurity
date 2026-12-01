<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $client->name }} | Client File - KdSecurity Admin</title>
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
        <!-- Client Profile Header -->
        <div class="flex justify-between items-start mb-8 pb-6 border-b border-gray-800">
            <div>
                <div class="flex items-center space-x-3">
                    <h1 class="text-3xl font-bold">{{ $client->name }}</h1>
                    <span class="bg-cyber-blue/10 text-cyber-blue border border-cyber-blue/30 px-3 py-1 rounded-full text-xs font-semibold">{{ ucfirst($client->status) }} Client</span>
                </div>
                <p class="text-gray-400 text-sm mt-1">Package: <span class="text-white font-medium">{{ $client->package }}</span></p>
            </div>
            <div class="text-right">
                <span class="text-xs text-gray-400 uppercase tracking-wider block">Overall Account Progress</span>
                <div class="flex items-center justify-end space-x-2 mt-1">
                    <div class="relative w-12 h-12 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-gray-800" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            <path class="{{ $client->overall_progress >= 100 ? 'text-green-400' : 'text-cyber-blue' }} transition-all duration-1000 ease-out" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" stroke-dasharray="{{ $client->overall_progress }}, 100"/>
                        </svg>
                        <span class="absolute text-xs font-bold">{{ $client->overall_progress }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Total Contract Value</p>
                <p class="text-2xl font-bold mt-2 text-white">${{ number_format($client->total_contract_value, 2) }} <span class="text-xs font-normal text-gray-500">{{ $client->auditTargets->count() }} Targets Scope</span></p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Payment Received</p>
                <p class="text-2xl font-bold mt-2 text-green-400">${{ number_format($client->payment_received, 2) }} <span class="text-xs font-normal text-green-600">{{ $client->payment_received > 0 ? 'Paid' : 'Awaiting' }}</span></p>
            </div>
            <div class="bg-cyber-sidebar p-5 rounded-xl border border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">Remaining Balance</p>
                <p class="text-2xl font-bold mt-2 text-red-400">${{ number_format($client->remaining_balance, 2) }} <span class="text-xs font-normal text-red-500">{{ $client->remaining_balance > 0 ? 'Due post-audit' : 'Settled' }}</span></p>
            </div>
        </div>

        <!-- Client Credentials Management -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Login Credentials</h2>
                <button onclick="openCredentialsModal()" class="bg-cyber-blue text-black px-4 py-2 rounded-lg text-xs font-bold hover:bg-white transition">+ Generate / Reset Credentials</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-black/40 p-4 rounded-lg border border-gray-800">
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Email</p>
                    <p class="text-cyber-blue font-bold">{{ $client->email ?? 'Not set' }}</p>
                </div>
                <div class="bg-black/40 p-4 rounded-lg border border-gray-800">
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Status</p>
                    <p class="text-green-400 font-bold">{{ $client->email ? 'Credentials Available' : 'No Credentials' }}</p>
                </div>
            </div>

            @if(session('generated_password'))
                <div class="bg-yellow-900/30 border border-yellow-700/50 rounded-lg p-4 mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-yellow-400 font-bold text-sm">⚠ New Credentials Generated</span>
                        <button onclick="copyToClipboard('{{ session('generated_email') }}', '{{ session('generated_password') }}')" class="text-xs text-yellow-400 hover:text-yellow-300 underline">Copy Both</button>
                    </div>
                    <div class="space-y-2 text-sm font-mono bg-black/30 p-3 rounded">
                        <div><span class="text-gray-400">Email: </span><span class="text-white">{{ session('generated_email') }}</span></div>
                        <div><span class="text-gray-400">Password: </span><span class="text-white">{{ session('generated_password') }}</span></div>
                    </div>
                    <p class="text-[11px] text-yellow-500/80 mt-2">⚠ This password will only be shown once. Save it securely now.</p>
                </div>
            @endif
        </div>

        <!-- Credentials Modal -->
        <div id="credentialsModal" class="fixed inset-0 z-[60] flex items-center justify-center hidden">
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" onclick="closeCredentialsModal()"></div>

            <div class="bg-cyber-sidebar border border-cyber-blue/30 rounded-xl p-8 w-full max-w-md relative z-[61]">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white">Generate Client Credentials</h2>
                    <button onclick="closeCredentialsModal()" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <form action="{{ route('admin.client-detail.generate-credentials', $client->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wider">Client Name</label>
                        <input type="text" value="{{ $client->name }}" disabled class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm text-gray-400">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wider">Email Address</label>
                        <input type="email" name="new_email" value="{{ old('new_email', $client->email) }}" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wider">Password (leave blank to auto-generate)</label>
                        <input type="password" name="password" placeholder="Auto-generated password..." class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                        <p class="text-[10px] text-gray-500 mt-1">If left blank, a secure 12-character password will be automatically generated.</p>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeCredentialsModal()" class="px-4 py-2 text-gray-400 hover:text-white rounded bg-gray-800 text-sm font-medium">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-cyber-blue text-black font-bold text-sm rounded hover:bg-white transition">Save Credentials</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Target Domain Modal -->
        <div id="targetModal" class="fixed inset-0 z-[60] flex items-center justify-center hidden">
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" onclick="closeTargetModal()"></div>

            <div class="bg-cyber-sidebar border border-cyber-blue/30 rounded-xl p-8 w-full max-w-md relative z-[61]">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-white">Add Target Domain</h2>
                    <button onclick="closeTargetModal()" class="text-gray-400 hover:text-white">✕</button>
                </div>

                <form action="{{ route('admin.client-detail.add-target', $client->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wider">Target Domain / URL / IP</label>
                        <input type="text" name="name" required placeholder="e.g., api.clientdomain.com" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                    </div>

                    <div>
                        <label class="block text-xs text-gray-400 mb-1 uppercase tracking-wider">Asset Label / Type</label>
                        <input type="text" name="label" placeholder="e.g., REST API, Web App, Mobile Backend" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeTargetModal()" class="px-4 py-2 text-gray-400 hover:text-white rounded bg-gray-800 text-sm font-medium">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-cyber-blue text-black font-bold text-sm rounded hover:bg-white transition">Add Target</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openCredentialsModal() {
                document.getElementById('credentialsModal').classList.remove('hidden');
            }
            function closeCredentialsModal() {
                document.getElementById('credentialsModal').classList.add('hidden');
            }
            function openTargetModal() {
                document.getElementById('targetModal').classList.remove('hidden');
            }
            function closeTargetModal() {
                document.getElementById('targetModal').classList.add('hidden');
            }
            function copyToClipboard(email, password) {
                navigator.clipboard.writeText(`Email: ${email}\nPassword: ${password}`).then(() => {
                    alert('Credentials copied to clipboard!');
                });
            }
        </script>

        <!-- Multi-Target Assessment Status -->
        <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold">Target Domains Scope ({{ $client->auditTargets->count() }} Assets)</h2>
                    <p class="text-gray-400 text-xs mt-1">Generate intermediate or full vulnerability reports per target asset</p>
                    <p class="text-[11px] text-yellow-500/80 mt-2">⚠ Overall Account Progress reaches 100% only when every target asset is completed. Individual targets can be marked "Completed" without the account being closed.</p>
                </div>
                <button onclick="openTargetModal()" class="bg-cyber-blue text-black px-4 py-2 rounded-lg text-xs font-bold hover:bg-white transition">+ Add Target Domain</button>
            </div>

            <div class="space-y-4">
                @forelse($client->auditTargets as $target)
                    <div class="p-4 bg-black/40 border border-gray-800 rounded-xl flex items-center justify-between {{ $target->status !== 'completed' ? '' : 'opacity-100' }}">
                        <div class="flex items-center space-x-4">
                            @php
                                $targetBadgeColor = match($target->status) {
                                    'completed' => 'bg-green-500 text-green-500',
                                    'in_progress' => 'bg-yellow-500 text-yellow-500',
                                    default => 'bg-gray-600 text-gray-600',
                                };
                                $targetStatusText = match($target->status) {
                                    'completed' => 'Completed',
                                    'in_progress' => $target->progress . '% In Progress',
                                    default => 'Queued',
                                };
                            @endphp
                            <div class="w-3 h-3 rounded-full {{ $targetBadgeColor }} {{ $target->status === 'completed' ? 'animate-pulse' : '' }}"></div>
                            <div>
                                <p class="font-bold text-cyber-blue">{{ $target->name }} <span class="text-xs text-gray-500 ml-2">({{ $target->label }})</span></p>
                                <p class="text-xs text-gray-400">
                                    Vulnerabilities Found:
                                    <span class="text-red-400">{{ $target->critical }} Critical</span>,
                                    <span class="text-yellow-400">{{ $target->high }} High</span>,
                                    <span class="text-gray-400">{{ $target->medium }} Medium</span>,
                                    <span class="text-gray-500">{{ $target->low }} Low</span>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-6">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($target->status === 'completed') bg-green-900/40 text-green-400 border border-green-700/50
                                @elseif($target->status === 'in_progress') bg-yellow-900/40 text-yellow-400 border border-yellow-700/50
                                @else bg-gray-800 text-gray-400 @endif">
                                {{ $targetStatusText }}
                            </span>
                            @if($target->status === 'completed')
                                <a href="{{ route('admin.reports.create', ['clientId' => $client->id, 'targetId' => $target->id]) }}" class="bg-cyber-blue/10 border border-cyber-blue/40 text-cyber-blue px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-cyber-blue hover:text-black transition">Download Full Report</a>
                            @else
                                <a href="{{ route('admin.reports.create', ['clientId' => $client->id, 'targetId' => $target->id]) }}" class="bg-cyber-blue/10 border border-cyber-blue/40 text-cyber-blue px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-cyber-blue hover:text-black transition">Generate Interim Report</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-gray-500">No targets assigned to this client yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Close Account (End of Work) -->
        <div class="bg-cyber-sidebar rounded-xl border {{ $client->status === 'completed' ? 'border-green-700/50' : 'border-gray-800' }} p-6 mb-10">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">Close Account</h2>
                    <p class="text-gray-400 text-xs mt-1">
                        @if($client->status === 'completed')
                            This client's work is finished. All targets are completed and every report has been delivered to the client portal.
                        @else
                            Use this once all auditing work is finished. It marks every target as completed, sets progress to 100%, sets the account status to <span class="text-green-400">completed</span>, and releases all generated reports to the client portal.
                        @endif
                    </p>
                </div>
                @if($client->status === 'completed')
                    <span class="px-4 py-2 rounded-lg text-sm font-bold bg-green-900/40 text-green-400 border border-green-700/50 whitespace-nowrap">✓ Account Closed</span>
                @else
                    <form action="{{ route('admin.client-detail.complete', $client->id) }}" method="POST"
                          onsubmit="return confirm('Close this account and mark all work as complete? All generated reports will be released to the client.');">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-green-500 transition whitespace-nowrap">Mark All Work Complete &amp; Close Account</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- All Reports for this Client -->
        @php $clientReports = \App\Models\AuditReport::where('client_id', $client->id)->latest()->get(); @endphp
        @if($clientReports->isNotEmpty())
            <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10">
                <h2 class="text-xl font-bold mb-6">Generated Reports ({{ $clientReports->count() }})</h2>
                <div class="space-y-3">
                    @foreach($clientReports as $r)
                        <div class="p-4 bg-black/40 border border-gray-800 rounded-xl flex items-center justify-between">
                            <div>
                                <p class="font-bold text-cyber-blue">{{ $r->report_title }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $r->auditTarget->name ?? 'N/A' }} — Generated {{ $r->generated_at?->toFormattedDateString() ?? 'N/A' }}</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $r->status === 'sent' ? 'bg-cyber-blue/10 text-cyber-blue border border-cyber-blue/40' : 'bg-green-900/40 text-green-400 border border-green-700/50' }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                                <a href="{{ route('admin.reports.show', $r->id) }}" class="bg-gray-800 text-gray-300 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-gray-700 transition">View</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Finance Summary -->
        @php $financeRecords = $client->financeRecords()->latest()->get(); @endphp
        @if($financeRecords->isNotEmpty())
            <div class="bg-cyber-sidebar rounded-xl border border-gray-800 p-6 mb-10">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Finance Records ({{ $financeRecords->count() }})</h2>
                    <a href="{{ route('admin.finance.index', $client->id) }}" class="text-cyber-blue text-xs hover:underline">View All →</a>
                </div>
                <div class="space-y-3">
                    @foreach($financeRecords as $record)
                        <div class="p-4 bg-black/40 border border-gray-800 rounded-xl flex items-center justify-between">
                            <div>
                                <p class="font-bold text-cyber-blue">{{ $record->invoice_number }}</p>
                                <p class="text-xs text-gray-400 mt-1">${{ number_format($record->amount, 2) }} • {{ ucfirst($record->status) }} • Due {{ $record->due_date }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($record->status === 'paid') bg-green-900/40 text-green-400 border border-green-700/50
                                @elseif($record->status === 'pending') bg-yellow-900/40 text-yellow-400 border border-yellow-700/50
                                @else bg-red-900/40 text-red-400 border border-red-700/50 @endif">
                                {{ ucfirst($record->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

</body>
</html>
