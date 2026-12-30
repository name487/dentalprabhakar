<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ClinicTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function visitData(Patient $patient, array $overrides = []): array
    {
        return [
            'patient_id' => $patient->id,
            'items' => [
                ['description' => 'Scaling', 'qty' => 1, 'rate' => 1200],
                ['description' => 'X-ray', 'qty' => 2, 'rate' => 150],
            ],
            'discount' => 100,
            'mode' => 'Cash',
            'diagnosis' => 'Gingivitis',
            ...$overrides,
        ];
    }

    public function test_guests_are_sent_to_login(): void
    {
        $visitCount = Visit::count();

        foreach (['/', '/patients', '/calendar', '/catalog', '/visits/create', '/visits/1/bill'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->post('/visits')->assertRedirect('/login');
        $this->assertSame($visitCount, Visit::count());
    }

    public function test_login_checks_the_password_and_limits_attempts(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_every_page_renders_with_sample_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::firstOrFail());

        $urls = [
            '/', '/patients', '/patients/create', '/patients/2', '/patients/2/edit', '/calendar', '/calendar?view=day', '/calendar?view=month',
            '/appointments/create?patient=1', '/appointments/1/edit', '/visits/create', '/visits/create?appointment=1', '/visits/1/bill',
            '/visits/1/prescription', '/visits/1/follow-up', '/visits/1/follow-up?done=1', '/visits/create?q=sample', '/visits/create?patient=2',
            '/patients/create?visit=1', '/calendar?filter=follow', '/calendar?view=day&filter=repeat', '/catalog', '/catalog/treatments', '/catalog/medicines/create', '/catalog/medicines/1/edit', '/catalog/treatments/1/edit',
        ];

        foreach ($urls as $url) {
            $this->assertSame(200, $this->get($url)->status(), $url);
        }

        $this->get('/patients/2')->assertSee('₹500')->assertSee('PAT-P002');
    }

    public function test_patients_can_be_registered_searched_and_edited(): void
    {
        $this->signIn();
        $data = ['name' => 'Asha Rao', 'age' => 30, 'gender' => 'Female', 'mobile' => '98765 43210'];

        $this->post('/patients', $data)->assertRedirect();
        $patient = Patient::sole();
        Patient::factory()->create(['name' => 'Someone Else', 'mobile' => null]);

        foreach (['asha', '98765', $patient->code] as $term) {
            $this->get('/patients?q='.urlencode($term))->assertSee('Asha Rao')->assertDontSee('Someone Else');
        }

        $this->travel(2)->years();
        $this->assertSame(32, $patient->fresh()->current_age);
        $this->put("/patients/{$patient->id}", [...$data, 'age' => 32, 'allergies' => ['Penicillin']])->assertRedirect();
        $this->assertSame(32, $patient->fresh()->current_age);
        $this->assertSame(['Penicillin'], $patient->fresh()->allergies);
    }

    public function test_deleting_a_patient_keeps_records_and_cancels_appointments(): void
    {
        $this->signIn();
        $patient = Patient::factory()->create();
        $this->post('/visits', $this->visitData($patient));
        $appointment = $patient->appointments()->create(['starts_at' => now()->addDay(), 'treatment' => 'Scaling']);

        $this->delete("/patients/{$patient->id}")->assertRedirect('/patients');

        $this->assertSoftDeleted($patient);
        $this->assertSame(Appointment::CANCELLED, $appointment->fresh()->status);
        $this->get("/patients/{$patient->id}")->assertNotFound();
        $this->get('/visits/'.Visit::sole()->id.'/bill')->assertOk()->assertSee($patient->name);
        $this->get('/calendar?view=month&date='.now()->addDay()->toDateString())->assertOk();
    }

    public function test_appointments_can_be_booked_and_managed(): void
    {
        $this->signIn();
        $patient = Patient::factory()->create();
        $data = ['patient_id' => $patient->id, 'date' => today()->addDay()->toDateString(), 'time' => '17:30', 'treatment' => 'Scaling'];

        $this->post('/appointments', [...$data, 'date' => today()->subDay()->toDateString()])->assertSessionHasErrors('date');
        $this->post('/appointments', $data)->assertRedirect(route('calendar', ['date' => $data['date']]));

        $appointment = Appointment::sole();
        $this->assertSame($data['date'].' 17:30:00', $appointment->starts_at->toDateTimeString());
        $this->get('/calendar?date='.$data['date'])->assertSee('5:30 PM')->assertSee($patient->name);

        $this->put("/appointments/{$appointment->id}", [...$data, 'status' => 'No_show'])->assertRedirect();
        $this->assertSame('No_show', $appointment->fresh()->status);
    }

    public function test_a_visit_saves_everything_and_completes_its_appointment(): void
    {
        $user = $this->signIn();
        $patient = Patient::factory()->create();
        $appointment = $patient->appointments()->create(['starts_at' => now(), 'treatment' => 'Scaling']);

        $this->post('/visits', $this->visitData($patient, [
            'appointment_id' => $appointment->id,
            'teeth' => ['31', '41'],
            'medicines' => [['medicine' => 'Ibuprofen 400mg', 'dose' => '1 tab', 'frequency' => '1-0-1', 'duration' => '3 days', 'timing' => 'After food']],
            'vitals' => ['bp' => '130/85', 'pulse' => ''],
            'findings' => 'Swollen gums',
            'plan' => 'Review in a week',
            'instructions' => ['Use a soft brush on the treated area'],
        ]))->assertSessionHasNoErrors()->assertRedirect('/visits/1/follow-up');

        $visit = Visit::sole();
        $this->assertSame(['bp' => '130/85'], $visit->vitals);
        $this->assertSame(['bp' => '130/85'], $patient->fresh()->vitals);
        $this->assertSame('After food', $visit->prescriptionItems->sole()->timing);
        $this->get("/visits/{$visit->id}/prescription")->assertSee('Review in a week')->assertSee('Use a soft brush on the treated area');
        $this->get("/patients/{$patient->id}")->assertSee('Swollen gums')->assertSee('BP 130/85');
        $this->assertSame([1500, 100, 1400, 1400, 0], [$visit->subtotal, $visit->discount, $visit->total, $visit->paid(), $visit->due()]);
        $this->assertSame([31, 41], $visit->teeth);
        $this->assertSame($user->id, $visit->user_id);
        $this->assertCount(2, $visit->items);
        $this->assertSame('Ibuprofen 400mg', $visit->prescriptionItems->sole()->medicine);
        $this->assertSame(Appointment::COMPLETED, $appointment->fresh()->status);
        $this->get('/')->assertSee('₹1,400');
    }

    /**
     * @return array<string, array{array<string, mixed>, int, int}>
     */
    public static function paymentCases(): array
    {
        return [
            'part payment' => [['paid' => 400, 'mode' => 'UPI'], 400, 1000],
            'nothing paid' => [['paid' => 0], 0, 1400],
            'pay later' => [['mode' => 'Pay later'], 0, 1400],
            'fully discounted' => [['discount' => 1500], 0, 0],
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('paymentCases')]
    public function test_visit_payment_amounts(array $overrides, int $paid, int $due): void
    {
        $this->signIn();
        $this->post('/visits', $this->visitData(Patient::factory()->create(), $overrides))->assertSessionHasNoErrors();

        $this->assertSame([$paid, $due], [Visit::sole()->paid(), Visit::sole()->due()]);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidVisits(): array
    {
        return [
            'discount above subtotal' => [['discount' => 1501], 'discount'],
            'paid above total' => [['paid' => 1401], 'paid'],
            'pay later with an amount' => [['paid' => 100, 'mode' => 'Pay later'], 'mode'],
            'no items' => [['items' => []], 'items'],
            'items not a list' => [['items' => ['x']], 'items.0.description'],
            'unknown tooth' => [['teeth' => [99]], 'teeth.0'],
            'no diagnosis' => [['diagnosis' => ''], 'diagnosis'],
            'malformed blood pressure' => [['vitals' => ['bp' => 'high']], 'vitals.bp'],
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('invalidVisits')]
    public function test_invalid_visits_are_rejected(array $overrides, string $errorField): void
    {
        $this->signIn();
        $this->from('/visits/create')->post('/visits', $this->visitData(Patient::factory()->create(), $overrides))->assertSessionHasErrors($errorField);

        $this->assertSame(0, Visit::count());
        $this->get('/visits/create')->assertOk();
    }

    public function test_later_payments_cannot_exceed_the_balance(): void
    {
        $this->signIn();
        $this->post('/visits', $this->visitData(Patient::factory()->create(), ['paid' => 400]));
        $url = '/visits/'.Visit::sole()->id.'/payments';

        $this->post($url, ['amount' => 1001, 'mode' => 'Cash'])->assertSessionHasErrors('amount');
        $this->post($url, ['amount' => 1000, 'mode' => 'UPI'])->assertSessionHasNoErrors();
        $this->post($url, ['amount' => 1, 'mode' => 'Cash'])->assertSessionHasErrors('amount');

        $this->assertSame(0, Visit::sole()->due());
    }

    public function test_catalog_items_can_be_managed(): void
    {
        $this->signIn();

        $this->post('/catalog/treatments', ['name' => 'Filling', 'price' => 120000, 'is_active' => 1])->assertRedirect('/catalog/treatments');
        $this->post('/catalog/treatments', ['name' => 'Filling', 'price' => 1, 'is_active' => 1])->assertSessionHasErrors('name');
        $this->get('/catalog/treatments')->assertSee('₹1,20,000');

        $treatment = Treatment::sole();
        $this->put("/catalog/treatments/{$treatment->id}", ['name' => 'Filling', 'price' => 900, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertSame(900, $treatment->fresh()->price);

        $this->get('/appointments/create')->assertSee('value="Filling"', false);
        $this->patch("/catalog/treatments/{$treatment->id}/toggle")->assertRedirect();
        $this->assertFalse($treatment->fresh()->is_active);
        $this->get('/appointments/create')->assertDontSee('value="Filling"', false);

        $this->delete("/catalog/treatments/{$treatment->id}")->assertRedirect('/catalog/treatments');
        $this->assertModelMissing($treatment);
        $this->get('/catalog/users/create')->assertNotFound();
    }
}
