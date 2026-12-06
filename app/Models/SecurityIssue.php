<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SecurityIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'issue_code',
        'department_id',
        'patrol_checklist_id',
        'category',
        'title',
        'description',
        'device_info',
        'severity', // Kritis, Tinggi, Sedang, Rendah
        'status', // Baru, Diproses, Selesai, Terverifikasi
        'assigned_to',
        'reported_by',
        'due_date',
        'resolved_at',
        'verified_at',
        'verified_by',
        'verification_notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'resolved_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function patrolChecklist()
    {
        return $this->belongsTo(PatrolChecklist::class);
    }

    public function remediationLogs()
    {
        return $this->hasMany(RemediationLog::class)->orderBy('created_at', 'desc');
    }

    // Helper: is this issue overdue? (SLA breach)
    public function getIsOverdueAttribute()
    {
        if (in_array($this->status, ['Selesai', 'Terverifikasi'])) {
            return false;
        }
        if (!$this->due_date) {
            return false;
        }
        return $this->due_date->isPast();
    }

    // Helper: Days remaining or overdue
    public function getSlaTextAttribute()
    {
        if (in_array($this->status, ['Selesai', 'Terverifikasi'])) {
            return 'Selesai';
        }
        if (!$this->due_date) {
            return 'Tanpa Batas Waktu';
        }
        $diff = Carbon::now()->diffInDays($this->due_date, false);
        if ($diff < 0) {
            return abs($diff) . ' hari terlambat (Overdue)';
        } elseif ($diff == 0) {
            return 'Hari ini (Segera)';
        } else {
            return $diff . ' hari tersisa';
        }
    }

    // Severity styling
    public function getSeverityColorAttribute()
    {
        return match($this->severity) {
            'Kritis' => 'rose',
            'Tinggi' => 'amber',
            'Sedang' => 'sky',
            default => 'slate',
        };
    }

    // Status styling
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'Baru' => 'rose',
            'Diproses' => 'amber',
            'Selesai' => 'blue',
            'Terverifikasi' => 'emerald',
            default => 'slate',
        };
    }

    // Scopes
    public function scopeKritis($query)
    {
        return $query->where('severity', 'Kritis');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotIn('status', ['Selesai', 'Terverifikasi'])
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::today());
    }

    public function scopeNeedAction($query)
    {
        return $query->whereIn('status', ['Baru', 'Diproses']);
    }
}
