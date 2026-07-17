<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #7 — Calculadora Estadística');

// ── Controller ────────────────────────────────────────────────────────────────
$errores   = [];
$notas     = [];
$resultado = null;
$cantNotas = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Paso 1: validar cantidad de notas
    $rawCant = Utilidades::limpiar($_POST['cantidad'] ?? '');
    if (!Utilidades::validarEntero($rawCant) || (int)$rawCant < 2 || (int)$rawCant > 20) {
        $errores[] = 'La cantidad de notas debe ser un entero entre 2 y 20.';
    } else {
        $cantNotas = (int)$rawCant;

        // Paso 2: validar cada nota
        foreach (($_POST['nota'] ?? []) as $idx => $val) {
            $v = Utilidades::limpiar($val);
            if (!Utilidades::validarNumero($v) || !Utilidades::validarRango($v, 0, 100)) {
                $errores[] = 'Nota ' . ($idx + 1) . ' debe estar entre 0 y 100.';
            } else {
                $notas[] = (float)$v;
            }
        }

        // Paso 3: calcular si todas las notas fueron ingresadas y son válidas
        if (empty($errores) && count($notas) === $cantNotas) {
            $promedio = Utilidades::media($notas);
            $resultado = [
                'promedio' => $promedio,
                'desv'     => Utilidades::desviacionEstandar($notas),
                'min'      => min($notas),
                'max'      => max($notas),
            ];
        }
    }
}

// Determinar si mostrar campos de notas
$mostrarNotas = isset($_POST['cantidad']) && empty($errores) && $resultado === null;
if (isset($_POST['nota'])) $cantNotas = (int)Utilidades::limpiarInt($_POST['cantidad'] ?? 0);
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>📈 Problema #7 — Calculadora de Datos Estadísticos</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Indica cuántas notas deseas ingresar (2–20), luego ingresa cada una para calcular estadísticas.
  </p>

  <!-- Paso 1: Cantidad de notas -->
  <form method="POST" id="formCantidad">
    <div class="form-group" style="max-width:240px;">
      <label>¿Cuántas notas deseas ingresar?</label>
      <input type="number" name="cantidad" min="2" max="20"
             value="<?= Utilidades::limpiar($_POST['cantidad'] ?? '') ?>" required>
    </div>
    <?php if (!empty($errores)): ?>
      <div class="alert-error"><?= implode('<br>', array_map('htmlspecialchars', $errores)) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Continuar</button>
  </form>

  <?php if ($cantNotas >= 2 && empty($errores) && $resultado === null): ?>
  <!-- Paso 2: Ingresar notas -->
  <form method="POST" style="margin-top:1.5rem;">
    <input type="hidden" name="cantidad" value="<?= $cantNotas ?>">
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:.8rem;">
      <?php for ($i = 0; $i < $cantNotas; $i++): ?>
      <div class="form-group">
        <label>Nota <?= $i+1 ?></label>
        <input type="number" name="nota[]" step="0.01" min="0" max="100"
               value="<?= Utilidades::limpiar($_POST['nota'][$i] ?? '') ?>" required>
      </div>
      <?php endfor; ?>
    </div>
    <button type="submit" class="btn btn-success" style="margin-top:.5rem;">Calcular estadísticas</button>
  </form>
  <?php endif; ?>

  <?php if ($resultado): ?>
  <table class="result-table" style="margin-top:1.5rem;">
    <thead><tr><th>Estadística</th><th>Valor</th></tr></thead>
    <tbody>
      <tr><td>Cantidad de notas</td><td><?= count($notas) ?></td></tr>
      <tr><td>Promedio</td>          <td><strong><?= number_format($resultado['promedio'], 2) ?></strong></td></tr>
      <tr><td>Desviación estándar</td><td><?= number_format($resultado['desv'], 4) ?></td></tr>
      <tr><td>Nota mínima</td>       <td><span class="badge badge-red"><?= $resultado['min'] ?></span></td></tr>
      <tr><td>Nota máxima</td>       <td><span class="badge badge-green"><?= $resultado['max'] ?></span></td></tr>
    </tbody>
  </table>

  <!-- Gráfica de notas con foreach -->
  <div class="bar-chart" style="margin-top:1.5rem;">
    <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Distribución de notas</p>
    <?php
    $colores = ['bar-indigo','bar-cyan','bar-emerald','bar-amber','bar-red'];
    foreach ($notas as $idx => $nota):
        $pct = round(($nota / 100) * 100);
        $color = $pct >= 70 ? 'bar-emerald' : ($pct >= 50 ? 'bar-amber' : 'bar-red');
    ?>
    <div class="bar-row">
      <div class="bar-label">Nota <?= $idx+1 ?></div>
      <div class="bar-track">
        <div class="bar-fill <?= $color ?>" style="width:<?= $pct ?>%"><?= $nota ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
