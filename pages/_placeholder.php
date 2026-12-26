<?php
// pages/_placeholder.php - reusable placeholder content for modules not fully built yet
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
$features = $features ?? [];
?>
<div class="space-y-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
    <?php if (!empty($features)): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <?php foreach ($features as $f): ?>
          <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-white text-blue-700 flex items-center justify-center border border-slate-200 shrink-0">
              <i data-lucide="<?php echo h($f['icon'] ?? 'check'); ?>" class="w-4 h-4"></i>
            </div>
            <div>
              <p class="text-sm font-semibold text-slate-800"><?php echo h($f['title']); ?></p>
              <p class="text-xs text-slate-500 mt-0.5"><?php echo h($f['desc']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-sm text-slate-500 leading-relaxed">Halaman ini sedang dalam tahap pengembangan. Silakan kembali lagi nanti.</p>
    <?php endif; ?>
  </div>
</div>
