<?php
// layout/nav.php - sidebar navigation
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
?>
    <!-- Sidebar Kiri -->
    <aside id="sidebar"
      class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-navy-900 text-slate-300 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 shrink-0 shadow-xl">
      <!-- Brand Logo -->
      <div class="h-18 px-5 py-4 flex items-center justify-between border-b border-white/10">
        <div class="flex items-center gap-3">
          <div
            class="w-10 h-10 rounded-full bg-gradient-to-br from-sky-500 to-blue-700 flex items-center justify-center shadow-md shrink-0">
            <span class="text-white font-extrabold text-sm tracking-tight">DM</span>
          </div>
          <div>
            <h1 class="text-white font-bold text-base leading-tight tracking-tight">DAYA <span
                class="font-normal text-sky-300">Medika</span></h1>
            <p class="text-[11px] font-medium text-slate-400 tracking-wider uppercase">Aplikasi HRIS</p>
          </div>
        </div>
        <button class="lg:hidden text-slate-400 hover:text-white p-1" onclick="toggleSidebar(false)"
          aria-label="Tutup menu">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Navigation Menu -->
      <nav class="sidebar-scroll flex-1 overflow-y-auto py-4 px-3 space-y-5">
        <!-- Group 1: Utama -->
        <div>
          <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500 uppercase">Menu Utama</p>
          <div class="space-y-1">
            <?php foreach ($menus as $menu): if ($menu['section'] !== 'main') continue; $isActive = ($menu['slug'] === $activeSlug); ?>
              <a href="<?php echo h($menu['url']); ?>"
                class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all <?php echo $isActive ? 'menu-active text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
                <i data-lucide="<?php echo h($menu['icon']); ?>" class="w-4 h-4 shrink-0"></i>
                <span><?php echo h($menu['label']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Group 2: Absensi -->
        <div>
          <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500 uppercase">Absensi</p>
          <div class="space-y-1">
            <?php foreach ($menus as $menu): if ($menu['section'] !== 'absensi') continue; $isActive = ($menu['slug'] === $activeSlug); ?>
              <a href="<?php echo h($menu['url']); ?>"
                class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all <?php echo $isActive ? 'menu-active text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
                <i data-lucide="<?php echo h($menu['icon']); ?>" class="w-4 h-4 shrink-0"></i>
                <span><?php echo h($menu['label']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Group 3: Pengajuan & Approval -->
        <div>
          <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500 uppercase">Pengajuan & Approval</p>
          <div class="space-y-1">
            <?php foreach ($menus as $menu): if ($menu['section'] !== 'pengajuan' && $menu['section'] !== 'approval') continue; $isActive = ($menu['slug'] === $activeSlug); ?>
              <a href="<?php echo h($menu['url']); ?>"
                class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all <?php echo $isActive ? 'menu-active text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
                <i data-lucide="<?php echo h($menu['icon']); ?>" class="w-4 h-4 shrink-0"></i>
                <span><?php echo h($menu['label']); ?></span>
                <?php if (!empty($menu['badge'])): ?>
                  <span id="sidebar-approval-badge"
                    class="ml-auto inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[10px] font-bold bg-orange-500 text-white rounded-full <?php echo $isActive ? 'ring-2 ring-white/30' : ''; ?>"><?php echo (int)$menu['badge']; ?></span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Group 4: Laporan -->
        <div>
          <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500 uppercase">Laporan</p>
          <div class="space-y-1">
            <?php foreach ($menus as $menu): if ($menu['section'] !== 'laporan') continue; $isActive = ($menu['slug'] === $activeSlug); ?>
              <a href="<?php echo h($menu['url']); ?>"
                class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all <?php echo $isActive ? 'menu-active text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'; ?>">
                <i data-lucide="<?php echo h($menu['icon']); ?>" class="w-4 h-4 shrink-0"></i>
                <span><?php echo h($menu['label']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-white/10">
        <div class="flex items-center gap-3 px-2">
          <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
          <span class="text-xs text-slate-400">Sistem Aktif</span>
        </div>
      </div>
    </aside>
