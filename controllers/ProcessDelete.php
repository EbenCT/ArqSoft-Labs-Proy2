<?php

abstract class ProcessDelete
{
  protected int $id;

  final public function generateProcessDelete(int $id): void
  {
    // Paso 1: Asignar el ID del registro a eliminar
    $this->id = $id;

    // Paso 2: Delegar la eliminación al método concreto de la subclase
    $this->eliminar($id);

    // Paso 3: Registrar el nombre del elemento eliminado
    error_log("[Template Method] Se eliminó " . $this->nombreElemento() . " con ID: " . $this->id);
  }

  abstract protected function eliminar(int $id): void;

  abstract protected function nombreElemento(): string;
}
