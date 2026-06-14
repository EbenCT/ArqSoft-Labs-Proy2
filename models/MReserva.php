<?php

require_once __DIR__ . '/../config/Conexion.php';
require_once __DIR__ . '/IReserva.php';

/**
 * Clase MReserva — Patrón Proxy
 * 
 * Patrón de diseño: PROXY
 * Rol: Real Subject (Sujeto Real)
 * Realiza las operaciones reales sobre la base de datos.
 */
class MReserva implements IReserva
{
  private Conexion $conexion;

  public function __construct()
  {
    $this->conexion = new Conexion();
  }

  // Obtener todas las reservas con nombres de laboratorio y docente
  public function obtenerReservas(): array
  {
    $reservas = [];

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT r.*, l.nombre AS laboratorio_nombre, CONCAT(d.nombre, ' ', d.apellido) AS docente_nombre, tr.nombre AS tipo_reserva_nombre 
              FROM Reserva r 
              INNER JOIN Laboratorio l ON r.laboratorio_id = l.id 
              INNER JOIN Docente d ON r.docente_id = d.id 
              INNER JOIN Tipo_Reserva tr ON r.tipo_reserva_id = tr.id 
              ORDER BY r.fecha DESC, r.hora_inicio ASC";
      $stmt = $bd->prepare($sql);
      $stmt->execute();
      $reservas = $stmt->fetchAll();
    } catch (PDOException $e) {
      error_log("Error al obtener reservas: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $reservas;
  }

  // Obtener una reserva por su ID
  public function obtenerReservaPorId(int $id): ?array
  {
    $reserva = null;

    try {
      $bd = $this->conexion->conectar();
      $sql = "SELECT * FROM Reserva WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
      $reserva = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      error_log("Error al obtener reserva por ID: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }

    return $reserva;
  }

  // Guardar una nueva reserva
  public function guardarReserva(array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "INSERT INTO Reserva (fecha, hora_inicio, hora_fin, motivo, laboratorio_id, docente_id, tipo_reserva_id) 
              VALUES (:fecha, :hora_inicio, :hora_fin, :motivo, :laboratorio_id, :docente_id, :tipo_reserva_id)";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
      $stmt->bindParam(':hora_inicio', $datos['hora_inicio'], PDO::PARAM_STR);
      $stmt->bindParam(':hora_fin', $datos['hora_fin'], PDO::PARAM_STR);
      $stmt->bindParam(':motivo', $datos['motivo'], PDO::PARAM_STR);
      $stmt->bindParam(':laboratorio_id', $datos['laboratorio_id'], PDO::PARAM_INT);
      $stmt->bindParam(':docente_id', $datos['docente_id'], PDO::PARAM_INT);
      $stmt->bindParam(':tipo_reserva_id', $datos['tipo_reserva_id'], PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al guardar reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Actualizar una reserva
  public function actualizarReserva(int $id, array $datos): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "UPDATE Reserva SET fecha = :fecha, hora_inicio = :hora_inicio, hora_fin = :hora_fin, motivo = :motivo, laboratorio_id = :laboratorio_id, docente_id = :docente_id, tipo_reserva_id = :tipo_reserva_id WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
      $stmt->bindParam(':hora_inicio', $datos['hora_inicio'], PDO::PARAM_STR);
      $stmt->bindParam(':hora_fin', $datos['hora_fin'], PDO::PARAM_STR);
      $stmt->bindParam(':motivo', $datos['motivo'], PDO::PARAM_STR);
      $stmt->bindParam(':laboratorio_id', $datos['laboratorio_id'], PDO::PARAM_INT);
      $stmt->bindParam(':docente_id', $datos['docente_id'], PDO::PARAM_INT);
      $stmt->bindParam(':tipo_reserva_id', $datos['tipo_reserva_id'], PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al actualizar reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }

  // Eliminar una reserva
  public function eliminarReserva(int $id): void
  {
    try {
      $bd = $this->conexion->conectar();
      $sql = "DELETE FROM Reserva WHERE id = :id";
      $stmt = $bd->prepare($sql);
      $stmt->bindParam(':id', $id, PDO::PARAM_INT);
      $stmt->execute();
    } catch (PDOException $e) {
      error_log("Error al eliminar reserva: " . $e->getMessage());
    } finally {
      $this->conexion->desconectar();
    }
  }
}
