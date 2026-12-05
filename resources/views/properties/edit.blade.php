@extends('layouts.app')

@section('title', 'Edit Property — Property Hub')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Property Listing</h1>
                <p class="mt-1 text-sm text-slate-500">Update your advertisement details below.</p>
            </div>
            <a href="{{ route('properties.my') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                &larr; Back to My Listings
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('properties._form', ['property' => $property])

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('properties.my') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
