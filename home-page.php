<?php
/*
Template Name: Page d'accueil
*/

get_header();
?>

<main id="primary" class="site-main home-page-container">
    <?php
        // récupération de l'URL de l'image créée dans SCF
        $hero_bg_url = get_field('hero_bg');
    ?>
    <section class="hero-header">
        <div class="hero-header-display">
                <?php if ($hero_bg_url) : ?>
                    <!-- On affiche l'image avec l'URL de SCF -->
                    <img src="<?php echo esc_url($hero_bg_url); ?>" alt="Hero Header Photo">
                <?php endif; ?>
                <div class="hero-header-title">
                    <h1> PHOTOGRAPHE EVENT </h1>
                </div>
        </div>
    </section>

    <section class="photo-catalog">
        <div class="photo-filters">
            <div class="photo-filters-catform">
                <!-- 1. Filtre Catégorie -->
                <select id="filter-categorie-photo" class="photo-select">
                    <option value="">CATÉGORIES</option>
                    <?php
                    $categories = get_terms(array(
                        'taxonomy'   => 'categorie-photo', 
                        'hide_empty' => false,
                    ));
                    if (!empty($categories) && !is_wp_error($categories)) :
                        foreach ($categories as $cat) : ?>
                            <option value="<?php echo esc_attr($cat->slug); ?>">
                                <?php echo esc_html($cat->name); ?>
                            </option>
                    <?php endforeach;
                    endif;
                    ?>
                </select>

                <!-- 2. Filtre Format -->
                <select id="filter-format" class="photo-select">
                    <option value="">FORMATS</option>
                    <?php
                    $formats = get_terms(array(
                        'taxonomy'   => 'format', 
                        'hide_empty' => false,
                    ));
                    if (!empty($formats) && !is_wp_error($formats)) :
                        foreach ($formats as $format) : ?>
                            <option value="<?php echo esc_attr($format->slug); ?>">
                                <?php echo esc_html($format->name); ?>
                            </option>
                        <?php endforeach;
                    endif;
                    ?>
                </select>
            </div>

            <div class="photo-filters-date">
                <!-- 3. Tri par Date (valeurs fixes) -->
                <select id="filter-order" class="photo-select">
                    <option value="">TRIER PAR</option>
                    <option value="DESC">À partir des plus récentes</option>
                    <option value="ASC">À partir des plus anciennes</option>
                </select>
            </div>
        </div>
        
        <div class="photo-grid">
        <?php
            // arguments pour la WP_Query
            $args = array(
                'post_type' => 'photo',
                'orderby' => 'rand', // sélection aléatoire
                'posts_per_page' => 8, // 8 photos
        );

        $photo_query = new WP_Query($args);

            if ($photo_query->have_posts()) :
                while ($photo_query->have_posts()) : $photo_query->the_post();                
                    // pour chaque photo trouvée, on appelle le template part
                    get_template_part('templates_part/photo-block');
                endwhile;
            
                wp_reset_postdata();
            endif;
        ?>
    </div>
    <div class="load-more-grid">
        <button type="button" class="load-more-btn">Charger plus</button>
    </div>
    </div>
    </section>

</main>

<?php
get_footer();