import { post, renderWeather } from './common.js';
renderWeather();
document.querySelectorAll('.del').forEach((b) => b.addEventListener('click', async () => {
  if (!confirm('Delete this pending report?')) return;
  const fd = new FormData(); fd.set('action', 'delete'); fd.set('id', b.dataset.id);
  try { await post('api/reports.php', fd); location.reload(); } catch (e) { alert(e.message); }
}));
