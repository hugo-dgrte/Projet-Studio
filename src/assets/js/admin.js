export default function initAdmin() {
let compteur = Date.now();

document.querySelectorAll('.bloc').forEach((bloc) => {
    const liste = bloc.querySelector('.bloc__liste');
    const modele = bloc.querySelector('.bloc__modele');

    if (!liste || !modele) return;

    bloc.addEventListener('click', (e) => {
        const ajouter = e.target.closest('.bloc__ajouter');
        const retirer = e.target.closest('.ligne__retirer');

    if (ajouter) {
        compteur++;
        liste.insertAdjacentHTML('beforeend', modele.innerHTML.replaceAll('__i__', compteur));
        liste.lastElementChild.querySelector('input, textarea')?.focus();
    }

    if (retirer) {
        retirer.closest('.ligne').remove();
        bloc.querySelector('.bloc__ajouter').focus();
        }   
    });
});
}
