@extends('layouts.app')

@section('title', 'Login — Property Hub')

@section('content')
    <div class="max-w-md mx-auto mt-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Welcome Back</h1>
                <p class="mt-1 text-sm text-slate-500">Sign in to access property listings and manage yours</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="you@example.com"
                           class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-emerald-500' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Enter your password"
                           class="w-full rounded-xl border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-emerald-500' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Don't have an account yet?
                <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Create one now</a>
            </p>
        </div>
    </div>
@endsection
