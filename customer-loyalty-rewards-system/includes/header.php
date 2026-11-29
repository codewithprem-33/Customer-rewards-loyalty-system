<?php $pageTitle = $pageTitle ?? APP_NAME; $active = $active ?? ''; $flashMessage = get_flash(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title><link rel="stylesheet" href="/customer-loyalty-rewards-system/assets/css/style.css">
<script defer src="/customer-loyalty-rewards-system/assets/js/app.js"></script></head><body>
<div class="app-shell">
<?php if (is_logged_in()): ?>
<aside class="sidebar"><a class="brand" href="/customer-loyalty-rewards-system/"><span class="brand-mark">✦</span><span>Loyalty<span class="brand-muted">Hub</span></span></a>
<div class="side-label">WORKSPACE</div>
<nav>
<?php if (is_admin()): ?>
<a class="<?= $active==='dashboard'?'active':'' ?>" href="/customer-loyalty-rewards-system/admin/dashboard.php">▦ <span>Overview</span></a>
<a class="<?= $active==='codes'?'active':'' ?>" href="/customer-loyalty-rewards-system/admin/codes.php">▣ <span>Product codes</span></a>
<a class="<?= $active==='rewards'?'active':'' ?>" href="/customer-loyalty-rewards-system/admin/rewards.php">◇ <span>Rewards</span></a>
<a class="<?= $active==='customers'?'active':'' ?>" href="/customer-loyalty-rewards-system/admin/customers.php">♙ <span>Customers</span></a>
<a class="<?= $active==='activity'?'active':'' ?>" href="/customer-loyalty-rewards-system/admin/activity.php">◷ <span>Activity log</span></a>
<?php else: ?>
<a class="<?= $active==='dashboard'?'active':'' ?>" href="/customer-loyalty-rewards-system/customer/dashboard.php">▦ <span>My dashboard</span></a>
<a class="<?= $active==='redeem'?'active':'' ?>" href="/customer-loyalty-rewards-system/customer/redeem.php">▣ <span>Enter product code</span></a>
<a class="<?= $active==='rewards'?'active':'' ?>" href="/customer-loyalty-rewards-system/customer/rewards.php">◇ <span>Redeem rewards</span></a>
<a class="<?= $active==='history'?'active':'' ?>" href="/customer-loyalty-rewards-system/customer/history.php">◷ <span>My activity</span></a>
<?php endif; ?>
</nav><div class="sidebar-bottom"><div class="user-mini"><div class="avatar"><?= e(strtoupper(substr($_SESSION['user']['name'],0,1))) ?></div><div><strong><?= e($_SESSION['user']['name']) ?></strong><small><?= e(ucfirst($_SESSION['user']['role'])) ?></small></div></div><a class="logout" href="/customer-loyalty-rewards-system/logout.php">↗ Sign out</a></div></aside>
<?php endif; ?>
<main class="<?= is_logged_in()?'main-content':'auth-main' ?>">
<?php if (is_logged_in()): ?><header class="topbar"><div><span class="eyebrow"><?= is_admin()?'ADMIN CONSOLE':'MEMBER AREA' ?></span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-right"><span class="status-dot"></span><span>System online</span><div class="avatar small"><?= e(strtoupper(substr($_SESSION['user']['name'],0,1))) ?></div></div></header><?php endif; ?>
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
