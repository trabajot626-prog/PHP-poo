<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- TODO 27a: Cambia el título por el nombre de tu app -->
  <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' — ' : '' ?>Flota · Práctica POO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    /* TODO 27b: Define la variable de color de tu app */
    :root { --color: #0b3d91; }
    body { background: #f0f2f5; }
    .navbar { background: var(--color) !important; }
    .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    code.i { background: #1e2a35; color: #79c0ff; padding: 2px 6px; border-radius: 4px; font-size:.88em; }
  </style>
</head>
<body>

<!-- TODO 27c: Crea el navbar con el nombre de tu empresa, links y un badge "POO Demo" -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <?php
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath = str_contains($scriptName, '/pages/') ? '..' : '.';
    ?>
    <a class="navbar-brand fw-bold" href="<?= htmlspecialchars($basePath . '/index.php') ?>">
      <i class="fas fa-truck-moving me-2"></i>Transporte Andino S.A.S.
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Alternar navegacion">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($basePath . '/index.php') ?>">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($basePath . '/pages/flota.php') ?>">Flota</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($basePath . '/pages/detalle.php?tipo=auto') ?>">Detalle</a></li>
        <li class="nav-item ms-lg-3"><span class="badge text-bg-warning">POO Demo</span></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
