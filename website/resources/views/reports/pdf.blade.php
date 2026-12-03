<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KdSecurity Report - {{ $report->report_title }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 0; }
        .container { width: 100%; padding: 40px; }
        .header { border-bottom: 2px solid #00f2ff; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: bold; color: #333; }
        .logo span { color: #00f2ff; }
        .report-title { font-size: 24px; font-weight: bold; margin-top: 20px; color: #1a1a1a; }
        .meta { font-size: 12px; color: #666; margin-top: 5px; }
        .summary-box { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px; margin-bottom: 30px; }
        .summary-title { font-size: 18px; font-weight: bold; border-bottom: 1px solid #dee2e6; padding-bottom: 10px; margin-bottom: 15px; }
        .stats-grid { display: table; width: 100%; border-spacing: 10px; }
        .stat-item { display: table-cell; width: 25%; text-align: center; padding: 15px; border-radius: 6px; }
        .stat-critical { background: #fee2e2; color: #991b1b; }
        .stat-high { background: #fef3c7; color: #92400e; }
        .stat-medium { background: #ffedd5; color: #9a3412; }
        .stat-low { background: #dcfce7; color: #166534; }
        .stat-count { font-size: 22px; font-weight: bold; }
        .stat-label { font-size: 10px; text-transform: uppercase; font-weight: bold; margin-top: 5px; }
        .findings-section { margin-top: 30px; }
        .findings-title { font-size: 18px; font-weight: bold; margin-bottom: 15px; }
        .findings-content { font-size: 14px; color: #444; white-space: pre-wrap; background: #fff; border: 1px solid #eee; padding: 15px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; padding-bottom: 20px; }
        .confidential { color: #dc2626; font-weight: bold; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Kd<span>Security</span></div>
            <div class="report-title">{{ $report->report_title }}</div>
            <div class="meta">
                Target: {{ $report->auditTarget->name }} | Date: {{ $report->generated_at ? $report->generated_at->format('M d, Y') : date('M d, Y') }}<br>
                Status: <span class="confidential">STRICTLY CONFIDENTIAL</span>
            </div>
        </div>

        <div class="summary-box">
            <div class="summary-title">Executive Summary</div>
            <p style="font-size: 14px;">{{ $report->summary }}</p>

            <div class="stats-grid">
                <div class="stat-item stat-critical">
                    <div class="stat-count">{{ $report->critical_count }}</div>
                    <div class="stat-label">Critical</div>
                </div>
                <div class="stat-item stat-high">
                    <div class="stat-count">{{ $report->high_count }}</div>
                    <div class="stat-label">High</div>
                </div>
                <div class="stat-item stat-medium">
                    <div class="stat-count">{{ $report->medium_count }}</div>
                    <div class="stat-label">Medium</div>
                </div>
                <div class="stat-item stat-low">
                    <div class="stat-count">{{ $report->low_count }}</div>
                    <div class="stat-label">Low</div>
                </div>
            </div>
        </div>

        <div class="findings-section">
            <div class="findings-title">Detailed Findings & Recommendations</div>
            <div class="findings-content">
                {{ $report->findings }}
            </div>
        </div>

        @if($report->evidence->isNotEmpty())
            <div style="margin-top: 30px;">
                <div class="findings-title">Evidence Referenced</div>
                <ul style="font-size: 12px; color: #666;">
                    @foreach($report->evidence as $evidence)
                        <li>{{ $evidence->description ?? 'Audit evidence file' }}</li>
                    @endforeach
                </ul>
                <p style="font-size: 10px; color: #999; font-style: italic;">Note: Evidence files can be downloaded from the KdSecurity Client Portal.</p>
            </div>
        @endif

        <div class="footer">
            &copy; {{ date('Y') }} KdSecurity Assessment Report. This document is confidential and intended solely for {{ $report->client->name }}.
        </div>
    </div>
</body>
</html>
