<?php
/*
Template Name: Home-Healthcare-Procurement Maturity Self-Assessment 
Description: Custom page template for Procurement Maturity Self-Assessment Home-Healthcare
*/
 get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurement Maturity Self-Assessment | Home Healthcare</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #f1f5f9; min-height: 100vh; color: #1e293b; }
        
        .header { background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%); color: white; padding: 120px 20px; text-align: center; position: sticky; top: 0; z-index: 100; }
        .header h1 {    font-size: 32px;margin-bottom: 8px;   font-weight: 600;   color: white; }
        .header p { opacity: 0.9; font-size: 15px; }
        .header .time { display: inline-block; background: rgba(255,255,255,0.2); padding: 6px 14px; border-radius: 20px; font-size: 13px; margin-top: 12px; }
        
        .container { max-width: 800px; margin: 0 auto; padding: 30px 20px 100px; }
        
        /* Progress indicator */
        .progress-container { 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: white; 
            padding: 16px 20px; 
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1); 
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .progress-info { font-size: 14px; color: #64748b; }
        .progress-info strong { color: #003DA5; }
        .progress-bar { flex: 1; max-width: 300px; background: #e2e8f0; border-radius: 10px; height: 8px; overflow: hidden; }
        .progress-fill { background: #00C7B1; height: 100%; transition: width 0.3s ease; width: 0%; }
        .submit-btn { 
            padding: 12px 32px; 
            background: #003da5; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-size: 15px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.2s;
        }
        .submit-btn:hover { background: #2575fc; }
        .submit-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        
        /* Section styling */
        .section { margin-bottom: 40px; }
        .section-header { 
            background: #003DA5; 
            color: white; 
            padding: 16px 20px; 
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-icon { font-size: 24px; }
        .section-title { font-size: 18px; font-weight: 600; }
        .section-questions { 
            background: white; 
            border-radius: 0 0 12px 12px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        /* Question styling */
        .question { 
            padding: 24px; 
            border-bottom: 1px solid #e2e8f0;
        }
        .question:last-child { border-bottom: none; }
        .question-header { 
            display: flex; 
            align-items: flex-start; 
            gap: 12px; 
            margin-bottom: 16px; 
        }
        .question-num { 
            background: #e0f2fe; 
            color: #0369a1; 
            width: 28px; 
            height: 28px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 13px; 
            font-weight: 700;
            flex-shrink: 0;
        }
        .question-text { font-size: 16px; color: #1e293b; font-weight: 500; line-height: 1.4; }
        
        .options { display: flex; flex-direction: column; gap: 10px; margin-left: 40px; }
        .option { 
            padding: 14px 16px; 
            border: 2px solid #e2e8f0; 
            border-radius: 8px; 
            cursor: pointer; 
            transition: all 0.2s; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            background: white; 
        }
        .option:hover { border-color: #00C7B1; background: #f8fffe; }
        .option.selected { border-color: #00C7B1; background: #e8f5f3; }
        .option .indicator { 
            width: 20px; 
            height: 20px; 
            border: 2px solid #cbd5e1; 
            border-radius: 50%; 
            flex-shrink: 0; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            transition: all 0.2s;
        }
        .option.selected .indicator { border-color: #00C7B1; background: #00C7B1; }
        .option.selected .indicator::after { content: '✓'; color: white; font-size: 11px; font-weight: bold; }
        .option .text { font-size: 14px; color: #475569; }
        .option.selected .text { color: #1e293b; }
        
        /* Results */
        .results { display: none; }
        .results.show { display: block; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .results-card { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .results-header { background: #003DA5; color: white; padding: 35px; text-align: center; }
        .results-header h2 { font-size: 20px; margin-bottom: 15px; opacity: 0.95;color: white;    font-weight: 600; }
        .score-circle { width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,0.15); margin: 0 auto 15px; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .score-value { font-size: 48px; font-weight: 700; }
        .score-label { font-size: 14px; opacity: 0.9; }
        .maturity-level { display: inline-block; background: rgba(255,255,255,0.2); padding: 8px 20px; border-radius: 25px; font-size: 14px; font-weight: 600; }
        .results-body { padding: 30px; background: white; }
        
        .dimension-scores { margin-bottom: 30px; }
        .dimension-scores h4 { color: #003DA5; font-size: 16px; margin-bottom: 18px; }
        .dim-item { margin-bottom: 16px; padding: 16px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; }
        .dim-item .dim-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .dim-item .dim-name { font-size: 14px; color: #374151; font-weight: 600; }
        .dim-item .dim-score { font-size: 13px; font-weight: 700; padding: 4px 12px; border-radius: 20px; }
        .dim-item .dim-score.low { background: #fef2f2; color: #dc2626; }
        .dim-item .dim-score.medium { background: #fffbeb; color: #d97706; }
        .dim-item .dim-score.high { background: #ecfdf5; color: #059669; }
        .dim-bar { background: #e5e7eb; border-radius: 4px; height: 6px; overflow: hidden; }
        .dim-bar-fill { height: 100%; border-radius: 4px; }
        .dim-bar-fill.low { background: #dc2626; }
        .dim-bar-fill.medium { background: #d97706; }
        .dim-bar-fill.high { background: #10b981; }
        
        .recommendations { background: #f9fafb; border-radius: 12px; padding: 24px; margin-bottom: 25px; border: 1px solid #e5e7eb; }
        .recommendations h4 { color: #003DA5; font-size: 16px; margin-bottom: 16px; }
        .rec-item { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e5e7eb; }
        .rec-item:last-child { border-bottom: none; }
        .rec-icon { font-size: 20px; }
        .rec-text { font-size: 14px; color: #475569; line-height: 1.5; }
        .rec-text strong { color: #003DA5; }
        
        .cta-section { background: #003DA5; border-radius: 12px; padding: 25px; text-align: center; color: white; }
        .cta-section h4 { font-size: 18px; margin-bottom: 10px;color: white;    font-weight: 600; }
        .cta-section p { opacity: 0.9; margin-bottom: 15px; font-size: 14px; }
        .cta-btn { display: inline-block; padding: 12px 28px; background: #00C7B1; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; }
        
        .footer { text-align: center; padding: 25px; color: #94a3b8; font-size: 12px; }
        
        /* Gate */
        .gate-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,20,50,0.85); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .gate-overlay.visible { opacity: 1; visibility: visible; }
        .gate-modal { background: white; border-radius: 16px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 80px rgba(0,0,0,0.4); transform: translateY(20px); transition: transform 0.3s; }
        .gate-overlay.visible .gate-modal { transform: translateY(0); }
        .gate-m-header { background: #003DA5; padding: 24px; text-align: center; color: white; }
        .gate-m-header h3 { font-size: 18px;color:white; }
        .gate-m-body { padding: 28px; }
        .gate-m-body h2 { font-size: 22px; color: #1e293b; margin-bottom: 10px; }
        .gate-m-body > p { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        .gate-benefits { background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 24px; }
        .gate-benefit { display: flex; align-items: center; gap: 12px; padding: 8px 0; font-size: 14px; color: #334155; }
        
        /* Gravity Forms styling */
        .gf-container { margin-top: 10px; }
        .gf-container .gform_wrapper { margin: 0 !important; }
        .gf-container .gform_wrapper input[type="text"],
        .gf-container .gform_wrapper input[type="email"] {
            width: 100% !important;
            padding: 12px 14px !important;
            border: 2px solid #e2e8f0 !important;
            border-radius: 8px !important;
            font-size: 14px !important;
            font-family: 'DM Sans', sans-serif !important;
        }
        .gf-container .gform_wrapper input:focus {
            outline: none !important;
            border-color: #00C7B1 !important;
        }
        .gf-container .gform_wrapper .gform_footer input[type="submit"] {
            width: 100% !important;
            background: #00C7B1 !important;
            color: white !important;
            border: none !important;
            padding: 14px !important;
            border-radius: 10px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            margin-top: 8px !important;
        }
        .gf-container .gform_wrapper .gform_footer input[type="submit"]:hover {
            background: #00a89d !important;
        }
        .gf-container .gform_wrapper .gfield_label {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            margin-bottom: 6px !important;
        }
        
        /* Hide progress when showing results */
        .results.show ~ .progress-container,
        body.show-results .progress-container { display: none; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Procurement Maturity Self-Assessment</h1>
        <p>Benchmark your home healthcare procurement operations</p>
        <span class="time">⏱️ 12 Questions • 2 Minutes</span>
    </div>
    
    <div class="container">
        <div id="quizContainer">
            <!-- Spend Visibility Section -->
            <div class="section" data-dimension="Spend Visibility">
                <div class="section-header">
                    <span class="section-icon">📊</span>
                    <span class="section-title">Spend Visibility</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="0">
                        <div class="question-header">
                            <span class="question-num">1</span>
                            <span class="question-text">How do you track spend across service territories?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(0, 0, 1)"><div class="indicator"></div><span class="text">No consolidated view—each territory manages independently</span></div>
                            <div class="option" onclick="selectOption(0, 1, 2)"><div class="indicator"></div><span class="text">Quarterly spreadsheet collection from territories</span></div>
                            <div class="option" onclick="selectOption(0, 2, 3)"><div class="indicator"></div><span class="text">Monthly reports from ERP with some gaps</span></div>
                            <div class="option" onclick="selectOption(0, 3, 4)"><div class="indicator"></div><span class="text">Real-time dashboards with complete visibility</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="1">
                        <div class="question-header">
                            <span class="question-num">2</span>
                            <span class="question-text">What percentage of your spend can you see and categorize?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(1, 0, 1)"><div class="indicator"></div><span class="text">Less than 30%</span></div>
                            <div class="option" onclick="selectOption(1, 1, 2)"><div class="indicator"></div><span class="text">30-50%</span></div>
                            <div class="option" onclick="selectOption(1, 2, 3)"><div class="indicator"></div><span class="text">50-75%</span></div>
                            <div class="option" onclick="selectOption(1, 3, 4)"><div class="indicator"></div><span class="text">Over 75%</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contract Management Section -->
            <div class="section" data-dimension="Contract Management">
                <div class="section-header">
                    <span class="section-icon">📄</span>
                    <span class="section-title">Contract Management</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="2">
                        <div class="question-header">
                            <span class="question-num">3</span>
                            <span class="question-text">Where do your supplier contracts live?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(2, 0, 1)"><div class="indicator"></div><span class="text">Filing cabinets, email, unknown locations</span></div>
                            <div class="option" onclick="selectOption(2, 1, 2)"><div class="indicator"></div><span class="text">Shared drive with no tracking</span></div>
                            <div class="option" onclick="selectOption(2, 2, 3)"><div class="indicator"></div><span class="text">Central folder but manual renewal tracking</span></div>
                            <div class="option" onclick="selectOption(2, 3, 4)"><div class="indicator"></div><span class="text">Contract management system with alerts</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="3">
                        <div class="question-header">
                            <span class="question-num">4</span>
                            <span class="question-text">How do you track contract renewals and expirations?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(3, 0, 1)"><div class="indicator"></div><span class="text">We don't—surprises happen</span></div>
                            <div class="option" onclick="selectOption(3, 1, 2)"><div class="indicator"></div><span class="text">Calendar reminders for some contracts</span></div>
                            <div class="option" onclick="selectOption(3, 2, 3)"><div class="indicator"></div><span class="text">Spreadsheet with key dates</span></div>
                            <div class="option" onclick="selectOption(3, 3, 4)"><div class="indicator"></div><span class="text">Automated alerts 90+ days ahead</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Supplier Management Section -->
            <div class="section" data-dimension="Supplier Management">
                <div class="section-header">
                    <span class="section-icon">🏢</span>
                    <span class="section-title">Supplier Management</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="4">
                        <div class="question-header">
                            <span class="question-num">5</span>
                            <span class="question-text">How do you verify supplier compliance?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(4, 0, 1)"><div class="indicator"></div><span class="text">Ad hoc—when audited or when issues arise</span></div>
                            <div class="option" onclick="selectOption(4, 1, 2)"><div class="indicator"></div><span class="text">Spreadsheet tracking, often outdated</span></div>
                            <div class="option" onclick="selectOption(4, 2, 3)"><div class="indicator"></div><span class="text">Annual verification process</span></div>
                            <div class="option" onclick="selectOption(4, 3, 4)"><div class="indicator"></div><span class="text">Supplier portal with automated tracking</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="5">
                        <div class="question-header">
                            <span class="question-num">6</span>
                            <span class="question-text">How many suppliers provide similar products across territories?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(5, 0, 1)"><div class="indicator"></div><span class="text">Unknown—no visibility</span></div>
                            <div class="option" onclick="selectOption(5, 1, 2)"><div class="indicator"></div><span class="text">Significant duplication suspected</span></div>
                            <div class="option" onclick="selectOption(5, 2, 3)"><div class="indicator"></div><span class="text">Some consolidation done</span></div>
                            <div class="option" onclick="selectOption(5, 3, 4)"><div class="indicator"></div><span class="text">Optimized supplier base with category strategy</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Invoice Processing Section -->
            <div class="section" data-dimension="Invoice Processing">
                <div class="section-header">
                    <span class="section-icon">🧾</span>
                    <span class="section-title">Invoice Processing</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="6">
                        <div class="question-header">
                            <span class="question-num">7</span>
                            <span class="question-text">How are invoices processed?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(6, 0, 1)"><div class="indicator"></div><span class="text">All manual—mail, email, fax, data entry</span></div>
                            <div class="option" onclick="selectOption(6, 1, 2)"><div class="indicator"></div><span class="text">Some scanning but manual matching</span></div>
                            <div class="option" onclick="selectOption(6, 2, 3)"><div class="indicator"></div><span class="text">OCR with manual exception handling</span></div>
                            <div class="option" onclick="selectOption(6, 3, 4)"><div class="indicator"></div><span class="text">AI-powered with 70%+ touchless rate</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="7">
                        <div class="question-header">
                            <span class="question-num">8</span>
                            <span class="question-text">What is your invoice-to-payment cycle time?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(7, 0, 1)"><div class="indicator"></div><span class="text">20+ days average</span></div>
                            <div class="option" onclick="selectOption(7, 1, 2)"><div class="indicator"></div><span class="text">15-20 days</span></div>
                            <div class="option" onclick="selectOption(7, 2, 3)"><div class="indicator"></div><span class="text">10-15 days</span></div>
                            <div class="option" onclick="selectOption(7, 3, 4)"><div class="indicator"></div><span class="text">Under 10 days</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Procurement Process Section -->
            <div class="section" data-dimension="Procurement Process">
                <div class="section-header">
                    <span class="section-icon">🛒</span>
                    <span class="section-title">Procurement Process</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="8">
                        <div class="question-header">
                            <span class="question-num">9</span>
                            <span class="question-text">How do employees request purchases?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(8, 0, 1)"><div class="indicator"></div><span class="text">Email, phone, or just buy and expense</span></div>
                            <div class="option" onclick="selectOption(8, 1, 2)"><div class="indicator"></div><span class="text">Forms but approvals via email</span></div>
                            <div class="option" onclick="selectOption(8, 2, 3)"><div class="indicator"></div><span class="text">Request forms with basic routing</span></div>
                            <div class="option" onclick="selectOption(8, 3, 4)"><div class="indicator"></div><span class="text">Intake portal with budget validation</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="9">
                        <div class="question-header">
                            <span class="question-num">10</span>
                            <span class="question-text">Is budget validated before purchases?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(9, 0, 1)"><div class="indicator"></div><span class="text">No—discovered after the fact</span></div>
                            <div class="option" onclick="selectOption(9, 1, 2)"><div class="indicator"></div><span class="text">Sometimes, depends on amount</span></div>
                            <div class="option" onclick="selectOption(9, 2, 3)"><div class="indicator"></div><span class="text">For large purchases only</span></div>
                            <div class="option" onclick="selectOption(9, 3, 4)"><div class="indicator"></div><span class="text">Always—real-time budget check</span></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Compliance & Audit Section -->
            <div class="section" data-dimension="Compliance & Audit">
                <div class="section-header">
                    <span class="section-icon">✅</span>
                    <span class="section-title">Compliance & Audit</span>
                </div>
                <div class="section-questions">
                    <div class="question" data-question="10">
                        <div class="question-header">
                            <span class="question-num">11</span>
                            <span class="question-text">How prepared are you for a procurement audit?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(10, 0, 1)"><div class="indicator"></div><span class="text">Weeks of scrambling to find documents</span></div>
                            <div class="option" onclick="selectOption(10, 1, 2)"><div class="indicator"></div><span class="text">Stressful but manageable</span></div>
                            <div class="option" onclick="selectOption(10, 2, 3)"><div class="indicator"></div><span class="text">Most records accessible, some gaps</span></div>
                            <div class="option" onclick="selectOption(10, 3, 4)"><div class="indicator"></div><span class="text">Audit-ready—complete trail exportable</span></div>
                        </div>
                    </div>
                    <div class="question" data-question="11">
                        <div class="question-header">
                            <span class="question-num">12</span>
                            <span class="question-text">Can you trace a purchase from request to payment?</span>
                        </div>
                        <div class="options">
                            <div class="option" onclick="selectOption(11, 0, 1)"><div class="indicator"></div><span class="text">No—documentation scattered</span></div>
                            <div class="option" onclick="selectOption(11, 1, 2)"><div class="indicator"></div><span class="text">With significant effort</span></div>
                            <div class="option" onclick="selectOption(11, 2, 3)"><div class="indicator"></div><span class="text">For most transactions</span></div>
                            <div class="option" onclick="selectOption(11, 3, 4)"><div class="indicator"></div><span class="text">Yes—complete audit trail always</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Results Section -->
        <div class="results" id="results">
            <div class="results-card">
                <div class="results-header">
                    <h2>Your Procurement Maturity Score</h2>
                    <div class="score-circle"><div class="score-value" id="scoreValue">0</div><div class="score-label">out of 100</div></div>
                    <div class="maturity-level" id="maturityLevel">Loading...</div>
                </div>
                <div class="results-body">
                    <div class="dimension-scores"><h4>Score by Dimension</h4><div id="dimensionScores"></div></div>
                    <div class="recommendations"><h4>🎯 Top Priorities</h4><div id="recommendations"></div></div>
                    <div class="cta-section"><h4>Ready to Improve?</h4><p>Get a personalized roadmap based on your assessment</p><a href="https://staging.zycus.com/contact-us" class="cta-btn">Request Consultation →</a></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fixed Bottom Progress Bar -->
    <div class="progress-container" id="progressContainer">
        <div class="progress-info"><strong id="answeredCount">0</strong> of 12 answered</div>
        <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
        <button class="submit-btn" id="submitBtn" onclick="calculateResults()" disabled>See My Results</button>
    </div>
    
   
    <!-- Gate Modal -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-m-header"><h3>🏥 Procurement Maturity Assessment</h3></div>
            <div class="gate-m-body">
                <h2>Your Results Are Ready!</h2>
                <p>Enter your details to unlock your maturity score and recommendations.</p>
                <div class="gate-benefits">
                    <div class="gate-benefit"><span>📊</span><span>Your maturity score vs. industry benchmark</span></div>
                    <div class="gate-benefit"><span>🎯</span><span>Personalized improvement priorities</span></div>
                    <div class="gate-benefit"><span>📧</span><span>Detailed report sent to your email</span></div>
                </div>
                <div class="gf-container">
                   <?php echo do_shortcode('[gravityform id="325" title="false" description="false" ajax="true"]'); ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const totalQuestions = 12;
        const dimensions = ["Spend Visibility", "Contract Management", "Supplier Management", "Invoice Processing", "Procurement Process", "Compliance & Audit"];
        const dimMap = {
            0: "Spend Visibility", 1: "Spend Visibility",
            2: "Contract Management", 3: "Contract Management",
            4: "Supplier Management", 5: "Supplier Management",
            6: "Invoice Processing", 7: "Invoice Processing",
            8: "Procurement Process", 9: "Procurement Process",
            10: "Compliance & Audit", 11: "Compliance & Audit"
        };
        
        let answers = {};
        
        function selectOption(questionIdx, optionIdx, score) {
            // Update answer
            answers[questionIdx] = { score, dim: dimMap[questionIdx] };
            
            // Update UI for this question
            const question = document.querySelector(`.question[data-question="${questionIdx}"]`);
            question.querySelectorAll('.option').forEach((opt, i) => {
                opt.classList.toggle('selected', i === optionIdx);
            });
            
            // Update progress
            updateProgress();
        }
        
        function updateProgress() {
            const answered = Object.keys(answers).length;
            document.getElementById('answeredCount').textContent = answered;
            document.getElementById('progressFill').style.width = (answered / totalQuestions * 100) + '%';
            document.getElementById('submitBtn').disabled = answered < totalQuestions;
        }
        
        function checkGateBypass() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('source') === 'ebook' || params.get('utm_source') === 'ebook') return true;
            if (params.get('bypass') === 'true') return true;
            if (sessionStorage.getItem('zycus_assessment_access')) return true;
            return false;
        }
        
        function showGate() { document.getElementById('gateOverlay').classList.add('visible'); }
        function hideGate() { document.getElementById('gateOverlay').classList.remove('visible'); }
        
        let pendingResults = null;
        
        function calculateResults() {
            const dimScores = {};
            dimensions.forEach(d => dimScores[d] = { total: 0, count: 0 });
            
            Object.values(answers).forEach(a => {
                dimScores[a.dim].total += a.score;
                dimScores[a.dim].count++;
            });
            
            const totalScore = Math.round(Object.values(answers).reduce((s, a) => s + a.score, 0) / (totalQuestions * 4) * 100);
            pendingResults = { total: totalScore, dimScores };
            
            if (!checkGateBypass()) {
                document.getElementById('quizContainer').style.display = 'none';
                document.getElementById('progressContainer').style.display = 'none';
                showGate();
                return;
            }
            revealResults();
        }
        
        function revealResults() {
            if (!pendingResults) return;
            const { total, dimScores } = pendingResults;
            
            document.getElementById('quizContainer').style.display = 'none';
            document.getElementById('progressContainer').style.display = 'none';
            document.body.classList.add('show-results');
            
            document.getElementById('scoreValue').textContent = total;
            let level = total < 35 ? 'Reactive' : total < 55 ? 'Emerging' : total < 75 ? 'Developing' : 'Advanced';
            document.getElementById('maturityLevel').textContent = level + ' Maturity';
            
            let dimHTML = '';
            const weakest = [];
            dimensions.forEach(d => {
                const ds = dimScores[d];
                const pct = Math.round(ds.total / (ds.count * 4) * 100);
                const cls = pct < 40 ? 'low' : pct < 70 ? 'medium' : 'high';
                if (pct < 60) weakest.push({ name: d, score: pct });
                dimHTML += `<div class="dim-item">
                    <div class="dim-header">
                        <span class="dim-name">${d}</span>
                        <span class="dim-score ${cls}">${pct}%</span>
                    </div>
                    <div class="dim-bar">
                        <div class="dim-bar-fill ${cls}" style="width: ${pct}%"></div>
                    </div>
                </div>`;
            });
            document.getElementById('dimensionScores').innerHTML = dimHTML;
            
            weakest.sort((a, b) => a.score - b.score);
            const tips = {
                "Spend Visibility": { icon: "📊", text: "<strong>Spend Visibility:</strong> Consolidate spend data across territories to unlock 5-8% savings through volume leverage." },
                "Contract Management": { icon: "📄", text: "<strong>Contract Management:</strong> Centralize contracts and automate renewal alerts to prevent missed savings opportunities." },
                "Supplier Management": { icon: "🏢", text: "<strong>Supplier Management:</strong> Implement supplier compliance portal to reduce audit risk and improve service levels." },
                "Invoice Processing": { icon: "🧾", text: "<strong>Invoice Processing:</strong> Automate AP to reduce processing costs by 70% and prevent duplicate payments." },
                "Procurement Process": { icon: "🛒", text: "<strong>Procurement Process:</strong> Deploy intake portal with budget validation to eliminate rogue spend." },
                "Compliance & Audit": { icon: "✅", text: "<strong>Compliance & Audit:</strong> Build complete audit trail to reduce prep time from weeks to hours." }
            };
            
            const recs = weakest.slice(0, 3).map(w => 
                `<div class="rec-item"><span class="rec-icon">${tips[w.name].icon}</span><div class="rec-text">${tips[w.name].text}</div></div>`
            );
            document.getElementById('recommendations').innerHTML = recs.join('');
            
            document.getElementById('results').classList.add('show');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Listen for Gravity Forms submission
        jQuery(document).on('gform_confirmation_loaded', function(event, formId){
            if(formId == 325) {
                // Form submitted successfully
                sessionStorage.setItem('zycus_assessment_access', 'true');
                hideGate();
                revealResults();
            }
        });
    </script>
</body>
 
<?php
get_footer(); // This includes the footer.php file
?>
