jQuery(document).ready(function($) {
    'use strict';
    
    // Initialisation du composant Select2 sur les filtres
    $('.photo-select').select2({
        minimumResultsForSearch: Infinity // Masque la barre de recherche
    });

    // Gestion du menu Burger Mobile
    $(document).on('click', '.burger-btn', function() {
        $(this).toggleClass('open');
        $('.main-navigation').toggleClass('open');
    });

    // Fermeture du menu mobile au clic sur un lien du menu
    $(document).on('click', '.main-navigation a', function() {
        $('.burger-btn').removeClass('open');
        $('.main-navigation').removeClass('open');
    });

    // Sélection de la modale et des éléments
    const $modal = $('#contact-modal');
    const $photoGrid = $('.photo-grid');
    const $loadMoreGrid = $('.load-more-grid');

    // Ouverture de la modale au clic & remplissage dynamique du champ RÉF. PHOTO
    // cible les liens du menu ou boutons avec la classe .menu-item-contact ou l'ID #btn-contact
    $(document).on('click', '#menu-item-contact a, .btn-contact, a[href="#contact"]', function(event) {
        event.preventDefault();

        // Récupère la référence depuis l'attribut data-reference ou depuis la page
        const photoRef = $(this).data('reference') || $('#single-photo-ref').text().trim();

        // Cible le champ texte de CF7 
        const $refInput = $('.modal-body input[name="ref-photo"]');

        if ($refInput.length && photoRef) {
            $refInput.val(photoRef);
        }

        $modal.addClass('open').attr('aria-hidden', 'false');
    });

    // Fermeture de la modale au clic en dehors du contenu (sur l'overlay sombre)
    $(document).on('click', '#contact-modal', function(event) {
        if ($(event.target).is('#contact-modal')) {
            $modal.removeClass('open').attr('aria-hidden', 'true');
        }
    });

    /* Gestion des photos de la page d'accueil */

    // Fonction récupérer et afficher les photos
    function fetch_photos(isFilterChange = false) {
        let displayed_photo = [];

        // S'il n'y a pas de changement de filtre, on récupère les ID des photos déjà affichées
        if (!isFilterChange) {
            $('.photo-block').each(function() {
                let id = $(this).attr('data-id');
                if (id) {
                    displayed_photo.push(id);
                }
            });
        }

        // Récupération des valeurs des filtres
        let categorie = $('#filter-categorie-photo').val();
        let format    = $('#filter-format').val();
        let order     = $('#filter-order').val();

        $.ajax({
            url: ajax_params.ajaxurl,
            type: 'POST',
            data: {
                'action': 'load_more_photos',
                'displayed_photo': displayed_photo,
                'categorie-photo': categorie,
                'format': format,
                'order': order
            },
            beforeSend: function() {
                if (isFilterChange) {
                    $photoGrid.css('opacity', '0.5'); // effet visuel au changement de filtre
                }
            },
            success: function(data) {
                $photoGrid.css('opacity', '1');

                if (data && data.trim() !== '' && !data.includes('no-photos')) {
                    if (isFilterChange) {
                        $photoGrid.html(data); // remplace la grille si filtre actif
                    } else {
                        $photoGrid.append(data); // ajoute la suite si "Charger plus"
                    }

                    // Reconnecte la lightbox à toutes les photos (anciennes + nouvelles au clic sur "Charger plus")
                    if (typeof Lightbox !== 'undefined' && typeof Lightbox.init === 'function') {
                        Lightbox.init();
                    }

                    $loadMoreGrid.show(); // on garde le bouton visible
                } else {
                    if (isFilterChange) {
                        $photoGrid.html(data);
                    }
                    $loadMoreGrid.hide(); // on masque le bouton s'il n'y a plus de photos
                }
            },
            error: function() {
                $photoGrid.css('opacity', '1');
            }
        });
    }

    // Événement type A : écoute des filtres avec Select2
    $('.photo-select').on('change.select2', function() {
        fetch_photos(true);
    });

    // Événement type B : clic sur le bouton "Charger plus"
    $(document).on('click', '.load-more-btn', function(e) {
        e.preventDefault();
        fetch_photos(false);
    });
});