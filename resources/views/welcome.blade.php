<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolicyVerse — High-Precision Insurance Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #000000;
            --border-color: rgba(255, 255, 255, 0.12);
            --border-hover: rgba(255, 255, 255, 0.4);
            --text-primary: #ffffff;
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
            background-color: var(--bg-color);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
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

        /* Ambient subtle center spotlight */
        .spotlight {
            position: absolute;
            top: 15%;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            z-index: 2;
            pointer-events: none;
        }

        /* Layout Container */
        .app-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Premium Tech Navbar Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.9);
            border: 1px solid var(--border-color);
            padding: 10px 30px;
            border-radius: 6px;
            margin-bottom: 80px;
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

        /* High-End Hero Section */
        .hero {
            text-align: center;
            margin-bottom: 80px;
        }

        .hero-sys-label {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            background: #ffffff;
            border-radius: 50%;
            animation: pulseFade 1.5s infinite alternate;
        }

        @keyframes pulseFade {
            0% { opacity: 0.3; }
            100% { opacity: 1; }
        }

        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 52px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -1.5px;
            margin-bottom: 24px;
            text-transform: uppercase;
        }

        .hero p {
            font-size: 15px;
            color: var(--text-secondary);
            max-width: 580px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* World-Class Tech Modules Grid */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 80px;
        }

        @media (max-width: 1024px) {
            .modules-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 640px) {
            .modules-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .module-card {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 320px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            color: inherit;
            position: relative;
        }

        /* Corner brackets to simulate high-precision optical frames */
        .module-card::before, .module-card::after {
            content: '+';
            position: absolute;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            color: rgba(255,255,255,0.25);
            transition: color 0.3s;
        }

        .module-card::before {
            top: 10px;
            left: 12px;
        }

        .module-card::after {
            bottom: 10px;
            right: 12px;
        }

        .module-card:hover {
            border-color: var(--border-hover);
            box-shadow: 0 20px 40px rgba(255,255,255,0.03);
            transform: translateY(-4px);
        }

        .module-card:hover::before, .module-card:hover::after {
            color: #ffffff;
        }

        .card-header {
            margin-bottom: 20px;
        }

        .card-index {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            color: var(--text-secondary);
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: block;
        }

        .card-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .card-desc {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .card-action {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }

        .module-card:hover .card-action {
            color: var(--cyan-accent);
        }

        .card-action span {
            transition: transform 0.3s;
        }

        .module-card:hover .card-action span {
            transform: translateX(6px);
        }

        /* Minimal Tech Footer */
        footer {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            padding: 30px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-telemetry {
            display: flex;
            gap: 20px;
        }
    </style>
</head>
<body>

    <div class="grid-bg"></div>
    <div class="spotlight"></div>

    <div class="app-container">
        <!-- Minimal Tech Navbar Header -->
        <header>
            <div class="logo-wrap">
                <div class="logo">🌐 PolicyVerse</div>
                <div class="telemetry-badge">Nodes: 12 Active</div>
            </div>
            <nav>
                <a href="{{ url('/') }}" class="active">Home</a>
                <a href="{{ url('/policy-assistant') }}">Policy Assistant</a>
                <a href="{{ url('/vr-claim') }}">Collision Simulator</a>
                <a href="{{ url('/vr-house') }}">House Fire</a>
                <a href="{{ url('/vr-office') }}">VR Office</a>
            </nav>
        </header>

        <!-- High-End Hero Section -->
        <section class="hero">
            <div class="hero-sys-label">
                <span class="pulse-dot"></span> System Protocol v4.2 // Active
            </div>
            <h1>Immersive Insurance Portal</h1>
            <p>We translate complex, traditional policy agreements into high-precision, interactive WebGL simulations. Experience decentralized underwriting instantly on the ledger.</p>
        </section>

        <!-- World-Class Modules Grid -->
        <main class="modules-grid">
            
            <!-- Module 1: Policy Assistant -->
            <a href="{{ url('/policy-assistant') }}" class="module-card">
                <div class="card-header">
                    <span class="card-index">// MODULE 01</span>
                    <h2 class="card-title">Interactive Assistant</h2>
                    <p class="card-desc">Converse with our virtual AI advisor to discover distinct coverage parameters, compound savings models, and initiate automated buy-term transactions.</p>
                </div>
                <div class="card-action">Launch Assistant <span>&rarr;</span></div>
            </a>

            <!-- Module 2: Collision Simulator -->
            <a href="{{ url('/vr-claim') }}" class="module-card">
                <div class="card-header">
                    <span class="card-index">// MODULE 02</span>
                    <h2 class="card-title">Collision Simulator</h2>
                    <p class="card-desc">Simulate a high-impact car collision on a clean digital roadway with live Three.js graphics, real-time telemetry tracking, and smart contract claims.</p>
                </div>
                <div class="card-action">Start Simulation <span>&rarr;</span></div>
            </a>

            <!-- Module 3: House Fire Simulator -->
            <a href="{{ url('/vr-house') }}" class="module-card">
                <div class="card-header">
                    <span class="card-index">// MODULE 03</span>
                    <h2 class="card-title">House Fire Simulator</h2>
                    <p class="card-desc">Simulate an active residential thermal outbreak with a detailed Three.js WebGL house and rising animated flame and ember particle effects.</p>
                </div>
                <div class="card-action">Start Simulation <span>&rarr;</span></div>
            </a>

            <!-- Module 4: VR Insurance Office -->
            <a href="{{ url('/vr-office') }}" class="module-card">
                <div class="card-header">
                    <span class="card-index">// MODULE 04</span>
                    <h2 class="card-title">AI VR Office</h2>
                    <p class="card-desc">Interact with a fully-animated, speaking virtual AI Advisor inside a glowing glassmorphism office, complete with voice guidance and calculators.</p>
                </div>
                <div class="card-action">Enter Office <span>&rarr;</span></div>
            </a>

        </main>

        <!-- Minimal Tech Footer -->
        <footer>
            <div>&copy; 2026 PolicyVerse. Secured by Ethereum Underwriting Nodes.</div>
            <div class="footer-telemetry">
                <span>Latency: 14ms</span>
                <span>Block: #192049</span>
            </div>
        </footer>
    </div>

</body>
</html>
