@extends('layouts.app')

@section('title', 'Post New Property — Property Hub')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Post a New Property Listing</h1>
                <p class="mt-1 text-sm text-slate-500">Fill in the property details below. This listing will be linked to your account ({{ Auth::user()->name }}).</p>
            </div>
            <a href="{{ route('properties.my') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                &larr; Back
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                @csrf

                @include('properties._form')

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('properties.index') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition cursor-pointer">
                        Publish Listing
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
