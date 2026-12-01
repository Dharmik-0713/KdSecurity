<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Create Audit Report | KdSecurity Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a', sidebar: '#111111' } } } } }</script>
</head>
<body class="bg-cyber-dark text-white p-10">
    <div class="max-w-3xl mx-auto bg-cyber-sidebar p-8 rounded-xl border border-gray-800">
        <h1 class="text-2xl font-bold text-cyber-blue mb-6">Generate Audit Report</h1>
        <p class="text-gray-400 mb-6">Client: <span class="text-white">{{ $client->name }}</span> | Target: <span class="text-white">{{ $target->name }}</span></p>

        <form action="{{ route('admin.reports.store', [$client->id, $target->id]) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs text-gray-400 uppercase">Report Title</label>
                <input type="text" name="report_title" required class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
            </div>

            <div>
                <label class="block text-xs text-gray-400 uppercase">Executive Summary</label>
                <textarea name="summary" required rows="4" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none"></textarea>
            </div>

            <div class="grid grid-cols-4 gap-4">
                <div><label class="block text-xs text-gray-400 uppercase">Critical</label><input type="number" name="critical_count" value="0" class="w-full bg-black border border-gray-700 rounded p-2 text-sm"></div>
                <div><label class="block text-xs text-gray-400 uppercase">High</label><input type="number" name="high_count" value="0" class="w-full bg-black border border-gray-700 rounded p-2 text-sm"></div>
                <div><label class="block text-xs text-gray-400 uppercase">Medium</label><input type="number" name="medium_count" value="0" class="w-full bg-black border border-gray-700 rounded p-2 text-sm"></div>
                <div><label class="block text-xs text-gray-400 uppercase">Low</label><input type="number" name="low_count" value="0" class="w-full bg-black border border-gray-700 rounded p-2 text-sm"></div>
            </div>

            <div>
                <label class="block text-xs text-gray-400 uppercase">Findings (Detailed)</label>
                <textarea name="findings" rows="6" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs text-gray-400 uppercase">Evidence Files (Optional)</label>
                <input type="file" name="evidence[]" multiple accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.txt,.zip" class="w-full bg-black border border-gray-700 rounded-lg px-3 py-2 text-sm focus:border-cyber-blue outline-none">
                <p class="text-[10px] text-gray-500 mt-1">Upload screenshots, PDFs, or other audit evidence (max 10MB each)</p>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" class="bg-cyber-blue text-black px-6 py-2 rounded-lg font-bold hover:bg-white transition">Save & Generate Report</button>
            </div>
        </form>
    </div>
</body>
</html>