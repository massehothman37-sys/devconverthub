@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold dark:text-white">Add New Tool</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-brand-500">Back to Dashboard</a>
    </div>

    <form action="{{ route('admin.tools.store') }}" method="POST" class="bg-white dark:bg-dark-card p-8 rounded-2xl border border-slate-200 dark:border-dark-border shadow-xl space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tool Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white" placeholder="e.g. json-formatter">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Popular Score (optional)</label>
                <input type="number" name="popular_score" value="{{ old('popular_score', 0) }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Is Active</label>
                <select name="is_active" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
                    <option value="1" @selected(old('is_active', 1) == 1)>Active</option>
                    <option value="0" @selected(old('is_active', 1) == 0)>Inactive</option>
                </select>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-dark-border flex justify-end">
            <button type="submit" class="btn-primary">Create Tool</button>
        </div>
    </form>
</div>
@endsection

