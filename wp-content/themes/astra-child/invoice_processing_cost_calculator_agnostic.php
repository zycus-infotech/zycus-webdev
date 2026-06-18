<?php
/*
Template Name: IPC Calculator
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
    padding: 170px 20px 50px;
    color: white;
    min-height: 200px;
}
         .header-content {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            height: 36px;
        }

        .header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: white;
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
  background: rgba(255,255,255,.2) !important;
  border: 0;
  color: #fff !important;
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
  color:#fff;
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
#leadModal {
    display: none;
    opacity: 0;
    pointer-events: none;
}

#leadModal.active {
    display: flex;
    opacity: 1;
    pointer-events: auto;
}


/* Modal css */
        @media (max-width: 768px) {
            
                      .header {
    background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
    padding: 95px 20px 50px;
    color: white;
    min-height: 150px;
}
            .header h1 {
                font-size: 1.7rem;
                font-weight:600;
            }
        }
       

        .container {
            max-width: 1000px;
            margin: 32px auto 40px;
            padding: 0 20px;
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
            font-size: 1.3rem;
            color: #003DA5;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .card-body {
            padding: 32px;
        }

        .pain-point-banner {
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pain-point-banner .icon {
            font-size: 1.5rem;
        }

        .pain-point-banner .text {
            font-size: 0.95rem;
            color: #0369a1;
        }

        .pain-point-banner strong {
            color: #0c4a6e;
        }

        .input-section {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title .step {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .input-group label {
            font-weight: 600;
            color: #334155;
            font-size: 0.9rem;
        }

        .input-group label span {
            font-weight: 400;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .input-group input,
        .input-group select {
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #00C7B1;
            box-shadow: 0 0 0 3px rgba(0, 199, 177, 0.1);
        }

        .input-group input::placeholder {
            color: #cbd5e1;
        }

        .slider-group {
            margin-top: 8px;
        }

        .slider-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .slider-value {
            font-weight: 700;
            color: #003DA5;
            font-size: 1.1rem;
        }

        .slider {
            width: 100%;
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            outline: none;
            -webkit-appearance: none;
            appearance: none;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 61, 165, 0.3);
        }

        .slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            cursor: pointer;
            border: none;
        }

        .process-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        @media (max-width: 600px) {
            .pain-point-banner {
    background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
    border: 1px solid #bae6fd;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 14px;
    flex-direction: column;
}
            .process-cards {
                grid-template-columns: 1fr;
            }
        }

        .process-card {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .process-card:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .process-card.selected {
            border-color: #003DA5;
            background: linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%);
        }

        .process-card .icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .process-card .title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .process-card .desc {
            font-size: 0.8rem;
            color: #64748b;
        }

        .process-card.selected .title {
            color: #003DA5;
        }

        .calculate-btn {
            background: linear-gradient(135deg, #0035af 0%, #2575fc 100%);
            color: white;
            border: none;
            padding: 16px 48px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0, 199, 177, 0.3);
        }

        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 199, 177, 0.4);
            color:#fff !important;
        }

        /* Results Section */
        .results-section {
            display: none;
            margin-top: 32px;
            padding-top: 32px;
            border-top: 2px solid #e2e8f0;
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
            margin-bottom: 28px;
        }

        .results-header h3 {
            font-size: 1.5rem;
            color: #003DA5;
            margin-bottom: 6px;
        }

        .results-header p {
            color: #64748b;
        }

        .savings-hero {
            background: linear-gradient(135deg, #003DA5 0%, #0067B9 100%);
            border-radius: 16px;
            padding: 32px;
            text-align: center;
            color: white;
            margin-bottom: 28px;
        }

        .savings-hero .label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .savings-hero .amount {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }

        .savings-hero .subtext {
            font-size: 1rem;
            opacity: 0.85;
        }

        .comparison-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 20px;
            margin-bottom: 28px;
            align-items: stretch;
        }

        @media (max-width: 700px) {
            .comparison-grid {
                grid-template-columns: 1fr;
            }
            .comparison-arrow {
                transform: rotate(90deg);
            }
        }

        .comparison-card {
            border-radius: 12px;
            padding: 24px;
            text-align: center;
        }

        .comparison-card.current {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 2px solid #fca5a5;
        }

        .comparison-card.future {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2px solid #86efac;
        }

        .comparison-card .card-label {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .comparison-card.current .card-label {
            color: #dc2626;
        }

        .comparison-card.future .card-label {
            color: #16a34a;
        }

        .comparison-card .big-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .comparison-card.current .big-number {
            color: #b91c1c;
        }

        .comparison-card.future .big-number {
            color: #15803d;
        }

        .comparison-card .number-label {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 16px;
        }

        .comparison-card .stat-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-top: 1px solid rgba(0,0,0,0.08);
            font-size: 0.85rem;
        }

        .comparison-card .stat-row .stat-label {
            color: #64748b;
        }

        .comparison-card .stat-row .stat-value {
            font-weight: 600;
            color: #334155;
        }

        .comparison-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #00C7B1;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .metric-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .metric-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #003DA5;
            margin-bottom: 4px;
        }

        .metric-card .label {
            font-size: 0.85rem;
            color: #64748b;
        }

        .metric-card.highlight {
            background: linear-gradient(135deg, #00C7B1 0%, #0095C8 100%);
            border: none;
        }

        .metric-card.highlight .value,
        .metric-card.highlight .label {
            color: white;
        }

        .breakdown-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .breakdown-section h4 {
            color: #003DA5;
            font-size: 1.1rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
        }

        .breakdown-table th,
        .breakdown-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .breakdown-table th {
            font-weight: 600;
            color: #475569;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .breakdown-table td {
            font-size: 0.95rem;
            color: #334155;
        }

        .breakdown-table .current-col {
            color: #dc2626;
            font-weight: 600;
        }

        .breakdown-table .future-col {
            color: #16a34a;
            font-weight: 600;
        }

        .breakdown-table .savings-col {
            color: #003DA5;
            font-weight: 700;
        }

        .cta-section {
            background: linear-gradient(135deg, #003DA5 0%, #0067B9 100%);
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            color: white;
        }

        .cta-section h4 {
            font-size: 1.4rem;
            margin-bottom: 12px;
            color:#fff !important;
        }

        .cta-section p {
            opacity: 0.9;
            margin-bottom: 24px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            font-family: 'DM Sans', sans-serif;
        }

        .cta-btn.primary {
            background: #00C7B1;
            color: white;
        }

        .cta-btn.primary:hover {
            background: #00b3a0;
            transform: translateY(-2px);
        }

        .cta-btn.secondary {
            background: white;
            color: #003DA5;
        }

        .cta-btn.secondary:hover {
            background: #f0f7ff;
            transform: translateY(-2px);
        }

        .cta-btn.tertiary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .cta-btn.tertiary:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .footer {
            text-align: center;
            padding: 24px;
            color: #64748b;
            font-size: 0.85rem;
        }

        .footer a {
            color: #0095C8;
            text-decoration: none;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.visible {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 16px;
            padding: 32px;
            max-width: 420px;
            width: 100%;
            position: relative;
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal h3 {
            color: #003DA5;
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .modal > p {
            color: #64748b;
            margin-bottom: 24px;
        }

        .modal-form .form-group {
            margin-bottom: 16px;
        }

        .modal-form label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .modal-form input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
        }

        .modal-form input:focus {
            outline: none;
            border-color: #00C7B1;
        }

        .modal-submit {
            width: 100%;
            background: linear-gradient(135deg, #00C7B1 0%, #0095C8 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            font-family: 'DM Sans', sans-serif;
        }

        .modal-submit:hover {
            opacity: 0.95;
        }

        .modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #94a3b8;
        }

        .modal-upgrade {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 0.85rem;
            color: #64748b;
        }

        .modal-upgrade a {
            color: #003DA5;
            font-weight: 600;
            text-decoration: none;
        }

        .modal-upgrade a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <header class="header">
        <div class="header-content">
            
            <h1>Invoice Processing Cost Calculator</h1>
        </div>
    </header>

    <div class="container">
        <div class="calculator-card">
            <div class="card-header">
                <h2>💰 See how much you could save by automating invoice processing</h2>
                <!--<p>See how much you could save by automating invoice processing</p>-->
            </div>

            <div class="card-body">
                <!--<div class="pain-point-banner">-->
                <!--    <span class="icon">📊</span>-->
                <!--    <span class="text"><strong>Industry Benchmark:</strong> Manual invoice processing costs $15/invoice vs. $3 automated — that's 80% potential savings.</span>-->
                <!--</div>-->

                <!-- Step 1: Invoice Volume -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">1</span>
                        Invoice Volume
                    </div>
                    <div class="input-grid">
                        <div class="input-group">
                            <label>Monthly Invoices</label>
                            <input type="number" id="monthlyInvoices" value="2500" min="100" max="1000000" placeholder="e.g. 2500">
                        </div>
                        <div class="input-group">
                            <label>Average Invoice Value <span>($)</span></label>
                            <input type="number" id="avgInvoiceValue" value="5000" min="100" max="1000000" placeholder="e.g. 5000">
                        </div>
                        <div class="input-group">
                            <label>Number of Suppliers</label>
                            <input type="number" id="supplierCount" value="200" min="10" max="10000" placeholder="e.g. 200">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Current Process -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">2</span>
                        Current Process
                    </div>
                    <div class="process-cards" id="processCards">
                        <div class="process-card selected" data-value="manual" onclick="selectProcess(this)">
                            <div class="icon">📝</div>
                            <div class="title">Mostly Manual</div>
                            <div class="desc">Email, paper, spreadsheets</div>
                        </div>
                        <div class="process-card" data-value="partial" onclick="selectProcess(this)">
                            <div class="icon">⚙️</div>
                            <div class="title">Partially Automated</div>
                            <div class="desc">Some digital capture</div>
                        </div>
                        <div class="process-card" data-value="automated" onclick="selectProcess(this)">
                            <div class="icon">🤖</div>
                            <div class="title">Mostly Automated</div>
                            <div class="desc">Looking to optimize</div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Team & Time -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">3</span>
                        Team & Time
                    </div>
                    <div class="input-grid">
                        <div class="input-group">
                            <label>AP Team Size <span>(FTEs)</span></label>
                            <input type="number" id="apTeamSize" value="4" min="1" max="500" step="0.5">
                        </div>
                        <div class="input-group">
                            <label>Avg. Processing Time <span>(mins/invoice)</span></label>
                            <input type="number" id="processingTime" value="15" min="1" max="120">
                        </div>
                        <div class="input-group">
                            <label>Fully Loaded Labor Cost <span>($/hour)</span></label>
                            <input type="number" id="laborCost" value="45" min="15" max="200">
                        </div>
                    </div>
                </div>

                <!-- Step 4: Error & Exception Rate -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">4</span>
                        Exceptions & Errors
                    </div>
                    <div class="input-grid">
                        <div class="input-group slider-group">
                            <label>Invoice Exception Rate</label>
                            <div class="slider-header">
                                <span>Invoices requiring manual intervention</span>
                                <span class="slider-value" id="exceptionRateValue">25%</span>
                            </div>
                            <input type="range" class="slider" id="exceptionRate" min="5" max="60" value="25" oninput="updateSlider('exceptionRate', 'exceptionRateValue', '%')">
                        </div>
                        <div class="input-group slider-group">
                            <label>Late Payment Rate</label>
                            <div class="slider-header">
                                <span>Invoices paid after due date</span>
                                <span class="slider-value" id="latePaymentValue">15%</span>
                            </div>
                            <input type="range" class="slider" id="latePaymentRate" min="0" max="50" value="15" oninput="updateSlider('latePaymentRate', 'latePaymentValue', '%')">
                        </div>
                    </div>
                </div>

                <button class="calculate-btn" onclick="calculateSavings()">
                    Calculate My Savings
                    <span class="arrow">→</span>
                </button>

                <!-- Results Section -->
                <div class="results-section" id="results">
                    <div class="results-header">
                        <h3>Your AP Automation Savings</h3>
                        <p>Based on your inputs, here's what automation could mean for you</p>
                    </div>

                    <div class="savings-hero">
                        <div class="label">Estimated Annual Savings</div>
                        <div class="amount" id="totalSavings">$324,000</div>
                        <div class="subtext">That's <span id="savingsPercent">67%</span> reduction in processing costs</div>
                    </div>

                    <div class="comparison-grid">
                        <div class="comparison-card current">
                            <div class="card-label">Current State</div>
                            <div class="big-number" id="currentCostPerInvoice">$16.20</div>
                            <div class="number-label">per invoice</div>
                            <div class="stat-row">
                                <span class="stat-label">Annual Cost</span>
                                <span class="stat-value" id="currentAnnualCost">$486,000</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">Processing Hours</span>
                                <span class="stat-value" id="currentHours">7,500 hrs</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">Exception Cost</span>
                                <span class="stat-value" id="currentExceptionCost">$45,000</span>
                            </div>
                        </div>

                        <div class="comparison-arrow">→</div>

                        <div class="comparison-card future">
                            <div class="card-label">With Automation</div>
                            <div class="big-number" id="futureCostPerInvoice">$5.40</div>
                            <div class="number-label">per invoice</div>
                            <div class="stat-row">
                                <span class="stat-label">Annual Cost</span>
                                <span class="stat-value" id="futureAnnualCost">$162,000</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">Processing Hours</span>
                                <span class="stat-value" id="futureHours">2,500 hrs</span>
                            </div>
                            <div class="stat-row">
                                <span class="stat-label">Exception Cost</span>
                                <span class="stat-value" id="futureExceptionCost">$9,000</span>
                            </div>
                        </div>
                    </div>

                    <div class="metrics-grid">
                        <div class="metric-card highlight">
                            <div class="value" id="roiPercent">312%</div>
                            <div class="label">First Year ROI</div>
                        </div>
                        <div class="metric-card">
                            <div class="value" id="paybackMonths">4</div>
                            <div class="label">Months to Payback</div>
                        </div>
                        <div class="metric-card">
                            <div class="value" id="hoursSaved">5,000</div>
                            <div class="label">Hours Saved/Year</div>
                        </div>
                        <div class="metric-card">
                            <div class="value" id="ftesFreed">2.4</div>
                            <div class="label">FTEs Redeployed</div>
                        </div>
                    </div>

                    <div class="breakdown-section">
                        <h4>📋 Detailed Cost Breakdown</h4>
                        <table class="breakdown-table">
                            <thead>
                                <tr>
                                    <th>Cost Category</th>
                                    <th>Current</th>
                                    <th>Automated</th>
                                    <th>Savings</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Labor (Processing)</td>
                                    <td class="current-col" id="breakdownLaborCurrent">$337,500</td>
                                    <td class="future-col" id="breakdownLaborFuture">$112,500</td>
                                    <td class="savings-col" id="breakdownLaborSavings">$225,000</td>
                                </tr>
                                <tr>
                                    <td>Exception Handling</td>
                                    <td class="current-col" id="breakdownExceptionCurrent">$45,000</td>
                                    <td class="future-col" id="breakdownExceptionFuture">$9,000</td>
                                    <td class="savings-col" id="breakdownExceptionSavings">$36,000</td>
                                </tr>
                                <tr>
                                    <td>Late Payment Penalties</td>
                                    <td class="current-col" id="breakdownLateCurrent">$67,500</td>
                                    <td class="future-col" id="breakdownLateFuture">$13,500</td>
                                    <td class="savings-col" id="breakdownLateSavings">$54,000</td>
                                </tr>
                                <tr>
                                    <td>Early Payment Discounts Lost</td>
                                    <td class="current-col" id="breakdownDiscountCurrent">$36,000</td>
                                    <td class="future-col" id="breakdownDiscountFuture">$9,000</td>
                                    <td class="savings-col" id="breakdownDiscountSavings">$27,000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="cta-section">
                        <h4>Ready to Capture These Savings?</h4>
                        <!--<p>Get a personalized ROI analysis with implementation timeline and expected results for your organization.</p>-->
                        <div class="cta-buttons" style="margin-top:20px;">
                            <!--<button class="cta-btn primary" onclick="openEmailModal()">Email Me These Results</button>-->
                            <!--<button class="cta-btn secondary" onclick="openModal()">Get Full ROI Report →</button>-->
                            <a href="https://staging.zycus.com/request-a-demo" class="cta-btn tertiary">Schedule a Demo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--<footer class="footer">-->
    <!--    <p>© 2025 Zycus. Invoice Automation for Modern Finance Teams. <a href="#">Privacy Policy</a> | <a href="#">Contact Us</a></p>-->
    <!--</footer>-->

      <!-- Lead Capture Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-content">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3>Unlock Your Results</h3>
      <p>Multi-State License Compliance Tracker</p>
    </div>
    <div class="modal-body">
         <?php echo do_shortcode('[gravityform id="300" title="false" description="false" ajax="true" ajax="true"]'); ?>
      <!--<form id="leadForm" onsubmit="submitLead(event)" style="display:none;">-->
      <!--  <div class="modal-field">-->
      <!--    <label>First Name <span class="required">*</span></label>-->
      <!--    <input type="text" id="firstName" required placeholder="John">-->
      <!--  </div>-->
      <!--  <div class="modal-field">-->
      <!--    <label>Last Name <span class="required">*</span></label>-->
      <!--    <input type="text" id="lastName" required placeholder="Smith">-->
      <!--  </div>-->
      <!--  <div class="modal-field">-->
      <!--    <label>Work Email <span class="required">*</span></label>-->
      <!--    <input type="email" id="email" required placeholder="john@company.com">-->
      <!--  </div>-->
      <!--  <div class="modal-field">-->
      <!--    <label>Company <span class="required">*</span></label>-->
      <!--    <input type="text" id="company" required placeholder="Acme Healthcare">-->
      <!--  </div>-->
      <!--  <div class="modal-field">-->
      <!--    <label>Job Title</label>-->
      <!--    <input type="text" id="title" placeholder="VP Procurement">-->
      <!--  </div>-->
      <!--  <button type="submit" class="btn-modal-submit">-->
      <!--    View My Results →-->
      <!--  </button>-->
      <!--</form>-->
      <p class="modal-footer">
        By submitting, you agree to our <a href="/privacy-policy" target="_blank">Privacy Policy</a>.<br>
        We'll never share your information.
      </p>
    </div>
  </div>
</div>

    <!-- Email Results Modal -->
    <!--<div class="modal-overlay" id="emailModalOverlay">-->
    <!--    <div class="modal">-->
    <!--        <h3>Email Your Results</h3>-->
    <!--        <p>We'll send a summary of your savings calculation to your inbox.</p>-->
    <!--        <form class="modal-form" onsubmit="submitEmailForm(event)">-->
    <!--            <div class="form-group">-->
    <!--                <label>Work Email *</label>-->
    <!--                <input type="email" id="emailFormEmail" required placeholder="john@company.com">-->
    <!--            </div>-->
    <!--            <button type="submit" class="modal-submit">Send Results →</button>-->
    <!--        </form>-->
    <!--        <p class="modal-upgrade">Want the full ROI report with implementation details? <a href="#" onclick="switchToFullModal(event)">Get the complete analysis →</a></p>-->
    <!--        <button class="modal-close" onclick="closeEmailModal()">×</button>-->
    <!--    </div>-->
    <!--</div>-->

    <script>
        let selectedProcess = 'manual';

        function selectProcess(element) {
            document.querySelectorAll('.process-card').forEach(card => card.classList.remove('selected'));
            element.classList.add('selected');
            selectedProcess = element.dataset.value;
        }

        function updateSlider(sliderId, valueId, suffix) {
            const value = document.getElementById(sliderId).value;
            document.getElementById(valueId).textContent = value + suffix;
        }

        function formatCurrency(value) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(1) + 'M';
            } else if (value >= 1000) {
                return '$' + Math.round(value / 1000) + 'K';
            }
            return '$' + Math.round(value);
        }

        function formatNumber(value) {
            if (value >= 1000) {
                return Math.round(value).toLocaleString();
            }
            return Math.round(value);
        }

        function calculateSavings() {
            // Get inputs
            const monthlyInvoices = parseInt(document.getElementById('monthlyInvoices').value) || 2500;
            const avgInvoiceValue = parseFloat(document.getElementById('avgInvoiceValue').value) || 5000;
            const supplierCount = parseInt(document.getElementById('supplierCount').value) || 200;
            const apTeamSize = parseFloat(document.getElementById('apTeamSize').value) || 4;
            const processingTime = parseInt(document.getElementById('processingTime').value) || 15;
            const laborCost = parseFloat(document.getElementById('laborCost').value) || 45;
            const exceptionRate = parseInt(document.getElementById('exceptionRate').value) || 25;
            const latePaymentRate = parseInt(document.getElementById('latePaymentRate').value) || 15;

            const annualInvoices = monthlyInvoices * 12;
            const annualSpend = annualInvoices * avgInvoiceValue;

            // Process efficiency multipliers
            const processMultipliers = {
                'manual': { efficiency: 1.0, exceptionMult: 1.0 },
                'partial': { efficiency: 0.7, exceptionMult: 0.8 },
                'automated': { efficiency: 0.5, exceptionMult: 0.6 }
            };

            const currentMult = processMultipliers[selectedProcess];

            // Current state calculations
            const currentProcessingHours = (annualInvoices * processingTime / 60) * currentMult.efficiency;
            const currentLaborCost = currentProcessingHours * laborCost;
            
            const currentExceptionInvoices = annualInvoices * (exceptionRate / 100) * currentMult.exceptionMult;
            const exceptionHandlingTime = 30; // minutes per exception
            const currentExceptionCost = (currentExceptionInvoices * exceptionHandlingTime / 60) * laborCost;
            
            const latePaymentPenalty = 0.015; // 1.5% average penalty
            const currentLateInvoices = annualInvoices * (latePaymentRate / 100);
            const currentLateCost = currentLateInvoices * avgInvoiceValue * latePaymentPenalty;
            
            const earlyPaymentDiscount = 0.02; // 2% typical early pay discount
            const missedDiscountRate = latePaymentRate / 100 * 0.8; // Assume late payers miss discounts
            const currentDiscountLost = annualSpend * missedDiscountRate * earlyPaymentDiscount;

            const currentTotalCost = currentLaborCost + currentExceptionCost + currentLateCost + currentDiscountLost;
            const currentCostPerInvoice = currentTotalCost / annualInvoices;

            // Future state (automated) calculations
            const automationEfficiency = 0.33; // 67% reduction in processing time
            const futureProcessingHours = currentProcessingHours * automationEfficiency;
            const futureLaborCost = futureProcessingHours * laborCost;

            const automatedExceptionRate = 0.2; // 80% reduction in exceptions
            const futureExceptionCost = currentExceptionCost * automatedExceptionRate;

            const automatedLateRate = 0.2; // 80% reduction in late payments
            const futureLateCost = currentLateCost * automatedLateRate;

            const futureDiscountLost = currentDiscountLost * 0.25; // Capture 75% more discounts

            const futureTotalCost = futureLaborCost + futureExceptionCost + futureLateCost + futureDiscountLost;
            const futureCostPerInvoice = futureTotalCost / annualInvoices;

            // Savings calculations
            const totalSavings = currentTotalCost - futureTotalCost;
            const savingsPercent = Math.round((totalSavings / currentTotalCost) * 100);
            const hoursSaved = currentProcessingHours - futureProcessingHours;
            const ftesFreed = hoursSaved / 2080; // Standard work hours per year

            // ROI calculations (assuming implementation cost)
            const implementationCost = Math.max(50000, annualInvoices * 2); // Base + volume-based
            const annualPlatformCost = Math.max(30000, annualInvoices * 1.5);
            const netFirstYearSavings = totalSavings - implementationCost - annualPlatformCost;
            const roi = Math.round((netFirstYearSavings / (implementationCost + annualPlatformCost)) * 100);
            const paybackMonths = Math.max(2, Math.round((implementationCost + annualPlatformCost) / (totalSavings / 12)));

            // Update UI - Hero
            document.getElementById('totalSavings').textContent = formatCurrency(totalSavings);
            document.getElementById('savingsPercent').textContent = savingsPercent + '%';

            // Update UI - Comparison cards
            document.getElementById('currentCostPerInvoice').textContent = '$' + currentCostPerInvoice.toFixed(2);
            document.getElementById('currentAnnualCost').textContent = formatCurrency(currentTotalCost);
            document.getElementById('currentHours').textContent = formatNumber(currentProcessingHours) + ' hrs';
            document.getElementById('currentExceptionCost').textContent = formatCurrency(currentExceptionCost);

            document.getElementById('futureCostPerInvoice').textContent = '$' + futureCostPerInvoice.toFixed(2);
            document.getElementById('futureAnnualCost').textContent = formatCurrency(futureTotalCost);
            document.getElementById('futureHours').textContent = formatNumber(futureProcessingHours) + ' hrs';
            document.getElementById('futureExceptionCost').textContent = formatCurrency(futureExceptionCost);

            // Update UI - Metrics
            document.getElementById('roiPercent').textContent = roi + '%';
            document.getElementById('paybackMonths').textContent = paybackMonths;
            document.getElementById('hoursSaved').textContent = formatNumber(hoursSaved);
            document.getElementById('ftesFreed').textContent = ftesFreed.toFixed(1);

            // Update UI - Breakdown table
            document.getElementById('breakdownLaborCurrent').textContent = formatCurrency(currentLaborCost);
            document.getElementById('breakdownLaborFuture').textContent = formatCurrency(futureLaborCost);
            document.getElementById('breakdownLaborSavings').textContent = formatCurrency(currentLaborCost - futureLaborCost);

            document.getElementById('breakdownExceptionCurrent').textContent = formatCurrency(currentExceptionCost);
            document.getElementById('breakdownExceptionFuture').textContent = formatCurrency(futureExceptionCost);
            document.getElementById('breakdownExceptionSavings').textContent = formatCurrency(currentExceptionCost - futureExceptionCost);

            document.getElementById('breakdownLateCurrent').textContent = formatCurrency(currentLateCost);
            document.getElementById('breakdownLateFuture').textContent = formatCurrency(futureLateCost);
            document.getElementById('breakdownLateSavings').textContent = formatCurrency(currentLateCost - futureLateCost);

            document.getElementById('breakdownDiscountCurrent').textContent = formatCurrency(currentDiscountLost);
            document.getElementById('breakdownDiscountFuture').textContent = formatCurrency(futureDiscountLost);
            document.getElementById('breakdownDiscountSavings').textContent = formatCurrency(currentDiscountLost - futureDiscountLost);

            // // Show results
            // document.getElementById('results').classList.add('visible');
            // document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            const results = document.getElementById('results');

            if (results && results.classList.contains('visible')) {
                // Results already visible → go to results
                results.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                // Results NOT visible → open modal
                openModal();
            }
        }

        // function openModal() {
        //     document.getElementById('modalOverlay').classList.add('visible');
        // }

        // function closeModal() {
        //     document.getElementById('modalOverlay').classList.remove('visible');
        // }

        // function submitForm(e) {
        //     e.preventDefault();
        //     alert('Thank you! Your personalized ROI report will be sent to ' + document.getElementById('formEmail').value);
        //     closeModal();
        // }

        function openEmailModal() {
            document.getElementById('emailModalOverlay').classList.add('visible');
        }

        function closeEmailModal() {
            document.getElementById('emailModalOverlay').classList.remove('visible');
        }

        function submitEmailForm(e) {
            e.preventDefault();
            alert('Thank you! Your results summary will be sent to ' + document.getElementById('emailFormEmail').value);
            closeEmailModal();
        }

        function switchToFullModal(e) {
            e.preventDefault();
            closeEmailModal();
            openModal();
        }

        // Close modal on overlay click
        document.getElementById('modalOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.getElementById('emailModalOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeEmailModal();
        });
    </script>
<script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 300) {
        console.log("GF 300 confirmation callback fired!");
        document.getElementById('results').classList.add('visible');
        closeModal();
    }
});
function isResultsVisible() {
    const results = document.getElementById('results');
    return results && results.classList.contains('visible');
}

function openModal() {
    const modal = document.getElementById('leadModal');

    // HARD reset (important if user closed earlier)
    modal.classList.remove('active');
    modal.style.display = 'flex';

    // Force reflow (this fixes “won’t reopen” bugs)
    modal.offsetHeight;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}


function closeModal() {
    const modal = document.getElementById('leadModal');

    modal.classList.remove('active');

    // DO NOT force display:none
    // modal.style.setProperty('display', 'none', 'important');

    document.body.style.overflow = 'auto';
}

// Close when clicking outside modal content
document.getElementById('leadModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
 <?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>