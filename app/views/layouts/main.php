<!DOCTYPE html>
<html lang="en">
<head>
  <?php $viewsBase = dirname(__DIR__); include $viewsBase . '/partials/head_assets.php'; ?>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col">
  <header class="bg-white border-b border-slate-200 py-4">
    <div class="container mx-auto px-4 max-w-7xl">
      <a href="<?= base_url() ?>" class="inline-flex items-center gap-2 text-teal-600 font-semibold text-lg hover:text-teal-700">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        <?= sanitize($GLOBALS['APP_CONFIG']['name'] ?? 'Patient Booking Platform') ?>
      </a>
    </div>
  </header>
  <main class="flex-1 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
      <?php include $viewsBase . '/partials/flash_messages.php'; ?>
      <?= $content ?? '' ?>
    </div>
  </main>
  <footer class="py-4 text-center text-sm text-slate-500 border-t border-slate-200 bg-white">
    <?= sanitize($GLOBALS['APP_CONFIG']['name'] ?? 'Patient Booking Platform') ?> &copy; <?= date('Y') ?>
  </footer>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
</body>
</html>
