<footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-social">
                    <div class="social-icons">
                        <a href="https://www.instagram.com/grupovg_oficial"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com/share/1L6q4uxuLD/"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> GRUPO VG. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".nav-menu");
        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    </script>

    <?php wp_footer(); ?>
</body>
</html>