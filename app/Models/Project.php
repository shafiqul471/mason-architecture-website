<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'subcategory_id',
        'short_description',
        'description',
        'location',
        'area_sqft',
        'project_type',
        'completion_year',
        'client_name',
        'architect_name',
        'video_url',
        'featured_image',     // form name: thumbel_image
        'gallery_images',     // form name: gallery_images
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}
