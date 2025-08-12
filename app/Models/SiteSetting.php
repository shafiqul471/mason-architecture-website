<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;
    protected $fillable = [
        'site_name',
        'site_logo',
        'favicon',
        'contact_email',
        'contact_phone',
        'address',
        'about_us',
        'copyright_text',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
}
