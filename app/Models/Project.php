<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'project_link',
        'github_link',
        'tech_stack',
        'status'
    ];
}
