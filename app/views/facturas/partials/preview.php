<?php
$p = $pedidoActual;
$f = $facturaActual;
$esBoleta = $f && ($f['tipo_comprobante'] ?? 'factura') === 'boleta';
$tipoColor = $esBoleta ? '#FF9500' : '#0071E3';
$tipoLabel = $esBoleta ? 'BOLETA DE VENTA' : 'FACTURA ELECTRÓNICA';
?>

<?php if (!$f): ?>
<!-- Sin comprobante: selector -->
<div class="card">
  <div class="card-header">
    <h2>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
      Generar comprobante
    </h2>
  </div>
  <div class="card-body">
    <p style="font-size:13px;color:var(--text3);margin-bottom:20px">
      Selecciona el tipo de comprobante para el pedido <strong><?= htmlspecialchars($p['numero_pedido']) ?></strong> de <strong><?= htmlspecialchars($p['cliente_nombre']) ?></strong>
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
        <span style="color:var(--text4)">Subtotal neto</span><span>S/ <?= number_format((float)$p['total_neto'],2) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;margin-bottom:6px">
        <span style="color:var(--text4)">IGV (18%)</span><span>S/ <?= number_format((float)$p['total_impuestos'],2) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;font-weight:800;font-size:15px;color:var(--blue)">
        <span>Total</span><span>S/ <?= number_format((float)$p['total_pagar'],2) ?></span>
      </div>
    </div>
    <button class="btn btn-primary" id="btn-generar" onclick="generarComprobante(<?= (int)$p['id'] ?>)" disabled style="width:100%">
      Selecciona un tipo para continuar
    </button>
  </div>
</div>

<script>
// Mostrar botones cuando hay factura al cargar
document.addEventListener('DOMContentLoaded', function() {
  const actions = document.getElementById('factura-actions');
  if (actions) actions.style.display = 'none';
});
</script>

<?php else: ?>

<?php if ($esBoleta): ?>
<!-- DISEÑO BOLETA - Estilo minimalista Apple -->
<div class="card" id="invoice-card" style="max-width:380px;margin:0 auto">
  <div id="invoice-body" style="background:#fff;padding:40px 32px;font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Segoe UI',sans-serif">
    <!-- LOGO -->
    <div style="text-align:center;margin-bottom:32px">
      <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:16px">
        <img src="<?= $config['base_url'] ?>/gbliy.jpg" alt="Solteros FC" style="width:48px;height:48px;border-radius:8px;object-fit:cover">
        <span style="font-size:24px;font-weight:700;color:#1d1d1f;letter-spacing:-0.5px">Solteros FC</span>
      </div>
      <div style="font-size:11px;color:#86868b;margin-bottom:20px">RUC: 20512345678</div>
      <div style="background:<?= $tipoColor ?>;color:#fff;padding:8px 20px;border-radius:8px;font-size:13px;font-weight:700;letter-spacing:0.5px;display:inline-block"><?= $tipoLabel ?></div>
    </div>

    <!-- NÚMERO Y FECHA -->
    <div style="text-align:center;margin-bottom:28px">
      <div style="font-size:28px;font-weight:800;color:#1d1d1f;letter-spacing:-1px;margin-bottom:6px"><?= htmlspecialchars($f['serie_correlativo']) ?></div>
      <div style="font-size:13px;color:#86868b"><?= substr($f['fecha_emision'],0,10) ?></div>
    </div>

    <!-- DATOS CLIENTE -->
    <div style="background:#f5f5f7;border-radius:12px;padding:16px;margin-bottom:24px">
      <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Cliente</div>
      <div style="font-weight:600;font-size:15px;color:#1d1d1f;margin-bottom:4px"><?= htmlspecialchars($p['cliente_nombre']) ?></div>
      <div style="font-size:12px;color:#86868b">Pedido: <?= htmlspecialchars($p['numero_pedido']) ?></div>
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
      <tbody>
      <?php foreach ($p['detalles'] as $d): ?>
        <tr>
          <td style="padding:12px 0;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7"><?= htmlspecialchars($d['producto_nombre']) ?></td>
          <td style="padding:12px 0;text-align:center;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7"><?= (int)$d['cantidad'] ?></td>
          <td style="padding:12px 0;text-align:right;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7">S/ <?= number_format((float)$d['precio_unitario_venta'],2) ?></td>
          <td style="padding:12px 0;text-align:right;font-size:13px;font-weight:600;color:#1d1d1f;border-bottom:1px solid #f5f5f7">S/ <?= number_format((float)$d['subtotal'],2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

    <!-- TOTALES -->
    <div style="border-top:2px solid #f5f5f7;padding-top:20px;margin-bottom:28px">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px">
        <span style="font-size:13px;color:#86868b">Subtotal</span>
        <span style="font-size:13px;color:#1d1d1f;font-weight:500">S/ <?= number_format((float)$p['total_neto'],2) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;margin-bottom:16px">
        <span style="font-size:13px;color:#86868b">IGV (18%)</span>
        <span style="font-size:13px;color:#1d1d1f;font-weight:500">S/ <?= number_format((float)$p['total_impuestos'],2) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;background:#f5f5f7;border-radius:12px;padding:16px">
        <span style="font-size:14px;font-weight:700;color:#1d1d1f">Total a pagar</span>
        <span style="font-size:32px;font-weight:800;color:<?= $tipoColor ?>;letter-spacing:-1px">S/ <?= number_format((float)$p['total_pagar'],2) ?></span>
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
</div>

<?php else: ?>
<!-- DISEÑO FACTURA - Estilo corporativo premium Apple -->
<div class="card" id="invoice-card">
  <div id="invoice-body" style="background:#fff;padding:48px;font-family:-apple-system,BlinkMacSystemFont,'SF Pro Display','Segoe UI',sans-serif">
    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:48px;padding-bottom:24px;border-bottom:2px solid #f5f5f7">
      <div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
          <img src="<?= $config['base_url'] ?>/gbliy.jpg" alt="Solteros FC" style="width:56px;height:56px;border-radius:8px;object-fit:cover">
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
        <div style="background:<?= $tipoColor ?>;color:#fff;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:700;letter-spacing:0.5px;margin-bottom:16px;display:inline-block"><?= $tipoLabel ?></div>
        <div style="font-size:32px;font-weight:800;color:#1d1d1f;letter-spacing:-1px;margin-bottom:8px"><?= htmlspecialchars($f['serie_correlativo']) ?></div>
        <div style="font-size:13px;color:#86868b">Fecha: <?= substr($f['fecha_emision'],0,10) ?></div>
        <div style="font-size:13px;color:#86868b">Estado: <span style="color:#34C759;font-weight:600">● <?= htmlspecialchars($f['estado_sunat']) ?></span></div>
      </div>
    </div>

    <!-- DATOS CLIENTE Y PEDIDO -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px">
      <div style="background:#f5f5f7;border-radius:12px;padding:20px">
        <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px">Facturar a</div>
        <div style="font-weight:700;font-size:16px;color:#1d1d1f;margin-bottom:6px"><?= htmlspecialchars($p['cliente_nombre']) ?></div>
        <div style="font-size:13px;color:#86868b;line-height:1.6">
          RUC/DNI: Por definir<br>
          Dirección: Lima, Perú
        </div>
      </div>
      <div style="background:#f5f5f7;border-radius:12px;padding:20px">
        <div style="font-size:10px;font-weight:700;color:#86868b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px">Detalles del pedido</div>
        <div style="font-size:13px;color:#1d1d1f;line-height:1.8">
          <strong>Número:</strong> <?= htmlspecialchars($p['numero_pedido']) ?><br>
          <strong>Fecha:</strong> <?= substr($p['fecha_pedido'],0,10) ?><br>
          <strong>Estado:</strong> <span style="color:#0071E3;font-weight:600"><?= htmlspecialchars($p['estado']) ?></span>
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
      <tbody>
      <?php foreach ($p['detalles'] as $d): ?>
        <tr>
          <td style="padding:12px 0;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7;padding-left:16px"><?= htmlspecialchars($d['producto_nombre']) ?></td>
          <td style="padding:12px 0;text-align:center;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7"><?= (int)$d['cantidad'] ?></td>
          <td style="padding:12px 0;text-align:right;font-size:13px;color:#1d1d1f;border-bottom:1px solid #f5f5f7">S/ <?= number_format((float)$d['precio_unitario_venta'],2) ?></td>
          <td style="padding:12px 0;text-align:right;font-size:13px;font-weight:600;color:#1d1d1f;border-bottom:1px solid #f5f5f7;padding-right:16px">S/ <?= number_format((float)$d['subtotal'],2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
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
            <span style="font-size:13px;color:#1d1d1f;font-weight:600">S/ <?= number_format((float)$p['total_neto'],2) ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #d2d2d7">
            <span style="font-size:13px;color:#86868b">IGV (18%)</span>
            <span style="font-size:13px;color:#1d1d1f;font-weight:600">S/ <?= number_format((float)$p['total_impuestos'],2) ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="font-size:15px;font-weight:700;color:#1d1d1f">Total a pagar</span>
            <span style="font-size:36px;font-weight:800;color:<?= $tipoColor ?>;letter-spacing:-1.5px">S/ <?= number_format((float)$p['total_pagar'],2) ?></span>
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
</div>
<?php endif; ?>

<script>
// Mostrar botones cuando hay factura al cargar
document.addEventListener('DOMContentLoaded', function() {
  const actions = document.getElementById('factura-actions');
  if (actions) actions.style.display = 'flex';
});
</script>

<?php endif; ?>
