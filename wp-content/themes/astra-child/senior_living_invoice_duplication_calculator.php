<?php
/*
Template Name: SLID Duplication Calculator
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
            margin-bottom: 12px;
            color: white;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .container {
            max-width: 1000px;
            margin: -40px auto 40px;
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

        .pain-point-banner {
            background: #f0f9ff;
            border: 1px solid #0095C8;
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


        .pain-point-banner p {
            color: #0369a1;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .pain-point-banner strong {
            color: #003DA5;
        }

        .pain-point-banner code {
            background: #bae6fd;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.85rem;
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

        .exposure-meter {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            text-align: center;
        }

        .exposure-meter h4 {
            color: #64748b;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .exposure-amount {
            font-size: 3.5rem;
            font-weight: 700;
            color: #003DA5;
            margin-bottom: 8px;
        }

        .exposure-subtext {
            color: #64748b;
            font-size: 0.95rem;
        }

        .meter-bar {
            background: #e2e8f0;
            height: 12px;
            border-radius: 6px;
            margin-top: 20px;
            overflow: hidden;
        }

        .meter-fill {
            height: 100%;
            background: linear-gradient(90deg, #00C7B1 0%, #0095C8 50%, #003DA5 100%);
            border-radius: 6px;
            transition: width 0.8s ease;
        }

        .meter-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 0.75rem;
            color: #64748b;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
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

        .result-card.accent {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-color: #6ee7b7;
        }

        .result-card.warning {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-color: #7dd3fc;
        }

        .result-card .label {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .result-card.highlight .label {
            color: rgba(255, 255, 255, 0.8);
        }

        .result-card.accent .label { color: #065f46; }
        .result-card.warning .label { color: #0369a1; }

        .result-card .value {
            font-size: 1.6rem;
            font-weight: 700;
            color: #003DA5;
        }

        .result-card.highlight .value { color: white; }
        .result-card.accent .value { color: #059669; }
        .result-card.warning .value { color: #0284c7; }

        .result-card .subtext {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 4px;
        }

        .result-card.highlight .subtext {
            color: rgba(255, 255, 255, 0.7);
        }

        .duplicate-types {
            background: #f8fafc;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .duplicate-types h4 {
            color: #003DA5;
            margin-bottom: 16px;
            font-size: 1rem;
        }

        .type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .type-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
        }

        .type-item h5 {
            font-size: 0.85rem;
            color: #334155;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .type-item h5 .icon {
            font-size: 16px;
        }

        .type-item p {
            font-size: 0.8rem;
            color: #64748b;
        }

        .type-item code {
            background: #f1f5f9;
            padding: 1px 4px;
            border-radius: 3px;
            font-family: monospace;
            font-size: 0.75rem;
        }

        .recovery-section {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid #6ee7b7;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .recovery-section h4 {
            color: #065f46;
            margin-bottom: 16px;
            font-size: 1.1rem;
        }

        .recovery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            text-align: center;
        }

        .recovery-item .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #059669;
        }

        .recovery-item .label {
            font-size: 0.8rem;
            color: #065f46;
            margin-top: 4px;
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
            margin-bottom: 15px;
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

            .recovery-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .exposure-amount {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="badge">Senior Living Procurement</div>
            <h1>Invoice Duplication & Overpayment Calculator</h1>
            <p>Quantify how much duplicate invoices and detection gaps are costing your organization</p>
        </div>
    </header>

    <div class="container">
        <div class="calculator-card">
            <div class="card-header">
                <h2>🧾 Enter Your Invoice Detailss</h2>
                <p>We'll calculate your duplicate invoice exposure and recovery potential</p>
            </div>
            
            <div class="card-body">
                <!--<div class="pain-point-banner">-->
                <!--    <span class="icon">💡</span>-->
                <!--    <p><strong>"Our current system does not detect duplicates when invoice numbers vary — for example, <code>001234</code> vs <code>1234</code> — leading to potential overpayments we don't catch until audits."</strong> — Senior Living AP Manager</p>-->
                <!--</div>-->

                <div class="input-grid">
                    <div class="input-group">
                        <label>Annual AP Spend <span>($ millions)</span></label>
                        <div class="input-wrapper">
                            <span class="prefix">$</span>
                            <input type="number" id="apSpend" value="50" min="1" max="500" class="has-prefix has-suffix">
                            <span class="suffix">million</span>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Annual Invoice Volume <span>(total invoices)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="invoiceVolume" value="25000" min="100" max="500000">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Average Invoice Value <span>($)</span></label>
                        <div class="input-wrapper">
                            <span class="prefix">$</span>
                            <input type="number" id="avgInvoice" value="2000" min="50" max="50000" class="has-prefix">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Number of Communities <span>(locations)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="communities" value="35" min="1" max="300">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>AP Team Size <span>(FTEs)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="apTeam" value="3" min="1" max="50">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Current Duplicate Detection <span>(% caught)</span></label>
                        <div class="input-wrapper">
                            <input type="number" id="detectionRate" value="60" min="0" max="100" class="has-suffix">
                            <span class="suffix">%</span>
                        </div>
                    </div>
                </div>

                <button class="calculate-btn" onclick="calculateResults()">Calculate Your Overpayment Risk →</button>

                <div class="results-section" id="results">
                    <div class="results-header">
                        <h3>Your Duplicate Invoice Exposure</h3>
                        <p>Based on industry benchmarks and your inputs</p>
                    </div>

                    <div class="exposure-meter">
                        <h4>Annual Overpayment Exposure</h4>
                        <div class="exposure-amount" id="totalExposure">$0</div>
                        <div class="exposure-subtext" id="exposureSubtext">Based on 0.3-0.7% industry duplicate rate</div>
                        <div class="meter-bar">
                            <div class="meter-fill" id="meterFill" style="width: 0%"></div>
                        </div>
                        <div class="meter-labels">
                            <span>Low Risk ($0)</span>
                            <span>Industry Avg</span>
                            <span>High Risk ($500K+)</span>
                        </div>
                    </div>

                    <div class="results-grid">
                        <div class="result-card warning">
                            <div class="label">Estimated Duplicates</div>
                            <div class="value" id="estDuplicates">0</div>
                            <div class="subtext">invoices/year</div>
                        </div>

                        <div class="result-card warning">
                            <div class="label">Undetected Duplicates</div>
                            <div class="value" id="undetected">0</div>
                            <div class="subtext">slipping through</div>
                        </div>

                        <div class="result-card">
                            <div class="label">Recovery Rate</div>
                            <div class="value" id="recoveryRate">0%</div>
                            <div class="subtext">after-the-fact</div>
                        </div>

                        <div class="result-card highlight">
                            <div class="label">Lost to Overpayment</div>
                            <div class="value" id="lostAmount">$0</div>
                            <div class="subtext">unrecoverable</div>
                        </div>

                        <div class="result-card">
                            <div class="label">Manual Review Hours</div>
                            <div class="value" id="reviewHours">0</div>
                            <div class="subtext">hours/year</div>
                        </div>

                        <div class="result-card">
                            <div class="label">Review Labor Cost</div>
                            <div class="value" id="laborCost">$0</div>
                            <div class="subtext">@ $50/hr</div>
                        </div>
                    </div>

                    <div class="duplicate-types">
                        <h4>🔍 Common Duplicate Patterns Your System May Miss</h4>
                        <div class="type-grid">
                            <div class="type-item">
                                <h5><span class="icon">🔢</span> Leading Zero Variants</h5>
                                <p><code>001234</code> vs <code>1234</code> — Same invoice, different format</p>
                            </div>
                            <div class="type-item">
                                <h5><span class="icon">📅</span> Date Format Differences</h5>
                                <p><code>INV-2024-001</code> vs <code>INV-24-001</code></p>
                            </div>
                            <div class="type-item">
                                <h5><span class="icon">🏢</span> Multi-Location Submissions</h5>
                                <p>Same vendor invoice sent to multiple communities</p>
                            </div>
                            <div class="type-item">
                                <h5><span class="icon">📧</span> Email + EDI Duplicates</h5>
                                <p>Invoice received via both channels</p>
                            </div>
                            <div class="type-item">
                                <h5><span class="icon">💳</span> Credit Memo Reversals</h5>
                                <p>Original paid, credit not matched, repaid</p>
                            </div>
                            <div class="type-item">
                                <h5><span class="icon">🔄</span> Resubmission After Query</h5>
                                <p>Vendor resubmits after dispute, both paid</p>
                            </div>
                        </div>
                    </div>

                    <div class="recovery-section">
                        <h4>💰 With AI-Powered Duplicate Detection</h4>
                        <div class="recovery-grid">
                            <div class="recovery-item">
                                <div class="value" id="preventedAmount">$0</div>
                                <div class="label">Annual Overpayments Prevented</div>
                            </div>
                            <div class="recovery-item">
                                <div class="value" id="timeSaved">0</div>
                                <div class="label">Hours Saved on Manual Review</div>
                            </div>
                            <div class="recovery-item">
                                <div class="value" id="threeYearSavings">$0</div>
                                <div class="label">3-Year Total Savings</div>
                            </div>
                        </div>
                    </div>

                    <div class="cta-section">
                        <h4>Stop Paying Invoices Twice</h4>
                        <p>See how AI-powered duplicate detection catches what rule-based systems miss — including leading zeros, format variations, and cross-community duplicates.</p>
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
      <p>Get Your Duplicate Invoice Exposure</p>
    </div>
    <div class="modal-body">
         <?php echo do_shortcode('[gravityform id="295" title="false" description="false" ajax="true" ajax="true"]'); ?>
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
        function formatCurrency(value) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(2) + 'M';
            } else if (value >= 1000) {
                return '$' + (value / 1000).toFixed(0) + 'K';
            }
            return '$' + value.toFixed(0);
        }

        function formatNumber(value) {
            return Math.round(value).toLocaleString();
        }

        function calculateResults() {
            // Get inputs
            const apSpend = parseFloat(document.getElementById('apSpend').value) * 1000000 || 50000000;
            const invoiceVolume = parseInt(document.getElementById('invoiceVolume').value) || 25000;
            const avgInvoice = parseFloat(document.getElementById('avgInvoice').value) || 2000;
            const communities = parseInt(document.getElementById('communities').value) || 35;
            const apTeam = parseInt(document.getElementById('apTeam').value) || 3;
            const detectionRate = parseInt(document.getElementById('detectionRate').value) || 60;

            // Industry benchmarks
            const duplicateRate = 0.005; // 0.5% industry average
            const recoveryRateAfterPayment = 0.40; // Only 40% recovered after payment
            const minutesPerManualReview = 15;
            const hourlyRate = 50;

            // Calculate duplicates
            const estimatedDuplicates = Math.round(invoiceVolume * duplicateRate);
            const detectedDuplicates = Math.round(estimatedDuplicates * (detectionRate / 100));
            const undetectedDuplicates = estimatedDuplicates - detectedDuplicates;
            
            // Calculate financial impact
            const duplicateValue = estimatedDuplicates * avgInvoice;
            const undetectedValue = undetectedDuplicates * avgInvoice;
            const recoveredValue = undetectedValue * recoveryRateAfterPayment;
            const lostValue = undetectedValue - recoveredValue;

            // Calculate labor
            const manualReviewHours = (estimatedDuplicates * minutesPerManualReview) / 60;
            const laborCost = manualReviewHours * hourlyRate;

            // Total exposure
            const totalExposure = lostValue + laborCost;

            // With AI detection (99% detection rate)
            const aiDetectionRate = 0.99;
            const aiPreventedDuplicates = Math.round(estimatedDuplicates * aiDetectionRate);
            const preventedAmount = aiPreventedDuplicates * avgInvoice * 0.95; // 95% prevented (vs current losses)
            const timeSaved = manualReviewHours * 0.85; // 85% reduction in manual review
            const threeYearSavings = (preventedAmount + (timeSaved * hourlyRate)) * 3;

            // Risk meter (0-100 scale based on exposure)
            const riskScore = Math.min(100, (totalExposure / 500000) * 100);

            // Update display
            document.getElementById('totalExposure').textContent = formatCurrency(totalExposure);
            document.getElementById('exposureSubtext').textContent = 
                `${formatNumber(undetectedDuplicates)} undetected duplicates × ${formatCurrency(avgInvoice)} avg value`;
            
            document.getElementById('meterFill').style.width = riskScore + '%';
            
            document.getElementById('estDuplicates').textContent = formatNumber(estimatedDuplicates);
            document.getElementById('undetected').textContent = formatNumber(undetectedDuplicates);
            document.getElementById('recoveryRate').textContent = '40%';
            document.getElementById('lostAmount').textContent = formatCurrency(lostValue);
            document.getElementById('reviewHours').textContent = formatNumber(manualReviewHours);
            document.getElementById('laborCost').textContent = formatCurrency(laborCost);

            document.getElementById('preventedAmount').textContent = formatCurrency(preventedAmount);
            document.getElementById('timeSaved').textContent = formatNumber(timeSaved);
            document.getElementById('threeYearSavings').textContent = formatCurrency(threeYearSavings);

            // Show results
           // document.getElementById('results').classList.add('visible');
            
            // Scroll to results
            document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
           openModal();
        }
       


    </script>
 <script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 295) {
        console.log("GF 292 confirmation callback fired!");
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
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>