<?php
/**
 * Template pour l'affichage des contenus uniques (Articles / Photos)
 *
 * @package MotaPhoto
 */

get_header();
?>

<main id="primary" class="site-main container">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" 
        <?php 
        // Article unique
        post_class('single-post-content'); 
        ?>>
            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <div class="entry-content">
                <?php
                // Affiche l'image à la une si elle existe
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail('full');
                }

                // Affiche le contenu principal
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