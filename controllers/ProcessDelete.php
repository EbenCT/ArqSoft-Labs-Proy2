<?php

/**
 * Clase abstracta ProcessDelete — Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Abstracta (Abstract Class)
 * 
 * Define el esqueleto del algoritmo de eliminación en el método
 * generateProcessDelete(). Las subclases concretas (ProcessDeleteLaboratorio,
 * ProcessDeleteMantenimiento) implementan los pasos abstractos.
 */
abstract class ProcessDelete
{
  protected int $id;

  /**
   * TEMPLATE METHOD — generateProcessDelete()
   * 
   * Define el esqueleto fijo del algoritmo de eliminación.
   * Se declara como final para que las subclases NO puedan modificar
   * la estructura del algoritmo.
   * 
   * Pasos:
   *   1. Asignar el ID del registro a eliminar
   *   2. Invocar el método abstracto eliminar() (implementado por subclases)
   *   3. Registrar/loguear el nombre del elemento eliminado
   */
  final public function generateProcessDelete(int $id): void
  {
    // Paso 1: Asignar el ID del registro a eliminar
    $this->id = $id;

    // Paso 2: Delegar la eliminación al método concreto de la subclase
    $this->eliminar($id);

    // Paso 3: Registrar el nombre del elemento eliminado
    error_log("[Template Method] Se eliminó " . $this->nombreElemento() . " con ID: " . $this->id);
  }

  // ── PASOS ABSTRACTOS (implementados por cada subclase concreta) ──

  /**
   * Paso 2: Eliminar el registro del modelo correspondiente.
   * Cada subclase sabe qué modelo usar y qué método llamar.
   */
  abstract protected function eliminar(int $id): void;

  /**
   * Retorna el nombre del elemento que se está eliminando.
   * Se usa para loguear/registrar la operación.
   */
  abstract protected function nombreElemento(): string;
}
