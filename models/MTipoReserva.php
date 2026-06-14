<?php

require_once __DIR__ . '/../config/Conexion.php';

class MTipoReserva
{
  private Conexion $conexion;

  public function __construct()
  {
    $this->conexion = new Conexion();
  }

  // Obtener todos los tipos de reserva
  public function obtenerTiposReserva(): array
  {
    $tipos = [];

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Tipo_Reserva";
      $stmt = $bd->prepare($sql);
      $stmt->execute();
      $tipos = $stmt->fetchAll();
    } catch (PDOException $e) {
      error_log("Error al obtener tipos de reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $tipos;
  }

  // Obtener un tipo de reserva por su ID
  public function obtenerTipoReservaPorId(int $id): ?array
  {
    $tipo = null;

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Tipo_Reserva WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $tipo = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      error_log("Error al obtener tipo de reserva por ID: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $tipo;
  }

  // Guardar un nuevo tipo de reserva
  public function guardarTipoReserva(array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "INSERT INTO Tipo_Reserva (nombre) VALUES (:nombre)";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al guardar tipo de reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Actualizar un tipo de reserva
  public function actualizarTipoReserva(int $id, array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "UPDATE Tipo_Reserva SET nombre = :nombre WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al actualizar tipo de reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Eliminar un tipo de reserva
  public function eliminarTipoReserva(int $id): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "DELETE FROM Tipo_Reserva WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al eliminar tipo de reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }
}
