<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\User;

class Task extends Model
{
    protected $fillable = [
        'titre',
        'status',
        'project_id'
    ];

    public function projects()
    {
        return $this->belongsTo(Project::class);
    }
}
