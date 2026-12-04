<?php
// Configuración de la conexión
$DB_HOST = 'localhost';
$DB_USER = 'labuser';
$DB_PASS = 'labpass';
$DB_NAME = 'labsqli';

// Desactivamos las excepciones de mysqli para poder mostrar el error en pantalla
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Error de conexión: ' . htmlspecialchars(mysqli_connect_error()));
}
mysqli_set_charset($conn, 'utf8mb4');

// Pinta la consulta ejecutada (útil en clase para ver qué está pasando)
function mostrar_sql($sql) {
    echo '<div class="alert alert-warning mt-4 small"><i class="bi bi-terminal"></i> '
        . '<strong>Consulta ejecutada:</strong><br><code class="text-dark">'
        . htmlspecialchars($sql) . '</code></div>';
}

function mostrar_error_sql($conn) {
    echo '<div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> '
        . '<strong>Error SQL:</strong> ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
}
