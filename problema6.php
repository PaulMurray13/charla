<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #6 — Presupuesto Hospitalario');

// ── Modelo ────────────────────────────────────────────────────────────────────
class PresupuestoHospitalario
{
    private static array $areas = [
        'Ginecología'   => 0.40,
        'Traumatología' => 0.35,
        'Pediatría'     => 0.25,
    ];

    public static function calcular(float $total): array
    {
        $resultado = [];
        foreach (self::$areas as $area => $pct) {
            $resultado[$area] = [
                'porcentaje' => $pct * 100,
                'monto'      => $total * $pct,
            ];
        }
        return $resultado;
    }
}

// ── Controller ────────────────────────────────────────────────────────────────
$error     = '';
$resultado = [];
$presupuesto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = Utilidades::limpiar($_POST['presupuesto'] ?? '');
    if (!Utilidades::validarNumero($raw) || Utilidades::limpiarFloat($raw) <= 0) {
        $error = 'El presupuesto debe ser un número positivo.';
    } else {
        $presupuesto = Utilidades::limpiarFloat($raw);
        $resultado   = PresupuestoHospitalario::calcular($presupuesto);
    }
}

// ── SVG Pie chart ─────────────────────────────────────────────────────────────
function generarPieSVG(array $datos): string
{
    $colores = ['#4f46e5','#f59e0b','#10b981'];
    $cx = 120; $cy = 120; $r = 100;
    $startAngle = -M_PI / 2;
    $paths = '';
    $i = 0;
    foreach ($datos as $item) {
        $slice = ($item['porcentaje'] / 100) * 2 * M_PI;
        $endAngle = $startAngle + $slice;
        $x1 = $cx + $r * cos($startAngle);
        $y1 = $cy + $r * sin($startAngle);
        $x2 = $cx + $r * cos($endAngle);
        $y2 = $cy + $r * sin($endAngle);
        $large = $slice > M_PI ? 1 : 0;
        $mid   = $startAngle + $slice / 2;
        $tx = $cx + ($r * 0.65) * cos($mid);
        $ty = $cy + ($r * 0.65) * sin($mid);
        $paths .= "<path d='M{$cx},{$cy} L{$x1},{$y1} A{$r},{$r} 0 {$large},1 {$x2},{$y2} Z'
                        fill='{$colores[$i]}' stroke='#fff' stroke-width='2'/>";
        $paths .= "<text x='{$tx}' y='{$ty}' text-anchor='middle' dy='.35em'
                        fill='white' font-size='13' font-weight='bold'>{$item['porcentaje']}%</text>";
        $startAngle = $endAngle;
        $i++;
    }
    return "<svg viewBox='0 0 240 240' width='200' height='200'>{$paths}</svg>";
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>🏥 Problema #6 — Distribución del Presupuesto Hospitalario</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa el presupuesto anual del hospital para ver cómo se distribuye entre las tres áreas.
  </p>

  <form method="POST">
    <div class="form-group" style="max-width:280px;">
      <label>Presupuesto anual ($)</label>
      <input type="number" name="presupuesto" step="0.01" min="1"
             value="<?= Utilidades::limpiar($_POST['presupuesto'] ?? '') ?>" required>
    </div>
    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Calcular distribución</button>
  </form>

  <?php if (!empty($resultado)): ?>
  <table class="result-table" style="margin-top:1.5rem;">
    <thead><tr><th>Área</th><th>Porcentaje</th><th>Monto asignado</th></tr></thead>
    <tbody>
      <?php foreach ($resultado as $area => $datos): ?>
      <tr>
        <td><strong><?= Utilidades::limpiar($area) ?></strong></td>
        <td><?= $datos['porcentaje'] ?>%</td>
        <td>$<?= number_format($datos['monto'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="2"><strong>Total</strong></td>
        <td><strong>$<?= number_format($presupuesto, 2) ?></strong></td>
      </tr>
    </tbody>
  </table>

  <!-- Gráficas -->
  <div style="display:flex;gap:2rem;flex-wrap:wrap;align-items:flex-start;margin-top:1.5rem;">
    <!-- Pie SVG -->
    <div>
      <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Gráfica de pastel</p>
      <?= generarPieSVG($resultado) ?>
      <div class="pie-legend" style="margin-top:.5rem;">
        <?php
        $colores = ['#4f46e5','#f59e0b','#10b981'];
        $i = 0;
        foreach ($resultado as $area => $d): ?>
        <div class="pie-legend-item">
          <div class="pie-dot" style="background:<?= $colores[$i++] ?>"></div>
          <span><?= Utilidades::limpiar($area) ?> (<?= $d['porcentaje'] ?>%)</span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Barras -->
    <div style="flex:1;min-width:200px;">
      <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin-bottom:.5rem;">Gráfica de barras</p>
      <div class="bar-chart">
        <?php
        $coloresBar = ['bar-indigo','bar-amber','bar-emerald'];
        $i = 0;
        foreach ($resultado as $area => $d): ?>
        <div class="bar-row">
          <div class="bar-label"><?= Utilidades::limpiar($area) ?></div>
          <div class="bar-track">
            <div class="bar-fill <?= $coloresBar[$i++] ?>" style="width:<?= $d['porcentaje'] ?>%">
              $<?= number_format($d['monto'], 0) ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
