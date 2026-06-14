<?php

require_once __DIR__ . '/../models/MReserva.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../models/MDocente.php';
require_once __DIR__ . '/../models/MTipoReserva.php';
require_once __DIR__ . '/../views/reserva/VReserva.php';

class CReserva
{
  private MReserva $modelo;
  private MLaboratorio $modeloLab;
  private MDocente $modeloDoc;
  private MTipoReserva $modeloTipo;
  private VReserva $vista;

  public function __construct()
  {
    $this->modelo = new MReserva();
    $this->modeloLab = new MLaboratorio();
    $this->modeloDoc = new MDocente();
    $this->modeloTipo = new MTipoReserva();
    $this->vista = new VReserva();
  }

  public function index()
  {
    $reservas = $this->modelo->obtenerReservas();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $docentes = $this->modeloDoc->obtenerDocentes();
    $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
    $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva);
  }

  public function guardar()
  {
    $datos = [
      'fecha'           => $_POST['fecha'],
      'hora_inicio'     => $_POST['hora_inicio'],
      'hora_fin'        => $_POST['hora_fin'],
      'motivo'          => $_POST['motivo'],
      'laboratorio_id'  => (int) $_POST['laboratorio_id'],
      'docente_id'      => (int) $_POST['docente_id'],
      'tipo_reserva_id' => (int) $_POST['tipo_reserva_id']
    ];
    $this->modelo->guardarReserva($datos);
    $reservas = $this->modelo->obtenerReservas();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $docentes = $this->modeloDoc->obtenerDocentes();
    $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
    $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva);
  }

  public function editar()
  {
    $id = (int) $_GET['id'];
    $reservaEditar = $this->modelo->obtenerReservaPorId($id);
    if ($reservaEditar) {
      $reservas = $this->modelo->obtenerReservas();
      $laboratorios = $this->modeloLab->obtenerLaboratorios();
      $docentes = $this->modeloDoc->obtenerDocentes();
      $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
      $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva, $reservaEditar);
    }
  }

  public function actualizar()
  {
    $id = (int) $_POST['id'];
    $datos = [
      'fecha'           => $_POST['fecha'],
      'hora_inicio'     => $_POST['hora_inicio'],
      'hora_fin'        => $_POST['hora_fin'],
      'motivo'          => $_POST['motivo'],
      'laboratorio_id'  => (int) $_POST['laboratorio_id'],
      'docente_id'      => (int) $_POST['docente_id'],
      'tipo_reserva_id' => (int) $_POST['tipo_reserva_id']
    ];
    $this->modelo->actualizarReserva($id, $datos);
    $reservas = $this->modelo->obtenerReservas();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $docentes = $this->modeloDoc->obtenerDocentes();
    $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
    $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva);
  }

  public function eliminar()
  {
    $id = (int) $_GET['id'];
    $this->modelo->eliminarReserva($id);
    $reservas = $this->modelo->obtenerReservas();
    $laboratorios = $this->modeloLab->obtenerLaboratorios();
    $docentes = $this->modeloDoc->obtenerDocentes();
    $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
    $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva);
  }
}
