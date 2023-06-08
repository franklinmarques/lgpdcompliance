<nav class="header navbar fixed-top navbar-expand-sm bg-default clearfix bd-navbar">
    <div class="container-fluid">
            <span class="navbar-brand">
                <img src="<?= base_url('images/' . session('logomarca')) ?>" title="<?= session('empresa') ?>"
                     alt="<?= session('empresa') ?>">
            </span>
        <button id="header_notification_bar" class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebar"
                aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item mx-2">
                    <button id="btn_sidebar" class="btn btn-light rounded-circle" title="Mostrar/ocultar menu"><i
                                class="fa fa-bars"></i></button>
                </li>
                <li class="nav-item dropdown">
                    <button id="btn_theme" class="btn btn-light rounded-circle" title="Modo claro/escuro" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-circle-half-stroke"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#" onclick="toggleDarkMode('light')">
                                <i class="fa fa-sun"></i> Modo claro
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="toggleDarkMode('dark')">
                                <i class="fa fa-moon"></i> Modo escuro
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="toggleDarkMode()">
                                <i class="fa fa-circle-half-stroke"></i> Modo automático
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item mx-2 dropdown">
                    <button class="btn btn-light dropdown-toggle rounded-pill p-1" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <img class="rounded-circle" src="<?= base_url('images/' . session('foto')) ?>"
                             title="<?= session('nome') ?>" alt="" width="32" height="32">
                        <?= session('nome') ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="fa fa-circle-user"></i>
                                Meu perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fa fa-envelope"></i> Fale conosco</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?= url_to('logout') ?>"><i class="fa fa-power-off"></i>
                                Desconectar</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>