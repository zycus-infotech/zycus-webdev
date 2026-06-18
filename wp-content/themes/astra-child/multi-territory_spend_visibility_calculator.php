<?php
/*
Template Name: Multi-Territory Spend Visibility
Description: Custom page template for Multi-Territory Spend Visibility Calculator
*/
get_header(); // This includes the header.php file
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Territory Spend Visibility Calculator | Home Healthcare</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; color: #1e293b; }
        .header { background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%); color: white; padding: 80px 20px; text-align: center; }
        .header h1 { font-size: 35px; margin-bottom: 6px; color: white; font-weight: 600;padding-top: 60px;}
        .header p { opacity: 0.9; font-size: 14px; }
        .container { max-width: 900px; margin: 0 auto; padding: 30px 20px; }
        .card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card h3 { color: #003DA5; font-size: 17px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #e9ecef; display: flex; align-items: center; gap: 10px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 700px) { .grid { grid-template-columns: 1fr; } }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; font-size: 13px; font-weight: 600; color: #444; margin-bottom: 6px; }
        .input-group .helper { font-size: 11px; color: #888; margin-bottom: 6px; }
        .input-group input, .input-group select { width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; font-family: 'DM Sans', sans-serif; }
        .input-group input:focus, .input-group select:focus { border-color: #00C7B1; outline: none; box-shadow: 0 0 0 3px rgba(0,199,177,0.15); }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .calc-btn { width: 100%; padding: 16px; background:linear-gradient(135deg, #2575fc 0%, #003da5 100%); color: white; border: none; border-radius: 10px; font-size: 17px; font-weight: 600; cursor: pointer; margin-top: 10px; margin-bottom: 40px;  }
        .calc-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,199,177,0.35);color: white; }
        .results-section { 
    display: none;
    opacity: 0; 
    transform: translateY(20px); 
    transition: all 0.4s ease; 
    pointer-events: none; 
}
.results-section.visible { 
    display: block;
    opacity: 1; 
    transform: translateY(0); 
    pointer-events: auto; 
}
        .results-section.visible { opacity: 1; transform: translateY(0); pointer-events: auto; }
        .results-hero { background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%); border-radius: 14px; padding: 30px; color: white; text-align: center; margin-bottom: 20px; }
        .results-hero .label { font-size: 14px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .results-hero .value { font-size: 48px; font-weight: 700; }
        .results-hero .subtitle { font-size: 15px; opacity: 0.9; margin-top: 8px; }
        .results-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
        @media (max-width: 700px) { .results-grid { grid-template-columns: 1fr; } }
        .result-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; text-align: center; }
        .result-card .label { font-size: 12px; color: #64748b; text-transform: uppercase; margin-bottom: 6px; }
        .result-card .value { font-size: 24px; font-weight: 700; color: #003DA5; }
        .result-card .note { font-size: 12px; color: #94a3b8; margin-top: 4px; }
        .breakdown { background: white; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-top: 20px; }
        .breakdown-header { background: #f8fafc; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
        .breakdown-header h4 { color: #003DA5; font-size: 15px; }
        .breakdown-body { padding: 20px; }
        .breakdown-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .breakdown-item:last-child { border-bottom: none; }
        .breakdown-item .label { color: #555; font-size: 14px; }
        .breakdown-item .value { color: #00C7B1; font-weight: 600; font-size: 14px; }
        .breakdown-item.total { background: #f0f7ff; margin: 0 -20px; padding: 12px 20px; border-top: 2px solid #003DA5; }
        .breakdown-item.total .label, .breakdown-item.total .value { color: #003DA5; font-weight: 700; }
        .insight-box { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 1px solid #f59e0b; border-radius: 10px; padding: 16px; margin-top: 20px; }
        .insight-box h5 { color: #92400e; font-size: 14px; margin-bottom: 8px; }
        .insight-box p { color: #78350f; font-size: 13px; line-height: 1.5; }
        .cta-section { background: linear-gradient(135deg, #003DA5 0%, #002266 100%); border-radius: 12px; padding: 25px; text-align: center; color: white; margin-top: 25px; }
        .cta-section h4 { font-size: 18px; margin-bottom: 8px;color: white; }
        .cta-section p { opacity: 0.9; margin-bottom: 15px; font-size: 14px; }
        .cta-btn { display: inline-block; padding: 12px 28px; background: #ffffff; color: #003da5; text-decoration: none; border-radius: 8px; font-weight: 600; margin-top:10px;}
        .footer { text-align: center; padding: 25px; color: #888; font-size: 12px; }
        
        /* Gate */
        .gate-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,20,50,0.85); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; z-index: 9999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .gate-overlay.visible { opacity: 1; visibility: visible; }
        .gate-modal { background: white; border-radius: 16px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 80px rgba(0,0,0,0.4); transform: translateY(20px); transition: transform 0.3s; }
        .gate-overlay.visible .gate-modal { transform: translateY(0); }
        .gate-header { background: linear-gradient(135deg, #003DA5 0%, #00C7B1 100%); padding: 30px 24px 24px; text-align: center; color: white; position: relative; }
        .gate-close { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.2); border: none; color: white; font-size: 24px; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .gate-close:hover { background: rgba(255,255,255,0.3); transform: scale(1.1); }
        .gate-header h3 { font-size: 18px;color: white; }
        .gate-body { padding: 28px; }
        .gate-body h2 { font-size: 22px; color: #1e293b; margin-bottom: 10px; }
        .gate-body > p { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        .gate-benefits { background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 24px; }
        .gate-benefit { display: flex; align-items: center; gap: 12px; padding: 8px 0; font-size: 14px; color: #334155; }
        .gate-input-group { margin-bottom: 16px; }
        .gate-input-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .gate-input-group input { width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'DM Sans', sans-serif; }
        .gate-input-group input:focus { outline: none; border-color: #00C7B1; }
        .gate-submit { width: 100%; background: linear-gradient(135deg, #00C7B1 0%, #00a89d 100%); color: white; border: none; padding: 14px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        .gate-privacy { font-size: 11px; color: #94a3b8; text-align: center; margin-top: 16px; }
        .gate-privacy a { color: #00C7B1; text-decoration: none; }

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
            font-size: 13px;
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
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-body .ginput_container input:focus {
            outline: none;
            border-color: #00C7B1;
            box-shadow: 0 0 0 3px rgba(0, 199, 177, 0.15);
        }

        .gate-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #00C7B1 0%, #00a89d 100%) !important;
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

        .gate-body .gform_button:hover {
            color: white !important;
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
    <div class="header">
        <h1>Multi-Territory Spend Visibility Calculator</h1>
        <p>Quantify savings from consolidated procurement visibility</p>
    </div>
    <div class="container">
        <div class="grid">
            <div class="card">
                <h3>🏢 Organization Profile</h3>
                <div class="input-group"><label>Annual Revenue</label>
                    <select id="revenue"><option value="100">$100M - $150M</option><option value="175">$150M - $200M</option><option value="250" selected>$200M - $300M</option><option value="400">$300M - $500M</option><option value="625">$500M - $750M</option></select>
                </div>
                <div class="input-row">
                    <div class="input-group"><label>Service Territories</label><div class="helper">No of territories</div><input type="number" id="territories" value="50" min="10" max="200"></div>
                    <div class="input-group"><label>Current Spend Visibility (%)</label><div class="helper">% of spend you can see today</div><input type="number" id="visibility" value="35" min="0" max="100"></div>
                </div>
            </div>
            <div class="card">
                <h3>📄 Contract & Vendor Data</h3>
                <div class="input-row">
                    <div class="input-group"><label>Contract Coverage (%)</label><input type="number" id="contractCoverage" value="45" min="0" max="100"></div>
                    <div class="input-group"><label>Active Suppliers</label><input type="number" id="suppliers" value="120" min="20" max="500"></div>
                </div>
                <div class="input-group"><label>Addressable Spend ($M)</label><div class="helper">Non-labor procurement</div><input type="number" id="spend" value="12" min="2" max="50" step="0.5"></div>
            </div>
            <div class="card">
                <h3>🧾 Invoice Processing</h3>
                <div class="input-row">
                    <div class="input-group"><label>Invoices per Month</label><input type="number" id="invoices" value="2000" min="500" max="15000"></div>
                    <div class="input-group"><label>AP Team Size (FTEs)</label><input type="number" id="apTeam" value="4" min="1" max="20"></div>
                </div>
                <div class="input-row">
                    <div class="input-group"><label>Manual Hours/Week</label><div class="helper"> no of hours/weeks</div><input type="number" id="manualHours" value="25" min="5" max="80"></div>
                    <div class="input-group"><label>Duplicate Invoice Rate (%)</label><div class="helper">Industry: 2-5%</div><input type="number" id="duplicateRate" value="3" min="0.5" max="8" step="0.5"></div>
                </div>
            </div>
            <div class="card">
                <h3>⚠️ Risk & Leakage</h3>
                <div class="input-row">
                    <div class="input-group"><label>Off-Contract Spend (%)</label><input type="number" id="offContract" value="35" min="10" max="60"></div>
                    <div class="input-group"><label>Contract Leakage (%)</label><input type="number" id="leakage" value="5" min="2" max="12" step="0.5"></div>
                </div>
                <div class="input-group"><label>Price Variance Across Territories (%)</label><input type="number" id="priceVariance" value="15" min="5" max="40"></div>
            </div>
        </div>
        <button class="calc-btn" onclick="showResults()">Calculate My Savings Opportunity →</button>
        <div class="results-section" id="resultsSection">
            <div class="results-hero"><div class="label">Total Annual Opportunity</div><div class="value" id="totalOpportunity">$0</div><div class="subtitle">Addressable savings with unified spend visibility</div></div>
            <div class="results-grid">
                <div class="result-card"><div class="label">Spend Consolidation</div><div class="value" id="consolidationSavings">$0</div><div class="note">Volume leverage</div></div>
                <div class="result-card"><div class="label">Invoice Automation</div><div class="value" id="invoiceSavings">$0</div><div class="note">Processing cost reduction</div></div>
                <div class="result-card"><div class="label">Duplicate Prevention</div><div class="value" id="duplicateSavings">$0</div><div class="note">Overpayment recovery</div></div>
            </div>
            <div class="breakdown"><div class="breakdown-header"><h4>Detailed Breakdown</h4></div><div class="breakdown-body">
                <div class="breakdown-item"><span class="label">Spend Consolidation</span><span class="value" id="bd1">$0</span></div>
                <div class="breakdown-item"><span class="label">Invoice Automation</span><span class="value" id="bd2">$0</span></div>
                <div class="breakdown-item"><span class="label">Duplicate Prevention</span><span class="value" id="bd3">$0</span></div>
                <div class="breakdown-item"><span class="label">Contract Leakage Recovery</span><span class="value" id="bd4">$0</span></div>
                <div class="breakdown-item"><span class="label">Time Recovery</span><span class="value" id="bd5">$0</span></div>
                <div class="breakdown-item total"><span class="label">Total Annual Opportunity</span><span class="value" id="bdTotal">$0</span></div>
            </div></div>
            <div class="insight-box"><h5>💡 Key Insight</h5><p id="insightText">Loading...</p></div>
            <div class="cta-section"><h4>Ready to Capture These Savings?</h4><p>Get a personalized assessment</p><a href="https://staging.zycus.com/request-a-demo" class="cta-btn">Request a Demo →</a></div>
        </div>
    </div>
    
    
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-header">
                <button class="gate-close" onclick="closeGate()">×</button>
                <h3>🏥 Home Healthcare Spend Calculator</h3>
            </div>
            <div class="gate-body">
                <h2>Your Results Are Ready!</h2>
                <p>Enter your details to unlock your personalized savings analysis.</p>
                <div class="gate-benefits">
                    <div class="gate-benefit"><span>📊</span><span>Personalized savings breakdown</span></div>
                    <div class="gate-benefit"><span>💰</span><span>Territory opportunity analysis</span></div>
                    <div class="gate-benefit"><span>📧</span><span>Email results to your team</span></div>
                </div>

                <?php echo do_shortcode('[gravityform id="315" title="false" description="false" ajax="true"]'); ?>

                <form onsubmit="submitGateForm(event)" style="display:none;">
                    <div class="gate-input-group"><label>Name *</label><input type="text" id="gateName" required placeholder="Jane Smith"></div>
                    <div class="gate-input-group"><label>Work Email *</label><input type="email" id="gateEmail" required placeholder="jane@homehealth.com"></div>
                    <div class="gate-input-group"><label>Job Title *</label><input type="text" id="gateTitle" required placeholder="CFO / VP Finance"></div>
                    <button type="submit" class="gate-submit">See My Results →</button>
                    <p class="gate-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://staging.zycus.com/privacy-policy">Privacy Policy</a></p>
                </form>

                <p class="gate-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://staging.zycus.com/privacy-policy">Privacy Policy</a></p>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function checkGateBypass() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('source') === 'ebook' || params.get('source') === 'playbook') return true;
            if (params.get('utm_source') === 'ebook' || params.get('utm_source') === 'playbook') return true;
            if (params.get('bypass') === 'true') return true;
            if (sessionStorage.getItem('zycus_calculator_access')) return true;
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
        
        function hideGate() { closeGate(); }
        
        let pendingResults = null;
        
        function submitGateForm(e) {
            e.preventDefault();
            const formData = { 
                name: document.getElementById('gateName').value, 
                email: document.getElementById('gateEmail').value, 
                title: document.getElementById('gateTitle').value, 
                opportunity: pendingResults ? pendingResults.total : 0, 
                timestamp: new Date().toISOString() 
            };
            console.log('Lead captured:', formData);
            sessionStorage.setItem('zycus_calculator_access', 'true');
            hideGate();
            revealResults();
        }
        
        function formatCurrency(num) { 
            if (num >= 1000000) return '$' + (num/1000000).toFixed(1) + 'M'; 
            if (num >= 1000) return '$' + Math.round(num/1000) + 'K'; 
            return '$' + Math.round(num); 
        }
        
        function calculate() {
            const spend = parseFloat(document.getElementById('spend').value) * 1000000;
            const visibility = parseInt(document.getElementById('visibility').value) / 100;
            const contractCoverage = parseInt(document.getElementById('contractCoverage').value) / 100;
            const invoices = parseInt(document.getElementById('invoices').value);
            const manualHours = parseInt(document.getElementById('manualHours').value);
            const duplicateRate = parseFloat(document.getElementById('duplicateRate').value) / 100;
            const leakage = parseFloat(document.getElementById('leakage').value) / 100;
            const consolidation = spend * 0.065 * (1 - visibility);
            const invoiceSavings = invoices * 12 * 10;
            const duplicateSavings = spend * duplicateRate * 0.9;
            const leakageRecovery = spend * contractCoverage * leakage * 0.7;
            const timeSavings = manualHours * 52 * 45 * 0.7;
            const total = consolidation + invoiceSavings + duplicateSavings + leakageRecovery + timeSavings;
            return { consolidation, invoiceSavings, duplicateSavings, leakageRecovery, timeSavings, total };
        }
        
        function revealResults() {
            if (!pendingResults) return;
            
            const r = pendingResults;
            document.getElementById('totalOpportunity').textContent = formatCurrency(r.total);
            document.getElementById('consolidationSavings').textContent = formatCurrency(r.consolidation);
            document.getElementById('invoiceSavings').textContent = formatCurrency(r.invoiceSavings);
            document.getElementById('duplicateSavings').textContent = formatCurrency(r.duplicateSavings);
            document.getElementById('bd1').textContent = formatCurrency(r.consolidation);
            document.getElementById('bd2').textContent = formatCurrency(r.invoiceSavings);
            document.getElementById('bd3').textContent = formatCurrency(r.duplicateSavings);
            document.getElementById('bd4').textContent = formatCurrency(r.leakageRecovery);
            document.getElementById('bd5').textContent = formatCurrency(r.timeSavings);
            document.getElementById('bdTotal').textContent = formatCurrency(r.total);
            document.getElementById('insightText').textContent = r.consolidation > r.total * 0.4 
                ? 'Limited spend visibility is your biggest opportunity. Organizations like yours see 6-8% savings from price harmonization alone.' 
                : 'Your invoice volume creates significant automation opportunity. Most operators recover costs within 6 months.';
            document.getElementById('resultsSection').classList.add('visible');
            document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth' });
            
            // Store in sessionStorage to bypass gate on refresh
            sessionStorage.setItem('zycus_calculator_access', 'true');
        }
        
        function showResults() {
            pendingResults = calculate();
            
            if (!checkGateBypass()) { 
                showGate(); 
                return; 
            }
            
            revealResults();
        }

        // Gravity Forms submission handler
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 315) {
                console.log("GF 315 confirmation callback fired!");
                
                // Close gate
                hideGate();
                
                // Display the stored results
                revealResults();
            }
        });

        // Close modal on overlay click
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