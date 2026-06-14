<?php

class VLaboratorio
{
  public function actualizar(array $laboratorios, $laboratorioEditar = null)
  {
    $tbody = $this->renderizarTabla($laboratorios);
    $formulario = $laboratorioEditar ? $this->renderizarFormularioEditar($laboratorioEditar) : $this->renderizarFormularioCrear();
    include __DIR__ . '/index.php';
  }

  private function renderizarTabla(array $laboratorios)
  {
    $rowData = '';

    if (empty($laboratorios)) {
      $rowData .= '<tr>';
      $rowData .= '<td colspan="6" style="text-align:center;">No hay laboratorios registrados.</td>';
      $rowData .= '</tr>';
      return "<tbody>$rowData</tbody>";
    }

    foreach ($laboratorios as $lab) {
      $rowData .= '<tr>';
      $rowData .= '<td>' . htmlspecialchars((string) $lab['id']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($lab['nombre']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars((string) $lab['capacidad']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($lab['ubicacion']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($lab['descripcion']) . '</td>';
      $rowData .= '<td class="acciones">';
      $rowData .= '<a href="index.php?modulo=laboratorio&accion=editar&id=' . htmlspecialchars((string) $lab['id']) . '">Editar</a>';
      $rowData .= '<a href="index.php?modulo=laboratorio&accion=eliminar&id=' . htmlspecialchars((string) $lab['id']) . '" onclick="return confirm(\'¿Está seguro de eliminar este laboratorio?\')">Eliminar</a>';
      $rowData .= '</td>';
      $rowData .= '</tr>';
    }
    return "<tbody>$rowData</tbody>";
  }

  public function renderizarFormularioCrear(): string
  {
    return <<<HTML
    <div class="card">
      <h3>Crear Laboratorio</h3>
      <form method="POST" action="index.php?modulo=laboratorio&accion=guardar">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
        <label for="capacidad">Capacidad:</label>
        <input type="number" name="capacidad" id="capacidad" required>
        <label for="ubicacion">Ubicación:</label>
        <input type="text" name="ubicacion" id="ubicacion">
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion"></textarea>
        <div class="botones">
          <button type="submit">Guardar</button>
        </div>
      </form>
    </div>
    HTML;
  }

  public function renderizarFormularioEditar(array $lab): string
  {
    $id = htmlspecialchars((string) $lab['id']);
    $nombre = htmlspecialchars($lab['nombre']);
    $capacidad = htmlspecialchars((string) $lab['capacidad']);
    $ubicacion = htmlspecialchars($lab['ubicacion']);
    $descripcion = htmlspecialchars($lab['descripcion']);

    return <<<HTML
    <div class="card">
      <h3>Editar Laboratorio</h3>
      <form method="POST" action="index.php?modulo=laboratorio&accion=actualizar">
        <input type="hidden" name="id" value="$id">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="$nombre" required>
        <label for="capacidad">Capacidad:</label>
        <input type="number" name="capacidad" id="capacidad" value="$capacidad" required>
        <label for="ubicacion">Ubicación:</label>
        <input type="text" name="ubicacion" id="ubicacion" value="$ubicacion">
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion">$descripcion</textarea>
        <div class="botones">
          <button type="submit">Actualizar</button>
          <a href="index.php?modulo=laboratorio&accion=index" class="btn-cancelar">Cancelar</a>
        </div>
      </form>
    </div>
    HTML;
  }
}
