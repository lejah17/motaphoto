<?php
/**
 * Template pour l'affichage des pages statiques
 *
 * @package MotaPhoto
 */

get_header();
?>

<main id="primary" class="site-main container">

    <?php
    while ( have_posts() ) :
        // Prépare toutes les variables et données de la page courante
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <div class="entry-content">
                <?php
                // Conteneur principal du texte depuis l'éditeur WP
                the_content();
                ?>
            </div>
        </article>

        <?php
    endwhile;
    ?>

</main>

<?php
get_footer();