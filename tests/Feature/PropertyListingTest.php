<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyListingTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'property.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aW1sAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $pngBytes);
    }

    private function createPropertyFor(User $user, array $overrides = []): Property
    {
        return $user->properties()->create(array_merge([
            'title' => 'Sample Villa in Galle',
            'property_image' => 'properties/sample.png',
            'description' => 'Beautiful villa close to the beach with spacious garden.',
            'location' => 'Unawatuna, Galle',
            'price' => 25000000.00,
            'contact_number' => '077 123 4567',
            'listing_date' => '2026-11-01',
        ], $overrides));
    }

    public function test_authenticated_user_can_create_listing_and_owner_is_assigned_automatically(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($owner)->post(route('properties.store'), [
            'user_id' => $otherUser->id, // Attempt mass-assignment spoofing
            'title' => 'Luxury House in Colombo 07',
            'property_image' => $this->fakePng('house.png'),
            'description' => 'Four bedroom luxury house with swimming pool and garden.',
            'location' => 'Rosmead Place, Colombo 07',
            'price' => 95000000,
            'contact_number' => '077 999 8888',
            'listing_date' => '2026-11-10',
        ]);

        $property = Property::first();
        $this->assertNotNull($property);
        $response->assertRedirect(route('properties.show', $property));

        $this->assertEquals($owner->id, $property->user_id);
        $this->assertNotEquals($otherUser->id, $property->user_id);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_creating_listing_requires_valid_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('properties.create'))
            ->post(route('properties.store'), [
                'title' => '',
                'description' => 'short',
                'location' => '',
                'price' => -10,
                'contact_number' => 'abc',
                'listing_date' => 'not-a-date',
            ]);

        $response->assertRedirect(route('properties.create'));
        $response->assertSessionHasErrors([
            'title',
            'property_image',
            'description',
            'location',
            'price',
            'contact_number',
            'listing_date',
        ]);
    }

    public function test_authenticated_user_can_view_all_listings_with_publisher_names(): void
    {
        $userA = User::factory()->create(['name' => 'Kasun Perera']);
        $userB = User::factory()->create(['name' => 'Nimali Fernando']);

        $this->createPropertyFor($userA, ['title' => 'Kasun House in Kandy']);
        $this->createPropertyFor($userB, ['title' => 'Nimali Apartment in Colombo']);

        $response = $this->actingAs($userA)->get(route('properties.index'));

        $response->assertOk();
        $response->assertSee('Kasun House in Kandy');
        $response->assertSee('Kasun Perera');
        $response->assertSee('Nimali Apartment in Colombo');
        $response->assertSee('Nimali Fernando');
    }

    public function test_my_listings_shows_only_logged_in_users_properties(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->createPropertyFor($userA, ['title' => 'My Own Property']);
        $this->createPropertyFor($userB, ['title' => 'Someone Else Property']);

        $response = $this->actingAs($userA)->get(route('properties.my'));

        $response->assertOk();
        $response->assertSee('My Own Property');
        $response->assertDontSee('Someone Else Property');
    }

    public function test_owner_can_update_their_own_property_listing(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();

        $oldPath = $this->fakePng('old.png')->store('properties', 'public');
        $property = $this->createPropertyFor($owner, ['property_image' => $oldPath]);

        $response = $this->actingAs($owner)->put(route('properties.update', $property), [
            'title' => 'Updated Villa Title',
            'property_image' => $this->fakePng('new.png'),
            'description' => 'Updated spacious villa description with newly renovated kitchen.',
            'location' => 'Hikkaduwa, Galle',
            'price' => 31000000,
            'contact_number' => '071 222 3333',
            'listing_date' => '2026-11-15',
        ]);

        $response->assertRedirect(route('properties.my'));
        $property->refresh();

        $this->assertEquals('Updated Villa Title', $property->title);
        $this->assertEquals('Hikkaduwa, Galle', $property->location);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_other_user_cannot_edit_or_update_anothers_listing(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $property = $this->createPropertyFor($owner, ['title' => 'Original Title']);

        $this->actingAs($intruder)
            ->get(route('properties.edit', $property))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('properties.update', $property), [
                'title' => 'Hacked Title',
                'description' => 'Attempted unauthorized update.',
                'location' => 'Colombo',
                'price' => 1000,
                'contact_number' => '077 000 0000',
                'listing_date' => '2026-11-12',
            ])
            ->assertForbidden();

        $this->assertEquals('Original Title', $property->fresh()->title);
    }

    public function test_owner_can_delete_their_own_listing_and_other_user_cannot(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $imagePath = $this->fakePng('delete-me.png')->store('properties', 'public');
        $property = $this->createPropertyFor($owner, ['property_image' => $imagePath]);

        // Intruder cannot delete
        $this->actingAs($intruder)
            ->delete(route('properties.destroy', $property))
            ->assertForbidden();
        $this->assertDatabaseHas('properties', ['id' => $property->id]);

        // Owner can delete
        $this->actingAs($owner)
            ->delete(route('properties.destroy', $property))
            ->assertRedirect(route('properties.my'));

        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_xss_payload_is_escaped_in_blade_views(): void
    {
        $user = User::factory()->create();
        $this->createPropertyFor($user, [
            'title' => '<script>alert("xss")</script> Safe House',
        ]);

        $response = $this->actingAs($user)->get(route('properties.index'));

        $response->assertOk();
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt; Safe House', false);
    }

    public function test_storage_fallback_route_serves_public_property_images(): void
    {
        $relativePath = 'properties/test-fallback-' . uniqid('', true) . '.png';
        $fullPath = storage_path('app/public/' . $relativePath);
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aW1sAAAAASUVORK5CYII='
        );

        file_put_contents($fullPath, $pngBytes);

        try {
            $response = $this->get('/storage/' . $relativePath);

            $response->assertOk();
        } finally {
            @unlink($fullPath);
        }
    }
}
