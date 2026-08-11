<?php
/**
 * Walker personnalisé pour l'accessibilité des menus (A11y)
 */

if (!class_exists('A11y_Walker_Nav_Menu')) {
    class A11y_Walker_Nav_Menu extends Walker_Nav_Menu {
        // Création d'une classe en étendant la classe de base Walker_Nav_Menu de WordPress
        public function start_el(&$output, $data_object, $depth = 0, $args = null, $current_object_id = 0) {
            // Restaure le nom d'usage $menu_item pour la lisibilité
            $menu_item = $data_object;

            $indent = ($depth) ? str_repeat("\t", $depth) : '';

            $classes = empty($menu_item->classes) ? array() : (array) $menu_item->classes;
            $classes[] = 'menu-item-' . $menu_item->ID;

            $args = apply_filters('nav_menu_item_args', $args, $menu_item, $depth);

            $class_names = implode(' ', apply_filters('nav_menu_css_class', array_filter($classes), $menu_item, $args, $depth));
            $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

            $id = apply_filters('nav_menu_item_id', 'menu-item-' . $menu_item->ID, $menu_item, $args, $depth);
            $id = $id ? ' id="' . esc_attr($id) . '"' : '';

            $output .= $indent . '<li' . $id . $class_names . '>';

            // Attributs du lien <a>
            $atts = array();
            $atts['title']  = !empty($menu_item->attr_title) ? $menu_item->attr_title : '';
            $atts['target'] = !empty($menu_item->target)     ? $menu_item->target     : '';
            if ('_blank' === $menu_item->target && empty($menu_item->xfn)) {
                $atts['rel'] = 'noopener';
            } else {
                $atts['rel'] = $menu_item->xfn;
            }
            $atts['href'] = !empty($menu_item->url) ? $menu_item->url : '';

            // AMÉLIORATIONS ACCESSIBILITÉ //
            // Si l'élément de menu correspond à la page actuellement visitée par l'utilisateur
            if ($menu_item->current) {
                // On ajoute l'attribut ARIA spécifiant aux lecteurs d'écran qu'il s'agit de la page courante
                $atts['aria-current'] = 'page';
            } 

            // On vérifie si le lien est paramétré dans WordPress pour s'ouvrir dans un nouvel onglet (target="_blank")
            if ('_blank' === $menu_item->target) {
                // On complète l'attribut title du lien avec une mention explicite pour l'accessibilité
                $atts['title'] = $menu_item->title . __(' (s\'ouvre dans un nouvel onglet)', 'motaphoto');
            }

            $atts = apply_filters('nav_menu_link_attributes', $atts, $menu_item, $args, $depth);

            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }

            $title = apply_filters('the_title', $menu_item->title, $menu_item->ID);
            $title = apply_filters('nav_menu_item_title', $title, $menu_item, $args, $depth);

            $item_output  = $args->before;
            $item_output .= '<a' . $attributes . '>';
            $item_output .= $args->link_before . $title . $args->link_after;
            $item_output .= '</a>';
            $item_output .= $args->after;

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args);
        }
    }
}