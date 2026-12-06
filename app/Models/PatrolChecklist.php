<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'patrol_schedule_id',
        'employee_name',
        'field_unit',
        'device_type',
        'device_ownership',
        'os_name',
        'has_login_password',
        'is_os_original',
        'is_os_updated',
        'is_time_synced',
        'has_antivirus',
        'is_antivirus_updated',
        'no_password_on_desk',
        'desk_clean_of_secret_docs',
        'has_cctv',
        'has_apar',
        'has_door_access',
        'compliance_score',
        'risk_level',
        'notes',
    ];

    protected $casts = [
        'has_login_password' => 'boolean',
        'is_os_original' => 'boolean',
        'is_os_updated' => 'boolean',
        'is_time_synced' => 'boolean',
        'has_antivirus' => 'boolean',
        'is_antivirus_updated' => 'boolean',
        'no_password_on_desk' => 'boolean',
        'desk_clean_of_secret_docs' => 'boolean',
        'has_cctv' => 'boolean',
        'has_apar' => 'boolean',
        'has_door_access' => 'boolean',
        'compliance_score' => 'float',
    ];

    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $items = [
                $model->has_login_password,
                $model->is_os_original,
                $model->is_os_updated,
                $model->is_time_synced,
                $model->has_antivirus,
                $model->is_antivirus_updated,
                $model->no_password_on_desk,
                $model->desk_clean_of_secret_docs,
                $model->has_cctv,
                $model->has_apar,
                $model->has_door_access,
            ];
            
            $validCount = count(array_filter($items));
            $totalCount = count($items);
            $model->compliance_score = round(($validCount / $totalCount) * 100, 1);

            if ($model->compliance_score >= 85) {
                $model->risk_level = 'Aman';
            } elseif ($model->compliance_score >= 65) {
                $model->risk_level = 'Sedang';
            } elseif ($model->compliance_score >= 45) {
                $model->risk_level = 'Rentan';
            } else {
                $model->risk_level = 'Kritis';
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function patrolSchedule()
    {
        return $this->belongsTo(PatrolSchedule::class);
    }

    public function securityIssues()
    {
        return $this->hasMany(SecurityIssue::class);
    }
}
