<?php $title = 'Login'; ?>
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-8">
  <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
    <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
    Login
  </h2>
  <form method="post" action="<?= base_url('login') ?>" class="space-y-5">
    <?= csrf_field() ?>
    <div>
      <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
      <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>"
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="you@example.com">
    </div>
    <div>
      <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
      <input type="password" id="password" name="password" required
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="••••••••">
    </div>
    <button type="submit" class="w-full text-white bg-teal-600 hover:bg-teal-700 focus:ring-4 focus:ring-teal-300 font-medium rounded-lg px-4 py-2.5">
      Login
    </button>
  </form>
  <p class="mt-6 text-center text-sm text-slate-600">
    Don't have an account? <a href="<?= base_url('register') ?>" class="font-medium text-teal-600 hover:underline">Register as patient</a>
  </p>
</div>
