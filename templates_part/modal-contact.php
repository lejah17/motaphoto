<?php
/**
 * Template part pour la modale de contact
 *
 * @package MotaPhoto
 */
?>

<div id="contact-modal" class="modal-overlay" aria-hidden="true">
    <div class="modal-content">
        <!-- Image / En-tête de la modale d'après la maquette Figma -->
        <div class="modal-header">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-header.png'); ?>" alt="Contact">
        </div>
        
        <!-- Insertion du formulaire Contact Form 7 -->
        <div class="modal-body">
            <?php echo do_shortcode('[contact-form-7 id="c60fde1" title="Formulaire de contact 1"]'); ?>
        </div>
    </div>
</div>