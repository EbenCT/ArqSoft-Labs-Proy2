<?php

class VDocente
{
  public function actualizar(array $docentes, $docenteEditar = null)
  {
    $tbody = $this->renderizarTabla($docentes);
    $formulario = $docenteEditar ? $this->renderizarFormularioEditar($docenteEditar) : $this->renderizarFormularioCrear();
    include __DIR__ . '/index.php';
  }

  private function renderizarTabla(array $docentes)
  {
    $rowData = '';

    if (empty($docentes)) {
      $rowData .= '<tr>';
      $rowData .= '<td colspan="6" style="text-align:center;">No hay docentes registrados.</td>';
      $rowData .= '</tr>';
      return "<tbody>$rowData</tbody>";
    }

    foreach ($docentes as $doc) {
      $rowData .= '<tr>';
      $rowData .= '<td>' . htmlspecialchars((string) $doc['id']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($doc['nombre']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($doc['apellido']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($doc['telefono']) . '</td>';
      $rowData .= '<td>' . htmlspecialchars($doc['email']) . '</td>';
      $rowData .= '<td class="acciones">';
      $rowData .= '<a href="index.php?modulo=docente&accion=editar&id=' . htmlspecialchars((string) $doc['id']) . '">Editar</a>';
      $rowData .= '<a href="index.php?modulo=docente&accion=eliminar&id=' . htmlspecialchars((string) $doc['id']) . '" onclick="return confirm(\'¿Está seguro de eliminar este docente?\')">Eliminar</a>';
      $rowData .= '</td>';
      $rowData .= '</tr>';
    }
    return "<tbody>$rowData</tbody>";
  }

  public function renderizarFormularioCrear(): string
  {
    return <<<HTML
    <div class="card">
      <h3>Crear Docente</h3>
      <form method="POST" action="index.php?modulo=docente&accion=guardar">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" id="apellido" required>
        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" id="telefono">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email">
        <div class="botones">
          <button type="submit">Guardar</button>
        </div>
      </form>
    </div>
    HTML;
  }

  public function renderizarFormularioEditar(array $doc): string
  {
    $id = htmlspecialchars((string) $doc['id']);
    $nombre = htmlspecialchars($doc['nombre']);
    $apellido = htmlspecialchars($doc['apellido']);
    $telefono = htmlspecialchars($doc['telefono']);
    $email = htmlspecialchars($doc['email']);

    return <<<HTML
    <div class="card">
      <h3>Editar Docente</h3>
      <form method="POST" action="index.php?modulo=docente&accion=actualizar">
        <input type="hidden" name="id" value="$id">
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="$nombre" required>
        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" id="apellido" value="$apellido" required>
        <label for="telefono">Teléfono:</label>
        <input type="text" name="telefono" id="telefono" value="$telefono">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="$email">
        <div class="botones">
          <button type="submit">Actualizar</button>
          <a href="index.php?modulo=docente&accion=index" class="btn-cancelar">Cancelar</a>
        </div>
      </form>
    </div>
    HTML;
  }
}
