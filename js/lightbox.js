// Fonction utilitaire pour récupérer l'ensemble des données d'une image
function getImageData(element) {
    return {
        url: element.getAttribute('href') || element.dataset.fullImg,
        ref: element.dataset.ref || '',
        cat: element.dataset.cat || ''
    };
}

class Lightbox {
 
    /**
     * Initialise les événements sur toutes les icônes plein écran
     */
    static init () {
        const links = Array.from(document.querySelectorAll('.icon-fullscreen'));
        // Tableau d'objets { url, ref, cat }
        const gallery = links.map(link => getImageData(link)).filter(item => item.url);

        links.forEach(link => {
            link.removeEventListener('click', Lightbox.handleClick);
            link.addEventListener('click', e => Lightbox.handleClick(e, gallery));
        });
    }

    static handleClick (e, gallery) {
        e.preventDefault();
        const data = getImageData(e.currentTarget);
        if (data.url) {
            new Lightbox(data, gallery);
        }
    }

    /**
     * @param {Object} data - Données de la photo cliquée
     * @param {string} data.url - URL de l'image
     * @param {string} data.ref - Référence de la photo
     * @param {string} data.cat - Catégorie de la photo
     * @param {Array<Object>} images - Liste des objets {url, ref, cat} de la galerie
     */

    constructor (data, images) {
        this.images = images; // Tableau d'objets
        this.element = this.buildDOM();
        this.loadImage(data);
        document.body.appendChild(this.element);
        this.open();
    }

    /**
     * Ouvre la lightbox en lui ajoutant la classe .open
     */

    open () {
        this.element.classList.add('open');
    }

    /**
     * Génère la structure HTML de la lightbox
     * @return {HTMLElement}
     */

    buildDOM () {
        const dom = document.createElement('div');
        dom.classList.add('lightbox');
        
        // Structure HTML avec la zone d'infos sous l'image
        dom.innerHTML = `<button class="lightbox__close">Fermer</button>
            <div class="lightbox__container">
                <!-- Zone image + flèches -->
                <div class="lightbox__media-container">
                    <button class="lightbox__prev" aria-label="Photo précédente">Précédent</button>
                    <div class="lightbox__media"></div>
                    <button class="lightbox__next" aria-label="Photo suivante">Suivant</button>
                </div>

                <!-- Zone infos en dessous -->
                <div class="lightbox__infos">
                    <span class="lightbox__ref"></span>
                    <span class="lightbox__category"></span>
                </div>
            </div>`;
        
        dom.querySelector('.lightbox__close').addEventListener('click', this.close.bind(this));
        dom.querySelector('.lightbox__next').addEventListener('click', this.next.bind(this));
        dom.querySelector('.lightbox__prev').addEventListener('click', this.prev.bind(this));
        
        return dom;
    }

    /**
     * Charge l'image dans le conteneur avec un loader
     * @param {data} Données 
     */

    loadImage (data) {
        this.currentData = data;
        const image = new Image();
        const mediaContainer = this.element.querySelector('.lightbox__media');
        const refSpan = this.element.querySelector('.lightbox__ref');
        const catSpan = this.element.querySelector('.lightbox__category');
        const loader = document.createElement('img'); // ajout d'un loader pendant le chargement
        
        loader.classList.add('lightbox__loader');
        
        // Emplacement dynamique via la variable globale du thème WordPress
        const themeUrl = (typeof ajax_params !== 'undefined') ? ajax_params.theme_url : '';
        loader.src = themeUrl ? `${themeUrl}/assets/images/loader.svg` : '/assets/images/loader.svg';
        
        mediaContainer.innerHTML = '';
        mediaContainer.appendChild(loader);

        // Mise à jour des textes d'informations
        refSpan.textContent = data.ref || '';
        catSpan.textContent = data.cat ? data.cat.toUpperCase() : '';

        image.onload = () => {
            if (mediaContainer.contains(loader)) {
                mediaContainer.removeChild(loader);
            }
            mediaContainer.appendChild(image);
        };
        image.src = data.url;
    }

    close (e) {
        if (e) e.preventDefault();
        if (this.element && this.element.parentElement) {
            this.element.parentElement.removeChild(this.element);
        }
    }

    next (e) {
        e.preventDefault();
        let i = this.images.findIndex(item => item.url === this.currentData.url);
        if (i === this.images.length - 1) { // si sur la dernière image
            i = -1; // Repart du début
        }
        this.loadImage(this.images[i + 1]);
    }

    prev (e) {
        e.preventDefault();
        let i = this.images.findIndex(item => item.url === this.currentData.url);
        if (i <= 0) { // si sur la première image
            i = this.images.length; // Repart de la fin
        }
        this.loadImage(this.images[i - 1]);
    }
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', () => {
    Lightbox.init();
});