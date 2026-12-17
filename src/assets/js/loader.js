import * as THREE from 'three';

export default function initLoader() {

    const loader = document.querySelector('.loader');
    const barre = loader.querySelector('.loader__barre');
    const images = [...document.images].filter((img) => !img.complete);
    const total = images.length + 1;
    let charges = 0;
    let etapes = 0;

    function avancer() {
        charges++;
        loader.style.setProperty('--progression', charges / total);
        if (charges === total) terminer();
    }

    function terminer() {
        etapes++;
        if (etapes < 2) return;

        loader.classList.add('est-fini');
        loader.addEventListener('transitionend', (e) => {
            if (e.target === loader) loader.remove();
        });
    }

    images.forEach((img) => {
        img.addEventListener('load', avancer, { once: true });
        img.addEventListener('error', avancer, { once: true });
    });

    THREE.DefaultLoadingManager.onLoad = () => {
        THREE.DefaultLoadingManager.onLoad = undefined;
        avancer();
    };

    barre.addEventListener('animationend', terminer);
}
