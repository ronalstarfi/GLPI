document.addEventListener('DOMContentLoaded', function () {
    var submenus = document.querySelectorAll('.dropdown-submenu');
    submenus.forEach(function(submenu) {
        var submenuToggle = submenu.querySelector('.dropdown-toggle');
        var submenuMenu = submenu.querySelector('.dropdown-menu');

        // Mostrar submenú en hover solo en escritorio
        submenuToggle.addEventListener('mouseenter', function () {
            if (window.innerWidth > 900) {
                submenuMenu.style.display = 'block';
            }
        });
        submenu.addEventListener('mouseleave', function () {
            if (window.innerWidth > 900) {
                submenuMenu.style.display = 'none';
            }
        });

        // Mostrar/ocultar submenú en click/tap (móvil y escritorio)
        submenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // <-- Esto evita que Bootstrap cierre el menú
            submenuMenu.style.display = submenuMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Evita que los clicks dentro del submenú cierren el menú principal
        submenuMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
});