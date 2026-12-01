<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditReportEvidence extends Model
{
    protected $fillable = [
        'report_id',
        'file_path',
        'description',
    ];

    public function report()
    {
        return $this->belongsTo(AuditReport::class);
    }
}
