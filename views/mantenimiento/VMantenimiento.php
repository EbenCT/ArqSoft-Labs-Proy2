<?php

class VMantenimiento
{
  public function actualizar(array $mantenimientos, array $laboratorios, $mantenimientoEditar = null)
  {
    $tbody = $this->renderizarTabla($mantenimientos);
    $formulario = $mantenimientoEditar ? $this->renderizarFormularioEditar($mantenimientoEditar, $laboratorios) : $this->renderizarFormularioCrear($laboratorios);
    include __DIR__ . '/index.php';
  }

  private function renderizarTabla(array $mantenimientos)
  {
    $rowData = '';

    if (empty($mantenimientos)) {
      $rowData .= '<tr>';
      $rowData .= '<td colspan="6" style="text-align:center;">No hay mantenimientos registrados.</td>';
      $rowData .= '</tr>';
      return "<tbody>$rowData</tbody>";
    }

    foreach ($mantenimientos as $m) {
      $rowData .= '<tr>';
      $rowData .= '<td>' . htmlspecialchars((string) $m['id']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($m['fecha']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($m['descripcion']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($m['estado']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($m['laboratorio_nombre'] ?? '') . '</td>';
      $rowData .= '<td class="acciones">';
      $rowData .= '<a href="index.php?modulo=mantenimiento&accion=editar&id=' . htmlspecialchars((string) $m['id']) . '">Editar</a>';
      $rowData .= '<a href="index.php?modulo=mantenimiento&accion=eliminar&id=' . htmlspecialchars((string) $m['id']) . '" onclick="return confirm(\'¿Está seguro de eliminar este mantenimiento?\')">Eliminar</a>';
      $rowData .= '</td>';
      $rowData .= '</tr>';
    }
    return "<tbody>$rowData</tbody>";
  }

  private function renderizarSelectLaboratorios(array $laboratorios, $selectedId = null): string
  {
    $options = '<option value="">-- Seleccionar --</option>';
    foreach ($laboratorios as $lab) {
      $selected = ($selectedId !== null && $selectedId == $lab['id']) ? 'selected' : '';
      $options .= '<option value="' . htmlspecialchars((string) $lab['id']) . '" ' . $selected . '>' . htmlspecialchars($lab['nombre']) . '</option>';
    }
    return $options;
  }

  public function renderizarFormularioCrear(array $laboratorios): string
  {
    $selectLabs = $this->renderizarSelectLaboratorios($laboratorios);

    return <<<HTML
    <div class="card">
      <h3>Crear Mantenimiento</h3>
      <form method="POST" action="index.php?modulo=mantenimiento&accion=guardar">
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" required>
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion"></textarea>
        <label for="estado">Estado:</label>
        <select name="estado" id="estado" required>
          <option value="">-- Seleccionar --</option>
          <option value="Pendiente">Pendiente</option>
          <option value="En progreso">En progreso</option>
          <option value="Completado">Completado</option>
        </select>
        <label for="laboratorio_id">Laboratorio:</label>
        <select name="laboratorio_id" id="laboratorio_id" required>
          $selectLabs
        </select>
        <div class="botones">
          <button type="submit">Guardar</button>
        </div>
      </form>
    </div>
    HTML;
  }

  public function renderizarFormularioEditar(array $m, array $laboratorios): string
  {
    $id = htmlspecialchars((string) $m['id']);
    $fecha = htmlspecialchars($m['fecha']);
    $descripcion = htmlspecialchars($m['descripcion']);
    $estado = $m['estado'];
    $selectLabs = $this->renderizarSelectLaboratorios($laboratorios, $m['laboratorio_id']);

    $selPendiente = $estado === 'Pendiente' ? 'selected' : '';
    $selProgreso = $estado === 'En progreso' ? 'selected' : '';
    $selCompletado = $estado === 'Completado' ? 'selected' : '';

    return <<<HTML
    <div class="card">
      <h3>Editar Mantenimiento</h3>
      <form method="POST" action="index.php?modulo=mantenimiento&accion=actualizar">
        <input type="hidden" name="id" value="$id">
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="$fecha" required>
        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" id="descripcion">$descripcion</textarea>
        <label for="estado">Estado:</label>
        <select name="estado" id="estado" required>
          <option value="">-- Seleccionar --</option>
          <option value="Pendiente" $selPendiente>Pendiente</option>
          <option value="En progreso" $selProgreso>En progreso</option>
          <option value="Completado" $selCompletado>Completado</option>
        </select>
        <label for="laboratorio_id">Laboratorio:</label>
        <select name="laboratorio_id" id="laboratorio_id" required>
          $selectLabs
        </select>
        <div class="botones">
          <button type="submit">Actualizar</button>
          <a href="index.php?modulo=mantenimiento&accion=index" class="btn-cancelar">Cancelar</a>
        </div>
      </form>
    </div>
    HTML;
  }
}
