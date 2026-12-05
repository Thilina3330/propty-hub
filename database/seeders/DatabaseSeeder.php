<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with sample users and real estate listings.
     */
    public function run(): void
    {
        $this->ensureSampleImagesExist();

        $kasun = User::updateOrCreate(
            ['email' => 'kasun@propertyhub.lk'],
            [
                'name' => 'Kasun Perera',
                'password' => Hash::make('Password@123'),
            ]
        );

        $nimali = User::updateOrCreate(
            ['email' => 'nimali@propertyhub.lk'],
            [
                'name' => 'Nimali Fernando',
                'password' => Hash::make('Password@123'),
            ]
        );

        if ($kasun->properties()->count() === 0) {
            $kasun->properties()->createMany([
                [
                    'title' => 'Modern Two-Storey House in Maharagama',
                    'property_image' => 'properties/sample-house-1.svg',
                    'description' => "Spacious 4-bedroom two-storey residence on 12 perches with landscaped garden, rooftop terrace, roller gate, and parking for 2 vehicles.\n\nJust 600m to High Level Road, supermarkets, and leading schools.",
                    'location' => 'No. 45, Wattegedara Road, Maharagama',
                    'price' => 34500000.00,
                    'contact_number' => '077 456 7890',
                    'listing_date' => now()->subDays(2)->toDateString(),
                ],
                [
                    'title' => 'Prime Residential Land Plot in Kandy',
                    'property_image' => 'properties/sample-land-1.svg',
                    'description' => "Clear-deed 15-perch residential land with scenic mountain views, 20-foot carpeted access road, electricity, and pipe-borne water connection ready.\n\n10 minutes from Kandy City Centre.",
                    'location' => 'Peradeniya Road, Kandy',
                    'price' => 14250000.00,
                    'contact_number' => '077 456 7890',
                    'listing_date' => now()->subDays(5)->toDateString(),
                ],
            ]);
        }

        if ($nimali->properties()->count() === 0) {
            $nimali->properties()->create([
                'title' => 'Luxury 3-Bedroom Apartment in Colombo 05',
                'property_image' => 'properties/sample-apartment-1.svg',
                'description' => "Fully air-conditioned 1,650 sq.ft luxury apartment featuring a modern pantry, maid's room, swimming pool access, gym, and 24-hour security.\n\nWalking distance to Havelock City and hospitals.",
                'location' => 'Havelock Road, Colombo 05',
                'price' => 58000000.00,
                'contact_number' => '071 987 6543',
                'listing_date' => now()->subDay()->toDateString(),
            ]);
        }
    }

    private function ensureSampleImagesExist(): void
    {
        $samples = [
            'properties/sample-house-1.svg' => $this->svgTemplate('#065f46', '#10b981', 'Modern Two-Storey House', 'Maharagama'),
            'properties/sample-land-1.svg' => $this->svgTemplate('#1e3a8a', '#3b82f6', 'Residential Land Plot', 'Kandy'),
            'properties/sample-apartment-1.svg' => $this->svgTemplate('#312e81', '#6366f1', 'Luxury City Apartment', 'Colombo 05'),
        ];

        foreach ($samples as $path => $svg) {
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, $svg);
            }
        }
    }

    private function svgTemplate(string $bgStart, string $bgEnd, string $title, string $city): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bgStart}"/>
      <stop offset="100%" stop-color="{$bgEnd}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="500" fill="url(#g)"/>
  <circle cx="680" cy="100" r="90" fill="rgba(255,255,255,0.08)"/>
  <circle cx="130" cy="410" r="120" fill="rgba(255,255,255,0.06)"/>
  <path d="M260 275 L400 165 L540 275 V370 H440 V300 H360 V370 H260 Z" fill="rgba(255,255,255,0.92)"/>
  <text x="400" y="425" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#ffffff">{$title}</text>
  <text x="400" y="458" text-anchor="middle" font-family="Arial, sans-serif" font-size="18" fill="rgba(255,255,255,0.85)">{$city} • Property Hub</text>
</svg>
SVG;
    }
}
