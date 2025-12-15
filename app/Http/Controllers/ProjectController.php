<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('published', true)
            ->orderBy('order')
            ->get();

        $categories = Project::where('published', true)
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('projects.index', compact('projects', 'categories'));
    }

    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('published', true)
            ->firstOrFail();

        return view('projects.show', compact('project'));
    }
}

