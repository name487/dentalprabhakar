<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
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
            'todaysVisits' => Visit::with(['patient', 'payments', 'followUp'])
                ->whereDate('visited_on', today())
                ->orderByDesc('visit_time')->orderByDesc('id')->get(),
        ]);
    }
}
