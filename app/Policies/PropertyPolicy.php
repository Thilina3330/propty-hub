<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Any authenticated user can view the listings index and individual property details.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Property $property): bool
    {
        return true;
    }

    /**
     * Any authenticated user can create a property listing.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the listing owner can update their property listing.
     */
    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }

    /**
     * Only the listing owner can delete their property listing.
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }
}
