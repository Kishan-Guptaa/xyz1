<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D House Fire Simulator — PolicyVerse</title>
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

        /* Thermal Alert Popup Banner */
        .thermal-alert-popup {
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
            opacity: 1;
            transition: opacity 0.3s, transform 0.3s;
            box-shadow: 0 10px 30px rgba(255, 50, 0, 0.3);
            border-radius: 4px;
            text-align: center;
            border-left: 4px solid #ff3300;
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
            color: #ff3300;
            border: 1px solid rgba(255, 50, 0, 0.2);
            background: rgba(255, 50, 0, 0.04);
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

        .btn-save-house {
            background: #000000;
            color: #ffffff;
            border: 1px solid #000000;
            padding: 8px 12px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 5px;
            transition: all 0.3s;
            text-align: center;
        }

        .btn-save-house:hover {
            background: transparent;
            color: #000000;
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

    <!-- Thermal Alert Popup Banner -->
    <div class="thermal-alert-popup" id="alert-banner">🔥 THERMAL SENSOR ALARM — RED ALERT: REAL-TIME CLAIM PROCESS ACTIVATED!</div>

    <!-- HUD Layout Grid -->
    <div class="hud-grid">
        
        <!-- Header Navbar -->
        <header>
            <div class="logo-wrap">
                <div class="logo">🌐 PolicyVerse</div>
                <div class="telemetry-badge">Sensor Fire Alarm</div>
            </div>
            <nav>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/policy-assistant') }}">Policy Assistant</a>
                <a href="{{ url('/vr-claim') }}">Collision Simulator</a>
                <a href="{{ url('/vr-house') }}" class="active">House Fire</a>
                <a href="{{ url('/vr-office') }}">VR Office</a>
            </nav>
        </header>

        <!-- Sidebar Left -->
        <div class="sidebar">
            <!-- Claim Steps -->
            <div class="steps-panel">
                <h2 class="panel-headline">// FIRE ALARM TIMELINE</h2>
                
                <div class="step-row active" id="row-1">
                    <div class="step-bullet">1</div>
                    <span class="step-label">Thermal Outbreak</span>
                </div>

                <div class="step-row" id="row-2">
                    <div class="step-bullet">2</div>
                    <span class="step-label">Sensor Verified</span>
                </div>

                <div class="step-row" id="row-3">
                    <div class="step-bullet">3</div>
                    <span class="step-label">Fire Dispatch</span>
                </div>

                <div class="step-row" id="row-4">
                    <div class="step-bullet">4</div>
                    <span class="step-label">Auto Underwrite</span>
                </div>

                <div class="step-row" id="row-5">
                    <div class="step-bullet">5</div>
                    <span class="step-label">Contract Settled</span>
                </div>
            </div>

            <!-- Interactive Save House Policy Card -->
            <div class="sponsor-advertisement">
                <span class="ad-tag">🏠 PROTECT YOUR HOME</span>
                <h3 class="ad-title">Home Shield Policy</h3>
                <p class="ad-desc">Secure your Home Structure Shield now starting at ₹8,999/Year to instantly mitigate losses and activate automated smart contract payouts.</p>
                <button class="btn-save-house" onclick="buyHomePolicy()">Save My House</button>
            </div>
        </div>

        <!-- Spacer -->
        <div></div>

        <!-- Controls Wrapper -->
        <div class="controls-wrapper">
            <div class="status-guidance-box">
                <p class="status-txt" id="status-label">
                    <strong>Step 1: Thermal Outbreak.</strong> Heavy 3D heat-mapping detects fire outbreak at residential sector PV-09.
                </p>
            </div>

            <div class="navigation-circles-row">
                <button class="nav-circle-btn" onclick="adjustStep(-1)">Prev</button>
                <button class="nav-circle-btn highlight" onclick="triggerScan()">Scan Heat</button>
                <button class="nav-circle-btn" onclick="adjustStep(1)">Next</button>
            </div>
        </div>

    </div>

    <!-- Three.js 3D Simulation Script -->
    <script>
        let scene, camera, renderer;
        let houseGroup;
        let particles = [];

        function init3D() {
            const container = document.getElementById('threejs-viewport');
            
            // Scene Setup
            scene = new THREE.Scene();
            scene.fog = new THREE.FogExp2(0x000000, 0.015);

            // Camera Setup
            camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.set(0, 12, 28);
            camera.lookAt(0, 4, 0);

            // Renderer Setup
            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setPixelRatio(window.devicePixelRatio);
            container.appendChild(renderer.domElement);

            // Ambient & Point Lights for realistic fire reflection
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
            scene.add(ambientLight);

            const fireGlowLight = new THREE.PointLight(0xff5500, 3, 50);
            fireGlowLight.position.set(0, 4, 0);
            scene.add(fireGlowLight);

            const sunLight = new THREE.DirectionalLight(0xffffff, 0.8);
            sunLight.position.set(10, 20, 10);
            scene.add(sunLight);

            // Ground Lawn (Grass)
            const groundGeometry = new THREE.PlaneGeometry(80, 80);
            const groundMaterial = new THREE.MeshStandardMaterial({ color: 0x1b431b, roughness: 0.9 });
            const ground = new THREE.Mesh(groundGeometry, groundMaterial);
            ground.rotation.x = -Math.PI / 2;
            ground.position.y = 0;
            scene.add(ground);

            // Grey Asphalt Driveway Path leading to door
            const pathGeom = new THREE.PlaneGeometry(3, 15);
            const pathMat = new THREE.MeshStandardMaterial({ color: 0x2e2e2e, roughness: 0.8 });
            const path = new THREE.Mesh(pathGeom, pathMat);
            path.rotation.x = -Math.PI / 2;
            path.position.set(0, 0.01, 10);
            scene.add(path);

            // Build Beautiful 3D House Model
            houseGroup = new THREE.Group();

            // Main House Brick Walls (Textured Grey concrete look)
            const wallsGeometry = new THREE.BoxGeometry(8, 6, 6);
            const wallsMaterial = new THREE.MeshStandardMaterial({ color: 0x555555, roughness: 0.7 });
            const walls = new THREE.Mesh(wallsGeometry, wallsMaterial);
            walls.position.y = 3;
            houseGroup.add(walls);

            // Modern Triangular Roof (Red Paint)
            const roofGeometry = new THREE.ConeGeometry(6.2, 3.5, 4);
            const roofMaterial = new THREE.MeshStandardMaterial({ color: 0xb3301b, roughness: 0.6 });
            const roof = new THREE.Mesh(roofGeometry, roofMaterial);
            roof.rotation.y = Math.PI / 4;
            roof.position.set(0, 7.75, 0);
            houseGroup.add(roof);

            // Front door (Wood Brown)
            const doorGeom = new THREE.BoxGeometry(1.6, 2.8, 0.2);
            const doorMat = new THREE.MeshStandardMaterial({ color: 0x4a2f1b, roughness: 0.5 });
            const door = new THREE.Mesh(doorGeom, doorMat);
            door.position.set(0, 1.4, 3.01);
            houseGroup.add(door);

            // Gold Door Knob
            const knobGeom = new THREE.SphereGeometry(0.08, 8, 8);
            const knobMat = new THREE.MeshStandardMaterial({ color: 0xffaa00, metalness: 0.9 });
            const knob = new THREE.Mesh(knobGeom, knobMat);
            knob.position.set(0.6, 1.4, 3.12);
            houseGroup.add(knob);

            // Glass Windows with white frames
            const windowGeom = new THREE.BoxGeometry(1.4, 1.4, 0.1);
            const windowMat = new THREE.MeshStandardMaterial({ color: 0x66ccff, roughness: 0.1, metalness: 0.9 });
            
            // First Floor Left Window
            const leftWin = new THREE.Mesh(windowGeom, windowMat);
            leftWin.position.set(-2.4, 3.5, 3.01);
            
            // First Floor Right Window
            const rightWin = new THREE.Mesh(windowGeom, windowMat);
            rightWin.position.set(2.4, 3.5, 3.01);

            // Second Floor Attic Window
            const atticWinGeom = new THREE.CircleGeometry(0.6, 16);
            const atticWinMat = new THREE.MeshStandardMaterial({ color: 0x66ccff, side: THREE.DoubleSide });
            const atticWin = new THREE.Mesh(atticWinGeom, atticWinMat);
            atticWin.position.set(0, 6.2, 2.15);

            houseGroup.add(leftWin);
            houseGroup.add(rightWin);
            houseGroup.add(atticWin);

            // Chimney Cylinder
            const chimneyGeom = new THREE.CylinderGeometry(0.5, 0.5, 2.5, 12);
            const chimneyMat = new THREE.MeshStandardMaterial({ color: 0x2e2e2e });
            const chimney = new THREE.Mesh(chimneyGeom, chimneyMat);
            chimney.position.set(2.4, 7.5, -1.5);
            houseGroup.add(chimney);

            scene.add(houseGroup);

            // Add Decorative Conifer Trees on Lawn
            const treeGroup1 = new THREE.Group();
            const trunkGeom = new THREE.CylinderGeometry(0.2, 0.2, 1.5);
            const trunkMat = new THREE.MeshStandardMaterial({ color: 0x4a2f1b });
            const trunk = new THREE.Mesh(trunkGeom, trunkMat);
            trunk.position.y = 0.75;
            treeGroup1.add(trunk);

            const leavesGeom = new THREE.ConeGeometry(1.5, 4, 8);
            const leavesMat = new THREE.MeshStandardMaterial({ color: 0x1e4a1e, roughness: 0.8 });
            const leaves = new THREE.Mesh(leavesGeom, leavesMat);
            leaves.position.y = 3;
            treeGroup1.add(leaves);

            treeGroup1.position.set(-8, 0, 4);
            scene.add(treeGroup1);

            const treeGroup2 = treeGroup1.clone();
            treeGroup2.position.set(8, 0, 4);
            scene.add(treeGroup2);

            animate();
        }

        let policySecured = false;

        // Live fire spark/ember emitter particles
        function emitFlames() {
            if (particles.length < 80) {
                const fireColors = [0xff2200, 0xff7700, 0xffaa00, 0xffdd00];
                const coolantColors = [0x00f0ff, 0x00aaff, 0x0055ff, 0xffffff];
                const colors = policySecured ? coolantColors : fireColors;

                const fireGeom = new THREE.SphereGeometry(Math.random() * 0.25 + 0.08, 6, 6);
                const fireMat = new THREE.MeshBasicMaterial({ color: colors[Math.floor(Math.random() * colors.length)] });
                const ember = new THREE.Mesh(fireGeom, fireMat);

                // Spawn from windows and roof heights
                const mode = Math.random();
                if (mode < 0.4) {
                    // Windows
                    ember.position.set(-2.5 + (Math.random() - 0.5) * 0.8, 3.5, 3.1);
                } else if (mode < 0.8) {
                    // Roof
                    ember.position.set((Math.random() - 0.5) * 5, 7.2, (Math.random() - 0.5) * 4);
                } else {
                    // Chimney
                    ember.position.set(2.4, 8.8, -1.5);
                }

                ember.userData = {
                    vx: (Math.random() - 0.5) * 0.06,
                    vy: Math.random() * 0.08 + 0.05,
                    vz: (Math.random() - 0.5) * 0.06,
                    life: 1.0
                };

                scene.add(ember);
                particles.push(ember);
            }
        }

        // Animation Loop
        function animate() {
            requestAnimationFrame(animate);

            // Emit live flames
            emitFlames();
            emitFlames();

            // Process flame physics
            for (let i = particles.length - 1; i >= 0; i--) {
                const p = particles[i];
                p.position.x += p.userData.vx;
                p.position.y += p.userData.vy;
                p.position.z += p.userData.vz;
                p.userData.life -= 0.015;

                // Fire expansion and fading shrinkage
                p.scale.setScalar(p.userData.life);

                if (p.userData.life <= 0) {
                    scene.remove(p);
                    particles.splice(i, 1);
                }
            }

            // Slowly rotate house for interactive full 3D aspect
            if (houseGroup) {
                houseGroup.rotation.y += 0.003;
            }

            renderer.render(scene, camera);
        }

        // Listen for mousemove to sway 3D camera
        document.addEventListener('mousemove', (e) => {
            if (camera) {
                const x = (window.innerWidth / 2 - e.clientX) / 80;
                const y = (window.innerHeight / 2 - e.clientY) / 80;
                camera.position.x = x;
                camera.position.y = 12 + y;
                camera.lookAt(0, 4, 0);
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
            1: "<strong>Step 1: Thermal Outbreak.</strong> Heavy 3D heat-mapping detects fire outbreak at residential sector PV-09.",
            2: "<strong>Step 2: Sensor Verified.</strong> Real-time Internet-of-Things (IoT) smoke sensors confirm chemical combustion.",
            3: "<strong>Step 3: Fire Dispatch.</strong> Smart contract immediately maps emergency route and dispatches fire squad.",
            4: "<strong>Step 4: Auto Underwrite.</strong> Dynamic aerial lidar scans calculate property structural damage quotes.",
            5: "<strong>Step 5: Contract Settled.</strong> Approved payouts of ₹25,00,000 processed to user ledger in under 30s."
        };

        function adjustStep(dir) {
            step += dir;
            if (step < 1) step = 1;
            if (step > 5) step = 5;

            document.getElementById('status-label').innerHTML = descriptions[step];

            document.querySelectorAll('.step-row').forEach((row, idx) => {
                row.classList.remove('active');
                if (idx + 1 === step) {
                    row.classList.add('active');
                }
            });
        }

        function triggerScan() {
            if (step === 1) {
                alert("Thermal 3D heat signature scans successfully captured and dispatched!");
                adjustStep(1);
            } else {
                alert("Please navigate to Step 1 (Thermal Outbreak) to start Lidar scans.");
            }
        }

        function buyHomePolicy() {
            policySecured = true;
            const banner = document.getElementById('alert-banner');
            banner.innerText = "💙 POLICY SECURED — DISPATCHING AUTOMATED COOLANT DRONES!";
            banner.style.background = "#00f0ff";
            banner.style.borderLeft = "4px solid #ffffff";
            alert("🏠 HOME STRUCTURE SHIELD VERIFIED!\n\nYour policy coverage of ₹30,00,000 has been securely generated on the ledger. Auto-extinguishing drones have been deployed, successfully saving your house!");
        }
    </script>
</body>
</html>
