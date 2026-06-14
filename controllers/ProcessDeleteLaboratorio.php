<?php

require_once __DIR__ . '/ProcessDelete.php';
require_once __DIR__ . '/../models/MLaboratorio.php';

/**
 * Clase ProcessDeleteLaboratorio — Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Concreta (Concrete Class)
 * 
 * Implementa los pasos abstractos de ProcessDelete
 * para eliminar registros de la tabla Laboratorio.
 */
class ProcessDeleteLaboratorio extends ProcessDelete
{
  private MLaboratorio $modelo;

  public function __construct()
  {
    $this->modelo = new MLaboratorio();
  }

  protected function eliminar(int $id): void
  {
    $this->modelo->eliminarLaboratorio($id);
  }

  protected function nombreElemento(): string
  {
    return "Laboratorio";
  }
}
