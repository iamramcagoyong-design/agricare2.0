<?php view('partials/head', ['title' => 'Setup', 'active' => '']); ?>
<div class="wrap"><div class="card pad" style="max-width:420px;margin:40px auto"><h2>First-time setup</h2>
<?php if ($msg): ?><p class="err"><?= e($msg) ?></p><?php endif; ?>
<?php if ($hasSpecialist): ?><p>A specialist account exists. Delete <b>setup.php</b> now.</p>
<?php else: ?><p class="muted">Create the first extension specialist account.</p>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <label>Full name<input name="name" required></label>
  <label>Email or mobile number<input name="contact" required></label>
  <label>Password (8+ characters)<input type="password" name="password" minlength="8" required></label>
  <button class="btn wide">Create specialist</button></form><?php endif; ?></div></div>
<?php view('partials/foot'); ?>
