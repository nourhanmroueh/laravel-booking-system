<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use App\Models\Staff;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TimeSlotController extends Controller
{
    public function index()
{
    $slots = TimeSlot::with(['staff.user'])
        ->orderBy('date')
        ->orderBy('start_time')
        ->get();

    return view('time-slots.index', [
        'slots' => $slots,
    ]);
}
    public function calendar(Request $request)
{
    $staffId = $request->get('staff_id');
    $date = $request->get('date');

    $query = TimeSlot::with(['staff.user']);

    if ($staffId) {
        $query->where('staff_id', $staffId);
    }

    if ($date) {
        $query->where('date', $date);
    }

    $slots = $query
        ->orderBy('date')
        ->orderBy('start_time')
        ->get()
        ->groupBy('date');

    return view('time-slots.calendar', [
        'slotsByDate' => $slots,
        'staff' => Staff::with('user')->get(),
        'selectedStaff' => $staffId,
        'selectedDate' => $date,
    ]);
}

    public function create()
    {
        return view('time_slots.create', [
            'staff' => Staff::with('user')
                ->where('is_active', true)
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'is_available' => 'boolean',
        ]);

        // basic overlap protection
        $exists = TimeSlot::where('staff_id', $data['staff_id'])
            ->where('date', $data['date'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']]);
            })
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['start_time' => 'Overlapping time slot exists'])
                ->withInput();
        }

        TimeSlot::create([
            'staff_id' => $data['staff_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('time-slots.index')
            ->with('success', 'Time slot created.');
    }

    public function edit(TimeSlot $time_slot)
    {
        return view('time_slots.edit', [
            'slot' => $time_slot,
            'staff' => Staff::with('user')->get(),
        ]);
    }

    public function update(Request $request, TimeSlot $time_slot)
    {
        $data = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'is_available' => 'boolean',
        ]);

        $time_slot->update([
            'staff_id' => $data['staff_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('time-slots.index')
            ->with('success', 'Time slot updated.');
    }

    public function destroy(TimeSlot $time_slot)
    {
        $time_slot->delete();

        return redirect()
            ->route('time-slots.index')
            ->with('success', 'Time slot deleted.');
    }
  
}
