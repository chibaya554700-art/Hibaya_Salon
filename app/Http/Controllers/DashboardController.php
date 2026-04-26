<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_services'     => Service::count(),
            'total_appointments' => Appointment::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'total_revenue'      => Payment::where('status', 'paid')->sum('amount'),
            'pending_payments'   => Payment::where('status', 'unpaid')->count(),
        ];

        $recent_appointments = Appointment::with(['service', 'payment'])
                                          ->latest()
                                          ->take(5)
                                          ->get();

        return view('dashboard', compact('stats', 'recent_appointments'));
    }
}