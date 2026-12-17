import initLoader from "./loader.js";
import initBackground from "./background.js";
import initIsland from "./ile.js";
import initAdmin from "./admin.js";
import initCaroussel from "./caroussel.js";
import initEcrans from "./ecrans.js";
import initQuestionnaire from "./questionnaire.js";

if (document.querySelector(".loader")) {
    initLoader();
}

if (document.querySelector(".background__shapes")) {
    initBackground();
}

if (document.getElementById("index")) {
    initIsland();
}

if (document.querySelector(".bloc")) {
    initAdmin();
}

if (document.querySelector(".caroussel")) {
    initCaroussel();
}

if (document.querySelector(".ecran")) {
    initEcrans();
}

if (document.querySelector(".questionnaire")) {
    initQuestionnaire();
}
