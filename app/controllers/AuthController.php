<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Patient;
use Core\Controller;

class AuthController extends Controller
{
    public function home(): void
    {
        if (!is_guest()) {
            $role = auth_role();
            if ($role === 'admin') {
                redirect(base_url('admin'));
            }
            if ($role === 'doctor') {
                redirect(base_url('doctor'));
            }
            redirect(base_url('patient'));
        }
        redirect(base_url('login'));
    }

    public function loginForm(): void
    {
        require_guest();
        $error = flash_get('error');
        $this->render('auth/login', ['error' => $error], 'main');
    }

    public function login(): void
    {
        require_guest();
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('login'));
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$email || !$password) {
            flash_set('error', 'Email and password are required.');
            redirect(base_url('login'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Please enter a valid email address.');
            redirect(base_url('login'));
        }
        $user = User::findByEmail($email);
        if (!$user || !User::verifyPassword($password, $user['password_hash'])) {
            flash_set('error', 'Invalid email or password.');
            redirect(base_url('login'));
        }
        $_SESSION['user'] = [
            'id'   => (int) $user['id'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role'],
        ];
        if ($user['role'] === 'patient') {
            $patient = Patient::findByUserId((int) $user['id']);
            if ($patient) {
                $_SESSION['user']['patient_id'] = (int) $patient['id'];
            }
        }
        if ($user['role'] === 'doctor') {
            $doctor = \App\Models\Doctor::findByUserId((int) $user['id']);
            if ($doctor) {
                $_SESSION['user']['doctor_id'] = (int) $doctor['id'];
            }
        }
        if ($user['role'] === 'admin') {
            redirect(base_url('admin'));
        } elseif ($user['role'] === 'doctor') {
            redirect(base_url('doctor'));
        } else {
            redirect(base_url('patient'));
        }
    }

    public function registerForm(): void
    {
        require_guest();
        $error = flash_get('error');
        $this->render('auth/register', ['error' => $error], 'main');
    }

    public function register(): void
    {
        require_guest();
        if (!csrf_verify()) {
            flash_set('error', 'Invalid request.');
            redirect(base_url('register'));
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dateOfBirth = !empty($_POST['date_of_birth']) ? $_POST['date_of_birth'] : null;
        $address = trim($_POST['address'] ?? '') ?: null;
        if (!$email || !$password || !$fullName) {
            flash_set('error', 'Email, password and full name are required.');
            redirect(base_url('register'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Please enter a valid email address.');
            redirect(base_url('register'));
        }
        if (strlen($password) < 6) {
            flash_set('error', 'Password must be at least 6 characters.');
            redirect(base_url('register'));
        }
        if (strlen($fullName) > 255) {
            flash_set('error', 'Full name is too long.');
            redirect(base_url('register'));
        }
        if (User::findByEmail($email)) {
            flash_set('error', 'An account with this email already exists.');
            redirect(base_url('register'));
        }
        $userId = User::create($email, password_hash($password, PASSWORD_DEFAULT), $fullName, 'patient');
        $patientId = Patient::create($userId, $dateOfBirth, $phone ?: null, $address);
        $_SESSION['user'] = [
            'id'   => $userId,
            'email' => $email,
            'full_name' => $fullName,
            'role' => 'patient',
            'patient_id' => $patientId,
        ];
        flash_set('success', 'Registration successful. Welcome!');
        redirect(base_url('patient'));
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
        }
        session_destroy();
        redirect(base_url('login'));
    }
}
