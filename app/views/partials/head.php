<?php $u = current_user(); $active = $active ?? ''; $tab = fn($k, $href, $label) => '<a class="tab' . ($active === $k ? ' on' : '') . '" href="' . $href . '">' . e($label) . '</a>'; ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'AgriCare') ?> · AgriCare</title>
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="stylesheet" href="public/css/style.css"></head><body>
<header class="top"><div class="wrap bar">
  <a class="brand" href="index.php"><span class="logo">🌱</span>AgriCare</a>
  <nav class="tabs">
    <?= $tab('catalog', 'index.php', 'Disease Catalog') ?>
    <?php if (is_farmer()): ?><?= $tab('reports', 'dashboard.php', 'My Reports') ?><?= $tab('new', 'report_new.php', 'Submit Report') ?><?php endif; ?>
    <?php if (is_specialist()): ?><?= $tab('console', 'console.php', 'Verification Console') ?><?= $tab('manage', 'manage.php', 'Manage Catalog') ?><?php endif; ?>
  </nav>
  <div class="who">
    <?php if ($u): ?><span class="chip"><?= e($u['name']) ?> · <?= e(ucfirst($u['role'])) ?></span><a class="btn ghost" href="logout.php">Log out</a>
    <?php else: ?><span class="chip">Guest Mode</span><a class="btn" href="login.php">Sign In</a><?php endif; ?>
  </div></div></header><main>
