<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI VR Office — PolicyVerse Elite</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Three.js Library CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <style>
        :root {
            --neon-blue: #00f0ff;
            --neon-purple: #b000ff;
            --dark-bg: #020205;
            --glass-bg: rgba(6, 10, 25, 0.75);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #ffffff;
            --text-secondary: #8a8f9c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--dark-bg);
            background-image: radial-gradient(circle at 50% 50%, #080f24 0%, #010206 100%);
            color: var(--text-primary);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* Ambient high-tech background grids */
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: 40px 40px;
            background-image: linear-gradient(to right, rgba(0, 240, 255, 0.015) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0, 240, 255, 0.015) 1px, transparent 1px);
            z-index: 2;
            pointer-events: none;
        }

        /* Panoramic modern glass office setting */
        .office-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(2,2,5,0.4) 0%, rgba(2,2,5,0.9) 100%),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            filter: saturate(1.15) brightness(0.6);
            z-index: 1;
            pointer-events: none;
        }

        /* Top HUD Bar */
        .top-hud {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 35px;
            background: rgba(2, 2, 5, 0.85);
            border-bottom: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #ffffff, var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .badge-live {
            background: rgba(0, 240, 255, 0.05);
            border: 1px solid rgba(0, 240, 255, 0.2);
            color: var(--neon-blue);
            font-size: 9px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-family: 'Space Grotesk', sans-serif;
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

        /* 3D Environment Workspace Grid */
        .vr-workspace {
            position: relative;
            z-index: 5;
            flex: 1;
            display: grid;
            grid-template-columns: 310px 1fr 310px;
            gap: 30px;
            padding: 30px;
            align-items: center;
        }

        /* Elite Glassmorphic Panel Styles */
        .glass-panel {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 8px;
            padding: 24px;
            backdrop-filter: blur(25px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            display: flex;
            flex-direction: column;
            gap: 15px;
            height: 100%;
            max-height: 490px;
            overflow-y: auto;
            position: relative;
        }

        /* Corner Crosshair brackets */
        .glass-panel::before, .glass-panel::after {
            content: '+';
            position: absolute;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            color: rgba(255,255,255,0.15);
        }

        .glass-panel::before { top: 8px; left: 10px; }
        .glass-panel::after { bottom: 8px; right: 10px; }

        .panel-headline {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding-bottom: 12px;
            color: var(--neon-blue);
            margin-bottom: 5px;
        }

        /* Left Side: Policy Cards (Custom Colored Borders) */
        .policy-card-item {
            background: rgba(255,255,255,0.01);
            border: 1px solid var(--glass-border);
            border-radius: 4px;
            padding: 12px 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Customized colorful glows per item */
        .policy-card-item[data-type="health"]:hover, .policy-card-item[data-type="health"].active {
            border-color: #00f0ff;
            background: rgba(0, 240, 255, 0.05);
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.15);
        }

        .policy-card-item[data-type="vehicle"]:hover, .policy-card-item[data-type="vehicle"].active {
            border-color: #b000ff;
            background: rgba(176, 0, 255, 0.05);
            box-shadow: 0 0 15px rgba(176, 0, 255, 0.15);
        }

        .policy-card-item[data-type="life"]:hover, .policy-card-item[data-type="life"].active {
            border-color: #ffaa00;
            background: rgba(255, 170, 0, 0.05);
            box-shadow: 0 0 15px rgba(255, 170, 0, 0.15);
        }

        .policy-card-item[data-type="travel"]:hover, .policy-card-item[data-type="travel"].active {
            border-color: #00ffaa;
            background: rgba(0, 255, 170, 0.05);
            box-shadow: 0 0 15px rgba(0, 255, 170, 0.15);
        }

        .policy-card-item[data-type="home"]:hover, .policy-card-item[data-type="home"].active {
            border-color: #ff0055;
            background: rgba(255, 0, 85, 0.05);
            box-shadow: 0 0 15px rgba(255, 0, 85, 0.15);
        }

        .policy-icon-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .policy-icon {
            font-size: 18px;
        }

        .policy-title-sub h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .policy-title-sub span {
            font-size: 10px;
            color: var(--text-secondary);
        }

        /* Center Section: AI Advisor Avatar & Chat Bubble */
        .avatar-center-stage {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            position: relative;
        }

        /* Speaking Bubble */
        .speaking-bubble {
            background: #ffffff;
            color: #000000;
            border-radius: 6px;
            padding: 16px 20px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
            max-width: 320px;
            text-align: center;
            position: relative;
            margin-bottom: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            animation: floatBubble 4s ease-in-out infinite alternate;
        }

        .speaking-bubble::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 8px 8px 0;
            border-style: solid;
            border-color: #ffffff transparent;
        }

        @keyframes floatBubble {
            0% { transform: translateY(0); }
            100% { transform: translateY(-6px); }
        }

        /* AI Advisor Virtual Figure */
        .ai-figure {
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(0, 240, 255, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .ai-avatar-face {
            width: 150px;
            height: 150px;
            background: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80') no-repeat center center;
            background-size: cover;
            border-radius: 50%;
            border: 3px solid var(--neon-blue);
            box-shadow: 0 0 35px rgba(0, 240, 255, 0.4);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .ai-figure.speaking .ai-avatar-face {
            animation: mouthSpeak 0.12s infinite alternate;
            border-color: var(--neon-purple);
            box-shadow: 0 0 45px rgba(176, 0, 255, 0.6);
        }

        @keyframes mouthSpeak {
            0% { transform: scale(1.0); }
            100% { transform: scale(1.04); }
        }

        /* Dynamic Neon Glow Desk */
        .office-desk {
            width: 100%;
            max-width: 520px;
            height: 12px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-purple));
            border-radius: 10px;
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.6);
            margin-top: 15px;
        }

        /* Right Side: Policy Details Display */
        .details-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding-bottom: 8px;
        }

        .detail-label {
            color: var(--text-secondary);
        }

        .detail-val {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
        }

        .benefits-bullet-list {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .benefit-bullet {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            color: var(--text-secondary);
        }

        .benefit-bullet::before {
            content: '•';
            color: var(--neon-blue);
        }

        .btn-buy {
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #000000;
            padding: 12px;
            border-radius: 4px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            margin-top: auto;
            letter-spacing: 1px;
        }

        .btn-buy:hover {
            background: transparent;
            color: #ffffff;
        }

        /* Far Right Panel: Interactive Ask Me Anything Cards */
        .ask-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .q-card {
            background: rgba(255,255,255,0.01);
            border: 1px solid var(--glass-border);
            border-radius: 4px;
            padding: 12px 14px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: left;
        }

        .q-card:hover {
            border-color: var(--neon-purple);
            background: rgba(176, 0, 255, 0.04);
            transform: translateY(-2px);
        }

        /* Interactive Bottom Console Deck */
        .bottom-console-deck {
            position: relative;
            z-index: 10;
            background: rgba(2, 2, 5, 0.96);
            border-top: 1px solid var(--glass-border);
            padding: 24px 40px;
            display: grid;
            grid-template-columns: 290px 1fr 340px;
            gap: 35px;
            align-items: center;
        }

        /* Policy Overview Stats */
        .overview-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .stat-box {
            background: rgba(255,255,255,0.02);
            border: 1px solid var(--glass-border);
            border-radius: 4px;
            padding: 12px;
            text-align: center;
            position: relative;
        }

        .stat-box::before {
            content: '+';
            position: absolute;
            top: 4px;
            left: 6px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 8px;
            color: rgba(255,255,255,0.1);
        }

        .stat-val {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--neon-blue);
        }

        .stat-lbl {
            font-size: 9px;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-top: 5px;
            letter-spacing: 0.5px;
        }

        /* Voice Waves Section with Play/Pause Controllers */
        .waves-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .waves-container {
            display: flex;
            align-items: center;
            gap: 5px;
            height: 35px;
        }

        .wave-bar {
            width: 3px;
            height: 6px;
            background: linear-gradient(to top, var(--neon-blue), var(--neon-purple));
            border-radius: 2px;
            transition: height 0.15s;
        }

        .waves-container.speaking .wave-bar {
            animation: bounceWave 0.5s ease-in-out infinite alternate;
        }

        .waves-container.speaking .wave-bar:nth-child(2n) { animation-delay: 0.1s; }
        .waves-container.speaking .wave-bar:nth-child(3n) { animation-delay: 0.2s; }
        .waves-container.speaking .wave-bar:nth-child(4n) { animation-delay: 0.3s; }

        @keyframes bounceWave {
            0% { height: 6px; }
            100% { height: 32px; }
        }

        .voice-controls-row {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .voice-control-btn {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: all 0.3s;
        }

        .voice-control-btn:hover {
            border-color: var(--neon-blue);
            background: rgba(0, 240, 255, 0.05);
            box-shadow: 0 0 10px rgba(0,240,255,0.3);
        }

        .voice-control-btn.active {
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            border: none;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
        }

        /* Interactive Premium Calculator */
        .premium-calculator {
            background: rgba(255,255,255,0.01);
            border: 1px solid var(--glass-border);
            border-radius: 4px;
            padding: 14px 18px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .calculator-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--neon-blue);
            letter-spacing: 0.5px;
        }

        .calc-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .calc-lbl-val {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
        }

        .calc-slider {
            width: 100%;
            height: 3px;
            background: rgba(255,255,255,0.1);
            outline: none;
            border-radius: 2px;
            accent-color: var(--neon-blue);
        }

        .calc-result-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 10px;
            margin-top: 5px;
        }

        .calc-est-val {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--neon-blue);
        }

        /* Subtitles Ticker Tape */
        .subtitles-footer {
            background: rgba(2, 2, 5, 0.98);
            border-top: 1px solid var(--glass-border);
            padding: 12px 35px;
            text-align: center;
            font-size: 11px;
            font-family: 'Space Grotesk', sans-serif;
            color: var(--neon-blue);
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="office-backdrop"></div>
    <div class="grid-bg"></div>

    <!-- Top HUD Bar -->
    <div class="top-hud">
        <div class="logo-section">
            <div class="logo-text">🌐 PolicyVerse</div>
            <div class="badge-live">VR Office Connected</div>
        </div>
        <nav>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/policy-assistant') }}">Policy Assistant</a>
            <a href="{{ url('/vr-claim') }}">Collision Simulator</a>
            <a href="{{ url('/vr-house') }}">House Fire</a>
            <a href="{{ url('/vr-office') }}" class="active">VR Office</a>
        </nav>
        <div class="user-profile">
            <div class="user-avatar"></div>
            <span class="user-name">Premium Member</span>
        </div>
    </div>

    <!-- 3D VR Environment Workspace Grid -->
    <div class="vr-workspace">
        
        <!-- Left Panel: Policies (Custom Colored Borders) -->
        <div class="glass-panel">
            <h3 class="panel-headline">// SELECT POLICY</h3>
            
            <div class="policy-card-item active" data-type="health" onclick="selectPolicy('health')">
                <div class="policy-icon-title">
                    <span class="policy-icon">💙</span>
                    <div class="policy-title-sub">
                        <h4>Health Insurance</h4>
                        <span>Comprehensive health</span>
                    </div>
                </div>
                <span>&rarr;</span>
            </div>

            <div class="policy-card-item" data-type="vehicle" onclick="selectPolicy('vehicle')">
                <div class="policy-icon-title">
                    <span class="policy-icon">🚗</span>
                    <div class="policy-title-sub">
                        <h4>Vehicle Insurance</h4>
                        <span>Secure your vehicle</span>
                    </div>
                </div>
                <span>&rarr;</span>
            </div>

            <div class="policy-card-item" data-type="life" onclick="selectPolicy('life')">
                <div class="policy-icon-title">
                    <span class="policy-icon">👨‍👩‍👦</span>
                    <div class="policy-title-sub">
                        <h4>Life Insurance</h4>
                        <span>Ensure your family</span>
                    </div>
                </div>
                <span>&rarr;</span>
            </div>

            <div class="policy-card-item" data-type="travel" onclick="selectPolicy('travel')">
                <div class="policy-icon-title">
                    <span class="policy-icon">✈️</span>
                    <div class="policy-title-sub">
                        <h4>Travel Insurance</h4>
                        <span>Travel the world</span>
                    </div>
                </div>
                <span>&rarr;</span>
            </div>

            <div class="policy-card-item" data-type="home" onclick="selectPolicy('home')">
                <div class="policy-icon-title">
                    <span class="policy-icon">🏠</span>
                    <div class="policy-title-sub">
                        <h4>Home Insurance</h4>
                        <span>Protect your home</span>
                    </div>
                </div>
                <span>&rarr;</span>
            </div>
        </div>

        <!-- Center Stage: AI Advisor -->
        <div class="avatar-center-stage">
            <div class="speaking-bubble" id="advisor-bubble">
                Hello! I am your virtual insurance advisor. Select any policy card to learn more about plans and benefits.
            </div>

            <div class="ai-figure" id="advisor-figure">
                <div class="ai-avatar-face"></div>
            </div>

            <div class="office-desk"></div>
        </div>

        <!-- Right Side: Details Display -->
        <div class="glass-panel">
            <h3 class="panel-headline">// POLICY METRICS</h3>
            
            <div class="details-list">
                <div class="detail-row">
                    <span class="detail-label">Policy Name</span>
                    <span class="detail-val" id="det-name">Health Insurance Plan</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Premium amount</span>
                    <span class="detail-val" id="det-premium">₹12,999 / Year</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Coverage amount</span>
                    <span class="detail-val" id="det-cover">₹10,00,000</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Claim Settlement</span>
                    <span class="detail-val" id="det-ratio">98% Ratio</span>
                </div>
            </div>

            <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 11px; margin-top: 15px; color: var(--neon-blue);">// KEY BENEFITS</h4>
            <div class="benefits-bullet-list" id="benefits-box">
                <div class="benefit-bullet">Cashless Hospitalization</div>
                <div class="benefit-bullet">Pre &amp; Post Medical Cover</div>
                <div class="benefit-bullet">Tax Benefits U/S 80D</div>
            </div>

            <button class="btn-buy" onclick="buyInitiate()">Buy Policy Now</button>
        </div>

    </div>

    <!-- Interactive Bottom Console Deck -->
    <div class="bottom-console-deck">
        
        <!-- Overview Stats -->
        <div class="overview-stats">
            <div class="stat-box">
                <div class="stat-val">5+</div>
                <div class="stat-lbl">Policy Types</div>
            </div>
            <div class="stat-box">
                <div class="stat-val">12000+</div>
                <div class="stat-lbl">Hospitals</div>
            </div>
            <div class="stat-box">
                <div class="stat-val">98%</div>
                <div class="stat-lbl">Claim ratio</div>
            </div>
            <div class="stat-box">
                <div class="stat-val">24/7</div>
                <div class="stat-lbl">Live Support</div>
            </div>
        </div>

        <!-- Voice / Wave Console with Play/Pause Controllers -->
        <div class="waves-section">
            <div class="waves-container" id="waves-container">
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
                <div class="wave-bar"></div>
            </div>
            
            <div class="voice-controls-row">
                <button class="voice-control-btn" onclick="pauseVoice()">⏸</button>
                <button class="voice-control-btn active" id="mic-btn" onclick="resumeVoice()">▶</button>
                <button class="voice-control-btn" onclick="toggleMute()" id="mute-btn">🔊</button>
            </div>
        </div>

        <!-- Interactive Premium Calculator -->
        <div class="premium-calculator">
            <span class="calculator-title">Estimated Premium Calculator</span>
            
            <div class="calc-row">
                <div class="calc-lbl-val">
                    <span>Your Age</span>
                    <span id="age-val">30 Years</span>
                </div>
                <input type="range" class="calc-slider" id="age-slider" min="18" max="75" value="30" oninput="updateCalculator()">
            </div>

            <div class="calc-row">
                <div class="calc-lbl-val">
                    <span>Sum Assured</span>
                    <span id="cover-val">₹10,00,000</span>
                </div>
                <input type="range" class="calc-slider" id="cover-slider" min="200000" max="5000000" step="100000" value="1000000" oninput="updateCalculator()">
            </div>

            <div class="calc-result-box">
                <span class="calculator-title" style="color: #fff;">Premium:</span>
                <span class="calc-est-val" id="calc-premium">₹12,999 / Year</span>
            </div>
        </div>

    </div>

    <!-- Subtitles Banner -->
    <div class="subtitles-footer" id="subtitles-bar">
        Welcome to PolicyVerse. I am your virtual insurance advisor. Select any policy card to learn more about plans and benefits.
    </div>

    <!-- VR Office Speech & Interactive Logic -->
    <script>
        const policyData = {
            health: {
                name: "Health Insurance Plan",
                premium: "₹12,999 / Year",
                cover: "₹10,00,000",
                ratio: "98% Ratio",
                benefits: ["Cashless Hospitalization", "Pre & Post Medical Cover", "Tax Benefits U/S 80D"],
                speech: "Our Health Insurance Plan covers global cashless hospitalization and pre/post medical treatments with a premium 98% claim ratio."
            },
            vehicle: {
                name: "Vehicle Protection Plan",
                premium: "₹6,499 / Year",
                cover: "₹5,00,000",
                ratio: "95% Ratio",
                benefits: ["Zero Depreciation Cover", "Roadside Assistance 24/7", "Third Party Damage Cover"],
                speech: "Vehicle Protection Plan provides complete zero depreciation cover, 24/7 roadside mechanical assistance, and third party claims."
            },
            life: {
                name: "Life Shield Protection",
                premium: "₹14,999 / Year",
                cover: "₹50,00,000",
                ratio: "99% Ratio",
                benefits: ["Critical Illness Cover", "Compound Maturity Benefits", "Instant Death Payout"],
                speech: "Life Shield protection provides ₹50,00,000 comprehensive coverage, critical illness safeguards, and compounding maturity benefits."
            },
            travel: {
                name: "Travel Safeguard Plan",
                premium: "₹2,499 / Year",
                cover: "₹15,00,000",
                ratio: "92% Ratio",
                benefits: ["Loss of Baggage Cover", "Global Medical Care", "Flight Delay Compensation"],
                speech: "Travel Safeguard plan protects your journey with global medical coverage, baggage loss coverage, and flight delay compensation."
            },
            home: {
                name: "Home Structure Shield",
                premium: "₹8,999 / Year",
                cover: "₹30,00,000",
                ratio: "96% Ratio",
                benefits: ["Fire & Theft Cover", "Natural Disaster Cover", "Temporary Rent Compensation"],
                speech: "Home Structure Shield protects your property against fire, theft, structural hazards, and natural disasters."
            }
        };

        let currentUtterance = null;
        let isMuted = false;

        function speakText(text) {
            if (isMuted) return;

            window.speechSynthesis.cancel();

            currentUtterance = new SpeechSynthesisUtterance(text);
            currentUtterance.rate = 1.0;
            currentUtterance.pitch = 1.1;

            currentUtterance.onstart = () => {
                document.getElementById('advisor-figure').classList.add('speaking');
                document.getElementById('waves-container').classList.add('speaking');
            };

            currentUtterance.onend = () => {
                document.getElementById('advisor-figure').classList.remove('speaking');
                document.getElementById('waves-container').classList.remove('speaking');
            };

            window.speechSynthesis.speak(currentUtterance);
        }

        function selectPolicy(key) {
            document.querySelectorAll('.policy-card-item').forEach(card => card.classList.remove('active'));
            event.currentTarget.classList.add('active');

            const p = policyData[key];
            document.getElementById('det-name').innerText = p.name;
            document.getElementById('det-premium').innerText = p.premium;
            document.getElementById('det-cover').innerText = p.cover;
            document.getElementById('det-ratio').innerText = p.ratio;

            const benefitsBox = document.getElementById('benefits-box');
            benefitsBox.innerHTML = '';
            p.benefits.forEach(b => {
                const bullet = document.createElement('div');
                bullet.className = 'benefit-bullet';
                bullet.innerText = b;
                benefitsBox.appendChild(bullet);
            });

            document.getElementById('advisor-bubble').innerText = p.speech;
            document.getElementById('subtitles-bar').innerText = p.speech;

            speakText(p.speech);
        }

        function pauseVoice() {
            window.speechSynthesis.pause();
            document.getElementById('advisor-figure').classList.remove('speaking');
            document.getElementById('waves-container').classList.remove('speaking');
        }

        function resumeVoice() {
            window.speechSynthesis.resume();
            document.getElementById('advisor-figure').classList.add('speaking');
            document.getElementById('waves-container').classList.add('speaking');
        }

        function toggleMute() {
            isMuted = !isMuted;
            const btn = document.getElementById('mute-btn');
            if (isMuted) {
                window.speechSynthesis.cancel();
                btn.innerText = '🔇';
                btn.style.boxShadow = '0 0 10px rgba(255, 50, 0, 0.3)';
            } else {
                btn.innerText = '🔊';
                btn.style.boxShadow = 'none';
                if (currentUtterance) {
                    window.speechSynthesis.speak(currentUtterance);
                }
            }
        }

        function updateCalculator() {
            const age = document.getElementById('age-slider').value;
            const cover = document.getElementById('cover-slider').value;

            document.getElementById('age-val').innerText = `${age} Years`;
            document.getElementById('cover-val').innerText = `₹${parseInt(cover).toLocaleString()}`;

            // Premium calculation logic based on age and cover
            const calculatedPremium = Math.round((cover * 0.01) + (age * 120));
            document.getElementById('calc-premium').innerText = `₹${calculatedPremium.toLocaleString()} / Year`;
        }

        function buyInitiate() {
            alert("Buy terms initiated! Securely linking transaction payout onto PolicyVerse Ledger.");
        }

        window.onload = () => {
            speakText("Welcome to PolicyVerse. I am your virtual insurance advisor. Select any policy card to learn more about plans and benefits.");
        }
    </script>
</body>
</html>
