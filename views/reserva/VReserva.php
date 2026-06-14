<?php

class VReserva
{
  public function actualizar(array $reservas, array $laboratorios, array $docentes, array $tiposReserva, $reservaEditar = null, $error = null)
  {
    $tbody = $this->renderizarTabla($reservas);
    $formulario = $reservaEditar ? $this->renderizarFormularioEditar($reservaEditar, $laboratorios, $docentes, $tiposReserva) : $this->renderizarFormularioCrear($laboratorios, $docentes, $tiposReserva);
    // Si hay error de validación del Proxy, generar HTML de error
    $mensajeError = $error ? '<div class="error-proxy" style="background:#fee;border:1px solid #c00;color:#c00;padding:10px;margin-bottom:15px;border-radius:5px;font-weight:bold;">⚠️ ' . htmlspecialchars($error) . '</div>' : '';
    include __DIR__ . '/index.php';
  }

  private function renderizarTabla(array $reservas)
  {
    $rowData = '';

    if (empty($reservas)) {
      $rowData .= '<tr>';
      $rowData .= '<td colspan="9" style="text-align:center;">No hay reservas registradas.</td>';
      $rowData .= '</tr>';
      return "<tbody>$rowData</tbody>";
    }

    foreach ($reservas as $r) {
      $rowData .= '<tr>';
      $rowData .= '<td>' . htmlspecialchars((string) $r['id']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['fecha']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['hora_inicio']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['hora_fin']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['motivo']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['laboratorio_nombre']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['docente_nombre']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($r['tipo_reserva_nombre']) . '</td>';
      $rowData .= '<td class="acciones">';
      $rowData .= '<a href="index.php?modulo=reserva&accion=editar&id=' . htmlspecialchars((string) $r['id']) . '">Editar</a>';
      $rowData .= '<a href="index.php?modulo=reserva&accion=eliminar&id=' . htmlspecialchars((string) $r['id']) . '" onclick="return confirm(\'¿Está seguro de eliminar esta reserva?\')">Eliminar</a>';
      $rowData .= '</td>';
      $rowData .= '</tr>';
    }
    return "<tbody>$rowData</tbody>";
  }

  private function renderizarSelect(array $items, string $campo, $selectedId = null, string $campoConcatenar = ''): string
  {
    $options = '<option value="">-- Seleccionar --</option>';
    foreach ($items as $item) {
      $selected = ($selectedId !== null && $selectedId == $item['id']) ? 'selected' : '';
      $label = $campoConcatenar ? htmlspecialchars($item[$campo] . ' ' . $item[$campoConcatenar]) : htmlspecialchars($item[$campo]);
      $options .= '<option value="' . htmlspecialchars((string) $item['id']) . '" ' . $selected . '>' . $label . '</option>';
    }
    return $options;
  }

  public function renderizarFormularioCrear(array $laboratorios, array $docentes, array $tiposReserva): string
  {
    $selectLabs = $this->renderizarSelect($laboratorios, 'nombre');
    $selectDocs = $this->renderizarSelect($docentes, 'nombre', null, 'apellido');
    $selectTipos = $this->renderizarSelect($tiposReserva, 'nombre');

    return <<<HTML
    <div class="card">
      <h3>Crear Reserva</h3>
      <form method="POST" action="index.php?modulo=reserva&accion=guardar">
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" required>
        <label for="hora_inicio">Hora Inicio:</label>
        <input type="time" name="hora_inicio" id="hora_inicio" required>
        <label for="hora_fin">Hora Fin:</label>
        <input type="time" name="hora_fin" id="hora_fin" required>
        <label for="motivo">Motivo:</label>
        <input type="text" name="motivo" id="motivo">
        <label for="laboratorio_id">Laboratorio:</label>
        <select name="laboratorio_id" id="laboratorio_id" required>
          $selectLabs
        </select>
        <label for="docente_id">Docente:</label>
        <select name="docente_id" id="docente_id" required>
          $selectDocs
        </select>
        <label for="tipo_reserva_id">Tipo de Reserva:</label>
        <select name="tipo_reserva_id" id="tipo_reserva_id" required>
          $selectTipos
        </select>
        <div class="botones">
          <button type="submit">Guardar</button>
        </div>
      </form>
    </div>
    HTML;
  }

  public function renderizarFormularioEditar(array $r, array $laboratorios, array $docentes, array $tiposReserva): string
  {
    $id = htmlspecialchars((string) $r['id']);
    $fecha = htmlspecialchars($r['fecha']);
    $horaInicio = htmlspecialchars($r['hora_inicio']);
    $horaFin = htmlspecialchars($r['hora_fin']);
    $motivo = htmlspecialchars($r['motivo']);
    $selectLabs = $this->renderizarSelect($laboratorios, 'nombre', $r['laboratorio_id']);
    $selectDocs = $this->renderizarSelect($docentes, 'nombre', $r['docente_id'], 'apellido');
    $selectTipos = $this->renderizarSelect($tiposReserva, 'nombre', $r['tipo_reserva_id']);

    return <<<HTML
    <div class="card">
      <h3>Editar Reserva</h3>
      <form method="POST" action="index.php?modulo=reserva&accion=actualizar">
        <input type="hidden" name="id" value="$id">
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="$fecha" required>
        <label for="hora_inicio">Hora Inicio:</label>
        <input type="time" name="hora_inicio" id="hora_inicio" value="$horaInicio" required>
        <label for="hora_fin">Hora Fin:</label>
        <input type="time" name="hora_fin" id="hora_fin" value="$horaFin" required>
        <label for="motivo">Motivo:</label>
        <input type="text" name="motivo" id="motivo" value="$motivo">
        <label for="laboratorio_id">Laboratorio:</label>
        <select name="laboratorio_id" id="laboratorio_id" required>
          $selectLabs
        </select>
        <label for="docente_id">Docente:</label>
        <select name="docente_id" id="docente_id" required>
          $selectDocs
        </select>
        <label for="tipo_reserva_id">Tipo de Reserva:</label>
        <select name="tipo_reserva_id" id="tipo_reserva_id" required>
          $selectTipos
        </select>
        <div class="botones">
          <button type="submit">Actualizar</button>
          <a href="index.php?modulo=reserva&accion=index" class="btn-cancelar">Cancelar</a>
        </div>
      </form>
    </div>
    HTML;
  }
}
