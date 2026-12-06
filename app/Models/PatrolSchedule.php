<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'team_id',
        'date_label',
        'day_name',
        'scheduled_date',
        'status',
        'notes',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function checklists()
    {
        return $this->hasMany(PatrolChecklist::class);
    }
}
