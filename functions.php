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

    // Script JS personnalisé (placé dans le footer avec 'true')
    wp_enqueue_script(
        'motaphoto-scripts', 
        get_template_directory_uri() . '/js/scripts.js', 
        array('jquery'), 
        true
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
