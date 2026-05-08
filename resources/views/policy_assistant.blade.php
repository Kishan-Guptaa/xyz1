<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Policy Assistant — PolicyVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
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
            top: 10%;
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
            margin-bottom: 50px;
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

        /* Assistant Grid Section */
        .assistant-grid {
            display: grid;
            grid-template-columns: 450px 1fr;
            gap: 40px;
            flex: 1;
            align-items: start;
        }

        @media (max-width: 900px) {
            .assistant-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Interactive Assistant Panel Left */
        .chat-panel {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 30px;
            height: 540px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        /* Precision Corners */
        .chat-panel::before, .chat-panel::after {
            content: '+';
            position: absolute;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            color: rgba(255,255,255,0.2);
        }

        .chat-panel::before { top: 8px; left: 10px; }
        .chat-panel::after { bottom: 8px; right: 10px; }

        .avatar-area {
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 15px rgba(255,255,255,0.15);
        }

        .avatar-info h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .avatar-info p {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 9px;
            color: var(--cyan-accent);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .chat-history {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-right: 5px;
            margin-bottom: 15px;
        }

        .chat-bubble {
            max-width: 85%;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
        }

        .chat-bubble.assistant {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-color);
            align-self: flex-start;
        }

        .chat-bubble.user {
            background: #ffffff;
            color: #000000;
            align-self: flex-end;
            font-weight: 500;
        }

        .chat-input-row {
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 12px 16px;
            color: #fff;
            font-size: 13px;
            outline: none;
            transition: border-color 0.3s;
        }

        .chat-input:focus {
            border-color: var(--border-hover);
        }

        .chat-send-btn {
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #000000;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .chat-send-btn:hover {
            background: transparent;
            color: #ffffff;
        }

        /* Policy Showcase Grid Right */
        .showcase-area {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .showcase-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .showcase-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .title-line {
            width: 30px;
            height: 1px;
            background: #fff;
        }

        .policy-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .policy-card {
            background: rgba(0, 0, 0, 0.95);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .policy-card::before {
            content: '+';
            position: absolute;
            top: 8px;
            left: 10px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            color: rgba(255,255,255,0.2);
            transition: color 0.3s;
        }

        .policy-card:hover {
            border-color: var(--border-hover);
            box-shadow: 0 15px 35px rgba(255,255,255,0.03);
            transform: translateY(-2px);
        }

        .policy-card:hover::before {
            color: #fff;
        }

        .policy-details h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .policy-details p {
            font-size: 12px;
            color: #888;
            margin-bottom: 15px;
            max-width: 420px;
            line-height: 1.5;
        }

        .benefit-badge-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .benefit-badge {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-color);
            padding: 4px 10px;
            border-radius: 3px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
        }

        .purchase-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .premium-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
        }

        .premium-text span {
            font-size: 10px;
            color: var(--text-secondary);
            font-weight: 400;
        }

        .buy-now-btn {
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #000000;
            padding: 8px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .buy-now-btn:hover {
            background: transparent;
            color: #ffffff;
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
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/policy-assistant') }}" class="active">Policy Assistant</a>
                <a href="{{ url('/vr-claim') }}">Collision Simulator</a>
                <a href="{{ url('/vr-house') }}">House Fire</a>
            </nav>
        </header>

        <!-- Assistant Main Grid -->
        <div class="assistant-grid">
            
            <!-- Left Panel: Interactive AI Assistant Conversation -->
            <div class="chat-panel">
                <div class="avatar-area">
                    <div class="avatar-circle">🤖</div>
                    <div class="avatar-info">
                        <h3>AI Policy Advisor</h3>
                        <p>// AGENT STATUS: ACTIVE</p>
                    </div>
                </div>

                <div class="chat-history" id="chat-history">
                    <div class="chat-bubble assistant">
                        Welcome! I am your AI Policy Advisor. I sell premium policies and tell you all about their distinct benefits. Select a policy on the right or ask me anything!
                    </div>
                </div>

                <div class="chat-input-row">
                    <input type="text" class="chat-input" id="chat-input" placeholder="Ask about health, life, or future plans..." onkeypress="handleEnter(event)">
                    <button class="chat-send-btn" onclick="sendQuery()">Ask</button>
                </div>
            </div>

            <!-- Right Panel: Policy Benefits & Interactive Purchase -->
            <div class="showcase-area">
                <div class="showcase-header">
                    <h2 class="showcase-title"><span class="title-line"></span> Available Policies &amp; Benefits</h2>
                </div>

                <div class="policy-grid">
                    
                    <!-- Policy 1: Life Protect -->
                    <div class="policy-card">
                        <div class="policy-details">
                            <h4>Life Protect Plan</h4>
                            <p>An elite safeguard policy providing complete security and financial backup for your loved ones with guaranteed zero waiting periods on accidental terms.</p>
                            <div class="benefit-badge-row">
                                <span class="benefit-badge">₹50,00,000 Cover</span>
                                <span class="benefit-badge">Maturity Benefit</span>
                                <span class="benefit-badge">Accident Backup</span>
                            </div>
                        </div>
                        <div class="purchase-col">
                            <span class="premium-text">₹12,499 <span>/ Year</span></span>
                            <button class="buy-now-btn" onclick="buyPolicy('Life Protect Plan')">Buy Now</button>
                        </div>
                    </div>

                    <!-- Policy 2: Health Care -->
                    <div class="policy-card">
                        <div class="policy-details">
                            <h4>Health Care Plan</h4>
                            <p>Global cashless medical coverage with pre and post hospitalization assistance. Supported by instant telematics check-in at verified clinics.</p>
                            <div class="benefit-badge-row">
                                <span class="benefit-badge">₹15,00,000 Cover</span>
                                <span class="benefit-badge">Cashless Global</span>
                                <span class="benefit-badge">Pre/Post Medical</span>
                            </div>
                        </div>
                        <div class="purchase-col">
                            <span class="premium-text">₹15,999 <span>/ Year</span></span>
                            <button class="buy-now-btn" onclick="buyPolicy('Health Care Plan')">Buy Now</button>
                        </div>
                    </div>

                    <!-- Policy 3: Future Secure -->
                    <div class="policy-card">
                        <div class="policy-details">
                            <h4>Future Secure Plan</h4>
                            <p>A hybrid savings and investment protection plan that compounds your capital safely while securing your retirement milestones.</p>
                            <div class="benefit-badge-row">
                                <span class="benefit-badge">₹30,00,000 Cover</span>
                                <span class="benefit-badge">8.5% Compounding</span>
                                <span class="benefit-badge">Retirement Shield</span>
                            </div>
                        </div>
                        <div class="purchase-col">
                            <span class="premium-text">₹18,499 <span>/ Year</span></span>
                            <button class="buy-now-btn" onclick="buyPolicy('Future Secure Plan')">Buy Now</button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        const chatResponses = {
            "health": "Our Health Care Plan offers cashless medical backup globally with zero diagnostic wait times for ₹15,999/Year.",
            "life": "Our Life Protect Plan secures your family financially with a ₹50,00,000 premium cover for ₹12,499/Year.",
            "future": "Our Future Secure Plan compounding model utilizes safe 8.5% investment terms for retirement starting at ₹18,499/Year.",
            "benefit": "Policies include key benefits such as instant cashless admissions, compound savings growth, and rapid 12s claim approvals.",
            "buy": "Simply click the 'Buy Now' button on any policy card on the right to initiate automated contract purchasing instantly!"
        };

        function sendQuery() {
            const input = document.getElementById('chat-input');
            const query = input.value.trim().toLowerCase();
            if (!query) return;

            appendMessage(input.value, 'user');
            input.value = '';

            setTimeout(() => {
                let response = "I am looking into that. Try asking about 'health', 'life', 'future', or 'benefits' to see full details.";
                for (let key in chatResponses) {
                    if (query.includes(key)) {
                        response = chatResponses[key];
                        break;
                    }
                }
                appendMessage(response, 'assistant');
            }, 600);
        }

        function appendMessage(text, sender) {
            const history = document.getElementById('chat-history');
            const bubble = document.createElement('div');
            bubble.className = `chat-bubble ${sender}`;
            bubble.innerText = text;
            history.appendChild(bubble);
            history.scrollTop = history.scrollHeight;
        }

        function handleEnter(e) {
            if (e.key === 'Enter') sendQuery();
        }

        function buyPolicy(name) {
            alert(`Purchase successfully initiated for: ${name}! Underwriting contract has been securely generated.`);
        }
    </script>
</body>
</html>
