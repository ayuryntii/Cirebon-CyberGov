<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RemediationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'security_issue_id',
        'action_taken',
        'performed_by',
        'evidence_file',
        'status_after',
        'notes',
    ];

    public function securityIssue()
    {
        return $this->belongsTo(SecurityIssue::class);
    }
}
