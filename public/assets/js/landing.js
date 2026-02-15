document.addEventListener('DOMContentLoaded', function () {
  // Typed.js initialization
  if (document.getElementById('typed')) {
    new Typed('#typed', {
      stringsElement: '#typed-strings',
      typeSpeed: 80,
      backSpeed: 50,
      backDelay: 2000,
      startDelay: 500,
      loop: true
    });
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var targetId = this.getAttribute('href');
      if (targetId === '#') return;
      var target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
        // Close mobile navbar if open
        var navCollapse = document.getElementById('navigation');
        if (navCollapse && navCollapse.classList.contains('show')) {
          var bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
          if (bsCollapse) bsCollapse.hide();
        }
      }
    });
  });

  // Navbar background change on scroll
  var navbar = document.querySelector('.navbar-transparent');
  if (navbar) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
        navbar.classList.remove('navbar-transparent');
      } else {
        navbar.classList.remove('scrolled');
        navbar.classList.add('navbar-transparent');
      }
    });
  }
});
