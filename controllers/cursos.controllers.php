<?php
error_reporting(E_ALL);
require_once('../config/sesiones.php');
require_once("../models/cursos.models.php");

$Cursos = new Cursos;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Cursos->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Cursos->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $nombre = $_POST["nombre"];
        $descripcion = $_POST["descripcion"];
        $fecha_inicio = $_POST["fecha_inicio"];
        $fecha_fin = $_POST["fecha_fin"];
        $datos = array();
        $datos = $Cursos->insertar($nombre, $descripcion, $fecha_inicio, $fecha_fin);
        echo json_encode($datos);
        break;
        
    case 'actualizar':
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $descripcion = $_POST["descripcion"];
        $fecha_inicio = $_POST["fecha_inicio"];
        $fecha_fin = $_POST["fecha_fin"];
        $datos = array();
        $datos = $Cursos->actualizar($id, $nombre, $descripcion, $fecha_inicio, $fecha_fin);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Cursos->eliminar($id);
        echo json_encode($datos);
        break;
}