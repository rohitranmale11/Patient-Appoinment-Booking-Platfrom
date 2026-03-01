<?php $title = 'Appointments'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
  Manage appointments
</h1>
<div class="bg-white rounded-xl shadow border border-slate-100 p-6 mb-6">
  <form method="get" action="<?= base_url('admin/appointments') ?>" class="flex flex-wrap gap-4 items-end">
    <div class="min-w-[140px]">
      <label for="doctor_id" class="block text-sm font-medium text-slate-700 mb-1">Doctor</label>
      <select name="doctor_id" id="doctor_id" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
        <option value="">All</option>
        <?php foreach ($doctors as $doc): ?>
          <option value="<?= (int) $doc['id'] ?>" <?= (isset($_GET['doctor_id']) && (int)$_GET['doctor_id'] === (int)$doc['id']) ? 'selected' : '' ?>><?= sanitize($doc['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="date_from" class="block text-sm font-medium text-slate-700 mb-1">From date</label>
      <input type="date" name="date_from" id="date_from" value="<?= isset($_GET['date_from']) ? sanitize($_GET['date_from']) : '' ?>" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
    </div>
    <div>
      <label for="date_to" class="block text-sm font-medium text-slate-700 mb-1">To date</label>
      <input type="date" name="date_to" id="date_to" value="<?= isset($_GET['date_to']) ? sanitize($_GET['date_to']) : '' ?>" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
    </div>
    <div class="min-w-[120px]">
      <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
      <select name="status" id="status" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
        <option value="">All</option>
        <option value="scheduled" <?= (isset($_GET['status']) && $_GET['status'] === 'scheduled') ? 'selected' : '' ?>>Scheduled</option>
        <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
        <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'selected' : '' ?>>Completed</option>
        <option value="no_show" <?= (isset($_GET['status']) && $_GET['status'] === 'no_show') ? 'selected' : '' ?>>No show</option>
      </select>
    </div>
    <button type="submit" class="px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">Filter</button>
  </form>
</div>
<div class="bg-white rounded-xl shadow border border-slate-100 overflow-hidden">
  <?php if (empty($appointments)): ?>
    <p class="p-6 text-slate-500">No appointments match the filters.</p>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-slate-700">
      <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-6 py-4 font-medium">Patient</th>
          <th class="px-6 py-4 font-medium">Doctor</th>
          <th class="px-6 py-4 font-medium">Date &amp; time</th>
          <th class="px-6 py-4 font-medium">Status</th>
          <th class="px-6 py-4 font-medium">Change status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr class="bg-white border-b border-slate-100 hover:bg-slate-50">
          <td class="px-6 py-4"><?= sanitize($a['patient_name']) ?></td>
          <td class="px-6 py-4"><?= sanitize($a['doctor_name']) ?><?= !empty($a['doctor_speciality']) ? ' <span class="text-slate-400">(' . sanitize($a['doctor_speciality']) . ')</span>' : '' ?></td>
          <td class="px-6 py-4"><?= date('M j, Y g:i A', strtotime($a['appointment_at'])) ?></td>
          <td class="px-6 py-4">
            <?php $b = $a['status'] === 'scheduled' ? 'bg-teal-100 text-teal-800' : ($a['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] === 'cancelled' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800')); ?>
            <span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $b ?>"><?= sanitize($a['status']) ?></span>
          </td>
          <td class="px-6 py-4">
            <form method="post" action="<?= base_url('admin/appointments/' . $a['id'] . '/status') ?>" class="inline">
              <?= csrf_field() ?>
              <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-sm text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
                <option value="scheduled" <?= $a['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                <option value="cancelled" <?= $a['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                <option value="completed" <?= $a['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                <option value="no_show" <?= $a['status'] === 'no_show' ? 'selected' : '' ?>>No show</option>
              </select>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
