<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
  public function index()
{
   

    $user = auth()->user();

        // Client redirect to bookings
        if ($user->roles()->where('name', 'viewer')->exists()) {
            return redirect()->route('bookings.index');
        }

        // Admin / Staff dashboard
        return view('dashboard', [
            'servicesCount' => Service::count(),
            'staffCount' => Staff::count(),
            'bookingsCount' => Booking::count(),
        ]);
    }
}
