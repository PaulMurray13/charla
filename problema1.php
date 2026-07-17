<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #1 — Estadísticas de 5 números');

// ── Controller ───────────────────────────────────────────────────────────────
$errores  = [];
$numeros  = [];
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= 5; $i++) {
        $val = Utilidades::limpiar($_POST["n{$i}"] ?? '');
        if (!Utilidades::validarNumero($val) || (float)$val <= 0) {
            $errores[] = "El número #{$i} debe ser un valor positivo.";
        } else {
            $numeros[] = (float)$val;
        }
    }

    if (empty($errores)) {
        $resultado = [
            'media'  => Utilidades::media($numeros),
            'desv'   => Utilidades::desviacionEstandar($numeros),
            'min'    => min($numeros),
            'max'    => max($numeros),
        ];
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>📊 Problema #1 — Media, Desviación Estándar, Mínimo y Máximo</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa 5 números positivos para calcular sus estadísticas descriptivas.
  </p>

  <form method="POST">
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:.8rem;">
      <?php for ($i = 1; $i <= 5; $i++): ?>
      <div class="form-group">
        <label>Número <?= $i ?></label>
        <input type="number" name="n<?= $i ?>" step="any" min="0.01"
               value="<?= Utilidades::limpiar($_POST["n{$i}"] ?? '') ?>" required>
      </div>
      <?php endfor; ?>
    </div>

    <?php if (!empty($errores)): ?>
      <div class="alert-error"><?= implode('<br>', array_map('htmlspecialchars', $errores)) ?></div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary" style="margin-top:.5rem;">Calcular</button>
  </form>

  <?php if ($resultado): ?>
  <div class="result-box" style="margin-top:1.5rem;">
    <p>🔢 Números ingresados: <strong><?= implode(', ', $numeros) ?></strong></p>
  </div>

  <table class="result-table" style="margin-top:1rem;">
    <thead><tr><th>Estadística</th><th>Valor</th></tr></thead>
    <tbody>
      <tr><td>Media (promedio)</td>   <td><strong><?= number_format($resultado['media'], 4) ?></strong></td></tr>
      <tr><td>Desviación estándar</td><td><strong><?= number_format($resultado['desv'],  4) ?></strong></td></tr>
      <tr><td>Mínimo</td>             <td><span class="badge badge-blue"><?= $resultado['min'] ?></span></td></tr>
      <tr><td>Máximo</td>             <td><span class="badge badge-green"><?= $resultado['max'] ?></span></td></tr>
    </tbody>
  </table>

  <!-- Gráfica de barras CSS -->
  <div class="bar-chart" style="margin-top:1.5rem;">
    <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Visualización de valores</p>
    <?php
    $colores = ['bar-indigo','bar-cyan','bar-emerald','bar-amber','bar-red'];
    $maxVal  = $resultado['max'];
    foreach ($numeros as $idx => $n):
      $pct = $maxVal > 0 ? round(($n / $maxVal) * 100) : 0;
    ?>
    <div class="bar-row">
      <div class="bar-label">N<?= $idx+1 ?> = <?= $n ?></div>
      <div class="bar-track">
        <div class="bar-fill <?= $colores[$idx] ?>" style="width:<?= $pct ?>%"><?= $pct ?>%</div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
