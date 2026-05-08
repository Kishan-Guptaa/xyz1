<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2. AR Policy Card Scanner — PolicyVerse</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #00f0ff;
            --neon-purple: #00f0ff; /* strict neon cyan */
            --neon-green: #00f0ff; /* strict neon cyan */
            --neon-rose: #00f0ff; /* strict neon cyan */
            --dark-bg: #000000; /* pure pitch black */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--dark-bg);
            color: #fff;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            position: relative;
            background-image: radial-gradient(circle at 30% 30%, rgba(0, 240, 255, 0.08) 0%, transparent 50%);
        }

        /* Ambient Office background with wooden table with Parallax Tilt */
        .office-bg {
            position: absolute;
            top: -5%;
            left: -5%;
            width: 110%;
            height: 110%;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.95) 100%),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            z-index: 1;
            transition: transform 0.15s ease-out;
            transform: scale(1.05);
        }

        /* Main Workspace Overlay with Perspective */
        .ar-container {
            position: relative;
            z-index: 10;
            height: 100%;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1000px;
        }

        /* Top Header Navigation Overlay */
        .ar-header {
            position: absolute;
            top: 25px;
            left: 30px;
            right: 30px;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10, 10, 25, 0.4);
            border: 1px solid rgba(255,255,255,0.08);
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
            border: 1px solid rgba(255,255,255,0.08);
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

        /* Stand Desk QR Code Frame on Left */
        .qr-stand {
            position: absolute;
            left: 8%;
            bottom: 25%;
            width: 160px;
            height: 220px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            color: #000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border-bottom: 8px solid #ccc;
            z-index: 11;
            transform: rotate(-5deg);
        }

        .qr-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            text-align: center;
            line-height: 1.2;
        }

        .qr-code-img {
            width: 100px;
            height: 100px;
            background: url('https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=policyverse-verified-rohit') no-repeat;
            background-size: cover;
        }

        /* Smartphone Device Wrapper */
        .smartphone-wrap {
            position: relative;
            width: 320px;
            height: 580px;
            background: #000;
            border-radius: 40px;
            padding: 12px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.8), 0 0 40px rgba(0, 240, 255, 0.15);
            border: 4px solid #333;
            z-index: 20;
            display: flex;
            flex-direction: column;
            transition: transform 0.12s ease-out;
            transform-style: preserve-3d;
        }

        /* Camera Feed inside Smartphone screen */
        .screen-camera {
            flex: 1;
            background: linear-gradient(180deg, rgba(0, 240, 255, 0.05) 0%, rgba(157, 78, 221, 0.05) 100%),
                        url('https://images.unsplash.com/photo-1542744094-3a31f103e35f?q=80&w=600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            border-radius: 30px;
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Holographic Policy Card inside Screen */
        .ar-policy-card {
            background: rgba(10, 15, 30, 0.65);
            border: 1.5px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 240, 255, 0.25);
            border-radius: 18px;
            padding: 16px;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
            z-index: 30;
        }

        .card-header-row {
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px dashed rgba(0, 240, 255, 0.2);
            padding-bottom: 10px;
        }

        .shield-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1.5px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        .policy-headline {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .policy-details-table {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 11px;
        }

        .details-row {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .detail-lbl { color: rgba(255,255,255,0.5); font-size: 9px; text-transform: uppercase; }
        .detail-val { font-weight: 600; font-family: 'Space Grotesk', sans-serif; }

        /* Smartphone circular controls at bottom */
        .ar-phone-controls {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-top: auto;
            z-index: 30;
        }

        .phone-btn-circle {
            flex: 1;
            background: rgba(10, 10, 25, 0.8);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 8px 2px;
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            backdrop-filter: blur(8px);
            transition: all 0.3s;
            font-family: 'Space Grotesk', sans-serif;
        }

        .phone-btn-circle:hover {
            border-color: var(--neon-blue);
            color: var(--neon-blue);
            background: rgba(0, 240, 255, 0.05);
        }

        /* Outward Connected Right Neon Boxes */
        .connected-boxes-panel {
            position: absolute;
            right: 12%;
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 15;
        }

        /* Leader lines representing AR tracking anchors */
        .ar-leader-line {
            position: absolute;
            right: 310px;
            width: 100px;
            height: 1px;
            border-top: 1px dashed var(--neon-blue);
            opacity: 0.6;
        }

        .line-1 { top: 20%; transform: rotate(15deg); }
        .line-2 { top: 48%; transform: rotate(0deg); }
        .line-3 { top: 76%; transform: rotate(-15deg); }

        .connected-box {
            background: rgba(10, 15, 30, 0.7);
            border-radius: 12px;
            padding: 12px 20px;
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            gap: 4px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
            border: 1px solid var(--neon-blue);
            width: 180px;
            position: relative;
        }

        .connected-box.green { border-color: var(--neon-green); }
        .connected-box.blue { border-color: var(--neon-blue); }
        .connected-box.purple { border-color: var(--neon-purple); }

        .box-title {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .box-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
        }

        .connected-box.green .box-value { color: var(--neon-green); }
        .connected-box.blue .box-value { color: var(--neon-blue); }
        .connected-box.purple .box-value { color: var(--neon-purple); }
    </style>
</head>
<body>

    <!-- Ambient Office background -->
    <div class="office-bg"></div>

    <!-- Top Navigation Header -->
    <div class="ar-header">
        <div class="header-title">2. AR Policy Card Scanner</div>
        <a href="{{ url('/') }}" class="back-btn">← Portal Home</a>
    </div>

    <!-- Main Workspace -->
    <div class="ar-container">
        
        <!-- QR Code Table Stand on Left -->
        <div class="qr-stand">
            <div class="qr-title">Scan to<br>View Policy</div>
            <div class="qr-code-img"></div>
        </div>

        <!-- Smartphone Device Frame -->
        <div class="smartphone-wrap">
            <div class="screen-camera">
                
                <!-- Holographic Policy Card inside Camera screen -->
                <div class="ar-policy-card" id="ar-main-card">
                    <div class="card-header-row">
                        <div class="shield-icon-badge" style="border-color:var(--neon-blue); color:var(--neon-blue);">✚</div>
                        <div class="policy-headline">Health Insurance Policy</div>
                    </div>

                    <div class="policy-details-table">
                        <div class="details-row">
                            <span class="detail-lbl">Policy Number</span>
                            <span class="detail-val" id="policy-num">HDF123456789</span>
                        </div>
                        <div class="details-row">
                            <span class="detail-lbl">Policy Holder</span>
                            <span class="detail-val" id="policy-holder">Rohit Sharma</span>
                        </div>
                        <div class="details-row">
                            <span class="detail-lbl">Sum Insured</span>
                            <span class="detail-val" id="sum-insured" style="color:var(--neon-green)">₹ 5,00,000</span>
                        </div>
                        <div class="details-row">
                            <span class="detail-lbl">Valid Till</span>
                            <span class="detail-val" id="valid-till">31 Dec 2025</span>
                        </div>
                    </div>
                </div>

                <!-- Interactive buttons inside Smartphone screen -->
                <div class="ar-phone-controls">
                    <button class="phone-btn-circle" onclick="toggleDetails('benefits')">Benefits</button>
                    <button class="phone-btn-circle" onclick="toggleDetails('coverage')">Coverage</button>
                    <button class="phone-btn-circle" onclick="window.location.href='{{ url('/vr-claim') }}'">Claim Process</button>
                </div>

            </div>
        </div>

        <!-- Outward Connected Right Neon Boxes (pointing to the phone) -->
        <div class="connected-boxes-panel">
            <div class="ar-leader-line line-1"></div>
            <div class="ar-leader-line line-2"></div>
            <div class="ar-leader-line line-3"></div>

            <div class="connected-box green">
                <span class="box-title">Cashless Hospitals</span>
                <span class="box-value">12000+</span>
            </div>

            <div class="connected-box blue">
                <span class="box-title">Claim Settlement</span>
                <span class="box-value">98%</span>
            </div>

            <div class="connected-box purple">
                <span class="box-title">Active Assistance</span>
                <span class="box-value">24x7 Support</span>
            </div>
        </div>

    </div>

    <script>
        function toggleDetails(type) {
            const num = document.getElementById('policy-num');
            const holder = document.getElementById('policy-holder');
            const sum = document.getElementById('sum-insured');
            const valid = document.getElementById('valid-till');

            if (type === 'benefits') {
                alert("Benefits:\n- Cashless Hospitalization globally\n- Pre/Post medical coverage\n- Zero paper diagnostics");
            } else if (type === 'coverage') {
                alert("Coverage Level:\n- Sum Insured: ₹5,00,000\n- Active Co-payment: 0%\n- Critical Illness support active");
            }
        }

        // Live 3D Gyroscope Smartphone Tilt on Mouse movement
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth / 2 - e.clientX) / 25;
            const y = (window.innerHeight / 2 - e.clientY) / 25;
            // Smoothly rotate smartphone frame
            document.querySelector('.smartphone-wrap').style.transform = `rotateY(${x}deg) rotateX(${-y}deg)`;
            // Slide backdrop in opposition for simulated camera perspective depth
            document.querySelector('.office-bg').style.transform = `scale(1.06) translate(${-x/3}px, ${-y/3}px)`;
        });
    </script>
</body>
</html>
