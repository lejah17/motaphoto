<footer class="site-footer">
    <div class="footer-container">
        
        <!-- Navigation Footer dynamique -->
        <nav class="footer-navigation" role="navigation" aria-label="<?php esc_attr_e('Menu Footer', 'motaphoto'); ?>">
            <?php
            if (has_nav_menu('footer-menu')) {
                wp_nav_menu(array(
                    'theme_location' => 'footer-menu',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'walker'         => new A11y_Walker_Nav_Menu() // utilisation du Walker
                ));
            }
            ?>
        </nav>

    </div>
</footer>

<!-- Ingestion de la modale de contact (nous la créerons à l'étape suivante) -->
<?php get_template_part('templates_part/modal-contact'); ?>

<?php wp_footer(); ?>
</body>
</html>