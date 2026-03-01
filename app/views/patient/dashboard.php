<?php $title = 'Dashboard'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
  Dashboard
</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
  <div class="bg-white rounded-xl shadow border border-slate-100 p-6 flex items-center gap-4">
    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center">
      <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    </div>
    <div>
      <p class="text-sm text-slate-500">Upcoming appointments</p>
      <p class="text-2xl font-bold text-slate-800"><?= (int) ($upcomingCount ?? 0) ?></p>
    </div>
  </div>
  <?php if (!empty($nextAppointment)): ?>
  <div class="bg-white rounded-xl shadow border-2 border-teal-200 p-6">
    <p class="text-sm text-slate-500 mb-1">Next appointment</p>
    <p class="font-semibold text-slate-800"><?= date('M j, Y', strtotime($nextAppointment['appointment_at'])) ?></p>
    <p class="text-sm text-slate-600"><?= sanitize($nextAppointment['doctor_name']) ?> — <?= date('g:i A', strtotime($nextAppointment['appointment_at'])) ?></p>
  </div>
  <?php endif; ?>
</div>
<div class="bg-white rounded-xl shadow border border-slate-100 mb-6 overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100">
    <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
      <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
      Upcoming appointments
    </h2>
  </div>
  <div class="overflow-x-auto">
    <?php if (empty($upcoming)): ?>
      <p class="p-6 text-slate-500">No upcoming appointments. <a href="<?= base_url('patient/book') ?>" class="text-teal-600 font-medium hover:underline">Book an appointment</a></p>
    <?php else: ?>
      <table class="w-full text-sm text-left text-slate-700">
        <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="px-6 py-4 font-medium">Date &amp; time</th>
            <th class="px-6 py-4 font-medium">Doctor</th>
            <th class="px-6 py-4 font-medium">Status</th>
            <th class="px-6 py-4 font-medium text-right"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($upcoming as $a): ?>
          <tr class="bg-white border-b border-slate-100 hover:bg-slate-50">
            <td class="px-6 py-4"><?= date('M j, Y g:i A', strtotime($a['appointment_at'])) ?></td>
            <td class="px-6 py-4"><?= sanitize($a['doctor_name']) ?><?= !empty($a['doctor_speciality']) ? ' <span class="text-slate-400">(' . sanitize($a['doctor_speciality']) . ')</span>' : '' ?></td>
            <td class="px-6 py-4"><span class="px-2.5 py-1 text-xs font-medium rounded-full bg-teal-100 text-teal-800"><?= sanitize($a['status']) ?></span></td>
            <td class="px-6 py-4 text-right"><a href="<?= base_url('patient/appointments/' . $a['id']) ?>" class="text-teal-600 font-medium hover:underline">View</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="px-6 py-4 border-t border-slate-100">
        <a href="<?= base_url('patient/appointments') ?>" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-teal-600">View all appointments</a>
      </div>
    <?php endif; ?>
  </div>
</div>
<a href="<?= base_url('patient/book') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
  Book new appointment
</a>
