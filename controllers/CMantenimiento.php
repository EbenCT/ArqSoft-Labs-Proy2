<?php

require_once __DIR__ . '/ProcessDelete.php';
require_once __DIR__ . '/ProcessDeleteMantenimiento.php';
require_once __DIR__ . '/../models/MMantenimiento.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../views/mantenimiento/VMantenimiento.php';

/**
 * Controlador CMantenimiento — Usa Patrón Template Method (por composición)
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Relación: Asociación (TIENE UN ProcessDelete como atributo tipado)
 * 
 * El controlador NO hereda de ninguna clase abstracta. En su lugar,
 * posee un atributo $processDelete de tipo ProcessDelete que se instancia
 * con la clase concreta ProcessDeleteMantenimiento.
 * El método eliminar() delega la eliminación al processDelete y luego
 * refresca la vista con la lista actualizada.
 */
class CMantenimiento
{
  private MMantenimiento $modelo;
  private MLaboratorio $modeloLab;
  private VMantenimiento $vista;
  private ProcessDelete $processDelete;

  public function __construct()
  {
    $this->modelo = new MMantenimiento();
    $this->modeloLab = new MLaboratorio();
    $this->vista = new VMantenimiento();
    $this->processDelete = new ProcessDeleteMantenimiento();
  }

  public function index()
  {
    $mantenimientos = $this->modelo->obtenerMantenimientos();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($mantenimientos, $laboratorios);
  }

  public function guardar()
  {
    $datos = [
      'fecha'          => $_POST['fecha'],
      'descripcion'    => $_POST['descripcion'],
      'estado'         => $_POST['estado'],
      'laboratorio_id' => (int) $_POST['laboratorio_id']
    ];
    $this->modelo->guardarMantenimiento($datos);
    $mantenimientos = $this->modelo->obtenerMantenimientos();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($mantenimientos, $laboratorios);
  }

  public function editar()
  {
    $id = (int) $_GET['id'];
    $mantenimientoEditar = $this->modelo->obtenerMantenimientoPorId($id);
    if ($mantenimientoEditar) {
      $mantenimientos = $this->modelo->obtenerMantenimientos();
      $laboratorios = $this->modeloLab->obtenerLaboratorios();
      $this->vista->actualizar($mantenimientos, $laboratorios, $mantenimientoEditar);
    }
  }

  public function actualizar()
  {
    $id = (int) $_POST['id'];
    $datos = [
      'fecha'          => $_POST['fecha'],
      'descripcion'    => $_POST['descripcion'],
      'estado'         => $_POST['estado'],
      'laboratorio_id' => (int) $_POST['laboratorio_id']
    ];
    $this->modelo->actualizarMantenimiento($id, $datos);
    $mantenimientos = $this->modelo->obtenerMantenimientos();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($mantenimientos, $laboratorios);
  }

  // ── MÉTODO QUE USA EL TEMPLATE METHOD (por composición) ───────

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    // Delegar la eliminación al ProcessDelete (template method)
    $this->processDelete->generateProcessDelete($id);
    // Refrescar la vista con la lista actualizada
    $mantenimientos = $this->modelo->obtenerMantenimientos();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($mantenimientos, $laboratorios);
  }
}
