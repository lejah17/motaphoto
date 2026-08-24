<?php
/**
 * Template part pour l'affichage d'un bloc photo dans une grille
 */
$photo_id     = get_the_ID();
$post_url     = get_permalink();
$full_img_url = get_the_post_thumbnail_url($photo_id, 'full');
$reference    = get_field('reference');
$categories   = get_the_terms($photo_id, 'categorie-photo');
$category_name = (!empty($categories) && !is_wp_error($categories)) ? $categories[0]->name : '';
?>

<div class="photo-block" data-id="<?php echo esc_attr($photo_id); ?>">
    <?php the_post_thumbnail('full', ['class' => 'photo-item-img']); ?>
    
    <!-- Overlay au survol -->
    <div class="photo-block-overlay">
        <a href="<?php echo esc_url($post_url); ?>" class="icon-eye">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon_eye.svg" alt="Voir la photo">
        </a>

        <button class="icon-fullscreen" data-full-img="<?php echo esc_url($full_img_url); ?>" data-ref="<?php echo esc_attr($reference); ?>" data-cat="<?php echo esc_attr($category_name); ?>">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon_fullscreen.svg" alt="Plein écran">
        </button>

        <div class="photo-block-info">
            <span class="photo-title"><?php echo esc_html(get_the_title()); ?></span>
            <span class="photo-category"><?php echo esc_html($category_name); ?></span>
        </div>
    </div>
</div>