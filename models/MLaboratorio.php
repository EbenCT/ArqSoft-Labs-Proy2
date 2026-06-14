<?php

require_once __DIR__ . '/../config/Conexion.php';

class MLaboratorio
{
  private Conexion $conexion;

  public function __construct()
  {
    $this->conexion = new Conexion();
  }

  // Obtener todos los laboratorios
  public function obtenerLaboratorios(): array
  {
    $laboratorios = [];

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Laboratorio";
      $stmt = $bd->prepare($sql);
      $stmt->execute();
      $laboratorios = $stmt->fetchAll();
    } catch (PDOException $e) {
      error_log("Error al obtener laboratorios: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $laboratorios;
  }

  // Obtener un laboratorio por su ID
  public function obtenerLaboratorioPorId(int $id): ?array
  {
    $laboratorio = null;

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Laboratorio WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $laboratorio = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      error_log("Error al obtener laboratorio por ID: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $laboratorio;
  }

  // Guardar un nuevo laboratorio
  public function guardarLaboratorio(array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "INSERT INTO Laboratorio (nombre, capacidad, ubicacion, descripcion) VALUES (:nombre, :capacidad, :ubicacion, :descripcion)";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->bindParam(':capacidad', $datos['capacidad'], PDO::PARAM_INT);
      $stmt->bindParam(':ubicacion', $datos['ubicacion'], PDO::PARAM_STR);
      $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al guardar laboratorio: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Actualizar un laboratorio
  public function actualizarLaboratorio(int $id, array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "UPDATE Laboratorio SET nombre = :nombre, capacidad = :capacidad, ubicacion = :ubicacion, descripcion = :descripcion WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->bindParam(':capacidad', $datos['capacidad'], PDO::PARAM_INT);
      $stmt->bindParam(':ubicacion', $datos['ubicacion'], PDO::PARAM_STR);
      $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al actualizar laboratorio: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Eliminar un laboratorio
  public function eliminarLaboratorio(int $id): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "DELETE FROM Laboratorio WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al eliminar laboratorio: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }
}
