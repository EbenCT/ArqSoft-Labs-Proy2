<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Salas de Cómputo - Inicio</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .dashboard {
      text-align: center;
      padding: 40px 20px;
    }
    .dashboard h1 {
      color: #2c3e50;
      margin-bottom: 10px;
      font-size: 2em;
    }
    .dashboard p {
      color: #666;
      margin-bottom: 40px;
      font-size: 1.1em;
    }
    .modulos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      max-width: 900px;
      margin: 0 auto;
    }
    .modulo-card {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 30px 20px;
      text-decoration: none;
      color: #333;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .modulo-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .modulo-card .icono {
      font-size: 2.5em;
      margin-bottom: 15px;
    }
    .modulo-card h3 {
      margin: 0 0 8px 0;
      color: #2c3e50;
      font-size: 1.2em;
    }
    .modulo-card span {
      color: #888;
      font-size: 0.9em;
    }
    .modulo-card.nivel1 { border-top: 4px solid #3498db; }
    .modulo-card.nivel2 { border-top: 4px solid #e67e22; }
    .modulo-card.nivel3 { border-top: 4px solid #e74c3c; }
  </style>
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
    <div class="dashboard">
      <h1>Sistema de Gestión de Salas de Cómputo</h1>
      <p>Seleccione un módulo para comenzar</p>

      <div class="modulos-grid">

        <a href="index.php?modulo=laboratorio&accion=index" class="modulo-card nivel1">
          <div class="icono">🖥️</div>
          <h3>Laboratorios</h3>
          <span>CU1 - Nivel 1</span>
        </a>

        <a href="index.php?modulo=docente&accion=index" class="modulo-card nivel1">
          <div class="icono">👨‍🏫</div>
          <h3>Docentes</h3>
          <span>CU2 - Nivel 1</span>
        </a>

        <a href="index.php?modulo=tipo_reserva&accion=index" class="modulo-card nivel1">
          <div class="icono">🏷️</div>
          <h3>Tipo Reserva</h3>
          <span>CU3 - Nivel 1</span>
        </a>

        <a href="index.php?modulo=mantenimiento&accion=index" class="modulo-card nivel2">
          <div class="icono">🔧</div>
          <h3>Mantenimientos</h3>
          <span>CU4 - Nivel 2</span>
        </a>

        <a href="index.php?modulo=reserva&accion=index" class="modulo-card nivel3">
          <div class="icono">📅</div>
          <h3>Reservas</h3>
          <span>CU5 - Nivel 3</span>
        </a>

      </div>
    </div>
  </div>

</body>
</html>
