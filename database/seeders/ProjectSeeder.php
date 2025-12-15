<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'E-Commerce Platform',
            'slug' => 'ecommerce-platform',
            'description' => 'Full-featured e-commerce platform with payment integration, shopping cart, order management, and admin dashboard.',
            'short_description' => 'Modern e-commerce solution built with Laravel',
            'tech_stack' => ['Laravel', 'MySQL', 'Vue.js', 'Stripe'],
            'category' => 'Web Application',
            'featured' => true,
            'published' => true,
            'order' => 1,
        ]);

        Project::create([
            'title' => 'Task Management System',
            'slug' => 'task-management-system',
            'description' => 'A comprehensive task management system with real-time updates, team collaboration, and project tracking features.',
            'short_description' => 'Collaborative task management with real-time updates',
            'tech_stack' => ['Laravel', 'PostgreSQL', 'Livewire', 'Redis'],
            'category' => 'Web Application',
            'featured' => true,
            'published' => true,
            'order' => 2,
        ]);

        Project::create([
            'title' => 'RESTful API',
            'slug' => 'restful-api',
            'description' => 'A robust RESTful API built with Laravel, featuring authentication, rate limiting, and comprehensive documentation.',
            'short_description' => 'Scalable REST API with authentication and documentation',
            'tech_stack' => ['Laravel', 'MySQL', 'JWT', 'Swagger'],
            'category' => 'API',
            'featured' => false,
            'published' => true,
            'order' => 3,
        ]);
    }
}

