<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5. 3D Policy Comparison Dashboard — PolicyVerse</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #00f0ff;
            --neon-purple: #00f0ff; /* strict neon cyan */
            --neon-green: #00f0ff; /* strict neon cyan */
            --dark-bg: #000000; /* pitch black */
            --glass-bg: rgba(5, 5, 10, 0.75);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background-image: radial-gradient(circle at 10% 10%, rgba(0, 240, 255, 0.08) 0%, transparent 45%);
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Top Header Navigation Overlay */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 12px 30px;
            backdrop-filter: blur(10px);
        }

        .header-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #fff;
            text-transform: uppercase;
        }

        .back-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--glass-border);
            color: #fff;
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            font-family: 'Space Grotesk', sans-serif;
            transition: all 0.3s;
        }

        .back-btn:hover {
            border-color: var(--neon-blue);
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.2);
        }

        /* Compare Insurance Plans Title */
        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* Three Column Comparison Card Grid */
        .compare-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        @media (max-width: 850px) {
            .compare-grid { grid-template-columns: 1fr; }
        }

        .compare-card {
            background: rgba(10, 10, 30, 0.55);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            gap: 15px;
            transition: all 0.3s;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }

        .compare-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 240, 255, 0.15);
        }

        /* Card Class colors matching image */
        .compare-card.life { border-color: rgba(0, 255, 102, 0.2); }
        .compare-card.health { border-color: rgba(0, 240, 255, 0.2); }
        .compare-card.future { border-color: rgba(157, 78, 221, 0.2); }

        .compare-card.life:hover { border-color: var(--neon-green); }
        .compare-card.health:hover { border-color: var(--neon-blue); }
        .compare-card.future:hover { border-color: var(--neon-purple); }

        .card-header-row {
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px dashed rgba(255,255,255,0.08);
            padding-bottom: 12px;
        }

        .card-icon {
            font-size: 22px;
        }

        .card-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
        }

        .specs-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 13px;
            margin: 10px 0;
        }

        .spec-line {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .spec-label {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
        }

        .spec-value {
            font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
        }

        .view-details-btn {
            border: 1px solid rgba(255,255,255,0.15);
            background: transparent;
            color: #fff;
            padding: 10px 0;
            width: 100%;
            border-radius: 8px;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            text-decoration: none;
        }

        /* Specific border/button glows based on card */
        .compare-card.life .view-details-btn:hover { background: rgba(0,255,102,0.08); border-color: var(--neon-green); color: var(--neon-green); }
        .compare-card.health .view-details-btn:hover { background: rgba(0,240,255,0.08); border-color: var(--neon-blue); color: var(--neon-blue); }
        .compare-card.future .view-details-btn:hover { background: rgba(157,78,221,0.08); border-color: var(--neon-purple); color: var(--neon-purple); }

        /* Bottom Section: Premium Comparison Bar Chart */
        .chart-section {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            backdrop-filter: blur(12px);
            display: flex;
            flex-direction: column;
            gap: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }

        .chart-headline {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
        }

        .chart-viewport {
            height: 150px;
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
            position: relative;
        }

        /* Y Axis Guide ticks */
        .chart-axis-lines {
            position: absolute;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none;
            font-size: 9px;
            color: rgba(255,255,255,0.3);
            padding-bottom: 10px;
        }

        .axis-line-row {
            border-bottom: 1px dashed rgba(255,255,255,0.05);
            width: 100%;
            display: flex;
            justify-content: space-between;
        }

        .chart-bar-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 120px;
            z-index: 5;
        }

        .chart-bar {
            width: 28px;
            border-radius: 4px 4px 0 0;
            transition: height 1s;
        }

        .chart-bar.teal {
            background: var(--neon-green);
            box-shadow: 0 0 15px rgba(0, 255, 102, 0.4);
            height: 70px;
        }

        .chart-bar.blue {
            background: var(--neon-blue);
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.4);
            height: 110px;
        }

        .chart-bar.purple {
            background: var(--neon-purple);
            box-shadow: 0 0 15px rgba(157, 78, 221, 0.4);
            height: 90px;
        }

        .chart-bar-lbl {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            margin-top: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-title">5. 3D Policy Comparison Dashboard</div>
            <a href="{{ url('/') }}" class="back-btn">← Portal Home</a>
        </div>

        <div>
            <h1 class="section-title">Compare Insurance Plans</h1>
        </div>

        <!-- 3 Column grid -->
        <div class="compare-grid">
            
            <!-- Column 1: Life -->
            <div class="compare-card life">
                <div class="card-header-row">
                    <span class="card-icon">🛡️</span>
                    <h3 class="card-title">Life Protect Plan</h3>
                </div>

                <div class="specs-list">
                    <div class="spec-line">
                        <span class="spec-label">Sum Insured</span>
                        <span class="spec-value" style="color:var(--neon-green)">₹ 50,00,000</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Premium / Year</span>
                        <span class="spec-value">₹ 12,999</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Coverage</span>
                        <span class="spec-value" style="color:rgba(255,255,255,0.8); font-size:12px;">Life Cover, Disability, Accident Benefit</span>
                    </div>
                </div>

                <a href="{{ url('/vr-office') }}" class="view-details-btn">View Details</a>
            </div>

            <!-- Column 2: Health -->
            <div class="compare-card health">
                <div class="card-header-row">
                    <span class="card-icon">🏥</span>
                    <h3 class="card-title">Health Care Plan</h3>
                </div>

                <div class="specs-list">
                    <div class="spec-line">
                        <span class="spec-label">Sum Insured</span>
                        <span class="spec-value" style="color:var(--neon-blue)">₹ 10,00,000</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Premium / Year</span>
                        <span class="spec-value">₹ 18,999</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Coverage</span>
                        <span class="spec-value" style="color:rgba(255,255,255,0.8); font-size:12px;">Hospitalization, Pre & Post Hospitalization</span>
                    </div>
                </div>

                <a href="{{ url('/vr-office') }}" class="view-details-btn">View Details</a>
            </div>

            <!-- Column 3: Future -->
            <div class="compare-card future">
                <div class="card-header-row">
                    <span class="card-icon">📈</span>
                    <h3 class="card-title">Future Secure Plan</h3>
                </div>

                <div class="specs-list">
                    <div class="spec-line">
                        <span class="spec-label">Sum Insured</span>
                        <span class="spec-value" style="color:var(--neon-purple)">₹ 20,00,000</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Premium / Year</span>
                        <span class="spec-value">₹ 15,499</span>
                    </div>
                    <div class="spec-line">
                        <span class="spec-label">Coverage</span>
                        <span class="spec-value" style="color:rgba(255,255,255,0.8); font-size:12px;">Investment + Life Cover, Maturity Benefit</span>
                    </div>
                </div>

                <a href="{{ url('/vr-office') }}" class="view-details-btn">View Details</a>
            </div>

        </div>

        <!-- Bottom Chart Section -->
        <div class="chart-section">
            <h4 class="chart-headline">Premium Comparison</h4>
            
            <div class="chart-viewport">
                <!-- Guide lines -->
                <div class="chart-axis-lines">
                    <div class="axis-line-row"><span>30K</span></div>
                    <div class="axis-line-row"><span>20K</span></div>
                    <div class="axis-line-row"><span>10K</span></div>
                </div>

                <!-- Bar 1 -->
                <div class="chart-bar-wrap">
                    <div class="chart-bar teal"></div>
                    <span class="chart-bar-lbl">Life Protect Plan</span>
                </div>

                <!-- Bar 2 -->
                <div class="chart-bar-wrap">
                    <div class="chart-bar blue"></div>
                    <span class="chart-bar-lbl">Health Care Plan</span>
                </div>

                <!-- Bar 3 -->
                <div class="chart-bar-wrap">
                    <div class="chart-bar purple"></div>
                    <span class="chart-bar-lbl">Future Secure Plan</span>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
