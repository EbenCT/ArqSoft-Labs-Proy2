<?php

require_once __DIR__ . '/ControladorBase.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../views/laboratorio/VLaboratorio.php';

/**
 * Controlador CLaboratorio — Usa Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Concreta (Concrete Class)
 * 
 * Extiende ControladorBase y hereda el método eliminar() (template method).
 * Implementa los 3 pasos abstractos: eliminarDelModelo, obtenerListaActualizada
 * y renderizarDespuesEliminar.
 * 
 * Los métodos index(), guardar(), editar() y actualizar() NO son parte del patrón
 * y se mantienen sin cambios.
 */
class CLaboratorio extends ControladorBase
{
  private MLaboratorio $modelo;
  private VLaboratorio $vista;

  public function __construct()
  {
    $this->modelo = new MLaboratorio();
    $this->vista = new VLaboratorio();
  }

  // ── MÉTODOS NO AFECTADOS POR EL PATRÓN ───────────────────────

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

  // ── IMPLEMENTACIÓN DE PASOS ABSTRACTOS (Template Method) ─────
  // El método eliminar() se HEREDA de ControladorBase.
  // Aquí solo se implementan los pasos concretos.

  protected function eliminarDelModelo(int $id): void
  {
    $this->modelo->eliminarLaboratorio($id);
  }

  protected function obtenerListaActualizada(): array
  {
    return $this->modelo->obtenerLaboratorios();
  }

  protected function renderizarDespuesEliminar(array $lista): void
  {
    $this->vista->actualizar($lista);
  }
}

