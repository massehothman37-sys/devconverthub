@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold dark:text-white">Edit Category: {{ $category->name }}</h1>
        <a href="{{ route('admin.categories.index') }}" class="text-slate-500 hover:text-brand-500">Back to Categories</a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="bg-white dark:bg-dark-card p-8 rounded-2xl border border-slate-200 dark:border-dark-border shadow-xl space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border dark:border-dark-border dark:bg-slate-900 rounded-lg outline-none focus:ring-2 focus:ring-brand-500 dark:text-white">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-dark-border flex justify-end">
            <button type="submit" class="btn-primary">Update Category</button>
        </div>
    </form>
</div>
@endsection

