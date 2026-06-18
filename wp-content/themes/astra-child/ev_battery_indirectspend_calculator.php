<?php
/*
Template Name: EV Indirect Spend
Description: Custom page template for EV Indirect Spend Calculator
*/
get_header(); // This includes the header.php file
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indirect Spend Savings Calculator | EV Battery Manufacturing | Zycus</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d4f3c 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 100px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #0035af 0%, #2575fc 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .header-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.85em;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .header h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
            font-weight: 700;
             color: white;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.95;
            line-height: 1.6;
        }

        .content {
            padding: 40px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
        }

        .step.active {
            color: #1e3a5f;
        }

        .step.completed {
            color: #22c55e;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.95em;
        }

        .step.active .step-number {
            background: #1e3a5f;
            color: white;
        }

        .step.completed .step-number {
            background: #22c55e;
            color: white;
        }

        .step-line {
            width: 60px;
            height: 3px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 17px;
        }

        .step-line.active {
            background: #22c55e;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        .section-title {
            font-size: 1.4em;
            color: #1e3a5f;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 10px;
            font-size: 1em;
        }

        .form-group .hint {
            font-size: 0.85em;
            color: #64748b;
            margin-top: 5px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.2s ease;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .slider-container {
            margin-top: 10px;
        }

        .slider-container input[type="range"] {
            width: 100%;
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            outline: none;
            -webkit-appearance: none;
        }

        .slider-container input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #22c55e;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .slider-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 0.85em;
            color: #64748b;
        }

        .slider-value {
            text-align: center;
            font-size: 2em;
            font-weight: 700;
            color: #22c55e;
            margin: 15px 0;
        }

        .facility-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .facility-btn {
            flex: 1;
            min-width: 60px;
            padding: 14px 20px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .facility-btn:hover {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        .facility-btn.selected {
            border-color: #22c55e;
            background: #22c55e;
            color: white;
        }

        .maturity-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .maturity-option {
            display: flex;
            align-items: flex-start;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .maturity-option:hover {
            border-color: #22c55e;
            background: #f0fdf4;
        }

        .maturity-option.selected {
            border-color: #22c55e;
            background: #dcfce7;
        }

        .maturity-option input {
            margin-right: 15px;
            margin-top: 3px;
            width: 20px;
            height: 20px;
            accent-color: #22c55e;
        }

        .maturity-option .option-content h4 {
            color: #1e3a5f;
            margin-bottom: 4px;
        }

        .maturity-option .option-content p {
            color: #64748b;
            font-size: 0.9em;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        @media (max-width: 600px) {
            .category-grid {
                grid-template-columns: 1fr;
            }
        }

        .category-card {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
        }

        .category-card h4 {
            color: #1e3a5f;
            margin-bottom: 5px;
            font-size: 1em;
        }

        .category-card .benchmark {
            font-size: 0.85em;
            color: #22c55e;
            margin-bottom: 12px;
        }

        .category-card input {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
        }

        .category-card .input-wrapper {
            position: relative;
        }

        .category-card .input-wrapper::before {
            content: '$';
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .category-card .input-wrapper::after {
            content: 'M';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .category-card input {
            padding-left: 28px;
            padding-right: 28px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        .btn {
            flex: 1;
            padding: 16px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0035af 0%, #2575fc 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background:#2575fc;
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.5);
            color: white;
        }

        /* Results Section */
        #results {
            display: none;
        }

        #results.active {
            display: block;
        }

        .results-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        @media (max-width: 700px) {
            .results-summary {
                grid-template-columns: 1fr;
            }
        }

        .summary-card {
            text-align: center;
            padding: 25px 20px;
            border-radius: 12px;
            color: white;
        }

        .summary-card.green {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        }

        .summary-card.blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .summary-card.purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .summary-card .label {
            font-size: 0.9em;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .summary-card .value {
            font-size: 2.2em;
            font-weight: 800;
           line-height: 1em;
        }

        .category-results {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .category-results h3 {
            color: #1e3a5f;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        .category-row {
            display: flex;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #e2e8f0;
        }

        .category-row .name {
            flex: 1;
            font-weight: 600;
            color: #334155;
        }

        .category-row .spend {
            width: 120px;
            text-align: right;
            color: #64748b;
            font-size: 0.9em;
        }

        .category-row .savings {
            width: 150px;
            text-align: right;
            font-weight: 700;
            color: #22c55e;
        }

        .category-row .bar-container {
            width: 120px;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-left: 15px;
            overflow: hidden;
        }

        .category-row .bar {
            height: 100%;
            background: #22c55e;
            border-radius: 4px;
        }

        .investment-table {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .investment-table h3 {
            color: #1e3a5f;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        .investment-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .investment-table td {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .investment-table td:last-child {
            text-align: right;
            font-weight: 600;
        }

        .investment-table tr:last-child td {
            border-bottom: none;
            color: #22c55e;
            font-size: 1.1em;
            font-weight: 700;
            padding-top: 15px;
        }

        .profile-summary {
            background: #1e3a5f;
            color: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .profile-summary h3 {
            margin-bottom: 15px;
            font-size: 1.1em;
            opacity: 0.9;
        }

        .profile-summary ul {
            list-style: none;
        }

        .profile-summary li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-summary .check {
            color: #22c55e;
        }

        .cta-box {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            border-radius: 12px;
            padding: 35px;
            text-align: center;
        }

        .cta-box h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .cta-box p {
            opacity: 0.95;
            margin-bottom: 20px;
        }

        .cta-box .cta-btn {
            display: inline-block;
            background: white;
            color: #16a34a;
            padding: 14px 35px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cta-box .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .restart-btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: #e2e8f0;
            color: #475569;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.2s ease;
        }

        .restart-btn:hover {
            background: #cbd5e1;
        }

        .footer {
            background: #f1f5f9;
            padding: 20px;
            text-align: center;
            font-size: 0.85em;
            color: #64748b;
        }

        .footer a {
            color: #22c55e;
            text-decoration: none;
        }

        /* Lead Gate Modal Styles */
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
            background: linear-gradient(135deg, #0035af 0%, #2575fc 100%);
            padding: 24px;
            text-align: center;
            position: relative;
        }

        .gate-logo {
            height: 40px;
        }

        .gate-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,.2);
            border: 0;
            color: #fff;
            font-size: 24px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
        }

        .gate-close:hover {
            background: rgba(255,255,255,.3);
            transform: scale(1.1);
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

        .gate-input-group input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s;
        }

        .gate-input-group input:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .gate-input-group input::placeholder {
            color: #94a3b8;
        }

        .gate-submit {
            width: 100%;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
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
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.3);
        }

        .gate-privacy {
            font-size: 0.75rem;
            color: #94a3b8;
            text-align: center;
            margin-top: 16px;
            line-height: 1.4;
        }

        .gate-privacy a {
            color: #22c55e;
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
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s;
        }

        .gate-body .ginput_container input:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .gate-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #0035af 0%, #2575fc 100%) !important;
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
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.3) !important;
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
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-badge">EV BATTERY & COMPONENT MANUFACTURING</div>
            <h1>Indirect Spend Savings Calculator</h1>
            <p>Quantify your optimization opportunity in MRO, Facilities, IT, Services & Logistics</p>
        </div>

        <div class="content">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step active" id="step1-indicator">
                    <div class="step-number">1</div>
                    <span>Company Profile</span>
                </div>
                <div class="step-line" id="line1"></div>
                <div class="step" id="step2-indicator">
                    <div class="step-number">2</div>
                    <span>Spend Details</span>
                </div>
                <div class="step-line" id="line2"></div>
                <div class="step" id="step3-indicator">
                    <div class="step-number">3</div>
                    <span>Results</span>
                </div>
            </div>

            <!-- Step 1: Company Profile -->
            <div class="section active" id="step1">
                <h2 class="section-title">Company Profile</h2>

                <div class="form-group">
                    <label>Company Name</label>
                    <input type="text" id="companyName" placeholder="Your Company Name">
                </div>

                <div class="form-group">
                    <label>Annual Revenue (USD)</label>
                    <div class="slider-container">
                        <input type="range" id="revenue" min="100" max="2000" step="50" value="500">
                        <div class="slider-labels">
                            <span>$100M</span>
                            <span>$2B</span>
                        </div>
                    </div>
                    <div class="slider-value" id="revenueDisplay">$500M</div>
                </div>

                <div class="form-group">
                    <label>Number of Manufacturing Facilities</label>
                    <div class="facility-buttons">
                        <button class="facility-btn" data-value="1">1</button>
                        <button class="facility-btn selected" data-value="2">2</button>
                        <button class="facility-btn" data-value="3">3</button>
                        <button class="facility-btn" data-value="4">4</button>
                        <button class="facility-btn" data-value="5">5+</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Current Procurement Maturity</label>
                    <div class="maturity-options">
                        <label class="maturity-option selected">
                            <input type="radio" name="maturity" value="basic" checked>
                            <div class="option-content">
                                <h4>Basic / Reactive</h4>
                                <p>Spreadsheets, email-based approvals, limited spend visibility</p>
                            </div>
                        </label>
                        <label class="maturity-option">
                            <input type="radio" name="maturity" value="developing">
                            <div class="option-content">
                                <h4>Developing</h4>
                                <p>Some systems in place, defined processes for major categories</p>
                            </div>
                        </label>
                        <label class="maturity-option">
                            <input type="radio" name="maturity" value="established">
                            <div class="option-content">
                                <h4>Established</h4>
                                <p>Integrated systems, strategic sourcing for key categories</p>
                            </div>
                        </label>
                        <label class="maturity-option">
                            <input type="radio" name="maturity" value="advanced">
                            <div class="option-content">
                                <h4>Advanced / Optimized</h4>
                                <p>Full automation, predictive analytics, continuous optimization</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="btn-group">
                    <button class="btn btn-primary" onclick="goToStep(2)">Continue to Spend Details →</button>
                </div>
            </div>

            <!-- Step 2: Spend Details -->
            <div class="section" id="step2">
                <h2 class="section-title">Indirect Spend by Category</h2>
                <p style="color: #64748b; margin-bottom: 25px;">Enter your actual spend or leave blank to use industry benchmarks for EV battery manufacturing.</p>

                <div class="category-grid">
                    <div class="category-card">
                        <h4>MRO & Spare Parts</h4>
                        <div class="benchmark">Benchmark: <span id="mroBenchmark">$40M</span> (8% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="mroSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>

                    <div class="category-card">
                        <h4>Facilities & Utilities</h4>
                        <div class="benchmark">Benchmark: <span id="facilitiesBenchmark">$30M</span> (6% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="facilitiesSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>

                    <div class="category-card">
                        <h4>IT & Software</h4>
                        <div class="benchmark">Benchmark: <span id="itBenchmark">$20M</span> (4% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="itSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>

                    <div class="category-card">
                        <h4>Professional Services</h4>
                        <div class="benchmark">Benchmark: <span id="servicesBenchmark">$25M</span> (5% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="servicesSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>

                    <div class="category-card">
                        <h4>Logistics & Freight</h4>
                        <div class="benchmark">Benchmark: <span id="logisticsBenchmark">$50M</span> (10% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="logisticsSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>

                    <div class="category-card">
                        <h4>Equipment Maintenance</h4>
                        <div class="benchmark">Benchmark: <span id="equipmentBenchmark">$35M</span> (7% of revenue)</div>
                        <div class="input-wrapper">
                            <input type="number" id="equipmentSpend" placeholder="Leave blank for benchmark">
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button class="btn btn-secondary" onclick="goToStep(1)">← Back</button>
                    <button class="btn btn-primary" onclick="calculateSavings()">Calculate Savings →</button>
                </div>
            </div>

            <!-- Step 3: Results -->
            <div class="section" id="step3">
                <h2 class="section-title">Your Savings Opportunity</h2>

                <div class="results-summary">
                    <div class="summary-card green">
                        <div class="label">Annual Savings Potential</div>
                        <div class="value" id="annualSavings">$24-48M</div>
                    </div>
                    <div class="summary-card blue">
                        <div class="label">3-Year ROI</div>
                        <div class="value" id="threeYearROI">380%</div>
                    </div>
                    <div class="summary-card purple">
                        <div class="label">Payback Period</div>
                        <div class="value" id="paybackPeriod">4.2 mo</div>
                    </div>
                </div>

                <div class="category-results">
                    <h3>Savings by Category</h3>
                    <div id="categoryResults">
                        <!-- Dynamically populated -->
                    </div>
                </div>

                <div class="investment-table">
                    <h3>Investment Summary</h3>
                    <table>
                        <tr>
                            <td>Total Indirect Spend Analyzed</td>
                            <td id="totalSpend">$200M</td>
                        </tr>
                        <tr>
                            <td>Estimated Implementation Cost</td>
                            <td id="implCost">$2.5M</td>
                        </tr>
                        <tr>
                            <td>Annual Operating Cost</td>
                            <td id="opCost">$0.8M</td>
                        </tr>
                        <tr>
                            <td>3-Year Net Value</td>
                            <td id="netValue">$95M</td>
                        </tr>
                    </table>
                </div>

                <div class="profile-summary">
                    <h3>Based on Your Profile</h3>
                    <ul>
                        <li><span class="check">✓</span> <span id="summaryCompany">Your Company</span></li>
                        <li><span class="check">✓</span> <span id="summaryRevenue">$500M annual revenue</span></li>
                        <li><span class="check">✓</span> <span id="summaryFacilities">2 manufacturing facilities</span></li>
                        <li><span class="check">✓</span> <span id="summaryMaturity">Basic procurement maturity</span></li>
                    </ul>
                </div>

                <div class="cta-box">
                    <h3>Ready to Capture These Savings?</h3>
                    <p>Schedule a consultation with our EV manufacturing procurement specialists</p>
                    <a href="https://staging.zycus.com/request-a-demo" class="cta-btn">Schedule Consultation →</a>
                </div>

                <button class="restart-btn" onclick="restart()">← Start Over</button>
            </div>
        </div>

        <!--<div class="footer">-->
        <!--    <p><strong>Powered by Zycus</strong> | AI-Powered Procurement Solutions for Manufacturing</p>-->
        <!--    <p style="margin-top: 8px;">Calculations based on industry benchmarks for EV battery manufacturing. Actual results may vary.</p>-->
        <!--</div>-->
    </div>

    <!-- Lead Capture Gate Modal -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-header">
                <button class="gate-close" onclick="closeGate()">×</button>
                <img src="/wp-content/uploads/2025/11/ZYCUS-logo-white.png" alt="Zycus" class="gate-logo">
            </div>
            <div class="gate-body">
                <h2>Your Savings Report is Ready!</h2>
                <p>Enter your details below to see your complete indirect spend savings analysis and investment summary.</p>
                
                <?php echo do_shortcode('[gravityform id="311" title="false" description="false" ajax="true"]'); ?>
                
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
        // State
        let state = {
            companyName: '',
            revenue: 500,
            facilities: 2,
            maturity: 'basic'
        };

        // Store calculated results for display after gate
        let calculatedResults = null;

        // Category benchmarks (% of revenue)
        const benchmarks = {
            mro: { pct: 0.08, savingsLow: 0.15, savingsHigh: 0.25, name: 'MRO & Spare Parts' },
            facilities: { pct: 0.06, savingsLow: 0.10, savingsHigh: 0.18, name: 'Facilities & Utilities' },
            it: { pct: 0.04, savingsLow: 0.18, savingsHigh: 0.28, name: 'IT & Software' },
            services: { pct: 0.05, savingsLow: 0.20, savingsHigh: 0.30, name: 'Professional Services' },
            logistics: { pct: 0.10, savingsLow: 0.12, savingsHigh: 0.20, name: 'Logistics & Freight' },
            equipment: { pct: 0.07, savingsLow: 0.12, savingsHigh: 0.20, name: 'Equipment Maintenance' }
        };

        // Maturity multipliers (higher = more savings opportunity)
        const maturityMultipliers = {
            basic: 1.0,
            developing: 0.75,
            established: 0.50,
            advanced: 0.30
        };

        const maturityLabels = {
            basic: 'Basic / Reactive procurement maturity',
            developing: 'Developing procurement maturity',
            established: 'Established procurement maturity',
            advanced: 'Advanced / Optimized procurement maturity'
        };

        // Revenue slider
        const revenueSlider = document.getElementById('revenue');
        const revenueDisplay = document.getElementById('revenueDisplay');

        revenueSlider.addEventListener('input', function() {
            state.revenue = parseInt(this.value);
            revenueDisplay.textContent = '$' + state.revenue + 'M';
            updateBenchmarks();
        });

        // Facility buttons
        document.querySelectorAll('.facility-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.facility-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                state.facilities = this.dataset.value === '5' ? 5 : parseInt(this.dataset.value);
            });
        });

        // Maturity options
        document.querySelectorAll('.maturity-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.maturity-option').forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input').checked = true;
                state.maturity = this.querySelector('input').value;
            });
        });

        // Update benchmarks display
        function updateBenchmarks() {
            const rev = state.revenue;
            document.getElementById('mroBenchmark').textContent = '$' + Math.round(rev * benchmarks.mro.pct) + 'M';
            document.getElementById('facilitiesBenchmark').textContent = '$' + Math.round(rev * benchmarks.facilities.pct) + 'M';
            document.getElementById('itBenchmark').textContent = '$' + Math.round(rev * benchmarks.it.pct) + 'M';
            document.getElementById('servicesBenchmark').textContent = '$' + Math.round(rev * benchmarks.services.pct) + 'M';
            document.getElementById('logisticsBenchmark').textContent = '$' + Math.round(rev * benchmarks.logistics.pct) + 'M';
            document.getElementById('equipmentBenchmark').textContent = '$' + Math.round(rev * benchmarks.equipment.pct) + 'M';
        }

        // Navigation
        function goToStep(step) {
            // Update state from inputs
            state.companyName = document.getElementById('companyName').value || 'Your Company';

            // Hide all sections
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            
            // Show target section
            document.getElementById('step' + step).classList.add('active');

            // Update indicators
            for (let i = 1; i <= 3; i++) {
                const indicator = document.getElementById('step' + i + '-indicator');
                indicator.classList.remove('active', 'completed');
                if (i < step) {
                    indicator.classList.add('completed');
                } else if (i === step) {
                    indicator.classList.add('active');
                }
            }

            // Update lines
            document.getElementById('line1').classList.toggle('active', step > 1);
            document.getElementById('line2').classList.toggle('active', step > 2);
            
             // Scroll to top of container smoothly
           document.querySelector('.container').scrollIntoView({ 
        behavior: 'smooth', 
        block: 'start' 
           });
}

        // Gate Modal Functions
        function showGate() {
            document.getElementById('gateOverlay').classList.add('visible');
            document.body.style.overflow = 'hidden';
        }

        function closeGate() {
            document.getElementById('gateOverlay').classList.remove('visible');
            document.body.style.overflow = 'auto';
        }

        function submitGateForm(e) {
            e.preventDefault();
            // This function is no longer needed as Gravity Forms handles submission
            // Keeping it here only to prevent errors if accidentally called
        }

        // Calculate savings
        function calculateSavings() {
            const maturityMult = maturityMultipliers[state.maturity];
            const rev = state.revenue;

            // Get spend values (use benchmark if not provided)
            const spendValues = {
                mro: parseFloat(document.getElementById('mroSpend').value) || rev * benchmarks.mro.pct,
                facilities: parseFloat(document.getElementById('facilitiesSpend').value) || rev * benchmarks.facilities.pct,
                it: parseFloat(document.getElementById('itSpend').value) || rev * benchmarks.it.pct,
                services: parseFloat(document.getElementById('servicesSpend').value) || rev * benchmarks.services.pct,
                logistics: parseFloat(document.getElementById('logisticsSpend').value) || rev * benchmarks.logistics.pct,
                equipment: parseFloat(document.getElementById('equipmentSpend').value) || rev * benchmarks.equipment.pct
            };

            // Calculate savings per category
            let totalSpend = 0;
            let totalSavingsLow = 0;
            let totalSavingsHigh = 0;
            const categoryResults = [];

            for (const [key, benchmark] of Object.entries(benchmarks)) {
                const spend = spendValues[key];
                const savingsLow = spend * benchmark.savingsLow * maturityMult;
                const savingsHigh = spend * benchmark.savingsHigh * maturityMult;
                
                totalSpend += spend;
                totalSavingsLow += savingsLow;
                totalSavingsHigh += savingsHigh;

                categoryResults.push({
                    name: benchmark.name,
                    spend: spend,
                    savingsLow: savingsLow,
                    savingsHigh: savingsHigh,
                    avgSavings: (savingsLow + savingsHigh) / 2
                });
            }

            const avgSavings = (totalSavingsLow + totalSavingsHigh) / 2;

            // Calculate implementation costs based on revenue
            const implCost = rev < 200 ? 1.5 : rev < 500 ? 2.5 : rev < 1000 ? 4 : 6;
            const opCost = rev < 200 ? 0.4 : rev < 500 ? 0.8 : rev < 1000 ? 1.2 : 1.8;

            // Calculate ROI
            const threeYearSavings = avgSavings * 3;
            const threeYearCosts = implCost + (opCost * 3);
            const threeYearNet = threeYearSavings - threeYearCosts;
            const threeYearROI = ((threeYearNet / threeYearCosts) * 100).toFixed(0);
            const paybackMonths = (implCost / (avgSavings / 12)).toFixed(1);

            // Store all calculated results
            calculatedResults = {
                totalSavingsLow,
                totalSavingsHigh,
                threeYearROI,
                paybackMonths,
                totalSpend,
                implCost,
                opCost,
                threeYearNet,
                categoryResults
            };

            // Show the gate modal
            showGate();
        }

        function displayResults() {
            if (!calculatedResults) return;

            const {
                totalSavingsLow,
                totalSavingsHigh,
                threeYearROI,
                paybackMonths,
                totalSpend,
                implCost,
                opCost,
                threeYearNet,
                categoryResults
            } = calculatedResults;

            // Update results display
            document.getElementById('annualSavings').textContent = '$' + formatNumber(totalSavingsLow) + '-' + formatNumber(totalSavingsHigh);
            document.getElementById('threeYearROI').textContent = threeYearROI + '%';
            document.getElementById('paybackPeriod').textContent = paybackMonths + ' mo';

            document.getElementById('totalSpend').textContent = '$' + formatNumber(totalSpend);
            document.getElementById('implCost').textContent = '$' + implCost.toFixed(1) + 'M';
            document.getElementById('opCost').textContent = '$' + opCost.toFixed(1) + 'M';
            document.getElementById('netValue').textContent = '$' + formatNumber(threeYearNet);

            // Category results
            const maxSavings = Math.max(...categoryResults.map(c => c.avgSavings));
            const categoryResultsHtml = categoryResults.map(cat => `
                <div class="category-row">
                    <div class="name">${cat.name}</div>
                    <div class="spend">$${formatNumber(cat.spend)} spend</div>
                    <div class="savings">$${formatNumber(cat.savingsLow)}-${formatNumber(cat.savingsHigh)}</div>
                    <div class="bar-container">
                        <div class="bar" style="width: ${(cat.avgSavings / maxSavings * 100).toFixed(0)}%"></div>
                    </div>
                </div>
            `).join('');
            document.getElementById('categoryResults').innerHTML = categoryResultsHtml;

            // Profile summary
            document.getElementById('summaryCompany').textContent = state.companyName;
            document.getElementById('summaryRevenue').textContent = '$' + state.revenue + 'M annual revenue';
            document.getElementById('summaryFacilities').textContent = state.facilities + (state.facilities >= 5 ? '+' : '') + ' manufacturing facilities';
            document.getElementById('summaryMaturity').textContent = maturityLabels[state.maturity];

            // Go to results
            goToStep(3);
        }

        function formatNumber(num) {
            if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'B';
            }
            return num.toFixed(1) + 'M';
        }

        function restart() {
            // Reset form
            document.getElementById('companyName').value = '';
            document.getElementById('revenue').value = 500;
            document.getElementById('revenueDisplay').textContent = '$500M';
            document.querySelectorAll('.facility-btn').forEach(b => b.classList.remove('selected'));
            document.querySelector('.facility-btn[data-value="2"]').classList.add('selected');
            document.querySelectorAll('.maturity-option').forEach(o => o.classList.remove('selected'));
            document.querySelector('.maturity-option').classList.add('selected');
            document.querySelector('input[name="maturity"][value="basic"]').checked = true;

            // Reset spend inputs
            document.getElementById('mroSpend').value = '';
            document.getElementById('facilitiesSpend').value = '';
            document.getElementById('itSpend').value = '';
            document.getElementById('servicesSpend').value = '';
            document.getElementById('logisticsSpend').value = '';
            document.getElementById('equipmentSpend').value = '';

            // Reset state
            state = {
                companyName: '',
                revenue: 500,
                facilities: 2,
                maturity: 'basic'
            };

            calculatedResults = null;

            updateBenchmarks();
            goToStep(1);
        }

        // Close modal when clicking outside
        document.getElementById('gateOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeGate();
        });

        // Initialize
        updateBenchmarks();
    </script>

    <script>
    jQuery(document).on('gform_confirmation_loaded', function(e, formId){
        if (formId == 311) {
            console.log("GF 311 confirmation callback fired!");
            
            // Close gate and show results
            closeGate();
            displayResults();
        }
    });
    </script>
</body>
 
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer();
?>