<?php
// layout/banner.php - banner halaman mengikuti pola modul Data Karyawan
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
$bannerSection = $bannerSection ?? 'Menu Utama';
$bannerTitle   = $bannerTitle ?? ($pageTitle ?? 'HRIS');
$bannerDesc    = $bannerDesc ?? ($description ?? 'Halaman ini sedang dalam tahap pengembangan.');
$bannerIcon    = $bannerIcon ?? ($currentIcon ?? 'layout-dashboard');
$bannerImage   = $bannerImage ?? 'banner-hris.jpeg';
$bannerButtons = $bannerButtons ?? [];
$bannerBadge   = $bannerBadge ?? '';
?>
<section
  class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-r from-[#f0f6ff] via-[#e8f1ff] to-[#dceaff] shadow-sm">
  <!-- Ilustrasi Latar Kanan -->
  <div class="hidden md:block absolute inset-y-0 right-0 w-1/2 lg:w-[48%] pointer-events-none">
    <img src="<?php echo h($baseUrl); ?>/assets/images/<?php echo h($bannerImage); ?>"
      alt="Ilustrasi <?php echo h($bannerTitle); ?>" class="w-full h-full object-cover object-right" />
    <!-- Fade Halus ke Kiri agar Menyatu dengan Area Teks -->
    <div class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#e8f1ff] to-transparent"></div>
  </div>

  <!-- Konten Kiri -->
  <div class="relative z-10 px-6 py-7 sm:px-8 sm:py-8 lg:px-10 lg:py-9 flex items-start gap-4 max-w-2xl">
    <div
      class="hidden sm:flex w-12 h-12 rounded-2xl bg-white/90 text-blue-700 border border-blue-100 shadow-sm items-center justify-center shrink-0 mt-1">
      <i data-lucide="<?php echo h($bannerIcon); ?>" class="w-6 h-6"></i>
    </div>

    <div class="space-y-3">
      <div>
        <p class="text-xs font-semibold tracking-widest text-blue-600 uppercase mb-1"><?php echo h($bannerSection); ?></p>
        <h3 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
          <?php echo h($bannerTitle); ?>
        </h3>
        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
          <?php echo h($bannerDesc); ?>
        </p>
      </div>

      <?php if (!empty($bannerButtons) || !empty($bannerBadge)): ?>
        <div class="pt-1 flex flex-wrap items-center gap-3">
          <?php foreach ($bannerButtons as $btn): ?>
            <?php $isPrimary = !empty($btn['primary']); ?>
            <?php if (!empty($btn['href'])): ?>
              <a href="<?php echo h($btn['href']); ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-sm <?php echo $isPrimary ? 'text-white btn-primary-gradient shadow-md hover:shadow-lg' : 'text-blue-700 bg-white/90 hover:bg-white border border-blue-200/80'; ?>">
                <i data-lucide="<?php echo h($btn['icon'] ?? 'arrow-right'); ?>" class="w-4 h-4"></i>
                <?php echo h($btn['label']); ?>
              </a>
            <?php else: ?>
              <button type="button" onclick="<?php echo $btn['onclick'] ?? ''; ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all shadow-sm <?php echo $isPrimary ? 'text-white btn-primary-gradient shadow-md hover:shadow-lg' : 'text-blue-700 bg-white/90 hover:bg-white border border-blue-200/80'; ?>">
                <i data-lucide="<?php echo h($btn['icon'] ?? 'arrow-right'); ?>" class="w-4 h-4"></i>
                <?php echo h($btn['label']); ?>
              </button>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if (!empty($bannerBadge)): ?>
            <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium bg-white/80 text-slate-600 border border-blue-100">
              <i data-lucide="info" class="w-3.5 h-3.5 text-blue-600"></i>
              <?php echo h($bannerBadge); ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
