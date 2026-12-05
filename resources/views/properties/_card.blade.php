<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
    <a href="{{ route('properties.show', $property) }}" class="relative block h-48 bg-slate-100 overflow-hidden group">
        <img src="{{ asset('storage/' . $property->property_image) }}"
             alt="{{ $property->title }}"
             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-1 rounded-lg bg-slate-900/80 backdrop-blur text-white text-xs font-semibold">
                LKR {{ number_format($property->price, 2) }}
            </span>
        </div>

        @if ($property->user_id === Auth::id())
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-semibold shadow-xs">
                Your Listing
            </span>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
            <span class="inline-flex items-center gap-1 truncate">
                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="truncate">{{ $property->location }}</span>
            </span>
            <span class="shrink-0 ml-2">{{ $property->listing_date->format('d M Y') }}</span>
        </div>

        <h2 class="text-base font-bold text-slate-900 line-clamp-1">
            <a href="{{ route('properties.show', $property) }}" class="hover:text-emerald-700 transition">
                {{ $property->title }}
            </a>
        </h2>

        <p class="mt-2 text-sm text-slate-600 line-clamp-2 flex-1">
            {{ \Illuminate\Support\Str::limit($property->description, 110) }}
        </p>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <div class="truncate">
                <span class="text-slate-400">Published by</span>
                <span class="font-semibold text-slate-700">{{ $property->user->name }}</span>
            </div>
            <span class="font-medium text-slate-700 shrink-0">{{ $property->contact_number }}</span>
        </div>

        <div class="mt-4 flex items-center gap-2">
            <a href="{{ route('properties.show', $property) }}"
               class="flex-1 text-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
                View Details
            </a>

            @can('update', $property)
                <a href="{{ route('properties.edit', $property) }}"
                   class="px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold transition">
                    Edit
                </a>
            @endcan

            @can('delete', $property)
                <form method="POST" action="{{ route('properties.destroy', $property) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            data-delete-trigger
                            data-property-title="{{ $property->title }}"
                            class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition cursor-pointer">
                        Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>
</article>
