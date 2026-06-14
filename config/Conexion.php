<?php

class Conexion
{
  private $conexion;

  public function conectar()
  {
    try {
      $dsn = "mysql:host=localhost;dbname=salas_computo_db;charset=utf8mb4";
      $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ];
      $this->conexion = new PDO($dsn, 'root', 'root', $options);
      return $this->conexion;
    } catch (PDOException $e) {
      error_log("Error de conexión: " . $e->getMessage());
      die("Error de conexión: " . $e->getMessage());
    }
  }

  public function desconectar(): void
  {
    $this->conexion = null;
  }
}
