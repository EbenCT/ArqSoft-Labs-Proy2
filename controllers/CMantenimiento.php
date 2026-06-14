<?php

require_once __DIR__ . '/ControladorBase.php';
require_once __DIR__ . '/../models/MMantenimiento.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../views/mantenimiento/VMantenimiento.php';

/**
 * Controlador CMantenimiento — Usa Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Concreta (Concrete Class)
 * 
 * Extiende ControladorBase y hereda el método eliminar() (template method).
 * Implementa los 3 pasos abstractos con la particularidad de que
 * renderizarDespuesEliminar() necesita también obtener la lista de laboratorios,
 * demostrando cómo cada subclase concreta adapta los pasos a su contexto.
 */
class CMantenimiento extends ControladorBase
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

  // ── MÉTODOS NO AFECTADOS POR EL PATRÓN ───────────────────────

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

  // ── IMPLEMENTACIÓN DE PASOS ABSTRACTOS (Template Method) ─────
  // El método eliminar() se HEREDA de ControladorBase.
  // Aquí solo se implementan los pasos concretos.

  protected function eliminarDelModelo(int $id): void
  {
    $this->modelo->eliminarMantenimiento($id);
  }

  protected function obtenerListaActualizada(): array
  {
    return $this->modelo->obtenerMantenimientos();
  }

  /**
   * Diferencia concreta vs CLaboratorio:
   * Mantenimiento necesita TAMBIÉN la lista de laboratorios para
   * renderizar su vista. Esto demuestra cómo el Template Method
   * permite que cada subclase adapte el paso a su necesidad.
   */
  protected function renderizarDespuesEliminar(array $lista): void
  {
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $this->vista->actualizar($lista, $laboratorios);
  }
}

