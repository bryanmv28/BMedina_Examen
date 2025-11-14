<?php
error_reporting(E_ALL);
require_once('../config/sesiones.php');
require_once("../models/inscripciones.models.php");

$Inscripciones = new Inscripciones;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Inscripciones->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Inscripciones->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $id_estudiante = $_POST["id_estudiante"];
        $id_curso = $_POST["id_curso"];
        $datos = array();
        $datos = $Inscripciones->insertar($id_estudiante, $id_curso);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Inscripciones->eliminar($id);
        echo json_encode($datos);
        break;
}