<?php

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialization;
use Core\Controller;

class PatientController extends Controller
{
    public function dashboard(): void
    {
        require_auth('patient');
        $patientId = (int) $_SESSION['user']['patient_id'];
        $all = Appointment::findByPatient($patientId, false);
        $upcoming = array_filter($all, function ($a) {
            return $a['status'] === 'scheduled' && strtotime($a['appointment_at']) >= time();
        });
        $upcoming = array_slice(array_values($upcoming), 0, 5);
        $next = $upcoming[0] ?? null;
        $this->render('patient/dashboard', [
            'upcoming' => $upcoming,
            'upcomingCount' => count(array_filter($all, function ($a) {
                return $a['status'] === 'scheduled' && strtotime($a['appointment_at']) >= time();
            })),
            'nextAppointment' => $next,
        ], 'patient_dashboard');
    }

    public function appointments(): void
    {
        require_auth('patient');
        $patientId = (int) $_SESSION['user']['patient_id'];
        $appointments = Appointment::findByPatient($patientId, false);
        $this->render('patient/appointments', ['appointments' => $appointments], 'patient_dashboard');
    }

    public function appointmentDetail(string $id): void
    {
        require_auth('patient');
        $patientId = (int) $_SESSION['user']['patient_id'];
        $appointment = Appointment::findById((int) $id);
        if (!$appointment || (int) $appointment['patient_id'] !== $patientId) {
            flash_set('error', 'Appointment not found.');
            redirect(base_url('patient/appointments'));
        }
        $this->render('patient/appointment_detail', ['appointment' => $appointment], 'patient_dashboard');
    }

    public function bookForm(): void
    {
        require_auth('patient');
        $specializationId = !empty($_GET['specialization_id']) ? (int) $_GET['specialization_id'] : null;
        $doctors = Doctor::findAllActive($specializationId);
        $specializations = Specialization::findAll();
        $error = flash_get('error');
        $this->render('patient/book_appointment', [
            'doctors' => $doctors,
            'specializations' => $specializations,
            'selectedSpecializationId' => $specializationId,
            'error' => $error,
        ], 'patient_dashboard');
    }

    public function bookSubmit(): void
    {
        require_auth('patient');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('patient/book'));
        }
        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $slot = trim($_POST['slot'] ?? '');
        $reason = trim($_POST['reason'] ?? '');
        $reason = $reason !== '' ? $reason : null;
        if (strlen($reason ?? '') > 2000) {
            flash_set('error', 'Reason/notes must be at most 2000 characters.');
            redirect(base_url('patient/book'));
        }
        if (!$doctorId || !$slot) {
            flash_set('error', 'Please select a doctor and time slot.');
            redirect(base_url('patient/book'));
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $slot)) {
            flash_set('error', 'Invalid time slot.');
            redirect(base_url('patient/book'));
        }
        $doctor = Doctor::findById($doctorId);
        if (!$doctor || $doctor['status'] !== 'active') {
            flash_set('error', 'Invalid doctor.');
            redirect(base_url('patient/book'));
        }
        if (!Appointment::isSlotFree($doctorId, $slot)) {
            flash_set('error', 'This slot is no longer available.');
            redirect(base_url('patient/book'));
        }
        $patientId = (int) $_SESSION['user']['patient_id'];
        Appointment::create($patientId, $doctorId, $slot, $reason);
        flash_set('success', 'Appointment booked successfully.');
        redirect(base_url('patient'));
    }
}
