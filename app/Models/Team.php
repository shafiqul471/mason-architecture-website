<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;
     protected $fillable = [
        'name',
        'designation',
        'bio',
        'photo',
        'email',
        'phone',
        'facebook_link',
        'linkedin_link',
        'twitter_link',
        'instra_link',
        'github_link',
    ];
}
