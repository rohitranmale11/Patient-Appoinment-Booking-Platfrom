<?php
// Top bar for dashboard. Expects $dashboard_title, $dashboard_user_name.
?>
<nav class="fixed top-0 z-50 w-full bg-white border-b border-slate-200 md:pl-64">
  <div class="px-4 py-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center">
        <button type="button" data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar" class="inline-flex items-center p-2 text-slate-500 rounded-lg md:hidden hover:bg-slate-100">
          <span class="sr-only">Open sidebar</span>
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"/></svg>
        </button>
        <a href="<?= $sidebar_home_url ?? '#' ?>" class="flex items-center ml-2 md:ml-0">
          <span class="self-center text-xl font-semibold text-teal-600"><?= sanitize($dashboard_title ?? 'Dashboard') ?></span>
        </a>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-sm text-slate-600 hidden sm:inline"><?= sanitize($dashboard_user_name ?? '') ?></span>
        <a href="<?= base_url('logout') ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-slate-700 bg-slate-100 rounded-lg hover:bg-slate-200">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          Logout
        </a>
      </div>
    </div>
  </div>
</nav>
