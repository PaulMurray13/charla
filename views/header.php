<?php
/**
 * Vista parcial: cabecera HTML reutilizable (DRY)
 * @param string $titulo Título de la página
 */
function renderHeader(string $titulo = 'Mini Proyecto #2'): void { ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> | Desarrollo Web VII</title>
  <style>
    /* ── Reset & Base ─────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --primary:   #4f46e5;
      --primary-d: #3730a3;
      --accent:    #06b6d4;
      --success:   #10b981;
      --danger:    #ef4444;
      --warning:   #f59e0b;
      --bg:        #f1f5f9;
      --card:      #ffffff;
      --text:      #1e293b;
      --muted:     #64748b;
      --border:    #e2e8f0;
      --radius:    12px;
      --shadow:    0 4px 24px rgba(0,0,0,.08);
    }
    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    /* ── Header ──────────────────────────────────────── */
    header {
      background: linear-gradient(135deg, var(--primary), var(--primary-d));
      color: #fff;
      padding: 1.5rem 2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 2px 12px rgba(79,70,229,.3);
    }
    header .logo { font-size: 2rem; }
    header h1 { font-size: 1.25rem; font-weight: 700; line-height: 1.3; }
    header p  { font-size: .8rem; opacity: .85; }
    /* ── Main ────────────────────────────────────────── */
    main {
      flex: 1;
      max-width: 900px;
      width: 100%;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    /* ── Card ────────────────────────────────────────── */
    .card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 2rem;
      margin-bottom: 1.5rem;
    }
    .card h2 {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 1.2rem;
      padding-bottom: .5rem;
      border-bottom: 2px solid var(--border);
    }
    /* ── Formulario ──────────────────────────────────── */
    .form-group { margin-bottom: 1rem; }
    .form-group label {
      display: block;
      font-size: .875rem;
      font-weight: 600;
      margin-bottom: .35rem;
      color: var(--muted);
    }
    .form-group input[type="number"],
    .form-group input[type="date"],
    .form-group input[type="text"] {
      width: 100%;
      padding: .6rem .9rem;
      border: 1.5px solid var(--border);
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color .2s;
      background: #f8fafc;
    }
    .form-group input:focus {
      outline: none;
      border-color: var(--primary);
      background: #fff;
    }
    /* ── Botones ─────────────────────────────────────── */
    .btn {
      display: inline-block;
      padding: .6rem 1.4rem;
      border-radius: 8px;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: transform .15s, box-shadow .15s;
    }
    .btn:hover  { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
    .btn:active { transform: translateY(0); }
    .btn-primary  { background: var(--primary);  color: #fff; }
    .btn-primary:hover { background: var(--primary-d); }
    .btn-success  { background: var(--success);  color: #fff; }
    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      padding: .5rem 1.1rem;
      background: var(--bg);
      color: var(--primary);
      border: 1.5px solid var(--primary);
      border-radius: 8px;
      font-weight: 600;
      font-size: .875rem;
      text-decoration: none;
      transition: background .2s;
      margin-bottom: 1.2rem;
    }
    .btn-back:hover { background: var(--primary); color: #fff; }
    /* ── Tabla de resultados ─────────────────────────── */
    .result-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }
    .result-table th, .result-table td {
      padding: .65rem 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }
    .result-table th {
      background: #f8fafc;
      font-size: .8rem;
      text-transform: uppercase;
      letter-spacing: .05em;
      color: var(--muted);
    }
    .result-table tr:last-child td { border-bottom: none; }
    /* ── Resultado destacado ─────────────────────────── */
    .result-box {
      background: linear-gradient(135deg, #ede9fe, #e0e7ff);
      border-left: 4px solid var(--primary);
      border-radius: 8px;
      padding: 1rem 1.2rem;
      margin-top: 1rem;
    }
    .result-box p { font-size: 1rem; margin-bottom: .3rem; }
    .result-box strong { color: var(--primary-d); font-size: 1.1rem; }
    /* ── Alerta de error ─────────────────────────────── */
    .alert-error {
      background: #fef2f2;
      border-left: 4px solid var(--danger);
      color: #b91c1c;
      border-radius: 8px;
      padding: .8rem 1rem;
      margin-top: .8rem;
      font-size: .9rem;
    }
    /* ── Badge ───────────────────────────────────────── */
    .badge {
      display: inline-block;
      padding: .2rem .6rem;
      border-radius: 99px;
      font-size: .75rem;
      font-weight: 700;
    }
    .badge-blue   { background:#dbeafe; color:#1d4ed8; }
    .badge-green  { background:#dcfce7; color:#15803d; }
    .badge-orange { background:#ffedd5; color:#c2410c; }
    .badge-red    { background:#fee2e2; color:#b91c1c; }
    .badge-purple { background:#ede9fe; color:#6d28d9; }
    /* ── Gráfica de barras CSS ───────────────────────── */
    .bar-chart { margin-top: 1rem; }
    .bar-row { display: flex; align-items: center; gap: .7rem; margin-bottom: .6rem; font-size: .85rem; }
    .bar-label { width: 130px; text-align: right; color: var(--muted); font-weight: 600; flex-shrink: 0; }
    .bar-track { flex: 1; background: var(--border); border-radius: 99px; height: 22px; overflow: hidden; }
    .bar-fill  { height: 100%; border-radius: 99px; display: flex; align-items: center; padding-left: .5rem;
                 color: #fff; font-size: .75rem; font-weight: 700; transition: width .6s ease; }
    .bar-indigo  { background: var(--primary); }
    .bar-cyan    { background: var(--accent); }
    .bar-emerald { background: var(--success); }
    .bar-amber   { background: var(--warning); }
    .bar-red     { background: var(--danger); }
    /* ── Pie chart SVG ───────────────────────────────── */
    .pie-wrap { display: flex; align-items: center; gap: 2rem; flex-wrap: wrap; margin-top: 1rem; }
    .pie-legend { display: flex; flex-direction: column; gap: .5rem; }
    .pie-legend-item { display: flex; align-items: center; gap: .5rem; font-size: .875rem; }
    .pie-dot { width: 14px; height: 14px; border-radius: 3px; }
    /* ── Grid de potencias ───────────────────────────── */
    .pow-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px,1fr)); gap: .7rem; margin-top: 1rem; }
    .pow-card {
      background: linear-gradient(135deg, #f0f4ff, #e0e7ff);
      border-radius: 10px;
      padding: .8rem;
      text-align: center;
    }
    .pow-card .exp  { font-size: .75rem; color: var(--muted); }
    .pow-card .val  { font-size: 1.1rem; font-weight: 700; color: var(--primary-d); word-break: break-all; }
    /* ── Estación ────────────────────────────────────── */
    .season-box { text-align: center; padding: 1.5rem; border-radius: var(--radius); margin-top: 1rem; }
    .season-icon { font-size: 4rem; }
    .season-name { font-size: 1.8rem; font-weight: 800; margin-top: .5rem; }
  </style>
</head>
<body>
<header>
  <div class="logo">🧮</div>
  <div>
    <h1><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Universidad Tecnológica de Panamá · Desarrollo Web VII · Ing. Irina Fong</p>
  </div>
</header>
<main>
<?php }
