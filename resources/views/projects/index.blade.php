@extends('layouts.app')

@section('title', 'Projects - Your Name')

@section('content')
<div class="min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold mb-8 text-center">My Projects</h1>
        
        @if($categories->isNotEmpty())
        <div class="mb-8 flex flex-wrap gap-2 justify-center">
            <a href="{{ route('projects.index') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white">All</a>
            @foreach($categories as $category)
            <a href="{{ route('projects.index', ['category' => $category]) }}" class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">
                {{ $category }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $project)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                @if($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                @endif
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $project->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $project->short_description ?? Str::limit($project->description, 100) }}</p>
                    @if($project->tech_stack)
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($project->tech_stack as $tech)
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded text-sm">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    <a href="{{ route('projects.show', $project->slug) }}" class="text-blue-600 hover:underline">View Details →</a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500">
                <p>No projects available yet. Check back soon!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

