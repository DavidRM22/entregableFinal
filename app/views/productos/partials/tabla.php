<table class="tbl">
  <thead>
    <tr><th>Producto</th><th>SKU</th><th>Stock</th><th>Estado</th><th>Precio</th><th>Acción</th></tr>
  </thead>
  <tbody>
  <?php foreach ($productos as $p):
    $s   = (int)$p['stock_actual'];
    $m   = (int)$p['stock_minimo'];
    // Stock Bajo cuando stock_actual <= 5
    $lbl = $s === 0 ? 'Sin Stock' : ($s <= 5 ? 'Stock Bajo' : 'En Stock');
    $bc  = ['Sin Stock'=>'badge-red','Stock Bajo'=>'badge-orange','En Stock'=>'badge-green'][$lbl];
    $pct = $m > 0 ? min(100, round($s/$m*100)) : 100;
    $pb  = $pct === 0 ? 'pb-red' : ($pct < 100 ? 'pb-orange' : 'pb-green');
  ?>
    <tr>
      <td>
        <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($p['nombre']) ?></div>
        <div style="font-size:11px;color:var(--text4)"><?= htmlspecialchars($p['categoria']) ?></div>
      </td>
      <td><code style="font-size:11px;background:var(--surface2);padding:2px 7px;border-radius:6px"><?= htmlspecialchars($p['sku']) ?></code></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;min-width:110px">
          <span style="font-weight:700;min-width:26px;font-size:13px"><?= $s ?></span>
          <div class="progress-wrap" style="flex:1"><div class="progress-bar <?= $pb ?>" style="width:<?= $pct ?>%"></div></div>
        </div>
      </td>
      <td><span class="badge <?= $bc ?>"><?= $lbl ?></span></td>
      <td style="font-weight:700">S/ <?= number_format((float)$p['precio_unitario'],2) ?></td>
      <td>
        <button class="btn btn-ghost btn-sm restock-btn"
                data-id="<?= (int)$p['id'] ?>"
                data-nombre="<?= htmlspecialchars($p['nombre'],ENT_QUOTES) ?>">
          ↑ Reabastecer
        </button>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
