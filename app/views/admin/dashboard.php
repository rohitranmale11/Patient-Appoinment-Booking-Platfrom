<?php $title = 'Dashboard'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
  Admin Dashboard
</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
  <div class="bg-white rounded-xl shadow border border-slate-100 p-6 flex items-center gap-4">
    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center">
      <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    </div>
    <div>
      <p class="text-sm text-slate-500">Active doctors</p>
      <p class="text-2xl font-bold text-slate-800"><?= (int) $doctorsCount ?></p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow border border-slate-100 p-6 flex items-center gap-4">
    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
      <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
    </div>
    <div>
      <p class="text-sm text-slate-500">Patients</p>
      <p class="text-2xl font-bold text-slate-800"><?= (int) $patientsCount ?></p>
    </div>
  </div>
  <div class="bg-white rounded-xl shadow border border-slate-100 p-6 flex items-center gap-4">
    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-cyan-100 flex items-center justify-center">
      <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    </div>
    <div>
      <p class="text-sm text-slate-500">Appointments (this month)</p>
      <p class="text-2xl font-bold text-slate-800"><?= (int) $appointmentsMonth ?></p>
    </div>
  </div>
</div>
<div class="bg-white rounded-xl shadow border border-slate-100 overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100">
    <h2 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
      <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
      Recent appointments
    </h2>
  </div>
  <div class="overflow-x-auto">
    <?php if (empty($recentAppointments)): ?>
      <p class="p-6 text-slate-500">No appointments yet.</p>
    <?php else: ?>
    <table class="w-full text-sm text-left text-slate-700">
      <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-6 py-4 font-medium">Patient</th>
          <th class="px-6 py-4 font-medium">Doctor</th>
          <th class="px-6 py-4 font-medium">Date &amp; time</th>
          <th class="px-6 py-4 font-medium">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentAppointments as $a): ?>
        <tr class="bg-white border-b border-slate-100 hover:bg-slate-50">
          <td class="px-6 py-4"><?= sanitize($a['patient_name']) ?></td>
          <td class="px-6 py-4"><?= sanitize($a['doctor_name']) ?></td>
          <td class="px-6 py-4"><?= date('M j, Y g:i A', strtotime($a['appointment_at'])) ?></td>
          <td class="px-6 py-4">
            <?php $b = $a['status'] === 'scheduled' ? 'bg-teal-100 text-teal-800' : ($a['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($a['status'] === 'cancelled' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800')); ?>
            <span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $b ?>"><?= sanitize($a['status']) ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
