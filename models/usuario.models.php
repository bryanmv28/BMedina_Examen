<?php
require_once('../config/conexion.php');

class Usuarios
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT usuarios.*, roles.nombre as rol_nombre 
                   FROM usuarios 
                   INNER JOIN roles ON usuarios.id_rol = roles.id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function uno($idUsuarios)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $idUsuarios = mysqli_real_escape_string($con, $idUsuarios);
        $cadena = "SELECT * FROM usuarios WHERE id = $idUsuarios";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function Insertar($nombre_usuario, $contrasena, $id_rol)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombre_usuario = mysqli_real_escape_string($con, $nombre_usuario);
        $contrasena = mysqli_real_escape_string($con, $contrasena);
        $id_rol = mysqli_real_escape_string($con, $id_rol);
        
        $cadena = "INSERT INTO usuarios(nombre_usuario, contrasena, id_rol) 
                   VALUES ('$nombre_usuario', '$contrasena', $id_rol)";
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function Actualizar($idUsuarios, $nombre_usuario, $contrasena, $id_rol)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $idUsuarios = mysqli_real_escape_string($con, $idUsuarios);
        $nombre_usuario = mysqli_real_escape_string($con, $nombre_usuario);
        $id_rol = mysqli_real_escape_string($con, $id_rol);
        
        if (!empty($contrasena)) {
            $contrasena = mysqli_real_escape_string($con, $contrasena);
            $cadena = "UPDATE usuarios SET 
                       nombre_usuario='$nombre_usuario', 
                       contrasena='$contrasena', 
                       id_rol=$id_rol 
                       WHERE id=$idUsuarios";
        } else {
            $cadena = "UPDATE usuarios SET 
                       nombre_usuario='$nombre_usuario', 
                       id_rol=$id_rol 
                       WHERE id=$idUsuarios";
        }
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function Eliminar($idUsuarios)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $idUsuarios = mysqli_real_escape_string($con, $idUsuarios);
        $cadena = "DELETE FROM usuarios WHERE id = $idUsuarios";
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function login($nombre_usuario, $contrasenia)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombre_usuario = mysqli_real_escape_string($con, $nombre_usuario);
        
        $cadena = "SELECT usuarios.id AS usuario_id, 
                   usuarios.nombre_usuario, 
                   usuarios.contrasena, 
                   usuarios.id_rol, 
                   roles.nombre AS rol_nombre 
                   FROM usuarios 
                   INNER JOIN roles ON usuarios.id_rol = roles.id 
                   WHERE usuarios.nombre_usuario='$nombre_usuario' 
                   LIMIT 1";
        
        $datos = mysqli_query($con, $cadena);
        $fila = mysqli_fetch_assoc($datos);
        $con->close();
        return $fila;
    }
}