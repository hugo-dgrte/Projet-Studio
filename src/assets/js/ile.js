// ===================================================================================================
// ILE 3D GLB
// ===================================================================================================

import * as THREE from "three";
import { GLTFLoader } from "three/addons/loaders/GLTFLoader.js";

export default function initIsland() {

    const scene = new THREE.Scene();
    scene.add(new THREE.HemisphereLight(0xffffff, 0x444444, 3));
    const soleil = new THREE.DirectionalLight(0xffffff, 2);
    soleil.position.set(5, 10, 8);
    scene.add(soleil);

    const camera = new THREE.PerspectiveCamera(
        40,
        innerWidth / innerHeight,
        0.1,
        200,
    );
    camera.position.set(0, 400, 100);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(innerWidth, innerHeight);
    document.getElementById("canvas_div").appendChild(renderer.domElement);

    let mixer;
    
    new GLTFLoader().load("/assets/models/ile.glb", (gltf) => {
        scene.add(gltf.scene);
        mixer = new THREE.AnimationMixer(gltf.scene);
        // endLoading()
        gltf.animations.forEach((clip) => mixer.clipAction(clip).play());
    });

    let sx = 0,
        sy = 0;
    addEventListener("pointermove", (e) => {
      sx = (e.clientX / innerWidth) * 2 - 1;
      sy = (e.clientY / innerHeight) * 2 - 1;
    });

    addEventListener("resize", () => {
        camera.aspect = innerWidth / innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(innerWidth, innerHeight);
    });

    const accueil = document.getElementById("index");
    const loader = document.querySelector(".loader");

    let avant = 0;
    renderer.setAnimationLoop((temps) => {
        if (accueil.hidden || loader?.matches(":not(.est-fini)")) {
            avant = temps;
            return;
        }

        const delta = (temps - avant) / 1000;
        const deltaSpeed = delta * 3;

        mixer?.update(delta);
        avant = temps;

        camera.position.x += (sx * 8 - camera.position.x) * deltaSpeed;
        camera.position.y += (10 - sy * 4 - camera.position.y) * deltaSpeed;
        camera.position.z = 50;

        camera.lookAt(0, 1, 0);

        renderer.render(scene, camera);
    });
}
