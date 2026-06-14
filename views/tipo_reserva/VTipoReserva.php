<?php

class VTipoReserva
{
  public function actualizar(array $tipos, $tipoEditar = null)
  {
    $tbody = $this->renderizarTabla($tipos);
    $formulario = $tipoEditar ? $this->renderizarFormularioEditar($tipoEditar) : $this->renderizarFormularioCrear();
    include __DIR__ . '/index.php';
  }

  private function renderizarTabla(array $tipos)
  {
    $rowData = '';

    if (empty($tipos)) {
      $rowData .= '<tr>';
      $rowData .= '<td colspan="3" style="text-align:center;">No hay tipos de reserva registrados.</td>';
      $rowData .= '</tr>';
      return "<tbody>$rowData</tbody>";
    }

    foreach ($tipos as $tipo) {
      $rowData .= '<tr>';
      $rowData .= '<td>' . htmlspecialchars((string) $tipo['id']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($tipo['nombre']) . '</td>';
      $rowData .= '<td class="acciones">';
      $rowData .= '<a href="index.php?modulo=tipo_reserva&accion=editar&id=' . htmlspecialchars((string) $tipo['id']) . '">Editar</a>';
      $rowData .= '<a href="index.php?modulo=tipo_reserva&accion=eliminar&id=' . htmlspecialchars((string) $tipo['id']) . '" onclick="return confirm(\'¿Está seguro de eliminar este tipo de reserva?\')">Eliminar</a>';
      $rowData .= '</td>';
      $rowData .= '</tr>';
    }
    return "<tbody>$rowData</tbody>";
  }

  public function renderizarFormularioCrear(): string
  {
    return <<<HTML
    <div class="card">
      <h3>Crear Tipo de Reserva</h3>
      <form method="POST" action="index.php?modulo=tipo_reserva&accion=guardar">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
        <div class="botones">
          <button type="submit">Guardar</button>
        </div>
      </form>
    </div>
    HTML;
  }

  public function renderizarFormularioEditar(array $tipo): string
  {
    $id = htmlspecialchars((string) $tipo['id']);
    $nombre = htmlspecialchars($tipo['nombre']);

    return <<<HTML
    <div class="card">
      <h3>Editar Tipo de Reserva</h3>
      <form method="POST" action="index.php?modulo=tipo_reserva&accion=actualizar">
        <input type="hidden" name="id" value="$id">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="$nombre" required>
        <div class="botones">
          <button type="submit">Actualizar</button>
          <a href="index.php?modulo=tipo_reserva&accion=index" class="btn-cancelar">Cancelar</a>
        </div>
      </form>
    </div>
    HTML;
  }
}
