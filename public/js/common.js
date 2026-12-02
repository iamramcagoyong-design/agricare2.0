// Helpers shared by all pages. h() builds HTML safely (text is never parsed as HTML).
export function h(tag, props = {}, ...kids) {
  const el = document.createElement(tag);
  for (const [k, v] of Object.entries(props)) {
    if (k === 'class') el.className = v;
    else if (k.startsWith('on')) el.addEventListener(k.slice(2), v);
    else if (v !== false && v != null) el.setAttribute(k, v);
  }
  for (const kid of kids.flat()) el.append(kid instanceof Node ? kid : document.createTextNode(kid ?? ''));
  return el;
}
export const csrf = () => document.querySelector('meta[name=csrf]')?.content ?? '';
export function ago(t) {
  const d = Math.floor(Date.now() / 1000) - t;
  if (d < 60) return 'just now';
  if (d < 3600) return Math.floor(d / 60) + 'm ago';
  if (d < 86400) return Math.floor(d / 3600) + 'h ago';
  return Math.floor(d / 86400) + 'd ago';
}
// Always returns JSON, even if PHP answered with an error page.
export async function post(url, body) {
  try {
    const r = await fetch(url, { method: 'POST', headers: { 'X-CSRF-Token': csrf() }, body });
    const data = await r.json();
    if (!r.ok) throw new Error(data.error || 'Something went wrong');
    return data;
  } catch (e) {
    throw new Error(e instanceof SyntaxError ? 'Server error. Check the PHP error log.' : e.message);
  }
}
// Weather + disease-risk banner (Open-Meteo through api/weather.php).
export async function renderWeather() {
  const box = document.getElementById('weather');
  if (!box) return;
  try {
    const w = await (await fetch('api/weather.php')).json();
    if (!w.ok) throw new Error('no weather');
    box.replaceChildren(
      h('b', {}, `Today: ${w.temp}°C · ${w.humidity}% humidity · ${w.rain} mm rain${w.soil != null ? ' · soil moisture ' + w.soil + '%' : ''}`),
      ...(w.risks.length
        ? w.risks.map((r) => h('span', { class: 'risk ' + r.level.toLowerCase(), title: r.reason }, `${r.disease}: ${r.level} risk`))
        : [h('span', {}, 'No major disease risk from the weather today.')]));
  } catch {
    box.textContent = 'Weather alert is unavailable right now. Everything else still works.';
  }
}
