// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

if (hamburger && navMenu) {
    console.log('✅ Hamburguesa encontrada:', hamburger);
    console.log('✅ Menú encontrado:', navMenu);

    hamburger.addEventListener('click', function () {
        console.log('🟡 Click en hamburguesa');
        console.log('🟡 Clases antes:', {
            hamburger: this.className,
            navMenu: navMenu.className
        });

        this.classList.toggle('active');
        navMenu.classList.toggle('active');

        console.log('🟢 Clases después:', {
            hamburger: this.className,
            navMenu: navMenu.className
        });
        console.log('🟢 Estado del menú:', navMenu.classList.contains('active') ? 'ABIERTO' : 'CERRADO');
    });

    // Close menu when clicking a link
    const navLinks = document.querySelectorAll('.nav-menu a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            console.log('🔴 Menú cerrado por click en enlace');
        });
    });

    // Cerrar menú al hacer click fuera
    document.addEventListener('click', (event) => {
        if (!navMenu.contains(event.target) && !hamburger.contains(event.target)) {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            console.log('🔴 Menú cerrado por click fuera');
        }
    });
} else {
    console.error('❌ No se encontraron elementos:', {
        hamburger: hamburger,
        navMenu: navMenu
    });
}