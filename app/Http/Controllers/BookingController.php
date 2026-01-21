<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
        use AuthorizesRequests;

    /**
     * Booking list (admin & staff)
     */
    public function index()
{
    $user = auth()->user();

    $query = Booking::with(['user', 'staff.user', 'service', 'timeSlot']);

    // 👑 Admin → all bookings
    if ($user->roles->contains('name', 'admin')) {
        // no filter
    }

    // 👨‍🔧 Staff → only their bookings
    elseif ($user->roles->contains('name', 'staff')) {
        $query->whereHas('staff', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });
    }

    // 👀 Viewer → only own bookings
    else {
        $query->where('user_id', $user->id);
    }

    return view('bookings.index', [
        'bookings' => $query->latest()->get(),
    ]);
}


    /**
     * Create booking (viewer)
     */
    public function create(Request $request)
{
    return view('bookings.create', [
        'services' => Service::where('is_active', true)->get(),
        'staff' => Staff::where('is_active', true)->with('user')->get(),
        'slots' => TimeSlot::where('is_available', true)->get(),

        // ✅ ALWAYS define defaults
        'selectedStaff' => $request->get('staff_id'),
        'selectedSlot' => $request->get('time_slot_id'),
    ]);
}
    

    /**
     * Store booking
     */
    public function store(Request $request)
{
    $data = $request->validate([
        'service_id'   => 'required|exists:services,id',
        'staff_id'     => 'required|exists:staff,id',
        'time_slot_id' => 'required|exists:time_slots,id',
        'notes'        => 'nullable|string',
    ]);

    DB::transaction(function () use ($data) {

        // Lock the slot (prevents double booking)
        $slot = TimeSlot::lockForUpdate()->findOrFail($data['time_slot_id']);

        // Rule 1: slot must be available
        if (!$slot->is_available) {
            abort(409, 'Time slot is no longer available.');
        }

        // Rule 2: slot must belong to staff
        if ($slot->staff_id !== (int) $data['staff_id']) {
            abort(422, 'Selected time slot does not belong to this staff member.');
        }

        // Rule 3: staff must provide service
        $staffProvidesService = Staff::where('id', $data['staff_id'])
            ->whereHas('services', function ($q) use ($data) {
                $q->where('services.id', $data['service_id']);
            })
            ->exists();

        if (!$staffProvidesService) {
            abort(422, 'Selected staff does not provide this service.');
        }

        // Create booking
        Booking::create([
            'user_id'      => auth()->id(),
            'service_id'   => $data['service_id'],
            'staff_id'     => $data['staff_id'],
            'time_slot_id' => $slot->id,
            'status'       => 'pending',
            'notes'        => $data['notes'] ?? null,
        ]);

        // Lock slot
        $slot->update(['is_available' => false]);
    });

    return redirect()
        ->route('bookings.create')
        ->with('success', 'Booking submitted and pending approval.');
}


    /**
     * Confirm booking
     */
   public function confirm(Booking $booking)
{
    $this->authorize('confirm', $booking);

    if ($booking->status !== 'pending') {
        return back()->with('error', 'Only pending bookings can be confirmed.');
    }

    $booking->update(['status' => 'confirmed']);

    return back()->with('success', 'Booking confirmed.');
}

public function cancel(Booking $booking)
{
    $this->authorize('cancel', $booking);

    if ($booking->status === 'cancelled') {
        return back()->with('error', 'Booking is already cancelled.');
    }

    DB::transaction(function () use ($booking) {
        $booking->update(['status' => 'cancelled']);
        $booking->timeSlot->update(['is_available' => true]);
    });

    return back()->with('success', 'Booking cancelled.');
}

}