<nav class="navbar navbar-expand-lg position-absolute top-0 z-index-3 w-100 shadow-none my-3 navbar-transparent">
  <div class="container">
    <a class="navbar-brand text-white font-weight-bolder" href="<?php echo PUBLIC_URL; ?>">
      <img src="<?php echo SITE_URL; ?>favicon.svg" alt="logo" height="30" class="me-2" style="filter: brightness(0) invert(1);">
      Vida Estudiantil
    </a>
    <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon mt-2">
        <span class="navbar-toggler-bar bar1"></span>
        <span class="navbar-toggler-bar bar2"></span>
        <span class="navbar-toggler-bar bar3"></span>
      </span>
    </button>
    <div class="collapse navbar-collapse w-100 pt-3 pb-2 py-lg-0" id="navigation">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="#hero">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="#actividades">Actividades</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="#galeria">Galeria</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="#info">Nosotros</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="#contacto">Contacto</a>
        </li>
      </ul>
      <ul class="navbar-nav d-lg-block d-none">
        <li class="nav-item">
          <a href="<?php echo SITE_URL; ?>login/" class="btn btn-sm btn-round mb-0 me-1 bg-white text-dark">
            <i class="fas fa-user-shield me-1"></i> Panel Admin
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
