import * as THREE from "three";

export default function initFond() {
	const renderer = new THREE.WebGLRenderer({ antialias: true});
	renderer.setSize(window.innerWidth, window.innerHeight);
	// renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
	renderer.autoClear = false;
	document.querySelector(".caroussel__scene").appendChild(renderer.domElement);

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
			vec2 uv = gl_FragCoord.xy/max(uResolution.x, uResolution.y);
			vec2 center = uResolution.xy/max(uResolution.x, uResolution.y) * .5;

			vec3 circles = vec3(fract(uTime * .2 - distance(uv, center) * 2.5));
			vec3 color1 = vec3(0.878,0.165,0.533) * 1.;
			vec3 color2 = vec3(0.965, 0.945, 0.914);

			//if (distance(uv, center) < .5) {
			//	gl_FragColor = vec4(vec3(mix(color1, color2, floor(circles.x * 2.)/2.)) ,1.0);
			//} else {
				vec3 temp = mix(color1, color2, floor(circles.x * 2.)/2.);
				gl_FragColor = vec4(vec3(mix(color2, temp, 1. - (distance(uv, center) * 2.5 * distance(uv, center)))) ,1.0);
			//}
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
		if (document.getElementById("decouvrir").hidden) return;
		uniforms.uTime.value = clock.getElapsedTime();
		// cube.rotation.x += 0.01;
		// cube.rotation.y += 0.01;

		renderer.clear();
		renderer.render(bgScene, bgCamera);
		renderer.render(scene, camera);
	}
	animate();

	return uniforms;
}
