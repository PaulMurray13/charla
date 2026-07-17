<?php
/**
 * Vista parcial: pie de página reutilizable (DRY)
 * Muestra la fecha actual del servidor automáticamente.
 */
function renderFooter(): void { ?>
</main>
<footer style="
  background: linear-gradient(135deg,#1e293b,#0f172a);
  color:#94a3b8;
  text-align:center;
  padding:1.2rem;
  font-size:.85rem;
  margin-top:auto;
">
  <strong style="color:#e2e8f0;">Mini Proyecto #2 — Desarrollo Web VII</strong><br>
  Universidad Tecnológica de Panamá &nbsp;|&nbsp;
  Fecha de ejecución: <strong style="color:#818cf8;"><?= date('d/m/Y H:i:s') ?></strong>
</footer>
</body>
</html>
<?php }
