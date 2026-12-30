<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Visit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'todaysAppointments' => Appointment::with('patient')
                ->whereDate('starts_at', today())
                ->orderBy('starts_at')->get(),
            'upcomingAppointments' => Appointment::with('patient')
                ->where('status', Appointment::SCHEDULED)
                ->where('starts_at', '>=', today()->addDay())
                ->where('starts_at', '<', today()->addDays(8))
                ->orderBy('starts_at')->get(),
            'visitsToday' => Visit::whereDate('visited_on', today())->count(),
            'collectedToday' => (int) Payment::whereHas('visit', fn ($query) => $query->whereDate('visited_on', today()))->sum('amount'),
            'patientCount' => Patient::count(),
        ]);
    }
}
