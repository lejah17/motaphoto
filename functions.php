<?php
// fonction qui va regrouper tout ce qu'il y a à charger
function motaphoto_enqueue_assets() {
    // Enqueue Google Fonts 
    wp_enqueue_style(
        'motaphoto-fonts', 
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300&family=Space+Mono:ital,wght@0,400;1,400;1,700&display=swap', 
    );

    // Style principal
    wp_enqueue_style(
        'motaphoto-style', 
        get_stylesheet_uri(), 
        array('motaphoto-fonts'), 
    );

    // jQuery
    wp_enqueue_script('jquery');

    // Script JS personnalisé
    wp_enqueue_script(
        'motaphoto-scripts', 
        get_template_directory_uri() . '/js/scripts.js', 
        array('jquery'),  
        true
    );
}
// hook pour exécuter la fonction au chargement
add_action('wp_enqueue_scripts', 'motaphoto_enqueue_assets');