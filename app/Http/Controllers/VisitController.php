<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitRequest;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function create(Request $request): View
    {
        $appointment = Appointment::where('status', Appointment::SCHEDULED)->find($request->integer('appointment'));
        $treatments = Treatment::orderBy('name')->get();
        $firstTreatment = $treatments->firstWhere('name', $appointment?->treatment)
            ?? $treatments->firstWhere('name', 'Consultation');

        return view('visits.create', [
            'patients' => Patient::orderBy('name')->get(['id', 'name', 'allergies', 'conditions']),
            'treatments' => $treatments,
            'medicines' => Medicine::orderBy('name')->get(),
            'appointment' => $appointment,
            'selectedPatientId' => $appointment->patient_id ?? $request->integer('patient'),
            'defaultItems' => [[
                'description' => $firstTreatment->name ?? '',
                'qty' => 1,
                'rate' => $firstTreatment->price ?? 0,
            ]],
        ]);
    }

    public function store(VisitRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $visit = DB::transaction(function () use ($request, $data): Visit {
            $visit = Visit::create([
                'patient_id' => $data['patient_id'],
                'user_id' => $request->user()->id,
                'visited_on' => today(),
                'complaint' => $data['complaint'] ?? null,
                'teeth' => array_map(intval(...), array_values($data['teeth'] ?? [])),
                'diagnosis' => $data['diagnosis'],
                'treatment_done' => $data['treatment_done'] ?? null,
                'precautions' => $data['precautions'] ?? null,
                'subtotal' => $request->subtotal(),
                'discount' => $request->discount(),
                'total' => $request->total(),
            ]);

            $visit->items()->createMany($data['items']);
            $visit->prescriptionItems()->createMany($data['medicines'] ?? []);

            if ($request->paid() > 0) {
                $visit->payments()->create(['amount' => $request->paid(), 'mode' => $data['mode'], 'paid_on' => today()]);
            }

            if (isset($data['appointment_id'])) {
                Appointment::whereKey($data['appointment_id'])
                    ->where('patient_id', $data['patient_id'])
                    ->where('status', Appointment::SCHEDULED)
                    ->update(['status' => Appointment::COMPLETED]);
            }

            if (isset($data['follow_up_date'], $data['follow_up_time'])) {
                Appointment::create([
                    'patient_id' => $data['patient_id'],
                    'starts_at' => $data['follow_up_date'].' '.$data['follow_up_time'],
                    'treatment' => 'Follow-up',
                ]);
            }

            return $visit;
        });

        return redirect()->route('patients.show', $visit->patient_id)->with('status', 'Visit saved.');
    }

    public function prescription(Visit $visit): View
    {
        return view('visits.prescription', ['visit' => $visit->load('patient', 'prescriptionItems')]);
    }

    public function bill(Visit $visit): View
    {
        return view('visits.bill', ['visit' => $visit->load('patient', 'items', 'payments')]);
    }
}
