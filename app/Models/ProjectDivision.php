<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectDivision extends Model
{
    protected $fillable = [
        'project_id',
        'work_division_id',
        'name',
        'order',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workDivision()
    {
        return $this->belongsTo(WorkDivision::class, 'work_division_id');
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }
}
