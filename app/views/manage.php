<?php view('partials/head', ['title' => 'Manage Catalog', 'active' => $active]); $opts = fn($a) => implode('', array_map(fn($x) => '<option>' . e($x) . '</option>', $a)); ?>
<div class="wrap">
  <span class="eyebrow">SPECIALIST TOOLS</span><h1>Manage Disease Catalog</h1>
  <div class="split">
    <section><table id="rows"><thead><tr><th>Name</th><th>Crop</th><th>Category</th><th>Severity</th><th></th></tr></thead><tbody></tbody></table></section>
    <section class="card pad"><h3 id="formTitle">Add disease</h3>
      <form id="form" enctype="multipart/form-data"><input type="hidden" name="id">
        <label>Name<input name="name" required></label>
        <label>Scientific name<input name="scientific"></label>
        <div class="two"><label>Specific plant<input name="plant" required></label><label>Crop group<select name="crop"><?= $opts($crops) ?></select></label></div>
        <div class="two"><label>Category<select name="category"><?= $opts($categories) ?></select></label><label>Severity<select name="severity"><?= $opts($severities) ?></select></label></div>
        <label>Climate<input name="climate" placeholder="e.g. Cool &amp; Wet Microclimates"></label>
        <label>Symptoms<textarea name="symptoms" rows="3" required></textarea></label>
        <label>Cause<textarea name="cause" rows="3" required></textarea></label>
        <label>Transmission vector<textarea name="vector" rows="2"></textarea></label>
        <label>Prevention (one per line)<textarea name="prevention" rows="3"></textarea></label>
        <label>Treatment (one per line)<textarea name="treatment" rows="3"></textarea></label>
        <label>Photo (JPG, PNG, WEBP, under 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        <p id="msg" class="err"></p><button class="btn">Save</button> <button type="button" id="cancel" class="btn ghost">Clear</button>
      </form></section>
  </div>
</div>
<script type="module" src="public/js/manage.js"></script>
<?php view('partials/foot'); ?>
