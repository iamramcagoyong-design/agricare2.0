<?php view('partials/head', ['title' => 'Disease Catalog', 'active' => $active]); ?>
<?php if (!current_user()): ?>
<div class="wrap"><div class="banner"><div><b>Guest Read-Only Catalog:</b> Explore documented crop diseases, pests and treatments. To submit field photos for a verified specialist diagnosis, register your account.</div><a class="btn" href="login.php?tab=create">Create Free Account</a></div></div>
<?php endif; ?>
<div class="wrap">
  <div class="herorow">
    <div><span class="eyebrow">FIELD REFERENCE</span><h1>Public Crop Pathology &amp; Pest Archive</h1>
      <p class="muted">An agronomic index of visual symptoms, causes, transmission and prevention for common crop problems.</p></div>
    <div class="statbox"><div><b><?= (int)$diseaseCount ?></b>Cataloged diseases</div><div><b><?= (int)$verifiedCount ?></b>Specialist-verified cases</div></div>
  </div>
  <div id="weather" class="weather">Checking today's weather…</div>
  <div class="card pad">
    <input id="q" class="search" type="search" placeholder="Search crop diseases, pests and symptoms…">
    <div class="filterrow"><span class="muted">Crop Type:</span><div id="chips" class="chips"></div>
      <select id="sev"><option value="">All Severity Levels</option><option>High</option><option>Moderate</option><option>Low</option></select></div>
  </div>
  <div class="countrow"><span id="count" class="muted"></span><button id="reset" class="link">Reset Filters</button></div>
  <div id="grid" class="grid"></div>
</div>
<dialog id="modal"></dialog>
<script type="module" src="public/js/app.js"></script>
<?php view('partials/foot'); ?>
