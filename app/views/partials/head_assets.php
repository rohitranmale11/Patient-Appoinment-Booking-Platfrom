<?php
// Tailwind CSS + Flowbite + theme. Include in <head>.
$appName = $GLOBALS['APP_CONFIG']['name'] ?? 'Patient Booking Platform';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? sanitize($title) . ' - ' : '' ?><?= sanitize($appName) ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<!-- <script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: { 50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4', 400: '#2dd4bf', 500: '#14b8a6', 600: '#0d9488', 700: '#0f766e', 800: '#115e59', 900: '#134e4a' },
          medical: { blue: '#0ea5e9', teal: '#0d9488' }
        }
      }
    }
  }
</script> -->
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
