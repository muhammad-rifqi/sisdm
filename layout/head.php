<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Proteksi halaman: butuh token yang masih aktif (cookie dari login API)
$authResult = require_page_auth();
$authUser = $authResult['user'];
$authError = null;
define('HRIS_PAGE_ALLOWED', true);

$activeSlug = $activeSlug ?? 'dashboard';
$pageTitle  = $pageTitle ?? 'Dashboard';
$breadcrumbs = $breadcrumbs ?? ['Home', $pageTitle];
$notifCount = $notifCount ?? 3;

$currentMenu = null;
foreach ($menus as $m) {
    if ($m['slug'] === $activeSlug) { $currentMenu = $m; break; }
}
$currentIcon = $currentMenu['icon'] ?? 'layout-dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo h($pageTitle); ?> - <?php echo h($appName); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Inter', 'sans-serif'] },
          colors: {
            navy: { 900: '#0b1f43', 800: '#112a57', 700: '#16366d' }
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="<?php echo h($baseUrl); ?>/assets/css/app.css">
  <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body class="text-slate-800 antialiased overflow-x-hidden">
  <div class="flex min-h-screen w-full relative">
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden transition-opacity"
      onclick="toggleSidebar(false)"></div>
