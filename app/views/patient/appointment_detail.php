<?php
$title = 'Appointment details';
$a = $appointment;
?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  Appointment details
</h1>
<div class="bg-white rounded-xl shadow border border-slate-100 p-6">
  <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
      <dt class="text-sm font-medium text-slate-500">Date &amp; time</dt>
      <dd class="mt-1 text-slate-800"><?= date('l, F j, Y \a\t g:i A', strtotime($a['appointment_at'])) ?></dd>
    </div>
    <div>
      <dt class="text-sm font-medium text-slate-500">Doctor</dt>
      <dd class="mt-1 text-slate-800"><?= sanitize($a['doctor_name']) ?><?= !empty($a['doctor_speciality']) ? ' — ' . sanitize($a['doctor_speciality']) : '' ?></dd>
    </div>
    <div>
      <dt class="text-sm font-medium text-slate-500">Status</dt>
      <dd class="mt-1">
        <?php $badge = $a['status'] === 'scheduled' ? 'bg-teal-100 text-teal-800' : ($a['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] === 'cancelled' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800')); ?>
        <span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $badge ?>"><?= sanitize($a['status']) ?></span>
      </dd>
    </div>
    <?php if (!empty($a['reason'])): ?>
    <div class="sm:col-span-3">
      <dt class="text-sm font-medium text-slate-500">Reason / notes</dt>
      <dd class="mt-1 text-slate-800"><?= sanitize($a['reason']) ?></dd>
    </div>
    <?php endif; ?>
  </dl>
  <?php
  $canCancel = $a['status'] === 'scheduled' && strtotime($a['appointment_at']) > time() && (strtotime($a['appointment_at']) - (($GLOBALS['APP_CONFIG']['cancel_hours_before'] ?? 24) * 3600)) >= time();
  if ($canCancel):
  ?>
  <form method="post" action="<?= base_url('patient/appointments/' . $a['id'] . '/cancel') ?>" class="mt-6" onsubmit="return confirm('Cancel this appointment?');">
    <?= csrf_field() ?>
    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-red-600 border border-red-200 rounded-lg hover:bg-red-50 font-medium">Cancel appointment</button>
  </form>
  <?php endif; ?>
</div>
<p class="mt-4"><a href="<?= base_url('patient/appointments') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-teal-600 font-medium">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
  Back to my appointments
</a></p>
