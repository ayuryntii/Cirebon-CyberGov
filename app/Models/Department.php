<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type', // dinas, badan, kecamatan
        'address',
        'phone',
        'email',
        'head_of_department',
        'it_pic_name',
        'it_pic_phone',
        'it_pic_email',
        'description',
    ];

    public function checklists()
    {
        return $this->hasMany(PatrolChecklist::class);
    }

    public function schedules()
    {
        return $this->hasMany(PatrolSchedule::class);
    }

    public function securityIssues()
    {
        return $this->hasMany(SecurityIssue::class);
    }

    public function webVulnerabilityScans()
    {
        return $this->hasMany(WebVulnerabilityScan::class);
    }

    public function latestWebScan()
    {
        return $this->hasOne(WebVulnerabilityScan::class)->latestOfMany();
    }

    // Average compliance score for this department
    public function getAverageComplianceAttribute()
    {
        return round($this->checklists()->avg('compliance_score') ?? 0, 1);
    }

    // Total inspected devices
    public function getTotalDevicesAttribute()
    {
        return $this->checklists()->count();
    }

    // Total unresolved issues
    public function getUnresolvedIssuesCountAttribute()
    {
        return $this->securityIssues()->whereIn('status', ['Baru', 'Diproses'])->count();
    }

    // Total critical issues
    public function getCriticalIssuesCountAttribute()
    {
        return $this->securityIssues()->where('severity', 'Kritis')->whereIn('status', ['Baru', 'Diproses'])->count();
    }
}
