<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkDivision extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'description', 'is_active'];

    public function workItems()
    {
        return $this->hasMany(WorkItem::class);
    }
}
