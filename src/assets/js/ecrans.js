export default function initEcrans() {

    const ecrans = [...document.querySelectorAll('.ecran')];
    const accueil = ecrans[0];
    const rideau = document.querySelector('.transition');

    function montrer(suivant) {
        ecrans.forEach((ecran) => {
            ecran.hidden = ecran !== suivant;
        });
    }

    function afficher(id) {
        const suivant = document.getElementById(id) || accueil;
        const actuel = ecrans.find((ecran) => !ecran.hidden);

        if (suivant === actuel) return;
        if (!actuel) return montrer(suivant);

        fermer(() => {
            montrer(suivant);
            rideau.className = 'transition est-ouvre';
        });
    }

    function fermer(ensuite) {
        rideau.className = 'transition est-ferme';
        rideau.addEventListener('animationend', ensuite, { once: true });
    }

    function quitter(aller) {
        document.cookie = 'transition=1; path=/';
        fermer(aller);
    }

    document.querySelectorAll('.ecran form').forEach((formulaire) => {
        formulaire.addEventListener('submit', (e) => {
            e.preventDefault();
            quitter(() => formulaire.submit());
        });
    });

    document.querySelector('.lettering').closest('a').addEventListener('click', (e) => {
        e.preventDefault();
        if (location.search) quitter(() => location.href = '/');
        else location.hash = '';
    });

    window.addEventListener('hashchange', () => afficher(location.hash.slice(1)));
    montrer(document.getElementById(location.hash.slice(1)) || accueil);
}
