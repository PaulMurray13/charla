<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #9 — Potencias');

// ── Controller ────────────────────────────────────────────────────────────────
$error     = '';
$base      = null;
$potencias = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = Utilidades::limpiar($_POST['base'] ?? '');
    if (!Utilidades::validarEntero($raw) || !Utilidades::validarRango($raw, 1, 9)) {
        $error = 'Ingresa un número entero entre 1 y 9.';
    } else {
        $base = (int)$raw;
        for ($i = 1; $i <= 15; $i++) {
            $potencias[] = [
                'exp'    => $i,
                'valor'  => Utilidades::potencia($base, $i),
                'notacion' => "{$base}^{$i}",
            ];
        }
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>⚡ Problema #9 — Primeras 15 Potencias</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa una base del 1 al 9 para calcular y visualizar sus primeras 15 potencias.
  </p>

  <form method="POST">
    <div class="form-group" style="max-width:200px;">
      <label>Base (1–9)</label>
      <input type="number" name="base" min="1" max="9"
             value="<?= Utilidades::limpiar($_POST['base'] ?? '') ?>" required>
    </div>
    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Generar potencias</button>
  </form>

  <?php if (!empty($potencias)): ?>
  <p style="font-weight:600;margin:1.2rem 0 .5rem;">
    Potencias de la base <span class="badge badge-purple"><?= $base ?></span>
  </p>

  <!-- Grid de tarjetas -->
  <div class="pow-grid">
    <?php foreach ($potencias as $p): ?>
    <div class="pow-card">
      <div class="exp"><?= Utilidades::limpiar($p['notacion']) ?></div>
      <div class="val"><?= number_format($p['valor'], 0, '.', ',') ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Tabla detallada -->
  <table class="result-table" style="margin-top:1.5rem;">
    <thead><tr><th>Exponente</th><th>Notación</th><th>Resultado</th></tr></thead>
    <tbody>
      <?php foreach ($potencias as $p): ?>
      <tr>
        <td><?= $p['exp'] ?></td>
        <td><code><?= Utilidades::limpiar($p['notacion']) ?></code></td>
        <td><strong><?= number_format($p['valor'], 0, '.', ',') ?></strong></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Gráfica de barras (primeras 8 para claridad) -->
  <div class="bar-chart" style="margin-top:1.5rem;">
    <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Crecimiento (primeras 8 potencias)</p>
    <?php
    $maxVal = $potencias[7]['valor'];
    $colores = ['bar-indigo','bar-cyan','bar-emerald','bar-amber','bar-red','bar-indigo','bar-cyan','bar-emerald'];
    foreach (array_slice($potencias, 0, 8) as $idx => $p):
        $pct = $maxVal > 0 ? min(round(($p['valor'] / $maxVal) * 100), 100) : 0;
    ?>
    <div class="bar-row">
      <div class="bar-label"><?= Utilidades::limpiar($p['notacion']) ?></div>
      <div class="bar-track">
        <div class="bar-fill <?= $colores[$idx] ?>" style="width:<?= $pct ?>%">
          <?= number_format($p['valor'], 0, '.', ',') ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
