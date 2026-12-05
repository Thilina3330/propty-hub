<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Note: user_id is intentionally excluded to prevent mass-assignment spoofing;
     * it is set automatically via $user->properties()->create(...).
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'property_image',
        'description',
        'location',
        'price',
        'contact_number',
        'listing_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'listing_date' => 'date',
        ];
    }

    /**
     * Get the user who owns this property listing.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
