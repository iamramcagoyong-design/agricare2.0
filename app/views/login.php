<?php view('partials/head', ['title' => 'Sign in', 'active' => '']); $spec = $as === 'specialist'; $q = $spec ? '?as=specialist' : ''; ?>
<div class="wrap loginwrap">
  <div>
    <div class="card pad portal">
      <div><b class="big">AgriCare</b><div class="muted">Crop disease diagnosis &amp; agricultural extension support</div></div>
      <div class="seg"><a class="<?= $spec ? '' : 'on' ?>" href="login.php">Farmer Portal</a><a class="<?= $spec ? 'on' : '' ?>" href="login.php?as=specialist">Extension Specialist</a></div>
    </div>
    <div class="card gate">
      <div class="gatehead"><div><h2><?= $spec ? 'Specialist Gateway' : 'Farmer Access Gateway' ?></h2>
        <p class="muted"><?= $spec ? 'Restricted to extension officers and agronomists. Specialist accounts are created by the system administrator.' : 'Submit field photos, track your reports and get specialist advice.' ?></p></div>
        <?php if (!$spec): ?><div class="seg small"><button type="button" data-tab="signin" class="<?= $tab === 'signin' ? 'on' : '' ?>">Sign In</button><button type="button" data-tab="create" class="<?= $tab === 'create' ? 'on' : '' ?>">Create Account</button></div><?php endif; ?></div>
      <div class="pad">
        <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
        <form method="post" action="login.php<?= $q ?>" data-pane="signin" <?= $tab === 'signin' ? '' : 'hidden' ?>>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <label>Phone Number or Email Address<input name="contact" placeholder="0917-000-0000 or farmer@example.com" required></label>
          <label>Password<input type="password" name="password" required></label>
          <label class="chk"><input type="checkbox" name="remember"> Keep me logged in on this device</label>
          <button class="btn wide">Enter <?= $spec ? 'Specialist Console' : 'Farmer Portal' ?></button>
        </form>
        <?php if (!$spec): ?>
        <form method="post" action="register.php" data-pane="create" <?= $tab === 'create' ? '' : 'hidden' ?>>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <label>Full name<input name="name" required></label>
          <label>Phone Number or Email Address<input name="contact" required></label>
          <label>Password<input type="password" name="password" minlength="6" required></label>
          <label>Confirm password<input type="password" name="confirm" required></label>
          <button class="btn wide">Create Farmer Account</button>
        </form><?php endif; ?>
      </div>
    </div>
    <?php if (!$spec): ?><div class="card pad explore"><div><h3>Explore Disease &amp; Pest Catalog</h3><p class="muted">Read-only. Photo reports need a registered account.</p></div><a class="btn ghost" href="index.php">Browse Catalog without Account</a></div><?php endif; ?>
  </div>
  <div>
    <div class="card pad"><h3>Disease Risk Today</h3><div id="weather" class="weather plain">Checking today's weather…</div></div>
    <div class="card pad"><h3>How AgriCare works</h3>
      <ol class="steps"><li><b>Submit</b> clear photos and symptoms of the affected crop.</li><li><b>Review</b> by an extension specialist, who checks your report.</li><li><b>Receive</b> a diagnosis and a prescribed solution in your tracker.</li></ol>
      <p class="muted"><?= (int)$verifiedCount ?> reports verified · <?= (int)$diseaseCount ?> diseases in the catalog</p></div>
  </div>
</div>
<script type="module" src="public/js/login.js"></script>
<?php view('partials/foot'); ?>
