<?php

return [
    'name'       => 'Patient Booking Platform',
    'env'        => 'development',
    'debug'      => true,
    'base_url'   => '/PatientBookingPlatform/public',
    'timezone'   => 'UTC',
    'session'    => [
        'name' => 'patient_booking_session',
        'lifetime' => 7200,
    ],
    'cancel_hours_before' => 24, // Cancel allowed if more than 24h before appointment
    'working_hours' => [
        'start' => 9,
        'end'   => 17,
    ],
    'slot_duration_minutes' => 30,
];
