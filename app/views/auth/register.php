<?php $title = 'Register'; ?>
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-8">
  <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
    <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
    Patient Registration
  </h2>
  <form method="post" action="<?= base_url('register') ?>" class="space-y-5">
    <?= csrf_field() ?>
    <div>
      <label for="full_name" class="block text-sm font-medium text-slate-700 mb-1">Full name</label>
      <input type="text" id="full_name" name="full_name" required value="<?= isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '' ?>"
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="John Doe">
    </div>
    <div>
      <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
      <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>"
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="you@example.com">
    </div>
    <div>
      <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password (min 6 characters)</label>
      <input type="password" id="password" name="password" required minlength="6"
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="••••••••">
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
        <input type="text" id="phone" name="phone" value="<?= isset($_POST['phone']) ? sanitize($_POST['phone']) : '' ?>"
          class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
          placeholder="+1 234 567 8900">
      </div>
      <div>
        <label for="date_of_birth" class="block text-sm font-medium text-slate-700 mb-1">Date of birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="<?= isset($_POST['date_of_birth']) ? sanitize($_POST['date_of_birth']) : '' ?>"
          class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
      </div>
    </div>
    <div>
      <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Address</label>
      <textarea id="address" name="address" rows="2"
        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"
        placeholder="Street, City, State"><?= isset($_POST['address']) ? sanitize($_POST['address']) : '' ?></textarea>
    </div>
    <button type="submit" class="w-full text-white bg-teal-600 hover:bg-teal-700 focus:ring-4 focus:ring-teal-300 font-medium rounded-lg px-4 py-2.5">
      Register
    </button>
  </form>
  <p class="mt-6 text-center text-sm text-slate-600">
    Already have an account? <a href="<?= base_url('login') ?>" class="font-medium text-teal-600 hover:underline">Login</a>
  </p>
</div>
