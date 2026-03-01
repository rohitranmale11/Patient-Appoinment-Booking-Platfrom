<?php if ($success = flash_get('success')): ?>
<div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800 flex items-center justify-between" role="alert">
  <span><?= sanitize($success) ?></span>
  <button type="button" class="text-green-600 hover:text-green-800" onclick="this.parentElement.remove()" aria-label="Close">
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
  </button>
</div>
<?php endif; ?>
<?php if ($error = flash_get('error') ?? ($error ?? null)): ?>
<div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 flex items-center justify-between" role="alert">
  <span><?= sanitize((string)$error) ?></span>
  <button type="button" class="text-red-600 hover:text-red-800" onclick="this.parentElement.remove()" aria-label="Close">
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
  </button>
</div>
<?php endif; ?>
