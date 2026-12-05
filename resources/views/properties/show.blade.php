@extends('layouts.app')

@section('title', $property->title . ' — Property Hub')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('properties.index') }}" class="font-medium text-slate-600 hover:text-slate-900">
                    &larr; All Listings
                </a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('properties.my') }}" class="font-medium text-slate-600 hover:text-slate-900">
                    My Listings
                </a>
            </div>

            @if ($property->user_id === Auth::id())
                <div class="flex items-center gap-2">
                    @can('update', $property)
                        <a href="{{ route('properties.edit', $property) }}"
                           class="px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-sm font-semibold transition">
                            Edit Listing
                        </a>
                    @endcan

                    @can('delete', $property)
                        <form method="POST" action="{{ route('properties.destroy', $property) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    data-delete-trigger
                                    data-property-title="{{ $property->title }}"
                                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition cursor-pointer">
                                Delete Listing
                            </button>
                        </form>
                    @endcan
                </div>
            @endif
        </div>

        <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="relative h-72 sm:h-96 bg-slate-100">
                <img src="{{ asset('storage/' . $property->property_image) }}"
                     alt="{{ $property->title }}"
                     class="w-full h-full object-cover">

                <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-2">
                    <span class="px-4 py-2 rounded-xl bg-slate-900/85 backdrop-blur text-white text-lg font-bold shadow">
                        LKR {{ number_format($property->price, 2) }}
                    </span>

                    @if ($property->user_id === Auth::id())
                        <span class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold shadow">
                            Published by You
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $property->title }}</h1>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-sm">
                    <div>
                        <span class="block text-xs text-slate-400 uppercase tracking-wider font-semibold">Location</span>
                        <span class="mt-0.5 block font-medium text-slate-800">{{ $property->location }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 uppercase tracking-wider font-semibold">Contact Number</span>
                        <span class="mt-0.5 block font-medium text-slate-800">{{ $property->contact_number }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 uppercase tracking-wider font-semibold">Listing Date</span>
                        <span class="mt-0.5 block font-medium text-slate-800">{{ $property->listing_date->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 uppercase tracking-wider font-semibold">Published By</span>
                        <span class="mt-0.5 block font-medium text-slate-800">{{ $property->user->name }}</span>
                    </div>
                </div>

                <div class="mt-6">
                    <h2 class="text-base font-semibold text-slate-900 mb-2">Property Description</h2>
                    <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $property->description }}</div>
                </div>

                <div class="mt-8 pt-4 border-t border-slate-100 flex flex-wrap justify-between gap-2 text-xs text-slate-400">
                    <span>Listing ID: #{{ $property->id }}</span>
                    <span>Last updated: {{ $property->updated_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
        </article>
    </div>
@endsection
