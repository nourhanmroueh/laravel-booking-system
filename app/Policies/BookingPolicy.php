<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Admin & staff can access booking list
     */
    public function viewAny(User $user): bool
    {
        return $user->roles->contains('name', 'admin')
            || $user->roles->contains('name', 'staff');
    }

    /**
     * View single booking
     */
    public function view(User $user, Booking $booking): bool
    {
        if ($user->roles->contains('name', 'admin')) {
            return true;
        }

        if ($user->roles->contains('name', 'staff')) {
            return $booking->staff->user_id === $user->id;
        }

        return $booking->user_id === $user->id;
    }

    /**
     * Confirm booking
     */
    public function confirm(User $user, Booking $booking): bool
    {
        if ($user->roles->contains('name', 'admin')) {
            return true;
        }

        if ($user->roles->contains('name', 'staff')) {
            return $booking->staff->user_id === $user->id;
        }

        return false;
    }

    /**
     * Cancel booking
     */
    public function cancel(User $user, Booking $booking): bool
    {
        return $this->confirm($user, $booking);
    }
}
