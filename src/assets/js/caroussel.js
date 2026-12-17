export default function initCaroussel() {

    const conteneur = document.querySelector('.caroussel__albums');
    const section = conteneur.closest('.caroussel');
    const albums = [...conteneur.querySelectorAll('.album')];
    const fiches = [...section.querySelectorAll('.fiche')];
    const n = albums.length;
    let actif = 0;
    let courant = 0;
    let depart = null;
    let aGlisse = false;
    let affiche = -1;
    let ouvert = false;
    let jaillir = null;

    if (n === 0) return;

    const replier = (ecart) => ((ecart % n) + n + n / 2) % n - n / 2;

    albums.forEach((album, i) => {
        album.addEventListener('click', () => {
            if (aGlisse) return;
            if (ouvert) return fermer();
            if (i === affiche) return ouvrir();

            actif += replier(i - actif);
        });

        album.addEventListener('pointermove', (e) => {
            if (e.pointerType !== 'mouse' || depart || ouvert) return;

            const zone = album.getBoundingClientRect();
            album.style.setProperty('--souris-x', (e.clientX - zone.left) / zone.width * 2 - 1);
            album.style.setProperty('--souris-y', (e.clientY - zone.top) / zone.height * 2 - 1);
        });

        album.addEventListener('pointerleave', () => {
            album.style.removeProperty('--souris-x');
            album.style.removeProperty('--souris-y');
        });
    });

    conteneur.addEventListener('pointerdown', (e) => {
        if (ouvert) return;

        depart = { x: e.clientX, courant };
        aGlisse = false;
    });

    conteneur.addEventListener('pointermove', (e) => {
        if (!depart) return;

        const distance = e.clientX - depart.x;
        if (!aGlisse && Math.abs(distance) > 50) {
            aGlisse = true;
            conteneur.setPointerCapture(e.pointerId);
        }

        courant = depart.courant - distance / albums[0].offsetWidth;
    });

    function lacher(e) {
        if (!depart) return;

        const distance = e.clientX - depart.x;
        depart = null;
        if (!aGlisse) return;

        let cible = Math.round(courant);
        if (cible === actif && Math.abs(distance) > 40) cible -= Math.sign(distance);
        actif = cible;
    }

    window.addEventListener('pointerup', lacher);
    window.addEventListener('pointercancel', lacher);

    window.addEventListener('keydown', (e) => {
        if (conteneur.closest('.ecran').hidden) return;
        if (e.key === 'Escape') fermer();
        if (ouvert) return;
        if (e.key === 'ArrowRight') actif++;
        if (e.key === 'ArrowLeft') actif--;
    });

    let molette = 0;
    let pause = null;

    section.addEventListener('wheel', (e) => {
        if (ouvert || e.target.closest('.filtre')) return;
        e.preventDefault();

        if (pause) {
            clearTimeout(pause);
            pause = setTimeout(() => pause = null, 150);
            return;
        }

        molette += Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
        if (Math.abs(molette) < 30) return;

        actif += Math.sign(molette);
        molette = 0;
        pause = setTimeout(() => pause = null, 150);
    }, { passive: false });

    const lecteur = document.querySelector('.lecteur');
    const titre = lecteur.querySelector('.lecteur__titre');
    const infos = lecteur.querySelector('.lecteur__infos');

    lecteur.querySelector('.lecteur__precedent').addEventListener('click', () => {
        if (!ouvert) actif--;
    });

    lecteur.querySelector('.lecteur__suivant').addEventListener('click', () => {
        if (!ouvert) actif++;
    });

    lecteur.querySelector('.lecteur__ouvrir').addEventListener('click', () => {
        if (ouvert) fermer();
        else ouvrir();
    });

    fiches.forEach((fiche) => {
        fiche.querySelector('.fiche__fermer').addEventListener('click', fermer);
    });

    function ouvrir() {
        majLecteur();
        ouvert = true;
        fiches.forEach((fiche, i) => fiche.hidden = i !== affiche);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => section.classList.add('est-ouvert'));
        });
    }

    function fermer() {
        if (!ouvert) return;

        ouvert = false;
        const fiche = fiches[affiche];
        const delai = section.scrollTop > 0 ? 500 : 0;

        section.scrollTo({ top: 0, behavior: 'smooth' });

        setTimeout(() => {
            section.classList.remove('est-ouvert');
            fiche.addEventListener('transitionend', () => {
                if (!ouvert) fiche.hidden = true;
            }, { once: true });
        }, delai);
    }

    section.addEventListener('scroll', () => {
        document.documentElement.style.setProperty('--defilement', section.scrollTop);
    });

    window.addEventListener('hashchange', () => {
        if (!ouvert) return;

        ouvert = false;
        section.classList.remove('est-ouvert');
        section.scrollTop = 0;
    });

    function majLecteur() {
        const i = ((actif % n) + n) % n;
        if (i === affiche) return;

        if (affiche >= 0) {
            albums[affiche].classList.remove('est-actif');
            section.classList.add('est-change');
            clearTimeout(jaillir);
            jaillir = setTimeout(() => section.classList.remove('est-change'), 450);
        }
        albums[i].classList.add('est-actif');
        affiche = i;
        const numero = String(i + 1).padStart(2, '0');
        const job = albums[i].dataset.job.toLowerCase().replaceAll(' ', '_');
        titre.textContent = numero + '.' + job;
        infos.textContent = albums[i].dataset.infos;
    }

    let avant = performance.now();
    let dernier = null;

    function animer(temps) {
        requestAnimationFrame(animer);

        const dt = Math.min((temps - avant) / 1000, 0.05);
        avant = temps;
        if (section.hidden) return;

        if (!depart) {
            courant += (actif - courant) * (1 - Math.exp(-5 * dt));
            if (Math.abs(actif - courant) < 0.001) courant = actif;
        }
        if (courant === dernier) return;

        dernier = courant;
        albums.forEach((album, i) => album.style.setProperty('--ecart', replier(i - courant)));
        majLecteur();
    }

    requestAnimationFrame(animer);
}