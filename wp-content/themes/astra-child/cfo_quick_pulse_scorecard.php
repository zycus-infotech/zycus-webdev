<?php
/*
Template Name: CPO Quick Pulse
Description: Custom page template for displaying the CPO Quick Pulse Scorecard
*/
get_header(); // This includes the header.php file
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CFO Quick Pulse: Procurement Health Check | Zycus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #003DA5 0%, #001f52 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 100px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #003DA5 0%, #002B5C 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
        }
        .header-badge {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.8em;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }
        .header h1 { font-size: 2em; margin-bottom: 8px; font-weight: 700; color: white; }
        .header p { font-size: 1em; opacity: 0.95; }
        .time-badge {
            display: inline-block;
            background: #E5A823;
            color: #002B5C;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 700;
            margin-top: 12px;
        }
        .content { padding: 30px 40px 40px; }
        .intro {
            background: linear-gradient(135deg, #f0f7ff 0%, #e6f3ff 100%);
            border-left: 4px solid #003DA5;
            padding: 16px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
        }
        .intro p { color: #475569; line-height: 1.6; font-size: 0.95em; }
        .progress-container {
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .progress-label { font-size: 0.9em; font-weight: 600; color: #1e293b; }
        .progress-percentage { font-size: 1.1em; font-weight: 700; color: #003DA5; }
        .progress-bar-wrapper {
            width: 100%;
            height: 10px;
            background: #e2e8f0;
            border-radius: 5px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #003DA5 0%, #0095C8 100%);
            border-radius: 5px;
            transition: width 0.4s ease;
            width: 0%;
        }
        .progress-bar-fill.complete {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        }
        .question-block {
            margin-bottom: 20px;
            padding: 20px;
            background: #fafbfc;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .question-block:hover { border-color: #cbd5e1; }
        .question-number {
            display: inline-block;
            background: #003DA5;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            text-align: center;
            line-height: 28px;
            font-size: 0.85em;
            font-weight: 700;
            margin-right: 10px;
        }
        .question-category {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75em;
            font-weight: 600;
            margin-left: 8px;
        }
        .question-text {
            font-size: 1em;
            font-weight: 600;
            color: #1e293b;
            margin: 12px 0 14px;
            line-height: 1.5;
        }
        .options { display: flex; flex-direction: column; gap: 8px; }
        .option {
            display: flex;
            align-items: flex-start;
            padding: 12px 14px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .option:hover {
            border-color: #003DA5;
            background: #f0f7ff;
            transform: translateX(3px);
        }
        .option input[type="radio"] {
            margin-right: 12px;
            margin-top: 2px;
            cursor: pointer;
            width: 18px;
            height: 18px;
            accent-color: #003DA5;
        }
        .option label {
            cursor: pointer;
            font-size: 0.9em;
            color: #475569;
            line-height: 1.4;
            flex: 1;
        }
        .option.selected {
            border-color: #003DA5;
            background: #dbeafe;
        }
        .calculate-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #003DA5 0%, #002B5C 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 61, 165, 0.4);
        }
        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.5);
        }
        .calculate-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .calculate-btn.ready {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        }
        
        /* Results */
        #results {
            margin-top: 30px;
            padding: 30px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            border-radius: 12px;
            border: 2px solid #003DA5;
        }
        .results-header { text-align: center; margin-bottom: 25px; }
        .results-header h2 { color: #003DA5; font-size: 1.6em; margin-bottom: 10px; }
        .score-display { font-size: 4em; font-weight: 900; color: #003DA5; margin: 15px 0; }
        .maturity-level {
            display: inline-block;
            padding: 10px 25px;
            background: white;
            border-radius: 25px;
            font-size: 1.2em;
            font-weight: 700;
            color: #003DA5;
            border: 3px solid #003DA5;
            margin-top: 20px;
        }
        .level-description {
            margin-top: 15px;
            font-size: 0.95em;
            color: #475569;
            line-height: 1.6;
        }
        .ebitda-impact {
            background: linear-gradient(135deg, #002B5C 0%, #003DA5 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
        }
        .ebitda-impact h3 { font-size: 1.1em; margin-bottom: 10px; opacity: 0.95;color:white; }
        .ebitda-impact .impact-number {
            font-size: 2.8em;
            font-weight: 900;
            color: #E5A823;
            margin: 8px 0;
        }
        .ebitda-impact p { opacity: 0.85; font-size: 0.85em; }
        .dimension-scores {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 20px 0;
        }
        .dimension-card {
            background: white;
            padding: 14px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .dimension-card h4 { color: #003DA5; margin-bottom: 8px; font-size: 0.85em; }
        .score-bar {
            width: 100%;
            height: 20px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .score-fill {
            height: 100%;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 8px;
            color: white;
            font-weight: 700;
            font-size: 0.75em;
            min-width: 35px;
            transition: width 1s ease;
        }
        .risk-alert {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 2px solid #f59e0b;
            border-radius: 10px;
            padding: 16px;
            margin: 20px 0;
        }
        .risk-alert h4 {
            color: #92400e;
            margin-bottom: 8px;
            font-size: 0.95em;
        }
        .risk-alert p { color: #78350f; font-size: 0.9em; line-height: 1.5; }
        .recommendations {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .recommendations h3 { color: #003DA5; margin-bottom: 14px; font-size: 1.1em; }
        .recommendation-item {
            padding: 14px;
            background: #f8fafc;
            border-left: 4px solid #0095C8;
            margin-bottom: 10px;
            border-radius: 6px;
        }
        .recommendation-item h4 { color: #1e293b; margin-bottom: 5px; font-size: 0.95em; }
        .recommendation-item p { color: #64748b; line-height: 1.5; font-size: 0.85em; }
        .cta-section {
            text-align: center;
            margin-top: 25px;
            padding: 25px;
            background: linear-gradient(135deg, #003DA5 0%, #002B5C 100%);
            border-radius: 10px;
            color: white;
        }
        .cta-section h3 { margin-bottom: 10px; font-size: 1.2em;color:white; }
        .cta-section p { opacity: 0.9; font-size: 0.9em; margin-bottom: 15px; }
        .cta-btn {
            display: inline-block;
            padding: 14px 35px;
            background:white;
            color: #002B5C;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1em;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .cta-btn:hover { transform: translateY(-2px); background: #fbbf24; }
        .footer {
            text-align: center;
            padding: 25px;
            background:white;
            color: #64748b;
            font-size: 0.85em;
        }
        .footer a { color: #003DA5; text-decoration: none; }
        .hidden { display: none; }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: white;
            border-radius: 16px;
            max-width: 520px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
            animation: modalSlide 0.3s ease;
        }
        @keyframes modalSlide {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header-section {
            background: linear-gradient(135deg, #003DA5 0%, #002B5C 100%);
            padding: 30px;
            text-align: center;
            border-radius: 16px 16px 0 0;
            position: relative;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 24px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .modal-close:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }
        .modal-icon {
            width: 70px;
            height: 70px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2em;
        }
        .modal-header h2 { color: white; font-size: 1.5em; margin-bottom: 8px; }
        .modal-header p { color: rgba(255,255,255,0.95); font-size: 0.9em; line-height: 1.5; }
        
        .modal-body {
            padding: 32px;
        }
        
        .modal-benefits {
            background: #f0f7ff;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
        }
        
        .modal-benefit {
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
        
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #334155;
            font-size: 0.9em;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.2s ease;
        }
        .form-group input:focus {
            outline: none;
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }
        .form-group.error input { border-color: #dc2626; }
        .form-error { color: #dc2626; font-size: 0.8em; margin-top: 4px; display: none; }
        .form-group.error .form-error { display: block; }
        .modal-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.05em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .modal-submit:hover { transform: translateY(-2px); }
        .privacy-note {
            text-align: center;
            margin-top: 12px;
            font-size: 0.75em;
            color: #94a3b8;
        }
        .privacy-note a { color: #003DA5; }
        
        /* Gravity Forms Styling in Modal */
        .modal-body .gform_wrapper {
            margin: 0 !important;
        }

        .modal-body .gform_body {
            padding: 0 !important;
        }

        .modal-body .gfield {
            margin-bottom: 18px !important;
            padding: 0 !important;
        }

        .modal-body .gfield_label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #334155;
            font-size: 0.9em;
        }

        .modal-body .ginput_container input[type="text"],
        .modal-body .ginput_container input[type="email"],
        .modal-body .ginput_container input[type="tel"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s ease;
        }

        .modal-body .ginput_container input:focus {
            outline: none;
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .modal-body .gform_button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
            color: white !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 1.05em !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
        }

        .modal-body .gform_button:hover {
            transform: translateY(-2px) !important;
            color: white !important;
        }

        .modal-body .gform_footer {
            padding: 0 !important;
            margin: 0 !important;
        }

        .modal-body .validation_error {
            display: none !important;
        }
        
        @media (max-width: 768px) {
            .header h1 { font-size: 1.6em; }
            .content { padding: 20px; }
            .dimension-scores { grid-template-columns: 1fr; }
            .modal { width: 95%; padding: 0; }
            .modal-body { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-badge">FOR CFOs & FINANCE LEADERS</div>
            <h1>Procurement Health Quick Pulse</h1>
            <p>6 Questions That Reveal Your P&L Risk Exposure</p>
            <div class="time-badge">⚡ 60 Seconds</div>
        </div>

        <div class="content">
            <div class="intro">
                <p><strong>For Finance Leaders:</strong> This diagnostic focuses on the 4 procurement dimensions that directly impact your P&L—spend visibility, savings realization, compliance risk, and system integration. Get your EBITDA opportunity estimate in under a minute.</p>
            </div>

            <div class="progress-container">
                <div class="progress-header">
                    <span class="progress-label">Progress</span>
                    <span class="progress-percentage" id="progressText">0 of 6</span>
                </div>
                <div class="progress-bar-wrapper">
                    <div class="progress-bar-fill" id="progressBar"></div>
                </div>
            </div>

            <form id="assessmentForm">
                <!-- Q1: Spend Visibility -->
                <div class="question-block">
                    <span class="question-number">1</span>
                    <span class="question-category">Spend Visibility</span>
                    <div class="question-text">What percentage of total company spend does Finance have clear visibility into?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q1" value="1" id="q1a"><label for="q1a"><strong>Less than 40%</strong> — We see POs but significant blind spots exist</label></div>
                        <div class="option"><input type="radio" name="q1" value="2" id="q1b"><label for="q1b"><strong>40-60%</strong> — Major categories visible; tail spend is a black box</label></div>
                        <div class="option"><input type="radio" name="q1" value="3" id="q1c"><label for="q1c"><strong>60-80%</strong> — Good visibility with some gaps in indirect spend</label></div>
                        <div class="option"><input type="radio" name="q1" value="4" id="q1d"><label for="q1d"><strong>80%+</strong> — Comprehensive visibility with real-time dashboards</label></div>
                    </div>
                </div>

                <!-- Q2: Savings Verification -->
                <div class="question-block">
                    <span class="question-number">2</span>
                    <span class="question-category">Savings Realization</span>
                    <div class="question-text">When procurement reports savings, can Finance verify them in actual spend data?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q2" value="1" id="q2a"><label for="q2a"><strong>No reconciliation</strong> — Procurement and Finance use different methodologies</label></div>
                        <div class="option"><input type="radio" name="q2" value="2" id="q2b"><label for="q2b"><strong>Manual reconciliation</strong> — Possible but requires significant effort</label></div>
                        <div class="option"><input type="radio" name="q2" value="3" id="q2c"><label for="q2c"><strong>Periodic verification</strong> — Finance validates quarterly with some discrepancies</label></div>
                        <div class="option"><input type="radio" name="q2" value="4" id="q2d"><label for="q2d"><strong>Aligned tracking</strong> — Shared methodology; savings tied to budget reductions</label></div>
                    </div>
                </div>

                <!-- Q3: Savings to P&L -->
                <div class="question-block">
                    <span class="question-number">3</span>
                    <span class="question-category">Savings Realization</span>
                    <div class="question-text">What percentage of negotiated savings actually reaches the bottom line?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q3" value="1" id="q3a"><label for="q3a"><strong>Less than 40%</strong> — Most savings leak through non-compliance or demand changes</label></div>
                        <div class="option"><input type="radio" name="q3" value="2" id="q3b"><label for="q3b"><strong>40-60%</strong> — Significant leakage but some savings visible</label></div>
                        <div class="option"><input type="radio" name="q3" value="3" id="q3c"><label for="q3c"><strong>60-80%</strong> — Good realization with some leakage points</label></div>
                        <div class="option"><input type="radio" name="q3" value="4" id="q3d"><label for="q3d"><strong>80%+</strong> — Strong controls ensure most savings materialize</label></div>
                    </div>
                </div>

                <!-- Q4: Contract Renewals -->
                <div class="question-block">
                    <span class="question-number">4</span>
                    <span class="question-category">Cash Flow Risk</span>
                    <div class="question-text">Do you know which contracts are auto-renewing in the next 90 days?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q4" value="1" id="q4a"><label for="q4a"><strong>No visibility</strong> — We often discover renewals after they've happened</label></div>
                        <div class="option"><input type="radio" name="q4" value="2" id="q4b"><label for="q4b"><strong>Manual tracking</strong> — We'd need to check contracts individually</label></div>
                        <div class="option"><input type="radio" name="q4" value="3" id="q4c"><label for="q4c"><strong>Spreadsheet calendar</strong> — Track major contracts but may miss some</label></div>
                        <div class="option"><input type="radio" name="q4" value="4" id="q4d"><label for="q4d"><strong>Automated alerts</strong> — System notifies us 90-120 days before every renewal</label></div>
                    </div>
                </div>

                <!-- Q5: Executive Accountability -->
                <div class="question-block">
                    <span class="question-number">5</span>
                    <span class="question-category">Governance</span>
                    <div class="question-text">Who is ultimately accountable for procurement performance?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q5" value="1" id="q5a"><label for="q5a"><strong>No one specifically</strong> — Distributed across departments with no clear owner</label></div>
                        <div class="option"><input type="radio" name="q5" value="2" id="q5b"><label for="q5b"><strong>Operations or AP manager</strong> — Tactical ownership, no strategic mandate</label></div>
                        <div class="option"><input type="radio" name="q5" value="3" id="q5c"><label for="q5c"><strong>CFO or Finance leader</strong> — Finance oversees as one of many responsibilities</label></div>
                        <div class="option"><input type="radio" name="q5" value="4" id="q5d"><label for="q5d"><strong>Dedicated CPO/VP Procurement</strong> — With CEO/board visibility and clear KPIs</label></div>
                    </div>
                </div>

                <!-- Q6: Audit Readiness -->
                <div class="question-block">
                    <span class="question-number">6</span>
                    <span class="question-category">Compliance Risk</span>
                    <div class="question-text">How audit-ready is your procurement function?</div>
                    <div class="options">
                        <div class="option"><input type="radio" name="q6" value="1" id="q6a"><label for="q6a"><strong>Not ready</strong> — Would take weeks to gather documentation</label></div>
                        <div class="option"><input type="radio" name="q6" value="2" id="q6b"><label for="q6b"><strong>Somewhat ready</strong> — Documentation exists but scattered across systems</label></div>
                        <div class="option"><input type="radio" name="q6" value="3" id="q6c"><label for="q6c"><strong>Mostly ready</strong> — Clear audit trails; reports within days</label></div>
                        <div class="option"><input type="radio" name="q6" value="4" id="q6d"><label for="q6d"><strong>Always ready</strong> — Complete digital trail; instant report generation</label></div>
                    </div>
                </div>

                <button type="button" class="calculate-btn" id="calculateBtn" disabled>
                    🔒 Answer All 6 Questions to See Results
                </button>
            </form>

            <div id="results" class="hidden">
                <div class="results-header">
                    <h2>Your Procurement Health Score</h2>
                    <div class="score-display" id="totalScore">0%</div>
                    <div class="maturity-level" id="maturityLevel">Level 0</div>
                    <p class="level-description" id="levelDescription"></p>
                </div>

                <div class="ebitda-impact">
                    <h3>💰 Estimated Annual EBITDA Opportunity</h3>
                    <div class="impact-number" id="ebitdaImpact">$0</div>
                    <p id="ebitdaExplanation">Per $100M addressable spend, based on gap to best-in-class</p>
                </div>

                <div class="dimension-scores" id="dimensionScores"></div>

                <div class="risk-alert hidden" id="riskAlert">
                    <h4>⚠️ Critical Risk Areas</h4>
                    <p id="riskText"></p>
                </div>

                <div class="recommendations" id="recommendationsSection"></div>

                <div class="cta-section">
                    <h3>🚀 Ready to Capture This Opportunity?</h3>
                    <p>Talk to a procurement transformation specialist</p>
                    <a href="https://www.zycus.com/request-a-demo" class="cta-btn">Request a Demo →</a>
                </div>
            </div>
        </div>

        <!--<div class="footer">-->
        <!--    <p><strong>Powered by Zycus</strong> | AI-Powered Procurement for Mid-Market Leaders</p>-->
        <!--    <p style="margin-top: 8px;"><a href="https://www.zycus.com/privacy">Privacy Policy</a> | <a href="https://www.zycus.com/mid-market">Learn More</a></p>-->
        <!--</div>-->
    </div>

    <!-- Lead Capture Modal with Gravity Form 313 -->
    <div class="modal-overlay" id="leadModal">
        <div class="modal">
            <div class="modal-header-section">
                <button class="modal-close" onclick="closeModal()">×</button>
                <div class="modal-header">
                    <div class="modal-icon">📊</div>
                    <h2>Your Results Are Ready</h2>
                    <p>See your Procurement Health Score and EBITDA opportunity estimate.</p>
                </div>
            </div>
            <div class="modal-body">
                <!--<div class="modal-benefits">-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">💰</span>-->
                <!--        <span>EBITDA opportunity estimate</span>-->
                <!--    </div>-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">📊</span>-->
                <!--        <span>Complete health score breakdown</span>-->
                <!--    </div>-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">🎯</span>-->
                <!--        <span>90-day action plan</span>-->
                <!--    </div>-->
                <!--</div>-->

                <?php echo do_shortcode('[gravityform id="313" title="false" description="false" ajax="true"]'); ?>

                <form id="leadForm" style="display:none;">
                    <div class="form-group" id="nameGroup">
                        <label for="leadName">Full Name *</label>
                        <input type="text" id="leadName" name="name" placeholder="Jane Smith" autocomplete="name" required>
                        <div class="form-error">Please enter your name</div>
                    </div>
                    <div class="form-group" id="emailGroup">
                        <label for="leadEmail">Work Email *</label>
                        <input type="email" id="leadEmail" name="email" placeholder="jane@company.com" autocomplete="email" required>
                        <div class="form-error">Please enter a valid work email</div>
                    </div>
                    <div class="form-group" id="companyGroup">
                        <label for="leadCompany">Company Name *</label>
                        <input type="text" id="leadCompany" name="organization" placeholder="Acme Corporation" autocomplete="organization" required>
                        <div class="form-error">Please enter your company name</div>
                    </div>
                    <button type="submit" class="modal-submit">🔓 See My Results</button>
                </form>

                <p class="privacy-note">🔒 Your information is secure. <a href="https://www.zycus.com/privacy">Privacy Policy</a></p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const form = document.getElementById('assessmentForm');
        const calculateBtn = document.getElementById('calculateBtn');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const leadModal = document.getElementById('leadModal');
        
        let calculatedResults = null;

        // Track selections
        form.addEventListener('change', function(e) {
            if (e.target.type === 'radio') {
                const allOptions = e.target.closest('.question-block').querySelectorAll('.option');
                allOptions.forEach(opt => opt.classList.remove('selected'));
                e.target.closest('.option').classList.add('selected');
                updateProgress();
            }
        });

        function updateProgress() {
            let answered = 0;
            for (let i = 1; i <= 6; i++) {
                if (document.querySelector(`input[name="q${i}"]:checked`)) answered++;
            }
            progressBar.style.width = (answered / 6 * 100) + '%';
            progressText.textContent = `${answered} of 6`;

            if (answered === 6) {
                calculateBtn.disabled = false;
                calculateBtn.textContent = '✅ Calculate My Score & EBITDA Opportunity';
                calculateBtn.classList.add('ready');
                progressBar.classList.add('complete');
            }
        }

        calculateBtn.addEventListener('click', function() {
            calculatedResults = calculateScore();
            leadModal.classList.add('show');
        });

        function closeModal() {
            leadModal.classList.remove('show');
        }

        // Close modal on overlay click
        leadModal.addEventListener('click', function(e) {
            if (e.target === leadModal) {
                closeModal();
            }
        });

        function calculateScore() {
            const dimensions = {
                'Spend Visibility': ['q1'],
                'Savings Realization': ['q2', 'q3'],
                'Cash Flow Risk': ['q4'],
                'Governance': ['q5'],
                'Compliance Risk': ['q6']
            };

            let dimensionScores = {};
            let totalScore = 0, totalMax = 0;
            let risks = [];

            for (let [dim, qs] of Object.entries(dimensions)) {
                let score = 0, max = qs.length * 4;
                qs.forEach(q => {
                    const sel = document.querySelector(`input[name="${q}"]:checked`);
                    if (sel) score += parseInt(sel.value);
                });
                const pct = Math.round((score / max) * 100);
                dimensionScores[dim] = { score, max, percentage: pct };
                if (pct < 40) risks.push(dim);
                totalScore += score;
                totalMax += max;
            }

            return {
                score: Math.round((totalScore / totalMax) * 100),
                dimensions: dimensionScores,
                risks: risks
            };
        }

        function displayResults(results) {
            const { score, dimensions, risks } = results;
            let level, description, color, ebitdaRange, recommendations;

            if (score < 35) {
                level = 'Level 1: High Risk';
                description = 'Significant P&L exposure from procurement blind spots. The gap to best-in-class represents substantial savings opportunity.';
                color = '#dc2626';
                ebitdaRange = '8-15%';
                recommendations = [
                    { title: '🎯 Immediate: Spend Visibility Audit', text: 'Export 12 months of AP data and categorize by vendor/category. This typically reveals 15-20% quick-win opportunities.' },
                    { title: '📋 Week 1-2: Implement "No PO, No Pay"', text: 'This single policy creates accountability. Expect PO compliance to jump from <50% to 85%+ within 60 days.' },
                    { title: '💵 Week 3-4: Savings Methodology Alignment', text: 'Get Procurement and Finance on the same page. Define what counts as "savings" and how to track realization.' }
                ];
            } else if (score < 55) {
                level = 'Level 2: Moderate Risk';
                description = 'Foundation exists but gaps in savings realization and visibility are leaking value. Focus on closing these before investing in new capabilities.';
                color = '#f59e0b';
                ebitdaRange = '5-10%';
                recommendations = [
                    { title: '📊 Priority 1: Contract Renewal Calendar', text: 'Build a 12-month renewal calendar. Auto-renewals are silent budget killers—this alone can save 3-5%.' },
                    { title: '💵 Priority 2: Savings-to-Budget Link', text: 'When procurement negotiates savings, tie them to actual budget reductions. Track realization rate monthly.' },
                    { title: '🔗 Priority 3: Close Visibility Gaps', text: 'Focus on indirect and tail spend. Target 80%+ spend visibility within 90 days.' }
                ];
            } else if (score < 75) {
                level = 'Level 3: Controlled';
                description = 'Strong foundation with good visibility. Focus on optimization—driving savings realization to 80%+ and continuous improvement.';
                color = '#3b82f6';
                ebitdaRange = '3-6%';
                recommendations = [
                    { title: '🚀 Priority 1: Automate Low-Risk Approvals', text: 'Move to exception-based workflows. Free up time for strategic analysis vs. transaction processing.' },
                    { title: '📈 Priority 2: Predictive Analytics', text: 'Use spend data to forecast and identify anomalies. Proactive beats reactive for cash flow management.' },
                    { title: '🎯 Priority 3: Continuous Benchmarking', text: 'Are you paying market rates? Category benchmarking typically reveals 5-10% opportunities even in "optimized" categories.' }
                ];
            } else {
                level = 'Level 4: Optimized';
                description = 'Best-in-class procurement health. Strong controls, visibility, and executive alignment. Focus on continuous improvement and maintaining competitive advantage.';
                color = '#059669';
                ebitdaRange = '1-3%';
                recommendations = [
                    { title: '🤖 Focus: AI & Intelligent Automation', text: 'Explore autonomous negotiation, predictive risk monitoring, and AI contract analysis for incremental gains.' },
                    { title: '📊 Focus: Real-Time Treasury Integration', text: 'Link procurement commitments to cash flow forecasting for tighter working capital management.' },
                    { title: '🔄 Focus: Continuous Optimization', text: 'Even at this level, process mining can reveal 5-10% efficiency opportunities. Never stop improving.' }
                ];
            }

            // Display score
            document.getElementById('totalScore').textContent = score + '%';
            document.getElementById('totalScore').style.color = color;
            document.getElementById('maturityLevel').textContent = level;
            document.getElementById('maturityLevel').style.borderColor = color;
            document.getElementById('maturityLevel').style.color = color;
            document.getElementById('levelDescription').textContent = description;

            // EBITDA calculation
            const savingsLow = parseFloat(ebitdaRange.split('-')[0]);
            const savingsHigh = parseFloat(ebitdaRange.split('-')[1].replace('%', ''));
            document.getElementById('ebitdaImpact').textContent = `$${savingsLow}M - $${savingsHigh}M`;
            document.getElementById('ebitdaExplanation').textContent = `${ebitdaRange} of addressable spend (per $100M). Adjust for your actual spend base.`;

            // Dimension scores
            const scoresDiv = document.getElementById('dimensionScores');
            scoresDiv.innerHTML = '';
            for (let [dim, data] of Object.entries(dimensions)) {
                let barColor = data.percentage < 40 ? '#dc2626' : data.percentage < 60 ? '#f59e0b' : data.percentage < 80 ? '#3b82f6' : '#059669';
                scoresDiv.innerHTML += `
                    <div class="dimension-card">
                        <h4>${dim}</h4>
                        <div class="score-bar">
                            <div class="score-fill" style="width: ${data.percentage}%; background: ${barColor};">${data.percentage}%</div>
                        </div>
                    </div>`;
            }

            // Risk alert
            const riskAlert = document.getElementById('riskAlert');
            if (risks.length > 0) {
                riskAlert.classList.remove('hidden');
                document.getElementById('riskText').textContent = `Critical gaps in: ${risks.join(', ')}. These areas scoring below 40% represent immediate P&L risk exposure.`;
            }

            // Recommendations
            const recsDiv = document.getElementById('recommendationsSection');
            recsDiv.innerHTML = '<h3>📋 Your 90-Day Action Plan</h3>';
            recommendations.forEach(rec => {
                recsDiv.innerHTML += `
                    <div class="recommendation-item">
                        <h4>${rec.title}</h4>
                        <p>${rec.text}</p>
                    </div>`;
            });

            document.getElementById('results').classList.remove('hidden');
            document.getElementById('results').scrollIntoView({ behavior: 'smooth' });
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 313) {
                console.log("GF 313 confirmation callback fired!");
                
                // Close modal
                closeModal();
                
                // Display the stored results
                if (calculatedResults) {
                    displayResults(calculatedResults);
                }
            }
        });
    </script>
</body>
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>