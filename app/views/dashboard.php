<?php view('partials/head', ['title' => 'My Reports', 'active' => $active]);
$n = fn($s) => count(array_filter($reports, fn($r) => $r['status'] === $s));
$cls = ['Pending' => 'st-pending', 'Under Review' => 'st-review', 'Verified' => 'st-ok']; ?>
<div class="wrap">
  <div class="herorow"><div><span class="eyebrow">FARMER PORTAL</span><h1>Hello, <?= e(current_user()['name']) ?></h1><p class="muted">Track your crop reports and read your specialist's advice.</p></div>
    <a class="btn" href="report_new.php">+ Submit New Report</a></div>
  <div id="weather" class="weather">Checking today's weather…</div>
  <div class="stats3"><div class="card pad"><b><?= $n('Pending') ?></b>Pending</div><div class="card pad"><b><?= $n('Under Review') ?></b>Under Review</div><div class="card pad"><b><?= $n('Verified') ?></b>Verified</div></div>
  <h2>Status Tracker</h2>
  <?php if (!$reports): ?><div class="card pad muted">No reports yet. Submit your first crop report to get a specialist diagnosis.</div><?php endif; ?>
  <?php foreach ($reports as $r): ?>
  <div class="card pad report">
    <div class="rhead"><div><b><?= e($r['crop']) ?></b> · <?= e($r['location']) ?><div class="muted">Submitted <?= e(ago($r['createdAt'])) ?><?= $r['reportedAs'] ? ' · Reported: ' . e($r['reportedAs']) : '' ?></div></div>
      <span class="status <?= $cls[$r['status']] ?? '' ?>"><?= e($r['status']) ?></span></div>
    <div class="photos"><?php foreach ($r['photos'] as $p): ?><img src="<?= e($p) ?>" alt="Report photo"><?php endforeach; ?></div>
    <?php if ($r['status'] === 'Verified'): ?><div class="solution"><b>Diagnosis:</b> <?= e($r['diagnosis']) ?><br><b>Solution prescribed:</b> <?= nl2br(e($r['prescription'])) ?><div class="muted">Verified by <?= e($r['reviewedBy']) ?></div></div>
    <?php elseif ($r['status'] === 'Pending'): ?><button class="btn danger del" data-id="<?= e($r['id']) ?>">Delete report</button><?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>
<script type="module" src="public/js/dashboard.js"></script>
<?php view('partials/foot'); ?>
