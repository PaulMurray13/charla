<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #4 — Pares e Impares 1–200');

// ── Controller ───────────────────────────────────────────────────────────────
$mostrar = isset($_POST['calcular']);
$sumaPares   = 0;
$sumaImpares = 0;

if ($mostrar) {
    for ($i = 1; $i <= 200; $i++) {
        if ($i % 2 === 0) {
            $sumaPares += $i;
        } else {
            $sumaImpares += $i;
        }
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>🔢 Problema #4 — Suma de Pares e Impares (1–200)</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Calcula por separado la suma de los números pares e impares comprendidos entre 1 y 200.
  </p>

  <form method="POST">
    <button type="submit" name="calcular" class="btn btn-primary">▶ Calcular</button>
  </form>

  <?php if ($mostrar): ?>
  <table class="result-table" style="margin-top:1.5rem;">
    <thead><tr><th>Tipo</th><th>Rango</th><th>Suma</th></tr></thead>
    <tbody>
      <tr>
        <td><span class="badge badge-blue">Pares</span></td>
        <td>2, 4, 6, … , 200</td>
        <td><strong><?= number_format($sumaPares) ?></strong></td>
      </tr>
      <tr>
        <td><span class="badge badge-orange">Impares</span></td>
        <td>1, 3, 5, … , 199</td>
        <td><strong><?= number_format($sumaImpares) ?></strong></td>
      </tr>
      <tr>
        <td colspan="2"><strong>Total (suma combinada)</strong></td>
        <td><strong><?= number_format($sumaPares + $sumaImpares) ?></strong></td>
      </tr>
    </tbody>
  </table>

  <!-- Gráfica comparativa CSS -->
  <div class="bar-chart" style="margin-top:1.5rem;">
    <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Comparativa visual</p>
    <?php
    $total = $sumaPares + $sumaImpares;
    $pctPares   = round(($sumaPares   / $total) * 100);
    $pctImpares = round(($sumaImpares / $total) * 100);
    ?>
    <div class="bar-row">
      <div class="bar-label">Pares</div>
      <div class="bar-track">
        <div class="bar-fill bar-cyan" style="width:<?= $pctPares ?>%"><?= number_format($sumaPares) ?> (<?= $pctPares ?>%)</div>
      </div>
    </div>
    <div class="bar-row">
      <div class="bar-label">Impares</div>
      <div class="bar-track">
        <div class="bar-fill bar-amber" style="width:<?= $pctImpares ?>%"><?= number_format($sumaImpares) ?> (<?= $pctImpares ?>%)</div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
