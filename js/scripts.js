jQuery(document).ready(function($) {
    
    // Sélection de la modale
    var $modal = $('#contact-modal');

    // Ouverture de la modale au clic 
    // cible les liens du menu ou boutons avec la classe .menu-item-contact ou l'ID #btn-contact
    $(document).on('click', '#menu-item-contact a, .btn-contact, a[href="#contact"]', function(event) {
        event.preventDefault();
        $modal.fadeIn(300).css('display', 'flex').attr('aria-hidden', 'false');
    });

    // Fermeture de la modale au clic en dehors du contenu (sur l'overlay sombre)
    $modal.on('click', function(event) {
        if ($(event.target).is('#contact-modal')) {
            $modal.fadeOut(300, function() {
                $(this).attr('aria-hidden', 'true');
            });
        }
    });

});