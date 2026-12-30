<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a starter catalog, plus a sample login and patients outside production.
     */
    public function run(): void
    {
        foreach (['Consultation' => 500, 'Scaling' => 1200, 'Root Canal' => 4500, 'Extraction' => 1500] as $name => $price) {
            Treatment::firstOrCreate(['name' => $name], ['price' => $price]);
        }

        foreach ([
            ['Amoxicillin 500mg', '1 cap', '1-1-1', '5 days'],
            ['Ibuprofen 400mg', '1 tab', '1-0-1', '3 days'],
            ['Paracetamol 650mg', '1 tab', 'SOS', '3 days'],
        ] as [$name, $dose, $frequency, $duration]) {
            Medicine::firstOrCreate(['name' => $name], compact('dose', 'frequency', 'duration'));
        }

        if (app()->isProduction() || User::where('email', 'test@example.com')->exists()) {
            return;
        }

        // Local sample login; the password is the one set in UserFactory.
        $user = User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);

        $one = Patient::factory()->create([
            'name' => 'Sample Patient One', 'age' => 34, 'gender' => 'Female', 'mobile' => '90000 00001', 'allergies' => ['Penicillin'],
        ]);
        $two = Patient::factory()->create([
            'name' => 'Sample Patient Two', 'age' => 52, 'gender' => 'Male', 'mobile' => '90000 00002', 'conditions' => ['Diabetes', 'Hypertension'],
        ]);

        $one->appointments()->create(['starts_at' => today()->setTime(11, 0), 'treatment' => 'Root Canal', 'reason' => 'Tooth pain']);
        $two->appointments()->create(['starts_at' => today()->addDays(2)->setTime(17, 30), 'treatment' => 'Scaling']);

        $visit = $two->visits()->create([
            'user_id' => $user->id, 'visited_on' => today()->subDays(14), 'complaint' => 'Bleeding gums', 'diagnosis' => 'Gingivitis',
            'treatment_done' => 'Scaling', 'teeth' => [31, 41], 'subtotal' => 1200, 'discount' => 0, 'total' => 1200,
        ]);
        $visit->items()->create(['description' => 'Scaling', 'qty' => 1, 'rate' => 1200]);
        $visit->payments()->create(['amount' => 700, 'mode' => 'Cash', 'paid_on' => $visit->visited_on]);
    }
}
