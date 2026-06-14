<?php

/**
 * Clase abstracta ControladorBase — Patrón Template Method
 * 
 * Patrón de diseño: TEMPLATE METHOD
 * Rol: Clase Abstracta (Abstract Class)
 * 
 * Define el esqueleto del algoritmo de eliminación en el método eliminar().
 * Las subclases (CLaboratorio, CMantenimiento) implementan los pasos concretos
 * sin modificar la estructura general del algoritmo.
 * 
 * Pasos del Template Method eliminar():
 *   1. Obtener el ID del registro desde $_GET
 *   2. Eliminar el registro del modelo concreto (paso abstracto)
 *   3. Obtener la lista actualizada del modelo (paso abstracto)
 *   4. Renderizar la vista con la lista actualizada (paso abstracto)
 */
abstract class ControladorBase
{
  /**
   * TEMPLATE METHOD — eliminar()
   * 
   * Define el esqueleto del algoritmo de eliminación.
   * Los pasos concretos son implementados por las subclases.
   * Se declara como final para que las subclases NO puedan modificar
   * la estructura del algoritmo.
   */
  final public function eliminar(): void
  {
    // Paso 1: Obtener el ID del registro a eliminar
    $id = (int) $_GET['id'];

    // Paso 2: Delegar la eliminación al modelo concreto (abstracto)
    $this->eliminarDelModelo($id);

    // Paso 3: Obtener la lista actualizada (abstracto)
    $lista = $this->obtenerListaActualizada();

    // Paso 4: Renderizar la vista con la lista actualizada (abstracto)
    $this->renderizarDespuesEliminar($lista);
  }

  // ── PASOS ABSTRACTOS (implementados por cada subclase concreta) ──

  /**
   * Paso 2: Eliminar el registro del modelo correspondiente.
   * Cada subclase sabe qué modelo usar y qué método llamar.
   */
  abstract protected function eliminarDelModelo(int $id): void;

  /**
   * Paso 3: Obtener la lista actualizada después de la eliminación.
   * Cada subclase sabe qué datos necesita obtener del modelo.
   */
  abstract protected function obtenerListaActualizada(): array;

  /**
   * Paso 4: Renderizar la vista con la lista actualizada.
   * Cada subclase sabe cómo pasar los datos a su vista correspondiente.
   */
  abstract protected function renderizarDespuesEliminar(array $lista): void;
}
