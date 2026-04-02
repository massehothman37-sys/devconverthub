@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold dark:text-white">Manage Categories</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-brand-500">Back to Dashboard</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-dark-card p-6 rounded-2xl border border-slate-200 dark:border-dark-border shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Create Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white" placeholder="e.g. json-tools">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Description (optional)</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">{{ old('description') }}</textarea>
                </div>
                <div class="pt-2 flex justify-end">
                    <button type="submit" class="btn-primary">Create</button>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-dark-card p-6 rounded-2xl border border-slate-200 dark:border-dark-border shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Existing Categories</h2>
            <div class="space-y-3">
                @foreach($categories as $category)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 dark:border-dark-border last:border-0">
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $category->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $category->slug }}</p>
                    </div>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-sm text-brand-600 hover:text-brand-500">Edit</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

