<?php
// layout/header.php - top header + start of main content wrapper
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
$displayName = $authUser['name'] ?? 'Admin HR';
$displayRole = $authUser['role'] ?? $companyUnit;
$initials = strtoupper(substr(trim($displayName), 0, 1) . substr(trim(strrchr(' ' . $displayName, ' ') ?: ''), 0, 1));
if ($initials === '') $initials = 'AH';
?>
    <!-- Konten Utama -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Header Atas -->
      <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <!-- Kiri: Mobile Menu + Breadcrumb -->
        <div class="flex items-center gap-3 min-w-0">
          <button class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100" onclick="toggleSidebar(true)"
            aria-label="Buka menu">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div class="min-w-0">
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-0.5">
              <?php foreach ($breadcrumbs as $i => $bc): ?>
                <?php if ($i > 0): ?><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i><?php endif; ?>
                <span class="<?php echo $i === count($breadcrumbs) - 1 ? 'text-slate-700 font-medium' : 'hover:text-blue-600 cursor-pointer'; ?>"><?php echo h($bc); ?></span>
              <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-2">
              <i id="page-icon" data-lucide="<?php echo h($currentIcon); ?>" class="w-4 h-4 text-blue-700 hidden sm:block"></i>
              <h2 id="page-title" class="text-lg sm:text-xl font-bold text-slate-900 truncate"><?php echo h($pageTitle); ?></h2>
            </div>
          </div>
        </div>

        <!-- Kanan: Notifikasi + Profil -->
        <div class="flex items-center gap-3 sm:gap-4 shrink-0">
          <!-- Notifikasi -->
          <button class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-blue-700 transition-colors"
            onclick="showToast('Tidak ada notifikasi baru saat ini.', 'info')" aria-label="Notifikasi">
            <i data-lucide="bell" class="w-5 h-5"></i>
            <?php if ((int)$notifCount > 0): ?>
            <span id="notif-dot" class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
            <?php endif; ?>
          </button>

          <!-- Divider -->
          <div class="hidden sm:block h-7 w-px bg-slate-200"></div>

          <!-- Admin Profile -->
          <div class="relative" id="profile-menu-wrap">
            <button id="profile-menu-btn" type="button" onclick="toggleProfileMenu(event)"
              class="flex items-center gap-2.5 cursor-pointer group rounded-xl px-1.5 py-1 -mx-1.5 hover:bg-slate-50 transition-colors"
              aria-haspopup="true" aria-expanded="false">
              <div
                class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-600 to-navy-900 text-white font-semibold text-sm flex items-center justify-center shadow-sm ring-2 ring-white">
                <?php echo h($initials); ?>
              </div>
              <div class="hidden sm:block leading-tight text-left">
                <p class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition-colors"><?php echo h($displayName); ?></p>
                <p class="text-[11px] text-slate-500"><?php echo h($displayRole); ?></p>
              </div>
              <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 hidden sm:block group-hover:text-slate-600 transition-transform" id="profile-menu-caret"></i>
            </button>

            <!-- Dropdown -->
            <div id="profile-menu"
              class="hidden absolute right-0 top-full mt-2 w-56 bg-white rounded-xl border border-slate-200/80 shadow-lg shadow-slate-200/50 py-1.5 z-50 origin-top-right">
              <div class="px-4 py-3 border-b border-slate-100">
                <p class="text-sm font-semibold text-slate-800"><?php echo h($displayName); ?></p>
                <p class="text-xs text-slate-500 mt-0.5"><?php echo h($authUser['email'] ?? $displayRole); ?></p>
              </div>
              <div class="py-1">
                <button type="button" onclick="handleLogout()"
                  class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition-colors text-left">
                  <i data-lucide="log-out" class="w-4 h-4"></i>
                  <span>Logout</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Workspace -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
