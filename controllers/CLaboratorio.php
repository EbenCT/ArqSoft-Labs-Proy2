<?php

require_once __DIR__ . '/ProcessDelete.php';
require_once __DIR__ . '/ProcessDeleteLaboratorio.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../views/laboratorio/VLaboratorio.php';

/**
 * Controlador CLaboratorio — Usa Patrón Template Method (por composición)
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Relación: Asociación (TIENE UN ProcessDelete como atributo tipado)
 * 
 * El controlador NO hereda de ninguna clase abstracta. En su lugar,
 * posee un atributo $processDelete de tipo ProcessDelete que se instancia
 * con la clase concreta ProcessDeleteLaboratorio.
 * El método eliminar() delega la eliminación al processDelete y luego
 * refresca la vista con la lista actualizada.
 */
class CLaboratorio
{
  private MLaboratorio $modelo;
  private VLaboratorio $vista;
  private ProcessDelete $processDelete;

  public function __construct()
  {
    $this->modelo = new MLaboratorio();
    $this->vista = new VLaboratorio();
    $this->processDelete = new ProcessDeleteLaboratorio();
  }

  public function index()
  {
    $laboratorios = $this->modelo->obtenerLaboratorios();
    $this->vista->actualizar($laboratorios);
  }

  public function guardar()
  {
    $datos = [
      'nombre'      => $_POST['nombre'],
      'capacidad'   => (int) $_POST['capacidad'],
      'ubicacion'   => $_POST['ubicacion'],
      'descripcion' => $_POST['descripcion']
    ];
    $this->modelo->guardarLaboratorio($datos);
    $laboratorios = $this->modelo->obtenerLaboratorios();
    $this->vista->actualizar($laboratorios);
  }

  public function editar()
  {
    $id = (int) $_GET['id'];
    $laboratorioEditar = $this->modelo->obtenerLaboratorioPorId($id);
    if ($laboratorioEditar) {
      $laboratorios = $this->modelo->obtenerLaboratorios();
      $this->vista->actualizar($laboratorios, $laboratorioEditar);
    }
  }

  public function actualizar()
  {
    $id = (int) $_POST['id'];
    $datos = [
      'nombre'      => $_POST['nombre'],
      'capacidad'   => (int) $_POST['capacidad'],
      'ubicacion'   => $_POST['ubicacion'],
      'descripcion' => $_POST['descripcion']
    ];
    $this->modelo->actualizarLaboratorio($id, $datos);
    $laboratorios = $this->modelo->obtenerLaboratorios();
    $this->vista->actualizar($laboratorios);
  }

  // ── MÉTODO QUE USA EL TEMPLATE METHOD (por composición) ───────

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    // Delegar la eliminación al ProcessDelete (template method)
    $this->processDelete->generateProcessDelete($id);
    // Refrescar la vista con la lista actualizada
    $laboratorios = $this->modelo->obtenerLaboratorios();
    $this->vista->actualizar($laboratorios);
  }
}
