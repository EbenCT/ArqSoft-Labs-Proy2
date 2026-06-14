<?php

require_once __DIR__ . '/../models/MReservaProxy.php';
require_once __DIR__ . '/../models/MLaboratorio.php';
require_once __DIR__ . '/../models/MDocente.php';
require_once __DIR__ . '/../models/MTipoReserva.php';
require_once __DIR__ . '/../views/reserva/VReserva.php';

/**
 * Controlador CReserva — Usa Patrón Proxy
 * 
 * El atributo $modelo es de tipo IReserva (interfaz).
 * Se instancia como MReservaProxy, que valida los datos
 * en guardarReserva() antes de delegarlos al modelo real.
 */
class CReserva
{
  private IReserva $modelo;
  private MLaboratorio $modeloLab;
  private MDocente $modeloDoc;
  private MTipoReserva $modeloTipo;
  private VReserva $vista;

  public function __construct()
  {
    // Se usa el Proxy en lugar del modelo real
    $this->modelo = new MReservaProxy();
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
      'fecha'           => $_POST['fecha'] ?? '',
      'hora_inicio'     => $_POST['hora_inicio'] ?? '',
      'hora_fin'        => $_POST['hora_fin'] ?? '',
      'motivo'          => $_POST['motivo'] ?? '',
      'laboratorio_id'  => (int) ($_POST['laboratorio_id'] ?? 0),
      'docente_id'      => (int) ($_POST['docente_id'] ?? 0),
      'tipo_reserva_id' => (int) ($_POST['tipo_reserva_id'] ?? 0)
    ];

    try {
      // El Proxy valida los datos antes de delegarlos al modelo real.
      // Si la validación falla, lanza InvalidArgumentException.
      $this->modelo->guardarReserva($datos);
    } catch (InvalidArgumentException $e) {
      // Error de validación del Proxy: mostrar mensaje al usuario
      $error = $e->getMessage();
      $reservas = $this->modelo->obtenerReservas();
      $laboratorios = $this->modeloLab->obtenerLaboratorios();
      $docentes = $this->modeloDoc->obtenerDocentes();
      $tiposReserva = $this->modeloTipo->obtenerTiposReserva();
      $this->vista->actualizar($reservas, $laboratorios, $docentes, $tiposReserva, null, $error);
      return;
    }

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
