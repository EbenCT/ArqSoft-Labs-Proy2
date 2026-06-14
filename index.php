<?php
$modulo = $_GET['modulo'] ?? 'inicio';
$accion = $_GET['accion'] ?? 'index';

// Si es el inicio, mostrar el dashboard
if ($modulo === 'inicio') {
    include 'views/inicio/index.php';
    exit;
}

$controladores = [
    'laboratorio'   => 'CLaboratorio',
    'docente'       => 'CDocente',
    'tipo_reserva'  => 'CTipoReserva',
    'mantenimiento' => 'CMantenimiento',
    'reserva'       => 'CReserva',
];

require_once "config/Conexion.php";
require_once "controllers/{$controladores[$modulo]}.php";

$ctrl = new $controladores[$modulo]();
$ctrl->$accion();
