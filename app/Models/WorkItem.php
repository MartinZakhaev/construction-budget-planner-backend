<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'work_division_id',
        'code',
        'name',
        'description',
        'is_active',
    ];

    public function division()
    {
        return $this->belongsTo(WorkDivision::class, 'work_division_id');
    }
}
