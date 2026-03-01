<?php

namespace App\Controllers;

use App\Models\Appointment;
use Core\Controller;
use Core\Database;

class AppointmentController extends Controller
{
    public function availableSlots(): void
    {
        require_auth('patient');
        $doctorId = (int) ($_GET['doctor_id'] ?? 0);
        $date = $_GET['date'] ?? '';
        if (!$doctorId || !$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $this->json(['slots' => []]);
        }
        $config = $GLOBALS['APP_CONFIG'] ?? [];
        $startHour = $config['working_hours']['start'] ?? 9;
        $endHour = $config['working_hours']['end'] ?? 17;
        $duration = $config['slot_duration_minutes'] ?? 30;
        $booked = Appointment::getBookedSlots($doctorId, $date);
        $slots = [];
        $today = date('Y-m-d');
        for ($h = $startHour; $h < $endHour; $h++) {
            for ($m = 0; $m < 60; $m += $duration) {
                $dt = sprintf('%s %02d:%02d:00', $date, $h, $m);
                if ($date === $today && strtotime($dt) <= time()) {
                    continue;
                }
                if (!in_array($dt, $booked, true)) {
                    $slots[] = $dt;
                }
            }
        }
        $this->json(['slots' => $slots]);
    }

    public function cancelByPatient(string $id): void
    {
        require_auth('patient');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('patient/appointments'));
        }
        $appointmentId = (int) $id;
        $patientId = (int) $_SESSION['user']['patient_id'];
        $appointment = Appointment::findById($appointmentId);
        if (!$appointment || (int) $appointment['patient_id'] !== $patientId) {
            flash_set('error', 'Appointment not found.');
            redirect(base_url('patient/appointments'));
        }
        if ($appointment['status'] !== 'scheduled') {
            flash_set('error', 'Only scheduled appointments can be cancelled.');
            redirect(base_url('patient/appointments'));
        }
        $cancelHours = $GLOBALS['APP_CONFIG']['cancel_hours_before'] ?? 24;
        if (strtotime($appointment['appointment_at']) - ($cancelHours * 3600) < time()) {
            flash_set('error', 'Cancellation must be at least ' . $cancelHours . ' hours before the appointment.');
            redirect(base_url('patient/appointments'));
        }
        Appointment::updateStatus($appointmentId, Appointment::STATUS_CANCELLED);
        flash_set('success', 'Appointment cancelled.');
        redirect(base_url('patient/appointments'));
    }
}
