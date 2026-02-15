<?php include(__DIR__ . '/includes/config.php'); ?>
<!DOCTYPE html>
<html lang="es" itemscope itemtype="http://schema.org/WebPage">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>favicon.svg">
  <title>Vida Estudiantil | Universidad de Montemorelos</title>
  <meta name="description" content="Portal de Vida Estudiantil de la Universidad de Montemorelos. Eventos, clubes, deportes y actividades cocurriculares.">
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Soft UI CSS -->
  <link id="pagestyle" href="<?php echo SOFTUI_ASSETS; ?>css/soft-design-system-pro.css?v=1.2.0" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?php echo PUBLIC_ASSETS; ?>css/landing.css" />
</head>

<body class="about-us">
  <!-- ==================== NAVBAR ==================== -->
  <?php include(__DIR__ . '/includes/navbar.php'); ?>

  <!-- ==================== HERO ==================== -->
  <header class="bg-gradient-dark" id="hero">
    <div class="page-header min-vh-100" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved8.jpg');">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center mx-auto my-auto">
            <h1 class="text-white pt-3 mt-n5">Vive tu experiencia en la <span class="text-white" id="typed"></span></h1>
            <div id="typed-strings">
              <h1>Universidad de Montemorelos</h1>
              <h1>comunidad</h1>
              <h1>aventura</h1>
              <h1>servicio</h1>
            </div>
            <p class="lead mb-4 text-white opacity-8">Descubre todo lo que la vida universitaria tiene para ti. Eventos, clubes, deportes y mucho mas te esperan.</p>
            <a href="#actividades" class="btn bg-white text-dark btn-lg">
              <i class="fas fa-arrow-down me-2"></i> Descubre mas
            </a>
            <h6 class="text-white mb-2 mt-5">Siguenos en</h6>
            <div class="d-flex justify-content-center">
              <a href="javascript:;"><i class="fab fa-facebook text-lg text-white me-4"></i></a>
              <a href="javascript:;"><i class="fab fa-instagram text-lg text-white me-4"></i></a>
              <a href="javascript:;"><i class="fab fa-youtube text-lg text-white"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="position-absolute w-100 z-index-1 bottom-0">
        <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 40" preserveAspectRatio="none" shape-rendering="auto">
          <defs>
            <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
          </defs>
          <g class="moving-waves">
            <use xlink:href="#gentle-wave" x="48" y="-1" fill="rgba(255,255,255,0.40)" />
            <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.35)" />
            <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.25)" />
            <use xlink:href="#gentle-wave" x="48" y="8" fill="rgba(255,255,255,0.20)" />
            <use xlink:href="#gentle-wave" x="48" y="13" fill="rgba(255,255,255,0.15)" />
            <use xlink:href="#gentle-wave" x="48" y="16" fill="rgba(255,255,255,1)" />
          </g>
        </svg>
      </div>
    </div>
  </header>

  <!-- ==================== ACTIVIDADES - Info Cards ==================== -->
  <section class="py-7" id="actividades">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="row justify-content-start">
            <div class="col-md-6">
              <div class="info">
                <div class="icon icon-shape text-center">
                  <i class="fas fa-calendar-days fa-2x text-primary"></i>
                </div>
                <h5>Eventos</h5>
                <p>Actividades culturales, espirituales y sociales durante todo el semestre para la comunidad universitaria.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info">
                <div class="icon icon-shape text-center">
                  <i class="fas fa-people-group fa-2x text-primary"></i>
                </div>
                <h5>Clubes</h5>
                <p>Unete a clubes estudiantiles de tu interes: musica, arte, tecnologia, servicio comunitario y mas.</p>
              </div>
            </div>
          </div>
          <div class="row justify-content-start">
            <div class="col-md-6">
              <div class="info">
                <div class="icon icon-shape text-center">
                  <i class="fas fa-futbol fa-2x text-primary"></i>
                </div>
                <h5>Deportes</h5>
                <p>Participa en ligas y torneos deportivos. Futbol, basquetbol, voleibol y muchas disciplinas mas.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="info">
                <div class="icon icon-shape text-center">
                  <i class="fas fa-book-open fa-2x text-primary"></i>
                </div>
                <h5>Cocurriculares</h5>
                <p>Complementa tu formacion academica con actividades que desarrollan habilidades de liderazgo y servicio.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 ms-auto mt-lg-0 mt-4">
          <div class="card shadow-lg">
            <div class="card-header p-0 mx-3 mt-3 position-relative z-index-1">
              <div class="d-block blur-shadow-image">
                <img src="<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved5.jpg" alt="Evento destacado" class="img-fluid shadow rounded-3">
              </div>
            </div>
            <div class="card-body">
              <span class="badge rounded-pill bg-primary mb-2">Evento Destacado</span>
              <h5 class="mt-1">Semana de Bienvenida</h5>
              <p>Actividades de integracion para nuevos y actuales estudiantes. Conoce amigos, participa en dinamicas y descubre todo lo que la UM tiene para ti.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== ACTIVIDADES - Cards con imagen de fondo ==================== -->
  <section class="features-3 py-7">
    <div class="container">
      <div class="row text-center justify-content-center">
        <div class="col-lg-6">
          <span class="badge rounded-pill badge-primary mb-2">Vida Estudiantil</span>
          <h2>Explora nuestras actividades</h2>
          <p>Descubre las diferentes areas en las que puedes participar y crecer durante tu experiencia universitaria.</p>
        </div>
      </div>
      <div class="row mt-5">
        <div class="col-lg-4 mb-lg-0 mb-4">
          <a href="javascript:;">
            <div class="card card-background move-on-hover mb-4">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved1.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Cultura y Arte</h4>
                <p>Expresion artistica, musica, teatro y actividades culturales para toda la comunidad.</p>
              </div>
            </div>
          </a>
          <a href="javascript:;">
            <div class="card card-background move-on-hover">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved6.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Ministerios</h4>
                <p>Grupos de servicio y ministerio que impactan la comunidad universitaria y la region.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-4 mb-lg-0 mb-4">
          <a href="javascript:;">
            <div class="card card-background move-on-hover mb-4">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved7.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Deportes</h4>
                <p>Competencias, torneos y actividades deportivas para mantenerte activo y saludable.</p>
              </div>
            </div>
          </a>
          <a href="javascript:;">
            <div class="card card-background move-on-hover">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved9.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Clubes Estudiantiles</h4>
                <p>Encuentra tu comunidad en alguno de nuestros clubes y desarrolla nuevas habilidades.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-4">
          <a href="javascript:;">
            <div class="card card-background move-on-hover mb-4">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved4.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Liderazgo</h4>
                <p>Programas de formacion de lideres que marcan la diferencia en su entorno.</p>
              </div>
            </div>
          </a>
          <a href="javascript:;">
            <div class="card card-background move-on-hover">
              <div class="full-background" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved3.jpg')"></div>
              <div class="card-body pt-12">
                <h4 class="text-white">Servicio Comunitario</h4>
                <p>Proyectos de impacto social donde los estudiantes contribuyen al bienestar de la comunidad.</p>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== GALERIA ==================== -->
  <section class="py-4 position-relative overflow-hidden" id="galeria">
    <img src="<?php echo SOFTUI_ASSETS; ?>img/shapes/waves-white.svg" alt="pattern" class="position-absolute top-0 opacity-6">
    <div class="container-fluid">
      <div class="row">
        <div class="col-10 mx-auto bg-gradient-dark border-radius-lg">
          <div class="row py-5">
            <div class="col-xl-4 col-md-6 px-5 position-relative">
              <img class="img border-radius-md max-width-300 w-100 position-relative z-index-2" src="<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved2.jpg" alt="Vida estudiantil">
            </div>
            <div class="col-xl-4 col-md-5 z-index-2 position-relative px-md-3 px-5 my-md-auto mt-4">
              <div>
                <i class="fas fa-quote-left fa-2x text-primary mb-3"></i>
              </div>
              <p class="text-lg text-white">
                La vida universitaria en la UM es una experiencia transformadora.
                Aqui no solo creces academicamente, sino que formas amistades
                para toda la vida y descubres tu verdadero potencial.
              </p>
              <p class="text-white font-weight-bold text-sm">Vida Estudiantil UM</p>
              <hr class="vertical start-100 ms-n5 d-xl-block d-none">
            </div>
            <div class="col-1 d-xl-block d-none"></div>
            <div class="col-xl-2 col-12 px-xl-0 px-5 my-xl-auto mt-4">
              <h3 class="text-white mt-xl-0 mt-5">20+</h3>
              <p class="text-sm text-white opacity-8">Clubes y organizaciones estudiantiles activos</p>
              <h3 class="text-white mt-4">50+</h3>
              <p class="text-sm text-white opacity-8">Eventos por semestre</p>
              <h3 class="text-white mt-4">1,000+</h3>
              <p class="text-sm text-white opacity-8">Estudiantes participando activamente</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== GALERIA - Grid de imagenes ==================== -->
  <section class="py-5">
    <div class="container">
      <div class="row text-center mb-4">
        <div class="col-12">
          <h3 class="text-gradient text-primary">Momentos que nos definen</h3>
          <p class="text-muted">Una mirada a lo que vivimos dia a dia en la Universidad de Montemorelos</p>
        </div>
      </div>
      <div class="row g-3">
        <?php
        $sqlUploads = $db->query("SELECT * FROM SYSTEM_UPLOADS ORDER BY FECHA DESC LIMIT 12");
        if ($db->rows($sqlUploads) > 0) :
          foreach ($sqlUploads as $img) :
        ?>
        <div class="col-lg-4 col-md-6">
          <div class="card card-background move-on-hover gallery-item">
            <div class="full-background" style="background-image: url('<?php echo htmlspecialchars($img['URL']); ?>')"></div>
            <div class="card-body py-7">
              <p class="text-white text-sm mb-0"><?php echo htmlspecialchars($img['NOMBRE']); ?></p>
            </div>
          </div>
        </div>
        <?php
          endforeach;
        else :
        ?>
        <div class="col-12 text-center py-5">
          <i class="fas fa-images fa-3x text-muted mb-3"></i>
          <p class="text-muted">Aun no hay imagenes en la galeria. Sube imagenes desde el panel de administracion.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==================== DIRECTORIO - Datos del módulo Ejemplo ==================== -->
  <section class="py-5" id="directorio">
    <div class="container">
      <div class="row text-center mb-4">
        <div class="col-lg-6 mx-auto">
          <span class="badge rounded-pill badge-primary mb-2">Comunidad</span>
          <h3 class="text-gradient text-primary">Directorio</h3>
          <p class="text-muted">Conoce a los miembros de nuestra comunidad estudiantil</p>
        </div>
      </div>
      <div class="row">
        <?php
        $sqlExample = $db->query("SELECT * FROM EXAMPLE ORDER BY ID DESC");
        if ($db->rows($sqlExample) > 0) :
          foreach ($sqlExample as $row) :
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon icon-shape bg-primary shadow text-center rounded-circle me-3">
                  <i class="fas fa-user text-white opacity-10"></i>
                </div>
                <h5 class="mb-0"><?php echo htmlspecialchars($row['NOMBRE']); ?></h5>
              </div>
              <p class="text-sm text-muted mb-2">
                <i class="fas fa-envelope me-2 text-primary"></i>
                <?php echo htmlspecialchars($row['CORREO']); ?>
              </p>
              <?php if (!empty($row['OBSERVACIONES'])) : ?>
              <p class="mb-0"><?php echo htmlspecialchars($row['OBSERVACIONES']); ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php
          endforeach;
        else :
        ?>
        <div class="col-12 text-center py-5">
          <i class="fas fa-address-book fa-3x text-muted mb-3"></i>
          <p class="text-muted">Aun no hay registros disponibles.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==================== INFO GENERAL ==================== -->
  <section class="py-sm-7 py-4" id="info">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h3 class="text-gradient text-primary mb-0 mt-2">Sobre Vida Estudiantil</h3>
          <h3>Formacion integral para tu futuro</h3>
          <p>El Departamento de Vida Estudiantil de la Universidad de Montemorelos se dedica a complementar la formacion academica con experiencias que desarrollan al estudiante de manera integral: espiritual, social, fisica e intelectualmente.</p>
          <p>Nuestro objetivo es crear un ambiente universitario donde cada estudiante pueda descubrir sus talentos, desarrollar su liderazgo y servir a su comunidad.</p>
          <a href="javascript:;" class="text-primary icon-move-right">Conoce mas sobre nosotros
            <i class="fas fa-arrow-right text-sm ms-1"></i>
          </a>
        </div>
        <div class="col-lg-6 mt-lg-0 mt-5 ps-lg-0 ps-0">
          <div class="p-3 info-horizontal">
            <div class="icon icon-shape rounded-circle bg-primary shadow text-center">
              <i class="fas fa-seedling opacity-10"></i>
            </div>
            <div class="description ps-3">
              <h5 class="mb-0">Desarrollo Personal</h5>
              <p class="mb-0">Programas y talleres que fomentan el crecimiento personal, la inteligencia emocional y el autoconocimiento de cada estudiante.</p>
            </div>
          </div>
          <div class="p-3 info-horizontal">
            <div class="icon icon-shape rounded-circle bg-primary shadow text-center">
              <i class="fas fa-hands-helping opacity-10"></i>
            </div>
            <div class="description ps-3">
              <h5 class="mb-0">Liderazgo y Servicio</h5>
              <p class="mb-0">Oportunidades para liderar proyectos, organizar eventos y servir a la comunidad universitaria y regional.</p>
            </div>
          </div>
          <div class="p-3 info-horizontal">
            <div class="icon icon-shape rounded-circle bg-primary shadow text-center">
              <i class="fas fa-heart opacity-10"></i>
            </div>
            <div class="description ps-3">
              <h5 class="mb-0">Bienestar Estudiantil</h5>
              <p class="mb-0">Apoyo integral para que tu experiencia universitaria sea saludable, equilibrada y enriquecedora en todas las areas de tu vida.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CTA PRE-FOOTER ==================== -->
  <section class="my-5 py-5 bg-gradient-dark position-relative" style="background-image: url('<?php echo SOFTUI_ASSETS; ?>img/curved-images/curved8.jpg');">
    <span class="mask bg-gradient-dark opacity-8"></span>
    <div class="container position-relative z-index-2">
      <div class="row">
        <div class="col-lg-5 col-md-8 m-auto text-start">
          <h3 class="text-white mb-lg-0 mb-5">
            Forma parte de nuestra comunidad estudiantil. Tu historia en la UM comienza aqui.
          </h3>
        </div>
        <div class="col-lg-6 m-auto">
          <div class="row">
            <div class="col-sm-4 col-6 ps-sm-0 ms-auto">
              <a href="javascript:;" class="btn bg-gradient-warning mb-0 ms-lg-3 ms-sm-2 mb-sm-0 mb-2 me-auto w-100 d-block">Contactanos</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <?php include(__DIR__ . '/includes/footer.php'); ?>

  <!-- ==================== SCRIPTS ==================== -->
  <script src="<?php echo SOFTUI_ASSETS; ?>js/core/popper.min.js" type="text/javascript"></script>
  <script src="<?php echo SOFTUI_ASSETS; ?>js/core/bootstrap.min.js" type="text/javascript"></script>
  <script src="<?php echo SOFTUI_ASSETS; ?>js/plugins/perfect-scrollbar.min.js"></script>
  <script src="<?php echo SOFTUI_ASSETS; ?>js/plugins/typedjs.js"></script>
  <script src="<?php echo SOFTUI_ASSETS; ?>js/plugins/countup.min.js"></script>
  <script src="<?php echo SOFTUI_ASSETS; ?>js/soft-design-system-pro.min.js?v=1.2.0" type="text/javascript"></script>
  <script src="<?php echo PUBLIC_ASSETS; ?>js/landing.js"></script>
</body>

</html>
