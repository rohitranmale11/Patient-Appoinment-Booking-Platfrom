<?php

namespace Core;

$base = dirname(__DIR__);

spl_autoload_register(function (string $class) use ($base) {
    if (strpos($class, 'App\\Controllers\\') === 0) {
        $file = $base . '/app/controllers/' . str_replace('\\', '/', substr($class, 15)) . '.php';
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    if (strpos($class, 'App\\Models\\') === 0) {
        $file = $base . '/app/models/' . str_replace('\\', '/', substr($class, 11)) . '.php';
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    if (strpos($class, 'Core\\') === 0) {
        $file = $base . '/core/' . str_replace('\\', '/', substr($class, 5)) . '.php';
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    return false;
});

require $base . '/core/helpers.php';

$appConfig = require $base . '/config/app.php';
$dbConfig  = require $base . '/config/database.php';

$GLOBALS['APP_CONFIG']  = $appConfig;
$GLOBALS['APP_BASE_URL'] = $appConfig['base_url'] ?? '/PatientBookingPlatform/public';

Database::config($dbConfig);

if (!empty($appConfig['timezone'])) {
    date_default_timezone_set($appConfig['timezone']);
}

if (session_status() === PHP_SESSION_NONE) {
    session_name($appConfig['session']['name'] ?? 'PHPSESSID');
    session_start();
}

// Register routes and dispatch
$router = new Router();

// Guest
$router->get('', [\App\Controllers\AuthController::class, 'home'], 'home');
$router->get('login', [\App\Controllers\AuthController::class, 'loginForm'], 'login');
$router->post('login', [\App\Controllers\AuthController::class, 'login']);
$router->get('register', [\App\Controllers\AuthController::class, 'registerForm'], 'register');
$router->post('register', [\App\Controllers\AuthController::class, 'register']);
$router->get('logout', [\App\Controllers\AuthController::class, 'logout'], 'logout');

// Patient (prefix /patient)
$router->get('patient', [\App\Controllers\PatientController::class, 'dashboard'], 'patient.dashboard');
$router->get('patient/appointments', [\App\Controllers\PatientController::class, 'appointments'], 'patient.appointments');
$router->get('patient/appointments/{id}', [\App\Controllers\PatientController::class, 'appointmentDetail'], 'patient.appointment');
$router->get('patient/book', [\App\Controllers\PatientController::class, 'bookForm'], 'patient.book');
$router->post('patient/book', [\App\Controllers\PatientController::class, 'bookSubmit']);
$router->get('patient/slots', [\App\Controllers\AppointmentController::class, 'availableSlots']);
$router->post('patient/appointments/{id}/cancel', [\App\Controllers\AppointmentController::class, 'cancelByPatient'], 'patient.cancel');

// Admin
$router->get('admin', [\App\Controllers\AdminController::class, 'dashboard'], 'admin.dashboard');
$router->get('admin/doctors', [\App\Controllers\AdminController::class, 'doctorsIndex'], 'admin.doctors');
$router->get('admin/doctors/create', [\App\Controllers\AdminController::class, 'doctorCreate'], 'admin.doctor.create');
$router->post('admin/doctors/create', [\App\Controllers\AdminController::class, 'doctorStore']);
$router->get('admin/doctors/{id}/edit', [\App\Controllers\AdminController::class, 'doctorEdit'], 'admin.doctor.edit');
$router->post('admin/doctors/{id}/edit', [\App\Controllers\AdminController::class, 'doctorUpdate']);
$router->post('admin/doctors/{id}/delete', [\App\Controllers\AdminController::class, 'doctorDelete'], 'admin.doctor.delete');
$router->get('admin/appointments', [\App\Controllers\AdminController::class, 'appointmentsIndex'], 'admin.appointments');
$router->post('admin/appointments/{id}/status', [\App\Controllers\AdminController::class, 'appointmentStatus']);

// Doctor
$router->get('doctor', [\App\Controllers\DoctorController::class, 'dashboard'], 'doctor.dashboard');

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$base = $GLOBALS['APP_BASE_URL'];
if ($base !== '' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base)) ?: '/';
}
$uri = parse_url($uri, PHP_URL_PATH) ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);
