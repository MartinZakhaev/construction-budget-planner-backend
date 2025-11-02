<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTask extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_division_id',
        'work_item_id',
        'name',
        'description',
        'quantity',
        'unit_id',
        'unit_price',
        'total_price',
        'order',
    ];

    public function division()
    {
        return $this->belongsTo(ProjectDivision::class, 'project_division_id');
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class, 'work_item_id');
    }

    public function materials()
    {
        return $this->hasMany(ProjectTaskMaterial::class);
    }

    public function tools()
    {
        return $this->hasMany(ProjectTaskTool::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
