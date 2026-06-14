<?php

require_once __DIR__ . '/../config/Conexion.php';

class MMantenimiento
{
  private Conexion $conexion;

  public function __construct()
  {
    $this->conexion = new Conexion();
  }

  // Obtener todos los mantenimientos con nombre de laboratorio
  public function obtenerMantenimientos(): array
  {
    $mantenimientos = [];

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT m.*, l.nombre AS laboratorio_nombre 
              FROM Mantenimiento m 
              INNER JOIN Laboratorio l ON m.laboratorio_id = l.id 
              ORDER BY m.fecha DESC";
      $stmt = $bd->prepare($sql);
      $stmt->execute();
      $mantenimientos = $stmt->fetchAll();
    } catch (PDOException $e) {
      error_log("Error al obtener mantenimientos: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $mantenimientos;
  }

  // Obtener un mantenimiento por su ID
  public function obtenerMantenimientoPorId(int $id): ?array
  {
    $mantenimiento = null;

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Mantenimiento WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $mantenimiento = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      error_log("Error al obtener mantenimiento por ID: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $mantenimiento;
  }

  // Guardar un nuevo mantenimiento
  public function guardarMantenimiento(array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "INSERT INTO Mantenimiento (fecha, descripcion, estado, laboratorio_id) VALUES (:fecha, :descripcion, :estado, :laboratorio_id)";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
      $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
      $stmt->bindParam(':estado', $datos['estado'], PDO::PARAM_STR);
      $stmt->bindParam(':laboratorio_id', $datos['laboratorio_id'], PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al guardar mantenimiento: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Actualizar un mantenimiento
  public function actualizarMantenimiento(int $id, array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "UPDATE Mantenimiento SET fecha = :fecha, descripcion = :descripcion, estado = :estado, laboratorio_id = :laboratorio_id WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
      $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
      $stmt->bindParam(':estado', $datos['estado'], PDO::PARAM_STR);
      $stmt->bindParam(':laboratorio_id', $datos['laboratorio_id'], PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al actualizar mantenimiento: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Eliminar un mantenimiento
  public function eliminarMantenimiento(int $id): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "DELETE FROM Mantenimiento WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al eliminar mantenimiento: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }
}
