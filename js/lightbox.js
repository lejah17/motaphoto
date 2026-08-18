// Fonction utilitaire pour récupérer l'URL de l'image
function getImageUrl(element) {
    let url = element.getAttribute('href');
    if (!url) {
        url = element.dataset.fullImg;
    }
    return url;
}

class Lightbox {

    /**
     * Initialise les événements sur toutes les icônes plein écran
     */
    static init () {
        const links = Array.from(document.querySelectorAll('.icon-fullscreen'));
        
        // Construction du tableau de toutes les URLs de la page
        const gallery = links.map(link => getImageUrl(link));

        links.forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const url = getImageUrl(e.currentTarget);
                
                if (url) {
                    new Lightbox(url, gallery);
                }
            });
        });
    }

    /**
     * @param {string} url - URL de l'image cliquée
     * @param {Array} images - Liste de toutes les URLs de la galerie
     */
    constructor (url, images) {
        this.images = images;
        this.element = this.buildDOM();
        this.loadImage(url);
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
        dom.innerHTML = `<button class="lightbox__close">Fermer</button>
            <button class="lightbox__next">Suivant</button>
            <button class="lightbox__prev">Précédent</button>
            <div class="lightbox__container"></div>`;
        
        dom.querySelector('.lightbox__close').addEventListener('click', this.close.bind(this));
        dom.querySelector('.lightbox__next').addEventListener('click', this.next.bind(this));
        dom.querySelector('.lightbox__prev').addEventListener('click', this.prev.bind(this));
        
        return dom;
    }

    /**
     * Charge l'image dans le conteneur avec un loader
     * @param {string} url 
     */
    loadImage (url) {
        this.url = url;
        const image = new Image();
        const container = this.element.querySelector('.lightbox__container');
        const loader = document.createElement('div');
        loader.classList.add('lightbox__loader');
        
        container.innerHTML = '';
        container.appendChild(loader);
        
        image.onload = () => {
            container.removeChild(loader);
            container.appendChild(image);
        };
        image.src = url;
    }

    /**
     * Ferme la lightbox et la retire du DOM
     */
    close (e) {
        if (e) {
            e.preventDefault();
        }
        if (this.element.parentElement) {
            this.element.parentElement.removeChild(this.element);
        }
    }

    /**
     * Passe à l'image suivante
     */
    next (e) {
        e.preventDefault();
        let i = this.images.findIndex(image => image === this.url);
        if (i === this.images.length - 1) {
            i = -1;
        }
        this.loadImage(this.images[i + 1]);
    }

    /**
     * Passe à l'image précédente
     */
    prev (e) {
        e.preventDefault();
        let i = this.images.findIndex(image => image === this.url);
        if (i === 0) {
            i = this.images.length;
        }
        this.loadImage(this.images[i - 1]);
    }
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', () => {
    Lightbox.init();
});