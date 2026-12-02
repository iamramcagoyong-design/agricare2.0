import { h, post } from './common.js';
const api = 'api/diseases.php';
const form = document.getElementById('form'), msg = document.getElementById('msg');

function reset() { form.reset(); form.elements.id.value = ''; document.getElementById('formTitle').textContent = 'Add disease'; msg.textContent = ''; }
function edit(d) {
  for (const k of ['id', 'name', 'scientific', 'plant', 'crop', 'category', 'severity', 'climate', 'symptoms', 'cause', 'vector']) form.elements[k].value = d[k] ?? '';
  form.elements.prevention.value = (d.prevention || []).join('\n');
  form.elements.treatment.value = (d.treatment || []).join('\n');
  document.getElementById('formTitle').textContent = 'Edit: ' + d.name;
  scrollTo({ top: 0, behavior: 'smooth' });
}
async function remove(d) {
  if (!confirm(`Delete "${d.name}"?`)) return;
  const fd = new FormData(); fd.set('action', 'delete'); fd.set('id', d.id);
  try { await post(api, fd); load(); } catch (e) { alert(e.message); }
}
async function load() {
  const list = await (await fetch(api)).json();
  document.querySelector('#rows tbody').replaceChildren(...list.map((d) => h('tr', {},
    h('td', {}, d.name), h('td', {}, d.crop), h('td', {}, d.category), h('td', {}, d.severity),
    h('td', { class: 'acts' }, h('button', { class: 'btn ghost', onclick: () => edit(d) }, 'Edit'), h('button', { class: 'btn danger', onclick: () => remove(d) }, 'Delete')))));
}
form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(form); fd.set('action', form.elements.id.value ? 'update' : 'create');
  try { await post(api, fd); reset(); load(); } catch (err) { msg.textContent = err.message; }
});
document.getElementById('cancel').addEventListener('click', reset);
load();
