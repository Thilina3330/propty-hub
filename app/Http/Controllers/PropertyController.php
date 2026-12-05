<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * Display all real estate listings published by all registered users.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $properties = Property::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest('listing_date')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('properties.index', compact('properties', 'search'));
    }

    /**
     * Display only the listings published by the currently logged-in user.
     */
    public function myListings(Request $request): View
    {
        $properties = $request->user()
            ->properties()
            ->latest('listing_date')
            ->latest('id')
            ->paginate(9);

        return view('properties.my-listings', compact('properties'));
    }

    /**
     * Show the form for creating a new property listing.
     */
    public function create(): View
    {
        return view('properties.create');
    }

    /**
     * Store a newly created property listing in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProperty($request, isUpdate: false);

        $validated['property_image'] = $request->file('property_image')
            ->store('properties', 'public');

        $property = $request->user()->properties()->create($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property listing published successfully!');
    }

    /**
     * Display the specified property listing details.
     */
    public function show(Property $property): View
    {
        $property->load('user');

        return view('properties.show', compact('property'));
    }

    /**
     * Show the form for editing an existing property listing (owner only).
     */
    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified property listing in the database (owner only).
     */
    public function update(Request $request, Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $validated = $this->validateProperty($request, isUpdate: true);

        if ($request->hasFile('property_image')) {
            if ($property->property_image && Storage::disk('public')->exists($property->property_image)) {
                Storage::disk('public')->delete($property->property_image);
            }

            $validated['property_image'] = $request->file('property_image')
                ->store('properties', 'public');
        } else {
            unset($validated['property_image']);
        }

        $property->update($validated);

        return redirect()
            ->route('properties.my')
            ->with('success', 'Property listing updated successfully!');
    }

    /**
     * Delete the specified property listing from the database (owner only).
     */
    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        if ($property->property_image && Storage::disk('public')->exists($property->property_image)) {
            Storage::disk('public')->delete($property->property_image);
        }

        $property->delete();

        return redirect()
            ->route('properties.my')
            ->with('success', 'Property listing deleted successfully.');
    }

    /**
     * Validate property input fields consistently for store and update.
     *
     * @return array<string, mixed>
     */
    private function validateProperty(Request $request, bool $isUpdate): array
    {
        $imageRule = $isUpdate
            ? ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240']
            : ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'];

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => $imageRule,
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'contact_number' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'listing_date' => ['required', 'date'],
        ], [
            'contact_number.regex' => 'Please enter a valid contact number (7 to 20 digits, spaces, +, - or parentheses).',
            'property_image.max' => 'The property image must not be larger than 10 MB.',
        ]);
    }
}
