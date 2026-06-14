<?php

require_once __DIR__ . '/ProcessDelete.php';
require_once __DIR__ . '/../models/MMantenimiento.php';

/**
 * Clase ProcessDeleteMantenimiento — Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Concreta (Concrete Class)
 * 
 * Implementa los pasos abstractos de ProcessDelete
 * para eliminar registros de la tabla Mantenimiento.
 */
class ProcessDeleteMantenimiento extends ProcessDelete
{
  private MMantenimiento $modelo;

  public function __construct()
  {
    $this->modelo = new MMantenimiento();
  }

  protected function eliminar(int $id): void
  {
    $this->modelo->eliminarMantenimiento($id);
  }

  protected function nombreElemento(): string
  {
    return "Mantenimiento";
  }
}
