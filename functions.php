<?php
/**
 * Fonctions et configurations du thème MotaPhoto
 */

// Fonction pour charger les scripts et styles
function motaphoto_enqueue_assets() {
    // Enqueue Google Fonts 
    wp_enqueue_style(
        'motaphoto-fonts', 
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300&family=Space+Mono:ital,wght@0,400;1,400;1,700&display=swap'
    );

    // Style principal
    wp_enqueue_style(
        'motaphoto-style', 
        get_stylesheet_uri(), 
        array('motaphoto-fonts')
    );

    // jQuery 
    wp_enqueue_script('jquery');

    // Script Lightbox (placé dans le footer avec 'true')
    wp_enqueue_script(
        'motaphoto-lightbox', 
        get_template_directory_uri() . '/js/lightbox.js', 
        array('jquery'), 
        '1.0', 
        true
    );

    // Script JS personnalisé (placé dans le footer avec 'true')
    wp_enqueue_script(
        'motaphoto-scripts', 
        get_template_directory_uri() . '/js/scripts.js', 
        array('jquery', 'motaphoto-lightbox'), 
        true
    );

    // Prérequis pour la requête Ajax
    wp_localize_script(
        'motaphoto-scripts', 
        'ajax_params',     
        array(
            'ajaxurl' => admin_url('admin-ajax.php')
        )
    );
}
// Hook pour exécuter le chargement des scripts et styles
add_action('wp_enqueue_scripts', 'motaphoto_enqueue_assets');


// Fonction de configuration du thème 
function motaphoto_setup() {
    // Permet à WordPress de gérer la balise <title> automatiquement
    add_theme_support('title-tag');

    // Active la prise en charge des images à la une
    add_theme_support('post-thumbnails');
}


// Fonction pour les menus
function register_my_menu() {
    register_nav_menus( array(
        'main-menu'   => __( 'Menu principal', 'motaphoto' ),
        'footer-menu' => __( 'Menu pied de page', 'motaphoto' ),
    ) );
}

// Hook pour initialiser les fonctionnalités
add_action( 'after_setup_theme', 'register_my_menu', 'motaphoto_setup' );

// Chargement du Walker d'accessibilité pour les menus
require_once get_template_directory() . '/inc/walker-menu.php';

// Fonction pour le bouton "Charger plus" et pour les filtres et le tri d'affichage
function load_more_photos() {
    // récupération des ID déjà affichés
    $displayed_photo = isset($_POST['displayed_photo']) ? array_map('intval', $_POST['displayed_photo']) : array();

    // récupération des filtres actifs
    $categorie = isset($_POST['categorie-photo']) ? sanitize_text_field($_POST['categorie-photo']) : '';
    $format    = isset($_POST['format']) ? sanitize_text_field($_POST['format']) : '';
    $order     = isset($_POST['order']) ? sanitize_text_field($_POST['order']) : 'DESC';

    // Si un filtre est actif, on vide le tableau d'exclusion pour repartir de zéro
    if (!empty($categorie) || !empty($format)) {
        $displayed_photo = array();
    }

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'orderby'        => (!empty($categorie) || !empty($format)) ? 'date' : 'rand', // tri par date si filtre actif, sinon aléatoire
        'order'          => $order,
        'post__not_in'   => $displayed_photo, // exclut les photos déjà affichées
        'tax_query'      => array('relation' => 'AND'),
    );

    if (!empty($categorie)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'categorie-photo',
            'field'    => 'slug',
            'terms'    => $categorie,
        );
    }

    if (!empty($format)) {
        $args['tax_query'][] = array(
            'taxonomy' => 'format',
            'field'    => 'slug',
            'terms'    => $format,
        );
    }

    $photo_query = new WP_Query($args);

    if ($photo_query->have_posts()) :
        while ($photo_query->have_posts()) : $photo_query->the_post();
            get_template_part('templates_part/photo-block'); // appel le template-part tant qu'il y a des photos à afficher
        endwhile;
        wp_reset_postdata();
    endif;

    // obligatoire à la fin d'une fonction AJAX WordPress pour fermer la connexion
    wp_die();
}
// associe la fonction aux requêtes AJAX de WordPress (utilisateurs connectés et non-connectés)
add_action('wp_ajax_load_more_photos', 'load_more_photos');
add_action('wp_ajax_nopriv_load_more_photos', 'load_more_photos');
