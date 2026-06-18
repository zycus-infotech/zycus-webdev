<?php
/*
Template Name: Total Cost of Ownership
Description: Custom page template for Total Cost of Ownership Calculator
*/
get_header(); // This includes the header.php file
?>
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Cost of Ownership Calculator | Home Healthcare Procurement</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; color: #1e293b; }
        .header { background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%); color: white; padding: 25px 20px; text-align: center; }
        .header h1 { font-size: 35px;   margin-bottom: 6px;padding-top: 100px;  color: white;font-weight: 600;}
        .header p { opacity: 0.9; font-size: 14px; }
        .container { max-width: 1000px; margin: 0 auto; padding: 25px 20px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
        .card { background: white; border-radius: 12px; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card h3 { color: #003DA5; font-size: 16px; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid #e9ecef; }
        .input-group { margin-bottom: 16px; }
        .input-group label { display: block; font-size: 13px; font-weight: 600; color: #444; margin-bottom: 5px; }
        .input-group .helper { font-size: 11px; color: #888; margin-bottom: 5px; }
        .input-group input, .input-group select { width: 100%; padding: 10px 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'DM Sans', sans-serif; }
        .input-group input:focus, .input-group select:focus { border-color: #00C7B1; outline: none; }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .calc-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #2575fc, #003da5); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 30px; }
        .calc-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,199,177,0.3);color: white; }
        
        /* Results Panel - Hidden by default */
        .results-panel { 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.08); 
            overflow: hidden; 
            margin-top: 25px; 
            display: none; 
        }
        .results-panel.visible { 
            display: block; 
            animation: fadeIn 0.4s ease; 
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .results-header { background: linear-gradient(135deg, #003DA5, #00C7B1); color: white; padding: 25px; text-align: center; margin-top: 20px; }
        .results-header h2 { color: white;  font-size: 20px;  padding: 10px 0px 20px 0px;  font-weight: 600;}
        .big-number { font-size: 46px; font-weight: 700; color: white;padding-bottom: 14px; }
        .big-label { font-size: 13px; opacity: 0.9; }
        .results-body { padding: 25px; }
        .comparison-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .comparison-box { background: #f8f9fa; border-radius: 10px; padding: 18px; text-align: center; }
        .comparison-box.current { border: 2px solid #dc3545; }
        .comparison-box.zycus { border: 2px solid #00C7B1; }
        .comparison-box .label { font-size: 12px; color: #666; margin-bottom: 5px; text-transform: uppercase; }
        .comparison-box .value { font-size: 28px; font-weight: 700; }
        .comparison-box.current .value { color: #dc3545; }
        .comparison-box.zycus .value { color: #00C7B1; }
        .breakdown { margin-top: 20px; }
        .breakdown h4 { color: #003DA5; font-size: 14px; margin-bottom: 12px; }
        .breakdown-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
        .breakdown-item:last-child { border-bottom: none; }
        .breakdown-item .label { color: #555; }
        .breakdown-item .values { display: flex; gap: 30px; }
        .breakdown-item .current { color: #dc3545; font-weight: 600; min-width: 80px; text-align: right; }
        .breakdown-item .future { color: #00C7B1; font-weight: 600; min-width: 80px; text-align: right; }
        .roi-box { background: linear-gradient(135deg, #e8f5f3, #d4f1ed); border: 1px solid #00C7B1; border-radius: 10px; padding: 20px; margin-top: 20px; text-align: center; }
        .roi-box h4 { color: #003DA5; font-size: 20px; margin-bottom: 10px; }
        .roi-box .roi-value { font-size: 38px; font-weight: 700; color: #00C7B1;    margin: 10px 0px 10px 0px; }
        .roi-box .roi-label { font-size: 14px; color: #666; }
        .payback { display: flex; justify-content: center; gap: 40px; margin-top: 15px; }
        .payback-item { text-align: center; }
        .payback-item .value { font-size: 24px; font-weight: 700; color: #003DA5; }
        .payback-item .label { font-size: 14px; color: #666; }
        .cta { background: linear-gradient(135deg, #003DA5, #002266); border-radius: 10px; padding: 20px; text-align: center; color: white; margin-top: 20px; }
        .cta h4 { font-size: 19px; margin-bottom: 8px; color:white; }
        .cta p { font-size: 15px; opacity: 0.9; padding-bottom: 12px; }
        .cta-btn { display: inline-block; padding: 10px 22px; background: white; color: #003da5!important; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; }
        .footer { text-align: center; padding: 20px; color: #888; font-size: 12px; }
        
        /* Gate Modal */
        .gate-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,20,50,0.85); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .gate-overlay.visible { opacity: 1; visibility: visible; }
        .gate-modal { background: white; border-radius: 16px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 80px rgba(0,0,0,0.4); transform: translateY(20px); transition: transform 0.3s; }
        .gate-overlay.visible .gate-modal { transform: translateY(0); }
        .gate-m-header { background: linear-gradient(135deg, #003DA5, #00C7B1); padding: 30px 24px 24px; text-align: center; color: white; position: relative; }
        .gate-close { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 24px; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .gate-close:hover { background: rgba(255,255,255,0.3); transform: scale(1.1); }
        .gate-m-header h3 { font-size: 18px;color:white; }
        .gate-m-body { padding: 28px; }
        .gate-m-body h2 { font-size: 22px; color: #1e293b; margin-bottom: 10px; }
        .gate-m-body > p { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        .gate-benefits { background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 24px; }
        .gate-benefit { display: flex; align-items: center; gap: 12px; padding: 8px 0; font-size: 14px; color: #334155; }
        .gate-input-group { margin-bottom: 16px; }
        .gate-input-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .gate-input-group input { width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'DM Sans', sans-serif; }
        .gate-input-group input:focus { outline: none; border-color: #00C7B1; }
        .gate-submit { width: 100%; background: linear-gradient(135deg, #00C7B1, #00a89d); color: white; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        .gate-privacy { font-size: 11px; color: #94a3b8; text-align: center; margin-top: 16px; }
        .gate-privacy a { color: #003da5; text-decoration: none; }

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
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-m-body .ginput_container input:focus {
            outline: none;
            border-color: #00C7B1;
            box-shadow: 0 0 0 3px rgba(0, 199, 177, 0.15);
        }

        .gate-m-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #2575fc, #003da5) !important;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Total Cost of Ownership Calculator</h1>
        <p>Compare your current procurement costs vs. unified platform</p>
    </div>
    <div class="container">
        <div class="grid">
            <div class="card">
                <h3>📊 Organization Profile</h3>
                <div class="input-group"><label>Annual Revenue</label>
                    <select id="revenue"><option value="100">$100M - $150M</option><option value="175">$150M - $200M</option><option value="250" selected>$200M - $300M</option><option value="400">$300M - $500M</option><option value="625">$500M - $750M</option></select>
                </div>
                <div class="input-row">
                    <div class="input-group"><label>Service Territories</label><div class="helper">No. of territories</div><input type="number" id="territories" value="50" min="10" max="200"></div>
                    <div class="input-group"><label>Addressable Spend ($M)</label><div class="helper">Non-labor procurement</div><input type="number" id="spend" value="12" min="2" max="50" step="0.5"></div>
                </div>
            </div>
            <div class="card">
                <h3>🧾 Invoice Processing</h3>
                <div class="input-row">
                    <div class="input-group"><label>Invoices/Month</label><div class="helper">No. of invoices</div><input type="number" id="invoices" value="2000" min="500" max="15000"></div>
                    <div class="input-group"><label>Cost per Invoice ($)</label><div class="helper">Manual: $12-15</div><input type="number" id="invoiceCost" value="14" min="8" max="20"></div>
                </div>
                <div class="input-row">
                    <div class="input-group"><label>AP Team Size (FTEs)</label><input type="number" id="apTeam" value="4" min="1" max="20"></div>
                    <div class="input-group"><label>Avg Salary + Benefits ($K)</label><input type="number" id="apSalary" value="55" min="40" max="80"></div>
                </div>
            </div>
            <div class="card">
                <h3>📄 Contracts & Compliance</h3>
                <div class="input-row">
                    <div class="input-group"><label>Active Contracts</label><input type="number" id="contracts" value="75" min="20" max="300"></div>
                    <div class="input-group"><label>Hours/Week on Compliance</label><input type="number" id="complianceHours" value="15" min="5" max="40"></div>
                </div>
                <div class="input-group"><label>Annual Audit Prep (Hours)</label><div class="helper">Total hours across staff</div><input type="number" id="auditHours" value="160" min="40" max="500"></div>
            </div>
            <div class="card">
                <h3>💸 Leakage & Risk</h3>
                <div class="input-row">
                    <div class="input-group"><label>Duplicate Invoice Rate (%)</label><div class="helper">Industry: 2-5%</div><input type="number" id="duplicateRate" value="3" min="1" max="8" step="0.5"></div>
                    <div class="input-group"><label>Off-Contract Spend (%)</label><input type="number" id="offContract" value="35" min="10" max="60"></div>
                </div>
                <div class="input-group"><label>Contract Leakage Rate (%)</label><div class="helper">Paying above contracted</div><input type="number" id="leakage" value="5" min="2" max="10" step="0.5"></div>
            </div>
        </div>
        <button class="calc-btn" onclick="showResults()">Calculate Total Cost of Ownership</button>
        
        <!-- Results Panel - Hidden until form submitted -->
        <div class="results-panel" id="results">
            <div class="results-header">
                <h2>3-Year Total Cost of Ownership Comparison</h2>
                <div class="big-number" id="totalSavings">$0</div>
                <div class="big-label">Estimated 3-Year Savings</div>
            </div>
            <div class="results-body">
                <div class="comparison-grid">
                    <div class="comparison-box current"><div class="label">Current State (3-Year)</div><div class="value" id="currentTCO">$0</div></div>
                    <div class="comparison-box zycus"><div class="label">With Zycus (3-Year)</div><div class="value" id="zycusTCO">$0</div></div>
                </div>
                <div class="breakdown">
                    <h4>Cost Breakdown (Annual)</h4>
                    <div class="breakdown-item"><span class="label"></span><div class="values"><span class="current">Current</span><span class="future">With Zycus</span></div></div>
                    <div class="breakdown-item"><span class="label">Invoice Processing</span><div class="values"><span class="current" id="invCurrent">$0</span><span class="future" id="invFuture">$0</span></div></div>
                    <div class="breakdown-item"><span class="label">Duplicate Payments</span><div class="values"><span class="current" id="dupCurrent">$0</span><span class="future" id="dupFuture">$0</span></div></div>
                    <div class="breakdown-item"><span class="label">Contract Leakage</span><div class="values"><span class="current" id="leakCurrent">$0</span><span class="future" id="leakFuture">$0</span></div></div>
                    <div class="breakdown-item"><span class="label">Off-Contract Premium</span><div class="values"><span class="current" id="offCurrent">$0</span><span class="future" id="offFuture">$0</span></div></div>
                    <div class="breakdown-item"><span class="label">Manual Labor</span><div class="values"><span class="current" id="laborCurrent">$0</span><span class="future" id="laborFuture">$0</span></div></div>
                    <div class="breakdown-item"><span class="label">Platform Investment</span><div class="values"><span class="current">$0</span><span class="future" id="platformCost">$0</span></div></div>
                </div>
                <div class="roi-box">
                    <h4>Return on Investment</h4>
                    <div class="roi-value" id="roiPercent">0%</div>
                    <div class="roi-label">3-Year ROI</div>
                    <div class="payback">
                        <div class="payback-item"><div class="value" id="paybackMonths">0</div><div class="label">Months to Payback</div></div>
                        <div class="payback-item"><div class="value" id="year1Savings">$0</div><div class="label">Year 1 Net Savings</div></div>
                    </div>
                </div>
                <div class="cta"><h4>Ready to Reduce Your TCO?</h4><p>Get a personalized ROI analysis for your organization</p><a href="https://staging.zycus.com/contact-us" class="cta-btn">Request Consultation →</a></div>
            </div>
        </div>
    </div>
     
    
    <!-- Lead Capture Gate with Gravity Form 316 -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-m-header">
                <button class="gate-close" onclick="closeGate()">×</button>
                <h3>🏥 TCO Calculator</h3>
            </div>
            <div class="gate-m-body">
                <h2>Your Results Are Ready!</h2>
                <p>Enter your details to unlock your 3-year TCO analysis and ROI breakdown.</p>
                <div class="gate-benefits">
                    <div class="gate-benefit"><span>📊</span><span>3-year cost comparison</span></div>
                    <div class="gate-benefit"><span>💰</span><span>ROI and payback analysis</span></div>
                    <div class="gate-benefit"><span>📧</span><span>CFO-ready summary report</span></div>
                </div>

                <?php echo do_shortcode('[gravityform id="316" title="false" description="false" ajax="true"]'); ?>

                <form onsubmit="submitGateForm(event)" style="display:none;">
                    <div class="gate-input-group"><label>Name *</label><input type="text" id="gateName" required placeholder="Jane Smith"></div>
                    <div class="gate-input-group"><label>Work Email *</label><input type="email" id="gateEmail" required placeholder="jane@homehealth.com"></div>
                    <div class="gate-input-group"><label>Job Title *</label><input type="text" id="gateTitle" required placeholder="CFO / VP Finance"></div>
                    <button type="submit" class="gate-submit">See My Results →</button>
                </form>

                <p class="gate-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://staging.zycus.com/privacy-policy">Privacy Policy</a></p>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function checkGateBypass() {
            const params = new URLSearchParams(window.location.search);
            // Bypass gate if specific URL parameters are present
            if (params.get('source') === 'ebook' || params.get('utm_source') === 'ebook') return true;
            if (params.get('bypass') === 'true') return true;
            // Check if user has already submitted the form (stored in sessionStorage)
            if (sessionStorage.getItem('zycus_tco_access')) return true;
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
        
        let pendingResults = null;
        
        function submitGateForm(e) {
            e.preventDefault();
            const formData = { 
                name: document.getElementById('gateName').value, 
                email: document.getElementById('gateEmail').value, 
                title: document.getElementById('gateTitle').value, 
                savings: pendingResults ? pendingResults.savings3Year : 0, 
                timestamp: new Date().toISOString() 
            };
            console.log('Lead captured:', formData);
            sessionStorage.setItem('zycus_tco_access', 'true');
            hideGate();
            revealResults();
        }
        
        function formatCurrency(num) { 
            if (num >= 1000000) return '$' + (num/1000000).toFixed(1) + 'M'; 
            if (num >= 1000) return '$' + Math.round(num/1000) + 'K'; 
            return '$' + Math.round(num); 
        }
        
        function calculate() {
            const territories = parseInt(document.getElementById('territories').value);
            const spend = parseFloat(document.getElementById('spend').value) * 1000000;
            const invoices = parseInt(document.getElementById('invoices').value);
            const invoiceCost = parseFloat(document.getElementById('invoiceCost').value);
            const complianceHours = parseInt(document.getElementById('complianceHours').value);
            const auditHours = parseInt(document.getElementById('auditHours').value);
            const duplicateRate = parseFloat(document.getElementById('duplicateRate').value) / 100;
            const offContract = parseFloat(document.getElementById('offContract').value) / 100;
            const leakage = parseFloat(document.getElementById('leakage').value) / 100;
            const contractCoverage = 1 - offContract;
            
            // Current State Costs
            const invCostCurrent = invoices * 12 * invoiceCost;
            const dupCostCurrent = spend * duplicateRate;
            const leakCostCurrent = spend * contractCoverage * leakage;
            const offPremiumCurrent = spend * offContract * 0.12;
            const laborCostCurrent = (complianceHours * 52 + auditHours) * 45;
            const currentAnnual = invCostCurrent + dupCostCurrent + leakCostCurrent + offPremiumCurrent + laborCostCurrent;
            
            // Future State Costs (With Zycus)
            const invCostFuture = invoices * 12 * 4;
            const dupCostFuture = spend * duplicateRate * 0.1;
            const leakCostFuture = spend * contractCoverage * leakage * 0.3;
            const offPremiumFuture = spend * offContract * 0.04;
            const laborCostFuture = laborCostCurrent * 0.25;
            const platformAnnual = 80000 + (territories * 500) + (spend / 1000000 * 3000);
            const futureAnnual = invCostFuture + dupCostFuture + leakCostFuture + offPremiumFuture + laborCostFuture + platformAnnual;
            
            // 3-Year Calculations
            const current3Year = currentAnnual * 3;
            const future3Year = futureAnnual * 3;
            const savings3Year = current3Year - future3Year;
            const investment3Year = platformAnnual * 3;
            const roi = ((savings3Year + investment3Year) / investment3Year - 1) * 100;
            const annualSavings = currentAnnual - futureAnnual;
            const paybackMonths = Math.ceil((platformAnnual / annualSavings) * 12);
            const year1Net = annualSavings - platformAnnual;
            
            return { 
                invCostCurrent, invCostFuture, 
                dupCostCurrent, dupCostFuture, 
                leakCostCurrent, leakCostFuture, 
                offPremiumCurrent, offPremiumFuture, 
                laborCostCurrent, laborCostFuture, 
                platformAnnual, 
                current3Year, future3Year, savings3Year, 
                roi, paybackMonths, year1Net 
            };
        }
        
        function revealResults() {
            if (!pendingResults) return;
            
            const r = pendingResults;
            
            // Populate all result values
            document.getElementById('totalSavings').textContent = formatCurrency(r.savings3Year);
            document.getElementById('currentTCO').textContent = formatCurrency(r.current3Year);
            document.getElementById('zycusTCO').textContent = formatCurrency(r.future3Year);
            document.getElementById('invCurrent').textContent = formatCurrency(r.invCostCurrent);
            document.getElementById('invFuture').textContent = formatCurrency(r.invCostFuture);
            document.getElementById('dupCurrent').textContent = formatCurrency(r.dupCostCurrent);
            document.getElementById('dupFuture').textContent = formatCurrency(r.dupCostFuture);
            document.getElementById('leakCurrent').textContent = formatCurrency(r.leakCostCurrent);
            document.getElementById('leakFuture').textContent = formatCurrency(r.leakCostFuture);
            document.getElementById('offCurrent').textContent = formatCurrency(r.offPremiumCurrent);
            document.getElementById('offFuture').textContent = formatCurrency(r.offPremiumFuture);
            document.getElementById('laborCurrent').textContent = formatCurrency(r.laborCostCurrent);
            document.getElementById('laborFuture').textContent = formatCurrency(r.laborCostFuture);
            document.getElementById('platformCost').textContent = formatCurrency(r.platformAnnual);
            document.getElementById('roiPercent').textContent = Math.round(r.roi) + '%';
            document.getElementById('paybackMonths').textContent = r.paybackMonths;
            document.getElementById('year1Savings').textContent = formatCurrency(r.year1Net);
            
            // Show results section with animation
            document.getElementById('results').classList.add('visible');
            
            // Scroll to results after a small delay
            setTimeout(function() {
                document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
            
            // Store in sessionStorage to bypass gate on future clicks
            sessionStorage.setItem('zycus_tco_access', 'true');
        }
        
        function showResults() {
            // Calculate and store results
            pendingResults = calculate();
            
            // Check if gate should be bypassed (first time vs subsequent clicks)
            if (!checkGateBypass()) { 
                // First time - show gate
                showGate(); 
                return; 
            }
            
            // Subsequent clicks after form submitted - show results directly
            revealResults();
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 316) {
                console.log("GF 316 confirmation callback fired!");
                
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