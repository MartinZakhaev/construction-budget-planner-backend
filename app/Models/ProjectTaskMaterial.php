<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTaskMaterial extends Model
{
    protected $fillable = [
        'project_task_id',
        'material_id',
        'material_name',
        'material_code',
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
