<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Problema #5 — Clasificación de Edades');

// ── Modelo: clasificar edad usando switch ─────────────────────────────────────
function clasificarEdad(int $edad): string
{
    switch (true) {
        case ($edad >= 0  && $edad <= 12): return 'Niño';
        case ($edad >= 13 && $edad <= 17): return 'Adolescente';
        case ($edad >= 18 && $edad <= 64): return 'Adulto';
        case ($edad >= 65):                return 'Adulto Mayor';
        default:                           return 'Inválido';
    }
}

function badgeCategoria(string $cat): string
{
    return match($cat) {
        'Niño'         => 'badge-green',
        'Adolescente'  => 'badge-blue',
        'Adulto'       => 'badge-purple',
        'Adulto Mayor' => 'badge-orange',
        default        => 'badge-red',
    };
}

// ── Controller ───────────────────────────────────────────────────────────────
$errores   = [];
$edades    = [];
$resultados = [];
$stats     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    for ($i = 1; $i <= 5; $i++) {
        $raw = Utilidades::limpiar($_POST["edad{$i}"] ?? '');
        if (!Utilidades::validarEntero($raw) || (int)$raw < 0 || (int)$raw > 120) {
            $errores[] = "Edad #{$i} debe ser un entero entre 0 y 120.";
        } else {
            $edades[] = (int)$raw;
        }
    }

    if (empty($errores)) {
        foreach ($edades as $e) {
            $cat = clasificarEdad($e);
            $resultados[] = ['edad' => $e, 'categoria' => $cat];
            $stats[$cat] = ($stats[$cat] ?? 0) + 1;
        }
    }
}
?>

<div class="card">
  <?= Utilidades::enlaceMenu() ?>
  <h2>👥 Problema #5 — Clasificación de 5 Edades</h2>
  <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.2rem;">
    Ingresa las edades de 5 personas para clasificarlas por categoría etaria.
  </p>

  <form method="POST">
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:.8rem;">
      <?php for ($i = 1; $i <= 5; $i++): ?>
      <div class="form-group">
        <label>Persona <?= $i ?></label>
        <input type="number" name="edad<?= $i ?>" min="0" max="120"
               value="<?= Utilidades::limpiar($_POST["edad{$i}"] ?? '') ?>" required>
      </div>
      <?php endfor; ?>
    </div>
    <?php if (!empty($errores)): ?>
      <div class="alert-error"><?= implode('<br>', array_map('htmlspecialchars', $errores)) ?></div>
    <?php endif; ?>
    <button type="submit" class="btn btn-primary">Clasificar</button>
  </form>

  <?php if (!empty($resultados)): ?>
  <table class="result-table" style="margin-top:1.5rem;">
    <thead><tr><th>#</th><th>Edad</th><th>Categoría</th></tr></thead>
    <tbody>
      <?php foreach ($resultados as $idx => $r): ?>
      <tr>
        <td><?= $idx+1 ?></td>
        <td><?= $r['edad'] ?> años</td>
        <td><span class="badge <?= badgeCategoria($r['categoria']) ?>"><?= $r['categoria'] ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Estadísticas y gráfica -->
  <p style="font-weight:700;font-size:.9rem;color:var(--muted);margin:1.2rem 0 .5rem;">Distribución por categoría</p>
  <div class="bar-chart">
    <?php
    $coloresCat = ['Niño'=>'bar-emerald','Adolescente'=>'bar-cyan','Adulto'=>'bar-indigo','Adulto Mayor'=>'bar-amber'];
    arsort($stats);
    foreach ($stats as $cat => $cnt):
      $pct = round(($cnt / 5) * 100);
      $color = $coloresCat[$cat] ?? 'bar-red';
    ?>
    <div class="bar-row">
      <div class="bar-label"><?= $cat ?></div>
      <div class="bar-track">
        <div class="bar-fill <?= $color ?>" style="width:<?= $pct ?>%"><?= $cnt ?> (<?= $pct ?>%)</div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
