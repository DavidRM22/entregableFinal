<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($config['app_name']) ?></title>
  <link rel="stylesheet" href="<?= $config['base_url'] ?>/css/main.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-shell">

  <aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
      <div class="sidebar__brand-wrap">
        <div class="sidebar__brand-icon">
          <img src="<?= $config['base_url'] ?>/gbliy.jpg" alt="Solteros FC" style="width:32px;height:32px;border-radius:6px;object-fit:cover">
        </div>
        <div>
          <div class="sidebar__brand-name">Solteros FC</div>
          <div class="sidebar__brand-sub">Inventory Suite</div>
        </div>
      </div>
    </div>
    <nav class="sidebar__nav">
      <?php $r = $_GET['r'] ?? 'dashboard'; ?>
      <div class="sidebar__section">Principal</div>
      <a href="?r=dashboard" class="sidebar__link <?= str_starts_with($r,'dashboard') ? 'active' : '' ?>">
        <svg class="s-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>
      <div class="sidebar__section">Gestión</div>
      <a href="?r=productos" class="sidebar__link <?= str_starts_with($r,'productos') ? 'active' : '' ?>">
        <svg class="s-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        Productos
      </a>
      <a href="?r=pedidos" class="sidebar__link <?= str_starts_with($r,'pedidos') ? 'active' : '' ?>">
        <svg class="s-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        Pedidos
        <?php $proc = count(array_filter($pedidosNav ?? [], fn($p) => $p['estado'] === 'Procesando'));
        if ($proc > 0): ?><span class="s-badge"><?= $proc ?></span><?php endif; ?>
      </a>
      <a href="?r=facturas" class="sidebar__link <?= str_starts_with($r,'facturas') ? 'active' : '' ?>">
        <svg class="s-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Facturas
      </a>
      <div class="sidebar__section">Análisis</div>
      <a href="?r=reportes" class="sidebar__link <?= str_starts_with($r,'reportes') ? 'active' : '' ?>">
        <svg class="s-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
        Reportes
      </a>
    </nav>
    <div class="sidebar__footer">© <?= date('Y') ?> Solteros FC</div>
  </aside>

  <div class="main-area">
    <header class="topbar">
      <button class="btn btn-ghost btn-icon" id="sidebarToggle" style="display:none;padding:6px">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar__title"><?= $pageTitle ?? 'Dashboard' ?></div>
      <div class="topbar__search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Buscar..." id="globalSearch">
      </div>
      <div class="topbar__actions">
        <button class="topbar__btn" title="Notificaciones">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <?php if (!empty($alertasNav)): ?><span class="topbar__dot"></span><?php endif; ?>
        </button>
        <div class="topbar__avatar">AD</div>
      </div>
    </header>
    <main class="page-content"><?= $content ?></main>
  </div>

</div>
<div id="toast-container"></div>
<script>
const BASE = '<?= $config['base_url'] ?>';
function toast(msg, type = 'success') {
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  const icon = type === 'success'
    ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
    : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>';
  t.innerHTML = `${icon}<span>${msg}</span>`;
  document.getElementById('toast-container').appendChild(t);
  setTimeout(() => t.remove(), 3500);
}
function ajax(url, opts = {}) {
  const headers = { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' };
  if (opts.headers) Object.assign(headers, opts.headers);
  
  return fetch(BASE + '/index.php?' + url, { headers, ...opts })
    .then(r => {
      console.log('Response status:', r.status, 'URL:', url);
      if (!r.ok) {
        return r.text().then(text => {
          console.error('Response error:', text);
          throw new Error('HTTP ' + r.status + ': ' + text.substring(0, 100));
        });
      }
      return r.text().then(text => {
        console.log('Response text:', text.substring(0, 200));
        try {
          return JSON.parse(text);
        } catch (e) {
          console.error('JSON parse error:', e, 'Text:', text);
          throw new Error('Respuesta inválida del servidor');
        }
      });
    })
    .catch(err => {
      console.error('AJAX Error:', err);
      throw err;
    });
}
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(o =>
  o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); })
);
const st = document.getElementById('sidebarToggle');
if (window.innerWidth <= 768) st.style.display = 'flex';
st?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('open'));
</script>
</body>
</html>
