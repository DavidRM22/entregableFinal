<?php $pageTitle = 'Productos'; ?>
<?php
// Stock Bajo cuando stock_actual <= 5
$sinStock  = count(array_filter($productos, fn($p) => (int)$p['stock_actual'] === 0));
$stockBajo = count(array_filter($productos, fn($p) => (int)$p['stock_actual'] > 0 && (int)$p['stock_actual'] <= 5));
$enStock   = count($productos) - $sinStock - $stockBajo;
$categorias = array_unique(array_column($productos, 'categoria'));
?>

<div class="page-header">
  <div>
    <h1>Productos</h1>
    <p style="color:var(--text4)"><?= count($productos) ?> productos en inventario</p>
  </div>
  <div style="display:flex;gap:8px">
    <button class="btn btn-ghost btn-sm" onclick="openModal('modal-cliente')">+ Cliente</button>
    <button class="btn btn-primary btn-sm" onclick="openModal('modal-producto')">+ Producto</button>
  </div>
</div>

<!-- MINI KPIs -->
<div class="grid-3" style="margin-bottom:18px">
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--green-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
    <div class="stat-card__label">En Stock</div>
    <div class="stat-card__value" style="color:var(--green)"><?= $enStock ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--orange-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    </div>
    <div class="stat-card__label">Stock Bajo</div>
    <div class="stat-card__value" style="color:var(--orange)"><?= $stockBajo ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--red-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
    </div>
    <div class="stat-card__label">Sin Stock</div>
    <div class="stat-card__value" style="color:var(--red)"><?= $sinStock ?></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
      Inventario
    </h2>
    <div style="display:flex;gap:8px;align-items:center">
      <!-- Filtro estado -->
      <div class="seg-ctrl" id="seg-filtro">
        <button class="active" onclick="filtrarEstado('',this)">Todos</button>
        <button onclick="filtrarEstado('En Stock',this)">En Stock</button>
        <button onclick="filtrarEstado('Stock Bajo',this)">Bajo</button>
        <button onclick="filtrarEstado('Sin Stock',this)">Sin Stock</button>
      </div>
      <!-- Buscador -->
      <div style="display:flex;align-items:center;background:rgba(118,118,128,.1);border-radius:10px;padding:7px 12px;gap:7px;width:240px">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text4)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>
        <input type="text" id="searchInput" placeholder="Nombre, SKU, categoría..."
               style="border:none;background:transparent;font-size:13px;color:var(--text);outline:none;width:100%"
               value="<?= htmlspecialchars($q) ?>">
      </div>
    </div>
  </div>
  <div class="table-wrap" id="productos-wrap">
    <?php include __DIR__ . '/partials/tabla.php'; ?>
  </div>
</div>

<!-- MODAL RESTOCK -->
<div class="modal-overlay" id="modal-restock">
  <div class="modal" style="max-width:380px">
    <div class="modal-header">
      <h3>Reabastecer producto</h3>
      <button class="modal-close" onclick="closeModal('modal-restock')">✕</button>
    </div>
    <div class="modal-body">
      <p id="restock-nombre" style="font-weight:600;margin-bottom:16px;color:var(--text2)"></p>
      <div class="form-group">
        <label class="form-label">Cantidad a agregar</label>
        <input type="number" id="restock-cantidad" class="form-control" min="1" value="50" placeholder="Ej: 50">
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:4px">
        <?php foreach ([10,25,50,100,200] as $q2): ?>
          <button class="btn btn-ghost btn-xs" onclick="document.getElementById('restock-cantidad').value=<?= $q2 ?>"><?= $q2 ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-restock')">Cancelar</button>
      <button class="btn btn-primary" id="btn-restock-ok" onclick="confirmarRestock()">Confirmar</button>
    </div>
  </div>
</div>

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal-overlay" id="modal-producto">
  <div class="modal">
    <div class="modal-header">
      <h3>Nuevo producto</h3>
      <button class="modal-close" onclick="closeModal('modal-producto')">✕</button>
    </div>
    <div class="modal-body">
      <form id="form-producto">
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Nombre *</label>
            <input name="nombre" class="form-control" required placeholder="Ej: Laptop HP">
          </div>
          <div class="form-group">
            <label class="form-label">SKU *</label>
            <input name="sku" class="form-control" required placeholder="Ej: SKU-00001">
          </div>
        </div>
        <div class="form-row form-row-3">
          <div class="form-group">
            <label class="form-label">Stock inicial</label>
            <input name="stock_actual" type="number" class="form-control" min="0" value="0">
          </div>
          <div class="form-group">
            <label class="form-label">Stock mínimo</label>
            <input name="stock_minimo" type="number" class="form-control" min="1" value="5">
          </div>
          <div class="form-group">
            <label class="form-label">Precio (S/)</label>
            <input name="precio_unitario" type="number" step="0.01" class="form-control" min="0" value="0.00">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Categoría *</label>
          <input name="categoria" class="form-control" required placeholder="Ej: Laptops" list="cat-list">
          <datalist id="cat-list">
            <?php foreach ($categorias as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>">
            <?php endforeach; ?>
          </datalist>
        </div>
        <div id="prod-error" class="alert alert-danger" style="display:none"></div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-producto')">Cancelar</button>
      <button class="btn btn-primary" id="btn-prod-ok" onclick="crearProducto()">Guardar producto</button>
    </div>
  </div>
</div>

<!-- MODAL NUEVO CLIENTE -->
<div class="modal-overlay" id="modal-cliente">
  <div class="modal">
    <div class="modal-header">
      <h3>Nuevo cliente</h3>
      <button class="modal-close" onclick="closeModal('modal-cliente')">✕</button>
    </div>
    <div class="modal-body">
      <form id="form-cliente">
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Documento (RUC/DNI) *</label>
            <input name="documento_identidad" class="form-control" required placeholder="20512345678">
          </div>
          <div class="form-group">
            <label class="form-label">Nombre / Razón social *</label>
            <input name="nombre_razon_social" class="form-control" required placeholder="Empresa S.A.C.">
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" placeholder="correo@empresa.com">
          </div>
          <div class="form-group">
            <label class="form-label">Dirección</label>
            <input name="direccion" class="form-control" placeholder="Av. Lima 123">
          </div>
        </div>
        <div id="cli-error" class="alert alert-danger" style="display:none"></div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('modal-cliente')">Cancelar</button>
      <button class="btn btn-primary" id="btn-cli-ok" onclick="crearCliente()">Guardar cliente</button>
    </div>
  </div>
</div>

<script>
let restockId = null;

// ── BÚSQUEDA AJAX ─────────────────────────────────────────
let searchTimer, filtroActivo = '';
document.getElementById('searchInput').addEventListener('input', function() {
  clearTimeout(searchTimer);
  const q = this.value.trim();
  searchTimer = setTimeout(() => buscar(q, filtroActivo), 280);
});

function filtrarEstado(estado, btn) {
  filtroActivo = estado;
  document.querySelectorAll('#seg-filtro button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  buscar(document.getElementById('searchInput').value.trim(), estado);
}

function buscar(q, estado) {
  const wrap = document.getElementById('productos-wrap');
  wrap.innerHTML = '<div style="padding:40px;text-align:center"><div class="spinner spinner-blue" style="margin:0 auto;width:24px;height:24px;border-width:2.5px"></div></div>';
  ajax('r=productos/search&q=' + encodeURIComponent(q))
    .then(lista => {
      console.log('Productos recibidos:', lista.length, lista);
      if (estado) {
        lista = lista.filter(p => {
          const s = parseInt(p.stock_actual), m = parseInt(p.stock_minimo);
          const lbl = s === 0 ? 'Sin Stock' : (s <= 5 ? 'Stock Bajo' : 'En Stock');
          return lbl === estado;
        });
      }
      wrap.innerHTML = renderTabla(lista);
      bindRestock();
    })
    .catch(err => {
      console.error('Error buscando:', err);
      wrap.innerHTML = '<div class="empty-state"><div class="es-icon"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></div><p>Error al cargar productos</p></div>';
    });
}

function renderTabla(lista) {
  if (!lista.length) return '<div class="empty-state"><div class="es-icon"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></div><p>No se encontraron productos</p></div>';
  const bmap = { 'Sin Stock':'badge-red','Stock Bajo':'badge-orange','En Stock':'badge-green' };
  const rows = lista.map(p => {
    const s = parseInt(p.stock_actual), m = parseInt(p.stock_minimo);
    // Stock Bajo cuando stock_actual <= 5
    const lbl = s === 0 ? 'Sin Stock' : (s <= 5 ? 'Stock Bajo' : 'En Stock');
    const pct = m > 0 ? Math.min(100, Math.round(s/m*100)) : 100;
    const pb  = pct === 0 ? 'pb-red' : (pct < 100 ? 'pb-orange' : 'pb-green');
    return `<tr>
      <td>
        <div style="font-weight:600;font-size:13px">${p.nombre}</div>
        <div style="font-size:11px;color:var(--text4)">${p.categoria}</div>
      </td>
      <td><code style="font-size:11px;background:var(--surface2);padding:2px 7px;border-radius:6px">${p.sku}</code></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;min-width:110px">
          <span style="font-weight:700;min-width:26px;font-size:13px">${s}</span>
          <div class="progress-wrap" style="flex:1"><div class="progress-bar ${pb}" style="width:${pct}%"></div></div>
        </div>
      </td>
      <td><span class="badge ${bmap[lbl]}">${lbl}</span></td>
      <td style="font-weight:700">S/ ${parseFloat(p.precio_unitario).toFixed(2)}</td>
      <td>
        <button class="btn btn-ghost btn-sm restock-btn" data-id="${p.id}" data-nombre="${p.nombre}">
          ↑ Reabastecer
        </button>
      </td>
    </tr>`;
  }).join('');
  return `<table class="tbl">
    <thead><tr><th>Producto</th><th>SKU</th><th>Stock</th><th>Estado</th><th>Precio</th><th>Acción</th></tr></thead>
    <tbody>${rows}</tbody>
  </table>`;
}

function bindRestock() {
  document.querySelectorAll('.restock-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      restockId = this.dataset.id;
      document.getElementById('restock-nombre').textContent = this.dataset.nombre;
      document.getElementById('restock-cantidad').value = 50;
      openModal('modal-restock');
    });
  });
}

function confirmarRestock() {
  const cantidad = parseInt(document.getElementById('restock-cantidad').value);
  if (!restockId || cantidad < 1) { toast('Cantidad inválida','error'); return; }
  const btn = document.getElementById('btn-restock-ok');
  btn.innerHTML = '<span class="spinner"></span>';
  btn.disabled = true;
  const fd = new FormData();
  fd.append('id', restockId);
  fd.append('cantidad', cantidad);
  ajax('r=productos/restock', { method:'POST', body:fd })
    .then(d => {
      if (d.ok) {
        toast(`${d.nombre}: stock actualizado a ${d.stock}`);
        closeModal('modal-restock');
        // Recargar la tabla y actualizar la página completa
        setTimeout(() => window.location.reload(), 800);
      } else {
        toast(d.error || 'Error','error');
        btn.innerHTML = 'Confirmar'; 
        btn.disabled = false;
      }
    })
    .catch(err => {
      console.error('Error restock:', err);
      toast('Error de conexión','error');
      btn.innerHTML = 'Confirmar'; 
      btn.disabled = false;
    });
}

function crearProducto() {
  const btn = document.getElementById('btn-prod-ok');
  const err = document.getElementById('prod-error');
  err.style.display = 'none';
  btn.innerHTML = '<span class="spinner"></span>'; btn.disabled = true;
  const fd = new FormData(document.getElementById('form-producto'));
  ajax('r=productos/create', { method:'POST', body:fd }).then(d => {
    if (d.ok) {
      toast('Producto creado correctamente');
      closeModal('modal-producto');
      document.getElementById('form-producto').reset();
      buscar('', filtroActivo);
    } else {
      err.textContent = d.error || 'Error al crear'; err.style.display = 'flex';
    }
    btn.innerHTML = 'Guardar producto'; btn.disabled = false;
  });
}

function crearCliente() {
  const btn = document.getElementById('btn-cli-ok');
  const err = document.getElementById('cli-error');
  err.style.display = 'none';
  btn.innerHTML = '<span class="spinner"></span>'; btn.disabled = true;
  const fd = new FormData(document.getElementById('form-cliente'));
  ajax('r=productos/create-cliente', { method:'POST', body:fd }).then(d => {
    if (d.ok) {
      toast(`Cliente "${d.nombre}" creado`);
      closeModal('modal-cliente');
      document.getElementById('form-cliente').reset();
    } else {
      err.textContent = d.error || 'Error al crear'; err.style.display = 'flex';
    }
    btn.innerHTML = 'Guardar cliente'; btn.disabled = false;
  });
}

bindRestock();
</script>
