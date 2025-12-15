@extends('layouts.app')

@section('title', 'About - Your Name')

@section('content')
<div class="min-h-screen py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold mb-8">About Me</h1>
        <div class="prose dark:prose-invert max-w-none">
            <p class="text-lg text-gray-700 dark:text-gray-300 mb-4">
                I'm a passionate PHP and Laravel developer with a love for building modern web applications.
            </p>
            <p class="text-lg text-gray-700 dark:text-gray-300 mb-4">
                With years of experience in backend development, I specialize in creating robust, scalable solutions
                using Laravel framework. I'm always eager to learn new technologies and take on challenging projects.
            </p>
            <p class="text-lg text-gray-700 dark:text-gray-300">
                When I'm not coding, you can find me exploring new frameworks, contributing to open-source projects,
                or sharing knowledge with the developer community.
            </p>
        </div>
    </div>
</div>
@endsection

