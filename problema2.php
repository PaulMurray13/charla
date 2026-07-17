<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #2 — Suma del 1 al 1,000');

// ── Controller ───────────────────────────────────────────────────────────────
$mostrar = isset($_POST['calcular']);
$suma    = 0;

if ($mostrar) {
    for ($i = 1; $i <= 1000; $i++) {
        $suma += $i;
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>➕ Problema #2 — Suma de los Números del 1 al 1,000</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Calcula la suma acumulada de todos los enteros desde 1 hasta 1,000 usando un ciclo <code>for</code>.
  </p>

  <form method="POST">
    <button type="submit" name="calcular" class="btn btn-primary">▶ Ejecutar cálculo</button>
  </form>

  <?php if ($mostrar): ?>
  <div class="result-box" style="margin-top:1.5rem;">
    <p>🔢 Suma de 1 + 2 + 3 + … + 1,000 =</p>
    <p><strong style="font-size:2rem;"><?= number_format($suma) ?></strong></p>
  </div>

  <table class="result-table" style="margin-top:1rem;">
    <thead><tr><th>Dato</th><th>Valor</th></tr></thead>
    <tbody>
      <tr><td>Fórmula de Gauss n(n+1)/2</td><td><strong><?= number_format(1000*1001/2) ?></strong></td></tr>
      <tr><td>Resultado con ciclo <code>for</code></td><td><strong><?= number_format($suma) ?></strong></td></tr>
      <tr><td>¿Coinciden?</td><td><span class="badge badge-green">✔ Sí</span></td></tr>
    </tbody>
  </table>

  <!-- Barras de progreso ilustrativas -->
  <div class="bar-chart" style="margin-top:1.5rem;">
    <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Acumulado en tramos de 100</p>
    <?php
    $colores = ['bar-indigo','bar-cyan','bar-emerald','bar-amber','bar-red','bar-indigo','bar-cyan','bar-emerald','bar-amber','bar-red'];
    for ($t = 1; $t <= 10; $t++):
        $parcial = 0;
        for ($j = 1; $j <= $t * 100; $j++) $parcial += $j;
        $pct = round(($parcial / $suma) * 100);
    ?>
    <div class="bar-row">
      <div class="bar-label">1–<?= number_format($t*100) ?></div>
      <div class="bar-track">
        <div class="bar-fill <?= $colores[$t-1] ?>" style="width:<?= $pct ?>%"><?= $pct ?>%</div>
      </div>
    </div>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
