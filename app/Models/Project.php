<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'code',
        'name',
        'description',
        'location',
        'markup_percent',
    ];

    public function divisions()
    {
        return $this->hasMany(ProjectDivision::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
