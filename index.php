<?php
require_once __DIR__ . '/utils/Utilidades.php';
require_once __DIR__ . '/views/header.php';
require_once __DIR__ . '/views/footer.php';

renderHeader('Menú Principal');
?>

<div class="card">
  <h2>📋 Selecciona un Problema</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem;margin-top:.5rem;">
    <?php
    $problemas = [
      1 => ['Media, Desviación, Min, Max', '📊'],
      2 => ['Suma del 1 al 1,000',         '➕'],
      3 => ['Múltiplos de 4',              '✖️'],
      4 => ['Pares e Impares 1–200',       '🔢'],
      5 => ['Clasificación de Edades',     '👥'],
      6 => ['Presupuesto Hospitalario',    '🏥'],
      7 => ['Calculadora Estadística',     '📈'],
      8 => ['Estación del Año',            '🌸'],
      9 => ['Primeras 15 Potencias',       '⚡'],
    ];
    foreach ($problemas as $num => $info):
      [$titulo, $icono] = $info;
    ?>
    <a href="problema<?= $num ?>.php" style="
      display:flex; align-items:center; gap:.8rem;
      background:linear-gradient(135deg,#f8fafc,#f1f5f9);
      border:1.5px solid #e2e8f0; border-radius:10px;
      padding:1rem 1.2rem; text-decoration:none; color:#1e293b;
      font-weight:600; font-size:.95rem; transition:all .2s;
    "
    onmouseover="this.style.borderColor='#4f46e5';this.style.background='linear-gradient(135deg,#ede9fe,#e0e7ff)'"
    onmouseout="this.style.borderColor='#e2e8f0';this.style.background='linear-gradient(135deg,#f8fafc,#f1f5f9)'">
      <span style="font-size:1.5rem;"><?= $icono ?></span>
      <span><small style="color:#94a3b8;font-weight:400;font-size:.75rem;">Problema #<?= $num ?></small><br><?= htmlspecialchars($titulo) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<?php renderFooter(); ?>
