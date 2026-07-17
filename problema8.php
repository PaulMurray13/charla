<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #8 — Estación del Año');

// ── Modelo: calcular estación con switch ──────────────────────────────────────
function obtenerEstacion(int $mes, int $dia): string
{
    // Convertir a número comparable mes*100+dia (mmdd)
    $mmdd = $mes * 100 + $dia;

    switch (true) {
        case ($mmdd >= 1221 || $mmdd <= 320):  return 'Verano';
        case ($mmdd >= 321  && $mmdd <= 621):  return 'Otoño';
        case ($mmdd >= 622  && $mmdd <= 922):  return 'Invierno';
        case ($mmdd >= 923  && $mmdd <= 1220): return 'Primavera';
        default:                               return 'Desconocida';
    }
}

function datosEstacion(string $estacion): array
{
    return match($estacion) {
        'Verano'     => ['emoji'=>'☀️', 'color'=>'#fff7ed', 'border'=>'#f97316', 'text'=>'#c2410c',
                         'desc'=>'Del 21 de diciembre al 20 de marzo'],
        'Otoño'      => ['emoji'=>'🍂', 'color'=>'#fff3e0', 'border'=>'#f59e0b', 'text'=>'#b45309',
                         'desc'=>'Del 21 de marzo al 21 de junio'],
        'Invierno'   => ['emoji'=>'❄️', 'color'=>'#eff6ff', 'border'=>'#3b82f6', 'text'=>'#1d4ed8',
                         'desc'=>'Del 22 de junio al 22 de septiembre'],
        'Primavera'  => ['emoji'=>'🌸', 'color'=>'#fdf2f8', 'border'=>'#ec4899', 'text'=>'#be185d',
                         'desc'=>'Del 23 de septiembre al 20 de diciembre'],
        default      => ['emoji'=>'❓', 'color'=>'#f1f5f9', 'border'=>'#94a3b8', 'text'=>'#475569', 'desc'=>''],
    };
}

// ── Controller ────────────────────────────────────────────────────────────────
$error    = '';
$estacion = null;
$info     = null;
$fecha    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = Utilidades::limpiar($_POST['fecha'] ?? '');
    if (!Utilidades::validarFecha($raw)) {
        $error = 'Ingresa una fecha válida en formato YYYY-MM-DD.';
    } else {
        $fecha    = $raw;
        [, $mes, $dia] = explode('-', $fecha);
        $estacion = obtenerEstacion((int)$mes, (int)$dia);
        $info     = datosEstacion($estacion);
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>🌸 Problema #8 — Estación del Año</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa una fecha para conocer a qué estación del año corresponde.
  </p>

  <form method="POST">
    <div class="form-group" style="max-width:260px;">
      <label>Fecha</label>
      <input type="date" name="fecha" value="<?= Utilidades::limpiar($_POST['fecha'] ?? '') ?>" required>
    </div>
    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Mostrar</button>
  </form>

  <?php if ($estacion && $info): ?>
  <div class="season-box" style="
    background:<?= $info['color'] ?>;
    border:2px solid <?= $info['border'] ?>;
    color:<?= $info['text'] ?>;
    margin-top:1.5rem;
  ">
    <div class="season-icon"><?= $info['emoji'] ?></div>
    <div class="season-name"><?= Utilidades::limpiar($estacion) ?></div>
    <p style="margin-top:.5rem;font-size:.9rem;"><?= htmlspecialchars($info['desc']) ?></p>
    <p style="margin-top:.3rem;font-size:.85rem;opacity:.8;">
      Fecha ingresada: <strong><?= htmlspecialchars(date('d/m/Y', strtotime($fecha))) ?></strong>
    </p>
  </div>

  <!-- Tabla de todas las estaciones -->
  <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin:1.2rem 0 .5rem;">Referencia de estaciones</p>
  <table class="result-table">
    <thead><tr><th>Estación</th><th>Período</th></tr></thead>
    <tbody>
      <tr><td>☀️ Verano</td>    <td>21 dic – 20 mar</td></tr>
      <tr><td>🍂 Otoño</td>     <td>21 mar – 21 jun</td></tr>
      <tr><td>❄️ Invierno</td>  <td>22 jun – 22 sep</td></tr>
      <tr><td>🌸 Primavera</td> <td>23 sep – 20 dic</td></tr>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
