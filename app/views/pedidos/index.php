<?php $pageTitle = 'Pedidos'; ?>

<?php
$totalPedidos  = count($pedidos);
$entregados    = count(array_filter($pedidos, fn($p) => $p['estado'] === 'Entregado'));
$procesandoArr = array_filter($pedidos, fn($p) => $p['estado'] === 'Procesando');
$totalIngresos = array_sum(array_map(fn($p) => (float)$p['total_pagar'], $pedidos));
?>

<div class="page-header">
  <div>
    <h1>Pedidos</h1>
    <p>Gestión de órdenes de venta</p>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-nuevo-pedido')">
    + Nuevo pedido
  </button>
</div>

<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--blue-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
    </div>
    <div class="stat-card__body">
      <div class="stat-card__label">Total pedidos</div>
      <div class="stat-card__value" id="kpi-total"><?= $totalPedidos ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--orange-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
    </div>
    <div class="stat-card__body">
      <div class="stat-card__label">Procesando</div>
      <div class="stat-card__value" id="kpi-procesando"><?= count($procesandoArr) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--green-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
    <div class="stat-card__body">
      <div class="stat-card__label">Entregados</div>
      <div class="stat-card__value" id="kpi-entregados"><?= $entregados ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--blue-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
    </div>
    <div class="stat-card__body">
      <div class="stat-card__label">Ingresos totales</div>
      <div class="stat-card__value" id="kpi-ingresos">S/ <?= number_format($totalIngresos, 0) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
      Todos los pedidos
    </h2>
    <div style="display:flex;gap:8px">
      <select class="form-control" id="filtroEstado" style="width:auto;padding:6px 10px;font-size:12px" onchange="filtrarPedidos()">
        <option value="">Todos los estados</option>
        <option>Procesando</option><option>Enviado</option><option>Entregado</option><option>Cancelado</option>
      </select>
    </div>
  </div>
  <div class="table-wrap">
    <table class="tbl" id="pedidos-table">
      <thead>
        <tr><th># Pedido</th><th>Cliente</th><th>Estado</th><th>Fecha</th><th class="tr">Total</th><th>Acción</th></tr>
      </thead>
      <tbody id="pedidos-tbody">
      <?php foreach ($pedidos as $p):
        $badges = ['Entregado'=>'badge-green','Enviado'=>'badge-blue','Procesando'=>'badge-yellow','Cancelado'=>'badge-red'];
        $bc = $badges[$p['estado']] ?? 'badge-gray';
      ?>
        <tr data-estado="<?= htmlspecialchars($p['estado']) ?>">
          <td><code style="font-size:12px;background:var(--c-bg);padding:2px 6px;border-radius:4px"><?= htmlspecialchars($p['numero_pedido']) ?></code></td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div class="avatar" style="width:28px;height:28px;font-size:11px"><?= strtoupper(substr($p['cliente_nombre'],0,2)) ?></div>
              <?= htmlspecialchars($p['cliente_nombre']) ?>
            </div>
          </td>
          <td>
            <span class="badge <?= $bc ?>" id="badge-<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['estado']) ?></span>
          </td>
          <td style="color:var(--c-muted)"><?= substr($p['fecha_pedido'],0,10) ?></td>
          <td class="tr" style="font-weight:600">S/ <?= number_format((float)$p['total_pagar'],2) ?></td>
          <td>
            <div style="display:flex;gap:6px;align-items:center">
              <select class="form-control" style="width:auto;padding:5px 8px;font-size:12px" id="sel-<?= (int)$p['id'] ?>">
                <?php foreach (['Procesando','Enviado','Entregado','Cancelado'] as $est): ?>
                  <option <?= $p['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-outline btn-sm" onclick="updateStatus(<?= (int)$p['id'] ?>)">Guardar</button>
              <a href="?r=facturas&pedido=<?= (int)$p['id'] ?>" class="btn btn-ghost btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL NUEVO PEDIDO -->
<div class="modal-overlay" id="modal-nuevo-pedido">
  <div class="modal">
    <div class="modal-header">
      <h3>Crear nuevo pedido</h3>
      <button class="btn btn-ghost btn-icon" onclick="closeModal('modal-nuevo-pedido')">✕</button>
    </div>
    <div class="modal-body">
      <form id="form-pedido">
        <div class="form-group">
          <label class="form-label">Cliente</label>
          <select class="form-control" name="cliente_id" required>
            <option value="">Seleccione un cliente...</option>
            <?php foreach ($clientes as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nombre_razon_social']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div id="items-container">
          <?php for ($i = 0; $i < 3; $i++): ?>
          <div class="form-row form-row-2" style="margin-bottom:10px">
            <div>
              <?php if ($i === 0): ?><label class="form-label">Producto</label><?php endif; ?>
              <select class="form-control" name="producto_id[]">
                <option value="">-- opcional --</option>
                <?php foreach ($productos as $p): ?>
                  <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= (int)$p['stock_actual'] ?> uds)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <?php if ($i === 0): ?><label class="form-label">Cantidad</label><?php endif; ?>
              <input type="number" class="form-control" name="cantidad[]" min="1" value="1">
            </div>
          </div>
          <?php endfor; ?>
        </div>
        <div id="pedido-error" class="alert alert-danger" style="display:none"></div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-nuevo-pedido')">Cancelar</button>
      <button class="btn btn-primary" id="btn-crear-pedido" onclick="crearPedido()">Crear pedido</button>
    </div>
  </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Click outside closes modal
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
});

function updateStatus(id) {
  const estado = document.getElementById('sel-' + id).value;
  const fd = new FormData();
  fd.append('pedido_id', id);
  fd.append('estado', estado);

  ajax('r=pedidos/update-status', { method: 'POST', body: fd })
    .then(d => {
      if (d.ok) {
        const badge = document.getElementById('badge-' + id);
        const map = { Entregado:'badge-green', Enviado:'badge-blue', Procesando:'badge-orange', Cancelado:'badge-red' };
        badge.className = 'badge ' + (map[estado] || 'badge-gray');
        badge.textContent = estado;
        badge.closest('tr').dataset.estado = estado;
        toast('Estado actualizado a ' + estado);
        refreshKPIs();
      } else {
        toast(d.error || 'Error al actualizar', 'error');
      }
    })
    .catch(() => toast('Error de conexión', 'error'));
}

function refreshKPIs() {
  ajax('r=pedidos/stats').then(d => {
    document.getElementById('kpi-total').textContent = d.total;
    document.getElementById('kpi-procesando').textContent = d.procesando;
    document.getElementById('kpi-entregados').textContent = d.entregados;
    document.getElementById('kpi-ingresos').textContent = 'S/ ' + parseInt(d.ingresos).toLocaleString();
  }).catch(() => {});
}

function crearPedido() {
  const btn = document.getElementById('btn-crear-pedido');
  const err = document.getElementById('pedido-error');
  btn.innerHTML = '<span class="spinner"></span> Creando...';
  btn.disabled = true;
  err.style.display = 'none';

  const fd = new FormData(document.getElementById('form-pedido'));
  ajax('r=pedidos/create', { method: 'POST', body: fd }).then(d => {
    if (d.ok) {
      toast('Pedido creado correctamente');
      closeModal('modal-nuevo-pedido');
      setTimeout(() => location.href = '?r=facturas&pedido=' + d.pedido_id, 800);
    } else {
      err.textContent = d.error || 'Error al crear el pedido';
      err.style.display = 'flex';
      btn.innerHTML = 'Crear pedido';
      btn.disabled = false;
    }
  }).catch(() => {
    err.textContent = 'Error de conexión';
    err.style.display = 'flex';
    btn.innerHTML = 'Crear pedido';
    btn.disabled = false;
  });
}

function filtrarPedidos() {
  const filtro = document.getElementById('filtroEstado').value;
  document.querySelectorAll('#pedidos-tbody tr').forEach(tr => {
    tr.style.display = (!filtro || tr.dataset.estado === filtro) ? '' : 'none';
  });
}
</script>
