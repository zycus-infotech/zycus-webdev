 <?php
/*
Template Name: MSLC Tracker 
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
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #0095C8;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .pain-point-banner .icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        .pain-point-banner p {
            color: #0369a1;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .pain-point-banner strong {
            color: #003DA5;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #003DA5;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .step {
            background: #00C7B1;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .input-section {
            margin-bottom: 32px;
        }

        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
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

        input[type="number"], select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
            background: white;
        }

        input[type="number"]:focus, select:focus {
            outline: none;
            border-color: #00C7B1;
            box-shadow: 0 0 0 3px rgba(0, 199, 177, 0.15);
        }

        .has-prefix input {
            padding-left: 32px;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .checkbox-item:hover {
            border-color: #00C7B1;
            background: #f0fdfa;
        }

        .checkbox-item.selected {
            border-color: #00C7B1;
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);
        }

        .checkbox-item input {
            display: none;
        }

        .checkbox-item .checkmark {
            width: 20px;
            height: 20px;
            border: 2px solid #cbd5e1;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .checkbox-item.selected .checkmark {
            background: #00C7B1;
            border-color: #00C7B1;
        }

        .checkbox-item .checkmark::after {
            content: '✓';
            color: white;
            font-size: 12px;
            font-weight: 700;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .checkbox-item.selected .checkmark::after {
            opacity: 1;
        }

        .checkbox-item .label-text {
            font-size: 0.9rem;
            color: #334155;
        }

        .checkbox-item .label-desc {
            font-size: 0.75rem;
            color: #64748b;
            display: block;
        }

        .state-selector {
            margin-bottom: 24px;
        }

        .state-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 8px;
            max-height: 280px;
            overflow-y: auto;
            padding: 16px;
            background: #f8fafc;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
        }

        .state-btn {
            padding: 10px 8px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-align: center;
        }

        .state-btn:hover {
            border-color: #0095C8;
            background: #f0f9ff;
        }

        .state-btn.selected {
            border-color: #f59e0b;
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            color: white;
        }

        .state-btn.has-license {
            border-color: #10b981;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
        }

        .state-controls {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .selection-mode {
            background: #f8fafc;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .mode-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.95rem;
        }

        .mode-toggle {
            display: flex;
            gap: 8px;
        }

        .mode-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            font-size: 0.9rem;
            font-weight: 600;
            color:#2d2d2d !important;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }

        .mode-btn:hover {
            border-color: #003DA5;
        }

        .mode-btn.active {
    border-color: #003DA5;
    background: #f0f7ff;
    color: #003da5;
}

        .mode-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
        }

        .mode-dot.operating {
            background: #f59e0b;
        }

        .mode-dot.licensed {
            background: #10b981;
        }

        .state-control-btn {
            padding: 8px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            color: #475569;
            transition: all 0.2s;
        }

        .state-control-btn:hover {
            border-color: #0095C8;
            background: #f0f9ff;
        }

        .state-legend {
            display: flex;
            gap: 20px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: #64748b;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }

        .legend-dot.operating {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .legend-dot.licensed {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .legend-dot.gap {
            background: #fbbf24;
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
            color:#fff;
        }

        .calculate-btn .arrow {
            transition: transform 0.3s;
        }

        .calculate-btn:hover .arrow {
            transform: translateX(4px);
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

        .risk-meter {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 28px;
            text-align: center;
        }

        .risk-meter h4 {
            color: #475569;
            font-size: 1rem;
            margin-bottom: 16px;
        }

        .risk-score {
            font-size: 4rem;
            font-weight: 700;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 8px;
        }

        .risk-label {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 6px 20px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 16px;
        }

        .risk-label.high {
            background: #fef2f2;
            color: #dc2626;
        }

        .risk-label.medium {
            background: #fffbeb;
            color: #d97706;
        }

        .risk-label.low {
            background: #f0fdf4;
            color: #16a34a;
        }

        .risk-subtext {
            color: #64748b;
            font-size: 0.9rem;
        }

        .meter-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            margin-top: 20px;
        }

        .meter-fill {
            height: 100%;
            border-radius: 6px;
            transition: width 1s ease;
            background: linear-gradient(90deg, #16a34a 0%, #fbbf24 50%, #dc2626 100%);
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .result-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .result-card .label {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
        }

        .result-card .value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #003DA5;
            margin-bottom: 4px;
        }

        .result-card .subtext {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .result-card.warning {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-color: #fbbf24;
        }

        .result-card.warning .value {
            color: #d97706;
        }

        .result-card.danger {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border-color: #f87171;
        }

        .result-card.danger .value {
            color: #dc2626;
        }

        .result-card.highlight {
            background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);
            border-color: #00C7B1;
        }

        .result-card.highlight .value {
            color: #00C7B1;
        }

        .gap-analysis {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .gap-analysis h4 {
            color: #003DA5;
            font-size: 1.1rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gap-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 8px;
        }

        .gap-item {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fbbf24;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #92400e;
            text-align: center;
        }

        .gap-item.critical {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border-color: #f87171;
            color: #b91c1c;
        }

        .cost-breakdown {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #0095C8;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .cost-breakdown h4 {
            color: #003DA5;
            font-size: 1.1rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cost-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        .cost-item {
            text-align: center;
        }

        .cost-item .amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #003DA5;
        }

        .cost-item .desc {
            font-size: 0.85rem;
            color: #0369a1;
            margin-top: 4px;
        }

        .procurement-impact {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2px solid #22c55e;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .procurement-impact h4 {
            color: #166534;
            font-size: 1.1rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .procurement-impact p {
            color: #15803d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .procurement-impact ul {
            margin-top: 12px;
            padding-left: 20px;
        }

        .procurement-impact li {
            color: #15803d;
            font-size: 0.9rem;
            margin-bottom: 6px;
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
            color:#fff;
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

        .footer a:hover {
            text-decoration: underline;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.visible {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 16px;
            max-width: 500px;
            width: 100%;
            padding: 32px;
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

        .modal p {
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
            
            .state-grid {
                grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            }
        }
    </style>

    <header class="header">
        <div class="header-content">
            
            <h1>Multi-State License Compliance Tracker</h1>
        </div>
    </header>

    <div class="container">
        <div class="calculator-card">
            <div class="card-header">
                <h2>📋 Compliance Gap Assessment</h2>
                <p>Answer a few questions to understand your multi-state licensing exposure</p>
            </div>

            <div class="card-body">
                <!--<div class="pain-point-banner">-->
                <!--    <span class="icon">⚠️</span>-->
                <!--    <p><strong>Did you know?</strong> Alternate lenders operating across multiple states face an average of <strong>$50,000–$150,000</strong> in annual licensing costs, plus <strong>3–6 months</strong> per state for new license applications. Fragmented procurement processes make compliance tracking harder.</p>-->
                <!--</div>-->

                <!-- Step 1: Business Profile -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">1</span>
                        Business Profile
                    </div>
                    <div class="input-grid">
                        <div class="input-group">
                            <label>Annual Revenue <span>(in millions)</span></label>
                            <div class="input-wrapper has-prefix">
                                <span class="prefix">$</span>
                                <input type="number" id="annualRevenue" value="400" min="1" max="5000" step="10">
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Number of Employees</label>
                            <input type="number" id="employees" value="150" min="1" max="10000">
                        </div>
                        <div class="input-group">
                            <label>Annual Loan Originations <span>(in millions)</span></label>
                            <div class="input-wrapper has-prefix">
                                <span class="prefix">$</span>
                                <input type="number" id="loanOriginations" value="500" min="1" max="10000" step="10">
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Number of Active Vendors/Suppliers</label>
                            <input type="number" id="vendorCount" value="150" min="1" max="5000">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Product Types -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">2</span>
                        Lending Products Offered
                    </div>
                    <div class="checkbox-grid" id="productTypes">
                        <label class="checkbox-item" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="consumer" checked>
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Consumer Lending</span>
                                <span class="label-desc">Personal loans, credit lines</span>
                            </div>
                        </label>
                        <label class="checkbox-item" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="commercial">
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Commercial Lending</span>
                                <span class="label-desc">Business loans, SMB credit</span>
                            </div>
                        </label>
                        <label class="checkbox-item" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="mortgage">
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Mortgage Lending</span>
                                <span class="label-desc">Home loans, refinancing</span>
                            </div>
                        </label>
                        <label class="checkbox-item selected" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="moneytransmission" checked>
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Money Transmission</span>
                                <span class="label-desc">Payments, transfers</span>
                            </div>
                        </label>
                        <label class="checkbox-item" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="debtcollection">
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Debt Collection</span>
                                <span class="label-desc">Servicing, collections</span>
                            </div>
                        </label>
                        <label class="checkbox-item" onclick="toggleCheckbox(this)">
                            <input type="checkbox" value="loanservicing">
                            <span class="checkmark"></span>
                            <div>
                                <span class="label-text">Loan Servicing</span>
                                <span class="label-desc">Third-party servicing</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Step 3: States of Operation -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">3</span>
                        States of Operation
                    </div>
                    
                    <div class="selection-mode">
                        <span class="mode-label">I'm marking states as:</span>
                        <div class="mode-toggle">
                            <button class="mode-btn active" id="modeOperating" onclick="setMode('operating')">
                                <span class="mode-dot operating"></span>
                                Need License
                            </button>
                            <button class="mode-btn" id="modeLicensed" onclick="setMode('licensed')">
                                <span class="mode-dot licensed"></span>
                                Already Licensed
                            </button>
                        </div>
                    </div>
                    
                    <div class="state-controls">
                        <button class="state-control-btn" onclick="selectAllStates()">Select All</button>
                        <button class="state-control-btn" onclick="clearAllStates()">Clear All</button>
                        <button class="state-control-btn" onclick="selectTopStates()">Top 20 States</button>
                    </div>

                    <div class="state-grid" id="stateGrid"></div>

                    <div class="state-legend">
                        <div class="legend-item">
                            <span class="legend-dot operating"></span>
                            Need License
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot licensed"></span>
                            Already Licensed
                        </div>
                    </div>
                </div>

                <!-- Step 4: Current Compliance Status -->
                <div class="input-section">
                    <div class="section-title">
                        <span class="step">4</span>
                        Current Compliance Status
                    </div>
                    <div class="input-grid">
                        <div class="input-group">
                            <label>Compliance Team Size</label>
                            <input type="number" id="complianceTeam" value="2" min="0" max="100">
                        </div>
                        <div class="input-group">
                            <label>Current Procurement Process</label>
                            <select id="procurementProcess">
                                <option value="manual">Mostly Manual (Email/Spreadsheets)</option>
                                <option value="partial">Partially Automated</option>
                                <option value="automated">Fully Automated Platform</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Vendor Onboarding Time <span>(avg days)</span></label>
                            <input type="number" id="onboardingDays" value="21" min="1" max="180">
                        </div>
                        <div class="input-group">
                            <label>Last Regulatory Exam Finding?</label>
                            <select id="lastFinding">
                                <option value="none">No Findings</option>
                                <option value="minor">Minor Findings</option>
                                <option value="major">Major Findings</option>
                                <option value="noexam">No Recent Exam</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button class="calculate-btn" onclick="calculateCompliance()">
                    Analyze Compliance Gaps
                    <span class="arrow">→</span>
                </button>

                <!-- Results Section -->
                <div class="results-section" id="results">
                    <div class="results-header">
                        <h3>📊 Your Compliance Assessment</h3>
                        <p>Based on your inputs and industry benchmarks</p>
                    </div>

                    <div class="risk-meter">
                        <h4>Overall Compliance Risk Score</h4>
                        <div class="risk-score" id="riskScore">0</div>
                        <div class="risk-label high" id="riskLabel">High Risk</div>
                        <div class="risk-subtext" id="riskSubtext">Operating in 0 states with 0 licensing gaps</div>
                        <div class="meter-bar">
                            <div class="meter-fill" id="meterFill" style="width: 0%"></div>
                        </div>
                        <div class="meter-labels">
                            <span>Low Risk</span>
                            <span>Medium Risk</span>
                            <span>High Risk</span>
                        </div>
                    </div>

                    <div class="results-grid">
                        <div class="result-card warning">
                            <div class="label">States Operating</div>
                            <div class="value" id="statesOperating">0</div>
                            <div class="subtext">requiring licenses</div>
                        </div>
                        <div class="result-card highlight">
                            <div class="label">States Licensed</div>
                            <div class="value" id="statesLicensed">0</div>
                            <div class="subtext">in compliance</div>
                        </div>
                        <div class="result-card danger">
                            <div class="label">Licensing Gaps</div>
                            <div class="value" id="licensingGaps">0</div>
                            <div class="subtext">states at risk</div>
                        </div>
                        <div class="result-card">
                            <div class="label">License Types Needed</div>
                            <div class="value" id="licenseTypes">0</div>
                            <div class="subtext">per state avg</div>
                        </div>
                        <div class="result-card warning">
                            <div class="label">Total Licenses Required</div>
                            <div class="value" id="totalLicenses">0</div>
                            <div class="subtext">across all states</div>
                        </div>
                        <div class="result-card danger">
                            <div class="label">Potential Penalty Exposure</div>
                            <div class="value" id="penaltyExposure">$0</div>
                            <div class="subtext">if audited unlicensed</div>
                        </div>
                    </div>

                    <div class="gap-analysis" id="gapAnalysis">
                        <h4>🚨 States Requiring Immediate Attention</h4>
                        <div class="gap-list" id="gapList"></div>
                    </div>

                    <div class="cost-breakdown">
                        <h4>💰 Estimated Remediation Costs</h4>
                        <div class="cost-grid">
                            <div class="cost-item">
                                <div class="amount" id="licensingCost">$0</div>
                                <div class="desc">Initial Licensing Fees</div>
                            </div>
                            <div class="cost-item">
                                <div class="amount" id="annualMaintenance">$0</div>
                                <div class="desc">Annual Maintenance</div>
                            </div>
                            <div class="cost-item">
                                <div class="amount" id="timeToCompliance">0</div>
                                <div class="desc">Months to Full Compliance</div>
                            </div>
                            <div class="cost-item">
                                <div class="amount" id="fteCost">$0</div>
                                <div class="desc">FTE Cost (Compliance Staff)</div>
                            </div>
                        </div>
                    </div>

                    <div class="procurement-impact">
                        <h4>🔗 How Procurement Automation Helps</h4>
                        <p>Fragmented procurement processes compound compliance risk. Unified intake-to-pay platforms provide:</p>
                        <ul>
                            <li><strong>Audit-Ready Trails:</strong> Complete documentation from request → contract → supplier → payment</li>
                            <li><strong>Vendor Compliance Tracking:</strong> Automated license verification and risk scoring for all suppliers</li>
                            <li><strong>Regulatory Reporting:</strong> Single dashboard for legal + finance + procurement visibility</li>
                            <li><strong>Faster Onboarding:</strong> Reduce vendor onboarding from <span id="currentOnboarding">21</span> days to 5-7 days</li>
                        </ul>
                    </div>

                    <div class="cta-section">
                        <h4>Get Your Detailed Compliance Report</h4>
                        <p>Receive a comprehensive state-by-state analysis with specific licensing requirements, timelines, and cost estimates for your business.</p>
                        <div class="cta-buttons">
                            <!--<button class="cta-btn primary" onclick="openEmailModal()">Email Me These Results</button>-->
                            <!--<button class="cta-btn secondary" onclick="openModal()">Download Full Report →</button>-->
                            <a href="https://staging.zycus.com/request-a-demo" class="cta-btn tertiary">Schedule a Demo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--<footer class="footer">-->
    <!--    <p>© 2025 Zycus. Procurement Compliance for Alternate Lenders. <a href="#">Privacy Policy</a> | <a href="#">Contact Us</a></p>-->
    <!--</footer>-->

    <!-- Lead Capture Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <h3>Download Your Compliance Report</h3>
            <p>Get a detailed state-by-state analysis with licensing requirements, costs, and timelines.</p>
            <form class="modal-form" onsubmit="submitForm(event)">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" id="formName" required placeholder="John Smith">
                </div>
                <div class="form-group">
                    <label>Work Email *</label>
                    <input type="email" id="formEmail" required placeholder="john@company.com">
                </div>
                <div class="form-group">
                    <label>Company Name *</label>
                    <input type="text" id="formCompany" required placeholder="Acme Lending">
                </div>
                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" id="formTitle" placeholder="VP Compliance">
                </div>
                <button type="submit" class="modal-submit">Download Report →</button>
            </form>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
    </div>

    <!-- Email Results Modal (lighter gate) -->
    <div class="modal-overlay" id="emailModalOverlay">
        <div class="modal">
            <h3>Email Your Results</h3>
            <p>We'll send a summary of your compliance assessment to your inbox.</p>
            <form class="modal-form" onsubmit="submitEmailForm(event)">
                <div class="form-group">
                    <label>Work Email *</label>
                    <input type="email" id="emailFormEmail" required placeholder="john@company.com">
                </div>
                <button type="submit" class="modal-submit">Send Results →</button>
            </form>
            <p class="modal-upgrade">Want the full report with state-by-state details? <a href="#" onclick="switchToFullModal(event)">Get the complete analysis →</a></p>
            <button class="modal-close" onclick="closeEmailModal()">×</button>
        </div>
    </div>
<!-- Lead Capture Modal -->
  <!-- Lead Capture Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-content">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3>Unlock Your Results</h3>
      <p>Multi-State License Compliance Tracker</p>
    </div>
    <div class="modal-body">
         <?php echo do_shortcode('[gravityform id="299" title="false" description="false" ajax="true" ajax="true"]'); ?>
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
    <script>
        // US States Data
        const states = [
            'AL', 'AK', 'AZ', 'AR', 'CA', 'CO', 'CT', 'DE', 'FL', 'GA',
            'HI', 'ID', 'IL', 'IN', 'IA', 'KS', 'KY', 'LA', 'ME', 'MD',
            'MA', 'MI', 'MN', 'MS', 'MO', 'MT', 'NE', 'NV', 'NH', 'NJ',
            'NM', 'NY', 'NC', 'ND', 'OH', 'OK', 'OR', 'PA', 'RI', 'SC',
            'SD', 'TN', 'TX', 'UT', 'VT', 'VA', 'WA', 'WV', 'WI', 'WY'
        ];

        const stateNames = {
            'AL': 'Alabama', 'AK': 'Alaska', 'AZ': 'Arizona', 'AR': 'Arkansas', 'CA': 'California',
            'CO': 'Colorado', 'CT': 'Connecticut', 'DE': 'Delaware', 'FL': 'Florida', 'GA': 'Georgia',
            'HI': 'Hawaii', 'ID': 'Idaho', 'IL': 'Illinois', 'IN': 'Indiana', 'IA': 'Iowa',
            'KS': 'Kansas', 'KY': 'Kentucky', 'LA': 'Louisiana', 'ME': 'Maine', 'MD': 'Maryland',
            'MA': 'Massachusetts', 'MI': 'Michigan', 'MN': 'Minnesota', 'MS': 'Mississippi', 'MO': 'Missouri',
            'MT': 'Montana', 'NE': 'Nebraska', 'NV': 'Nevada', 'NH': 'New Hampshire', 'NJ': 'New Jersey',
            'NM': 'New Mexico', 'NY': 'New York', 'NC': 'North Carolina', 'ND': 'North Dakota', 'OH': 'Ohio',
            'OK': 'Oklahoma', 'OR': 'Oregon', 'PA': 'Pennsylvania', 'RI': 'Rhode Island', 'SC': 'South Carolina',
            'SD': 'South Dakota', 'TN': 'Tennessee', 'TX': 'Texas', 'UT': 'Utah', 'VT': 'Vermont',
            'VA': 'Virginia', 'WA': 'Washington', 'WV': 'West Virginia', 'WI': 'Wisconsin', 'WY': 'Wyoming'
        };

        // High-complexity states for licensing
        const complexStates = ['NY', 'CA', 'TX', 'FL', 'IL', 'NJ', 'MA', 'PA', 'OH', 'GA'];
        const topStates = ['CA', 'TX', 'FL', 'NY', 'PA', 'IL', 'OH', 'GA', 'NC', 'MI', 'NJ', 'VA', 'WA', 'AZ', 'MA', 'TN', 'IN', 'MO', 'MD', 'WI'];

        // State selection tracking
        let stateStatus = {}; // 0 = not selected, 1 = operating, 2 = licensed
        let currentMode = 'operating'; // 'operating' or 'licensed'

        function setMode(mode) {
            currentMode = mode;
            document.getElementById('modeOperating').classList.toggle('active', mode === 'operating');
            document.getElementById('modeLicensed').classList.toggle('active', mode === 'licensed');
        }

        // Initialize state grid
        function initStateGrid() {
            const grid = document.getElementById('stateGrid');
            states.forEach(state => {
                stateStatus[state] = 0;
                const btn = document.createElement('button');
                btn.className = 'state-btn';
                btn.textContent = state;
                btn.onclick = () => toggleState(state, btn);
                btn.id = 'state-' + state;
                grid.appendChild(btn);
            });
        }

        function toggleState(state, btn) {
            const targetStatus = currentMode === 'operating' ? 1 : 2;
            
            // If clicking same status, deselect. Otherwise set to target.
            if (stateStatus[state] === targetStatus) {
                stateStatus[state] = 0;
            } else {
                stateStatus[state] = targetStatus;
            }
            
            // Update button class
            btn.className = 'state-btn';
            if (stateStatus[state] === 1) {
                btn.classList.add('selected');
            } else if (stateStatus[state] === 2) {
                btn.classList.add('has-license');
            }
        }

        function selectAllStates() {
            const targetStatus = currentMode === 'operating' ? 1 : 2;
            const className = currentMode === 'operating' ? 'selected' : 'has-license';
            states.forEach(state => {
                stateStatus[state] = targetStatus;
                document.getElementById('state-' + state).className = 'state-btn ' + className;
            });
        }

        function clearAllStates() {
            states.forEach(state => {
                stateStatus[state] = 0;
                document.getElementById('state-' + state).className = 'state-btn';
            });
        }

        function selectTopStates() {
            clearAllStates();
            const targetStatus = currentMode === 'operating' ? 1 : 2;
            const className = currentMode === 'operating' ? 'selected' : 'has-license';
            topStates.forEach(state => {
                stateStatus[state] = targetStatus;
                document.getElementById('state-' + state).className = 'state-btn ' + className;
            });
        }

        function toggleCheckbox(element) {
            element.classList.toggle('selected');
            const input = element.querySelector('input');
            input.checked = !input.checked;
        }

        function formatCurrency(value) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(1) + 'M';
            } else if (value >= 1000) {
                return '$' + (value / 1000).toFixed(0) + 'K';
            }
            return '$' + value.toFixed(0);
        }

        function calculateCompliance() {
            // Get inputs
            const annualRevenue = parseFloat(document.getElementById('annualRevenue').value) || 400;
            const employees = parseInt(document.getElementById('employees').value) || 150;
            const loanOriginations = parseFloat(document.getElementById('loanOriginations').value) || 500;
            const vendorCount = parseInt(document.getElementById('vendorCount').value) || 150;
            const complianceTeam = parseInt(document.getElementById('complianceTeam').value) || 2;
            const procurementProcess = document.getElementById('procurementProcess').value;
            const onboardingDays = parseInt(document.getElementById('onboardingDays').value) || 21;
            const lastFinding = document.getElementById('lastFinding').value;

            // Count selected products
            const productCheckboxes = document.querySelectorAll('#productTypes input:checked');
            const productCount = productCheckboxes.length;

            // Count states
            let operatingStates = 0;
            let licensedStates = 0;
            let gapStates = [];

            states.forEach(state => {
                if (stateStatus[state] === 1) {
                    operatingStates++;
                    gapStates.push(state);
                } else if (stateStatus[state] === 2) {
                    operatingStates++;
                    licensedStates++;
                }
            });

            const licensingGaps = operatingStates - licensedStates;

            // Calculate license types needed per state (based on products)
            const licenseTypesPerState = productCount;
            const totalLicensesNeeded = operatingStates * licenseTypesPerState;
            const totalLicensesHeld = licensedStates * licenseTypesPerState;
            const licenseGapCount = totalLicensesNeeded - totalLicensesHeld;

            // Cost calculations (industry benchmarks)
            const avgLicenseFee = 2500; // per license
            const avgAnnualRenewal = 1000; // per license
            const complexStateMultiplier = 2.5;
            
            let licensingCost = 0;
            let annualMaintenance = 0;
            
            gapStates.forEach(state => {
                const multiplier = complexStates.includes(state) ? complexStateMultiplier : 1;
                licensingCost += avgLicenseFee * productCount * multiplier;
                annualMaintenance += avgAnnualRenewal * productCount * multiplier;
            });

            // Time to compliance (months)
            const avgMonthsPerState = 4;
            const parallelCapacity = Math.max(1, complianceTeam);
            const timeToCompliance = Math.ceil((licensingGaps * avgMonthsPerState) / parallelCapacity);

            // FTE cost for compliance
            const fteSalary = 85000;
            const requiredFTE = Math.ceil(licensingGaps / 10);
            const fteCost = requiredFTE * fteSalary;

            // Penalty exposure (operating unlicensed)
            const avgPenaltyPerState = 50000;
            const penaltyMultiplier = lastFinding === 'major' ? 2 : lastFinding === 'minor' ? 1.5 : 1;
            const penaltyExposure = licensingGaps * avgPenaltyPerState * penaltyMultiplier * productCount;

            // Risk score calculation (0-100)
            let riskScore = 0;
            riskScore += Math.min(40, licensingGaps * 2); // Up to 40 points for gaps
            riskScore += productCount > 3 ? 15 : productCount * 4; // Up to 15 for products
            riskScore += procurementProcess === 'manual' ? 20 : procurementProcess === 'partial' ? 10 : 0;
            riskScore += lastFinding === 'major' ? 15 : lastFinding === 'minor' ? 8 : lastFinding === 'noexam' ? 5 : 0;
            riskScore += complianceTeam < 2 ? 10 : 0;
            riskScore = Math.min(100, riskScore);

            // Update UI
            document.getElementById('riskScore').textContent = riskScore;
            document.getElementById('meterFill').style.width = riskScore + '%';
            
            const riskLabel = document.getElementById('riskLabel');
            if (riskScore >= 70) {
                riskLabel.textContent = 'High Risk';
                riskLabel.className = 'risk-label high';
            } else if (riskScore >= 40) {
                riskLabel.textContent = 'Medium Risk';
                riskLabel.className = 'risk-label medium';
            } else {
                riskLabel.textContent = 'Low Risk';
                riskLabel.className = 'risk-label low';
            }

            document.getElementById('riskSubtext').textContent = 
                `Operating in ${operatingStates} states with ${licensingGaps} licensing gaps across ${productCount} product types`;

            document.getElementById('statesOperating').textContent = operatingStates;
            document.getElementById('statesLicensed').textContent = licensedStates;
            document.getElementById('licensingGaps').textContent = licensingGaps;
            document.getElementById('licenseTypes').textContent = productCount;
            document.getElementById('totalLicenses').textContent = licenseGapCount;
            document.getElementById('penaltyExposure').textContent = formatCurrency(penaltyExposure);

            document.getElementById('licensingCost').textContent = formatCurrency(licensingCost);
            document.getElementById('annualMaintenance').textContent = formatCurrency(annualMaintenance) + '/yr';
            document.getElementById('timeToCompliance').textContent = timeToCompliance + ' mo';
            document.getElementById('fteCost').textContent = formatCurrency(fteCost) + '/yr';

            document.getElementById('currentOnboarding').textContent = onboardingDays;

            // Populate gap list
            const gapList = document.getElementById('gapList');
            gapList.innerHTML = '';
            gapStates.slice(0, 15).forEach(state => {
                const div = document.createElement('div');
                div.className = 'gap-item' + (complexStates.includes(state) ? ' critical' : '');
                div.textContent = state + (complexStates.includes(state) ? ' ⚠️' : '');
                gapList.appendChild(div);
            });
            if (gapStates.length > 15) {
                const div = document.createElement('div');
                div.className = 'gap-item';
                div.textContent = '+' + (gapStates.length - 15) + ' more';
                gapList.appendChild(div);
            }

            // Show results
            // document.getElementById('results').classList.add('visible');
            // document.getElementById('results').scrollIntoView({ behavior: 'smooth', block: 'start' });
              // Decide what to do AFTER calculation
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

        function submitForm(e) {
            e.preventDefault();
            // In production, this would submit to a backend/CRM
            alert('Thank you! Your personalized compliance report will be sent to ' + document.getElementById('formEmail').value);
            closeModal();
        }

        function openEmailModal() {
            document.getElementById('emailModalOverlay').classList.add('visible');
        }

        function closeEmailModal() {
            document.getElementById('emailModalOverlay').classList.remove('visible');
        }

        function submitEmailForm(e) {
            e.preventDefault();
            // In production, this would submit to a backend/CRM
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

        // Initialize
        initStateGrid();
        
        // Pre-select some states for demo
        ['CA', 'TX', 'FL', 'NY', 'IL'].forEach(state => {
            stateStatus[state] = 1;
            document.getElementById('state-' + state).className = 'state-btn selected';
        });
        ['CA', 'TX'].forEach(state => {
            stateStatus[state] = 2;
            document.getElementById('state-' + state).className = 'state-btn has-license';
        });

        // Pre-select consumer lending
        document.querySelector('#productTypes .checkbox-item').classList.add('selected');
    </script>
<script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 299) {
        console.log("GF 299 confirmation callback fired!");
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