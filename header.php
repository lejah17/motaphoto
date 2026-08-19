<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-container">
        
        <!-- Logo du site -->
        <div class="site-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="<?php bloginfo('name'); ?>">
            </a>
        </div>

        <!-- Bouton menu burger mobile -->
        <button class="burger-btn" aria-label="Menu mobile">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/burger_btn_open.svg" alt="Menu" class="burger-icon">
        </button>

        <!-- Navigation principale dynamique -->
        <nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Menu Principal', 'motaphoto'); ?>">
            <?php
            if (has_nav_menu('main-menu')) {
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'nav-menu',
                    'walker'         => new A11y_Walker_Nav_Menu() // utilisation du Walker
                ));
            } else {
                echo '<p class="no-menu-notice">Menu à définir dans Apparence > Menus</p>';
            }
            ?>
        </nav>

    </div>
</header>