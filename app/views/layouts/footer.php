        <!-- Fin del contenido principal -->
    </main>


    <script>
        // Script para el menú hamburguesa
        const mobileMenu = document.getElementById('mobile-menu');
        const navMenu = document.querySelector('.navbar-menu');

        mobileMenu.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    </script>

</body>
</html>