<?php $title = 'Book appointment'; ?>
<h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
  <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
  Book appointment
</h1>
<?php if (empty($doctors) && empty($specializations)): ?>
  <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-800">No doctors available for booking at the moment.</div>
<?php else: ?>
<div class="bg-white rounded-xl shadow border border-slate-100 p-6 mb-6">
  <?php if (!empty($specializations)): ?>
  <p class="text-slate-600 mb-3">Filter by specialization:</p>
  <div class="flex flex-wrap gap-2 mb-6">
    <a href="<?= base_url('patient/book') ?>" class="px-4 py-2 rounded-lg text-sm font-medium <?= empty($selectedSpecializationId) ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">All</a>
    <?php foreach ($specializations as $s): ?>
      <a href="<?= base_url('patient/book?specialization_id=' . (int)$s['id']) ?>" class="px-4 py-2 rounded-lg text-sm font-medium <?= (isset($selectedSpecializationId) && (int)$selectedSpecializationId === (int)$s['id']) ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>"><?= sanitize($s['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if (empty($doctors)): ?>
    <p class="text-slate-500">No doctors in this specialization. <a href="<?= base_url('patient/book') ?>" class="text-teal-600 hover:underline">View all</a></p>
  <?php else: ?>
  <form method="post" action="<?= base_url('patient/book') ?>" id="book-form" class="space-y-5">
    <?= csrf_field() ?>
    <div>
      <label for="doctor_id" class="block text-sm font-medium text-slate-700 mb-1">Doctor</label>
      <select name="doctor_id" id="doctor_id" required class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
        <option value="">Select a doctor</option>
        <?php foreach ($doctors as $d): ?>
          <option value="<?= (int) $d['id'] ?>"><?= sanitize($d['full_name']) ?><?= !empty($d['specialization_name']) ? ' — ' . sanitize($d['specialization_name']) : ($d['speciality'] ? ' — ' . sanitize($d['speciality']) : '') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="date" class="block text-sm font-medium text-slate-700 mb-1">Date</label>
      <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
    </div>
    <div>
      <label for="slot" class="block text-sm font-medium text-slate-700 mb-1">Time slot</label>
      <select name="slot" id="slot" required class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
        <option value="">Select date and doctor first</option>
      </select>
      <p class="mt-1 text-sm text-slate-500">Choose doctor and date to load available slots.</p>
    </div>
    <div>
      <label for="reason" class="block text-sm font-medium text-slate-700 mb-1">Reason / notes (optional)</label>
      <textarea id="reason" name="reason" rows="3" maxlength="2000" class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-2.5 text-slate-900 focus:border-teal-500 focus:ring-2 focus:ring-teal-200"></textarea>
    </div>
    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-white bg-teal-600 hover:bg-teal-700 rounded-lg font-medium">Book appointment</button>
  </form>
  <?php endif; ?>
</div>
<script>
(function() {
  var doctorSelect = document.getElementById('doctor_id');
  var dateInput = document.getElementById('date');
  var slotSelect = document.getElementById('slot');
  if (!doctorSelect || !slotSelect) return;
  var baseUrl = '<?= base_url() ?>';
  function loadSlots() {
    var doctorId = doctorSelect.value;
    var date = dateInput.value;
    slotSelect.innerHTML = '<option value="">Loading...</option>';
    if (!doctorId || !date) { slotSelect.innerHTML = '<option value="">Select date and doctor first</option>'; return; }
    var xhr = new XMLHttpRequest();
    xhr.open('GET', baseUrl + '/patient/slots?doctor_id=' + encodeURIComponent(doctorId) + '&date=' + encodeURIComponent(date));
    xhr.onload = function() {
      var res = JSON.parse(xhr.responseText || '{}');
      var slots = res.slots || [];
      slotSelect.innerHTML = slots.length ? '' : '<option value="">No slots available</option>';
      slots.forEach(function(s) {
        var opt = document.createElement('option');
        opt.value = s;
        var d = new Date(s.replace(' ', 'T'));
        opt.textContent = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
        slotSelect.appendChild(opt);
      });
    };
    xhr.send();
  }
  doctorSelect.addEventListener('change', loadSlots);
  dateInput.addEventListener('change', loadSlots);
})();
</script>
<?php endif; ?>
<a href="<?= base_url('patient') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-teal-600 font-medium">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
  Back to dashboard
</a>
