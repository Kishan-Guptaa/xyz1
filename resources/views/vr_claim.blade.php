<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Collision Simulator — PolicyVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Three.js Library CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <style>
        :root {
            --dark-bg: #000000;
            --border-color: rgba(255, 255, 255, 0.12);
            --border-hover: rgba(255, 255, 255, 0.4);
            --text-main: #ffffff;
            --text-secondary: #888888;
            --cyan-accent: #00f0ff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-main);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            position: relative;
        }

        /* High-Precision Grayscale background grid */
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: 30px 30px;
            background-image: linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.02) 1px, transparent 1px);
            z-index: 1;
            pointer-events: none;
        }

        /* 3D Canvas container */
        #threejs-viewport {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
        }

        /* Crash Text Popup Banner */
        .crash-text-popup {
            position: absolute;
            bottom: calc(22% + 75px);
            left: 50%;
            transform: translateX(-50%);
            background: #ffffff;
            border: 1px solid #000;
            color: #000000;
            padding: 12px 24px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            z-index: 10;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            box-shadow: 0 10px 30px rgba(255,255,255,0.25);
            border-radius: 4px;
            text-align: center;
        }

        .crash-text-popup.active {
            opacity: 1;
            transform: translate(-50%, -10px);
        }

        /* Main UI HUD overlay */
        .hud-grid {
            position: relative;
            z-index: 10;
            height: 100%;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 40px;
            align-items: start;
            pointer-events: none;
        }

        .hud-grid * {
            pointer-events: auto;
        }

        /* Premium Tech Navbar Header */
        header {
            grid-column: 1 / 3;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.9);
            border: 1px solid var(--border-color);
            padding: 10px 30px;
            border-radius: 6px;
            margin-bottom: 10px;
            backdrop-filter: blur(12px);
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .telemetry-badge {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 9px;
            color: var(--cyan-accent);
            border: 1px solid rgba(0, 240, 255, 0.2);
            background: rgba(0, 240, 255, 0.04);
            padding: 2px 8px;
            border-radius: 3px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        nav a {
            color: var(--text-secondary);
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 24px;
            transition: all 0.3s;
            position: relative;
        }

        nav a:hover, nav a.active {
            color: var(--text-primary);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background: #fff;
            transition: width 0.3s;
        }

        nav a:hover::after, nav a.active::after {
            width: 100%;
        }

        /* Left Side Panels: Steps + Sponsor Advert */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .steps-panel {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 24px;
            position: relative;
        }

        /* Precision corners */
        .steps-panel::before, .steps-panel::after {
            content: '+';
            position: absolute;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            color: rgba(255,255,255,0.2);
        }

        .steps-panel::before { top: 8px; left: 10px; }
        .steps-panel::after { bottom: 8px; right: 10px; }

        .panel-headline {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 16px;
        }

        .step-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
            opacity: 0.4;
            transition: all 0.3s;
        }

        .step-row.active {
            opacity: 1;
        }

        .step-bullet {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 1.5px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 700;
            font-family: 'Space Grotesk', sans-serif;
        }

        .step-row.active .step-bullet {
            background: #ffffff;
            color: #000000;
        }

        .step-label {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Integrated Sponsor Advertisement */
        .sponsor-advertisement {
            background: #ffffff;
            color: #000000;
            border-radius: 6px;
            padding: 18px;
            border: 1px solid #ffffff;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
        }

        .sponsor-advertisement::before {
            content: '+';
            position: absolute;
            top: 6px;
            left: 8px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            color: rgba(0,0,0,0.3);
        }

        .ad-tag {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: 0.5;
        }

        .ad-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ad-desc {
            font-size: 11px;
            opacity: 0.8;
            line-height: 1.5;
        }

        /* Bottom Controls Center */
        .controls-wrapper {
            grid-column: 1 / 3;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            margin-top: auto;
            margin-bottom: 20px;
        }

        .status-guidance-box {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 15px 30px;
            width: 100%;
            max-width: 600px;
            text-align: center;
            position: relative;
        }

        .status-guidance-box::before {
            content: '+';
            position: absolute;
            top: 6px;
            left: 8px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 9px;
            color: rgba(255,255,255,0.2);
        }

        .status-txt {
            font-size: 11px;
            line-height: 1.5;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.8);
            font-family: 'Space Grotesk', sans-serif;
            text-transform: uppercase;
        }

        .navigation-circles-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-circle-btn {
            background: transparent;
            border: 1px solid var(--border-color);
            color: #fff;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: 700;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-circle-btn:hover {
            background: #ffffff;
            color: #000000;
            border-color: #ffffff;
        }

        .nav-circle-btn.highlight {
            background: #ffffff;
            color: #000000;
            border-color: #ffffff;
        }

        .nav-circle-btn.highlight:hover {
            background: transparent;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="grid-bg"></div>

    <!-- 3D Three.js WebGL Viewport -->
    <div id="threejs-viewport"></div>

    <!-- Collided Text Banner pops up right after hits -->
    <div class="crash-text-popup" id="alert-banner">💥 3D COLLISION DETECTED — AI CLAIM VERIFIED!</div>

    <!-- HUD Layout Grid -->
    <div class="hud-grid">
        
        <!-- Header Navbar -->
        <header>
            <div class="logo-wrap">
                <div class="logo">🌐 PolicyVerse</div>
                <div class="telemetry-badge">Nodes: 12 Active</div>
            </div>
            <nav>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/policy-assistant') }}">Policy Assistant</a>
                <a href="{{ url('/vr-claim') }}" class="active">Collision Simulator</a>
                <a href="{{ url('/vr-house') }}">House Fire</a>
                <a href="{{ url('/vr-office') }}">VR Office</a>
            </nav>
        </header>

        <!-- Sidebar Left -->
        <div class="sidebar">
            <!-- Claim Steps -->
            <div class="steps-panel">
                <h2 class="panel-headline">// CLAIM PIPELINE</h2>
                
                <div class="step-row active" id="row-1">
                    <div class="step-bullet">1</div>
                    <span class="step-label">Accident Occurred</span>
                </div>

                <div class="step-row" id="row-2">
                    <div class="step-bullet">2</div>
                    <span class="step-label">Intimate Insurance</span>
                </div>

                <div class="step-row" id="row-3">
                    <div class="step-bullet">3</div>
                    <span class="step-label">Document Upload</span>
                </div>

                <div class="step-row" id="row-4">
                    <div class="step-bullet">4</div>
                    <span class="step-label">Claim Verification</span>
                </div>

                <div class="step-row" id="row-5">
                    <div class="step-bullet">5</div>
                    <span class="step-label">Claim Approved</span>
                </div>

                <div class="step-row" id="row-6">
                    <div class="step-bullet">6</div>
                    <span class="step-label">Claim Settled</span>
                </div>
            </div>

            <!-- Sleek Integrated Sponsor Ad -->
            <div class="sponsor-advertisement">
                <span class="ad-tag">Sponsored</span>
                <h3 class="ad-title">PolicyVerse Elite</h3>
                <p class="ad-desc">Upgrade to Elite membership for zero waiting times, free Lidar drone scans, and automated crypto payouts.</p>
            </div>
        </div>

        <!-- Spacer -->
        <div></div>

        <!-- Controls Wrapper -->
        <div class="controls-wrapper">
            <div class="status-guidance-box">
                <p class="status-txt" id="status-label">
                    <strong>Step 1: Accident Occurred.</strong> Watch the Three.js simulated impact, then scan the vehicle damage.
                </p>
            </div>

            <div class="navigation-circles-row">
                <button class="nav-circle-btn" onclick="adjustStep(-1)">Prev</button>
                <button class="nav-circle-btn highlight" onclick="triggerScan()">Scan Damage</button>
                <button class="nav-circle-btn" onclick="adjustStep(1)">Next</button>
            </div>
        </div>

    </div>

    <!-- Three.js 3D Simulation Script -->
    <script>
        let scene, camera, renderer;
        let carA, carB, road;
        let animationActive = true;
        let collisionTriggered = false;
        let particles = [];
        let cameraShakeAmount = 0;

        function init3D() {
            const container = document.getElementById('threejs-viewport');
            
            // Scene Setup
            scene = new THREE.Scene();
            scene.fog = new THREE.FogExp2(0x000000, 0.012);

            // Camera Setup
            camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.set(0, 10, 24);
            camera.lookAt(0, 0, 0);

            // Renderer Setup
            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(window.devicePixelRatio);
            container.appendChild(renderer.domElement);

            // Ambient & Directional Lights
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
            scene.add(ambientLight);

            // Dynamic spotlights for gorgeous car reflections
            const sunLight = new THREE.DirectionalLight(0xffffff, 1.5);
            sunLight.position.set(15, 30, 15);
            scene.add(sunLight);

            // Asphalt road
            const roadGeometry = new THREE.PlaneGeometry(60, 7);
            const roadMaterial = new THREE.MeshStandardMaterial({ color: 0x1b1b1b, roughness: 0.8, metalness: 0.1 });
            road = new THREE.Mesh(roadGeometry, roadMaterial);
            road.rotation.x = -Math.PI / 2;
            road.position.y = -0.05;
            scene.add(road);

            // Yellow Lane Markings
            for (let i = -25; i <= 25; i += 6) {
                const markerGeometry = new THREE.PlaneGeometry(2, 0.2);
                const markerMaterial = new THREE.MeshBasicMaterial({ color: 0xffcc00, side: THREE.DoubleSide });
                const marker = new THREE.Mesh(markerGeometry, markerMaterial);
                marker.rotation.x = -Math.PI / 2;
                marker.position.set(i, 0.01, 0);
                scene.add(marker);
            }

            // Stylized Colorful Car Builder (uses shiny metallic paint!)
            function buildCar(colorHex) {
                const carGroup = new THREE.Group();

                // Shiny Metallic Paint Material
                const bodyMat = new THREE.MeshStandardMaterial({
                    color: colorHex,
                    roughness: 0.15,
                    metalness: 0.85
                });

                // Lower chassis
                const bodyGeom = new THREE.BoxGeometry(4.6, 0.9, 2.1);
                const body = new THREE.Mesh(bodyGeom, bodyMat);
                body.position.y = 0.55;
                carGroup.add(body);

                // Cabin top with dark tinted glass windows
                const cabinGeom = new THREE.BoxGeometry(2.4, 0.75, 1.7);
                const cabinMat = new THREE.MeshStandardMaterial({ color: 0x0a0a0a, roughness: 0.1 });
                const cabin = new THREE.Mesh(cabinGeom, cabinMat);
                cabin.position.set(-0.2, 1.3, 0);
                carGroup.add(cabin);

                // Glowing headlights (Yellow spheres)
                const lightGeom = new THREE.SphereGeometry(0.18, 8, 8);
                const lightMat = new THREE.MeshBasicMaterial({ color: 0xffff88 });
                
                const leftHeadlight = new THREE.Mesh(lightGeom, lightMat);
                leftHeadlight.position.set(2.3, 0.65, 0.7);
                const rightHeadlight = new THREE.Mesh(lightGeom, lightMat);
                rightHeadlight.position.set(2.3, 0.65, -0.7);
                
                carGroup.add(leftHeadlight);
                carGroup.add(rightHeadlight);

                // Glowing taillights (Red spheres)
                const tailMat = new THREE.MeshBasicMaterial({ color: 0xff3300 });
                const leftTail = new THREE.Mesh(lightGeom, tailMat);
                leftTail.position.set(-2.3, 0.65, 0.7);
                const rightTail = new THREE.Mesh(lightGeom, tailMat);
                rightTail.position.set(-2.3, 0.65, -0.7);

                carGroup.add(leftTail);
                carGroup.add(rightTail);

                // Rubber Tires
                const wheelGeom = new THREE.CylinderGeometry(0.48, 0.48, 0.35, 24);
                const wheelMat = new THREE.MeshStandardMaterial({ color: 0x111111, roughness: 0.9 });
                
                const wheelOffsets = [
                    {x: -1.4, z: 1.1}, {x: 1.4, z: 1.1},
                    {x: -1.4, z: -1.1}, {x: 1.4, z: -1.1}
                ];

                wheelOffsets.forEach(offset => {
                    const wheel = new THREE.Mesh(wheelGeom, wheelMat);
                    wheel.rotation.x = Math.PI / 2;
                    wheel.position.set(offset.x, 0.48, offset.z);
                    carGroup.add(wheel);
                });

                return carGroup;
            }

            // Parked Red sports car (Metallic Crimson Red!)
            carA = buildCar(0xcc0000);
            carA.position.set(8, 0, 1);
            scene.add(carA);

            // Speeding sports car (Metallic Electric Blue!)
            carB = buildCar(0x0066ff);
            carB.position.set(-25, 0, 1.1);
            scene.add(carB);

            animate();
        }

        // Particle generator on collision
        function spawnSparks(x, z) {
            const sparkCount = 35;
            const sparkGeometry = new THREE.BoxGeometry(0.12, 0.12, 0.12);
            const sparkMaterial = new THREE.MeshBasicMaterial({ color: 0xff9900 });

            for (let i = 0; i < sparkCount; i++) {
                const spark = new THREE.Mesh(sparkGeometry, sparkMaterial);
                spark.position.set(x + (Math.random() - 0.5) * 0.5, 0.6, z + (Math.random() - 0.5) * 0.5);
                
                // Exploding velocities
                spark.userData = {
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: Math.random() * 0.3,
                    vz: (Math.random() - 0.5) * 0.4,
                    life: 1.0
                };

                scene.add(spark);
                particles.push(spark);
            }
        }

        // 3D Rendering and Physics Impact Loop
        function animate() {
            requestAnimationFrame(animate);

            if (animationActive) {
                // Car B speeds up along road plane
                if (carB.position.x < 5.2) {
                    carB.position.x += 0.35;
                } else if (!collisionTriggered) {
                    // IMPACT Triggered!
                    collisionTriggered = true;
                    
                    // Create real collision spark explosions!
                    spawnSparks(carB.position.x, carB.position.z);

                    // Push Car A forward with slide spin
                    carA.position.x += 2.5;
                    carA.position.z -= 1.5;
                    carA.rotation.y += 0.6;

                    // Trigger HUD Popup
                    document.getElementById('alert-banner').classList.add('active');

                    // Activate screen shake
                    cameraShakeAmount = 0.4;

                    // Reset sequence after 4.5 seconds
                    setTimeout(() => {
                        carB.position.set(-25, 0, 1.1);
                        carA.position.set(8, 0, 1);
                        carA.rotation.y = 0;
                        collisionTriggered = false;
                        document.getElementById('alert-banner').classList.remove('active');
                    }, 4500);
                }
            }

            // Process spark physics
            for (let i = particles.length - 1; i >= 0; i--) {
                const p = particles[i];
                p.position.x += p.userData.vx;
                p.position.y += p.userData.vy;
                p.position.z += p.userData.vz;
                p.userData.vy -= 0.015; // Gravity pulling sparks down
                p.userData.life -= 0.02;

                if (p.userData.life <= 0) {
                    scene.remove(p);
                    particles.splice(i, 1);
                }
            }

            // Process camera screen shake
            if (cameraShakeAmount > 0.01) {
                camera.position.x += (Math.random() - 0.5) * cameraShakeAmount;
                camera.position.y += (Math.random() - 0.5) * cameraShakeAmount;
                cameraShakeAmount *= 0.85;
            }

            renderer.render(scene, camera);
        }

        // Listen for mousemove to sway 3D camera
        document.addEventListener('mousemove', (e) => {
            if (camera && cameraShakeAmount <= 0.01) {
                const x = (window.innerWidth / 2 - e.clientX) / 80;
                const y = (window.innerHeight / 2 - e.clientY) / 80;
                camera.position.x = x;
                camera.position.y = 10 + y;
                camera.lookAt(0, 0, 0);
            }
        });

        window.addEventListener('resize', () => {
            if (camera && renderer) {
                camera.aspect = window.innerWidth / window.innerHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(window.innerWidth, window.innerHeight);
            }
        });

        // Initialize WebGL
        window.onload = init3D;

        // Step Controller
        let step = 1;
        const descriptions = {
            1: "<strong>Step 1: Accident Occurred.</strong> Watch the Three.js simulated impact, then scan the vehicle damage.",
            2: "<strong>Step 2: Intimate Insurance.</strong> Smart telematics triggers claim notification to the underwriting nodes.",
            3: "<strong>Step 3: Document Upload.</strong> Use the camera shutter button to scan vehicle bumper details.",
            4: "<strong>Step 4: Claim Verification.</strong> AI underwriter validates repair quotes against real-time parts catalog.",
            5: "<strong>Step 5: Claim Approved.</strong> Underwriting approval confirmed. Smart contract issues payout hash.",
            6: "<strong>Step 6: Claim Settled.</strong> Payout credited instantly to workshop wallet in under 47 seconds."
        };

        function adjustStep(dir) {
            step += dir;
            if (step < 1) step = 1;
            if (step > 6) step = 6;

            document.getElementById('status-label').innerHTML = descriptions[step];

            document.querySelectorAll('.step-row').forEach((row, idx) => {
                row.classList.remove('active');
                if (idx + 1 === step) {
                    row.classList.add('active');
                }
            });
        }

        function triggerScan() {
            if (step === 3) {
                alert("Three.js Lidar bumper mesh scan successfully uploaded to PolicyVerse ledger!");
                adjustStep(1);
            } else {
                alert("Please navigate to Step 3 (Document Upload) to capture 3D bumper scans.");
            }
        }
    </script>
</body>
</html>
