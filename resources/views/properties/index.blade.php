@extends('layouts.app')

@section('title', 'All Real Estate Listings — Property Hub')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">All Real Estate Listings</h1>
            <p class="mt-1 text-sm text-slate-500">
                Browse properties published by all registered members ({{ $properties->total() }} {{ \Illuminate\Support\Str::plural('listing', $properties->total()) }}).
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <form method="GET" action="{{ route('properties.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Search title or location..."
                       class="w-full sm:w-64 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium transition cursor-pointer">
                    Search
                </button>
                @if ($search !== '')
                    <a href="{{ route('properties.index') }}"
                       class="px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-medium transition">
                        Clear
                    </a>
                @endif
            </form>

            <a href="{{ route('properties.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                + Post Property
            </a>
        </div>
    </div>

    @if ($properties->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-slate-800">No property listings found</h2>
            <p class="mt-1 text-sm text-slate-500">
                @if ($search !== '')
                    No properties matched "{{ $search }}". Try clearing your search filter.
                @else
                    Be the first to publish a real estate listing!
                @endif
            </p>
            <div class="mt-5">
                <a href="{{ route('properties.create') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    + Post New Property
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($properties as $property)
                @include('properties._card', ['property' => $property])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $properties->links() }}
        </div>
    @endif
@endsection
