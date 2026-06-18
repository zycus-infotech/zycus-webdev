<?php
/*
Template Name: Procurement Maturity Self-Assessment
Description: Custom page template for  Procurement Maturity Self-Assessment
*/
get_header(); // This includes the header.php file
?>
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurement Maturity Self-Assessment | Zycus</title>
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
            margin: 0 auto;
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
            margin-top:100px;
        }
        .header h1 { font-size: 2em; margin-bottom: 8px; font-weight: 700;  color: white; }
        .header p { font-size: 1em; opacity: 0.95; }
        .time-badge {
            display: inline-block;
            background: #00C7B1;
            color: white;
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
        
        /* Sticky Progress */
        .progress-container {
            position: sticky;
            top: 0;
            background: white;
            padding: 15px 0;
            margin-bottom: 20px;
            z-index: 100;
            border-bottom: 1px solid #e2e8f0;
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
            background: linear-gradient(90deg, #003DA5 0%, #00C7B1 100%);
            border-radius: 5px;
            transition: width 0.4s ease;
            width: 0%;
        }
        .progress-bar-fill.complete {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        }
        
        /* Dimension Sections */
        .dimension-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 2px solid #e2e8f0;
        }
        .dimension-section:last-of-type { border-bottom: none; }
        .dimension-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 16px;
            border-left: 4px solid #00C7B1;
        }
        .dimension-header h3 { color: #003DA5; font-size: 1.1em; margin-bottom: 3px; }
        .dimension-description { color: #64748b; font-size: 0.85em; font-style: italic; }
        
        /* Questions */
        .question-block {
            margin-bottom: 20px;
            padding: 20px;
            background: #fafbfc;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .question-block:hover { border-color: #cbd5e1; }
        .question-block.answered { border-color: #00C7B1; background: #f0fdf9; }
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
            border-color: #00C7B1;
            background: #f0fdf9;
        }
        
        /* Calculate Button */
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
            margin-bottom: 25px;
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
            display: none;
            margin-top: 30px;
            padding: 30px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            border-radius: 12px;
            border: 2px solid #003DA5;
        }
        #results.visible {
            display: block;
        }
        .results-header { text-align: center; margin-bottom: 25px; }
        .results-header h2 { color: #003DA5; font-size: 1.6em; margin-bottom: 10px; }
        .score-display { font-size: 4em; font-weight: 900; color: #003DA5; margin:30px; }
        .maturity-level {
            display: inline-block;
            padding: 10px 25px;
            background: white;
            border-radius: 25px;
            font-size: 1.2em;
            font-weight: 700;
            color: #003DA5;
            border: 3px solid #003DA5;
        }
        .level-description {
            margin-top: 15px;
            font-size: 0.95em;
            color: #475569;
            line-height: 1.6;
        }
        .dimension-scores {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 25px 0;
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
            border-left: 4px solid #00C7B1;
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
        .cta-section h3 { margin-bottom: 10px; font-size: 1.2em; color: white; }
        .cta-section p { opacity: 0.9; font-size: 0.9em; margin-bottom: 15px; }
        .cta-btn {
            display: inline-block;
            padding: 14px 35px;
            background:#ffffff;
            color: #002184;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        .cta-btn:hover { transform: translateY(-2px); background: #00b3a0; }
        .footer {
            text-align: center;
            padding: 25px;
            background: #f8fafc;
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
            max-width: 450px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
            animation: modalSlide 0.3s ease;
            position: relative;
        }
        @keyframes modalSlide {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #f1f5f9;
            border: none;
            color: #64748b;
            font-size: 24px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
        }
        .modal-close:hover {
            background: #e2e8f0;
            color: #1e293b;
            transform: scale(1.1);
        }
        .modal-content {
            padding: 35px;
        }
        .modal-header { text-align: center; margin-bottom: 25px; }
        .modal-header h2 { color: #003DA5; font-size: 1.5em; margin-bottom: 8px; }
        .modal-header p { color: #64748b; font-size: 0.9em; line-height: 1.5; }
        .modal-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.8em;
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
        .modal-content .gform_wrapper {
            margin: 0 !important;
        }

        .modal-content .gform_body {
            padding: 0 !important;
        }

        .modal-content .gfield {
            margin-bottom: 18px !important;
            padding: 0 !important;
        }

        .modal-content .gfield_label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #334155;
            font-size: 0.9em;
        }

        .modal-content .ginput_container input[type="text"],
        .modal-content .ginput_container input[type="email"],
        .modal-content .ginput_container input[type="tel"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.2s ease;
        }

        .modal-content .ginput_container input:focus {
            outline: none;
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .modal-content .gform_button {
            width: 100%;
            padding: 14px !important;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
            color: white !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 1.05em !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
        }

        .modal-content .gform_button:hover {
            transform: translateY(-2px) !important;
            color: white !important;
        }

        .modal-content .gform_footer {
            padding: 0 !important;
            margin: 0 !important;
        }

        .modal-content .validation_error {
            display: none !important;
        }
        
        @media (max-width: 768px) {
            .header h1 { font-size: 1.6em; }
            .content { padding: 20px; }
            .dimension-scores { grid-template-columns: 1fr; }
            .modal-content { padding: 25px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-badge">SELF-ASSESSMENT TOOL</div>
            <h1>Procurement Maturity Assessment</h1>
            <p>Benchmark your procurement function against industry best practices</p>
            <div class="time-badge">⏱️ 10 Questions • 2 Minutes</div>
        </div>

        <div class="content">
            <div class="intro">
                <p>Answer 10 questions across 5 key procurement dimensions. Your responses will generate a personalized maturity score with actionable recommendations for improvement.</p>
            </div>

            <div class="progress-container">
                <div class="progress-header">
                    <span class="progress-label">Progress</span>
                    <span class="progress-percentage" id="progressText">0 of 10</span>
                </div>
                <div class="progress-bar-wrapper">
                    <div class="progress-bar-fill" id="progressBar"></div>
                </div>
            </div>

            <form id="assessmentForm">
                <!-- Dimension 1: Spend Visibility -->
                <div class="dimension-section">
                    <div class="dimension-header">
                        <h3>📊 Spend Visibility</h3>
                        <p class="dimension-description">How well can you see and analyze your spend?</p>
                    </div>

                    <div class="question-block" id="block-q1">
                        <span class="question-number">1</span>
                        <div class="question-text">What percentage of total company spend does procurement have visibility into?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q1" value="1" id="q1a"><label for="q1a"><strong>Less than 40%</strong> — Significant blind spots; only POs are tracked</label></div>
                            <div class="option"><input type="radio" name="q1" value="2" id="q1b"><label for="q1b"><strong>40-60%</strong> — Major categories visible; tail spend is a black box</label></div>
                            <div class="option"><input type="radio" name="q1" value="3" id="q1c"><label for="q1c"><strong>60-80%</strong> — Good visibility with some gaps in indirect categories</label></div>
                            <div class="option"><input type="radio" name="q1" value="4" id="q1d"><label for="q1d"><strong>80%+</strong> — Comprehensive visibility with real-time dashboards</label></div>
                        </div>
                    </div>

                    <div class="question-block" id="block-q2">
                        <span class="question-number">2</span>
                        <div class="question-text">How quickly can you generate a spend report by category or supplier?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q2" value="1" id="q2a"><label for="q2a"><strong>1+ weeks</strong> — Requires manual data mining from multiple systems</label></div>
                            <div class="option"><input type="radio" name="q2" value="2" id="q2b"><label for="q2b"><strong>2-5 days</strong> — Can pull reports but requires cleanup</label></div>
                            <div class="option"><input type="radio" name="q2" value="3" id="q2c"><label for="q2c"><strong>Same day</strong> — Reports available but not real-time</label></div>
                            <div class="option"><input type="radio" name="q2" value="4" id="q2d"><label for="q2d"><strong>Instantly</strong> — Real-time dashboards with drill-down</label></div>
                        </div>
                    </div>
                </div>

                <!-- Dimension 2: Process Maturity -->
                <div class="dimension-section">
                    <div class="dimension-header">
                        <h3>⚙️ Process Maturity</h3>
                        <p class="dimension-description">How standardized and efficient are your procurement workflows?</p>
                    </div>

                    <div class="question-block" id="block-q3">
                        <span class="question-number">3</span>
                        <div class="question-text">What best describes your requisition-to-PO process?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q3" value="1" id="q3a"><label for="q3a"><strong>Email/Slack chaos</strong> — No formal process; requests via email</label></div>
                            <div class="option"><input type="radio" name="q3" value="2" id="q3b"><label for="q3b"><strong>Basic workflow</strong> — Simple approval routing but mostly manual</label></div>
                            <div class="option"><input type="radio" name="q3" value="3" id="q3c"><label for="q3c"><strong>Automated workflow</strong> — System-driven with approval rules</label></div>
                            <div class="option"><input type="radio" name="q3" value="4" id="q3d"><label for="q3d"><strong>Intelligent automation</strong> — Smart routing, auto-approvals for low-risk</label></div>
                        </div>
                    </div>

                    <div class="question-block" id="block-q4">
                        <span class="question-number">4</span>
                        <div class="question-text">What is your average cycle time from purchase request to PO issuance?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q4" value="1" id="q4a"><label for="q4a"><strong>7+ days</strong> — Significant delays and approval bottlenecks</label></div>
                            <div class="option"><input type="radio" name="q4" value="2" id="q4b"><label for="q4b"><strong>3-7 days</strong> — Acceptable but room for improvement</label></div>
                            <div class="option"><input type="radio" name="q4" value="3" id="q4c"><label for="q4c"><strong>1-3 days</strong> — Good efficiency; minimal delays</label></div>
                            <div class="option"><input type="radio" name="q4" value="4" id="q4d"><label for="q4d"><strong>Same day</strong> — Highly automated; exception-based approvals</label></div>
                        </div>
                    </div>
                </div>

                <!-- Dimension 3: Supplier Management -->
                <div class="dimension-section">
                    <div class="dimension-header">
                        <h3>🤝 Supplier Management</h3>
                        <p class="dimension-description">How effectively do you manage vendor relationships?</p>
                    </div>

                    <div class="question-block" id="block-q5">
                        <span class="question-number">5</span>
                        <div class="question-text">How do you track supplier performance and quality?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q5" value="1" id="q5a"><label for="q5a"><strong>Reactively</strong> — Only notice issues when problems arise</label></div>
                            <div class="option"><input type="radio" name="q5" value="2" id="q5b"><label for="q5b"><strong>Informal feedback</strong> — Collect anecdotal input from stakeholders</label></div>
                            <div class="option"><input type="radio" name="q5" value="3" id="q5c"><label for="q5c"><strong>Scorecards</strong> — Formal metrics tracked for key suppliers</label></div>
                            <div class="option"><input type="radio" name="q5" value="4" id="q5d"><label for="q5d"><strong>Continuous monitoring</strong> — Real-time dashboards with risk alerts and QBRs</label></div>
                        </div>
                    </div>

                    <div class="question-block" id="block-q6">
                        <span class="question-number">6</span>
                        <div class="question-text">How optimized is your supplier base?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q6" value="1" id="q6a"><label for="q6a"><strong>Unknown</strong> — Don't have an accurate vendor count</label></div>
                            <div class="option"><input type="radio" name="q6" value="2" id="q6b"><label for="q6b"><strong>Vendor sprawl</strong> — Too many suppliers, not consolidated</label></div>
                            <div class="option"><input type="radio" name="q6" value="3" id="q6c"><label for="q6c"><strong>Consolidating</strong> — Active vendor rationalization in progress</label></div>
                            <div class="option"><input type="radio" name="q6" value="4" id="q6d"><label for="q6d"><strong>Optimized</strong> — Strategic supplier base with preferred programs</label></div>
                        </div>
                    </div>
                </div>

                <!-- Dimension 4: Technology Enablement -->
                <div class="dimension-section">
                    <div class="dimension-header">
                        <h3>💻 Technology Enablement</h3>
                        <p class="dimension-description">Do you have the right tools for efficiency?</p>
                    </div>

                    <div class="question-block" id="block-q7">
                        <span class="question-number">7</span>
                        <div class="question-text">What technology supports your procurement operations?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q7" value="1" id="q7a"><label for="q7a"><strong>Spreadsheets and email</strong> — No dedicated procurement systems</label></div>
                            <div class="option"><input type="radio" name="q7" value="2" id="q7b"><label for="q7b"><strong>ERP module</strong> — Basic PO/invoicing in ERP (NetSuite, SAP, etc.)</label></div>
                            <div class="option"><input type="radio" name="q7" value="3" id="q7c"><label for="q7c"><strong>Point solutions</strong> — Separate tools for sourcing, contracts, P2P</label></div>
                            <div class="option"><input type="radio" name="q7" value="4" id="q7d"><label for="q7d"><strong>Integrated S2P suite</strong> — End-to-end platform with AI/analytics</label></div>
                        </div>
                    </div>

                    <div class="question-block" id="block-q8">
                        <span class="question-number">8</span>
                        <div class="question-text">How do employees request and get purchases approved?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q8" value="1" id="q8a"><label for="q8a"><strong>Email/messages</strong> — Unstructured requests with manual tracking</label></div>
                            <div class="option"><input type="radio" name="q8" value="2" id="q8b"><label for="q8b"><strong>Forms</strong> — Templates or web forms but still manual routing</label></div>
                            <div class="option"><input type="radio" name="q8" value="3" id="q8c"><label for="q8c"><strong>Self-service portal</strong> — Employees submit and track requests online</label></div>
                            <div class="option"><input type="radio" name="q8" value="4" id="q8d"><label for="q8d"><strong>Guided buying</strong> — AI-assisted with preferred catalogs</label></div>
                        </div>
                    </div>
                </div>

                <!-- Dimension 5: Compliance & Risk -->
                <div class="dimension-section">
                    <div class="dimension-header">
                        <h3>🛡️ Compliance & Risk</h3>
                        <p class="dimension-description">How well do you manage procurement risk?</p>
                    </div>

                    <div class="question-block" id="block-q9">
                        <span class="question-number">9</span>
                        <div class="question-text">How do you ensure supplier compliance (insurance, certifications)?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q9" value="1" id="q9a"><label for="q9a"><strong>Ad hoc</strong> — Only checked when someone remembers</label></div>
                            <div class="option"><input type="radio" name="q9" value="2" id="q9b"><label for="q9b"><strong>Manual tracking</strong> — Spreadsheets with periodic reviews</label></div>
                            <div class="option"><input type="radio" name="q9" value="3" id="q9c"><label for="q9c"><strong>Systematic process</strong> — Onboarding checklist with expiration monitoring</label></div>
                            <div class="option"><input type="radio" name="q9" value="4" id="q9d"><label for="q9d"><strong>Automated compliance</strong> — System-enforced checks with auto-alerts</label></div>
                        </div>
                    </div>

                    <div class="question-block" id="block-q10">
                        <span class="question-number">10</span>
                        <div class="question-text">How audit-ready is your procurement function?</div>
                        <div class="options">
                            <div class="option"><input type="radio" name="q10" value="1" id="q10a"><label for="q10a"><strong>Not ready</strong> — Would take weeks to gather documentation</label></div>
                            <div class="option"><input type="radio" name="q10" value="2" id="q10b"><label for="q10b"><strong>Somewhat ready</strong> — Documentation exists but scattered</label></div>
                            <div class="option"><input type="radio" name="q10" value="3" id="q10c"><label for="q10c"><strong>Mostly ready</strong> — Clear audit trails; reports within days</label></div>
                            <div class="option"><input type="radio" name="q10" value="4" id="q10d"><label for="q10d"><strong>Always ready</strong> — Complete digital trail; instant reports</label></div>
                        </div>
                    </div>
                </div>

                <button type="button" class="calculate-btn" id="calculateBtn" disabled>
                    🔒 Answer All 10 Questions to See Results
                </button>
            </form>

            <div id="results">
                <div class="results-header">
                    <h2>Your Procurement Maturity Score</h2>
                    <div class="score-display" id="totalScore">0%</div>
                    <div class="maturity-level" id="maturityLevel">Level 0</div>
                    <p class="level-description" id="levelDescription"></p>
                </div>

                <div class="dimension-scores" id="dimensionScores"></div>

                <div class="recommendations" id="recommendationsSection"></div>

                <div class="cta-section">
                    <h3>🚀 Ready to Transform Your Procurement?</h3>
                    <p>Get a personalized roadmap based on your assessment</p>
                    <a href="https://staging.zycus.com/request-a-demo" class="cta-btn">Request a Demo →</a>
                </div>
            </div>
        </div>

        <!--<div class="footer">-->
        <!--    <p><strong>Powered by Zycus</strong> | AI-Powered Procurement for Mid-Market Leaders</p>-->
        <!--    <p style="margin-top: 8px;"><a href="https://www.zycus.com/privacy">Privacy Policy</a> | <a href="https://www.zycus.com/mid-market">Learn More</a></p>-->
        <!--</div>-->
    </div>

    <!-- Lead Capture Modal with Gravity Form 314 -->
    <div class="modal-overlay" id="leadModal">
        <div class="modal">
            <button class="modal-close" onclick="closeModal()">×</button>
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-icon">📊</div>
                    <h2>Your Results Are Ready</h2>
                    <p>See your Procurement Maturity Score and personalized recommendations.</p>
                </div>

                <?php echo do_shortcode('[gravityform id="314" title="false" description="false" ajax="true"]'); ?>

                <form id="leadForm" style="display:none;">
                    <div class="form-group" id="nameGroup">
                        <label for="leadName">Full Name *</label>
                        <input type="text" id="leadName" name="name" placeholder="John Smith" autocomplete="name" required>
                        <div class="form-error">Please enter your name</div>
                    </div>
                    <div class="form-group" id="emailGroup">
                        <label for="leadEmail">Work Email *</label>
                        <input type="email" id="leadEmail" name="email" placeholder="john@company.com" autocomplete="email" required>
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
        const leadForm = document.getElementById('leadForm');
        
        let leadData = null;
        let calculatedResults = null;

        // Track selections and mark blocks as answered
        form.addEventListener('change', function(e) {
            if (e.target.type === 'radio') {
                const block = e.target.closest('.question-block');
                const allOptions = block.querySelectorAll('.option');
                allOptions.forEach(opt => opt.classList.remove('selected'));
                e.target.closest('.option').classList.add('selected');
                block.classList.add('answered');
                updateProgress();
            }
        });

        function updateProgress() {
            let answered = 0;
            for (let i = 1; i <= 10; i++) {
                if (document.querySelector(`input[name="q${i}"]:checked`)) answered++;
            }
            progressBar.style.width = (answered / 10 * 100) + '%';
            progressText.textContent = `${answered} of 10`;

            if (answered === 10) {
                calculateBtn.disabled = false;
                calculateBtn.textContent = '✅ Calculate My Maturity Score';
                calculateBtn.classList.add('ready');
                progressBar.classList.add('complete');
            }
        }

        calculateBtn.addEventListener('click', function() {
            calculatedResults = calculateScore();
            leadModal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });

        function closeModal() {
            leadModal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Close modal on overlay click
        leadModal.addEventListener('click', function(e) {
            if (e.target === leadModal) {
                closeModal();
            }
        });

        // Form validation (for fallback HTML form)
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const personalDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'aol.com', 'icloud.com'];
            const domain = email.split('@')[1]?.toLowerCase();
            if (personalDomains.includes(domain)) {
                return { valid: false, reason: 'Please use your work email' };
            }
            return { valid: re.test(email), reason: 'Please enter a valid email' };
        }

        leadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            document.querySelectorAll('.form-group').forEach(g => g.classList.remove('error'));
            
            let hasError = false;
            const name = document.getElementById('leadName').value.trim();
            const email = document.getElementById('leadEmail').value.trim();
            const company = document.getElementById('leadCompany').value.trim();

            if (!name) { document.getElementById('nameGroup').classList.add('error'); hasError = true; }
            
            const emailCheck = validateEmail(email);
            if (!email || !emailCheck.valid) {
                document.getElementById('emailGroup').classList.add('error');
                document.getElementById('emailGroup').querySelector('.form-error').textContent = emailCheck.reason || 'Please enter a valid work email';
                hasError = true;
            }
            
            if (!company) { document.getElementById('companyGroup').classList.add('error'); hasError = true; }

            if (hasError) return;

            leadData = { name, email, company, timestamp: new Date().toISOString() };
            console.log('Lead Captured:', leadData);

            closeModal();
            displayResults(calculatedResults);
        });

        function calculateScore() {
            const dimensions = {
                'Spend Visibility': ['q1', 'q2'],
                'Process Maturity': ['q3', 'q4'],
                'Supplier Management': ['q5', 'q6'],
                'Technology Enablement': ['q7', 'q8'],
                'Compliance & Risk': ['q9', 'q10']
            };

            let dimensionScores = {};
            let totalScore = 0, totalMax = 0;

            for (let [dim, qs] of Object.entries(dimensions)) {
                let score = 0, max = qs.length * 4;
                qs.forEach(q => {
                    const sel = document.querySelector(`input[name="${q}"]:checked`);
                    if (sel) score += parseInt(sel.value);
                });
                const pct = Math.round((score / max) * 100);
                dimensionScores[dim] = { score, max, percentage: pct };
                totalScore += score;
                totalMax += max;
            }

            return {
                score: Math.round((totalScore / totalMax) * 100),
                dimensions: dimensionScores
            };
        }

        function displayResults(results) {
            const { score, dimensions } = results;
            let level, description, color, recommendations;

            if (score < 35) {
                level = 'Level 1: Reactive';
                description = 'Your procurement function operates in reactive mode with significant visibility gaps. This represents both risk and opportunity—the gap to best-in-class means substantial potential savings.';
                color = '#dc2626';
                recommendations = [
                    { title: '🎯 Priority 1: Establish Spend Visibility', text: 'Start with a comprehensive spend audit. Export 12 months of AP data and categorize by vendor/category. This typically reveals 15-20% quick-win opportunities.' },
                    { title: '📋 Priority 2: Implement Basic Workflows', text: 'Move away from email-based procurement. A simple approval workflow will reduce cycle times by 40-50%.' },
                    { title: '💻 Priority 3: Invest in Technology', text: 'A basic P2P platform will transform operations. Focus on user adoption and quick wins first.' }
                ];
            } else if (score < 55) {
                level = 'Level 2: Developing';
                description = 'You have foundational processes but significant gaps remain. Focus on closing visibility gaps and standardizing processes before investing in advanced capabilities.';
                color = '#f59e0b';
                recommendations = [
                    { title: '📊 Priority 1: Close Visibility Gaps', text: 'Target 80%+ spend visibility within 90 days. Focus on indirect spend and tail spend categories.' },
                    { title: '🤝 Priority 2: Build Stakeholder Relationships', text: 'Start quarterly business reviews with key stakeholders. Demonstrate savings impact to build credibility.' },
                    { title: '📦 Priority 3: Formalize Supplier Management', text: 'Implement supplier scorecards with your top 20 vendors for 5-10% performance improvement.' }
                ];
            } else if (score < 75) {
                level = 'Level 3: Managed';
                description = 'Strong foundation with good visibility and processes. Focus on optimization—driving strategic value, improving technology leverage, and ensuring compliance.';
                color = '#3b82f6';
                recommendations = [
                    { title: '🚀 Priority 1: Automate for Efficiency', text: 'Move to exception-based approvals. Target same-day PO issuance for 80% of requests.' },
                    { title: '💡 Priority 2: Drive Strategic Sourcing', text: 'Use e-auctions and competitive bidding for major categories. Quick-hit strategies can deliver 15-20% savings.' },
                    { title: '📈 Priority 3: Advanced Analytics', text: 'Implement predictive analytics for spend forecasting and proactive opportunity identification.' }
                ];
            } else {
                level = 'Level 4: Optimized';
                description = 'Best-in-class procurement with strong visibility, controls, and processes. Focus on continuous improvement, innovation, and maintaining your competitive advantage.';
                color = '#059669';
                recommendations = [
                    { title: '🤖 Focus: AI & Intelligent Automation', text: 'Explore autonomous negotiation, predictive risk monitoring, and AI contract analysis for incremental gains.' },
                    { title: '🌟 Focus: Benchmarking & Thought Leadership', text: 'Your procurement maturity is a competitive advantage. Participate in industry benchmarking.' },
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

            // Recommendations with personalization
            const recsDiv = document.getElementById('recommendationsSection');
            const firstName = leadData?.name?.split(' ')[0] || '';
            recsDiv.innerHTML = `<h3>📋 ${firstName ? firstName + "'s " : 'Your '}Action Plan</h3>`;
            recommendations.forEach(rec => {
                recsDiv.innerHTML += `
                    <div class="recommendation-item">
                        <h4>${rec.title}</h4>
                        <p>${rec.text}</p>
                    </div>`;
            });

            document.getElementById('results').classList.add('visible');
            
            // Scroll to results with delay
            setTimeout(function() {
                document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);

            // Log complete assessment
            console.log('Assessment Complete:', { lead: leadData, score, level, dimensions });
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 314) {
                console.log("GF 314 confirmation callback fired!");
                
                // Extract lead data from Gravity Forms (optional - you can collect this from the form fields)
                leadData = {
                    timestamp: new Date().toISOString()
                };
                
                // Close modal
                closeModal();
                
                // Display the stored results
                displayResults(calculatedResults);
            }
        });
    </script>
</body>
 
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>