@extends('layouts.app')

@section('title', 'Property Hub — Real Estate Listing Management')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 text-white px-6 py-16 sm:px-12 sm:py-20 shadow-lg">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500/15 border border-emerald-400/30 px-3.5 py-1 text-xs font-semibold text-emerald-300">
                Trusted Real Estate Marketplace
            </span>
            <h1 class="mt-5 text-3xl sm:text-5xl font-bold tracking-tight leading-tight">
                Publish, Discover, and Manage Real Estate Listings Easily
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                Property Hub lets registered members showcase houses, apartments, and land plots with photos, pricing, location details, and direct contact numbers — all protected with secure authentication and ownership controls.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('properties.index') }}"
                       class="px-6 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm shadow-sm transition">
                        Browse All Listings
                    </a>
                    <a href="{{ route('properties.my') }}"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 transition">
                        Manage My Listings
                    </a>
                    <a href="{{ route('properties.create') }}"
                       class="px-6 py-3 rounded-xl bg-white text-slate-900 hover:bg-slate-100 font-semibold text-sm transition">
                        + Post a Property
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm shadow-sm transition">
                        Create Free Account
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-white/20 transition">
                        Sign In to View Listings
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-slate-900">Secure Authentication</h2>
            <p class="mt-2 text-sm text-slate-600">
                User passwords are protected using Laravel bcrypt hashing, CSRF tokens, and database-backed session management.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-slate-900">Browse All Properties</h2>
            <p class="mt-2 text-sm text-slate-600">
                Authenticated members can explore all property listings across users, search by title or location, and contact sellers directly.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-slate-900">Owner-Only Controls</h2>
            <p class="mt-2 text-sm text-slate-600">
                Laravel Policy authorization ensures only the original publisher can edit or delete their own advertisements.
            </p>
        </div>
    </section>
@endsection
