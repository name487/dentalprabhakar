<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function calendar(Request $request): View
    {
        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'view' => ['nullable', 'in:day,week,month'],
            'filter' => ['nullable', 'in:all,follow,repeat'],
        ]);

        $view = $request->input('view') ?? 'week';
        $filter = $request->input('filter') ?? 'all';
        $date = Carbon::parse($request->input('date') ?? 'today')->startOfDay();

        [$start, $end, $previous, $next] = match ($view) {
            'day' => [$date, $date, $date->copy()->subDay(), $date->copy()->addDay()],
            'week' => [
                $date->copy()->startOfWeek(Carbon::MONDAY), $date->copy()->endOfWeek(Carbon::SUNDAY),
                $date->copy()->subWeek(), $date->copy()->addWeek(),
            ],
            'month' => [
                $date->copy()->startOfMonth(), $date->copy()->endOfMonth(),
                $date->copy()->subMonthNoOverflow(), $date->copy()->addMonthNoOverflow(),
            ],
        };

        $heading = match ($view) {
            'day' => $date->format('l, j F Y'),
            'week' => $start->format('j M Y').' – '.$end->format('j M Y'),
            'month' => $date->format('F Y'),
        };

        $firstDay = $view === 'month' ? $start->copy()->startOfWeek(Carbon::MONDAY) : $start->copy();
        $lastDay = $view === 'month' ? $end->copy()->endOfWeek(Carbon::SUNDAY) : $end->copy();
        $days = [];

        for ($day = $firstDay->copy()->startOfDay(); $day->lte($lastDay); $day->addDay()) {
            $days[] = $day->copy();
        }

        $appointments = Appointment::with(['patient' => fn ($query) => $query->withExists('visits')])
            ->where('starts_at', '>=', $firstDay->copy()->startOfDay())
            ->where('starts_at', '<', $lastDay->copy()->startOfDay()->addDay())
            ->orderBy('starts_at')->get();

        $inPeriod = $appointments->filter(fn (Appointment $appointment): bool => $appointment->starts_at->between($start->copy()->startOfDay(), $end->copy()->endOfDay()));

        return view('appointments.calendar', [
            'view' => $view,
            'filter' => $filter,
            'date' => $date,
            'heading' => $heading,
            'previous' => $previous,
            'next' => $next,
            'days' => $days,
            'appointmentsByDay' => $this->byDay($appointments->filter(fn (Appointment $appointment): bool => match ($filter) {
                'follow' => $appointment->isFollowUp(),
                'repeat' => (bool) $appointment->patient->visits_exists,
                default => true,
            })),
            'loadByDay' => $this->loadByDay($appointments),
            'busiestDay' => $this->loadByDay($inPeriod)->sortDesc()->take(1),
            'statusCounts' => $inPeriod->countBy('status'),
        ]);
    }

    public function create(Request $request): View
    {
        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);

        return view('appointments.create', [
            'patients' => Patient::orderBy('name')->get(['id', 'name']),
            'treatments' => Treatment::where('is_active', true)->inOrder()->get(),
            'selectedPatientId' => $request->integer('patient'),
            'date' => max($request->input('date') ?? '', today()->toDateString()),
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
            'treatment' => Treatment::pickedName($data),
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()->route('calendar', ['date' => $data['date']])->with('status', 'Appointment booked.');
    }

    public function edit(Appointment $appointment): View
    {
        return view('appointments.edit', [
            'appointment' => $appointment,
            'treatments' => Treatment::where('is_active', true)->orWhere('name', $appointment->treatment)->inOrder()->get(),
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
            'treatment' => Treatment::pickedName($data),
            'reason' => $data['reason'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('calendar', ['date' => $data['date']])->with('status', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('calendar', ['date' => $appointment->starts_at->toDateString()])->with('status', 'Appointment deleted.');
    }

    /**
     * @param  Collection<int, Appointment>  $appointments
     * @return Collection<string, Collection<int, Appointment>>
     */
    private function byDay(Collection $appointments): Collection
    {
        return $appointments->groupBy(fn (Appointment $appointment): string => $appointment->starts_at->toDateString());
    }

    /**
     * @param  Collection<int, Appointment>  $appointments
     * @return Collection<string, int>
     */
    private function loadByDay(Collection $appointments): Collection
    {
        return $this->byDay($appointments->where('status', '!=', Appointment::CANCELLED))->map->count();
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function detailRules(): array
    {
        return [
            'time' => ['required', 'date_format:H:i'],
            'reason' => ['nullable', 'string', 'max:255'],
            ...Treatment::pickerRules(),
        ];
    }
}
