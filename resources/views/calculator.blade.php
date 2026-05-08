<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4. 3D Financial Future Visualization — PolicyVerse</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-green: #00f0ff; /* strict neon cyan */
            --neon-blue: #00f0ff; /* strict neon cyan */
            --neon-purple: #00f0ff; /* strict neon cyan */
            --glass-bg: rgba(5, 5, 10, 0.75);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #000000; /* pitch black */
            color: #fff;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            position: relative;
        }

        /* 3D twilight landscape with modern villa background with Parallax */
        .landscape-bg {
            position: absolute;
            top: -5%;
            left: -5%;
            width: 110%;
            height: 110%;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1920&auto=format&fit=crop'); /* Modern house at sunset */
            background-size: cover;
            background-position: center;
            z-index: 1;
            transition: transform 0.15s ease-out;
            transform: scale(1.05);
        }

        /* Couple silhouette representation with Parallax */
        .couple-silhouette {
            position: absolute;
            bottom: 15%;
            left: 15%;
            width: 110px;
            height: 180px;
            background: url('https://images.unsplash.com/photo-1542038784456-1ea8e935640e?q=80&w=400&auto=format&fit=crop') no-repeat;
            background-size: cover;
            background-position: center top;
            filter: brightness(0) contrast(1.5) opacity(0.85);
            z-index: 5;
            pointer-events: none;
            transition: transform 0.15s ease-out;
        }

        /* Main Overlay Layout */
        .calc-overlay-container {
            position: relative;
            z-index: 10;
            height: 100%;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Top Header */
        .vr-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10, 10, 25, 0.4);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 8px 30px;
            backdrop-filter: blur(10px);
        }

        .header-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #fff;
            text-transform: uppercase;
        }

        .back-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--glass-border);
            color: #fff;
            padding: 6px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            font-family: 'Space Grotesk', sans-serif;
            transition: all 0.3s;
        }

        .back-btn:hover {
            border-color: var(--neon-blue);
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.2);
        }

        /* Top Left Plan Summary Card */
        .plan-summary-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 20px;
            width: 320px;
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            gap: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            margin-top: 20px;
        }

        .summary-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--neon-blue);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }

        .summary-val {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: #fff;
        }

        .expected-return-glowing {
            color: var(--neon-green);
            font-weight: 700;
            font-size: 15px;
            text-shadow: 0 0 10px rgba(0, 255, 102, 0.3);
        }

        /* 3D Pathway bar pillars along the lawn path */
        .pathway-pillars-container {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            width: 70%;
            margin-left: auto;
            height: 250px;
            padding-bottom: 20px;
            position: relative;
        }

        .path-pillar-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .glowing-pillar {
            width: 20px;
            background: linear-gradient(180deg, var(--neon-green) 0%, rgba(0, 255, 102, 0.2) 100%);
            border-radius: 4px;
            box-shadow: 0 0 20px rgba(0, 255, 102, 0.4);
            transition: height 1s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 40px; /* animated */
        }

        .pillar-yr-label {
            font-size: 10px;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
        }

        .pillar-yr-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
        }

        /* Floating translucent sliders panel at bottom */
        .sliders-hud-deck {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 20px 30px;
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            gap: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        .slider-control-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .slider-label-line {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }

        .slider-val-label {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: #fff;
        }

        .neon-slider-input {
            -webkit-appearance: none;
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 2px;
            outline: none;
        }

        .neon-slider-input::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--neon-blue);
            cursor: pointer;
            box-shadow: 0 0 10px var(--neon-blue);
        }
    </style>
</head>
<body>

    <!-- 3D landscape house background -->
    <div class="landscape-bg"></div>

    <!-- Couple standing looking at villa -->
    <div class="couple-silhouette"></div>

    <!-- Main Overlay Container -->
    <div class="calc-overlay-container">
        
        <!-- Header -->
        <div class="vr-header">
            <div class="header-title">4. 3D Financial Future Visualization</div>
            <a href="{{ url('/') }}" class="back-btn">← Portal Home</a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex: 1; margin-top: 20px;">
            <!-- Top Left Your Investment Plan Card -->
            <div class="plan-summary-card">
                <h2 class="summary-title">Your Investment Plan</h2>
                
                <div class="summary-row">
                    <span>Monthly Investment</span>
                    <span class="summary-val">₹ <span id="summary-inv-lbl">10,000</span></span>
                </div>

                <div class="summary-row">
                    <span>Investment Period</span>
                    <span class="summary-val"><span id="summary-period-lbl">20</span> Years</span>
                </div>

                <div class="summary-row" style="border-top:1px dashed rgba(255,255,255,0.1); padding-top:10px;">
                    <span>Expected Returns</span>
                    <span class="expected-return-glowing" id="summary-returns-lbl">₹ 1,15,00,000</span>
                </div>
            </div>

            <!-- 3D Pathway bar pillars along path -->
            <div class="pathway-pillars-container">
                <!-- Year 5 -->
                <div class="path-pillar-wrapper">
                    <span class="pillar-yr-value" id="pillar-val-5">₹ 8,42,000</span>
                    <div class="glowing-pillar" id="pillar-bar-5" style="height: 40px;"></div>
                    <span class="pillar-yr-label">Year 5</span>
                </div>

                <!-- Year 10 -->
                <div class="path-pillar-wrapper">
                    <span class="pillar-yr-value" id="pillar-val-10">₹ 17,75,000</span>
                    <div class="glowing-pillar" id="pillar-bar-10" style="height: 70px;"></div>
                    <span class="pillar-yr-label">Year 10</span>
                </div>

                <!-- Year 15 -->
                <div class="path-pillar-wrapper">
                    <span class="pillar-yr-value" id="pillar-val-15">₹ 33,42,000</span>
                    <div class="glowing-pillar" id="pillar-bar-15" style="height: 110px;"></div>
                    <span class="pillar-yr-label">Year 15</span>
                </div>

                <!-- Year 20 -->
                <div class="path-pillar-wrapper">
                    <span class="pillar-yr-value" id="pillar-val-20">₹ 1,15,00,000</span>
                    <div class="glowing-pillar" id="pillar-bar-20" style="height: 180px;"></div>
                    <span class="pillar-yr-label">Year 20</span>
                </div>
            </div>
        </div>

        <!-- Floating translucent Sliders Deck -->
        <div class="sliders-hud-deck">
            <!-- Slider 1 -->
            <div class="slider-control-row">
                <div class="slider-label-line">
                    <span>Monthly Investment (INR)</span>
                    <span class="slider-val-label">₹ <span id="inv-lbl">10,000</span></span>
                </div>
                <input type="range" id="slider-inv" class="neon-slider-input" min="2000" max="50000" step="1000" value="10000" oninput="calculateFuture()">
            </div>

            <!-- Slider 2 -->
            <div class="slider-control-row">
                <div class="slider-label-line">
                    <span>Investment Period</span>
                    <span class="slider-val-label"><span id="period-lbl">20</span> Years</span>
                </div>
                <input type="range" id="slider-period" class="neon-slider-input" min="5" max="40" step="1" value="20" oninput="calculateFuture()">
            </div>
        </div>

    </div>

    <script>
        function calculateFuture() {
            const P = parseInt(document.getElementById('slider-inv').value);
            const t = parseInt(document.getElementById('slider-period').value);

            // Update sliders text labels
            document.getElementById('inv-lbl').innerText = P.toLocaleString('en-IN');
            document.getElementById('period-lbl').innerText = t;

            // Update plan summary card labels
            document.getElementById('summary-inv-lbl').innerText = P.toLocaleString('en-IN');
            document.getElementById('summary-period-lbl').innerText = t;

            // Compound formula SIP
            const r = 8.5; // default 8.5%
            const i = (r / 100) / 12;
            const n = t * 12;
            const fv = P * ( (Math.pow(1 + i, n) - 1) / i ) * (1 + i);

            // Milestones at Year 5, 10, 15
            const fv5 = P * ( (Math.pow(1 + i, 5 * 12) - 1) / i ) * (1 + i);
            const fv10 = P * ( (Math.pow(1 + i, 10 * 12) - 1) / i ) * (1 + i);
            const fv15 = P * ( (Math.pow(1 + i, 15 * 12) - 1) / i ) * (1 + i);

            // Update returns labels
            document.getElementById('summary-returns-lbl').innerText = formatCompact(fv);
            document.getElementById('pillar-val-5').innerText = formatCompact(fv5);
            document.getElementById('pillar-val-10').innerText = formatCompact(fv10);
            document.getElementById('pillar-val-15').innerText = formatCompact(fv15);
            document.getElementById('pillar-val-20').innerText = formatCompact(fv);

            // Update bar heights (max height is 180px)
            const maxFv = Math.max(fv, 100000);
            document.getElementById('pillar-bar-5').style.height = Math.max(10, (fv5 / maxFv) * 180) + "px";
            document.getElementById('pillar-bar-10').style.height = Math.max(10, (fv10 / maxFv) * 180) + "px";
            document.getElementById('pillar-bar-15').style.height = Math.max(10, (fv15 / maxFv) * 180) + "px";
            document.getElementById('pillar-bar-20').style.height = Math.max(10, (fv / maxFv) * 180) + "px";
        }

        function formatCompact(num) {
            if (num >= 10000000) {
                return "₹ " + (num / 10000000).toFixed(2) + " Cr";
            } else if (num >= 100000) {
                return "₹ " + (num / 100000).toFixed(2) + " L";
            } else {
                return "₹ " + Math.round(num).toLocaleString('en-IN');
            }
        }

        // Init calculations
        calculateFuture();

        // 3D Perspective Mouse Parallax movement
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth / 2 - e.clientX) / 30;
            const y = (window.innerHeight / 2 - e.clientY) / 30;
            // Translate sunset landscape background slightly
            document.querySelector('.landscape-bg').style.transform = `scale(1.06) translate(${x}px, ${y}px)`;
            // Translate couple silhouette in a slightly offset scale to simulate real foreground depth separation
            document.querySelector('.couple-silhouette').style.transform = `translate(${x*1.5}px, ${y*1.5}px)`;
        });
    </script>
</body>
</html>