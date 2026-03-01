<?php
$title = 'Add doctor';
?>
<h1 class="text-2xl font-bold text-slate-800 mb-6">Add doctor</h1>
<div class="bg-white rounded-xl shadow border border-slate-100 p-6">
    <form method="post" action="<?= base_url('admin/doctors/create') ?>" class="space-y-5 max-w-2xl">
        <?= csrf_field() ?>
        <div>
            <label for="full_name" class="block text-sm font-medium text-slate-700 mb-1">Full name</label>
            <input type="text" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" id="full_name" name="full_name" required value="<?= isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '' ?>">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" id="email" name="email" required value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" id="password" name="password" required minlength="6">
        </div>
        <div>
            <label for="specialization_id" class="block text-sm font-medium text-slate-700 mb-1">Specialization</label>
            <select id="specialization_id" name="specialization_id" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
                <option value="">— Select —</option>
                <?php foreach ($specializations ?? [] as $s): ?>
                    <option value="<?= (int) $s['id'] ?>" <?= (isset($_POST['specialization_id']) && (int)$_POST['specialization_id'] === (int)$s['id']) ? 'selected' : '' ?>><?= sanitize($s['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="speciality" class="block text-sm font-medium text-slate-700 mb-1">Speciality (custom text)</label>
            <input type="text" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" id="speciality" name="speciality" value="<?= isset($_POST['speciality']) ? sanitize($_POST['speciality']) : '' ?>">
        </div>
        <div>
            <label for="department" class="block text-sm font-medium text-slate-700 mb-1">Department</label>
            <input type="text" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" id="department" name="department" value="<?= isset($_POST['department']) ? sanitize($_POST['department']) : '' ?>">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">Add doctor</button>
            <a href="<?= base_url('admin/doctors') ?>" class="px-5 py-2.5 border border-slate-300 rounded-lg font-medium text-slate-700 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
</div>
