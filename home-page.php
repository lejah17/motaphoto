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

        </div>
        <div class="photo-grid">
            <?php
                get_template_part('templates_part/photo-block');
            ?>
        </div>
        <div class="see-more-btn">

        </div>
    </section>

</main>

<?php
get_footer();