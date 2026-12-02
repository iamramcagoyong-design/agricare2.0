import { h, renderWeather } from './common.js';
const $ = (id) => document.getElementById(id);
const CROPS = ['All Crops', 'Rice', 'Corn / Maize', 'Cassava', 'Fruit Trees', 'Vegetables'];
let all = [], crop = 'All Crops';

const matches = (d) => {
  const s = $('q').value.toLowerCase();
  return [d.name, d.scientific, d.plant, d.category, d.symptoms].join(' ').toLowerCase().includes(s)
    && (crop === 'All Crops' || d.crop === crop) && (!$('sev').value || d.severity === $('sev').value);
};
const meta = (d) => [d.category, d.climate].filter(Boolean).join(' · ');

function card(d) {
  const photo = d.image ? h('img', { src: d.image, alt: d.name, loading: 'lazy' }) : h('div', { class: 'noimg' }, '🌿');
  return h('article', { class: 'dcard' },
    h('div', { class: 'imgwrap' }, photo, h('span', { class: 'badge crop' }, d.crop), h('span', { class: 'badge sev ' + d.severity.toLowerCase() }, '● ' + d.severity + ' Severity')),
    h('div', { class: 'dbody' },
      h('div', { class: 'dtitle' }, h('h3', {}, d.name), h('i', {}, d.scientific)),
      h('div', { class: 'dmeta' }, meta(d)),
      h('p', { class: 'clamp' }, d.symptoms),
      d.vector ? h('div', { class: 'vector' }, h('b', {}, 'Transmission Vector:'), ' ', d.vector) : '',
      d.prevention?.length ? h('p', { class: 'prevtxt' }, h('b', {}, 'Prevention: '), d.prevention.slice(0, 2).join('; ') + '.') : '',
      h('div', { class: 'dbtns' }, h('button', { class: 'btn soft', onclick: () => openSheet(d) }, 'View Disease Sheet'),
        h('a', { class: 'btn', href: 'report_new.php?disease=' + encodeURIComponent(d.id) }, '📷 Request Diagnosis'))));
}

const listBox = (t, items) => items?.length ? h('div', { class: 'box' }, h('h4', {}, t), h('ul', {}, items.map((i) => h('li', {}, i)))) : '';
function openSheet(d) {
  const m = $('modal');
  m.replaceChildren(d.image ? h('img', { src: d.image, alt: d.name }) : '',
    h('div', { class: 'mbody' }, h('h2', {}, d.name), h('i', {}, d.scientific), h('div', { class: 'dmeta' }, meta(d)),
      h('h4', {}, 'Symptoms'), h('p', {}, d.symptoms), h('h4', {}, 'Cause'), h('p', {}, d.cause),
      d.vector ? [h('h4', {}, 'Transmission vector'), h('p', {}, d.vector)] : '',
      listBox('Prevention', d.prevention), listBox('Treatment', d.treatment),
      h('button', { class: 'btn', onclick: () => m.close() }, 'Close')));
  m.showModal();
}

function render() {
  const shown = all.filter(matches);
  $('count').innerHTML = '';
  $('count').append('Showing ', h('b', {}, shown.length), ' diagnostic profiles ready for field cross-referencing');
  $('grid').replaceChildren(...(shown.length ? shown.map(card) : [h('p', { class: 'muted' }, 'No diseases match your filters.')]));
  $('chips').replaceChildren(...CROPS.map((c) => h('button', { class: 'chip' + (c === crop ? ' on' : ''), onclick: () => { crop = c; render(); } }, c)));
}
$('q').addEventListener('input', render);
$('sev').addEventListener('change', render);
$('reset').addEventListener('click', () => { crop = 'All Crops'; $('q').value = ''; $('sev').value = ''; render(); });

(async () => { all = await (await fetch('api/diseases.php')).json(); render(); renderWeather(); })();
