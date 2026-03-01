<?php $title = 'My appointments'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
  My appointments
</h1>
<div class="bg-white rounded-xl shadow border border-slate-100 mb-6 overflow-hidden">
  <?php if (empty($appointments)): ?>
    <p class="p-6 text-slate-500">No appointments yet. <a href="<?= base_url('patient/book') ?>" class="text-teal-600 font-medium hover:underline">Book an appointment</a></p>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-slate-700">
      <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-6 py-4 font-medium">Date &amp; time</th>
          <th class="px-6 py-4 font-medium">Doctor</th>
          <th class="px-6 py-4 font-medium">Reason</th>
          <th class="px-6 py-4 font-medium">Status</th>
          <th class="px-6 py-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr class="bg-white border-b border-slate-100 hover:bg-slate-50">
          <td class="px-6 py-4"><?= date('M j, Y g:i A', strtotime($a['appointment_at'])) ?></td>
          <td class="px-6 py-4"><?= sanitize($a['doctor_name']) ?><?= !empty($a['doctor_speciality']) ? ' <span class="text-slate-400">(' . sanitize($a['doctor_speciality']) . ')</span>' : '' ?></td>
          <td class="px-6 py-4"><?= $a['reason'] ? sanitize($a['reason']) : '—' ?></td>
          <td class="px-6 py-4">
            <?php $badge = $a['status'] === 'scheduled' ? 'bg-teal-100 text-teal-800' : ($a['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] === 'cancelled' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800')); ?>
            <span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $badge ?>"><?= sanitize($a['status']) ?></span>
          </td>
          <td class="px-6 py-4 text-right">
            <a href="<?= base_url('patient/appointments/' . $a['id']) ?>" class="text-teal-600 font-medium hover:underline mr-2">View</a>
            <?php $canCancel = $a['status'] === 'scheduled' && strtotime($a['appointment_at']) > time() && (strtotime($a['appointment_at']) - (($GLOBALS['APP_CONFIG']['cancel_hours_before'] ?? 24) * 3600)) >= time(); if ($canCancel): ?>
            <form method="post" action="<?= base_url('patient/appointments/' . $a['id'] . '/cancel') ?>" class="inline" onsubmit="return confirm('Cancel this appointment?');">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 font-medium hover:underline">Cancel</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<a href="<?= base_url('patient/book') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
  Book new appointment
</a>
