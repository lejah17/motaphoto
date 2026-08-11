jQuery(document).ready(function($) {
    
    // Sélection de la modale
    var $modal = $('#contact-modal');

    // Ouverture de la modale au clic 
    // cible les liens du menu ou boutons avec la classe .menu-item-contact ou l'ID #btn-contact
    $(document).on('click', '#menu-item-contact a, .btn-contact, a[href="#contact"]', function(event) {
        event.preventDefault();
        $('#contact-modal').addClass('open').attr('aria-hidden', 'false');
    });

    // Fermeture de la modale au clic en dehors du contenu (sur l'overlay sombre)
    $(document).on('click', '#contact-modal', function(event) {
        if ($(event.target).is('#contact-modal')) {
            $('#contact-modal').removeClass('open').attr('aria-hidden', 'true');
        }
    });

    // Remplissage dynamique du champ RÉF. PHOTO dans la modale
    $(document).on('click', '.btn-contact', function() {
        // Récupère la référence depuis l'attribut data-reference ou depuis la page
        var photoRef = $(this).data('reference') || $('#single-photo-ref').text().trim();

        // Cible le champ texte de CF7 
        var $refInput = $('.modal-body input[name="ref-photo"]');

        if ($refInput.length && photoRef) {
            $refInput.val(photoRef);
        }
    });

});

