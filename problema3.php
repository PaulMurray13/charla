<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #3 — Múltiplos de 4');

// ── Controller ───────────────────────────────────────────────────────────────
$error    = '';
$multiplos = [];
$n        = null;
const MAX_N = 500; // límite para evitar desbordamiento de pantalla

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = Utilidades::limpiar($_POST['n'] ?? '');

    if (!Utilidades::validarEntero($raw) || (int)$raw < 1) {
        $error = 'Ingresa un número entero positivo.';
    } elseif ((int)$raw > MAX_N) {
        $error = 'Para evitar desbordamiento visual, el máximo es ' . MAX_N . '.';
    } else {
        $n = (int)$raw;
        for ($i = 1; $i <= $n; $i++) {
            $multiplos[] = 4 * $i;
        }
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>✖️ Problema #3 — N Primeros Múltiplos de 4</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa un valor N (máx. <?= MAX_N ?>) para listar los primeros N múltiplos de 4.
    Se maneja el riesgo de <strong>desbordamiento visual</strong> con un límite superior.
  </p>

  <form method="POST">
    <div class="form-group" style="max-width:220px;">
      <label>Valor de N</label>
      <input type="number" name="n" min="1" max="<?= MAX_N ?>"
             value="<?= Utilidades::limpiar($_POST['n'] ?? '') ?>" required>
    </div>
    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Generar</button>
  </form>

  <?php if (!empty($multiplos)): ?>
  <div style="margin-top:1.5rem;">
    <p style="font-weight:600;margin-bottom:.8rem;">
      Primeros <strong><?= $n ?></strong> múltiplos de 4
      — Último: <span class="badge badge-blue"><?= end($multiplos) ?></span>
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:.45rem;">
      <?php foreach ($multiplos as $idx => $m): ?>
        <span class="badge <?= ($idx % 2 === 0) ? 'badge-blue' : 'badge-purple' ?>"><?= $m ?></span>
      <?php endforeach; ?>
    </div>

    <!-- Barra de progreso del último valor -->
    <div class="bar-chart" style="margin-top:1.5rem;">
      <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Primeros 5 múltiplos (vista rápida)</p>
      <?php foreach (array_slice($multiplos, 0, 5) as $i => $m):
        $pct = round(($m / ($n * 4)) * 100);
      ?>
      <div class="bar-row">
        <div class="bar-label">4×<?= $i+1 ?> = <?= $m ?></div>
        <div class="bar-track">
          <div class="bar-fill bar-indigo" style="width:<?= $pct ?>%"><?= $pct ?>%</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
