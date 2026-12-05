@extends('layouts.app')

@section('title', 'Register — Property Hub')

@section('content')
    <div class="max-w-md mx-auto mt-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Create an Account</h1>
                <p class="mt-1 text-sm text-slate-500">Register to browse and publish real estate listings</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="e.g.Thilina Madushan"
                           class="w-full rounded-xl border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-emerald-500' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="you@example.com"
                           class="w-full rounded-xl border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-emerald-500' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Minimum 8 characters"
                           class="w-full rounded-xl border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-emerald-500' }} px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="Re-enter your password"
                           class="w-full rounded-xl border border-slate-300 focus:border-emerald-500 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Sign in here</a>
            </p>
        </div>
    </div>
@endsection
