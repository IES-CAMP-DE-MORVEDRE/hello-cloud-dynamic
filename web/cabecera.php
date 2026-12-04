<?php
// Cabecera común con la apariencia de la web de la asignatura.
// Antes de incluirla, define $titulo y $activo ('login' o 'buscar').
$titulo = $titulo ?? 'Intranet';
$activo = $activo ?? '';
?>
<!doctype html>
<html lang="es">
  <head>
    <title><?= htmlspecialchars($titulo) ?> - Introducción a la Nube Pública</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/styles.css" type="text/css">
  </head>

  <body>
    <header>
      <nav class="navbar navbar-expand-sm navbar-light bg-light">
        <div class="container">
          <a class="navbar-brand" href="index.html">
            <img src="assets/images/space.png" height="32" alt="space">
            IES Camp de Morvedre
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item"><a class="nav-link" href="presencial.html">Presencial</a></li>
              <li class="nav-item"><a class="nav-link" href="semipresencial.html">Semipresencial</a></li>
              <li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
              <li class="nav-item<?= $activo === 'buscar' ? ' active' : '' ?>"><a class="nav-link" href="buscar.php">Directorio</a></li>
            </ul>
            <a class="btn btn-sm <?= $activo === 'login' ? 'btn-success' : 'btn-outline-success' ?>" href="login.php">
              <i class="bi bi-person-circle"></i> Intranet
            </a>
          </div>
        </div>
      </nav>
    </header>

    <main class="container mt-4">
