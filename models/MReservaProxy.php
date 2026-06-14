<?php

require_once __DIR__ . '/IReserva.php';
require_once __DIR__ . '/MReserva.php';

/**
 * Clase MReservaProxy — Patrón Proxy
 * 
 * Patrón de diseño: PROXY
 * Rol: Proxy
 * 
 * Intercepta la llamada a guardarReserva() para validar
 * los datos entrantes ANTES de que lleguen al objeto real (MReserva).
 * Los demás métodos se delegan directamente sin lógica adicional.
 */
class MReservaProxy implements IReserva
{
  private MReserva $modeloReal;

  public function __construct()
  {
    $this->modeloReal = new MReserva();
  }

  // ── MÉTODO CON PROXY (validación de datos entrantes) ──────────

  /**
   * guardarReserva — Método interceptado por el Proxy
   * 
   * Antes de delegar al objeto real, valida:
   * 1. Que la fecha no esté vacía
   * 2. Que las horas de inicio y fin no estén vacías
   * 3. Que hora_fin sea mayor que hora_inicio
   * 4. Que los IDs foráneos sean enteros positivos
   * 5. Que el motivo no exceda 200 caracteres
   * 
   * Si alguna validación falla, lanza InvalidArgumentException
   * sin ejecutar la operación en la base de datos.
   */
  public function guardarReserva(array $datos): void
  {
    // Validación 1: Fecha obligatoria
    if (empty($datos['fecha'])) {
      throw new InvalidArgumentException("La fecha es obligatoria.");
    }

    // Validación 2: Horas obligatorias
    if (empty($datos['hora_inicio']) || empty($datos['hora_fin'])) {
      throw new InvalidArgumentException("Las horas de inicio y fin son obligatorias.");
    }

    // Validación 3: hora_fin debe ser mayor que hora_inicio
    if ($datos['hora_fin'] <= $datos['hora_inicio']) {
      throw new InvalidArgumentException("La hora de fin debe ser mayor que la hora de inicio.");
    }

    // Validación 4: IDs foráneos deben ser enteros positivos
    if ((int) $datos['laboratorio_id'] <= 0) {
      throw new InvalidArgumentException("Debe seleccionar un laboratorio válido.");
    }
    if ((int) $datos['docente_id'] <= 0) {
      throw new InvalidArgumentException("Debe seleccionar un docente válido.");
    }
    if ((int) $datos['tipo_reserva_id'] <= 0) {
      throw new InvalidArgumentException("Debe seleccionar un tipo de reserva válido.");
    }

    // Validación 5: Motivo no debe exceder 200 caracteres
    if (isset($datos['motivo']) && strlen($datos['motivo']) > 200) {
      throw new InvalidArgumentException("El motivo no puede superar los 200 caracteres.");
    }

    // Todas las validaciones pasaron → delegar al objeto real
    $this->modeloReal->guardarReserva($datos);
  }

  // ── MÉTODOS SIN LÓGICA PROXY (delegación directa) ────────────

  public function obtenerReservas(): array
  {
    return $this->modeloReal->obtenerReservas();
  }

  public function obtenerReservaPorId(int $id): ?array
  {
    return $this->modeloReal->obtenerReservaPorId($id);
  }

  public function actualizarReserva(int $id, array $datos): void
  {
    $this->modeloReal->actualizarReserva($id, $datos);
  }

  public function eliminarReserva(int $id): void
  {
    $this->modeloReal->eliminarReserva($id);
  }
}
