<?php

namespace App\Controllers;

use App\Models\Appointment;
use Core\Controller;

class DoctorController extends Controller
{
    public function dashboard(): void
    {
        require_auth('doctor');
        $doctorId = (int) $_SESSION['user']['doctor_id'];
        $from = date('Y-m-d 00:00:00');
        $to = date('Y-m-d 23:59:59', strtotime('+7 days'));
        $appointments = Appointment::findByDoctor($doctorId, $from, $to);
        $this->render('doctor/dashboard', ['appointments' => $appointments], 'doctor_dashboard');
    }
}
