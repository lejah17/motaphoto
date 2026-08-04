<?php
/**
 * Fichier principal du thème MotaPhoto (Fallback)
 */

get_header(); ?>

<main id="primary" class="site-main container">

    <?php
    if ( have_posts() ) :

        // La boucle WordPress pour afficher le contenu
        while ( have_posts() ) :
            the_post();
            
            the_content();

        endwhile;

    else :
        // Si aucune page n'est trouvée
        echo '<p>Aucun contenu trouvé.</p>';

    endif;
    ?>

</main>

<?php
get_footer();