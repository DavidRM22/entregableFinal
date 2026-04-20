<?php $pageTitle = 'Facturas'; ?>

<div class="page-header">
  <div><h1>Facturas</h1><p style="color:var(--text4)">Comprobantes de pago electrónicos</p></div>
  <div id="factura-actions" style="display:none;gap:8px">
    <button class="btn btn-ghost btn-sm" onclick="printDoc()">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:4px"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
      Imprimir
    </button>
    <button class="btn btn-primary btn-sm" onclick="exportPDF()">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:4px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
      Descargar PDF
    </button>
  </div>
</div>

<div class="grid-1-2">

  <!-- LISTA PEDIDOS -->
  <div class="card" style="max-height:82vh;overflow-y:auto">
    <div class="card-header">
      <h2>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        Pedidos
      </h2>
    </div>
    <div style="padding:8px">
      <?php foreach ($pedidos as $p):
        $bmap = ['Entregado'=>'badge-green','Enviado'=>'badge-blue','Procesando'=>'badge-orange','Cancelado'=>'badge-red'];
        $bc   = $bmap[$p['estado']] ?? 'badge-gray';
        $act  = (int)$p['id'] === (int)$pedidoSeleccionado;
      ?>
      <div onclick="loadFactura(<?= (int)$p['id'] ?>)"
           id="pi-<?= (int)$p['id'] ?>"
           style="padding:12px 14px;border-radius:10px;cursor:pointer;margin-bottom:4px;
                  border:1.5px solid <?= $act ? 'var(--blue)' : 'transparent' ?>;
                  background:<?= $act ? 'var(--blue-light)' : 'transparent' ?>;
                  transition:all .15s">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($p['cliente_nombre']) ?></div>
          <span class="badge <?= $bc ?>" style="font-size:10px"><?= htmlspecialchars($p['estado']) ?></span>
        </div>
        <div style="font-size:11px;color:var(--text4);margin-top:3px">
          <?= htmlspecialchars($p['numero_pedido']) ?> · S/ <?= number_format((float)$p['total_pagar'],2) ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- PANEL FACTURA -->
  <div id="factura-panel">
    <?php if ($pedidoActual): ?>
      <?php include __DIR__ . '/partials/preview.php'; ?>
    <?php else: ?>
      <div class="card"><div class="empty-state"><div class="es-icon">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
      </div><p>Selecciona un pedido</p></div></div>
    <?php endif; ?>
  </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
let curPedidoId = <?= (int)$pedidoSeleccionado ?>;

function loadFactura(id) {
  document.querySelectorAll('[id^="pi-"]').forEach(el => {
    el.style.border = '1.5px solid transparent';
    el.style.background = 'transparent';
  });
  const el = document.getElementById('pi-' + id);
  if (el) { el.style.border = '1.5px solid var(--blue)'; el.style.background = 'var(--blue-light)'; }
  curPedidoId = id;
  const panel = document.getElementById('factura-panel');
  const actions = document.getElementById('factura-actions');
  actions.style.display = 'none';
  panel.innerHTML = '<div class="card"><div style="padding:60px;text-align:center"><div class="spinner spinner-blue" style="margin:0 auto;width:28px;height:28px;border-width:3px"></div></div></div>';
  ajax('r=facturas/get&pedido_id=' + id)
    .then(d => {
      panel.innerHTML = buildPanel(d.pedido, d.factura);
      // Mostrar botones solo si hay factura generada
      if (d.factura) {
        actions.style.display = 'flex';
      }
    })
    .catch(err => {
      console.error('Error loading factura:', err);
      panel.innerHTML = '<div class="card"><div class="empty-state"><div class="es-icon"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></div><p>Error al cargar</p></div></div>';
    });
}

function buildPanel(p, f) {
  if (!p) return '<div class="card"><div class="empty-state"><div class="es-icon"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></div><p>Pedido no encontrado</p></div></div>';

  // Si ya tiene comprobante → mostrar preview con acciones
  if (f) return buildPreview(p, f);

  // Sin comprobante → mostrar selector de tipo
  return `<div class="card">
    <div class="card-header">
      <h2>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
        Generar comprobante
      </h2>
    </div>
    <div class="card-body">
      <p style="font-size:13px;color:var(--text3);margin-bottom:20px">
        Selecciona el tipo de comprobante para el pedido <strong>${p.numero_pedido}</strong> de <strong>${p.cliente_nombre}</strong>
      </p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px">
        <div onclick="selectTipo('boleta',this)" id="tipo-boleta"
             style="border:2px solid var(--border);border-radius:12px;padding:20px;cursor:pointer;text-align:center;transition:all .15s">
          <div style="font-size:32px;margin-bottom:8px">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
          </div>
          <div style="font-weight:700;font-size:14px">Boleta de Venta</div>
          <div style="font-size:11px;color:var(--text4);margin-top:4px">Para personas naturales · B001</div>
        </div>
        <div onclick="selectTipo('factura',this)" id="tipo-factura"
             style="border:2px solid var(--border);border-radius:12px;padding:20px;cursor:pointer;text-align:center;transition:all .15s">
          <div style="font-size:32px;margin-bottom:8px">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
          </div>
          <div style="font-weight:700;font-size:14px">Factura</div>
          <div style="font-size:11px;color:var(--text4);margin-top:4px">Para empresas con RUC · F001</div>
        </div>
      </div>
      <div style="background:var(--surface2);border-radius:10px;padding:14px;margin-bottom:20px;font-size:13px">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <span style="color:var(--text4)">Subtotal neto</span><span>S/ ${parseFloat(p.total_neto).toFixed(2)}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <span style="color:var(--text4)">IGV (18%)</span><span>S/ ${parseFloat(p.total_impuestos).toFixed(2)}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-weight:800;font-size:15px;color:var(--blue)">
          <span>Total</span><span>S/ ${parseFloat(p.total_pagar).toFixed(2)}</span>
        </div>
      </div>
      <button class="btn btn-primary" id="btn-generar" onclick="generarComprobante(${p.id})" disabled style="width:100%">
        Selecciona un tipo para continuar
      </button>
    </div>
  </div>`;
}

let tipoSeleccionado = null;
function selectTipo(tipo, el) {
  tipoSeleccionado = tipo;
  document.querySelectorAll('#tipo-boleta,#tipo-factura').forEach(e => {
    e.style.border = '2px solid var(--border)';
    e.style.background = 'transparent';
  });
  el.style.border = '2px solid var(--blue)';
  el.style.background = 'var(--blue-light)';
  const btn = document.getElementById('btn-generar');
  btn.disabled = false;
  btn.textContent = `Generar ${tipo === 'boleta' ? 'Boleta de Venta' : 'Factura'}`;
}

function generarComprobante(pedidoId) {
  if (!tipoSeleccionado) { 
    toast('Selecciona un tipo de comprobante','error'); 
    return; 
  }
  
  console.log('=== GENERANDO COMPROBANTE ===');
  console.log('Pedido ID:', pedidoId);
  console.log('Tipo:', tipoSeleccionado);
  
  const btn = document.getElementById('btn-generar');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<span class="spinner"></span> Generando...'; 
  btn.disabled = true;
  
  const fd = new FormData();
  fd.append('pedido_id', pedidoId);
  fd.append('tipo', tipoSeleccionado);
  
  console.log('FormData entries:');
  for (let pair of fd.entries()) {
    console.log(pair[0] + ': ' + pair[1]);
  }
  
  const url = 'r=facturas/generate';
  console.log('URL:', url);
  console.log('Calling ajax...');
  
  ajax(url, { method:'POST', body:fd })
    .then(d => {
      console.log('=== RESPUESTA RECIBIDA ===');
      console.log('Data:', d);
      if (d.ok) {
        const tipoNombre = tipoSeleccionado === 'boleta' ? 'Boleta' : 'Factura';
        toast(`${tipoNombre} generada: ${d.factura.serie_correlativo}`);
        console.log('Recargando factura en 500ms...');
        setTimeout(() => {
          console.log('Llamando loadFactura...');
          loadFactura(pedidoId);
          // Mostrar botones de acción
          document.getElementById('factura-actions').style.display = 'flex';
        }, 500);
      } else {
        console.error('Error en respuesta:', d.error);
        toast(d.error || 'Error al generar','error');
        btn.innerHTML = originalText;
        btn.disabled = false;
      }
    })
    .catch(err => {
      console.error('=== ERROR EN CATCH ===');
      console.error('Error:', err);
      console.error('Error message:', err.message);
      console.error('Error stack:', err.stack);
      toast('Error: ' + err.message, 'error');
      btn.innerHTML = originalText;
      btn.disabled = false;
    });
}

function buildPreview(p, f) {
  const esBoleta = f.tipo_comprobante === 'boleta';
  const tipoLabel = esBoleta ? 'BOLETA DE VENTA' : 'FACTURA ELECTRÓNICA';
  const tipoColor = esBoleta ? '#FF9500' : '#0071E3';

  const detalles = (p.detalles || []).map(d => `
    <tr>
      <td style="padding:12px 0;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7">${d.producto_nombre}</td>
      <td style="padding:12px 0;text-align:center;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7">${d.cantidad}</td>
      <td style="padding:12px 0;text-align:right;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7">S/ ${parseFloat(d.precio_unitario_venta).toFixed(2)}</td>
      <td style="padding:12px 0;text-align:right;font-size:13px;font-weight:600;color:#1d1d1f;border-bottom:1px solid #f5f5f7">S/ ${parseFloat(d.subtotal).toFixed(2)}</td>
    </tr>`).join('');

  if (esBoleta) {
    // DISEÑO BOLETA - Estilo minimalista Apple
    return `<div class="card" id="invoice-card" style="max-width:380px;margin:0 auto">
      <!-- CUERPO BOLETA -->
      <div id="invoice-body" style="background:#fff;padding:40px 32px;font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Segoe UI',sans-serif">
        <!-- LOGO -->
        <div style="text-align:center;margin-bottom:32px">
          <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:16px">
            <img src="${BASE}/gbliy.jpg" alt="Solteros FC" style="width:48px;height:48px;border-radius:8px;object-fit:cover">
            <span style="font-size:24px;font-weight:700;color:#1d1d1f;letter-spacing:-0.5px">Solteros FC</span>
          </div>
          <div style="font-size:11px;color:#86868b;margin-bottom:20px">RUC: 20512345678</div>
          <div style="background:${tipoColor};color:#fff;padding:8px 20px;border-radius:8px;font-size:13px;font-weight:700;letter-spacing:0.5px;display:inline-block">${tipoLabel}</div>
        </div>

        <!-- NÚMERO Y FECHA -->
        <div style="text-align:center;margin-bottom:28px">
          <div style="font-size:28px;font-weight:800;color:#1d1d1f;letter-spacing:-1px;margin-bottom:6px">${f.serie_correlativo}</div>
          <div style="font-size:13px;color:#86868b">${(f.fecha_emision || '').substring(0,10)}</div>
        </div>

        <!-- DATOS CLIENTE -->
        <div style="background:#f5f5f7;border-radius:12px;padding:16px;margin-bottom:24px">
          <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Cliente</div>
          <div style="font-weight:600;font-size:15px;color:#1d1d1f;margin-bottom:4px">${p.cliente_nombre}</div>
          <div style="font-size:12px;color:#86868b">Pedido: ${p.numero_pedido}</div>
        </div>

        <!-- TABLA PRODUCTOS -->
        <table style="width:100%;border-collapse:collapse;margin-bottom:24px">
          <thead>
            <tr style="border-bottom:2px solid #1d1d1f">
              <th style="padding:10px 0;text-align:left;font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">Descripción</th>
              <th style="padding:10px 0;text-align:center;font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">Cant.</th>
              <th style="padding:10px 0;text-align:right;font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">P.Unit</th>
              <th style="padding:10px 0;text-align:right;font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">Total</th>
            </tr>
          </thead>
          <tbody>${detalles}</tbody>
        </table>

        <!-- TOTALES -->
        <div style="border-top:2px solid #f5f5f7;padding-top:20px;margin-bottom:28px">
          <div style="display:flex;justify-content:space-between;margin-bottom:8px">
            <span style="font-size:13px;color:#86868b">Subtotal</span>
            <span style="font-size:13px;color:#1d1d1f;font-weight:500">S/ ${parseFloat(p.total_neto).toFixed(2)}</span>
          </div>
          <div style="display:flex;justify-content:space-between;margin-bottom:16px">
            <span style="font-size:13px;color:#86868b">IGV (18%)</span>
            <span style="font-size:13px;color:#1d1d1f;font-weight:500">S/ ${parseFloat(p.total_impuestos).toFixed(2)}</span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;background:#f5f5f7;border-radius:12px;padding:16px">
            <span style="font-size:14px;font-weight:700;color:#1d1d1f">Total a pagar</span>
            <span style="font-size:32px;font-weight:800;color:${tipoColor};letter-spacing:-1px">S/ ${parseFloat(p.total_pagar).toFixed(2)}</span>
          </div>
        </div>

        <!-- QR CODE -->
        <div style="text-align:center;margin-bottom:24px">
          <div style="width:100px;height:100px;background:#f5f5f7;border-radius:12px;margin:0 auto;display:flex;align-items:center;justify-content:center">
            <svg width="80" height="80" viewBox="0 0 100 100" fill="#1d1d1f">
              <rect x="0" y="0" width="20" height="20"/><rect x="30" y="0" width="10" height="10"/><rect x="50" y="0" width="20" height="20"/><rect x="80" y="0" width="20" height="20"/>
              <rect x="0" y="10" width="10" height="10"/><rect x="40" y="10" width="10" height="10"/><rect x="60" y="10" width="10" height="10"/><rect x="80" y="10" width="10" height="10"/>
              <rect x="0" y="30" width="10" height="10"/><rect x="20" y="30" width="20" height="20"/><rect x="50" y="30" width="10" height="10"/><rect x="70" y="30" width="10" height="10"/><rect x="90" y="30" width="10" height="10"/>
              <rect x="0" y="50" width="20" height="20"/><rect x="30" y="50" width="10" height="10"/><rect x="50" y="50" width="20" height="20"/><rect x="80" y="50" width="20" height="20"/>
              <rect x="10" y="60" width="10" height="10"/><rect x="40" y="60" width="10" height="10"/><rect x="60" y="60" width="10" height="10"/><rect x="90" y="60" width="10" height="10"/>
              <rect x="0" y="80" width="20" height="20"/><rect x="30" y="80" width="10" height="10"/><rect x="50" y="80" width="10" height="10"/><rect x="70" y="80" width="30" height="20"/>
            </svg>
          </div>
        </div>

        <!-- FOOTER -->
        <div style="text-align:center;padding-top:20px;border-top:1px solid #f5f5f7">
          <div style="font-size:15px;font-weight:600;color:#1d1d1f;margin-bottom:8px">Gracias por su preferencia</div>
          <div style="font-size:11px;color:#86868b;line-height:1.6">
            Solteros FC Perú S.A.C.<br>
            Av. Javier Prado Este 4200, Santiago de Surco, Lima<br>
            Teléfono: (01) 555-0100 | ventas@solterosfc.pe
          </div>
        </div>
      </div>
    </div>`;
  } else {
    // DISEÑO FACTURA - Estilo corporativo premium Apple
    return `<div class="card" id="invoice-card">
      <!-- CUERPO FACTURA -->
      <div id="invoice-body" style="background:#fff;padding:48px;font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Segoe UI',sans-serif">
        <!-- HEADER -->
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:48px;padding-bottom:24px;border-bottom:2px solid #f5f5f7">
          <div>
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
              <img src="${BASE}/gbliy.jpg" alt="Solteros FC" style="width:56px;height:56px;border-radius:8px;object-fit:cover">
              <span style="font-size:28px;font-weight:800;color:#1d1d1f;letter-spacing:-1px">Solteros FC</span>
            </div>
            <div style="font-size:13px;color:#86868b;line-height:1.8">
              <strong style="color:#1d1d1f">Solteros FC Perú S.A.C.</strong><br>
              RUC: 20512345678<br>
              Av. Javier Prado Este 4200<br>
              Santiago de Surco, Lima 15023<br>
              Tel: (01) 555-0100
            </div>
          </div>
          <div style="text-align:right">
            <div style="background:${tipoColor};color:#fff;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:700;letter-spacing:0.5px;margin-bottom:16px;display:inline-block">${tipoLabel}</div>
            <div style="font-size:32px;font-weight:800;color:#1d1d1f;letter-spacing:-1px;margin-bottom:8px">${f.serie_correlativo}</div>
            <div style="font-size:13px;color:#86868b">Fecha: ${(f.fecha_emision || '').substring(0,10)}</div>
            <div style="font-size:13px;color:#86868b">Estado: <span style="color:#34C759;font-weight:600">● ${f.estado_sunat}</span></div>
          </div>
        </div>

        <!-- DATOS CLIENTE Y PEDIDO -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px">
          <div style="background:#f5f5f7;border-radius:12px;padding:20px">
            <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px">Facturar a</div>
            <div style="font-weight:700;font-size:16px;color:#1d1d1f;margin-bottom:6px">${p.cliente_nombre}</div>
            <div style="font-size:13px;color:#86868b;line-height:1.6">
              RUC/DNI: Por definir<br>
              Dirección: Lima, Perú
            </div>
          </div>
          <div style="background:#f5f5f7;border-radius:12px;padding:20px">
            <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px">Detalles del pedido</div>
            <div style="font-size:13px;color:#1d1d1f;line-height:1.8">
              <strong>Número:</strong> ${p.numero_pedido}<br>
              <strong>Fecha:</strong> ${(p.fecha_pedido||'').substring(0,10)}<br>
              <strong>Estado:</strong> <span style="color:#0071E3;font-weight:600">${p.estado}</span>
            </div>
          </div>
        </div>

        <!-- TABLA PRODUCTOS -->
        <table style="width:100%;border-collapse:collapse;margin-bottom:32px">
          <thead>
            <tr style="background:#f5f5f7">
              <th style="padding:14px 16px;text-align:left;font-size:11px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;border-radius:8px 0 0 8px">Descripción</th>
              <th style="padding:14px 16px;text-align:center;font-size:11px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">Cantidad</th>
              <th style="padding:14px 16px;text-align:right;font-size:11px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px">Precio Unit.</th>
              <th style="padding:14px 16px;text-align:right;font-size:11px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;border-radius:0 8px 8px 0">Total</th>
            </tr>
          </thead>
          <tbody>${detalles}</tbody>
        </table>

        <!-- TOTALES Y QR -->
        <div style="display:grid;grid-template-columns:1fr auto;gap:32px;align-items:start">
          <div>
            <div style="background:#f5f5f7;border-radius:12px;padding:20px;margin-bottom:16px">
              <div style="font-size:11px;color:#86868b;margin-bottom:12px;font-weight:600">INFORMACIÓN LEGAL</div>
              <div style="font-size:11px;color:#86868b;line-height:1.7">
                Factura electrónica autorizada mediante Resolución de Superintendencia N° 097-2012/SUNAT.<br>
                Representación impresa de la factura electrónica.<br>
                Consulte su comprobante en: www.solterosfc.pe/consulta
              </div>
            </div>
            <div style="font-size:10px;color:#86868b;font-family:monospace;background:#f5f5f7;padding:12px;border-radius:8px">
              Hash: 7f8a9b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a
            </div>
          </div>
          <div>
            <div style="min-width:280px;background:#f5f5f7;border-radius:12px;padding:20px">
              <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                <span style="font-size:13px;color:#86868b">Subtotal</span>
                <span style="font-size:13px;color:#1d1d1f;font-weight:600">S/ ${parseFloat(p.total_neto).toFixed(2)}</span>
              </div>
              <div style="display:flex;justify-content:space-between;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #d2d2d7">
                <span style="font-size:13px;color:#86868b">IGV (18%)</span>
                <span style="font-size:13px;color:#1d1d1f;font-weight:600">S/ ${parseFloat(p.total_impuestos).toFixed(2)}</span>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:15px;font-weight:700;color:#1d1d1f">Total a pagar</span>
                <span style="font-size:36px;font-weight:800;color:${tipoColor};letter-spacing:-1.5px">S/ ${parseFloat(p.total_pagar).toFixed(2)}</span>
              </div>
            </div>
            <div style="margin-top:20px;text-align:center">
              <div style="width:140px;height:140px;background:#f5f5f7;border-radius:12px;margin:0 auto;display:flex;align-items:center;justify-content:center">
                <svg width="120" height="120" viewBox="0 0 100 100" fill="#1d1d1f">
                  <rect x="0" y="0" width="20" height="20"/><rect x="30" y="0" width="10" height="10"/><rect x="50" y="0" width="20" height="20"/><rect x="80" y="0" width="20" height="20"/>
                  <rect x="0" y="10" width="10" height="10"/><rect x="40" y="10" width="10" height="10"/><rect x="60" y="10" width="10" height="10"/><rect x="80" y="10" width="10" height="10"/>
                  <rect x="0" y="30" width="10" height="10"/><rect x="20" y="30" width="20" height="20"/><rect x="50" y="30" width="10" height="10"/><rect x="70" y="30" width="10" height="10"/><rect x="90" y="30" width="10" height="10"/>
                  <rect x="0" y="50" width="20" height="20"/><rect x="30" y="50" width="10" height="10"/><rect x="50" y="50" width="20" height="20"/><rect x="80" y="50" width="20" height="20"/>
                  <rect x="10" y="60" width="10" height="10"/><rect x="40" y="60" width="10" height="10"/><rect x="60" y="60" width="10" height="10"/><rect x="90" y="60" width="10" height="10"/>
                  <rect x="0" y="80" width="20" height="20"/><rect x="30" y="80" width="10" height="10"/><rect x="50" y="80" width="10" height="10"/><rect x="70" y="80" width="30" height="20"/>
                </svg>
              </div>
              <div style="font-size:10px;color:#86868b;margin-top:8px">Código QR</div>
            </div>
          </div>
        </div>

        <!-- FOOTER -->
        <div style="margin-top:48px;padding-top:24px;border-top:2px solid #f5f5f7;text-align:center">
          <div style="font-size:13px;color:#86868b">
            Este documento es una representación impresa de la factura electrónica generada en el sistema de Solteros FC.<br>
            Para consultas: ventas@solterosfc.pe | Tel: (01) 555-0100
          </div>
        </div>
      </div>
    </div>`;
  }
}

function printDoc() {
  const body = document.getElementById('invoice-body');
  if (!body) { toast('No hay comprobante para imprimir','error'); return; }
  
  const win = window.open('', '_blank');
  win.document.write(`<!doctype html><html><head><meta charset="utf-8"><title>Comprobante</title>
    <style>
      @media print {
        body { margin: 0; padding: 0; }
        @page { margin: 0; }
      }
      body {
        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Segoe UI', sans-serif;
        margin: 0;
        padding: 20px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      table { width: 100%; border-collapse: collapse; }
      th, td { padding: 10px; }
    </style>
  </head><body>${body.innerHTML}</body></html>`);
  win.document.close();
  setTimeout(() => { win.print(); }, 500);
}

function exportPDF() {
  const body = document.getElementById('invoice-body');
  if (!body) { toast('No hay comprobante para exportar','error'); return; }
  
  console.log('=== EXPORTANDO PDF ===');
  console.log('Body HTML:', body.innerHTML.substring(0, 500));
  
  // Buscar TODOS los elementos con tamaño de fuente grande
  const allElements = body.querySelectorAll('*');
  let serie = 'Comprobante';
  
  // Buscar la serie en todos los elementos
  allElements.forEach(el => {
    const text = el.textContent?.trim();
    if (text && (text.startsWith('B001-') || text.startsWith('F001-'))) {
      serie = text;
      console.log('Serie encontrada:', serie);
    }
  });
  
  console.log('Serie final:', serie);
  
  const esBoleta = serie.startsWith('B');
  const tipoColor = esBoleta ? [255, 149, 0] : [0, 113, 227];
  const tipoLabel = esBoleta ? 'BOLETA DE VENTA' : 'FACTURA ELECTRÓNICA';
  
  // Extraer cliente
  const clienteEl = body.querySelector('[style*="font-weight:600;font-size:15px"]') || body.querySelector('[style*="font-weight:700;font-size:16px"]');
  const cliente = clienteEl?.textContent?.trim() || 'Cliente';
  console.log('Cliente:', cliente);
  
  // Extraer fecha
  let fecha = new Date().toLocaleDateString('es-PE');
  const fechaTexts = body.querySelectorAll('[style*="color:#86868b"]');
  fechaTexts.forEach(el => {
    const text = el.textContent?.trim();
    if (text && text.match(/\d{4}-\d{2}-\d{2}/)) {
      fecha = text;
      console.log('Fecha encontrada:', fecha);
    }
  });
  
  // Extraer productos de la tabla
  const rows = [];
  body.querySelectorAll('tbody tr').forEach(tr => {
    const cells = tr.querySelectorAll('td');
    if (cells.length >= 4) {
      rows.push([
        cells[0].textContent.trim(),
        cells[1].textContent.trim(),
        cells[2].textContent.trim(),
        cells[3].textContent.trim()
      ]);
    }
  });
  console.log('Productos:', rows.length);
  
  // Extraer totales
  let subtotal = 'S/ 0.00', igv = 'S/ 0.00', total = 'S/ 0.00';
  const totalesDiv = body.querySelectorAll('[style*="display:flex;justify-content:space-between"]');
  
  totalesDiv.forEach(div => {
    const text = div.textContent;
    if (text.includes('Subtotal')) {
      const spans = div.querySelectorAll('span');
      if (spans.length >= 2) subtotal = spans[1].textContent.trim();
    } else if (text.includes('IGV')) {
      const spans = div.querySelectorAll('span');
      if (spans.length >= 2) igv = spans[1].textContent.trim();
    } else if (text.includes('Total a pagar')) {
      const spans = div.querySelectorAll('span');
      if (spans.length >= 2) total = spans[1].textContent.trim();
    }
  });
  
  console.log('Totales - Subtotal:', subtotal, 'IGV:', igv, 'Total:', total);
  
  // Crear PDF
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ unit: 'mm', format: 'a4' });
  
  // Cargar logo
  const logoImg = new Image();
  logoImg.src = BASE + '/gbliy.jpg';
  
  const generarPDF = () => {
    // HEADER
    doc.setFillColor(245, 245, 247);
    doc.rect(0, 0, 210, 50, 'F');
    
    // Logo (si está cargado)
    if (logoImg.complete && logoImg.naturalHeight !== 0) {
      doc.addImage(logoImg, 'JPEG', 14, 10, 12, 12);
      doc.setTextColor(29, 29, 31);
      doc.setFontSize(22);
      doc.setFont('helvetica', 'bold');
      doc.text('Solteros FC', 28, 18);
      doc.setFontSize(8);
      doc.setFont('helvetica', 'normal');
      doc.setTextColor(134, 134, 139);
      doc.text('RUC: 20512345678', 28, 23);
    } else {
      doc.setTextColor(29, 29, 31);
      doc.setFontSize(24);
      doc.setFont('helvetica', 'bold');
      doc.text('Solteros FC', 14, 18);
      doc.setFontSize(8);
      doc.setFont('helvetica', 'normal');
      doc.setTextColor(134, 134, 139);
      doc.text('RUC: 20512345678', 14, 25);
    }
    
    doc.text('Av. Javier Prado Este 4200, Santiago de Surco, Lima', 14, 30);
    doc.text('Tel: (01) 555-0100 | ventas@solterosfc.pe', 14, 35);
    
    // Badge tipo comprobante
    doc.setFillColor(...tipoColor);
    doc.roundedRect(135, 10, 61, 11, 3, 3, 'F');
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(9);
    doc.setFont('helvetica', 'bold');
    doc.text(tipoLabel, 165.5, 16.5, { align: 'center' });
    
    // SERIE - GRANDE Y VISIBLE
    doc.setTextColor(29, 29, 31);
    doc.setFontSize(18);
    doc.setFont('helvetica', 'bold');
    console.log('Escribiendo serie en PDF:', serie);
    doc.text(serie, 165.5, 28, { align: 'center' });
    
    // Fecha
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.setTextColor(134, 134, 139);
    doc.text(fecha, 165.5, 38, { align: 'center' });
    
    // DATOS CLIENTE
    doc.setFillColor(245, 245, 247);
    doc.roundedRect(14, 56, 182, 18, 3, 3, 'F');
    
    doc.setTextColor(134, 134, 139);
    doc.setFontSize(7);
    doc.setFont('helvetica', 'bold');
    doc.text('CLIENTE', 18, 61);
    
    doc.setTextColor(29, 29, 31);
    doc.setFontSize(11);
    doc.setFont('helvetica', 'bold');
    doc.text(cliente, 18, 67);
    
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.setTextColor(134, 134, 139);
    doc.text('Lima, Perú', 18, 71);
    
    // TABLA DE PRODUCTOS
    doc.autoTable({
      startY: 80,
      head: [['Descripción', 'Cant.', 'P. Unit.', 'Total']],
      body: rows,
      headStyles: {
        fillColor: tipoColor,
        textColor: [255, 255, 255],
        fontSize: 9,
        fontStyle: 'bold',
        halign: 'left'
      },
      bodyStyles: {
        fontSize: 9,
        textColor: [29, 29, 31]
      },
      columnStyles: {
        0: { cellWidth: 90 },
        1: { halign: 'center', cellWidth: 25 },
        2: { halign: 'right', cellWidth: 35 },
        3: { halign: 'right', cellWidth: 35 }
      },
      alternateRowStyles: { fillColor: [250, 250, 250] },
      margin: { left: 14, right: 14 },
      theme: 'grid',
      styles: {
        lineColor: [242, 242, 247],
        lineWidth: 0.5
      }
    });
    
    // TOTALES
    const finalY = doc.lastAutoTable.finalY + 10;
    
    doc.setFillColor(245, 245, 247);
    doc.roundedRect(130, finalY, 66, 38, 3, 3, 'F');
    
    doc.setTextColor(134, 134, 139);
    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    doc.text('Subtotal', 135, finalY + 8);
    doc.text(subtotal, 191, finalY + 8, { align: 'right' });
    
    doc.text('IGV (18%)', 135, finalY + 15);
    doc.text(igv, 191, finalY + 15, { align: 'right' });
    
    // Línea separadora
    doc.setDrawColor(210, 210, 215);
    doc.setLineWidth(0.5);
    doc.line(135, finalY + 20, 191, finalY + 20);
    
    doc.setTextColor(29, 29, 31);
    doc.setFontSize(10);
    doc.setFont('helvetica', 'bold');
    doc.text('Total a pagar', 135, finalY + 27);
    
    doc.setTextColor(...tipoColor);
    doc.setFontSize(16);
    doc.setFont('helvetica', 'bold');
    doc.text(total, 191, finalY + 27, { align: 'right' });
    
    // FOOTER
    doc.setTextColor(134, 134, 139);
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('Gracias por su preferencia', 105, 275, { align: 'center' });
    doc.text('Representación impresa del comprobante electrónico · Solteros FC Perú S.A.C.', 105, 280, { align: 'center' });
    
    // Guardar
    const filename = serie.replace(/\//g, '-') + '.pdf';
    console.log('Guardando PDF como:', filename);
    doc.save(filename);
    toast('PDF descargado: ' + filename);
  };
  
  // Esperar a que cargue el logo o generar sin él
  if (logoImg.complete) {
    generarPDF();
  } else {
    logoImg.onload = generarPDF;
    logoImg.onerror = generarPDF;
    setTimeout(generarPDF, 1000); // Timeout de seguridad
  }
}
</script>
