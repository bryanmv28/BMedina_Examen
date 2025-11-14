<?php
require_once('../config/sesiones.php');
?>
<!DOCTYPE html>
<html lang="es" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <?php require_once('./html/head.php') ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php require_once('html/menu.php') ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php require_once('html/header.php') ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-lg-12 mb-4 order-0">
                                <div class="card">
                                    <div class="d-flex align-items-end row">
                                        <div class="col-sm-7">
                                            <div class="card-body">
                                                <h5 class="card-title text-primary">Bienvenido <?php echo $_SESSION['NombreUsuario']; ?>! 🎉</h5>
                                                <p class="mb-4">
                                                    Sistema de Gestión de Cursos y Estudiantes. Administra estudiantes, cursos e inscripciones de manera eficiente.
                                                </p>
                                                <a href="estudiantes/estudiantes.views.php" class="btn btn-sm btn-outline-primary">Ver Estudiantes</a>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 text-center text-sm-left">
                                            <div class="card-body pb-0 px-0 px-md-4">
                                                <img src="../public/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-user bx-lg text-success"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Estudiantes</span>
                                        <h3 class="card-title mb-2" id="total-estudiantes">0</h3>
                                        <small class="text-success fw-semibold">Total registrados</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-book bx-lg text-info"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Cursos</span>
                                        <h3 class="card-title mb-2" id="total-cursos">0</h3>
                                        <small class="text-info fw-semibold">Activos en el sistema</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-12 col-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-list-check bx-lg text-warning"></i>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Inscripciones</span>
                                        <h3 class="card-title mb-2" id="total-inscripciones">0</h3>
                                        <small class="text-warning fw-semibold">Total de inscripciones</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <?php require_once('html/footer.php') ?>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <?php include_once('html/scripts.php') ?>

    <script>
        $(document).ready(function() {
            // Cargar estadísticas
            $.get('../../controllers/estudiantes.controllers.php?op=todos', function(data) {
                const estudiantes = JSON.parse(data);
                $('#total-estudiantes').text(estudiantes.length);
            });

            $.get('../../controllers/cursos.controllers.php?op=todos', function(data) {
                const cursos = JSON.parse(data);
                $('#total-cursos').text(cursos.length);
            });

            $.get('../../controllers/inscripciones.controllers.php?op=todos', function(data) {
                const inscripciones = JSON.parse(data);
                $('#total-inscripciones').text(inscripciones.length);
            });
        });
    </script>
</body>

</html>