@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-dark-bg py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-dark-card shadow-xl rounded-2xl p-8 border border-slate-200 dark:border-dark-border">
        <div>
            <h2 class="mt-2 text-center text-3xl font-extrabold text-slate-900 dark:text-white">
                Create your account
            </h2>
            <p class="mt-2 text-center text-sm text-slate-500 dark:text-slate-400">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-500">
                    Sign in
                </a>
            </p>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('register.post') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="rounded-md bg-red-50 dark:bg-red-900/20 p-3 text-sm text-red-600 dark:text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="rounded-md shadow-sm space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required
                        value="{{ old('name') }}"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 dark:border-dark-border rounded-md shadow-sm placeholder-slate-400 dark:placeholder-slate-500 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        value="{{ old('email') }}"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 dark:border-dark-border rounded-md shadow-sm placeholder-slate-400 dark:placeholder-slate-500 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 dark:border-dark-border rounded-md shadow-sm placeholder-slate-400 dark:placeholder-slate-500 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 dark:border-dark-border rounded-md shadow-sm placeholder-slate-400 dark:placeholder-slate-500 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
            </div>

            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                    Create account
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

