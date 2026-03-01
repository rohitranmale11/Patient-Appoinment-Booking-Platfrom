<?php $title = 'Doctors'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
  Manage doctors
</h1>
<p class="mb-6">
  <a href="<?= base_url('admin/doctors/create') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">Add doctor</a>
</p>
<div class="bg-white rounded-xl shadow border border-slate-100 overflow-hidden">
  <?php if (empty($doctors)): ?>
    <p class="p-6 text-slate-500">No doctors yet. <a href="<?= base_url('admin/doctors/create') ?>" class="text-teal-600 font-medium hover:underline">Add the first doctor</a></p>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left text-slate-700">
      <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-6 py-4 font-medium">Name</th>
          <th class="px-6 py-4 font-medium">Email</th>
          <th class="px-6 py-4 font-medium">Specialization</th>
          <th class="px-6 py-4 font-medium">Department</th>
          <th class="px-6 py-4 font-medium">Status</th>
          <th class="px-6 py-4 font-medium text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($doctors as $d): ?>
        <tr class="bg-white border-b border-slate-100 hover:bg-slate-50">
          <td class="px-6 py-4 font-medium text-slate-900"><?= sanitize($d['full_name']) ?></td>
          <td class="px-6 py-4"><?= sanitize($d['email']) ?></td>
          <td class="px-6 py-4"><?= !empty($d['specialization_name']) ? sanitize($d['specialization_name']) : ($d['speciality'] ? sanitize($d['speciality']) : '—') ?></td>
          <td class="px-6 py-4"><?= $d['department'] ? sanitize($d['department']) : '—' ?></td>
          <td class="px-6 py-4"><span class="px-2.5 py-1 text-xs font-medium rounded-full <?= $d['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' ?>"><?= sanitize($d['status']) ?></span></td>
          <td class="px-6 py-4 text-right">
            <a href="<?= base_url('admin/doctors/' . $d['id'] . '/edit') ?>" class="text-teal-600 font-medium hover:underline mr-3">Edit</a>
            <form method="post" action="<?= base_url('admin/doctors/' . $d['id'] . '/delete') ?>" class="inline" onsubmit="return confirm('Delete this doctor? This cannot be undone.');">
              <?= csrf_field() ?>
              <button type="submit" class="text-red-600 font-medium hover:underline">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
