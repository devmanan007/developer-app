@extends('layouts.app')

@section('title', $project->title . ' - Your Name')

@section('content')
<div class="min-h-screen py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('projects.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Back to Projects</a>
        
        <h1 class="text-4xl font-bold mb-4">{{ $project->title }}</h1>
        
        @if($project->image)
        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-64 object-cover rounded-lg mb-6">
        @endif

        <div class="prose dark:prose-invert max-w-none mb-6">
            <p class="text-lg text-gray-700 dark:text-gray-300">{{ $project->description }}</p>
        </div>

        @if($project->tech_stack)
        <div class="mb-6">
            <h3 class="text-xl font-bold mb-2">Technologies Used</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($project->tech_stack as $tech)
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex gap-4">
            @if($project->demo_url)
            <a href="{{ $project->demo_url }}" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                View Demo
            </a>
            @endif
            @if($project->github_url)
            <a href="{{ $project->github_url }}" target="_blank" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                View on GitHub
            </a>
            @endif
        </div>
    </div>
</div>
@endsection

