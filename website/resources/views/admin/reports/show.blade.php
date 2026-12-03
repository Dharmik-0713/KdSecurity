<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Audit Report: {{ $report->report_title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a', sidebar: '#111111' } } } } }</script>
</head>
<body class="bg-cyber-dark text-white p-10">
    <div class="max-w-3xl mx-auto bg-cyber-sidebar p-8 rounded-xl border border-gray-800">
        <h1 class="text-2xl font-bold text-cyber-blue mb-6">Audit Report: {{ $report->report_title }}</h1>
        <p class="text-gray-400 mb-6">Client: <span class="text-white">{{ $report->client->name }}</span> | Target: <span class="text-white">{{ $report->auditTarget->name }}</span></p>

        <div class="mb-6 bg-black/40 p-4 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Summary</h2>
            <p class="text-gray-300">{{ $report->summary }}</p>
            <div class="grid grid-cols-3 gap-4 mt-4">
                <div class="bg-red-900/30 border border-red-700 p-3 rounded">
                    <h3 class="text-lg font-bold text-red-400">Critical: {{ $report->critical_count }}</h3>
                </div>
                <div class="bg-yellow-900/30 border border-yellow-700 p-3 rounded">
                    <h3 class="text-lg font-bold text-yellow-400">High: {{ $report->high_count }}</h3>
                </div>
                <div class="bg-orange-900/30 border border-orange-700 p-3 rounded">
                    <h3 class="text-lg font-bold text-orange-400">Medium: {{ $report->medium_count }}</h3>
                </div>
                <div class="bg-green-900/30 border border-green-700 p-3 rounded">
                    <h3 class="text-lg font-bold text-green-400">Low: {{ $report->low_count }}</h3>
                </div>
            </div>
        </div>

        <div class="mb-6 bg-black/40 p-4 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Findings</h2>
            <div class="text-gray-300">
                {{ $report->findings }}
            </div>
        </div>

        <div class="bg-black/40 p-4 rounded-lg">
            <h2 class="text-xl font-bold mb-2">Status</h2>
            <p class="text-gray-300">
                <span class="text-red-400">Status: {{ $report->status }}</span>
                <span class="ml-4">| Generated: {{ $report->generated_at ? $report->generated_at->toFormattedDateString() : 'Not yet' }}</span>
            </p>
        </div>

        <!-- Evidence Files -->
        @if($report->evidence->isNotEmpty())
            <div class="mb-6 bg-black/40 p-4 rounded-lg border border-gray-800">
                <h2 class="text-xl font-bold mb-3">Evidence Files ({{ $report->evidence->count() }})</h2>
                <div class="space-y-2">
                    @foreach($report->evidence as $evidence)
                        <div class="flex items-center justify-between p-2 bg-black/30 rounded border border-gray-800/50">
                            <div class="flex items-center space-x-3">
                                <span class="text-cyber-blue text-xs">📎</span>
                                <span class="text-gray-300 text-sm">{{ $evidence->description ?? 'Evidence file' }}</span>
                            </div>
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($evidence->file_path) }}" target="_blank" class="bg-cyber-blue/10 border border-cyber-blue/40 text-cyber-blue px-3 py-1 rounded text-xs font-bold hover:bg-cyber-blue hover:text-black transition">Open</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex justify-between mt-8">
            @if(session('client_id'))
                <a href="{{ route('client.dashboard') }}" class="bg-gray-800 text-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">← Back to Dashboard</a>
            @else
                <a href="{{ route('admin.client-detail', $report->client_id) }}" class="bg-gray-800 text-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">← Back to Client</a>
            @endif
            <div class="flex items-center space-x-3">
                @if(session('client_id'))
                    <a href="{{ route('client.reports.pdf', $report->id) }}" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition">Download PDF</a>
                @else
                    <a href="{{ route('admin.reports.pdf', $report->id) }}" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-bold hover:bg-gray-700 transition">Download PDF</a>
                @endif
                <button onclick="window.print()" class="bg-cyber-blue text-black px-6 py-2 rounded-lg font-bold hover:bg-white transition">Print Report</button>
            </div>
        </div>
    </div>
</body>
</html>