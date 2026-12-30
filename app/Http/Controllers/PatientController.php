<?php

namespace App\Http\Controllers;

use App\Http\Requests\PatientRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        return view('patients.index', [
            'search' => $search,
            'patients' => Patient::query()
                ->when($search !== '', fn ($query) => $query->search($search))
                ->orderBy('name')->orderBy('id')
                ->paginate(20)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('patients.form', ['patient' => new Patient, 'startVisit' => $request->boolean('visit')]);
    }

    public function store(PatientRequest $request): RedirectResponse
    {
        $patient = Patient::create([...$request->validated(), 'age_recorded_on' => today()]);

        $destination = $request->boolean('start_visit') ? route('visits.create', ['patient' => $patient->id]) : route('patients.show', $patient);

        return redirect($destination)->with('status', "Patient {$patient->code} registered.");
    }

    public function show(Patient $patient): View
    {
        $visits = $patient->visits()->with(['items', 'payments', 'prescriptionItems', 'followUp'])
            ->orderByDesc('visited_on')->orderByDesc('id')->get();

        return view('patients.show', [
            'patient' => $patient,
            'visits' => $visits,
            'appointments' => $patient->appointments()->orderByDesc('starts_at')->get()->each->setRelation('patient', $patient),
            'balanceDue' => $visits->sum(fn (Visit $visit): int => $visit->due()),
        ]);
    }

    public function edit(Patient $patient): View
    {
        return view('patients.form', ['patient' => $patient, 'startVisit' => false]);
    }

    public function update(PatientRequest $request, Patient $patient): RedirectResponse
    {
        $data = $request->validated();

        if ((int) $data['age'] === $patient->current_age) {
            unset($data['age']);
        } else {
            $data['age_recorded_on'] = today();
        }

        $patient->update($data);

        return redirect()->route('patients.show', $patient)->with('status', 'Patient updated.');
    }

    /**
     * Hide the patient but keep the clinical and billing records.
     */
    public function destroy(Patient $patient): RedirectResponse
    {
        DB::transaction(function () use ($patient): void {
            $patient->appointments()->where('status', Appointment::SCHEDULED)->update(['status' => Appointment::CANCELLED]);
            $patient->delete();
        });

        return redirect()->route('patients.index')->with('status', 'Patient deleted.');
    }
}
