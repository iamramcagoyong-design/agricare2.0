import { h, post, ago } from './common.js';
const $ = (id) => document.getElementById(id);
const TABS = ['All', 'Pending', 'Under Review', 'Verified'];
let reports = [], tab = 'All', currentId = null;

const isToday = (t) => new Date(t * 1000).toDateString() === new Date().toDateString();
const statCard = (label, value, cls = '') => h('div', { class: 'card pad stat ' + cls }, h('div', { class: 'muted' }, label), h('b', {}, value));
const urg = (u) => h('span', { class: 'badge urg ' + u.toLowerCase() }, u);

function stats() {
  const n = (s) => reports.filter((r) => r.status === s).length;
  $('stats').replaceChildren(statCard('Pending Reviews', n('Pending')), statCard('Under Review', n('Under Review')),
    statCard('Verified Today', reports.filter((r) => r.status === 'Verified' && isToday(r.updatedAt)).length),
    statCard('Urgent Flagged', reports.filter((r) => r.urgency === 'Critical' && r.status !== 'Verified').length, 'alert'));
}
function tabs() {
  $('tabs').replaceChildren(...TABS.map((t) => h('button', { class: 'chip' + (t === tab ? ' on' : ''), onclick: () => { tab = t; tabs(); queue(); } },
    `${t} (${t === 'All' ? reports.length : reports.filter((r) => r.status === t).length})`)));
}
function queue() {
  const list = reports.filter((r) => tab === 'All' || r.status === tab);
  $('queue').replaceChildren(...(list.length ? list.map((r) => h('div', { class: 'qitem' + (r.id === currentId ? ' sel' : ''), onclick: () => { currentId = r.id; queue(); detail(); } },
    r.photos[0] ? h('img', { src: r.photos[0], alt: '' }) : h('div', { class: 'noimg sm' }, '🌿'),
    h('div', {}, h('div', { class: 'qtop' }, h('b', {}, r.farmer), h('span', { class: 'muted' }, ago(r.createdAt))),
      h('div', { class: 'muted' }, 'Crop: ' + r.crop),
      h('div', { class: 'chips' }, r.reportedAs ? h('span', { class: 'tag' }, 'Reported: ' + r.reportedAs) : '', urg(r.urgency), h('span', { class: 'tag' }, r.status)))))
    : [h('p', { class: 'muted' }, 'No reports here.')]));
}
function detail() {
  const r = reports.find((x) => x.id === currentId);
  if (!r) { $('detail').textContent = 'Select a report from the queue.'; return; }
  const main = h('img', { class: 'mainphoto', src: r.photos[0], alt: 'Report photo' });
  const sel = (name, opts, val) => h('select', { name }, opts.map((o) => h('option', { selected: o === val }, o)));
  const msg = h('p', { class: 'err' });
  const form = h('form', { onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target); fd.set('action', 'review'); fd.set('id', r.id);
    try { await post('api/reports.php', fd); await load(); msg.textContent = ''; } catch (err) { msg.textContent = err.message; }
  } },
    h('h4', {}, 'Specialist Review'),
    h('div', { class: 'two' }, h('label', {}, 'Status', sel('status', ['Pending', 'Under Review', 'Verified'], r.status)), h('label', {}, 'Urgency', sel('urgency', ['Critical', 'Moderate', 'Low'], r.urgency))),
    h('label', {}, 'Diagnosis', h('input', { name: 'diagnosis', list: 'dl', value: r.diagnosis, placeholder: 'Pick from the catalog or type' })),
    h('label', {}, 'Solution prescribed', h('textarea', { name: 'prescription', rows: 4 }, r.prescription)),
    msg, h('button', { class: 'btn' }, 'Save review'));
  $('detail').replaceChildren(
    h('div', { class: 'tickethead' }, h('div', {}, h('h2', {}, r.farmer), h('div', { class: 'muted' }, `${r.location} · ${r.crop} · submitted ${ago(r.createdAt)}`)), urg(r.urgency)),
    main, h('div', { class: 'thumbs' }, r.photos.map((p) => h('img', { src: p, alt: '', onclick: () => main.setAttribute('src', p) }))),
    h('div', { class: 'box' }, h('h4', {}, 'Farmer stated symptoms & environment'),
      h('div', { class: 'chips' }, r.symptoms.map((s) => h('span', { class: 'tag' }, s))),
      h('p', {}, r.notes || 'No notes provided.'),
      h('div', { class: 'muted' }, `Plot size: ${r.plotSize || 'n/a'} · First noticed: ${r.dateNoticed}`)),
    form);
}
async function load() {
  reports = await (await fetch('api/reports.php')).json();
  if (!currentId && reports.length) currentId = reports[0].id;
  stats(); tabs(); queue(); detail();
}
(async () => {
  const diseases = await (await fetch('api/diseases.php')).json();
  $('dl').replaceChildren(...diseases.map((d) => h('option', { value: d.name })));
  load();
})();
