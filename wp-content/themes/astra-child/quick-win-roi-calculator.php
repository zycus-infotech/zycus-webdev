<?php
/*
Template Name: Quick Win ROI Calculator
Description: Custom page template for displaying the Quick Win ROI Calculator
*/
get_header(); // This includes the header.php file
?>

<head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1e293b;
        }

        .header {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            padding: 170px 20px 20px;
            color: white;
        }

        .header-content {
            max-width: 550px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            height: 36px;
        }

        .header h1 {
            font-size: 2.25rem;
            font-weight: 600;
            color:#fff;
        }

        .header-subtitle {
            font-size: 15px;
            
            margin-top: 2px;
            color:#fff;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.1rem;
            }
            .header-subtitle {
                display: none;
            }
        }

        .container {
            max-width: 1000px;
            margin: 32px auto 40px;
            padding: 0 20px;
        }

        .calculator-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: #f8fafc;
            padding: 24px 32px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h2 {
            font-size: 1.3rem;
            color: #003DA5;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .card-body {
            padding: 32px;
        }

        .intro-banner {
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .intro-banner .icon {
            font-size: 1.5rem;
        }

        .intro-banner .text {
            font-size: 0.95rem;
            color: #0369a1;
        }

        .intro-banner strong {
            color: #0c4a6e;
        }

        .quick-win-section {
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .quick-win-section:hover {
            border-color: #0095C8;
            box-shadow: 0 4px 12px rgba(0, 149, 200, 0.1);
            color:#fff;
        }

        .quick-win-header {
            background: #f8fafc;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .quick-win-number {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .quick-win-title-group {
            flex: 1;
        }

        .quick-win-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .quick-win-subtitle {
            font-size: 0.85rem;
            color: #64748b;
        }

        .quick-win-timeline {
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .quick-win-body {
            padding: 20px 24px;
            display: grid;
            grid-template-columns: 1fr 160px;
            gap: 20px;
            align-items: center;
        }

        @media (max-width: 600px) {
            .quick-win-body {
                grid-template-columns: 1fr;
            }
        }

        .input-wrapper {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-wrapper label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #475569;
        }

        .input-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .currency-input {
            position: relative;
            flex: 1;
        }

        .currency-input::before {
            content: '$';
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.95rem;
        }

        .currency-input input {
            width: 100%;
            padding: 12px 14px 12px 28px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .currency-input input:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        .currency-input input::placeholder {
            color: #cbd5e1;
        }

        .days-select {
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'DM Sans', sans-serif;
            background: white;
            color: #1e293b;
            cursor: pointer;
            min-width: 110px;
        }

        .days-select:focus {
            outline: none;
            border-color: #0095C8;
        }

        .result-display {
            text-align: right;
        }

        .result-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #003DA5;
        }

        .result-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        .result-label.working-capital {
            color: #0369a1;
        }

        .savings-rate {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 8px;
        }

        /* Results Section */
        .results-section {
            margin-top: 32px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
            pointer-events: none;
            display:none;
        }

        .results-section.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
            display:block;
        }

        .results-hero {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            border-radius: 16px;
            padding: 32px;
            color: white;
            text-align: center;
            margin-bottom: 24px;
        }

        .results-hero-label {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .results-hero-value {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .results-hero-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 700px) {
            .results-grid {
                grid-template-columns: 1fr;
            }
        }

        .result-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .result-card-label {
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .result-card-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #003DA5;
        }

        .result-card-note {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* CFO Summary */
        .cfo-summary {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 24px;
        }

        .cfo-summary-header {
            background: #f8fafc;
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .cfo-summary-header h3 {
            font-size: 1rem;
            color: #003DA5;
            margin: 0;
        }

        .cfo-summary-body {
            padding: 24px;
        }

        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
        }

        .breakdown-table th,
        .breakdown-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .breakdown-table th {
            background: #f8fafc;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .breakdown-table td {
            font-size: 0.95rem;
        }

        .breakdown-table td:first-child {
            color: #1e293b;
            font-weight: 500;
        }

        .breakdown-table td:last-child {
            color: #003DA5;
            font-weight: 600;
            text-align: right;
        }

        .breakdown-table tr:last-child td {
            border-bottom: none;
        }

        .breakdown-table .total-row td {
            background: #f0f7ff;
            font-weight: 700;
            border-top: 2px solid #003DA5;
        }

        .talking-points {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-top: 24px;
        }

        @media (max-width: 600px) {
            .talking-points {
                grid-template-columns: 1fr;
            }
        }

        .talking-point {
            background: #f8fafc;
            border-radius: 10px;
            padding: 16px;
        }

        .talking-point-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .talking-point-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .talking-point-note {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 24px;
            margin-top: 24px;
            text-align: center;
        }

        .cta-section h4 {
            color: #0c4a6e;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .cta-section p {
            color: #0369a1;
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.3);
            color:#fff;
        }

        .disclaimer {
            margin-top: 20px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 8px;
            font-size: 0.8rem;
            color: #64748b;
            line-height: 1.5;
        }

        .disclaimer strong {
            color: #475569;
        }

        .calculate-btn {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: block;
            width: 100%;
            margin-top: 24px;
        }

        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.3);
            color:#fff;
        }

        .footer {
            text-align: center;
            padding: 24px;
            color: #64748b;
            font-size: 0.85rem;
        }

        .footer a {
            color: #003DA5;
            text-decoration: none;
        }

        /* Gate Overlay Styles */
        .gate-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 20, 50, 0.85);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .gate-overlay.visible {
            opacity: 1;
            visibility: visible;
        }

        .gate-modal {
            background: white;
            border-radius: 16px;
            max-width: 520px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .gate-overlay.visible .gate-modal {
            transform: translateY(0);
        }

        .gate-header {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            padding: 24px;
            text-align: center;
        }

        .gate-logo {
            height: 40px;
        }

        .gate-body {
            padding: 32px;
        }

        .gate-body h2 {
            font-size: 1.5rem;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .gate-body > p {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .gate-benefits {
            background: #f8fafc;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .gate-benefit {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            font-size: 0.9rem;
            color: #334155;
        }

        .benefit-icon {
            font-size: 1.1rem;
        }

        .gate-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 500px) {
            .gate-form-row {
                grid-template-columns: 1fr;
            }
        }

        .gate-input-group {
            margin-bottom: 16px;
        }

        .gate-input-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .gate-input-group input,
        .gate-input-group select {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-input-group input:focus,
        .gate-input-group select:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        .gate-input-group input::placeholder {
            color: #94a3b8;
        }

        .gate-submit {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }

        .gate-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.3);
            color:#fff;
        }

        .gate-privacy {
            font-size: 0.75rem;
            color: #94a3b8;
            text-align: center;
            margin-top: 16px;
            line-height: 1.4;
        }

        .gate-privacy a {
            color: #0095C8;
            text-decoration: none;
        }

        /* Gravity Forms Styling in Modal */
        .gate-body .gform_wrapper {
            margin: 0 !important;
        }

        .gate-body .gform_body {
            padding: 0 !important;
        }

        .gate-body .gfield {
            margin-bottom: 16px !important;
            padding: 0 !important;
        }

        .gate-body .gfield_label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .gate-body .ginput_container input[type="text"],
        .gate-body .ginput_container input[type="email"],
        .gate-body .ginput_container input[type="tel"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-body .ginput_container input:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        .gate-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%) !important;
            color: #fff !important;
            border: none !important;
            padding: 14px 24px !important;
            border-radius: 10px !important;
            font-size: 1rem !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.2s !important;
            margin-top: 8px !important;
        }

        .gate-body .gform_button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.3) !important;
            color: #fff !important;
        }

        .gate-body .gform_footer {
            padding: 0 !important;
            margin: 0 !important;
        }

        .gate-body .validation_error {
            display: none !important;
        }
    </style>
    <header class="header">
        <div class="header-content">
            <div>
                <h1>Quick Win ROI Calculator</h1>
                <div class="header-subtitle">Companion tool for "The Quick Win Playbook"</div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="calculator-card">
            <div class="card-header">
                <h2>Calculate Your 90-Day Procurement Savings</h2>
                <p>Enter your spend data below to see potential savings from each quick win strategy</p>
            </div>

            <div class="card-body">
                <div class="intro-banner">
                    <span class="icon">💡</span>
                    <div class="text">
                        <strong>Mid-market procurement teams typically find $100K-500K in value</strong> across these five quick wins, achievable in 90 days with existing resources.
                    </div>
                </div>

                <!-- Quick Win 1: Contract Renewal Blitz -->
                <div class="quick-win-section">
                    <div class="quick-win-header">
                        <div class="quick-win-number">1</div>
                        <div class="quick-win-title-group">
                            <div class="quick-win-title">Contract Renewal Blitz</div>
                            <div class="quick-win-subtitle">Renegotiate expiring contracts with market data</div>
                        </div>
                        <div class="quick-win-timeline">30-45 days</div>
                    </div>
                    <div class="quick-win-body">
                        <div class="input-wrapper">
                            <label>Value of contracts expiring in next 90 days</label>
                            <div class="input-row">
                                <div class="currency-input">
                                    <input type="text" id="contractSpend" placeholder="500,000" oninput="formatInput(this); calculate()">
                                </div>
                            </div>
                            <div class="savings-rate">Typical savings: 5-15% (using 10%)</div>
                        </div>
                        <div class="result-display">
                            <div class="result-value" id="contractResult">$0</div>
                            <div class="result-label">Annual Savings</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Win 2: Duplicate Vendor Hunt -->
                <div class="quick-win-section">
                    <div class="quick-win-header">
                        <div class="quick-win-number">2</div>
                        <div class="quick-win-title-group">
                            <div class="quick-win-title">Duplicate Vendor Hunt</div>
                            <div class="quick-win-subtitle">Consolidate fragmented supplier base for volume leverage</div>
                        </div>
                        <div class="quick-win-timeline">45-60 days</div>
                    </div>
                    <div class="quick-win-body">
                        <div class="input-wrapper">
                            <label>Spend eligible for vendor consolidation</label>
                            <div class="input-row">
                                <div class="currency-input">
                                    <input type="text" id="vendorSpend" placeholder="1,000,000" oninput="formatInput(this); calculate()">
                                </div>
                            </div>
                            <div class="savings-rate">Typical savings: 3-8% (using 5%)</div>
                        </div>
                        <div class="result-display">
                            <div class="result-value" id="vendorResult">$0</div>
                            <div class="result-label">Annual Savings</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Win 3: Payment Term Optimization -->
                <div class="quick-win-section">
                    <div class="quick-win-header">
                        <div class="quick-win-number">3</div>
                        <div class="quick-win-title-group">
                            <div class="quick-win-title">Payment Term Optimization</div>
                            <div class="quick-win-subtitle">Extend payment terms to free working capital</div>
                        </div>
                        <div class="quick-win-timeline">60-90 days</div>
                    </div>
                    <div class="quick-win-body">
                        <div class="input-wrapper">
                            <label>Annual spend eligible for term extension</label>
                            <div class="input-row">
                                <div class="currency-input">
                                    <input type="text" id="paymentSpend" placeholder="5,000,000" oninput="formatInput(this); calculate()">
                                </div>
                                <select class="days-select" id="daysExtend" onchange="calculate()">
                                    <option value="15">+15 days</option>
                                    <option value="30" selected>+30 days</option>
                                    <option value="45">+45 days</option>
                                    <option value="60">+60 days</option>
                                </select>
                            </div>
                            <div class="savings-rate">Formula: (Spend / 365) × Days Extended</div>
                        </div>
                        <div class="result-display">
                            <div class="result-value" id="paymentResult">$0</div>
                            <div class="result-label working-capital">Working Capital</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Win 4: Tail Spend Triage -->
                <div class="quick-win-section">
                    <div class="quick-win-header">
                        <div class="quick-win-number">4</div>
                        <div class="quick-win-title-group">
                            <div class="quick-win-title">Tail Spend Triage</div>
                            <div class="quick-win-subtitle">Consolidate high-fragmentation categories</div>
                        </div>
                        <div class="quick-win-timeline">60-90 days</div>
                    </div>
                    <div class="quick-win-body">
                        <div class="input-wrapper">
                            <label>Tail spend (bottom 20% of spend)</label>
                            <div class="input-row">
                                <div class="currency-input">
                                    <input type="text" id="tailSpend" placeholder="2,000,000" oninput="formatInput(this); calculate()">
                                </div>
                            </div>
                            <div class="savings-rate">Typical savings: 5-10% (using 7%)</div>
                        </div>
                        <div class="result-display">
                            <div class="result-value" id="tailResult">$0</div>
                            <div class="result-label">Annual Savings</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Win 5: e-Auction -->
                <div class="quick-win-section">
                    <div class="quick-win-header">
                        <div class="quick-win-number">5</div>
                        <div class="quick-win-title-group">
                            <div class="quick-win-title">Quick-Hit e-Auction</div>
                            <div class="quick-win-subtitle">Competitive bidding for commodity categories</div>
                        </div>
                        <div class="quick-win-timeline">30-45 days</div>
                    </div>
                    <div class="quick-win-body">
                        <div class="input-wrapper">
                            <label>Spend eligible for e-auction (commodities)</label>
                            <div class="input-row">
                                <div class="currency-input">
                                    <input type="text" id="auctionSpend" placeholder="300,000" oninput="formatInput(this); calculate()">
                                </div>
                            </div>
                            <div class="savings-rate">Typical savings: 18-20% (using 18%)</div>
                        </div>
                        <div class="result-display">
                            <div class="result-value" id="auctionResult">$0</div>
                            <div class="result-label">Annual Savings</div>
                        </div>
                    </div>
                </div>

                <button class="calculate-btn" onclick="showResults()">Calculate Total 90-Day Value →</button>
            </div>
        </div>

        <!-- Results Section -->
        <div class="results-section" id="resultsSection">
            <div class="results-hero">
                <div class="results-hero-label">Total 90-Day Value Opportunity</div>
                <div class="results-hero-value" id="totalValue">$0</div>
                <div class="results-hero-subtitle">Achievable with existing team and minimal investment</div>
            </div>

            <div class="results-grid">
                <div class="result-card">
                    <div class="result-card-label">Hard Savings</div>
                    <div class="result-card-value" id="hardSavings">$0</div>
                    <div class="result-card-note">Annual recurring</div>
                </div>
                <div class="result-card">
                    <div class="result-card-label">Working Capital</div>
                    <div class="result-card-value" id="workingCapital">$0</div>
                    <div class="result-card-note">One-time benefit</div>
                </div>
                <div class="result-card">
                    <div class="result-card-label">Investment Required</div>
                    <div class="result-card-value">Minimal</div>
                    <div class="result-card-note">Existing resources</div>
                </div>
            </div>

            <div class="cfo-summary">
                <div class="cfo-summary-header">
                    <h3>CFO Summary: Savings Breakdown</h3>
                </div>
                <div class="cfo-summary-body">
                    <table class="breakdown-table">
                        <thead>
                            <tr>
                                <th>Quick Win</th>
                                <th style="text-align: right;">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Contract Renewal Blitz</td>
                                <td id="breakdownContract">$0</td>
                            </tr>
                            <tr>
                                <td>Duplicate Vendor Hunt</td>
                                <td id="breakdownVendor">$0</td>
                            </tr>
                            <tr>
                                <td>Payment Term Optimization</td>
                                <td id="breakdownPayment">$0</td>
                            </tr>
                            <tr>
                                <td>Tail Spend Triage</td>
                                <td id="breakdownTail">$0</td>
                            </tr>
                            <tr>
                                <td>Quick-Hit e-Auction</td>
                                <td id="breakdownAuction">$0</td>
                            </tr>
                            <tr class="total-row">
                                <td>Total 90-Day Value</td>
                                <td id="breakdownTotal">$0</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="talking-points">
                        <div class="talking-point">
                            <div class="talking-point-label">EBITDA Impact</div>
                            <div class="talking-point-value" id="ebitdaImpact">$0</div>
                            <div class="talking-point-note">Direct P&L improvement from hard savings</div>
                        </div>
                        <div class="talking-point">
                            <div class="talking-point-label">Cash Flow Benefit</div>
                            <div class="talking-point-value" id="cashFlowBenefit">$0</div>
                            <div class="talking-point-note">One-time working capital release</div>
                        </div>
                        <div class="talking-point">
                            <div class="talking-point-label">Implementation Timeline</div>
                            <div class="talking-point-value">90 Days</div>
                            <div class="talking-point-note">All wins achievable with existing team</div>
                        </div>
                        <div class="talking-point">
                            <div class="talking-point-label">Investment Required</div>
                            <div class="talking-point-value">Minimal</div>
                            <div class="talking-point-note">No new technology or headcount needed</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-section">
                <h4>Ready to Scale Your Impact?</h4>
                <p>See how Zycus helps mid-market procurement teams deliver results faster with modular solutions that pay for themselves in the first quarter.</p>
                <a href="https://www.zycus.com/mid-market" class="cta-button" style="margin-top:20px;">Request a Demo →</a>
            </div>

            <div class="disclaimer">
                <strong>Note:</strong> Savings estimates based on industry benchmarks. Hard savings (contract renewals, vendor consolidation, tail spend, e-auctions) represent annual recurring value. Working capital represents one-time cash flow benefit from payment term extensions. Actual results may vary based on organization-specific factors.
            </div>
        </div>
    </div>

    

    <!-- Lead Capture Gate -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-header">
                <h2 style="color:#fff;">Your Results Are Ready!</h2>
            </div>
            <div class="gate-body">
                
                <p>Enter your details below to unlock your personalized 90-day savings report with CFO-ready summary.</p>
                
                <div class="gate-benefits">
                    <div class="gate-benefit">
                        <span class="benefit-icon">📊</span>
                        <span>Your personalized savings breakdown</span>
                    </div>
                    <div class="gate-benefit">
                        <span class="benefit-icon">💰</span>
                        <span>CFO-ready talking points</span>
                    </div>
                    <div class="gate-benefit">
                        <span class="benefit-icon">📧</span>
                        <span>Option to email results to yourself</span>
                    </div>
                </div>

                <?php echo do_shortcode('[gravityform id="307" title="false" description="false" ajax="true"]'); ?>
                
                <form class="gate-form" onsubmit="submitGateForm(event)" style="display:none;">
                    <div class="gate-input-group">
                        <label>Name *</label>
                        <input type="text" id="gateName" required placeholder="John Smith">
                    </div>
                    <div class="gate-input-group">
                        <label>Work Email *</label>
                        <input type="email" id="gateEmail" required placeholder="john@company.com">
                    </div>
                    <div class="gate-input-group">
                        <label>Job Title *</label>
                        <input type="text" id="gateTitle" required placeholder="CPO / Procurement Director">
                    </div>
                    <button type="submit" class="gate-submit">See My Results →</button>
                    <p class="gate-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://www.zycus.com/privacy" target="_blank">Privacy Policy</a></p>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Conditional Gating Logic
        // Bypass gate if: ?source=ebook, ?utm_source=ebook, or ?bypass=true
        // Also bypass if already submitted (stored in sessionStorage)
        
        function checkGateBypass() {
            const params = new URLSearchParams(window.location.search);
            
            // Check URL parameters for bypass conditions
            const source = params.get('source');
            const utmSource = params.get('utm_source');
            const bypass = params.get('bypass');
            
            // Bypass conditions
            if (source === 'ebook' || source === 'playbook') return true;
            if (utmSource === 'ebook' || utmSource === 'playbook') return true;
            if (bypass === 'true') return true;
            
            // Check if already submitted this session
            if (sessionStorage.getItem('zycus_calculator_access')) return true;
            
            return false;
        }

        function showGate() {
            document.getElementById('gateOverlay').classList.add('visible');
        }

        function hideGate() {
            document.getElementById('gateOverlay').classList.remove('visible');
        }

        function submitGateForm(e) {
            e.preventDefault();
            // This function is no longer needed as Gravity Forms handles submission
            // Keeping it here only to prevent errors if accidentally called
        }

        // Store calculated results to show after gate
        let pendingResults = null;

        function revealResults() {
            if (!pendingResults) return;
            
            const { results, hardSavings, workingCapital, totalValue } = pendingResults;

            document.getElementById('totalValue').textContent = formatCurrency(totalValue);
            document.getElementById('hardSavings').textContent = formatCurrency(hardSavings);
            document.getElementById('workingCapital').textContent = formatCurrency(workingCapital);

            document.getElementById('breakdownContract').textContent = formatCurrency(results.contractSavings);
            document.getElementById('breakdownVendor').textContent = formatCurrency(results.vendorSavings);
            document.getElementById('breakdownPayment').textContent = formatCurrency(results.paymentSavings);
            document.getElementById('breakdownTail').textContent = formatCurrency(results.tailSavings);
            document.getElementById('breakdownAuction').textContent = formatCurrency(results.auctionSavings);
            document.getElementById('breakdownTotal').textContent = formatCurrency(totalValue);

            document.getElementById('ebitdaImpact').textContent = formatCurrency(hardSavings);
            document.getElementById('cashFlowBenefit').textContent = formatCurrency(workingCapital);

            document.getElementById('resultsSection').classList.add('visible');
            document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function formatInput(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) {
                value = parseInt(value).toLocaleString();
            }
            input.value = value;
        }

        function parseValue(id) {
            const value = document.getElementById(id).value.replace(/[^0-9]/g, '');
            return parseInt(value) || 0;
        }

        function formatCurrency(value) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(1) + 'M';
            } else if (value >= 1000) {
                return '$' + Math.round(value).toLocaleString();
            }
            return '$' + Math.round(value);
        }

        function calculate() {
            const contractSpend = parseValue('contractSpend');
            const vendorSpend = parseValue('vendorSpend');
            const paymentSpend = parseValue('paymentSpend');
            const daysExtend = parseInt(document.getElementById('daysExtend').value);
            const tailSpend = parseValue('tailSpend');
            const auctionSpend = parseValue('auctionSpend');

            const contractSavings = contractSpend * 0.10;
            const vendorSavings = vendorSpend * 0.05;
            const paymentSavings = (paymentSpend / 365) * daysExtend;
            const tailSavings = tailSpend * 0.07;
            const auctionSavings = auctionSpend * 0.18;

            document.getElementById('contractResult').textContent = formatCurrency(contractSavings);
            document.getElementById('vendorResult').textContent = formatCurrency(vendorSavings);
            document.getElementById('paymentResult').textContent = formatCurrency(paymentSavings);
            document.getElementById('tailResult').textContent = formatCurrency(tailSavings);
            document.getElementById('auctionResult').textContent = formatCurrency(auctionSavings);

            return {
                contractSavings,
                vendorSavings,
                paymentSavings,
                tailSavings,
                auctionSavings
            };
        }

        function showResults() {
            const results = calculate();
            
            const hardSavings = results.contractSavings + results.vendorSavings + results.tailSavings + results.auctionSavings;
            const workingCapital = results.paymentSavings;
            const totalValue = hardSavings + workingCapital;

            // Store results for after gate submission
            pendingResults = { results, hardSavings, workingCapital, totalValue };

            // Check if we should gate
            if (!checkGateBypass()) {
                showGate();
                return;
            }

            // No gate needed - show results directly
            revealResults();
        }
    </script>

    <script>
    jQuery(document).on('gform_confirmation_loaded', function(e, formId){
        if (formId == 307) {
            console.log("GF 307 confirmation callback fired!");
            
            // Store in sessionStorage to prevent re-gating
            sessionStorage.setItem('zycus_calculator_access', 'true');
            
            // Hide gate and show results
            hideGate();
            revealResults();
        }
    });
    </script>


<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>