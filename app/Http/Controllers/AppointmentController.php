<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function calendar(Request $request): View
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d'], 'view' => ['nullable', 'in:day,week,month']]);

        $view = $request->input('view') ?? 'week';
        $date = Carbon::parse($request->input('date') ?? 'today')->startOfDay();

        [$start, $end, $heading, $previous, $next] = match ($view) {
            'day' => [$date, $date, $date->format('j M Y'), $date->copy()->subDay(), $date->copy()->addDay()],
            'week' => [
                $date->copy()->startOfWeek(Carbon::MONDAY), $date->copy()->endOfWeek(Carbon::SUNDAY),
                $date->copy()->startOfWeek(Carbon::MONDAY)->format('j M Y').' – '.$date->copy()->endOfWeek(Carbon::SUNDAY)->format('j M Y'),
                $date->copy()->subWeek(), $date->copy()->addWeek(),
            ],
            'month' => [
                $date->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY), $date->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY),
                $date->format('F Y'), $date->copy()->subMonthNoOverflow(), $date->copy()->addMonthNoOverflow(),
            ],
        };

        $days = [];

        for ($day = $start->copy()->startOfDay(); $day->lte($end); $day->addDay()) {
            $days[] = $day->copy();
        }

        return view('appointments.calendar', [
            'view' => $view,
            'date' => $date,
            'heading' => $heading,
            'previous' => $previous,
            'next' => $next,
            'days' => $days,
            'appointmentsByDay' => Appointment::with('patient')
                ->where('starts_at', '>=', $start->copy()->startOfDay())
                ->where('starts_at', '<', $end->copy()->startOfDay()->addDay())
                ->orderBy('starts_at')->get()
                ->groupBy(fn (Appointment $appointment): string => $appointment->starts_at->toDateString()),
        ]);
    }

    public function create(Request $request): View
    {
        return view('appointments.create', [
            'patients' => Patient::orderBy('name')->get(['id', 'name']),
            'treatments' => Treatment::orderBy('name')->pluck('name'),
            'selectedPatientId' => $request->integer('patient'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', Rule::exists('patients', 'id')->withoutTrashed()],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            ...$this->detailRules(),
        ]);

        Appointment::create([
            'patient_id' => $data['patient_id'],
            'starts_at' => $data['date'].' '.$data['time'],
            'treatment' => $data['treatment'],
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()->route('calendar', ['date' => $data['date']])->with('status', 'Appointment booked.');
    }

    public function edit(Appointment $appointment): View
    {
        return view('appointments.edit', [
            'appointment' => $appointment,
            'treatments' => Treatment::orderBy('name')->pluck('name')->push($appointment->treatment)->unique(),
        ]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(Appointment::STATUSES)],
            ...$this->detailRules(),
        ]);

        $appointment->update([
            'starts_at' => $data['date'].' '.$data['time'],
            'treatment' => $data['treatment'],
            'reason' => $data['reason'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('calendar', ['date' => $data['date']])->with('status', 'Appointment updated.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function detailRules(): array
    {
        return [
            'time' => ['required', 'date_format:H:i'],
            'treatment' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
