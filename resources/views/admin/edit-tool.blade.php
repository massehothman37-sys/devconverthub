@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold dark:text-white">Edit Tool: {{ $tool->name }}</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-brand-500">Back to Dashboard</a>
    </div>

    <form action="{{ route('admin.tools.update', $tool->id) }}" method="POST" class="bg-white dark:bg-dark-card p-8 rounded-2xl border border-slate-200 dark:border-dark-border shadow-xl space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tool Name</label>
                <input type="text" name="name" value="{{ $tool->name }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $tool->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">{{ $tool->description }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Meta Title</label>
                <input type="text" name="meta_title" value="{{ $tool->meta_title }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Popular Score (higher = more popular)</label>
                <input type="number" name="popular_score" value="{{ $tool->popular_score }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Is Active</label>
            <select name="is_active" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
                <option value="1" {{ $tool->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$tool->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-dark-border flex justify-end">
            <button type="submit" class="btn-primary">Update Tool</button>
        </div>
    </form>
</div>
@endsection
