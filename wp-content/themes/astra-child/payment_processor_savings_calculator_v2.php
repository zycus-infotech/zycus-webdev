<?php
/*
Template Name: Payment Processing Saving
Description: Custom page template for Payment Processing Saving Calculator
*/
get_header(); // This includes the header.php file
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processor Savings & Compliance Calculator | Zycus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 100px auto; }
        .header { text-align: center; padding: 30px 20px; background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%); color: white; border-radius: 16px 16px 0 0; }
        .header h1 { font-size: 28px; margin-bottom: 8px; color: #ffffff; }
        .header p { opacity: 0.9; font-size: 16px; }
        .main-card { background: white; border-radius: 0 0 16px 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 30px; }
        .section { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb; }
        .section:last-child { border-bottom: none; margin-bottom: 0; }
        .section.hidden { display: none; }
        .section-title { font-size: 18px; font-weight: 600; color: #003DA5; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        .section-title .icon { font-size: 20px; }
        .input-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .input-group { display: flex; flex-direction: column; }
        .input-group label { font-size: 14px; color: #374151; margin-bottom: 6px; font-weight: 500; }
        .input-group .hint { font-size: 12px; color: #6b7280; margin-bottom: 4px; }
        .input-group input, .input-group select { padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: all 0.2s; }
        .input-group input:focus, .input-group select:focus { outline: none; border-color: #003DA5; box-shadow: 0 0 0 3px rgba(0,61,165,0.1); }
        .results-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .result-card { background: #f8fafc; border-radius: 12px; padding: 20px; text-align: center; border: 1px solid #e5e7eb; }
        .result-card.highlight { background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%); color: white; border: none; }
        .result-card.compliance { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; border: none; }
        .result-card .label { font-size: 13px; opacity: 0.8; margin-bottom: 8px; }
        .result-card .value { font-size: 28px; font-weight: 700; }
        .result-card .sub { font-size: 12px; opacity: 0.7; margin-top: 4px; }
        .breakdown { margin-top: 25px; }
        .breakdown-title { font-size: 16px; font-weight: 600; color: #374151; margin-bottom: 12px; }
        .breakdown-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f3f4f6; }
        .breakdown-item:last-child { border-bottom: none; }
        .breakdown-item .name { color: #374151; }
        .breakdown-item .amount { font-weight: 600; color: #059669; }
        .breakdown-item .amount.time { color: #7c3aed; }
        .dual-section { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 768px) { .dual-section { grid-template-columns: 1fr; } }
        .cta { text-align: center; margin-top: 30px; padding: 25px; background: #f8fafc; border-radius: 12px; }
        .cta h3 { color: #003DA5; margin-bottom: 10px; }
        .cta p { color: #6b7280; font-size: 14px; padding-bottom: 20px;}
        .disclaimer { font-size: 11px; color: #9ca3af; text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e7eb; }
        
        /* Calculate Button */
        .calculate-button-container { margin-top: 30px; text-align: center; }
        .calculate-btn { 
            background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%); 
            color: white; 
            border: none; 
            padding: 16px 48px; 
            font-size: 18px; 
            font-weight: 600; 
            border-radius: 12px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 15px rgba(0, 61, 165, 0.3);
        }
        .calculate-btn:hover { 
            color: white; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.4); 
        }
        .cta-btn { 
            background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%); 
            color: white; 
            border: none; 
            padding: 15px 48px; 
            font-size: 16px; 
            font-weight: 600; 
            border-radius: 12px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 15px rgba(0, 61, 165, 0.3);
        }
        .cta-btn-btn:hover { 
            color: white; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 20px rgba(0, 61, 165, 0.4); 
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
            background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%);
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
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .gate-input-group input::placeholder {
            color: #94a3b8;
        }

        .gate-submit {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%);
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
        }

        .gate-privacy {
            font-size: 0.75rem;
            color: #94a3b8;
            text-align: center;
            margin-top: 16px;
            line-height: 1.4;
        }

        .gate-privacy a {
            color: #003DA5;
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
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .gate-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0052CC 100%) !important;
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
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💳 Payment Processor Savings & Compliance Calculator</h1>
            <p>Estimate your indirect spend savings AND compliance efficiency gains</p>
        </div>
        <div class="main-card">
            <!-- COMPANY INFO -->
            <div class="section">
                <div class="section-title"><span class="icon">🏢</span> Company Profile</div>
                <div class="input-grid">
                    <div class="input-group">
                        <label>Annual Revenue</label>
                        <div class="hint">Your company's annual revenue</div>
                        <select id="revenue">
                            <option value="75000000">$50M - $100M</option>
                            <option value="175000000" selected>$100M - $250M</option>
                            <option value="375000000">$250M - $500M</option>
                            <option value="625000000">$500M - $750M</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Annual Indirect Spend <span>($)</span></label>
                        <div class="hint">Non-payment processing vendor spend</div>
                        <input type="number" id="indirectSpend" value="8000000">
                    </div>
                    <div class="input-group">
                        <label>Number of Vendors</label>
                        <div class="hint">Total active vendor relationships</div>
                        <input type="number" id="vendorCount" value="175">
                    </div>
                    <div class="input-group">
                        <label>PCI-Relevant Vendors</label>
                        <div class="hint">Vendors requiring AOC/SOC 2 tracking</div>
                        <input type="number" id="pciVendors" value="120">
                    </div>
                </div>
            </div>

            <!-- CURRENT STATE -->
            <div class="section">
                <div class="section-title"><span class="icon">📊</span> Current State Assessment</div>
                <div class="input-grid">
                    <div class="input-group">
                        <label>Monthly Invoices</label>
                        <div class="hint">Invoices processed per month</div>
                        <input type="number" id="monthlyInvoices" value="1800">
                    </div>
                    <div class="input-group">
                        <label>Contracts Competitively Bid (%)</label>
                        <div class="hint">Percentage sourced via RFP</div>
                        <input type="number" id="competitiveBid" value="15" min="0" max="100">
                    </div>
                    <div class="input-group">
                        <label>PCI Audit Prep Time (Hours)</label>
                        <div class="hint">Annual hours preparing for PCI audit</div>
                        <input type="number" id="auditPrepHours" value="320">
                    </div>
                    <div class="input-group">
                        <label>Hours Chasing AOCs Annually</label>
                        <div class="hint">Time spent collecting vendor compliance docs</div>
                        <input type="number" id="aocHours" value="250">
                    </div>
                </div>
                
                <div class="calculate-button-container">
                    <button class="calculate-btn" onclick="calculateAndShowGate()">Calculate My Savings →</button>
                </div>
            </div>

            <!-- FINANCIAL RESULTS (Hidden initially) -->
            <div class="section hidden" id="financialResults">
                <div class="section-title"><span class="icon">💰</span> Financial Savings Opportunity</div>
                <div class="results-grid">
                    <div class="result-card highlight">
                        <div class="label">Total Annual Savings</div>
                        <div class="value" id="totalSavings">$0</div>
                        <div class="sub" id="savingsPercent">0% of indirect spend</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Strategic Sourcing</div>
                        <div class="value" id="sourcingSavings">$0</div>
                        <div class="sub">From competitive bidding</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Vendor Consolidation</div>
                        <div class="value" id="consolidationSavings">$0</div>
                        <div class="sub">Eliminate duplicates</div>
                    </div>
                    <div class="result-card">
                        <div class="label">AP Efficiency</div>
                        <div class="value" id="apSavings">$0</div>
                        <div class="sub">Invoice automation</div>
                    </div>
                </div>
                <div class="breakdown">
                    <div class="breakdown-title">Financial Savings Breakdown</div>
                    <div class="breakdown-item">
                        <span class="name">Strategic Sourcing (15-25% on newly bid categories)</span>
                        <span class="amount" id="bd-sourcing">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">Vendor Consolidation (eliminate duplicates)</span>
                        <span class="amount" id="bd-consolidation">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">Contract Rate Enforcement</span>
                        <span class="amount" id="bd-contract">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">AP Automation (reduce cost per invoice)</span>
                        <span class="amount" id="bd-ap">$0</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">Duplicate Payment Prevention</span>
                        <span class="amount" id="bd-duplicates">$0</span>
                    </div>
                </div>
            </div>

            <!-- COMPLIANCE RESULTS (Hidden initially) -->
            <div class="section hidden" id="complianceResults">
                <div class="section-title"><span class="icon">🛡️</span> Compliance Efficiency Gains</div>
                <div class="results-grid">
                    <div class="result-card compliance">
                        <div class="label">Total Hours Saved</div>
                        <div class="value" id="totalHoursSaved">0</div>
                        <div class="sub">hours annually</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Audit Prep Reduction</div>
                        <div class="value" id="auditReduction">0</div>
                        <div class="sub">hours saved</div>
                    </div>
                    <div class="result-card">
                        <div class="label">AOC Collection Savings</div>
                        <div class="value" id="aocReduction">0</div>
                        <div class="sub">hours saved</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Labor Cost Savings</div>
                        <div class="value" id="laborSavings">$0</div>
                        <div class="sub">at $75/hr loaded cost</div>
                    </div>
                </div>
                <div class="breakdown">
                    <div class="breakdown-title">Compliance Benefits (Beyond Time Savings)</div>
                    <div class="breakdown-item">
                        <span class="name">PCI 12.8.1: Complete TPSP list always current</span>
                        <span class="amount time">✓ Automated</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">PCI 12.8.4: Annual compliance monitoring</span>
                        <span class="amount time">✓ Automated</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">PCI 12.8.5: Responsibility matrices documented</span>
                        <span class="amount time">✓ Centralized</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">AOC expiration alerts (90/60/30 days)</span>
                        <span class="amount time">✓ Automated</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="name">One-click QSA documentation export</span>
                        <span class="amount time">✓ Available</span>
                    </div>
                </div>
            </div>

            <!-- COMBINED ROI (Hidden initially) -->
            <div class="section hidden" id="combinedResults">
                <div class="section-title"><span class="icon">📈</span> Combined Value Summary</div>
                <div class="results-grid">
                    <div class="result-card highlight">
                        <div class="label">Total Financial Impact</div>
                        <div class="value" id="totalFinancial">$0</div>
                        <div class="sub">Cost savings + labor savings</div>
                    </div>
                    <div class="result-card">
                        <div class="label">3-Year Value</div>
                        <div class="value" id="threeYearValue">$0</div>
                        <div class="sub">Cumulative savings</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Expected ROI</div>
                        <div class="value" id="expectedROI">0%</div>
                        <div class="sub">First 18 months</div>
                    </div>
                    <div class="result-card">
                        <div class="label">Payback Period</div>
                        <div class="value" id="paybackPeriod">0</div>
                        <div class="sub">months</div>
                    </div>
                </div>
            </div>

            <!-- CTA (Hidden initially) -->
            <div class="section hidden" id="ctaSection">
                <div class="cta">
                    <h3>Ready to Validate These Numbers?</h3>
                    <p>Schedule a personalized assessment to analyze your actual spend data and compliance documentation gaps.</p>
                     <a href="https://staging.zycus.com/contact-us" class="cta-btn">Request Consultation →</a> 
                    
                </div>

                <div class="disclaimer">
                    These estimates are based on industry benchmarks and typical results for payment processors implementing procurement automation. 
                    Actual results vary based on current maturity, vendor mix, and implementation scope. 
                    93% of fintechs report difficulty meeting compliance requirements (industry research, 2024).
                </div>
            </div>
        </div>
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
                <p>Enter your details below to see your complete savings analysis and compliance efficiency report.</p>
                
                <?php echo do_shortcode('[gravityform id="310" title="false" description="false" ajax="true"]'); ?>
                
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
        // Store calculated results for display after gate
        let calculatedResults = null;

        function formatCurrency(num) {
            if (num >= 1000000) return '$' + (num / 1000000).toFixed(1) + 'M';
            if (num >= 1000) return '$' + (num / 1000).toFixed(0) + 'K';
            return '$' + num.toFixed(0);
        }

        function calculateAndShowGate() {
            // Run calculations and store results
            calculate();
            
            // Show the gate modal
            showGate();
        }

        function calculate() {
            // Inputs
            const revenue = parseFloat(document.getElementById('revenue').value);
            const indirectSpend = parseFloat(document.getElementById('indirectSpend').value) || 0;
            const vendorCount = parseFloat(document.getElementById('vendorCount').value) || 0;
            const pciVendors = parseFloat(document.getElementById('pciVendors').value) || 0;
            const monthlyInvoices = parseFloat(document.getElementById('monthlyInvoices').value) || 0;
            const competitiveBid = parseFloat(document.getElementById('competitiveBid').value) || 0;
            const auditPrepHours = parseFloat(document.getElementById('auditPrepHours').value) || 0;
            const aocHours = parseFloat(document.getElementById('aocHours').value) || 0;

            // FINANCIAL CALCULATIONS
            // Strategic Sourcing: 20% savings on newly competitive-bid spend
            const currentCompetitivePct = competitiveBid / 100;
            const targetCompetitivePct = 0.65; // Target 65% competitive
            const newCompetitiveSpend = indirectSpend * (targetCompetitivePct - currentCompetitivePct);
            const sourcingSavings = Math.max(0, newCompetitiveSpend * 0.20);

            // Vendor Consolidation: ~3% of spend from eliminating duplicates
            const consolidationSavings = indirectSpend * 0.03;

            // Contract Rate Enforcement: 1.5% of spend
            const contractSavings = indirectSpend * 0.015;

            // AP Automation: $10 savings per invoice (from $15 to $5)
            const apSavings = monthlyInvoices * 12 * 10;

            // Duplicate Prevention: 2% of invoices at avg $500
            const avgInvoice = indirectSpend / (monthlyInvoices * 12);
            const duplicateSavings = monthlyInvoices * 12 * 0.02 * Math.min(avgInvoice, 500);

            const totalSavings = sourcingSavings + consolidationSavings + contractSavings + apSavings + duplicateSavings;
            const savingsPercent = ((totalSavings / indirectSpend) * 100).toFixed(1);

            // COMPLIANCE CALCULATIONS
            const auditHoursSaved = Math.round(auditPrepHours * 0.75); // 75% reduction
            const aocHoursSaved = Math.round(aocHours * 0.85); // 85% reduction with automation
            const totalHoursSaved = auditHoursSaved + aocHoursSaved;
            const laborCostSavings = totalHoursSaved * 75; // $75/hr loaded cost

            // COMBINED VALUE
            const totalFinancial = totalSavings + laborCostSavings;
            const threeYearValue = totalFinancial * 3;
            
            // ROI calculation (assuming platform cost ~15% of savings)
            const estimatedCost = totalFinancial * 0.25;
            const roi = Math.round(((totalFinancial - estimatedCost) / estimatedCost) * 100);
            const paybackMonths = Math.max(3, Math.round((estimatedCost / totalFinancial) * 12));

            // Store all results
            calculatedResults = {
                totalSavings,
                savingsPercent,
                sourcingSavings,
                consolidationSavings,
                contractSavings,
                apSavings,
                duplicateSavings,
                auditHoursSaved,
                aocHoursSaved,
                totalHoursSaved,
                laborCostSavings,
                totalFinancial,
                threeYearValue,
                roi,
                paybackMonths
            };
        }

        function displayResults() {
    if (!calculatedResults) return;

    const r = calculatedResults;

    // UPDATE FINANCIAL DISPLAY
    document.getElementById('totalSavings').textContent = formatCurrency(r.totalSavings);
    document.getElementById('savingsPercent').textContent = r.savingsPercent + '% of indirect spend';
    document.getElementById('sourcingSavings').textContent = formatCurrency(r.sourcingSavings);
    document.getElementById('consolidationSavings').textContent = formatCurrency(r.consolidationSavings);
    document.getElementById('apSavings').textContent = formatCurrency(r.apSavings);

    document.getElementById('bd-sourcing').textContent = formatCurrency(r.sourcingSavings);
    document.getElementById('bd-consolidation').textContent = formatCurrency(r.consolidationSavings);
    document.getElementById('bd-contract').textContent = formatCurrency(r.contractSavings);
    document.getElementById('bd-ap').textContent = formatCurrency(r.apSavings);
    document.getElementById('bd-duplicates').textContent = formatCurrency(r.duplicateSavings);

    // UPDATE COMPLIANCE DISPLAY
    document.getElementById('totalHoursSaved').textContent = r.totalHoursSaved.toLocaleString();
    document.getElementById('auditReduction').textContent = r.auditHoursSaved.toLocaleString();
    document.getElementById('aocReduction').textContent = r.aocHoursSaved.toLocaleString();
    document.getElementById('laborSavings').textContent = formatCurrency(r.laborCostSavings);

    // UPDATE COMBINED VALUE
    document.getElementById('totalFinancial').textContent = formatCurrency(r.totalFinancial);
    document.getElementById('threeYearValue').textContent = formatCurrency(r.threeYearValue);
    document.getElementById('expectedROI').textContent = r.roi + '%';
    document.getElementById('paybackPeriod').textContent = r.paybackMonths;
 
   // Disable but keep visible
    document.querySelector('.calculate-btn').disabled = true;
    document.querySelector('.calculate-btn').style.opacity = '0.5';
    document.querySelector('.calculate-btn').style.cursor = 'not-allowed';

    // Show all results sections
    document.getElementById('financialResults').classList.remove('hidden');
    document.getElementById('complianceResults').classList.remove('hidden');
    document.getElementById('combinedResults').classList.remove('hidden');
    document.getElementById('ctaSection').classList.remove('hidden');

    // Scroll to results smoothly
    document.getElementById('financialResults').scrollIntoView({ 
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

        // Close modal when clicking outside
        document.getElementById('gateOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeGate();
        });
    </script>

    <script>
    jQuery(document).on('gform_confirmation_loaded', function(e, formId){
        if (formId == 310) {
            console.log("GF 310 confirmation callback fired!");
            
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