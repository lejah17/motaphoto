<?php
/**
 * Template Name: Single Photo
 * Template Post Type: photo
 */

get_header();
?>

<main id="primary" class="site-main single-photo-container">
    <?php
    while (have_posts()) :
        the_post();

        $photo_id = get_the_ID();
        // Récupération des données SCF
        $reference = get_field('reference');
        $type = get_field('type');
        
        // Récupération des taxonomies
        $categories = get_the_terms($photo_id, 'categorie-photo');
        // vérification que le champ "catégorie" n'est pas vide
        if (!empty($categories)) {
            $category_name = $categories[0]->name; // on appelle la case cochée dans le BO
            $category_slug = $categories[0]->slug; // ...et le slug associé
        } else { // sinon, on affiche rien
            $category_name = '';
            $category_slug = '';
}

        $formats = get_the_terms($photo_id, 'format');
        // idem
       if (!empty($formats)) {
            $format_name = $formats[0]->name;
        } else {
            $format_name = ''; 
}

        // Récupération de la date (année seulement)
        $date = get_the_date('Y');
        ?>

        <!-- SECTION 1 : infos + photo principale -->
        <section class="photo-detail-section">
            <div class="photo-info">
                <h2><?php the_title(); ?></h2>
                <ul>
                    <li>RÉFÉRENCE : <span id="single-photo-ref"><?php echo esc_html($reference); ?></span></li>
                    <li>CATÉGORIE : <?php echo esc_html($category_name); ?></li>
                    <li>FORMAT : <?php echo esc_html($format_name); ?></li>
                    <li>TYPE : <?php echo esc_html($type); ?></li>
                    <li>ANNÉE : <?php echo esc_html($date); ?></li>
                </ul>
            </div>
            
            <div class="photo-display">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('full'); ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- SECTION 2 : contact & navigation (flèches) -->
        <section class="photo-contact-navigation">
            <div class="contact-text">
                <p>Cette photo vous intéresse ?</p>
                <button type="button" class="btn-contact" data-reference="<?php echo esc_attr($reference); ?>">Contact</button>
            </div>

            <div class="photo-navigation">
                <?php
                $next_post = get_next_post();
                $prev_post = get_previous_post();
                ?>
                <div class="nav-container"> <!-- zone globale pour les 2 miniatures -->
                    <div class="nav-thumbnail-preview"> <!-- Emplacement pour la miniature au survol -->
                    <!-- Mini-preview précédente (flèche gauche) -->    
                        <?php if ($prev_post) : ?>
                            <div class="mini-preview previous-preview">
                                <?php echo get_the_post_thumbnail($prev_post->ID, 'thumbnail'); ?>
                            </div>
                        <?php endif; ?>
                    <!-- Mini-preview suivante (flèche droite) -->
                        <?php if ($next_post) : ?>
                            <div class="mini-preview next-preview">
                                <?php echo get_the_post_thumbnail($next_post->ID, 'thumbnail'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="nav-arrows">
                        <?php if ($prev_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="nav-arrow previous-arrow">←</a>
                        <?php endif; ?>
                        <?php if ($next_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="nav-arrow next-arrow">→</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3 : photos apparentées -->
        <?php
        $related_args = array(
            'post_type'      => 'photo',
            'posts_per_page' => 2,
            'post__not_in'   => array($photo_id), // exclut la photo courante
            'tax_query'      => array(
            array(
                'taxonomy' => 'categorie-photo',
                'field'    => 'slug',
                'terms'    => $category_slug,
            ),
            ),
        );

        $related_query = new WP_Query($related_args);

        // On affiche la section QUE si la requête trouve au moins une autre photo
        if ($related_query->have_posts()) : 
        ?>
            <section class="related-photos-section">
                <h3>VOUS AIMEREZ AUSSI</h3>
                <div class="related-photos-grid">
                    <?php
                    while ($related_query->have_posts()) : $related_query->the_post();
                        // inclusion du template part réutilisable
                        get_template_part('templates_part/photo-block');
                    endwhile;
                    ?>
                </div>
            </section>
        <?php 
        endif;

    // réinitialiser les données globales de publication
    wp_reset_postdata(); 
    ?>

    <?php endwhile; ?>
</main>

<?php
get_footer();