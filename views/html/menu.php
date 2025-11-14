<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="../home.php" class="app-brand-link">
            <span class="app-brand-logo demo">
                <i class="bx bx-book-open" style="font-size: 2rem;"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">GESTIÓN CURSOS</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item">
            <a href="../home.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <!-- Gestión -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Gestión</span>
        </li>

        <li class="menu-item">
            <a href="../estudiantes/estudiantes.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Estudiantes">Estudiantes</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="../cursos/cursos.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book"></i>
                <div data-i18n="Cursos">Cursos</div>
            </a>
        </li>

        <li class="menu-item">
            <a href="../inscripciones/inscripciones.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-check"></i>
                <div data-i18n="Inscripciones">Inscripciones</div>
            </a>
        </li>

        <!-- Administración -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Administración</span>
        </li>

        <li class="menu-item">
            <a href="../usuarios/usuarios.views.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div data-i18n="Usuarios">Usuarios</div>
            </a>
        </li>
    </ul>
</aside>