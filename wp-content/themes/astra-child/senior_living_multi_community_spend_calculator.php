<?php
/*
Template Name: SLMC Spend Calculator
Description: Custom page template for displaying the Supplier Risk Calculator
*/
get_header(); // This includes the header.php file
?>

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
            padding: 40px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .header-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 95px auto;
        }

        .badge {
            display: inline-block;
            background: rgba(0, 199, 177, 0.9);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 20px 10px;
            color: #ffffff;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .container {
            max-width: 1080px;
            margin: -35px auto 40px;
            padding: 0 20px;
            position: relative;
            z-index: 2;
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
            font-size: 1.25rem;
            color: #003DA5;
            margin-bottom: 4px;
        }

        .card-header p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .card-body {
            padding: 32px;
        }

        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .input-group label span {
            font-weight: 400;
            color: #64748b;
            font-size: 0.8rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .prefix {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-weight: 500;
        }

        .input-wrapper .suffix {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.85rem;
        }

        input[type="number"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1.1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        input.has-prefix {
            padding-left: 30px;
        }

        input.has-suffix {
            padding-right: 80px;
        }

        .calculate-btn {
            width: 100%;
            padding: 16px 32px;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'DM Sans', sans-serif;
        }

        .calculate-btn:hover {
            transform: translateY(-2px);
             color: white;
            box-shadow: 0 8px 20px rgba(0, 61, 165, 0.3);
        }

        .results-section {
            margin-top: 32px;
            display: none;
        }

        .results-section.visible {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .results-header {
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid #e2e8f0;
        }

        .results-header h3 {
            color: #003DA5;
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .result-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .result-card.highlight {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            border: none;
        }

        .result-card.warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-color: #f59e0b;
        }

        .result-card.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
        }

        .result-card .label {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .result-card.highlight .label {
            color: rgba(255, 255, 255, 0.8);
        }

        .result-card.warning .label,
        .result-card.danger .label {
            color: #92400e;
        }

        .result-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #003DA5;
        }

        .result-card.highlight .value {
            color: white;
        }

        .result-card.warning .value {
            color: #b45309;
        }

        .result-card.danger .value {
            color: #dc2626;
        }

        .result-card .subtext {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 4px;
        }

        .result-card.highlight .subtext {
            color: rgba(255, 255, 255, 0.7);
        }

        .insights-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 24px;
            margin-top: 24px;
        }

        .insights-section h4 {
            color: #003DA5;
            margin-bottom: 16px;
            font-size: 1.1rem;
        }

        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .insight-item:last-child {
            border-bottom: none;
        }

        .insight-icon {
            width: 32px;
            height: 32px;
            background: #003DA5;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            flex-shrink: 0;
        }

        .insight-content h5 {
            font-size: 0.95rem;
            color: #334155;
            margin-bottom: 4px;
        }

        .insight-content p {
            font-size: 0.85rem;
            color: #64748b;
            line-height: 1.5;
        }

        .cta-section {
            background: linear-gradient(135deg, #00C7B1 0%, #0095C8 100%);
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            margin-top: 32px;
            color: white;
        }

        .cta-section h4 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color:#fff;
        }

        .cta-section p {
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .cta-btn {
            display: inline-block;
            padding: 14px 32px;
            background: white;
            color: #003DA5;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .pain-point-banner {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pain-point-banner .icon {
            font-size: 24px;
        }

        .pain-point-banner p {
            color: #92400e;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .pain-point-banner strong {
            color: #78350f;
        }

        .footer {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
            font-size: 0.85rem;
        }

        .footer a {
            color: #003DA5;
            text-decoration: none;
        }
/* Modal css */
/* ------------------- */
/*      MODAL CSS      */
/* ------------------- */
.ginput_container input[type="text"],
.ginput_container input[type="email"],
.ginput_container input[type="tel"] {
    width: 100%;
    border: 2px solid #e1e8f0;
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 15px;
    font-family: inherit;
    outline: none;
    transition: all .2s;
    background: #fff;
}
/* Overlay */
.modal-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,.6);
  backdrop-filter: blur(4px);
  z-index: 9999;
  align-items: center;
  justify-content: center;
}
.modal-overlay.active {
  display: flex;
}

/* Modal Container */
.modal-content {
  background: #fff;
  border-radius: 20px;
  max-width: 480px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 30px 60px rgba(0,0,0,.3);
  animation: modalSlideUp .3s ease-out;
}

/* Animation */
@keyframes modalSlideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Modal Header */
.modal-header {
  background:linear-gradient(135deg, #003da5, #0095c8) !important;
  color: #fff;
  padding: 30px;
  border-radius: 20px 20px 0 0;
  position: relative;
}

/* Overwrite from earlier rule */
.modal-header h3 {
  font-size: 24px !important;
  font-weight: 800;
  color: #fff !important;
  margin: 0 0 8px;
}

.modal-header p {
  font-size: 14px;
  margin: 0;
  opacity: .95;
}

/* Close Button */
.modal-close {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255,255,255,.2);
  border: 0;
  color: #fff;
  font-size: 24px;
  width: 36px !important;
  height: 36px !important;
  padding: 20px !important;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all .2s;
  line-height: 1;
}
.modal-close:hover {
  background: rgba(255,255,255,.3);
  transform: scale(1.1);
}

/* Body */
.modal-body {
  padding: 30px;
}

/* Fields */
.modal-field {
  margin-bottom: 20px;
}
.modal-field label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #1e3a5f;
  text-transform: uppercase;
  letter-spacing: .03em;
  margin-bottom: 8px;
}
.modal-field label .required {
  color: var(--red);
}
.modal-field input {
  width: 100%;
  border: 2px solid #e1e8f0;
  border-radius: 12px;
  padding: 13px 16px;
  font-size: 15px;
  font-family: inherit;
  outline: none;
  transition: all .2s;
}
.modal-field input:focus {
  border-color: var(--blue-639);
  box-shadow: 0 0 0 4px rgba(0,149,200,.12);
}

/* Submit Button */
.btn-modal-submit {
  width: 100%;
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  border: 0;
  border-radius: 12px;
  padding: 16px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all .2s;
  font-family: inherit;
}
.btn-modal-submit:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(0,61,165,.25);
}

/* Gravity Forms button overrides inside modal */
.modal-content .gform_button {
  background: linear-gradient(135deg, #003da5, #0095c8) !important;
  color: #fff !important;
  box-shadow: 0 8px 20px rgba(0,61,165,.25) !important;
}
.modal-content .gform_button:hover {
  transform: translateY(-2px) !important;
  box-shadow: 0 12px 24px rgba(0,61,165,.25) !important;
  color: #fff;
}

/* Footer */
.modal-footer {
  font-size: 12px;
  color: var(--muted);
  text-align: center;
  margin-top: 16px;
  line-height: 1.6;
}
.modal-footer a {
  color: var(--blue-293);
  text-decoration: underline;
}


/* Modal css */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .input-grid {
                grid-template-columns: 1fr;
            }
            
            .results-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="badge">Senior Living Procurement</div>
            <h1>Multi-Community Spend Visibility Calculator</h1>
            <p>Quantify the hidden cost of fragmented spend data across your senior living communities</p>
        </div>
    </header>

    <div class="container">
        <div class="calculator-card">
            <div class="card-header">
                <h2>📊 Enter Your Organization's Details</h2>
                <p>We'll calculate your visibility gaps and potential savings</p>
            </div>
            
            <div class="card-body">
                <!--<div class="pain-point-banner">-->
                <!--    <span class="icon">💡</span>-->
                <!--    <p><strong>"Difficulty gaining a comprehensive view of spend across all 140 communities, leading to missed cost-saving opportunities."</strong><br> — Senior Living Procurement Leader</p>-->
                <!--</div>-->

                <div class="input-grid">
                    <div class="input-group">
                        <label>Number of Communities <span>(locations managed)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="communities" value="50" min="1" max="500">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Annual Addressable Spend <span>($ millions)</span></label>
                        <div class="input-wrapper">
                            <span class="prefix">$</span>
                            <input type="number" id="annualSpend" value="75" min="1" max="1000" class="has-prefix has-suffix">
                            <span class="suffix">million</span>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Hours/Month on Spend Reports <span>(per analyst)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="reportHours" value="40" min="1" max="200" class="has-suffix">
                            <span class="suffix">hours</span>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Procurement/Finance Staff <span>(FTEs)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="staffCount" value="3" min="1" max="50">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Current Systems Used <span>(ERP, spreadsheets, etc.)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="systemCount" value="4" min="1" max="20">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Estimated Spend Visibility <span>(% currently visible)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="visibilityPct" value="40" min="0" max="100" class="has-suffix">
                            <span class="suffix">%</span>
                        </div>
                    </div>
                </div>

                <button class="calculate-btn" onclick="calculateResults()">Calculate Your Visibility Gap →</button>

                <div class="results-section" id="results">
                    <div class="results-header">
                        <h3>Your Spend Visibility Analysis</h3>
                        <p>Based on your inputs, here's what fragmented visibility is costing you</p>
                    </div>

                    <div class="results-grid">
                        <div class="result-card danger">
                            <div class="label">Unmanaged Spend</div>
                            <div class="value" id="unmanaged">$0M</div>
                            <div class="subtext">Spend without visibility</div>
                        </div>

                        <div class="result-card warning">
                            <div class="label">Estimated Leakage</div>
                            <div class="value" id="leakage">$0K</div>
                            <div class="subtext">3-5% of unmanaged spend</div>
                        </div>

                        <div class="result-card">
                            <div class="label">Annual Report Hours</div>
                            <div class="value" id="annualHours">0</div>
                            <div class="subtext">Hours spent stitching data</div>
                        </div>

                        <div class="result-card">
                            <div class="label">Labor Cost</div>
                            <div class="value" id="laborCost">$0K</div>
                            <div class="subtext">@ $75/hr fully loaded</div>
                        </div>

                        <div class="result-card highlight">
                            <div class="label">Total Annual Cost</div>
                            <div class="value" id="totalCost">$0M</div>
                            <div class="subtext">Of visibility gaps</div>
                        </div>

                        <div class="result-card highlight">
                            <div class="label">3-Year Savings Potential</div>
                            <div class="value" id="savingsPotential">$0M</div>
                            <div class="subtext">With unified visibility</div>
                        </div>
                    </div>

                    <div class="insights-section">
                        <h4>🎯 Key Insights for Your Organization</h4>
                        
                        <div class="insight-item">
                            <div class="insight-icon">📍</div>
                            <div class="insight-content">
                                <h5>Community-Level Blind Spots</h5>
                                <p id="insightCommunities">With X communities and Y systems, you likely have significant data fragmentation preventing enterprise-wide spend analysis.</p>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon">⏱️</div>
                            <div class="insight-content">
                                <h5>Manual Reporting Burden</h5>
                                <p id="insightHours">Your team spends X hours annually on manual report consolidation—time that could be spent on strategic sourcing.</p>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon">💰</div>
                            <div class="insight-content">
                                <h5>Hidden Savings Opportunity</h5>
                                <p id="insightSavings">Industry benchmarks show 3-5% savings from visibility alone. For your unmanaged spend, that's a significant opportunity.</p>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon">🔄</div>
                            <div class="insight-content">
                                <h5>Consolidation Impact</h5>
                                <p id="insightConsolidation">Moving from X systems to a unified platform typically reduces reporting time by 80% and increases actionable insights by 3x.</p>
                            </div>
                        </div>
                    </div>

                    <div class="cta-section">
                        <h4>Ready to See All Your Spend in One Place?</h4>
                        <p>Get a personalized demo showing how senior living operators achieve 100% spend visibility across all communities.</p>
                        <a href="https://staging.zycus.com/request-a-demo" class="cta-btn">Request a Demo →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <!-- Lead Capture Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-content">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3>Unlock Your Results</h3>
      <p>Multi-Community Spend Visibility Calculator</p>
    </div>
    <div class="modal-body">
         <?php echo do_shortcode('[gravityform id="296" title="false" description="false" ajax="true" ajax="true"]'); ?>
      <form id="leadForm" onsubmit="submitLead(event)" style="display:none;">
        <div class="modal-field">
          <label>First Name <span class="required">*</span></label>
          <input type="text" id="firstName" required placeholder="John">
        </div>
        <div class="modal-field">
          <label>Last Name <span class="required">*</span></label>
          <input type="text" id="lastName" required placeholder="Smith">
        </div>
        <div class="modal-field">
          <label>Work Email <span class="required">*</span></label>
          <input type="email" id="email" required placeholder="john@company.com">
        </div>
        <div class="modal-field">
          <label>Company <span class="required">*</span></label>
          <input type="text" id="company" required placeholder="Acme Healthcare">
        </div>
        <div class="modal-field">
          <label>Job Title</label>
          <input type="text" id="title" placeholder="VP Procurement">
        </div>
        <button type="submit" class="btn-modal-submit">
          View My Results →
        </button>
      </form>
      <p class="modal-footer">
        By submitting, you agree to our <a href="/privacy-policy" target="_blank">Privacy Policy</a>.<br>
        We'll never share your information.
      </p>
    </div>
  </div>
</div>
    <script>
        function formatCurrency(value, decimals = 1) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(decimals) + 'M';
            } else if (value >= 1000) {
                return '$' + (value / 1000).toFixed(0) + 'K';
            }
            return '$' + value.toFixed(0);
        }

        function formatNumber(value) {
            return value.toLocaleString();
        }

        function calculateResults() {
            // Get inputs
            const communities = parseInt(document.getElementById('communities').value) || 50;
            const annualSpend = parseFloat(document.getElementById('annualSpend').value) * 1000000 || 75000000;
            const reportHours = parseInt(document.getElementById('reportHours').value) || 40;
            const staffCount = parseInt(document.getElementById('staffCount').value) || 3;
            const systemCount = parseInt(document.getElementById('systemCount').value) || 4;
            const visibilityPct = parseInt(document.getElementById('visibilityPct').value) || 40;

            // Calculate results
            const unmanagedSpend = annualSpend * (1 - visibilityPct / 100);
            const leakageRate = 0.04; // 4% average
            const estimatedLeakage = unmanagedSpend * leakageRate;
            const annualReportHours = reportHours * staffCount * 12;
            const hourlyRate = 75;
            const laborCost = annualReportHours * hourlyRate;
            const totalAnnualCost = estimatedLeakage + laborCost;
            const savingsWithVisibility = (estimatedLeakage * 0.85) + (laborCost * 0.80); // 85% leakage reduction, 80% time savings
            const threeYearSavings = savingsWithVisibility * 3;

            // Update display
            document.getElementById('unmanaged').textContent = formatCurrency(unmanagedSpend);
            document.getElementById('leakage').textContent = formatCurrency(estimatedLeakage);
            document.getElementById('annualHours').textContent = formatNumber(annualReportHours);
            document.getElementById('laborCost').textContent = formatCurrency(laborCost);
            document.getElementById('totalCost').textContent = formatCurrency(totalAnnualCost);
            document.getElementById('savingsPotential').textContent = formatCurrency(threeYearSavings);

            // Update insights
            document.getElementById('insightCommunities').textContent = 
                `With ${communities} communities and ${systemCount} systems, you likely have significant data fragmentation preventing enterprise-wide spend analysis. Each community may have unique vendor relationships invisible to corporate procurement.`;

            document.getElementById('insightHours').textContent = 
                `Your team spends ${formatNumber(annualReportHours)} hours annually on manual report consolidation—that's ${(annualReportHours / staffCount / 12).toFixed(0)} hours per person per month that could be spent on strategic sourcing and supplier negotiations.`;

            document.getElementById('insightSavings').textContent = 
                `Industry benchmarks show 3-5% savings from visibility alone. With ${formatCurrency(unmanagedSpend)} in unmanaged spend, you're potentially leaving ${formatCurrency(estimatedLeakage)} on the table annually.`;

            document.getElementById('insightConsolidation').textContent = 
                `Moving from ${systemCount} systems to a unified platform typically reduces reporting time by 80% and increases actionable insights by 3x. That's ${formatNumber(Math.round(annualReportHours * 0.8))} hours back for strategic work.`;

            // Show results
            //document.getElementById('results').classList.add('visible');
            
            // Scroll to results
            document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
            openModal();
        }
    </script>
    <script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 296) {
        console.log("GF 296 confirmation callback fired!");
        document.getElementById('results').classList.add('visible');
        closeModal();
    }
});
function openModal() {
  document.getElementById('leadModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const modal = document.getElementById('leadModal');

  modal.classList.remove('active');
 //document.getElementById('results').classList.remove('visible');
  // Force-hide so GF AJAX can't reopen it visually
  modal.style.setProperty('display', 'none', 'important');
  

  document.body.style.overflow = 'auto';
}

document.getElementById('leadModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>

</body>
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>
