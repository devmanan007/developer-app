<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::where('featured', true)
            ->where('published', true)
            ->orderBy('order')
            ->limit(6)
            ->get();

        $skills = Skill::orderBy('order')->get()->groupBy('category');

        return view('home', compact('featuredProjects', 'skills'));
    }
}

