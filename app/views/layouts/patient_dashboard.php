<?php
$sidebar_title = 'Patient Booking';
$sidebar_home_url = base_url('patient');
$sidebar_links = [
  ['url' => base_url('patient'), 'label' => 'Dashboard', 'icon' => 'chart'],
  ['url' => base_url('patient/book'), 'label' => 'Book appointment', 'icon' => 'calendar'],
  ['url' => base_url('patient/appointments'), 'label' => 'My appointments', 'icon' => 'clipboard'],
  ['url' => base_url('logout'), 'label' => 'Logout', 'icon' => 'logout'],
];
$dashboard_title = 'Patient Booking';
$dashboard_user_name = auth_user()['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php $viewsBase = dirname(__DIR__); include $viewsBase . '/partials/head_assets.php'; ?>
</head>
<body class="bg-slate-50 min-h-screen">
  <?php include $viewsBase . '/partials/topbar_dashboard.php'; ?>
  <?php include $viewsBase . '/partials/sidebar_dashboard.php'; ?>
  <main class="md:ml-64 pt-20">
    <div class="p-4 md:p-6 max-w-7xl mx-auto">
      <?php include $viewsBase . '/partials/flash_messages.php'; ?>
      <?= $content ?? '' ?>
    </div>
  </main>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
</body>
</html>
