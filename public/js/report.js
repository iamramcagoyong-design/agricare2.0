import { h, post } from './common.js';
const $ = (id) => document.getElementById(id);
const form = $('form'), msg = $('msg');
let files = [];

function draw() {
  $('prev').replaceChildren(...files.map((f, i) => h('div', { class: 'thumb' }, h('img', { src: URL.createObjectURL(f), alt: f.name }),
    h('button', { type: 'button', title: 'Remove', onclick: () => { files.splice(i, 1); draw(); } }, '×'))));
}
function add(list) {
  msg.textContent = '';
  for (const f of list) {
    if (files.length >= 3) { msg.textContent = 'Maximum of 3 photos.'; break; }
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) { msg.textContent = 'Only JPG, PNG or WEBP photos are allowed.'; continue; }
    if (f.size > 2 * 1024 * 1024) { msg.textContent = f.name + ' is over 2 MB. Please use a smaller photo.'; continue; }
    files.push(f);
  }
  draw();
}
$('zone').addEventListener('click', () => $('file').click());
$('file').addEventListener('change', (e) => { add(e.target.files); e.target.value = ''; });
['dragover', 'drop'].forEach((ev) => $('zone').addEventListener(ev, (e) => { e.preventDefault(); if (ev === 'drop') add(e.dataTransfer.files); }));

form.addEventListener('submit', async (e) => {
  e.preventDefault(); msg.textContent = '';
  const fd = new FormData(form); fd.set('action', 'create');
  files.forEach((f) => fd.append('photos[]', f));
  try { await post('api/reports.php', fd); location.href = 'dashboard.php'; } catch (err) { msg.textContent = err.message; }
});
