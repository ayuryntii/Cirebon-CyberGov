<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'leader_name',
        'description',
    ];

    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function schedules()
    {
        return $this->hasMany(PatrolSchedule::class);
    }
}
