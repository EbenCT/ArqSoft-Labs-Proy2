<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Salas de Cómputo - Mantenimientos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Navbar -->
  <nav>
    <a href="index.php">Inicio</a>
    <a href="index.php?modulo=laboratorio&accion=index">Laboratorios</a>
    <a href="index.php?modulo=docente&accion=index">Docentes</a>
    <a href="index.php?modulo=tipo_reserva&accion=index">Tipo Reserva</a>
    <a href="index.php?modulo=mantenimiento&accion=index">Mantenimientos</a>
    <a href="index.php?modulo=reserva&accion=index">Reservas</a>
  </nav>

  <div class="contenedor">
    <h2>Gestión de Mantenimientos</h2>

    <!-- Formulario renderizado por VMantenimiento -->
    <?= $formulario ?>

    <!-- Tabla de mantenimientos -->
    <div class="card">
      <h3>Lista de Mantenimientos</h3>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Laboratorio</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <?= $tbody ?>
      </table>
    </div>
  </div>

</body>
</html>
