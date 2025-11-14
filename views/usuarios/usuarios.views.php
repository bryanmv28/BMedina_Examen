<?php 
require_once('../../config/sesiones.php');
?>
<!DOCTYPE html>
<html lang="es" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template-free">

<head>
    <?php require_once('../html/head2.php') ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php require_once('../html/menu.php') ?>

            <div class="layout-page">
                <?php require_once('../html/header.php') ?>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4">
                            <span class="text-muted fw-light">Administración /</span> Usuarios
                        </h4>

                        <div class="card">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" onclick="cargarRoles()" data-bs-toggle="modal" data-bs-target="#ModalUsuarios">
                                    <i class="bx bx-plus"></i> Nuevo Usuario
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="tablaUsuarios">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nombre Usuario</th>
                                                <th>Rol</th>
                                                <th>Fecha Creación</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="ListaUsuarios">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php require_once('../html/footer.php') ?>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Modal Usuario -->
    <div class="modal fade" id="ModalUsuarios" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModal">Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form_usuarios" method="post">
                    <input type="hidden" name="id" id="idUsuarios">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="NombreUsuario" class="form-label">Nombre de Usuario</label>
                            <input type="text" name="NombreUsuario" id="NombreUsuario" class="form-control" placeholder="Ingrese el nombre de usuario" required>
                        </div>

                        <div class="mb-3">
                            <label for="id_rol" class="form-label">Rol</label>
                            <select id="id_rol" name="id_rol" class="form-control" required>
                                <option value="">Seleccione un rol</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="contrasenia" class="form-label">Contraseña</label>
                            <input type="password" name="contrasenia" id="contrasenia" class="form-control" placeholder="**********">
                            <small class="text-muted">Dejar en blanco para mantener la contraseña actual (al editar)</small>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php require_once('../html/scripts2.php') ?>
    <script src="./usuarios.js"></script>
</body>

</html>