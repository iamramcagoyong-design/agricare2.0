<?php view('partials/head', ['title' => 'Verification Console', 'active' => $active]); ?>
<div class="wrap">
  <span class="eyebrow">DIAGNOSTICS OPERATIONS HUB</span><h1>Pathology Verification Console</h1>
  <div class="stats4" id="stats"></div>
  <div id="tabs" class="chips tabsrow"></div>
  <div class="consolegrid"><div id="queue" class="queue"></div><div id="detail" class="card pad detail muted">Select a report from the queue.</div></div>
</div>
<datalist id="dl"></datalist>
<script type="module" src="public/js/console.js"></script>
<?php view('partials/foot'); ?>
