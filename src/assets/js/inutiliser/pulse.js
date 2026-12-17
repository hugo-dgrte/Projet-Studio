import * as THREE from "https://unpkg.com/three@0.170.0/build/three.module.js"

export default function initPulse() {
  const renderer = new THREE.WebGLRenderer({ antialias: true});
  renderer.setSize(window.innerWidth, window.innerHeight);
  // renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.autoClear = false;
  document.getElementById("canvas_div")
    .appendChild(renderer.domElement)
    .setAttribute("id", "canvas");

  const bgScene = new THREE.Scene();
  const bgCamera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);

  const uniforms = {
    uTime: {value: 0},
    uResolution: {value: new THREE.Vector2(window.innerWidth, window.innerHeight)},
  };

  const bgMaterial = new THREE.ShaderMaterial({
    uniforms,
    depthTest: false,
    depthWrite: false,
    vertexShader: `
    varying vec2 vUv;
    void main() {
      vUv = uv;
      gl_Position = vec4(position.xy, .0, 1.);
    }
    `,
    fragmentShader: `
    uniform float uTime;
    uniform vec2 uResolution;
    varying vec2 vUv;
    void main()
    {
		// Normalized pixel coordinates (from 0 to 1)
		vec2 uv = gl_FragCoord.xy/max(uResolution.x, uResolution.y);
		vec2 center = uResolution.xy/max(uResolution.x, uResolution.y) * .5;

		vec3 circles = vec3(0.);

		vec3 color1 = vec3(0.878,0.165,0.533) * 1.;
		vec3 color2 = vec3(0.957,0.486,0.686) * 1.8;
		vec3 color3 = vec3(0.314, 0.725, 0.659); // vert
		vec3 color4 = vec3(0.110, 0.306, 0.427); // bleu

		if (-sin(uTime* .5) * .2 + 0.2 + distance(uv, center) * 4. > 1.) {
			circles = vec3(0.);
			vec3 topleft = vec3(mix(color4, color2, (uv.x - uv.y + center.x) / 4.));
			vec3 topright = vec3(mix(color2, color3, uv.x - uv.y + center.x));
			float smstep = smoothstep(.0, 1., (uv.x - uv.y + center.x) /2.);
			gl_FragColor = vec4(mix(topleft, topright, smstep), 1.0);
		} else {
			circles = vec3(fract(sin(uTime* .5) * .2 - 0.2 - distance(uv, center) * 4.));

			vec3 topleft = vec3(mix(color4, color2, (uv.x - uv.y + center.x) / 4.));
			vec3 topright = vec3(mix(color2, color3, uv.x - uv.y + center.x));
			vec3 res = mix(topleft, topright, (uv.x - uv.y + center.x) /2.);

			vec3 step0 = vec3(mix(color4, color3, (uv.x + -uv.y) /2.));
			float num = -sin(uTime* .5) * .2 + 0.2 + distance(uv, center) * 4.;
			vec3 step1 = vec3(mix(color1, res, num));
			gl_FragColor = vec4(vec3(mix(step1, color2, circles.x)) ,1.0);
		}


		// Output to screen
		

    }
    `,
  });

  const bgMesh = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), bgMaterial);
  bgScene.add(bgMesh);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
  camera.position.z = 3;

  // const cube = new THREE.Mesh(
  // 	new THREE.BoxGeometry(1, 1, 1),
  // 	new THREE.MeshBasicMaterial({color: 0xffffffff, wireframe: true}),
  // );
  // scene.add(cube);

  window.addEventListener('resize', function () {
    //const width = window.innerWidth;
    const width = document.documentElement.clientWidth;
    const height = window.innerHeight;

    console.log(`${width} ${height}`);

    renderer.setSize(width, height);
    uniforms.uResolution.value.set(width, height);

    camera.aspect = width/height;
    camera.updateProjectionMatrix();
  });

  const clock = new THREE.Clock();

  function animate() {
    requestAnimationFrame(animate);
    uniforms.uTime.value = clock.getElapsedTime();
    // cube.rotation.x += 0.01;
    // cube.rotation.y += 0.01;

    renderer.clear();
    renderer.render(bgScene, bgCamera);
    renderer.render(scene, camera);
  }

  animate();
}
