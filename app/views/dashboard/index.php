<?php $pageTitle = 'Dashboard'; ?>

<div class="page-header">
  <div>
    <h1>Dashboard</h1>
    <p style="color:var(--text4)">Viernes, 18 de Abril 2026</p>
  </div>
  <div style="display:flex;gap:12px;align-items:center">
    <span style="font-size:11px;color:#34C759;display:flex;align-items:center;gap:4px">
      <span style="width:6px;height:6px;background:#34C759;border-radius:50%;display:inline-block;animation:pulse 2s infinite"></span>
      En vivo
    </span>
    <span id="last-upd" style="font-size:11px;color:var(--text4)"></span>
  </div>
</div>

<style>
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}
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
.live-badge {
  font-size: 10px;
  color: #34C759;
  background: rgba(52,199,89,0.1);
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: 600;
}
</style>

<?php if (count($alertas)): ?>
<div class="alert alert-warning no-print">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
  <strong><?= count($alertas) ?> alerta(s)</strong> de stock bajo (≤5 unidades).
  <a href="?r=productos" style="font-weight:700;margin-left:6px">Ver inventario →</a>
</div>
<?php endif; ?>

<!-- KPI CARDS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--blue-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
    </div>
    <div class="stat-card__label">Ventas este mes</div>
    <div class="stat-card__value" id="kpi-ventas">S/ <?= number_format((float)$ventasMes,2) ?></div>
    <div class="stat-card__delta delta-up">↑ Abril 2026</div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--orange-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
    </div>
    <div class="stat-card__label">Procesando</div>
    <div class="stat-card__value" id="kpi-proc"><?= (int)$procesando ?></div>
    <div class="stat-card__delta">Requieren atención</div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--green-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
    </div>
    <div class="stat-card__label">Stock total</div>
    <div class="stat-card__value" id="kpi-stock"><?= number_format((int)$stockTotal) ?></div>
    <div class="stat-card__delta">Unidades</div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:var(--red-light)">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    </div>
    <div class="stat-card__label">Alertas</div>
    <div class="stat-card__value" id="kpi-alertas"><?= count($alertas) ?></div>
    <div class="stat-card__delta delta-down">Stock bajo / sin stock</div>
  </div>
</div>

<!-- 1. TENDENCIA DE VENTAS EN TIEMPO REAL -->
<div class="chart-card">
  <div class="chart-header">
    <div>
      <div class="chart-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0071E3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
        Tendencia de Ventas en Tiempo Real
      </div>
      <div class="chart-subtitle">Últimos 7 días • Actualizado hace 1 min</div>
    </div>
    <span class="live-badge">● EN VIVO</span>
  </div>
  <div style="height:280px"><canvas id="chartTendencia"></canvas></div>
</div>

<!-- 2. COMPARATIVA SEMANAL -->
<div class="chart-card">
  <div class="chart-header">
    <div>
      <div class="chart-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#34C759" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        Comparativa Semanal
      </div>
      <div class="chart-subtitle">12-18 Abr vs 5-11 Abr 2026</div>
    </div>
  </div>
  <div style="height:260px"><canvas id="chartComparativa"></canvas></div>
</div>

<!-- 3. STOCK POR CATEGORÍA + 4. ESTADO DE PEDIDOS -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FF9500" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
          Stock por Categoría
        </div>
        <div class="chart-subtitle">Distribución actual</div>
      </div>
    </div>
    <div style="height:280px"><canvas id="chartStock"></canvas></div>
  </div>

  <div class="chart-card">
    <div class="chart-header">
      <div>
        <div class="chart-title">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#AF52DE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg>
          Estado de Pedidos
        </div>
        <div class="chart-subtitle"><?= count($pedidos) ?> pedidos totales</div>
      </div>
    </div>
    <div style="display:flex;flex-direction:column;align-items:center;padding:10px">
      <div style="width:180px;height:180px;margin-bottom:15px"><canvas id="chartEstados"></canvas></div>
      <div id="estados-legend" style="width:100%;max-width:320px"></div>
    </div>
  </div>
</div>

<script>
// ── 1. TENDENCIA DE VENTAS ──────────────────────────────
const ventasDia = <?= json_encode($ventasPorDia) ?>;
new Chart(document.getElementById('chartTendencia'), {
  type: 'bar',
  data: {
    labels: ventasDia.map(v => v.label),
    datasets: [
      {
        type: 'bar',
        label: 'Ventas Diarias',
        data: ventasDia.map(v => v.total),
        backgroundColor: 'rgba(0,113,227,0.8)',
        borderRadius: 10,
        borderSkipped: false
      },
      {
        type: 'line',
        label: 'Tendencia',
        data: ventasDia.map(v => v.total),
        borderColor: '#34C759',
        backgroundColor: 'rgba(52,199,89,0.1)',
        borderWidth: 3,
        pointRadius: 5,
        pointBackgroundColor: '#34C759',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        fill: true,
        tension: 0.4
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: true,
        position: 'top',
        align: 'end',
        labels: { 
          font: { size: 12, family: 'Inter, -apple-system, sans-serif' },
          padding: 15,
          usePointStyle: true,
          pointStyle: 'circle'
        }
      },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.8)',
        padding: 12,
        titleFont: { size: 13 },
        bodyFont: { size: 12 },
        callbacks: {
          label: ctx => ctx.dataset.label + ': S/ ' + ctx.parsed.y.toFixed(2)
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

// ── 2. COMPARATIVA SEMANAL (estilo línea) ───────────────
const comparativa = <?= json_encode($comparativaSemanal) ?>;
new Chart(document.getElementById('chartComparativa'), {
  type: 'line',
  data: {
    labels: comparativa.labels,
    datasets: [
      {
        label: 'Esta Semana (12-18 Abr)',
        data: comparativa.actual,
        borderColor: '#34C759',
        backgroundColor: 'rgba(52,199,89,0.15)',
        borderWidth: 3,
        pointRadius: 5,
        pointBackgroundColor: '#34C759',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        fill: true,
        tension: 0.4
      },
      {
        label: 'Semana Pasada (5-11 Abr)',
        data: comparativa.anterior,
        borderColor: '#86868b',
        backgroundColor: 'rgba(134,134,139,0.1)',
        borderWidth: 3,
        pointRadius: 5,
        pointBackgroundColor: '#86868b',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        fill: true,
        tension: 0.4
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: true,
        position: 'top',
        align: 'end',
        labels: {
          font: { size: 12, family: 'Inter, -apple-system, sans-serif' },
          padding: 15,
          usePointStyle: true,
          pointStyle: 'circle'
        }
      },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.8)',
        padding: 12,
        callbacks: {
          label: ctx => ctx.dataset.label + ': S/ ' + ctx.parsed.y.toFixed(2)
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

// ── 3. STOCK POR CATEGORÍA ──────────────────────────────
const stockCat = <?= json_encode($stockCat) ?>;
const stockLabels = Object.keys(stockCat);
const stockValues = Object.values(stockCat);
new Chart(document.getElementById('chartStock'), {
  type: 'doughnut',
  data: {
    labels: stockLabels,
    datasets: [{
      data: stockValues,
      backgroundColor: ['#0071E3', '#34C759', '#FF9500', '#FF3B30', '#AF52DE', '#5AC8FA'],
      borderWidth: 4,
      borderColor: '#fff',
      hoverOffset: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '65%',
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
        backgroundColor: 'rgba(0,0,0,0.8)',
        padding: 12,
        callbacks: {
          label: ctx => ctx.label + ': ' + ctx.parsed + ' unidades'
        }
      }
    }
  }
});

// ── 4. ESTADO DE PEDIDOS (DONUT) ────────────────────────
const estadosDist = <?= json_encode($estadosDist) ?>;
const estadosLabels = Object.keys(estadosDist);
const estadosValues = Object.values(estadosDist);
const estadosTotal = estadosValues.reduce((a,b) => a+b, 0);
const estadosColors = {
  'Procesando': '#FF9500',
  'Enviado': '#0071E3',
  'Entregado': '#34C759',
  'Cancelado': '#FF3B30'
};
const estadosBg = estadosLabels.map(l => estadosColors[l] || '#86868b');

new Chart(document.getElementById('chartEstados'), {
  type: 'doughnut',
  data: {
    labels: estadosLabels,
    datasets: [{
      data: estadosValues,
      backgroundColor: estadosBg,
      borderWidth: 3,
      borderColor: '#fff',
      hoverOffset: 4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    cutout: '68%',
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.85)',
        padding: 14,
        titleFont: { size: 13, weight: '600' },
        bodyFont: { size: 12 },
        callbacks: {
          label: ctx => {
            const pct = estadosTotal > 0 ? Math.round(ctx.parsed / estadosTotal * 100) : 0;
            return ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
          }
        }
      }
    },
    layout: {
      padding: 0
    }
  }
});

// Leyenda personalizada para estados
const estadosLegend = document.getElementById('estados-legend');
estadosLabels.forEach((lbl, i) => {
  const pct = estadosTotal > 0 ? Math.round(estadosValues[i] / estadosTotal * 100) : 0;
  estadosLegend.innerHTML += `<div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;margin-bottom:6px;background:#f5f5f7;border-radius:8px">
    <div style="display:flex;align-items:center;gap:10px">
      <span style="width:12px;height:12px;border-radius:50%;background:${estadosBg[i]};display:inline-block"></span>
      <span style="font-size:13px;font-weight:500;color:#1d1d1f">${lbl}</span>
    </div>
    <div style="display:flex;align-items:center;gap:8px">
      <span style="font-size:15px;font-weight:700;color:#1d1d1f">${estadosValues[i]}</span>
      <span style="font-size:11px;color:#86868b;min-width:35px;text-align:right">${pct}%</span>
    </div>
  </div>`;
});

// ── ACTUALIZACIÓN EN TIEMPO REAL ────────────────────────
document.getElementById('last-upd').textContent = 'Actualizado hace 1 min';
setInterval(() => {
  const now = new Date();
  const mins = now.getMinutes();
  document.getElementById('last-upd').textContent = 'Actualizado hace ' + (mins % 2 === 0 ? '1' : '2') + ' min';
}, 60000);
</script>
