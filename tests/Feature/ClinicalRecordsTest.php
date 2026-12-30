<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalRecordsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    private function recordVisit(Patient $patient): Visit
    {
        $this->post('/visits', [
            'patient_id' => $patient->id,
            'items' => [['description' => 'Consultation', 'qty' => 1, 'rate' => 500]],
            'mode' => 'Cash',
            'diagnosis' => 'Gingivitis',
        ])->assertSessionHasNoErrors();

        return Visit::latest('id')->firstOrFail();
    }

    public function test_a_follow_up_is_booked_once_and_linked_to_its_visit(): void
    {
        $patient = Patient::factory()->create();
        $visit = $this->recordVisit($patient);
        $url = "/visits/{$visit->id}/follow-up";
        $date = today()->addWeek()->toDateString();
        $data = ['date' => $date, 'time' => '10:30', 'new_treatment' => 'Crown', 'new_treatment_price' => 5000];

        $this->post($url, ['date' => $date, 'time' => '10:30'])->assertSessionHasErrors('treatment');
        $this->post($url, $data)->assertSessionHasNoErrors()->assertRedirect($url);
        $this->post($url, $data);

        $appointment = Appointment::sole();
        $this->assertTrue($appointment->isFollowUp());
        $this->assertSame([$visit->id, $patient->id, "{$date} 10:30:00", 'Crown'], [
            $appointment->visit_id, $appointment->patient_id, $appointment->starts_at->toDateTimeString(), $appointment->treatment,
        ]);
        $this->assertSame(5000, Treatment::sole()->price);
        $this->get($url)->assertSee('Visit complete');
        $this->get("/visits/{$visit->id}/prescription")->assertSee('Next visit');
    }

    public function test_calendar_filters_and_appointment_deletion(): void
    {
        $repeatPatient = Patient::factory()->create(['name' => 'Repeat Person']);
        $newPatient = Patient::factory()->create(['name' => 'Brand New']);
        $this->recordVisit($repeatPatient);
        $repeatPatient->appointments()->create(['starts_at' => today()->setTime(9, 0), 'treatment' => 'Review', 'type' => Appointment::FOLLOW_UP]);
        $booking = $newPatient->appointments()->create(['starts_at' => today()->setTime(10, 0), 'treatment' => 'Scaling']);

        $this->get('/calendar')->assertSee('Repeat Person')->assertSee('Brand New');
        $this->get('/calendar?filter=follow')->assertSee('Repeat Person')->assertDontSee('Brand New');
        $this->get('/calendar?view=day&filter=repeat')->assertSee('Repeat Person')->assertDontSee('Brand New');

        $this->delete("/appointments/{$booking->id}")->assertRedirect();
        $this->assertModelMissing($booking);
    }

    public function test_registration_saves_the_medical_profile_and_can_lead_into_a_visit(): void
    {
        $basics = ['name' => 'Asha Rao', 'age' => 30, 'gender' => 'Female'];
        $response = $this->post('/patients', [
            ...$basics,
            'start_visit' => 1,
            'conditions' => ['Diabetes'],
            'allergies' => ['NSAIDs'],
            'sensitivities' => ['Cold'],
            'vitals' => ['bp' => '120/80', 'temp' => '98.6'],
            'current_medicines' => 'Metformin',
        ])->assertSessionHasNoErrors();

        $patient = Patient::sole();
        $response->assertRedirect(route('visits.create', ['patient' => $patient->id]));
        $this->assertSame([['Diabetes'], ['NSAIDs'], ['Cold']], [$patient->conditions, $patient->allergies, $patient->sensitivities]);
        $this->get("/patients/{$patient->id}")->assertSee('Allergy: NSAIDs')->assertSee('98.6°F')->assertSee('Metformin');

        $this->put("/patients/{$patient->id}", $basics)->assertSessionHasNoErrors();
        $this->assertSame([], $patient->fresh()->allergies);
    }

    public function test_dashboard_lists_todays_visits(): void
    {
        $this->recordVisit(Patient::factory()->create(['name' => 'Walk In']));

        $this->get('/')->assertSee('Walk In')->assertSee('₹500 collected');
    }

    public function test_prescription_and_bill_download_as_pdfs(): void
    {
        $visit = $this->recordVisit(Patient::factory()->create());

        foreach (['prescription', 'bill'] as $document) {
            $response = $this->get("/visits/{$visit->id}/{$document}/download")->assertOk()->assertHeader('content-type', 'application/pdf');

            $response->assertDownload(ucfirst($document).'_'.$visit->patient->code.'_'.today()->toDateString().'_'.$visit->billNumber().'.pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }

        $this->get("/visits/{$visit->id}/other/download")->assertNotFound();

        auth()->logout();
        $this->get("/visits/{$visit->id}/bill/download")->assertRedirect('/login');
    }
}
