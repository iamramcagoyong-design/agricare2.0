<?php view('partials/head', ['title' => 'Submit Report', 'active' => $active]); ?>
<div class="wrap narrow">
  <span class="eyebrow">NEW DIAGNOSTIC CASE</span><h1>Crop Disease Intake</h1>
  <form id="form" class="card pad">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Upload clear photos of the affected crop <span class="muted">(leaf, stem or fruit close-up · up to 3 · JPG, PNG, WEBP · under 2 MB each)</span></label>
    <div id="zone" class="zone"><div class="big">📷</div><b>Drag &amp; drop photos, or <span class="link">browse</span></b></div>
    <input id="file" type="file" accept="image/jpeg,image/png,image/webp" multiple hidden>
    <div id="prev" class="prev"></div>
    <div class="two"><label>Crop variety<input name="crop" value="<?= e($pre['plant'] ?? '') ?>" placeholder="e.g. Rice (Dinorado)" required></label>
      <label>Affected plot size<input name="plotSize" placeholder="e.g. 1.2 hectares"></label></div>
    <label>Observed symptoms</label>
    <div class="checks"><?php foreach (ReportModel::SYMPTOMS as $s): ?><label class="chk box"><input type="checkbox" name="symptoms[]" value="<?= e($s) ?>"> <?= e($s) ?></label><?php endforeach; ?></div>
    <div class="two"><label>Date first noticed<input type="date" name="dateNoticed" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required></label>
      <label>Farm barangay / location<input name="location" placeholder="Barangay, municipality" required></label></div>
    <label>What do you think it is? <span class="muted">(optional)</span><input name="reportedAs" list="dnames" value="<?= e($pre['name'] ?? '') ?>" placeholder="Pick from the catalog or type your own">
      <datalist id="dnames"><?php foreach ($diseases as $d): ?><option value="<?= e($d['name']) ?>"><?php endforeach; ?></datalist></label>
    <label>Field observation notes<textarea name="notes" rows="4" placeholder="Weather patterns, recent fertilizer or sprays, irrigation…"></textarea></label>
    <p id="msg" class="err"></p>
    <button class="btn">Submit for Specialist Review</button> <a class="btn ghost" href="dashboard.php">Cancel</a>
  </form>
</div>
<script type="module" src="public/js/report.js"></script>
<?php view('partials/foot'); ?>
