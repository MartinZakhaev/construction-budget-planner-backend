<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTaskTool extends Model
{
    protected $fillable = [
        'project_task_id',
        'tool_id',
        'tool_name',
        'tool_code',
        'unit_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function task()
    {
        return $this->belongsTo(ProjectTask::class, 'project_task_id');
    }
}
