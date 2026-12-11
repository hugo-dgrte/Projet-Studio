<?php ob_start() ?>

<section class="hero">
    <div class="hero__feuille">
        <h1 class="hero__titre">Écris aujourd’hui, lis demain.</h1>
        <p class="hero__texte">Laisse un message à quelqu’un. Il ne pourra le lire qu’à la date que tu as choisie. D’ici là, ta capsule reste scellée.</p>
        <div class="hero__actions">
            <a href="/create" class="bouton bouton--primaire">Sceller ma capsule</a>
            <a href="/wall" class="bouton bouton--secondaire">Voir le mur</a>
        </div>
    </div>

    <div class="hero__capsules" aria-hidden="true">
        <article class="capsule capsule--ouverte capsule--humour">
            <div class="capsule__badges">
                <span class="capsule__theme">Humour</span>
                <span class="capsule__etat">Ouverte</span>
            </div>
            <h2 class="capsule__titre">Rendez-vous aujourd’hui</h2>
            <p class="capsule__meta">De Max · Pour Léa</p>
            <p class="capsule__message">Cette capsule s’ouvre aujourd’hui. Bonne lecture et bonne journée !</p>
            <p class="capsule__date">Ouverte le 09/12/2026</p>
        </article>

        <article class="capsule capsule--scellee capsule--defi">
            <div class="capsule__badges">
                <span class="capsule__theme">Défi</span>
                <span class="capsule__etat">Scellée</span>
            </div>
            <h2 class="capsule__titre">Défi : 30 jours de code</h2>
            <p class="capsule__meta">De Sara · Pour Hugo</p>
            <img src="/assets/img/gribouillis.svg" alt="" class="capsule__gribouillis">
            <p class="capsule__restant">S’ouvre dans 10 jours</p>
            <p class="capsule__date">Ouverture le 19/12/2026</p>
        </article>
    </div>
</section>

<section class="etapes">
    <h2 class="etapes__titre">Comment ça marche ?</h2>
    <ol class="etapes__liste">
        <li class="etape etape--humour">
            <span class="etape__numero">1</span>
            <div>
                <strong class="etape__titre">Écris ton message</strong>
                <p class="etape__texte">Un titre, quelques mots, un destinataire.</p>
            </div>
        </li>
        <li class="etape etape--souvenir">
            <span class="etape__numero">2</span>
            <div>
                <strong class="etape__titre">Choisis une date</strong>
                <p class="etape__texte">Demain, dans un mois ou dans dix ans.</p>
            </div>
        </li>
        <li class="etape etape--objectif">
            <span class="etape__numero">3</span>
            <div>
                <strong class="etape__titre">Elle s’ouvre le jour J</strong>
                <p class="etape__texte">Avant, on ne voit que l’extérieur.</p>
            </div>
        </li>
    </ol>
</section>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'pages/index',
	'content' => ob_get_clean(),
]);
?>