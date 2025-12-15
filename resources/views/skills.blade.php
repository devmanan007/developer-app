@extends('layouts.app')

@section('title', 'Skills - Your Name')

@section('content')
<div class="min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold mb-8 text-center">My Skills</h1>
        
        @forelse($skills as $category => $categorySkills)
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-4 capitalize">{{ $category }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categorySkills as $skill)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $skill->name }}</span>
                        <span class="text-sm text-gray-500">{{ $skill->proficiency }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $skill->proficiency }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500">
            <p>No skills added yet. Check back soon!</p>
        </div>
        @endforelse
    </div>
</div>
@endsection

