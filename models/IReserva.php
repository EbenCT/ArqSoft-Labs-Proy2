<?php

/**
 * Interfaz IReserva — Patrón Proxy (Sujeto)
 * 
 * Define el contrato común entre el objeto real (MReserva)
 * y el proxy (MReservaProxy).
 * 
 * Patrón de diseño: PROXY
 * Rol: Subject (Sujeto)
 */
interface IReserva
{
  public function obtenerReservas(): array;
  public function obtenerReservaPorId(int $id): ?array;
  public function guardarReserva(array $datos): void;
  public function actualizarReserva(int $id, array $datos): void;
  public function eliminarReserva(int $id): void;
}
