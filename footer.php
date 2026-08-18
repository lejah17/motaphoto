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

<!-- Ajout de la modale de contact -->
<?php get_template_part('templates_part/modal-contact'); ?>

<!-- Ajout de la lightbox -->
<div class="lightbox">
  <button class="lightbox__close">Fermer</button>
  <button class="lightbox__next">Suivant</button>
  <button class="lightbox__prev">Précédent</button>
  <div class="lightbox__container">
    <img src= <?php get_template_part('templates_part/photo-block'); ?>>
        <div class="lightbox__infos">
            <span class="lightbox__ref"></span>
            <span class="lightbox__category"></span>
        </div>
  </div>
</div>


<?php wp_footer(); ?>
</body>
</html>

