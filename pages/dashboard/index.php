<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'dashboard';
$pageTitle  = 'Dashboard';
$breadcrumbs = ['Home', 'Dashboard'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';
?>

<?php require __DIR__ . '/_content.php'; ?>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>
