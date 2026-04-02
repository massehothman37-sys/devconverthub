@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold dark:text-white">Admin Dashboard</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border border-slate-300 dark:border-dark-border rounded-lg text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900">Manage Categories</a>
            <a href="{{ route('admin.tools.create') }}" class="btn-primary">Add New Tool</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div class="bg-white dark:bg-dark-card p-6 rounded-xl border border-slate-200 dark:border-dark-border shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Tools</p>
            <p class="text-3xl font-bold dark:text-white">{{ $stats['total_tools'] }}</p>
        </div>
        <div class="bg-white dark:bg-dark-card p-6 rounded-xl border border-slate-200 dark:border-dark-border shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Categories</p>
            <p class="text-3xl font-bold dark:text-white">{{ $stats['total_categories'] }}</p>
        </div>
        <div class="bg-white dark:bg-dark-card p-6 rounded-xl border border-slate-200 dark:border-dark-border shadow-sm">
            <p class="text-sm font-medium text-slate-500">Active Tools</p>
            <p class="text-3xl font-bold dark:text-white">{{ $stats['active_tools'] }}</p>
        </div>
        <div class="bg-white dark:bg-dark-card p-6 rounded-xl border border-slate-200 dark:border-dark-border shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Users</p>
            <p class="text-3xl font-bold dark:text-white">{{ $stats['total_users'] }}</p>
        </div>
    </div>

    <!-- Tools Table -->
    <div class="bg-white dark:bg-dark-card rounded-xl border border-slate-200 dark:border-dark-border shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-dark-border">
            <thead class="bg-slate-50 dark:bg-slate-900/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Uses</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-dark-border">
                @foreach($tools as $tool)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium dark:text-white">{{ $tool->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $tool->category->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $tool->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $tool->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                        {{ $tool->uses_count ?? 0 }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.tools.edit', $tool->id) }}" class="text-brand-600 hover:text-brand-900">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
