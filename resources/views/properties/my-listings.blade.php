@extends('layouts.app')

@section('title', 'My Listings — Property Hub')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">My Listings</h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage properties published by <span class="font-semibold text-slate-700">{{ Auth::user()->name }}</span> ({{ $properties->total() }} total).
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('properties.index') }}"
               class="px-4 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-medium transition">
                View All Listings
            </a>
            <a href="{{ route('properties.create') }}"
               class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                + Post New Property
            </a>
        </div>
    </div>

    @if ($properties->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <h2 class="text-lg font-semibold text-slate-800">You haven't published any listings yet</h2>
            <p class="mt-1 text-sm text-slate-500">
                Create your first real estate advertisement to share it with other Property Hub members.
            </p>
            <div class="mt-5">
                <a href="{{ route('properties.create') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    + Publish Your First Property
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
