<?php
// layout/footer.php - end of main content wrapper + scripts
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
?>
      </main>

      <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200/70 bg-white/60 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
        <span>© <?php echo date('Y'); ?> <?php echo h($companyName); ?> — <?php echo h($appName); ?></span>
        <span class="text-slate-400">HRD Daya Medika</span>
      </footer>
    </div>
  </div>

  <!-- Toast Notification Container -->
  <div id="toast-container"
    class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <script>
    window.HRIS = window.HRIS || {};
    window.HRIS.baseUrl = <?php echo json_encode($baseUrl); ?>;
    window.HRIS.authError = <?php echo json_encode($authError); ?>;
    window.HRIS.authUser = <?php echo json_encode($authUser); ?>;
    window.HRIS.tokenTtl = 1800;
    window.HRIS.refreshGrace = 86400;
  </script>
  <script src="<?php echo h($baseUrl); ?>/assets/js/app.js"></script>
  <script src="<?php echo h($baseUrl); ?>/assets/js/auth-session.js"></script>
  <?php if (!empty($extraScripts)) echo $extraScripts; ?>
  <?php if (!empty($pageScript)): ?>
    <script src="<?php echo h($baseUrl); ?>/assets/js/<?php echo h($pageScript); ?>"></script>
  <?php endif; ?>
</body>
</html>
