<?php
error_reporting(E_ALL);
require_once('../config/sesiones.php');
require_once("../models/estudiantes.models.php");

$Estudiantes = new Estudiantes;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Estudiantes->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Estudiantes->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $email = $_POST["email"];
        $fecha_nacimiento = $_POST["fecha_nacimiento"];
        $datos = array();
        $datos = $Estudiantes->insertar($nombre, $apellido, $email, $fecha_nacimiento);
        echo json_encode($datos);
        break;
        
    case 'actualizar':
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $email = $_POST["email"];
        $fecha_nacimiento = $_POST["fecha_nacimiento"];
        $datos = array();
        $datos = $Estudiantes->actualizar($id, $nombre, $apellido, $email, $fecha_nacimiento);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Estudiantes->eliminar($id);
        echo json_encode($datos);
        break;
}