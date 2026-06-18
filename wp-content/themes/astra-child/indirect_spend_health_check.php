<?php
/*
Template Name: Indirect Spend Healthcheck
Description: Custom page template for Indirect Spend Healthcheck Calculator
*/
get_header(); // This includes the header.php file
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indirect Spend Health Check | 10-Point Diagnostic</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            padding: 30px;
        }
        .container {
            max-width: 800px;
            margin: 100px auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%);
            color: white;
            padding: 35px 40px;
            text-align: center;
        }
        .header-badge {
            display: inline-block;
            background: rgba(0,199,177,0.3);
            color: #00C7B1;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }
        .header h1 { font-size: 1.9em; margin-bottom: 8px;color:white; font-weight:600; }
        .header p { font-size: 1em; opacity: 0.9; }
        
        /* Content */
        .content { padding: 35px 40px; }
        
        .intro {
            background: #f0f7ff;
            border-left: 4px solid #003DA5;
            padding: 18px 22px;
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .intro p {
            color: #1e293b;
            font-size: 0.95em;
            line-height: 1.6;
        }
        
        /* Checklist */
        .checklist-section {
            margin-bottom: 25px;
        }
        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        .section-header .icon {
            font-size: 1.3em;
        }
        .section-header h2 {
            color: #003DA5;
            font-size: 1.15em;
        }
        
        .check-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 16px 18px;
            margin-bottom: 10px;
            background: #fafbfc;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .check-item:hover {
            border-color: #003DA5;
            background: #f0f7ff;
        }
        .check-item.checked {
            border-color: #2575fc;
            background: #e2feffd9;
        }
        .check-item.checked .checkbox {
          border-color: #2575fc;
          background: #eef4ff;
        }
        .check-item.checked .checkbox::after {
            content: '✓';
            color: #0035af;
            font-size: 14px;
            font-weight: bold;
        }
        
        .checkbox {
            width: 24px;
            height: 24px;
            min-width: 24px;
            border: 2px solid #cbd5e1;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .check-content {
            flex: 1;
        }
        .check-content .question {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.95em;
            margin-bottom: 4px;
        }
        .check-content .implication {
            font-size: 0.85em;
            color: #64748b;
            font-style: italic;
        }
        
        .check-item.checked .question { color: #0035af; }
        .check-item.checked .implication { color: #101010; }
        
        /* Show Results Button */
        .show-results-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 61, 165, 0.4);
        }
        .show-results-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.5);
            color: white;
        }
        .show-results-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.6;
        }
        
        /* Score Section - Hidden by default */
        .score-section {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 12px;
            padding: 25px;
            margin-top: 30px;
            text-align: center;
            display: none;
        }
        .score-section.visible {
            display: block;
        }
        .score-display {
            font-size: 3.5em;
            font-weight: 900;
            color: #003DA5;
            line-height: 1;
        }
        .score-label {
            font-size: 1em;
            color: #64748b;
            margin-top: 5px;
        }
        .score-interpretation {
            margin-top: 20px;
            padding: 18px;
            border-radius: 10px;
            font-size: 0.95em;
            line-height: 1.5;
        }
        .score-interpretation.green {
            background: #dcfce7;
            color: #166534;
            border: 2px solid #22c55e;
        }
        .score-interpretation.yellow {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #f59e0b;
        }
        .score-interpretation.red {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #ef4444;
        }
        
        /* Results Breakdown */
        .results-breakdown {
            margin-top: 20px;
            text-align: left;
        }
        .results-breakdown h4 {
            color: #1e293b;
            font-size: 1em;
            margin-bottom: 12px;
        }
        .result-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }
        .result-bar .label {
            width: 140px;
            font-size: 0.85em;
            color: #64748b;
        }
        .result-bar .bar {
            flex: 1;
            height: 20px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .result-bar .fill {
            height: 100%;
            background: #dc2626;
            border-radius: 10px;
            transition: width 0.5s ease;
        }
        .result-bar .count {
            width: 40px;
            font-size: 0.85em;
            font-weight: 600;
            color: #1e293b;
        }
        
        /* CTA */
        .cta-section {
            margin-top: 30px;
            padding: 30px;
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%);
            border-radius: 12px;
            text-align: center;
            color: white;
        }
        .cta-section h3 { font-size: 1.3em; margin-bottom: 10px; color:white;}
        .cta-section p { opacity: 0.9; font-size: 0.95em; margin-bottom: 18px; padding-bottom: 10px; }
        .cta-btn {
            display: inline-block;
            padding: 14px 30px;
            background: #ffffff;
            color: #0035af;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .cta-btn:hover { background: #2575fc; transform: translateY(-2px); color: #ffffff; }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            color: #64748b;
            font-size: 0.8em;
        }

        /* Gate Modal */
        .gate-overlay { 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,20,50,0.85); 
            backdrop-filter: blur(8px); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            z-index: 9999; 
            opacity: 0; 
            visibility: hidden; 
            transition: all 0.3s; 
        }
        .gate-overlay.visible { 
            opacity: 1; 
            visibility: visible; 
        }
        .gate-modal { 
            background: white; 
            border-radius: 16px; 
            max-width: 500px; 
            width: 90%; 
            max-height: 90vh; 
            overflow-y: auto; 
            box-shadow: 0 25px 80px rgba(0,0,0,0.4); 
            transform: translateY(20px); 
            transition: transform 0.3s; 
        }
        .gate-overlay.visible .gate-modal { 
            transform: translateY(0); 
        }
        .gate-m-header { 
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%); 
            padding: 30px 24px 24px; 
            text-align: center; 
            color: white; 
            position: relative; 
        }
        .gate-close { 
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
        .gate-close:hover { 
            background: rgba(255,255,255,0.3); 
            transform: scale(1.1); 
        }
        .gate-m-header h3 { 
            font-size: 18px;
            color:white; 
        }
        .gate-m-body { 
            padding: 28px; 
        }
        .gate-m-body h2 { 
            font-size: 22px; 
            color: #1e293b; 
            margin-bottom: 10px; 
        }
        .gate-m-body > p { 
            color: #64748b; 
            font-size: 14px; 
            margin-bottom: 20px; 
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
            font-size: 14px; 
            color: #334155; 
        }
        .gate-input-group { 
            margin-bottom: 16px; 
        }
        .gate-input-group label { 
            display: block; 
            font-size: 13px; 
            font-weight: 600; 
            color: #334155; 
            margin-bottom: 6px; 
        }
        .gate-input-group input { 
            width: 100%; 
            padding: 12px 14px; 
            border: 2px solid #e2e8f0; 
            border-radius: 8px; 
            font-size: 14px; 
            font-family: 'Segoe UI', sans-serif; 
        }
        .gate-input-group input:focus { 
            outline: none; 
            border-color: #003DA5; 
        }
        .gate-submit { 
            width: 100%; 
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%); 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 10px; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            margin-top: 8px; 
        }
        .gate-privacy { 
            font-size: 11px; 
            color: #94a3b8; 
            text-align: center; 
            margin-top: 16px; 
        }
        .gate-privacy a { 
            color: #003DA5; 
            text-decoration: none; 
        }

        /* Gravity Forms Styling in Modal */
        .gate-m-body .gform_wrapper {
            margin: 0 !important;
        }

        .gate-m-body .gform_body {
            padding: 0 !important;
        }

        .gate-m-body .gfield {
            margin-bottom: 16px !important;
            padding: 0 !important;
        }

        .gate-m-body .gfield_label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .gate-m-body .ginput_container input[type="text"],
        .gate-m-body .ginput_container input[type="email"],
        .gate-m-body .ginput_container input[type="tel"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.2s;
        }

        .gate-m-body .ginput_container input:focus {
            outline: none;
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .gate-m-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%) !important;
            color: white !important;
            border: none !important;
            padding: 14px !important;
            border-radius: 10px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            margin-top: 8px !important;
            transition: all 0.2s !important;
        }

        .gate-m-body .gform_button:hover {
            color: white !important;
        }

        .gate-m-body .gform_footer {
            padding: 0 !important;
            margin: 0 !important;
        }

        .gate-m-body .validation_error {
            display: none !important;
        }
        
        @media (max-width: 600px) {
            .content { padding: 25px 20px; }
            .header h1 { font-size: 1.5em; }
            .check-item { padding: 14px; }
            .gate-m-body { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-badge">SELF-ASSESSMENT TOOL</div>
            <h1>🔍 Indirect Spend Health Check</h1>
            <p>10 warning signs your indirect costs are out of control</p>
        </div>
        
        <div class="content">
            <div class="intro">
                <p><strong>Instructions:</strong> Check each statement that applies to your organization. Each checked item represents a common symptom of indirect procurement inefficiency—and potential savings leakage.</p>
            </div>
            
            <!-- Visibility Section -->
            <div class="checklist-section">
                <div class="section-header">
                    <span class="icon">👁️</span>
                    <h2>Spend Visibility</h2>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="visibility">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">We can't quickly report total spend by supplier, category, or plant</div>
                        <div class="implication">→ Indicates fragmented data and missed consolidation opportunities</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="visibility">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Different plants pay different prices for the same items</div>
                        <div class="implication">→ Typically 15-35% price variance exists without visibility</div>
                    </div>
                </div>
            </div>
            
            <!-- MRO Section -->
            <div class="checklist-section">
                <div class="section-header">
                    <span class="icon">🔧</span>
                    <h2>MRO & Maintenance</h2>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="mro">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Emergency/expedited purchases are common (more than 15% of MRO)</div>
                        <div class="implication">→ Emergency orders typically cost 40-100% more than planned purchases</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="mro">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">We have 200+ MRO suppliers (or don't know the count)</div>
                        <div class="implication">→ Best-in-class companies have 50-75 per $100M spend</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="mro">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Maintenance supervisors have "their" preferred suppliers regardless of price</div>
                        <div class="implication">→ Relationship buying bypasses negotiated contracts</div>
                    </div>
                </div>
            </div>
            
            <!-- Contracts Section -->
            <div class="checklist-section">
                <div class="section-header">
                    <span class="icon">📋</span>
                    <h2>Contracts & Compliance</h2>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="contracts">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">We've had contracts auto-renew that we intended to renegotiate</div>
                        <div class="implication">→ Missed renewal windows cost 5-15% vs. competitive rebid</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="contracts">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Many indirect purchases bypass the procurement process entirely</div>
                        <div class="implication">→ Maverick spend typically runs 10-25% higher than contracted</div>
                    </div>
                </div>
            </div>
            
            <!-- Process Section -->
            <div class="checklist-section">
                <div class="section-header">
                    <span class="icon">⚙️</span>
                    <h2>Process & Technology</h2>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="process">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Employees order from wherever is convenient rather than preferred suppliers</div>
                        <div class="implication">→ No guided buying means lost volume leverage</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="process">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">Indirect invoices are processed manually with frequent errors</div>
                        <div class="implication">→ Manual processing costs $15-25 per invoice vs. $2-5 automated</div>
                    </div>
                </div>
                <div class="check-item" onclick="toggleCheck(this)" data-category="process">
                    <div class="checkbox"></div>
                    <div class="check-content">
                        <div class="question">We don't know our total indirect spend within 10% accuracy</div>
                        <div class="implication">→ You can't manage what you can't measure</div>
                    </div>
                </div>
            </div>

            <!-- Show Results Button - Initially Disabled -->
            <button class="show-results-btn" id="showResultsBtn" onclick="showResultsGate()" disabled>Show Results</button>
            
            <!-- Score Section - Hidden until form submitted -->
            <div class="score-section" id="scoreSection">
                <div class="score-display"><span id="scoreCount">0</span>/10</div>
                <div class="score-label">Warning Signs Present</div>
                
                <div class="score-interpretation" id="interpretation">
                    Click the statements above that apply to your organization
                </div>
                
                <div class="results-breakdown" id="breakdown">
                    <h4>Breakdown by Area:</h4>
                    <div class="result-bar">
                        <span class="label">Visibility</span>
                        <div class="bar"><div class="fill" id="bar-visibility" style="width: 0%;"></div></div>
                        <span class="count" id="count-visibility">0/2</span>
                    </div>
                    <div class="result-bar">
                        <span class="label">MRO</span>
                        <div class="bar"><div class="fill" id="bar-mro" style="width: 0%;"></div></div>
                        <span class="count" id="count-mro">0/3</span>
                    </div>
                    <div class="result-bar">
                        <span class="label">Contracts</span>
                        <div class="bar"><div class="fill" id="bar-contracts" style="width: 0%;"></div></div>
                        <span class="count" id="count-contracts">0/2</span>
                    </div>
                    <div class="result-bar">
                        <span class="label">Process</span>
                        <div class="bar"><div class="fill" id="bar-process" style="width: 0%;"></div></div>
                        <span class="count" id="count-process">0/3</span>
                    </div>
                </div>
                <div class="cta-section">
                <h3>📊 Want to Quantify the Opportunity?</h3>
                <p>Get a free spend analysis to calculate your specific savings potential</p>
                <a href="https://staging.zycus.com/contact-us" class="cta-btn">Request Free Analysis →</a>
            </div>
            </div>
            
            <!-- CTA -->
            
        </div>
        
        <!--<div class="footer">-->
        <!--    <strong>Powered by Zycus</strong> — AI-Powered Procurement for Mid-Market Manufacturers<br>-->
        <!--    www.zycus.com-->
        <!--</div>-->
    </div>
    
    <!-- Lead Capture Gate with Gravity Form 318 -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-m-header">
                <button class="gate-close" onclick="closeGate()">×</button>
                <h3>🔍 Indirect Spend Health Check</h3>
            </div>
            <div class="gate-m-body">
                <h2>Your Assessment Is Ready!</h2>
                <p>Enter your details to see your detailed health check results and savings potential.</p>
                <div class="gate-benefits">
                    <div class="gate-benefit"><span>📊</span><span>Detailed breakdown by category</span></div>
                    <div class="gate-benefit"><span>💰</span><span>Estimated savings potential</span></div>
                    <div class="gate-benefit"><span>📧</span><span>Personalized recommendations</span></div>
                </div>

                <?php echo do_shortcode('[gravityform id="318" title="false" description="false" ajax="true"]'); ?>

                <form onsubmit="submitGateForm(event)" style="display:none;">
                    <div class="gate-input-group"><label>Name *</label><input type="text" id="gateName" required placeholder="John Smith"></div>
                    <div class="gate-input-group"><label>Work Email *</label><input type="email" id="gateEmail" required placeholder="john@company.com"></div>
                    <div class="gate-input-group"><label>Company *</label><input type="text" id="gateCompany" required placeholder="Acme Manufacturing"></div>
                    <button type="submit" class="gate-submit">See My Results →</button>
                </form>

                <p class="gate-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://staging.zycus.com/privacy-policy">Privacy Policy</a></p>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const categoryMax = { visibility: 2, mro: 3, contracts: 2, process: 3 };
        const categoryCounts = { visibility: 0, mro: 0, contracts: 0, process: 0 };
        let pendingScore = null;
        
        function checkGateBypass() {
            const params = new URLSearchParams(window.location.search);
            // Bypass gate if specific URL parameters are present
            if (params.get('source') === 'ebook' || params.get('utm_source') === 'ebook') return true;
            if (params.get('bypass') === 'true') return true;
            // Check if user has already submitted the form (stored in sessionStorage)
            if (sessionStorage.getItem('zycus_healthcheck_access')) return true;
            return false;
        }
        
        function showGate() { 
            document.getElementById('gateOverlay').classList.add('visible'); 
            document.body.style.overflow = 'hidden';
        }
        
        function closeGate() { 
            document.getElementById('gateOverlay').classList.remove('visible'); 
            document.body.style.overflow = 'auto';
        }
        
        function hideGate() { 
            closeGate(); 
        }
        
        function submitGateForm(e) {
            e.preventDefault();
            const formData = { 
                name: document.getElementById('gateName').value, 
                email: document.getElementById('gateEmail').value, 
                company: document.getElementById('gateCompany').value,
                score: pendingScore || 0,
                timestamp: new Date().toISOString() 
            };
            console.log('Lead captured:', formData);
            sessionStorage.setItem('zycus_healthcheck_access', 'true');
            hideGate();
            revealResults();
        }
        
        function checkAllCategoriesSelected() {
            // Check if at least one checkbox is selected from each category
            const categories = ['visibility', 'mro', 'contracts', 'process'];
            const allCategoriesHaveSelection = categories.every(category => categoryCounts[category] > 0);
            
            // Enable or disable the button
            const showResultsBtn = document.getElementById('showResultsBtn');
            showResultsBtn.disabled = !allCategoriesHaveSelection;
        }
        
        function toggleCheck(element) {
            element.classList.toggle('checked');
            const category = element.dataset.category;
            
            if (element.classList.contains('checked')) {
                categoryCounts[category]++;
            } else {
                categoryCounts[category]--;
            }
            
            // Update the count
            const total = Object.values(categoryCounts).reduce((a, b) => a + b, 0);
            pendingScore = total;
            
            // Check if button should be enabled
            checkAllCategoriesSelected();
        }
        
        function showResultsGate() {
            // Calculate current score
            const total = Object.values(categoryCounts).reduce((a, b) => a + b, 0);
            pendingScore = total;
            
            // Check if gate should be bypassed
            if (!checkGateBypass()) {
                // Show gate modal
                showGate();
            } else {
                // Gate already bypassed, show results directly
                revealResults();
            }
        }
        
        function revealResults() {
            const total = pendingScore || 0;
            
            document.getElementById('scoreCount').textContent = total;
            
            const interpretation = document.getElementById('interpretation');
            const breakdown = document.getElementById('breakdown');
            const scoreSection = document.getElementById('scoreSection');
            
            // Show score section
            scoreSection.classList.add('visible');
            
            if (total === 0) {
                interpretation.className = 'score-interpretation green';
                interpretation.innerHTML = '<strong>✓ Excellent:</strong> You haven\'t identified any warning signs. Your indirect spend management appears to be in good shape!';
                breakdown.style.display = 'block';
            } else {
                breakdown.style.display = 'block';
                
                // Update bars
                for (const [cat, count] of Object.entries(categoryCounts)) {
                    const max = categoryMax[cat];
                    const pct = (count / max) * 100;
                    document.getElementById(`bar-${cat}`).style.width = pct + '%';
                    document.getElementById(`count-${cat}`).textContent = `${count}/${max}`;
                }
                
                if (total <= 2) {
                    interpretation.className = 'score-interpretation green';
                    interpretation.innerHTML = '<strong>✓ Good Shape:</strong> You\'re ahead of most manufacturers. Focus on continuous improvement and maintaining best practices.';
                } else if (total <= 5) {
                    interpretation.className = 'score-interpretation yellow';
                    interpretation.innerHTML = '<strong>⚠️ Moderate Risk:</strong> There\'s likely <strong>8-12% savings</strong> hiding in your indirect spend. Targeted improvements in your weak areas could yield significant returns.';
                } else {
                    interpretation.className = 'score-interpretation red';
                    interpretation.innerHTML = '<strong>🚨 Significant Opportunity:</strong> Your symptoms suggest <strong>15-20%+ savings potential</strong>. Most manufacturers at this level find quick wins in MRO consolidation and spend visibility.';
                }
            }
            
            // Scroll to results with a small delay
            setTimeout(function() {
                scoreSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
            
            // Store in sessionStorage to bypass gate on future clicks
            sessionStorage.setItem('zycus_healthcheck_access', 'true');
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 318) {
                console.log("GF 318 confirmation callback fired!");
                
                // Close gate
                hideGate();
                
                // Display the stored results
                revealResults();
            }
        });

        // Close modal on overlay click (outside the modal)
        document.getElementById('gateOverlay').addEventListener('click', function(e) {
            if (e.target === document.getElementById('gateOverlay')) {
                closeGate();
            }
        });
    </script>
</body>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>