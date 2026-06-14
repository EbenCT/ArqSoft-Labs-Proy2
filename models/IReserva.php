<?php

interface IReserva
{
  public function obtenerReservas(): array;
  public function obtenerReservaPorId(int $id): ?array;
  public function guardarReserva(array $datos): void;
  public function actualizarReserva(int $id, array $datos): void;
  public function eliminarReserva(int $id): void;
}
