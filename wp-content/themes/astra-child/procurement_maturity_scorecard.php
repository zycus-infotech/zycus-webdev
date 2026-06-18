<?php
/*
Template Name: Procurement Maturity Scorecard
Description: Custom page template for displaying the Procurement Maturity Scorecard
*/
get_header(); // This includes the header.php file
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurement Maturity Scorecard | Zycus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 { font-size: 2.5em; margin-bottom: 10px; font-weight: 700; color:white; }
        .header p { font-size: 1.1em; opacity: 0.95; line-height: 1.6; }
        .time-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 20px;
            margin-top: 15px;
            font-size: 0.95em;
        }
        .content { padding: 40px; }
        .intro {
            background: #f0f9ff;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .intro h3 { color: #1e3a8a; margin-bottom: 10px; }
        .intro p { color: #475569; line-height: 1.6; }
        .tier-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }
        .tier-step {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9em;
        }
        .tier-step.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        .tier-step.inactive {
            background: #e2e8f0;
            color: #64748b;
        }
        .tier-step.completed {
            background: #10b981;
            color: white;
        }
        .tier-arrow { color: #94a3b8; font-size: 1.2em; }
        .dimension-section {
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #e2e8f0;
        }
        .dimension-section:last-of-type { border-bottom: none; }
        .dimension-header {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #3b82f6;
        }
        .dimension-header h3 { color: #1e3a8a; font-size: 1.3em; margin-bottom: 5px; }
        .dimension-description { color: #64748b; font-size: 0.95em; font-style: italic; }
        .question-block {
            margin-bottom: 25px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .question-text {
            font-size: 1.05em;
            font-weight: 600;
            color: #334155;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .options { display: flex; flex-direction: column; gap: 10px; }
        .option {
            display: flex;
            align-items: flex-start;
            padding: 12px 15px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .option:hover {
            border-color: #3b82f6;
            background: #eff6ff;
            transform: translateX(3px);
        }
        .option input[type="radio"] {
            margin-right: 12px;
            margin-top: 3px;
            cursor: pointer;
            width: 18px;
            height: 18px;
            accent-color: #3b82f6;
        }
        .option label {
            cursor: pointer;
            font-size: 0.95em;
            color: #475569;
            line-height: 1.5;
            flex: 1;
        }
        .option.selected {
            border-color: #3b82f6;
            background: #dbeafe;
        }
        .calculate-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            margin-top: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }
        .calculate-btn:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #0035af 100%);
            color:white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
        }
        .calculate-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .calculate-btn.ready {
            background: linear-gradient(135deg, #3b82f6 0%, #0035af 100%);
        }
        #quickResults, #fullResults {
            margin-top: 40px;
            padding: 30px;
            background: linear-gradient(135deg, #3b82f6 0%, #0035af 100%);
            border-radius: 12px;
            border: 2px solid #3b82f6;
        }
        .results-header { text-align: center; margin-bottom: 30px; }
        .results-header h2 { color: #1e3a8a; font-size: 2em; margin-bottom: 10px; }
        .score-display { font-size: 4em; font-weight: 900; color: #3b82f6; margin: 20px 0; }
        .maturity-level {
            display: inline-block;
            padding: 10px 25px;
            background: white;
            border-radius: 25px;
            font-size: 1.3em;
            font-weight: 700;
            color: #1e3a8a;
            border: 3px solid #3b82f6;
                margin-top: 20px;
        }
        .preliminary-badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .dimension-scores {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .dimension-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .dimension-card h4 { color: #1e3a8a; margin-bottom: 10px; font-size: 1.1em; }
        .score-bar {
            width: 100%;
            height: 25px;
            background: #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 10px;
            position: relative;
        }
        .score-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
            border-radius: 12px;
            transition: width 1s ease;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: white;
            font-weight: 700;
            font-size: 0.9em;
        }
        .recommendations {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 25px;
        }
        .recommendations h3 { color: #1e3a8a; margin-bottom: 15px; font-size: 1.4em; }
        .recommendation-item {
            padding: 15px;
            background: #f8fafc;
            border-left: 4px solid #3b82f6;
            margin-bottom: 12px;
            border-radius: 6px;
        }
        .recommendation-item h4 { color: #334155; margin-bottom: 8px; font-size: 1.05em; }
        .recommendation-item p { color: #64748b; line-height: 1.6; font-size: 0.95em; }
        .cta-section {
            text-align: center;
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 10px;
            color: white;
        }
        .cta-section h3 { margin-bottom: 15px; font-size: 1.5em;color:white; }
        .cta-btn {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #1e3a8a;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1em;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .footer {
            text-align: center;
            padding: 30px;
            background: #f8fafc;
            color: #64748b;
            font-size: 0.9em;
        }
        .progress-indicator {
            background: #e2e8f0;
            height: 8px;
            border-radius: 4px;
            margin-bottom: 30px;
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        .progress-text {
            text-align: center;
            color: #64748b;
            font-size: 0.9em;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .hidden { display: none; }
        
        /* Lead Capture Modal */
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
            padding: 0;
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
            animation: modalSlide 0.3s ease;
        }
        @keyframes modalSlide {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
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
        .modal-header { margin-bottom: 0; }
        .modal-header h2 { color: white; font-size: 1.6em; margin-bottom: 10px; }
        .modal-header p { color: rgba(255,255,255,0.95); font-size: 0.95em; line-height: 1.5; }
        
        .modal-body {
            padding: 32px;
        }
        
        .modal-benefits {
            background: #f0f9ff;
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
        
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #334155;
            font-size: 0.95em;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.2s ease;
        }
        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .form-group input::placeholder { color: #94a3b8; }
        .modal-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }
        .modal-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        }
        .modal-submit:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .privacy-note {
            text-align: center;
            margin-top: 15px;
            font-size: 0.8em;
            color: #94a3b8;
        }
        .privacy-note a { color: #3b82f6; text-decoration: none; }
        
        /* Gravity Forms Styling in Modal */
        .modal-body .gform_wrapper {
            margin: 0 !important;
        }

        .modal-body .gform_body {
            padding: 0 !important;
        }

        .modal-body .gfield {
            margin-bottom: 20px !important;
            padding: 0 !important;
        }

        .modal-body .gfield_label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #334155;
            font-size: 0.95em;
        }

        .modal-body .ginput_container input[type="text"],
        .modal-body .ginput_container input[type="email"],
        .modal-body .ginput_container input[type="tel"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s ease;
        }

        .modal-body .ginput_container input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .modal-body .gform_button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            color: white !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 1.1em !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4) !important;
        }

        .modal-body .gform_button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5) !important;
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
            .header h1 { font-size: 1.8em; color: white; }
            .content { padding: 25px; }
            .dimension-scores { grid-template-columns: 1fr; }
            .tier-indicator { flex-direction: column; align-items: center; }
            .modal { width: 95%; }
            .modal-body { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Procurement Maturity Scorecard</h1>
            <p>Assess Your Procurement Function Across 6 Critical Dimensions</p>
            <div class="time-badge">⚡ Quick Score: 60 seconds</div>
        </div>

        <div class="content">
            <div class="intro">
                <h3>⚡ Get Your Quick Score</h3>
                <p>Answer 6 key questions—one per dimension—to get your procurement maturity score in under 60 seconds.</p>
            </div>

            <!-- Progress -->
            <div class="progress-text">Quick Score Progress: <span id="progressText">0/6</span></div>
            <div class="progress-indicator">
                <div class="progress-bar" id="progressBar" style="width: 0%"></div>
            </div>

            <form id="assessmentForm">
                <!-- TIER 1: QUICK SCORE (6 Questions) -->
                <div id="tier1Section">
                    <!-- Q1: Spend Visibility -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>📊 Spend Visibility</h3>
                            <p class="dimension-description">Do you know where your money is going?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q1. What percentage of your total company spend does procurement have visibility into?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q1" value="1" id="q1a"><label for="q1a"><strong>Less than 40%</strong> - We only see what flows through POs</label></div>
                                <div class="option"><input type="radio" name="q1" value="2" id="q1b"><label for="q1b"><strong>40-60%</strong> - Visibility into major categories; significant blind spots remain</label></div>
                                <div class="option"><input type="radio" name="q1" value="3" id="q1c"><label for="q1c"><strong>60-80%</strong> - Good visibility with some gaps in tail spend</label></div>
                                <div class="option"><input type="radio" name="q1" value="4" id="q1d"><label for="q1d"><strong>80%+</strong> - Comprehensive visibility with real-time dashboards</label></div>
                            </div>
                        </div>
                    </div>

                    <!-- Q2: Process Maturity -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>⚙️ Process Maturity</h3>
                            <p class="dimension-description">How standardized are your procurement workflows?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q2. What best describes your purchase requisition to purchase order process?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q2" value="1" id="q2a"><label for="q2a"><strong>Email-based chaos</strong> - No formal process; requests via email/Slack</label></div>
                                <div class="option"><input type="radio" name="q2" value="2" id="q2b"><label for="q2b"><strong>Basic workflow</strong> - Simple approval routing but mostly manual</label></div>
                                <div class="option"><input type="radio" name="q2" value="3" id="q2c"><label for="q2c"><strong>Automated workflow</strong> - System-driven with approval rules and notifications</label></div>
                                <div class="option"><input type="radio" name="q2" value="4" id="q2d"><label for="q2d"><strong>AI-optimized</strong> - Smart routing, auto-approvals, predictive analytics</label></div>
                            </div>
                        </div>
                    </div>

                    <!-- Q3: Stakeholder Alignment -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>🤝 Stakeholder Alignment</h3>
                            <p class="dimension-description">How well does procurement partner with other functions?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q3. How does the CFO view procurement's contribution to the business?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q3" value="1" id="q3a"><label for="q3a"><strong>Cost center</strong> - Procurement seen as administrative overhead</label></div>
                                <div class="option"><input type="radio" name="q3" value="2" id="q3b"><label for="q3b"><strong>Necessary function</strong> - Recognized but not strategically valued</label></div>
                                <div class="option"><input type="radio" name="q3" value="3" id="q3c"><label for="q3c"><strong>Value contributor</strong> - Regular reporting on savings and efficiency</label></div>
                                <div class="option"><input type="radio" name="q3" value="4" id="q3d"><label for="q3d"><strong>Strategic partner</strong> - Active in financial planning and business strategy</label></div>
                            </div>
                        </div>
                    </div>

                    <!-- Q4: Supplier Management -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>📦 Supplier Management</h3>
                            <p class="dimension-description">How effectively do you manage vendor relationships?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q4. How do you track supplier performance and quality?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q4" value="1" id="q4a"><label for="q4a"><strong>Reactively</strong> - Only notice issues when problems arise</label></div>
                                <div class="option"><input type="radio" name="q4" value="2" id="q4b"><label for="q4b"><strong>Informally</strong> - Tribal knowledge but no formal scorecards</label></div>
                                <div class="option"><input type="radio" name="q4" value="3" id="q4c"><label for="q4c"><strong>Formal reviews</strong> - Quarterly business reviews with key suppliers</label></div>
                                <div class="option"><input type="radio" name="q4" value="4" id="q4d"><label for="q4d"><strong>Data-driven</strong> - Real-time scorecards with KPIs and continuous monitoring</label></div>
                            </div>
                        </div>
                    </div>

                    <!-- Q5: Technology Enablement -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>💻 Technology Enablement</h3>
                            <p class="dimension-description">What tools support your procurement operations?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q5. What procurement technology do you currently use?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q5" value="1" id="q5a"><label for="q5a"><strong>Email + spreadsheets</strong> - Manual processes; no dedicated procurement system</label></div>
                                <div class="option"><input type="radio" name="q5" value="2" id="q5b"><label for="q5b"><strong>Basic ERP module</strong> - Basic PO management but limited functionality</label></div>
                                <div class="option"><input type="radio" name="q5" value="3" id="q5c"><label for="q5c"><strong>P2P platform</strong> - Dedicated procure-to-pay system with workflow automation</label></div>
                                <div class="option"><input type="radio" name="q5" value="4" id="q5d"><label for="q5d"><strong>Integrated suite</strong> - End-to-end platform with sourcing, contracts, spend analytics, AI</label></div>
                            </div>
                        </div>
                    </div>

                    <!-- Q6: Compliance & Risk -->
                    <div class="dimension-section">
                        <div class="dimension-header">
                            <h3>🛡️ Compliance & Risk</h3>
                            <p class="dimension-description">How do you manage procurement risk?</p>
                        </div>
                        <div class="question-block">
                            <div class="question-text">Q6. How audit-ready is your procurement function?</div>
                            <div class="options">
                                <div class="option"><input type="radio" name="q6" value="1" id="q6a"><label for="q6a"><strong>Not ready</strong> - Would take weeks to gather documentation</label></div>
                                <div class="option"><input type="radio" name="q6" value="2" id="q6b"><label for="q6b"><strong>Somewhat ready</strong> - Documentation exists but scattered across systems</label></div>
                                <div class="option"><input type="radio" name="q6" value="3" id="q6c"><label for="q6c"><strong>Mostly ready</strong> - Clear audit trails; can produce reports within days</label></div>
                                <div class="option"><input type="radio" name="q6" value="4" id="q6d"><label for="q6d"><strong>Always ready</strong> - Complete digital trail; instant report generation</label></div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="calculate-btn" id="quickScoreBtn" disabled>
                        🔒 Answer All 6 Questions to See Your Quick Score
                    </button>
                </div>

                <!-- QUICK RESULTS -->
                <div id="quickResults" class="hidden">
                    <div class="results-header">
                        <div class="preliminary-badge">⚡ PRELIMINARY SCORE</div>
                        <h2>Your Quick Maturity Score</h2>
                        <div class="score-display" id="quickTotalScore">0%</div>
                        <div class="maturity-level" id="quickMaturityLevel">Level 0</div>
                    </div>

                    <div class="dimension-scores" id="quickDimensionScores"></div>

                    <div class="recommendations" id="quickRecommendations"></div>

                    <!--<div class="cta-section">-->
                    <!--    <h3>🚀 Ready to Accelerate Your Procurement Transformation?</h3>-->
                    <!--    <p style="margin: 15px 0;">Download the full CPO's First 90 Days Playbook</p>-->
                    <!--    <a href="https://staging.zycus.com/knowledge-hub/view-kh/ebooks/mid-market-procurement-success" class="cta-btn">Get Your Free Playbook →</a>-->
                    <!--</div>-->
                </div>
            </form>
        </div>

        <!--<div class="footer">-->
        <!--    <p><strong>Powered by Zycus</strong> | AI-Powered Procurement Solutions for Mid-Market Leaders</p>-->
        <!--    <p style="margin-top: 10px;"><a href="https://www.zycus.com/privacy" style="color: #3b82f6;">Privacy Policy</a> | <a href="https://www.zycus.com/mid-market" style="color: #3b82f6;">Learn More</a></p>-->
        <!--</div>-->
    </div>

    <!-- Lead Capture Modal with Gravity Form 308 -->
    <div class="modal-overlay" id="leadModal">
        <div class="modal">
            <div class="modal-header-section">
                <button class="modal-close" onclick="closeModal()">×</button>
                <div class="modal-header">
                    <div class="modal-icon">🎯</div>
                    <h2>Your Score is Ready!</h2>
                    <p>Enter your details to unlock your personalized Procurement Maturity Score and actionable recommendations.</p>
                </div>
            </div>
            <div class="modal-body">
                <!--<div class="modal-benefits">-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">📊</span>-->
                <!--        <span>Complete maturity score across 6 dimensions</span>-->
                <!--    </div>-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">🎯</span>-->
                <!--        <span>Personalized action plan</span>-->
                <!--    </div>-->
                <!--    <div class="modal-benefit">-->
                <!--        <span class="benefit-icon">📚</span>-->
                <!--        <span>Access to CPO playbook resources</span>-->
                <!--    </div>-->
                <!--</div>-->

                <?php echo do_shortcode('[gravityform id="308" title="false" description="false" ajax="true"]'); ?>

                <form id="leadForm" style="display:none;">
                    <div class="form-group">
                        <label for="leadName">Full Name *</label>
                        <input type="text" id="leadName" placeholder="John Smith" required>
                    </div>
                    <div class="form-group">
                        <label for="leadEmail">Work Email *</label>
                        <input type="email" id="leadEmail" placeholder="john@company.com" required>
                    </div>
                    <div class="form-group">
                        <label for="leadCompany">Company Name *</label>
                        <input type="text" id="leadCompany" placeholder="Acme Corporation" required>
                    </div>
                    <button type="submit" class="modal-submit">
                        🔓 Unlock My Score
                    </button>
                </form>

                <p class="privacy-note">🔒 Your information is secure. <a href="https://www.zycus.com/privacy">Privacy Policy</a></p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const form = document.getElementById('assessmentForm');
        const quickScoreBtn = document.getElementById('quickScoreBtn');
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        
        // Lead capture elements
        const leadModal = document.getElementById('leadModal');
        
        let calculatedScoreData = null; // Store calculated score for display after form submission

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
            // Tier 1 progress (Q1-Q6)
            let tier1Answered = 0;
            for (let i = 1; i <= 6; i++) {
                if (document.querySelector(`input[name="q${i}"]:checked`)) tier1Answered++;
            }
            progressBar.style.width = (tier1Answered / 6 * 100) + '%';
            progressText.textContent = `${tier1Answered}/6`;

            if (tier1Answered === 6) {
                quickScoreBtn.disabled = false;
                quickScoreBtn.textContent = '✅ See My Quick Score';
                quickScoreBtn.classList.add('ready');
            }
        }

        // Show lead capture modal instead of direct results
        quickScoreBtn.addEventListener('click', function() {
            // Calculate scores and store them
            const dimensions = {
                'Spend Visibility': ['q1'],
                'Process Maturity': ['q2'],
                'Stakeholder Alignment': ['q3'],
                'Supplier Management': ['q4'],
                'Technology Enablement': ['q5'],
                'Compliance & Risk': ['q6']
            };

            let dimensionScores = {};
            let totalScore = 0;

            for (let [dim, qs] of Object.entries(dimensions)) {
                let score = 0;
                qs.forEach(q => {
                    const sel = document.querySelector(`input[name="${q}"]:checked`);
                    if (sel) score += parseInt(sel.value);
                });
                dimensionScores[dim] = { score: score, max: 4, percentage: Math.round((score / 4) * 100) };
                totalScore += score;
            }

            const overallPct = Math.round((totalScore / 24) * 100);
            
            // Store the calculated data
            calculatedScoreData = {
                score: overallPct,
                dimensions: dimensionScores,
                type: 'quick'
            };

            // Show modal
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

        function displayQuickResults(score, dimensions) {
            let level, color;
            if (score < 40) { level = 'Level 1: Reactive'; color = '#dc2626'; }
            else if (score < 60) { level = 'Level 2: Developing'; color = '#f59e0b'; }
            else if (score < 80) { level = 'Level 3: Managed'; color = '#3b82f6'; }
            else { level = 'Level 4: Optimized'; color = '#10b981'; }

            document.getElementById('quickTotalScore').textContent = score + '%';
            document.getElementById('quickTotalScore').style.color = color;
            document.getElementById('quickMaturityLevel').textContent = level;
            document.getElementById('quickMaturityLevel').style.borderColor = color;
            document.getElementById('quickMaturityLevel').style.color = color;

            const scoresDiv = document.getElementById('quickDimensionScores');
            scoresDiv.innerHTML = '';
            for (let [dim, data] of Object.entries(dimensions)) {
                scoresDiv.innerHTML += `
                    <div class="dimension-card">
                        <h4>${dim}</h4>
                        <div class="score-bar">
                            <div class="score-fill" style="width: ${data.percentage}%;">${data.percentage}%</div>
                        </div>
                    </div>`;
            }

            // Quick recommendations
            const recsDiv = document.getElementById('quickRecommendations');
            recsDiv.innerHTML = '<h3>📋 Quick Insights</h3>';
            
            // Find lowest dimension
            let lowestDim = null, lowestScore = 100;
            for (let [dim, data] of Object.entries(dimensions)) {
                if (data.percentage < lowestScore) {
                    lowestScore = data.percentage;
                    lowestDim = dim;
                }
            }
            
            recsDiv.innerHTML += `
                <div class="recommendation-item">
                    <h4>🎯 Your Biggest Opportunity: ${lowestDim}</h4>
                    <p>This dimension scored ${lowestScore}%. Focus on this area for maximum impact on your procurement maturity.</p>
                </div>`;

            document.getElementById('quickResults').classList.remove('hidden');
            document.getElementById('quickResults').scrollIntoView({ behavior: 'smooth' });
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 308) {
                console.log("GF 308 confirmation callback fired!");
                
                // Close modal
                closeModal();
                
                // Display the stored results
                if (calculatedScoreData) {
                    if (calculatedScoreData.type === 'quick') {
                        displayQuickResults(calculatedScoreData.score, calculatedScoreData.dimensions);
                    }
                }
            }
        });
    </script>
</body>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>
