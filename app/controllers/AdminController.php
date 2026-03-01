<?php

namespace App\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Specialization;
use Core\Controller;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        require_auth('admin');
        $doctorsCount = Doctor::countActive();
        $patientsCount = Patient::countAll();
        $appointmentsMonth = Appointment::countMonth();
        $recent = Appointment::getRecent(20);
        $this->render('admin/dashboard', [
            'doctorsCount' => $doctorsCount,
            'patientsCount' => $patientsCount,
            'appointmentsMonth' => $appointmentsMonth,
            'recentAppointments' => $recent,
        ], 'admin_dashboard');
    }

    public function doctorsIndex(): void
    {
        require_auth('admin');
        $doctors = Doctor::findAll();
        $this->render('admin/doctors/index', ['doctors' => $doctors], 'admin_dashboard');
    }

    public function doctorCreate(): void
    {
        require_auth('admin');
        $error = flash_get('error');
        $specializations = Specialization::findAll();
        $this->render('admin/doctors/create', ['error' => $error, 'specializations' => $specializations], 'admin_dashboard');
    }

    public function doctorStore(): void
    {
        require_auth('admin');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('admin/doctors/create'));
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $specializationId = !empty($_POST['specialization_id']) ? (int) $_POST['specialization_id'] : null;
        $speciality = trim($_POST['speciality'] ?? '') ?: null;
        $department = trim($_POST['department'] ?? '') ?: null;
        if (!$email || !$password || !$fullName) {
            flash_set('error', 'Email, password and full name are required.');
            redirect(base_url('admin/doctors/create'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Please enter a valid email address.');
            redirect(base_url('admin/doctors/create'));
        }
        if (strlen($password) < 6) {
            flash_set('error', 'Password must be at least 6 characters.');
            redirect(base_url('admin/doctors/create'));
        }
        if (strlen($fullName) > 255) {
            flash_set('error', 'Full name is too long.');
            redirect(base_url('admin/doctors/create'));
        }
        if (\App\Models\User::findByEmail($email)) {
            flash_set('error', 'A user with this email already exists.');
            redirect(base_url('admin/doctors/create'));
        }
        Doctor::create($email, password_hash($password, PASSWORD_DEFAULT), $fullName, $specializationId, $speciality, $department);
        flash_set('success', 'Doctor added successfully.');
        redirect(base_url('admin/doctors'));
    }

    public function doctorEdit(string $id): void
    {
        require_auth('admin');
        $doctor = Doctor::findById((int) $id);
        if (!$doctor) {
            flash_set('error', 'Doctor not found.');
            redirect(base_url('admin/doctors'));
        }
        $error = flash_get('error');
        $specializations = Specialization::findAll();
        $this->render('admin/doctors/edit', ['doctor' => $doctor, 'error' => $error, 'specializations' => $specializations], 'admin_dashboard');
    }

    public function doctorUpdate(string $id): void
    {
        require_auth('admin');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('admin/doctors/' . $id . '/edit'));
        }
        $doctor = Doctor::findById((int) $id);
        if (!$doctor) {
            flash_set('error', 'Doctor not found.');
            redirect(base_url('admin/doctors'));
        }
        $fullName = trim($_POST['full_name'] ?? '');
        $specializationId = !empty($_POST['specialization_id']) ? (int) $_POST['specialization_id'] : null;
        $speciality = trim($_POST['speciality'] ?? '') ?: null;
        $department = trim($_POST['department'] ?? '') ?: null;
        $status = $_POST['status'] ?? 'active';
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }
        if (!$fullName || strlen($fullName) > 255) {
            flash_set('error', 'Full name is required and must be at most 255 characters.');
            redirect(base_url('admin/doctors/' . $id . '/edit'));
        }
        Doctor::update((int) $id, $fullName, $specializationId, $speciality, $department, $status);
        flash_set('success', 'Doctor updated.');
        redirect(base_url('admin/doctors'));
    }

    public function doctorDelete(string $id): void
    {
        require_auth('admin');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('admin/doctors'));
        }
        $doctorId = (int) $id;
        $doctor = Doctor::findById($doctorId);
        if (!$doctor) {
            flash_set('error', 'Doctor not found.');
            redirect(base_url('admin/doctors'));
        }
        if (!Doctor::delete($doctorId)) {
            flash_set('error', 'Cannot delete doctor: they have scheduled appointments. Cancel or complete them first.');
            redirect(base_url('admin/doctors'));
        }
        flash_set('success', 'Doctor removed.');
        redirect(base_url('admin/doctors'));
    }

    public function appointmentsIndex(): void
    {
        require_auth('admin');
        $doctorId = !empty($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : null;
        $dateFrom = !empty($_GET['date_from']) ? $_GET['date_from'] . ' 00:00:00' : null;
        $dateTo = !empty($_GET['date_to']) ? $_GET['date_to'] . ' 23:59:59' : null;
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;
        $appointments = Appointment::getAllFiltered($doctorId, $dateFrom, $dateTo, $status);
        $doctors = Doctor::findAll();
        $this->render('admin/appointments/index', [
            'appointments' => $appointments,
            'doctors' => $doctors,
        ], 'admin_dashboard');
    }

    public function appointmentStatus(string $id): void
    {
        require_auth('admin');
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('admin/appointments'));
        }
        $status = $_POST['status'] ?? '';
        $allowed = [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CANCELLED, Appointment::STATUS_COMPLETED, Appointment::STATUS_NO_SHOW];
        if (!in_array($status, $allowed, true)) {
            flash_set('error', 'Invalid status.');
            redirect(base_url('admin/appointments'));
        }
        $appointment = Appointment::findById((int) $id);
        if (!$appointment) {
            flash_set('error', 'Appointment not found.');
            redirect(base_url('admin/appointments'));
        }
        Appointment::updateStatus((int) $id, $status);
        flash_set('success', 'Appointment updated.');
        redirect(base_url('admin/appointments'));
    }
}
