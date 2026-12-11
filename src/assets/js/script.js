const toggle = document.querySelector('.header__burger');
const nav = document.querySelector('.header__nav');
const icone = toggle.querySelector('img');

toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');

    toggle.setAttribute('aria-expanded', open);
    toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    icone.src = open ? '/assets/img/fermer.svg' : '/assets/img/menu.svg';
});