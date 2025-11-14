<?php
require_once('../config/conexion.php');

class Cursos
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM `cursos`";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM `cursos` WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function insertar($nombre, $descripcion, $fecha_inicio, $fecha_fin)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombre = mysqli_real_escape_string($con, $nombre);
        $descripcion = mysqli_real_escape_string($con, $descripcion);
        $fecha_inicio = mysqli_real_escape_string($con, $fecha_inicio);
        $fecha_fin = mysqli_real_escape_string($con, $fecha_fin);
        $cadena = "INSERT INTO `cursos`(`nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`) VALUES ('$nombre','$descripcion','$fecha_inicio','$fecha_fin')";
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
        $cadena = "DELETE FROM `cursos` WHERE id = $id";
        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'error al eliminar: ' . mysqli_error($con);
        }
        $con->close();
    }
}
?>