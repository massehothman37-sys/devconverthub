@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-slate-50 dark:bg-dark-bg transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            The Ultimate <span class="bg-gradient-to-r from-brand-500 to-brand-700 bg-clip-text text-transparent">Developer Toolbox</span>
        </h1>
        <p class="mt-6 text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            100+ essential tools for formatters, encoders, security, and more. Fast, free, and privacy-focused.
        </p>
        
        <!-- Search Bar -->
        <div class="mt-10 max-w-xl mx-auto relative">
            <input type="text" id="tool-search" placeholder="Search for a tool..." class="w-full px-6 py-4 bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-2xl shadow-xl outline-none focus:ring-2 focus:ring-brand-500 text-lg transition-all dark:text-white">
            <div class="absolute right-4 top-4 text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Popular Tools Section -->
<section class="py-12 border-b border-slate-100 dark:border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-8 flex items-center">
            <span class="p-2 bg-amber-100 text-amber-600 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            </span>
            Popular Utilities
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($popularTools as $pTool)
            <a href="{{ route('tools.show', $pTool->slug) }}" class="tool-card group p-5">
                <div class="flex items-center justify-between mb-3 text-xs font-semibold text-brand-500 uppercase tracking-widest bg-brand-50 dark:bg-brand-900/20 px-2 py-0.5 rounded-full w-fit">
                    {{ $pTool->category->name }}
                </div>
                <h3 class="text-md font-bold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors">{{ $pTool->name }}</h3>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">{{ $pTool->description }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Category Entry Points -->
<section class="py-16 bg-white dark:bg-slate-900/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-10">Toolkit Library</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($categories as $category)
            <div class="bg-slate-50 dark:bg-dark-card rounded-2xl p-6 border border-slate-200 dark:border-dark-border group hover:border-brand-500 transition-all duration-300">
                <div class="flex items-center justify-between mb-6">
                    <div class="p-3 bg-brand-600 text-white rounded-xl shadow-lg shadow-brand-500/20 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-slate-400">{{ $category->tools->count() }} tools</span>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $category->name }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Professional utilities for {{ strtolower($category->name) }}.</p>
                <div class="space-y-3">
                    @foreach($category->tools->take(3) as $tool)
                    <a href="{{ route('tools.show', $tool->slug) }}" class="flex items-center text-sm text-slate-600 dark:text-slate-400 hover:text-brand-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        {{ $tool->name }}
                    </a>
                    @endforeach
                </div>
                <a href="{{ route('categories.show', $category->slug) }}" class="mt-8 block text-center py-2 px-4 bg-slate-200 dark:bg-dark-border text-slate-700 dark:text-slate-300 rounded-xl text-xs font-semibold hover:bg-brand-500 hover:text-white transition-all">
                    View All {{ $category->name }}
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Hide the old list but keep it for filtering logic -->
<section class="hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @foreach($categories as $category)
        <div class="category-block mb-16">
            <div class="flex items-center space-x-4 mb-8">
                <div class="p-3 bg-brand-100 dark:bg-brand-900/30 rounded-xl text-brand-600 dark:text-brand-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $category->name }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 tool-count">{{ $count = $category->tools->count() }} {{ Str::plural('tool', $count) }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($category->tools as $tool)
                <a href="{{ route('tools.show', $tool->slug) }}" class="tool-item tool-card group" data-name="{{ strtolower($tool->name) }}" data-desc="{{ strtolower($tool->description) }}">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors">{{ $tool->name }}</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 line-clamp-2">{{ $tool->description }}</p>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach
        
        <!-- No Results Message -->
        <div id="no-results" class="hidden text-center py-20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-slate-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white">No tools found</h3>
            <p class="text-slate-500 mt-2">Try adjusting your search to find what you are looking for.</p>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('tool-search');
    const toolItems = document.querySelectorAll('.tool-item');
    const categoryBlocks = document.querySelectorAll('.category-block');
    const noResults = document.getElementById('no-results');

    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        let totalVisible = 0;

        categoryBlocks.forEach(block => {
            let visibleInBlock = 0;
            const items = block.querySelectorAll('.tool-item');

            items.forEach(item => {
                const name = item.getAttribute('data-name');
                const desc = item.getAttribute('data-desc');
                
                if (name.includes(query) || desc.includes(query)) {
                    item.classList.remove('hidden');
                    visibleInBlock++;
                    totalVisible++;
                } else {
                    item.classList.add('hidden');
                }
            });

            // Hide/Show category block based on visibility
            if (visibleInBlock > 0) {
                block.classList.remove('hidden');
            } else {
                block.classList.add('hidden');
            }
        });

        // Show/Hide no results message
        if (totalVisible === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    });

    // Handle initial state if browser remembers input
    if (searchInput.value) {
        searchInput.dispatchEvent(new Event('input'));
    }
});
</script>
@endpush
@endsection
