<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Clinic details
    |--------------------------------------------------------------------------
    |
    | Shown in the page header and on printed prescriptions and bills.
    |
    */

    'name' => env('CLINIC_NAME', 'My Dental Clinic'),
    'doctor' => env('CLINIC_DOCTOR', 'Dr. Sample Dentist'),
    'qualification' => env('CLINIC_QUALIFICATION'),
    'registration_number' => env('CLINIC_REGISTRATION_NUMBER'),
    'address' => env('CLINIC_ADDRESS'),
    'phone' => env('CLINIC_PHONE'),
    'hours' => env('CLINIC_HOURS'),

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    */

    'consultation_fee' => (int) env('CLINIC_CONSULTATION_FEE', 500),
    'appointment_time' => env('CLINIC_APPOINTMENT_TIME', '11:00'),
    'follow_up_days' => (int) env('CLINIC_FOLLOW_UP_DAYS', 7),
    'follow_up_time' => env('CLINIC_FOLLOW_UP_TIME', '10:30'),

    /*
    |--------------------------------------------------------------------------
    | Suggestions offered in forms
    |--------------------------------------------------------------------------
    */

    'conditions' => [
        'Diabetes', 'Hypertension', 'Heart disease', 'Asthma', 'Thyroid', 'Bleeding disorder', 'Epilepsy', 'Pregnancy',
        'On blood thinners', 'Kidney disease',
    ],
    'sensitivities' => ['Cold', 'Hot', 'Sweet', 'Biting / pressure', 'Brushing', 'None'],
    'allergies' => ['Penicillin', 'NSAIDs', 'Local anaesthetic', 'Sulfa drugs', 'Latex', 'Metronidazole', 'None known'],
    'frequencies' => [
        '1-0-1 (morning & night)', '1-1-1 (three times a day)', '1-0-0 (morning)', '0-0-1 (night)', 'Every 6 hours',
        'SOS (only if needed)', 'Apply 3 times a day', 'Rinse twice a day', 'OD', 'BD', 'TID', 'QID',
    ],
    'durations' => ['1 day', '3 days', '5 days', '7 days', '10 days', '15 days', '1 month'],
    'timings' => ['After food', 'Before food', 'With food'],
    'instructions' => [
        'Do not eat or drink for 1 hour',
        'Do not spit or rinse forcefully for 24 hours',
        'Apply an ice pack on the cheek, 10 minutes at a time',
        'Avoid hot food and drinks for 24 hours',
        'Chew on the other side until the next visit',
        'Complete the full antibiotic course',
        'Warm salt-water rinses from tomorrow, 3–4 times a day',
        'Call the clinic if bleeding does not stop in 1 hour',
        'Use a soft brush on the treated area',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allergy warnings
    |--------------------------------------------------------------------------
    |
    | Parts of generic medicine names that trigger a warning for each allergy.
    |
    */

    'allergy_medicines' => [
        'Penicillin' => ['amoxicillin', 'amoxycillin', 'clavulan', 'penicillin', 'ampicillin', 'cloxacillin'],
        'NSAIDs' => [
            'ibuprofen', 'diclofenac', 'aceclofenac', 'ketorolac', 'naproxen', 'aspirin', 'mefenamic', 'ketoprofen', 'piroxicam',
            'etoricoxib', 'nimesulide',
        ],
        'Local anaesthetic' => ['lignocaine', 'lidocaine', 'benzocaine', 'articaine', 'bupivacaine'],
        'Metronidazole' => ['metronidazole'],
        'Sulfa drugs' => ['sulfa', 'sulpha'],
    ],

];
