import { renderWeather } from './common.js';
// Sign In / Create Account tabs
document.querySelectorAll('[data-tab]').forEach((b) => b.addEventListener('click', () => {
  document.querySelectorAll('[data-tab]').forEach((x) => x.classList.toggle('on', x === b));
  document.querySelectorAll('[data-pane]').forEach((f) => { f.hidden = f.dataset.pane !== b.dataset.tab; });
}));
renderWeather();
