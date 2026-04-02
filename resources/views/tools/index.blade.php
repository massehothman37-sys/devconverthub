@extends('layouts.app')

@section('title', 'All Developer Tools')
@section('meta_description', 'Browse our complete list of 100+ free online developer tools and converters.')

@section('content')
<div class="bg-slate-50 dark:bg-dark-bg py-16 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="flex mb-8 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-brand-500">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-900 dark:text-white font-medium">All Tools</span>
        </nav>

        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                All Developer <span class="text-brand-600">Tools</span>
            </h1>
            <p class="mt-4 text-slate-500 dark:text-slate-400">Everything you need in one place.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($tools as $tool)
            <a href="{{ route('tools.show', $tool->slug) }}" class="tool-card group">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-500 bg-brand-50 dark:bg-brand-900/20 px-2 py-1 rounded">
                        {{ $tool->category->name }}
                    </span>
                </div>
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors">{{ $tool->name }}</h3>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">{{ $tool->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
