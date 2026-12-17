export default function initQuestionnaire() {

    const formulaire = document.querySelector('.questionnaire__formulaire');
    const etapes = [...formulaire.querySelectorAll('.questionnaire__etape')];
    let etape = 0;

    function montrer(i) {
        etape = i;
        etapes.forEach((e, j) => e.hidden = j !== i);
        etapes[i].querySelector('.questionnaire__choix').focus();
    }

    formulaire.addEventListener('click', (e) => {
        const choix = e.target.closest('.questionnaire__choix');
        if (!choix) return;

        etapes[etape].querySelector('input').value = choix.value;

        if (etape === etapes.length - 1) formulaire.requestSubmit();
        else montrer(etape + 1);
    });

    formulaire.querySelector('.questionnaire__retour').addEventListener('click', () => {
        if (etape === 0) location.hash = '';
        else montrer(etape - 1);
    });
}
