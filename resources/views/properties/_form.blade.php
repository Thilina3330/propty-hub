@php
    $isEdit = isset($property);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700 mb-1">
            Property Title <span class="text-rose-500">*</span>
        </label>
        <input type="text" id="title" name="title"
               value="{{ old('title', $isEdit ? $property->title : '') }}" required
               placeholder="e.g., Modern 3-Bedroom House in Maharagama"
               class="w-full rounded-xl border {{ $errors->has('title') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
        @error('title')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="location" class="block text-sm font-medium text-slate-700 mb-1">
                Location / Address <span class="text-rose-500">*</span>
            </label>
            <input type="text" id="location" name="location"
                   value="{{ old('location', $isEdit ? $property->location : '') }}" required
                   placeholder="e.g., No. 45, High Level Road, Maharagama"
                   class="w-full rounded-xl border {{ $errors->has('location') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            @error('location')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-slate-700 mb-1">
                Price (LKR) <span class="text-rose-500">*</span>
            </label>
            <input type="number" id="price" name="price" step="0.01" min="0"
                   value="{{ old('price', $isEdit ? $property->price : '') }}" required
                   placeholder="e.g., 28500000"
                   class="w-full rounded-xl border {{ $errors->has('price') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            @error('price')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="contact_number" class="block text-sm font-medium text-slate-700 mb-1">
                Contact Number <span class="text-rose-500">*</span>
            </label>
            <input type="text" id="contact_number" name="contact_number"
                   value="{{ old('contact_number', $isEdit ? $property->contact_number : '') }}" required
                   placeholder="e.g., 077 123 4567"
                   class="w-full rounded-xl border {{ $errors->has('contact_number') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            @error('contact_number')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="listing_date" class="block text-sm font-medium text-slate-700 mb-1">
                Listing Date <span class="text-rose-500">*</span>
            </label>
            <input type="date" id="listing_date" name="listing_date"
                   value="{{ old('listing_date', $isEdit && $property->listing_date ? $property->listing_date->format('Y-m-d') : date('Y-m-d')) }}" required
                   class="w-full rounded-xl border {{ $errors->has('listing_date') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
            @error('listing_date')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="property_image" class="block text-sm font-medium text-slate-700 mb-1">
            Property Image @if(!$isEdit)<span class="text-rose-500">*</span>@else<span class="text-xs font-normal text-slate-400">(Leave blank to keep current image)</span>@endif
        </label>

        @if ($isEdit && $property->property_image)
            <div class="mb-3 flex items-center gap-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                <img src="{{ asset('storage/' . $property->property_image) }}"
                     alt="{{ $property->title }}"
                     class="w-24 h-16 object-cover rounded-lg border border-slate-200">
                <div class="text-xs text-slate-600">
                    <p class="font-medium text-slate-800">Current Image</p>
                    <p>Upload a new JPG, PNG, or WEBP image (max 2 MB) to replace it.</p>
                </div>
            </div>
        @endif

        <input type="file" id="property_image" name="property_image" accept="image/jpeg,image/png,image/jpg,image/webp"
               {{ $isEdit ? '' : 'required' }}
               class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-xl p-1.5 cursor-pointer">
        <p class="mt-1 text-xs text-slate-400">Accepted formats: JPG, JPEG, PNG, WEBP. Max size: 10MB.</p>
        @error('property_image')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Property Description <span class="text-rose-500">*</span>
        </label>
        <textarea id="description" name="description" rows="5" required
                  placeholder="Describe bedrooms, land size, nearby amenities, access roads, etc."
                  class="w-full rounded-xl border {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $isEdit ? $property->description : '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
