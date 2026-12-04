<?php
require 'config.php';
$titulo = 'Intranet';
$activo = 'login';
require 'cabecera.php';
?>
      <nav class="breadcrumb">
        <a class="breadcrumb-item" href="index.html">Inicio</a>
        <span class="breadcrumb-item active">Intranet</span>
      </nav>

      <h2>Acceso a la intranet del módulo</h2>
      <hr>

      <div class="row">
        <div class="col-md-6">
          <form method="post" action="login.php">
            <div class="form-group">
              <label for="usuario">Usuario</label>
              <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Introduce tu usuario">
            </div>
            <div class="form-group">
              <label for="password">Contraseña</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña">
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-box-arrow-in-right"></i> Entrar</button>
          </form>
        </div>
      </div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = $_POST['usuario']  ?? '';
    $password = $_POST['password'] ?? '';

    // VULNERABLE: los datos del usuario se concatenan directamente en la consulta
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password'";
    mostrar_sql($sql);

    $res = mysqli_query($conn, $sql);
    if (!$res) {
        mostrar_error_sql($conn);
    } elseif ($fila = mysqli_fetch_assoc($res)) {
        echo '<div class="alert alert-success"><i class="bi bi-check-circle"></i> Bienvenido/a, <strong>'
           . htmlspecialchars($fila['nombre']) . '</strong></div>';
        echo '<table class="table table-sm">'
           . '<tr><th>Usuario</th><td>' . htmlspecialchars($fila['usuario']) . '</td></tr>'
           . '<tr><th>Email</th><td>'   . htmlspecialchars($fila['email'])   . '</td></tr>'
           . '<tr><th>Rol</th><td>'     . htmlspecialchars($fila['rol'])     . '</td></tr>'
           . '<tr><th>Saldo</th><td>'   . htmlspecialchars($fila['saldo'])   . ' €</td></tr>'
           . '</table>';
    } else {
        echo '<div class="alert alert-danger">Usuario o contraseña incorrectos.</div>';
    }
}

require 'pie.php';
