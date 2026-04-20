<?php $pageTitle = 'Reportes'; ?>

<div class="page-header">
  <div>
    <h1>Reportes</h1>
    <p style="color:var(--text4)">Analytics de ventas e inventario • Abril 2026</p>
  </div>
  <div style="display:flex;gap:12px;align-items:center">
    <span style="font-size:11px;color:var(--text4)" id="r-last-upd"></span>
    <button class="btn btn-ghost btn-sm" onclick="refreshData()">↻ Actualizar</button>
  </div>
</div>

<style>
.chart-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06);
  margin-bottom: 16px;
}
.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.chart-title {
  font-size: 17px;
  font-weight: 600;
  color: var(--text1);
  display: flex;
  align-items: center;
  gap: 8px;
}
.chart-subtitle {
  font-size: 12px;
  color: var(--text4);
  margin-top: 2px;
}
</style>

<!-- KPI CARDS -->
<div class="stats-grid" style="margin-bottom:18px">
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--blue-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
    </div>
    <div class="stat-card__label">Ventas totales</div>
    <div class="stat-card__value" id="r-ventas">S/ <?= number_format((float)$ventasTotales,2) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--orange-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
    </div>
    <div class="stat-card__label">IGV recaudado</div>
    <div class="stat-card__value" id="r-igv">S/ <?= number_format((float)$igvTotal,2) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--green-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
    </div>
    <div class="stat-card__label">Total pedidos</div>
    <div class="stat-card__value" id="r-pedidos"><?= count($pedidos) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--purple-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--purple)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
    </div>
    <div class="stat-card__label">Ticket promedio</div>
    <div class="stat-card__value" id="r-ticket">S/ <?= count($pedidos) > 0 ? number_format($ventasTotales/count($pedidos),2) : '0.00' ?></div>
  </div>
</div>

<!-- TENDENCIA + TOP PRODUCTOS -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px">
  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0071E3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
          Tendencia de Ventas Mensual
        </div>
        <div class="chart-subtitle">Últimos 6 meses • 2026</div>
      </div>
    </div>
    <div style="height:300px"><canvas id="rChartTendencia"></canvas></div>
  </div>

  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FF9500" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
          Top 5 Productos
        </div>
        <div class="chart-subtitle">Más vendidos</div>
      </div>
    </div>
    <div style="height:300px"><canvas id="rChartTop"></canvas></div>
  </div>
</div>

<!-- VENTAS POR CATEGORÍA + NETO VS IGV -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#34C759" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
          Ventas por Categoría
        </div>
        <div class="chart-subtitle">Distribución de ingresos</div>
      </div>
    </div>
    <div style="height:300px"><canvas id="rChartCategoria"></canvas></div>
  </div>

  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0071E3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
          Neto vs IGV
        </div>
        <div class="chart-subtitle">Desglose mensual</div>
      </div>
    </div>
    <div style="height:300px"><canvas id="rChartNetoIGV"></canvas></div>
  </div>
</div>

<!-- RANKING TABLE -->
<div class="chart-card">
  <div class="chart-header">
    <div>
      <div class="chart-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#AF52DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
        Ranking de Productos
      </div>
      <div class="chart-subtitle">Desempeño por producto</div>
    </div>
  </div>
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>Producto</th><th>Categoría</th><th class="tr">Unidades</th><th>Participación</th><th class="tr">Valor estimado</th></tr></thead>
      <tbody>
      <?php
        $maxV = max(1, ...array_column($masVendidos,'vendido'));
        foreach ($masVendidos as $i => $p):
          $pct = round((int)$p['vendido']/$maxV*100);
      ?>
        <tr>
          <td><div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#0071E3,#34C759);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700"><?= $i+1 ?></div></td>
          <td style="font-weight:600"><?= htmlspecialchars($p['nombre']) ?></td>
          <td><span class="badge badge-purple"><?= htmlspecialchars($p['categoria']) ?></span></td>
          <td class="tr" style="font-weight:700"><?= (int)$p['vendido'] ?></td>
          <td style="min-width:140px">
            <div style="display:flex;align-items:center;gap:8px">
              <div class="progress-wrap" style="flex:1"><div class="progress-bar pb-blue" style="width:<?= $pct ?>%"></div></div>
              <span style="font-size:11px;color:var(--text4);min-width:30px"><?= $pct ?>%</span>
            </div>
          </td>
          <td class="tr" style="font-weight:600">S/ <?= number_format((int)$p['vendido']*(float)$p['precio_unitario'],2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const ventasMes = <?= json_encode($ventasPorMes) ?>;
const catData = <?= json_encode($ventasCat) ?>;
const topData = <?= json_encode($masVendidos) ?>;

// ── TENDENCIA MENSUAL ───────────────────────────────────
new Chart(document.getElementById('rChartTendencia'), {
  type: 'line',
  data: {
    labels: ventasMes.map(v => v.label),
    datasets: [{
      label: 'Ventas Mensuales',
      data: ventasMes.map(v => v.total),
      borderColor: '#0071E3',
      backgroundColor: 'rgba(0,113,227,0.1)',
      borderWidth: 3,
      pointRadius: 6,
      pointBackgroundColor: '#0071E3',
      pointBorderColor: '#fff',
      pointBorderWidth: 3,
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.85)',
        padding: 14,
        titleFont: { size: 13, weight: '600' },
        bodyFont: { size: 12 },
        callbacks: {
          label: ctx => 'Ventas: S/ ' + ctx.parsed.y.toFixed(2)
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
        ticks: {
          font: { size: 11 },
          callback: v => 'S/ ' + v
        }
      },
      x: {
        grid: { display: false, drawBorder: false },
        ticks: { font: { size: 11 } }
      }
    }
  }
});

// ── TOP 5 PRODUCTOS ─────────────────────────────────────
new Chart(document.getElementById('rChartTop'), {
  type: 'bar',
  data: {
    labels: topData.map(p => p.nombre.length > 15 ? p.nombre.substring(0,15) + '...' : p.nombre),
    datasets: [{
      label: 'Unidades',
      data: topData.map(p => p.vendido),
      backgroundColor: ['#0071E3', '#34C759', '#FF9500', '#FF3B30', '#AF52DE'],
      borderRadius: 10,
      borderSkipped: false
    }]
  },
  options: {
    indexAxis: 'y',
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.85)',
        padding: 12,
        callbacks: {
          label: ctx => ctx.parsed.x + ' unidades'
        }
      }
    },
    scales: {
      x: {
        beginAtZero: true,
        grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
        ticks: { font: { size: 11 } }
      },
      y: {
        grid: { display: false, drawBorder: false },
        ticks: { font: { size: 10 } }
      }
    }
  }
});

// ── VENTAS POR CATEGORÍA ────────────────────────────────
const catLabels = Object.keys(catData);
const catValues = Object.values(catData);
new Chart(document.getElementById('rChartCategoria'), {
  type: 'doughnut',
  data: {
    labels: catLabels,
    datasets: [{
      data: catValues,
      backgroundColor: ['#0071E3', '#34C759', '#FF9500', '#FF3B30', '#AF52DE', '#5AC8FA'],
      borderWidth: 4,
      borderColor: '#fff',
      hoverOffset: 10
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '60%',
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          font: { size: 12, family: 'Inter, -apple-system, sans-serif' },
          padding: 15,
          usePointStyle: true,
          pointStyle: 'circle'
        }
      },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.85)',
        padding: 12,
        callbacks: {
          label: ctx => ctx.label + ': S/ ' + ctx.parsed.toFixed(2)
        }
      }
    }
  }
});

// ── NETO VS IGV ─────────────────────────────────────────
const igvValues = ventasMes.map(v => parseFloat((v.total * 0.18 / 1.18).toFixed(2)));
const netoValues = ventasMes.map((v, i) => parseFloat((v.total - igvValues[i]).toFixed(2)));
new Chart(document.getElementById('rChartNetoIGV'), {
  type: 'bar',
  data: {
    labels: ventasMes.map(v => v.label),
    datasets: [
      {
        label: 'Neto',
        data: netoValues,
        backgroundColor: 'rgba(0,113,227,0.85)',
        borderRadius: 6,
        borderSkipped: false
      },
      {
        label: 'IGV',
        data: igvValues,
        backgroundColor: 'rgba(255,149,0,0.85)',
        borderRadius: 6,
        borderSkipped: false
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'top',
        align: 'end',
        labels: {
          font: { size: 12, family: 'Inter, -apple-system, sans-serif' },
          padding: 15,
          usePointStyle: true,
          pointStyle: 'rect'
        }
      },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.85)',
        padding: 12,
        callbacks: {
          label: ctx => ctx.dataset.label + ': S/ ' + ctx.parsed.y.toFixed(2)
        }
      }
    },
    scales: {
      x: { stacked: true, grid: { display: false, drawBorder: false }, ticks: { font: { size: 11 } } },
      y: {
        stacked: true,
        beginAtZero: true,
        grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
        ticks: {
          font: { size: 11 },
          callback: v => 'S/ ' + v
        }
      }
    }
  }
});

// ── REFRESH DATA ────────────────────────────────────────
function refreshData() {
  ajax('r=reportes/data').then(d => {
    document.getElementById('r-ventas').textContent = 'S/ ' + parseFloat(d.ventasTotales).toFixed(2);
    document.getElementById('r-igv').textContent = 'S/ ' + parseFloat(d.igvTotal).toFixed(2);
    document.getElementById('r-pedidos').textContent = d.pedidos.length;
    const t = d.pedidos.length > 0 ? (d.ventasTotales/d.pedidos.length).toFixed(2) : '0.00';
    document.getElementById('r-ticket').textContent = 'S/ ' + t;
    document.getElementById('r-last-upd').textContent = 'Actualizado ' + new Date().toLocaleTimeString();
    toast('Datos actualizados');
  });
}

document.getElementById('r-last-upd').textContent = 'Actualizado ' + new Date().toLocaleTimeString();
</script>
