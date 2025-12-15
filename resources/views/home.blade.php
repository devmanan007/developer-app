@extends('layouts.app')

@section('title', 'Home - Your Name')

@section('content')
<div class="min-h-screen">
    <!-- Hero Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4">Hi, I'm Your Name</h1>
            <p class="text-2xl mb-8">PHP & Laravel Developer</p>
            <a href="{{ route('projects.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
                View My Work
            </a>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8 text-center">Featured Projects</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($featuredProjects as $project)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    @if($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">{{ $project->title }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $project->short_description ?? Str::limit($project->description, 100) }}</p>
                        <a href="{{ route('projects.show', $project->slug) }}" class="text-blue-600 hover:underline">View Project →</a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center text-gray-500">
                    <p>No featured projects yet. Check back soon!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection

