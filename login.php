<!DOCTYPE html>
<html lang="es" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="public/assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Login - Gestión de Cursos</title>
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="./public/images/logo.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="./public/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="./public/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="./public/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="./public/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="./public/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="./public/assets/vendor/css/pages/page-auth.css" />
    
    <!-- Helpers -->
    <script src="./public/assets/vendor/js/helpers.js"></script>
    <script src="./public/assets/js/config.js"></script>
</head>

<body>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4">
                            <a href="login.php" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <i class="bx bx-book-open" style="font-size: 3rem; color: #696cff;"></i>
                                </span>
                                <span class="app-brand-text demo text-body fw-bolder" style="font-size: 1.5rem;">GESTIÓN CURSOS</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        
                        <h4 class="mb-2 text-center">Bienvenido 👋</h4>
                        <p class="mb-4 text-center">Inicie sesión en su cuenta</p>

                        <?php if (isset($_GET['op'])) {
                            switch ($_GET['op']) {
                                case "1":
                        ?>
                                    <div class="alert alert-danger alert-dismissible" role="alert">
                                        Usuario o contraseña incorrectos
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php
                                    break;
                                case '2':
                                ?>
                                    <div class="alert alert-warning alert-dismissible" role="alert">
                                        Por favor complete todos los campos
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                        <?php
                            }
                        } ?>

                        <form id="formAuthentication" class="mb-3" action="controllers/usuario.controllers.php?op=login" method="POST">
                            <div class="mb-3">
                                <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" placeholder="Ingrese su usuario" autofocus required />
                            </div>
                            
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="contrasenia">Contraseña</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="contrasenia" class="form-control" name="contrasenia" placeholder="············" aria-describedby="password" required />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember-me" />
                                    <label class="form-check-label" for="remember-me"> Recordarme </label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Iniciar Sesión</button>
                            </div>
                        </form>

                        <p class="text-center">
                            <span>Usuario por defecto: </span>
                            <strong>admin</strong> / Contraseña: <strong>admin123</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="./public/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="./public/assets/vendor/libs/popper/popper.js"></script>
    <script src="./public/assets/vendor/js/bootstrap.js"></script>
    <script src="./public/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="./public/assets/vendor/js/menu.js"></script>
    <script src="./public/assets/js/main.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>