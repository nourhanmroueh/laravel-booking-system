<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        return view('staff.index', [
            'staff' => Staff::with(['user', 'services'])->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('staff.create', [
            'users' => User::doesntHave('staff')->get(),
            'services' => Service::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'job_title' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'services' => 'array',
            'services.*' => 'exists:services,id',
        ]);

        $staff = Staff::create([
            'user_id' => $data['user_id'],
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (!empty($data['services'])) {
            $staff->services()->sync($data['services']);
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff created successfully.');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', [
            'staff' => $staff,
            'services' => Service::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Staff $staff)
    {
        $data = $request->validate([
            'job_title' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'services' => 'array',
            'services.*' => 'exists:services,id',
        ]);

        $staff->update([
            'job_title' => $data['job_title'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $staff->services()->sync($data['services'] ?? []);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->services()->detach();
        $staff->delete();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff deleted.');
    }
}
