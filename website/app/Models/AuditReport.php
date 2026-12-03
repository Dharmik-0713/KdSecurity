<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditReport extends Model
{
    protected $fillable = [
        'client_id',
        'audit_target_id',
        'report_title',
        'summary',
        'critical_count',
        'high_count',
        'medium_count',
        'low_count',
        'findings',
        'pdf_path',
        'status',
        'generated_at',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function auditTarget()
    {
        return $this->belongsTo(AuditTarget::class);
    }

    public function evidence()
    {
        return $this->hasMany(AuditReportEvidence::class, 'report_id');
    }
}
