<?php
require_once('../config/conexion.php');

class Inscripciones
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM `inscripciones`";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM `inscripciones` WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function insertar($id_estudiante, $id_curso)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id_estudiante = mysqli_real_escape_string($con, $id_estudiante);
        $id_curso = mysqli_real_escape_string($con, $id_curso);
        $cadena = "INSERT INTO `inscripciones`(`id_estudiante`, `id_curso`) VALUES ($id_estudiante, $id_curso)";
        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'Error al insertar en la base de datos: ' . mysqli_error($con);
        }
        $con->close();
    }
    public function eliminar($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "DELETE FROM `inscripciones` WHERE id = $id";
        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'error al eliminar: ' . mysqli_error($con);
        }
        $con->close();
    }
}
?>