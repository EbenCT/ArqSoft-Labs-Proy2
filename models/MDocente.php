<?php

require_once __DIR__ . '/../config/Conexion.php';

class MDocente
{
  private Conexion $conexion;

  public function __construct()
  {
    $this->conexion = new Conexion();
  }

  // Obtener todos los docentes
  public function obtenerDocentes(): array
  {
    $docentes = [];

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Docente";
      $stmt = $bd->prepare($sql);
      $stmt->execute();
      $docentes = $stmt->fetchAll();
    } catch (PDOException $e) {
      error_log("Error al obtener docentes: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $docentes;
  }

  // Obtener un docente por su ID
  public function obtenerDocentePorId(int $id): ?array
  {
    $docente = null;

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Docente WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $docente = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      error_log("Error al obtener docente por ID: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $docente;
  }

  // Guardar un nuevo docente
  public function guardarDocente(array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "INSERT INTO Docente (nombre, apellido, telefono, email) VALUES (:nombre, :apellido, :telefono, :email)";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->bindParam(':apellido', $datos['apellido'], PDO::PARAM_STR);
      $stmt->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
      $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al guardar docente: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Actualizar un docente
  public function actualizarDocente(int $id, array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "UPDATE Docente SET nombre = :nombre, apellido = :apellido, telefono = :telefono, email = :email WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
      $stmt->bindParam(':apellido', $datos['apellido'], PDO::PARAM_STR);
      $stmt->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
      $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al actualizar docente: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Eliminar un docente
  public function eliminarDocente(int $id): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "DELETE FROM Docente WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al eliminar docente: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }
}
