<?php

require_once __DIR__ . '/../models/MMantenimiento.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../views/mantenimiento/VMantenimiento.php';

class CMantenimiento
{
  private MMantenimiento $modelo;
  private MLaboratorio $modeloLab;
  private VMantenimiento $vista;

  public function __construct()
  {
    $this->modelo = new MMantenimiento();
    $this->modeloLab = new MLaboratorio();
    $this->vista = new VMantenimiento();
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

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    $this->modelo->eliminarMantenimiento($id);
    $mantenimientos = $this->modelo->obtenerMantenimientos();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($mantenimientos, $laboratorios);
  }
}
