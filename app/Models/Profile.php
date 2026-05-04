<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'nickname',
        'headline',
        'bio',
        'profile_image',
        'email',
        'phone',
        'github_link',
        'linkedin_link',
        'facebook_link'
    ];
}
