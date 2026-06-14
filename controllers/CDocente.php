<?php

require_once __DIR__ . '/../models/MDocente.php';
require_once __DIR__ . '/../views/docente/VDocente.php';

class CDocente
{
  private MDocente $modelo;
  private VDocente $vista;

  public function __construct()
  {
    $this->modelo = new MDocente();
    $this->vista = new VDocente();
  }

  public function index()
  {
    $docentes = $this->modelo->obtenerDocentes();
    $this->vista->actualizar($docentes);
  }

  public function guardar()
  {
    $datos = [
      'nombre'   => $_POST['nombre'],
      'apellido' => $_POST['apellido'],
      'telefono' => $_POST['telefono'],
      'email'    => $_POST['email']
    ];
    $this->modelo->guardarDocente($datos);
    $docentes = $this->modelo->obtenerDocentes();
    $this->vista->actualizar($docentes);
  }

  public function editar()
  {
    $id = (int) $_GET['id'];
    $docenteEditar = $this->modelo->obtenerDocentePorId($id);
    if ($docenteEditar) {
      $docentes = $this->modelo->obtenerDocentes();
      $this->vista->actualizar($docentes, $docenteEditar);
    }
  }

  public function actualizar()
  {
    $id = (int) $_POST['id'];
    $datos = [
      'nombre'   => $_POST['nombre'],
      'apellido' => $_POST['apellido'],
      'telefono' => $_POST['telefono'],
      'email'    => $_POST['email']
    ];
    $this->modelo->actualizarDocente($id, $datos);
    $docentes = $this->modelo->obtenerDocentes();
    $this->vista->actualizar($docentes);
  }

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    $this->modelo->eliminarDocente($id);
    $docentes = $this->modelo->obtenerDocentes();
    $this->vista->actualizar($docentes);
  }
}
