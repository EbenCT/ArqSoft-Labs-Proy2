<?php

require_once __DIR__ . '/../models/MTipoReserva.php';
require_once __DIR__ . '/../views/tipo_reserva/VTipoReserva.php';

class CTipoReserva
{
  private MTipoReserva $modelo;
  private VTipoReserva $vista;

  public function __construct()
  {
    $this->modelo = new MTipoReserva();
    $this->vista = new VTipoReserva();
  }

  public function index()
  {
    $tipos = $this->modelo->obtenerTiposReserva();
    $this->vista->actualizar($tipos);
  }

  public function guardar()
  {
    $datos = [
      'nombre' => $_POST['nombre']
    ];
    $this->modelo->guardarTipoReserva($datos);
    $tipos = $this->modelo->obtenerTiposReserva();
    $this->vista->actualizar($tipos);
  }

  public function editar()
  {
    $id = (int) $_GET['id'];
    $tipoEditar = $this->modelo->obtenerTipoReservaPorId($id);
    if ($tipoEditar) {
      $tipos = $this->modelo->obtenerTiposReserva();
      $this->vista->actualizar($tipos, $tipoEditar);
    }
  }

  public function actualizar()
  {
    $id = (int) $_POST['id'];
    $datos = [
      'nombre' => $_POST['nombre']
    ];
    $this->modelo->actualizarTipoReserva($id, $datos);
    $tipos = $this->modelo->obtenerTiposReserva();
    $this->vista->actualizar($tipos);
  }

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    $this->modelo->eliminarTipoReserva($id);
    $tipos = $this->modelo->obtenerTiposReserva();
    $this->vista->actualizar($tipos);
  }
}
