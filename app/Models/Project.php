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
        'description',
        'short_description',
        'image',
        'demo_url',
        'github_url',
        'tech_stack',
        'category',
        'order',
        'featured',
        'published',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'featured' => 'boolean',
        'published' => 'boolean',
        'order' => 'integer',
    ];
}

