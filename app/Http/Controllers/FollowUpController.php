<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function create(Request $request, Visit $visit): View
    {
        abort_if($visit->patient->trashed(), 404);

        return view('visits.follow-up', [
            'visit' => $visit->load('followUp', 'payments'),
            'isFinished' => $visit->followUp !== null || $request->boolean('done'),
            'treatments' => Treatment::where('is_active', true)->inOrder()->get(),
            'bookedByDay' => Appointment::where('starts_at', '>=', today())
                ->where('status', '!=', Appointment::CANCELLED)
                ->pluck('starts_at')->countBy(fn ($startsAt): string => $startsAt->toDateString()),
        ]);
    }

    public function store(Request $request, Visit $visit): RedirectResponse
    {
        abort_if($visit->patient->trashed(), 404);

        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'reason' => ['nullable', 'string', 'max:255'],
            ...Treatment::pickerRules(),
        ]);

        $visit->followUp()->firstOrCreate([], [
            'patient_id' => $visit->patient_id,
            'type' => Appointment::FOLLOW_UP,
            'starts_at' => $data['date'].' '.$data['time'],
            'treatment' => Treatment::pickedName($data),
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()->route('visits.follow-up', $visit)->with('status', 'Follow-up booked.');
    }
}
