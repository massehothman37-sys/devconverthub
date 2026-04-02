@extends('layouts.app')

@section('title', $category->name)
@section('meta_description', "Free online " . $category->name . ". Professional utilities for developers.")

@section('content')
<div class="bg-slate-50 dark:bg-dark-bg py-16 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="flex mb-8 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-brand-500">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-900 dark:text-white font-medium">{{ $category->name }}</span>
        </nav>

        <div class="flex items-center space-x-4 mb-12">
            <div class="p-4 bg-brand-600 rounded-2xl text-white shadow-lg shadow-brand-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $category->name }}</h1>
                <p class="mt-1 text-slate-500 dark:text-slate-400">{{ $category->tools->count() }} specialized tools</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($category->tools as $tool)
            <a href="{{ route('tools.show', $tool->slug) }}" class="tool-card group">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors">{{ $tool->name }}</h3>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">{{ $tool->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
