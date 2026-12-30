<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitRequest;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitController extends Controller
{
    /**
     * Choose a patient first, then show the visit steps for that patient.
     */
    public function create(Request $request): View
    {
        $appointment = Appointment::where('status', Appointment::SCHEDULED)->find($request->integer('appointment'));
        $patient = Patient::with(['visits' => fn ($query) => $query->with('prescriptionItems')->orderByDesc('visited_on')->orderByDesc('id')])
            ->find($appointment->patient_id ?? $request->integer('patient'));

        if ($patient === null) {
            $search = $request->string('q')->trim()->toString();

            return view('visits.choose-patient', [
                'search' => $search,
                'patients' => Patient::when($search !== '', fn ($query) => $query->search($search))->orderBy('name')->limit(25)->get(),
            ]);
        }

        $treatments = Treatment::where('is_active', true)->inOrder()->get();
        $firstTreatment = $treatments->firstWhere('name', $appointment?->treatment) ?? $treatments->firstWhere('name', 'Consultation');

        return view('visits.create', [
            'patient' => $patient,
            'treatments' => $treatments,
            'medicines' => Medicine::orderBy('name')->get(),
            'appointment' => $appointment,
            'defaultItems' => [[
                'description' => $firstTreatment->name ?? 'Consultation',
                'qty' => 1,
                'rate' => $firstTreatment === null ? config('clinic.consultation_fee') : ($firstTreatment->price ?? 0),
            ]],
        ]);
    }

    public function store(VisitRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $vitals = array_filter($data['vitals'] ?? [], filled(...));

        $visit = DB::transaction(function () use ($request, $data, $vitals): Visit {
            $visit = Visit::create([
                'patient_id' => $data['patient_id'],
                'user_id' => $request->user()->id,
                'visited_on' => today(),
                'visit_time' => now()->format('H:i'),
                'vitals' => $vitals,
                'complaint' => $data['complaint'] ?? null,
                'findings' => $data['findings'] ?? null,
                'teeth' => array_map(intval(...), array_values($data['teeth'] ?? [])),
                'diagnosis' => $data['diagnosis'],
                'treatment_done' => $data['treatment_done'] ?? null,
                'plan' => $data['plan'] ?? null,
                'instructions' => array_values($data['instructions'] ?? []),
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

            if ($vitals !== []) {
                $visit->patient->update(['vitals' => [...$visit->patient->vitals ?? [], ...$vitals]]);
            }

            if (isset($data['appointment_id'])) {
                Appointment::whereKey($data['appointment_id'])
                    ->where('patient_id', $data['patient_id'])
                    ->where('status', Appointment::SCHEDULED)
                    ->update(['status' => Appointment::COMPLETED]);
            }

            return $visit;
        });

        return redirect()->route('visits.follow-up', $visit)->with('status', 'Visit saved.');
    }

    public function prescription(Visit $visit): View
    {
        return $this->document($visit, 'prescription');
    }

    public function bill(Visit $visit): View
    {
        return $this->document($visit, 'bill');
    }

    public function download(Visit $visit, string $document): Response
    {
        $filename = ucfirst($document).'_'.$visit->patient->code.'_'.$visit->visited_on->toDateString().'_'.$visit->billNumber().'.pdf';

        return Pdf::loadHTML($this->document($visit, $document, forPdf: true)->render())
            ->setPaper('a4')
            ->setOption('isFontSubsettingEnabled', true)
            ->download($filename);
    }

    private function document(Visit $visit, string $document, bool $forPdf = false): View
    {
        return view("visits.{$document}", [
            'visit' => $visit->load('patient', 'items', 'payments', 'prescriptionItems', 'followUp'),
            'forPdf' => $forPdf,
        ]);
    }
}
