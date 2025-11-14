<?php
require_once('../config/conexion.php');

class Estudiantes
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM `estudiantes`";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM `estudiantes` WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
    public function insertar($nombre, $apellido, $email, $fecha_nacimiento)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombre = mysqli_real_escape_string($con, $nombre);
        $apellido = mysqli_real_escape_string($con, $apellido);
        $email = mysqli_real_escape_string($con, $email);
        $fecha_nacimiento = mysqli_real_escape_string($con, $fecha_nacimiento);
        $cadena = "INSERT INTO `estudiantes`(`nombre`, `apellido`, `email`, `fecha_nacimiento`) VALUES ('$nombre','$apellido','$email','$fecha_nacimiento')";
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
        $cadena = "DELETE FROM `estudiantes` WHERE id = $id";
        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'error al eliminar: ' . mysqli_error($con);
        }
        $con->close();
    }
}
?>