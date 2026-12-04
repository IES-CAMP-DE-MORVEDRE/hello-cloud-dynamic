<?php
require 'config.php';
$titulo = 'Directorio';
$activo = 'buscar';
require 'cabecera.php';
?>
      <nav class="breadcrumb">
        <a class="breadcrumb-item" href="index.html">Inicio</a>
        <span class="breadcrumb-item active">Directorio</span>
      </nav>

      <h2>Directorio del módulo</h2>
      <hr>
      <p>Busca a profesorado y alumnado por nombre. Solo se muestran nombre, correo y rol.</p>

      <form method="get" action="buscar.php" class="form-inline mb-3">
        <input type="text" class="form-control mr-2" name="q" placeholder="Nombre o apellido"
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <button type="submit" class="btn btn-success"><i class="bi bi-search"></i> Buscar</button>
      </form>

<?php
if (isset($_GET['q'])) {
    $q = $_GET['q'];

    // VULNERABLE: el parámetro GET se concatena sin filtrar
    $sql = "SELECT nombre, email, rol FROM usuarios WHERE nombre LIKE '%$q%'";
    mostrar_sql($sql);

    $res = mysqli_query($conn, $sql);
    if (!$res) {
        mostrar_error_sql($conn);
    } else {
        echo '<table class="table table-striped table-sm"><thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th></tr></thead><tbody>';
        while ($f = mysqli_fetch_row($res)) {
            echo '<tr><td>' . htmlspecialchars($f[0]) . '</td><td>'
               . htmlspecialchars($f[1]) . '</td><td>'
               . htmlspecialchars($f[2]) . '</td></tr>';
        }
        echo '</tbody></table><p class="text-muted">' . mysqli_num_rows($res) . ' resultado(s).</p>';
    }
}

require 'pie.php';
