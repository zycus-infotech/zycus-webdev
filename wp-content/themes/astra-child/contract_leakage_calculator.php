<?php
/*
Template Name: Contract Leakage Calculator
Description: Custom page template for displaying the Contract Leakage Calculator
*/
get_header(); // This includes the header.php file
?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* Zycus Brand Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --primary-blue: #0047AB;
            --primary-blue-dark: #003380;
            --accent-teal: #00b8d4;
            --text-dark: #2c3e50;
            --text-gray: #718096;
            --border-light: #e2e8f0;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --warning-red: #dc2626;
            --success-green: #059669;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            background: var(--bg-light);
        }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .section { padding: 60px 0; }
        
        /* Hero */
        .hero-section {
            background: var(--white);
            color: var(--text-dark);
            padding: 160px 0 40px;
            text-align: center;
        }
        
        .industry-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 71, 171, 0.08);
            border: 1px solid rgba(0, 71, 171, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--primary-blue);
            letter-spacing: 0.3px;
        }
        
        .industry-badge i {
            font-size: 1rem;
            color: var(--accent-teal);
        }
        
        .hero-section h1 { 
            font-size: 2.5rem; 
            font-weight: 700; 
            margin-bottom: 12px;
            color: var(--text-dark);
            line-height: 1.2;
        }
        .hero-subtitle { 
            font-size: 1.1rem; 
            color: var(--text-gray); 
            max-width: 700px; 
            margin: 0 auto;
        }
        
        /* Section Headers */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 12px;
        }
        
        .section-divider {
            width: 60px;
            height: 4px;
            background: var(--accent-teal);
            margin: 0 auto 24px;
            border-radius: 2px;
        }
        
        .context-description {
            text-align: center;
            font-size: 1.1rem;
            color: var(--text-gray);
            max-width: 800px;
            margin: 0 auto 48px;
            line-height: 1.7;
        }
        
        /* Calculator */
        .calculator-context { margin-bottom: 48px; }
        
        .savings-calculator-compact {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            background: var(--white);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-light);
        }
        
        .calc-section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            color: var(--primary-blue);
        }
        
        .calc-section-header i { font-size: 1.5rem; }
        .calc-section-header h3 { font-size: 1.5rem; font-weight: 700; color: var(--text-dark); }
        
        /* Inputs */
        .calc-input-group { margin-bottom: 32px; }
        .calc-input-group label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
            font-size: 0.95rem;
        }
        
        .input-slider-container { display: flex; align-items: center; gap: 16px; }
        
        .calc-slider {
            flex: 1;
            height: 6px;
            border-radius: 3px;
            background: var(--border-light);
            outline: none;
            -webkit-appearance: none;
        }
        
        .calc-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--accent-teal);
            cursor: pointer;
            border: 3px solid var(--white);
            box-shadow: 0 2px 8px rgba(0, 184, 212, 0.3);
        }
        
        .calc-slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--accent-teal);
            cursor: pointer;
            border: 3px solid var(--white);
            box-shadow: 0 2px 8px rgba(0, 184, 212, 0.3);
        }
        
        .slider-value {
            min-width: 100px;
            text-align: right;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary-blue);
        }
        
        /* Radio */
        .radio-group-compact { display: grid; gap: 12px; }
        
        .radio-option-compact {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border: 2px solid var(--border-light);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .radio-option-compact:hover {
            border-color: var(--accent-teal);
            background: rgba(0, 184, 212, 0.02);
        }
        
        .radio-option-compact input[type="radio"] {
            accent-color: var(--accent-teal);
            width: 18px;
            height: 18px;
        }
        
        .radio-content { display: flex; flex-direction: column; gap: 2px; }
        .radio-content strong { font-weight: 600; font-size: 0.95rem; }
        .radio-content small { font-size: 0.8rem; color: var(--text-gray); }
        
        .benchmark-note {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 184, 212, 0.06);
            padding: 12px 16px;
            border-radius: 8px;
            border-left: 3px solid var(--accent-teal);
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-top: 24px;
        }
        
        .benchmark-note i { color: var(--accent-teal); }
        
        /* Results */
        .primary-result {
            background: linear-gradient(135deg, var(--warning-red) 0%, #b91c1c 100%);
            color: var(--white);
            padding: 32px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 24px;
        }
        
        .primary-result-label { font-size: 0.95rem; opacity: 0.9; margin-bottom: 12px; }
        .primary-result-value { font-size: 3.5rem; font-weight: 900; line-height: 1; margin-bottom: 12px; }
        .primary-result-percent { font-size: 1rem; opacity: 0.9; }
        
        .secondary-results {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 32px;
        }
        
        .secondary-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            background: var(--bg-light);
            border-radius: 10px;
            border: 1px solid var(--border-light);
        }
        
        .secondary-result-item i { font-size: 2rem; color: var(--accent-teal); }
        .sec-result-value { font-size: 1.5rem; font-weight: 700; color: var(--primary-blue); }
        .sec-result-label { font-size: 0.85rem; color: var(--text-gray); }
        
        /* Breakdown */
        .savings-breakdown-compact { margin-bottom: 24px; }
        .savings-breakdown-compact h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
        }
        
        .breakdown-bar-item { margin-bottom: 20px; }
        .breakdown-bar-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .breakdown-bar-label span:first-child { font-weight: 600; color: var(--text-dark); }
        .breakdown-bar-value { font-weight: 700; color: var(--primary-blue); }
        
        .breakdown-bar-track {
            height: 8px;
            background: var(--border-light);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .breakdown-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s ease;
        }
        
        .breakdown-bar-fill.maverick { background: linear-gradient(90deg, #dc2626 0%, #b91c1c 100%); }
        .breakdown-bar-fill.variance { background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%); }
        .breakdown-bar-fill.emergency { background: linear-gradient(90deg, #8b5cf6 0%, #7c3aed 100%); }
        
        /* Buttons */
        .cta-button {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            border: none;
            padding: 16px 32px;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 61, 130, 0.3);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        /* Insights Section */
        .insights-section { background: var(--white); }
        .insights-header { text-align: center; margin-bottom: 48px; }
        
        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 64px;
        }
        
        .insight-card {
            background: var(--bg-light);
            padding: 28px;
            border-radius: 12px;
            border-left: 3px solid var(--accent-teal);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-light);
            border-left-width: 3px;
            transition: all 0.3s ease;
        }
        
        .insight-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .insight-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        
        .insight-icon {
            font-size: 1.5rem;
            color: var(--accent-teal);
        }
        
        .insight-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .insight-description {
            color: var(--text-gray);
            line-height: 1.7;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        
        .insight-opportunity {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0, 184, 212, 0.08);
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 0.9rem;
        }
        
        .insight-opportunity i {
            color: var(--accent-teal);
        }
        
        /* AI-Powered Section */
        .ai-powered-section {
            background: linear-gradient(135deg, rgba(0, 71, 171, 0.04) 0%, rgba(0, 184, 212, 0.06) 100%);
            padding: 48px;
            border-radius: 12px;
            margin-bottom: 48px;
            border: 1px solid var(--border-light);
        }
        
        .ai-powered-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
        }
        
        .ai-powered-header i {
            font-size: 2rem;
            color: var(--accent-teal);
        }
        
        .ai-powered-header h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-dark);
        }
        
        .ai-metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 32px;
        }
        
        .ai-metric-card {
            text-align: center;
            padding: 32px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-light);
        }
        
        .ai-metric-value {
            font-size: 3rem;
            font-weight: 900;
            color: var(--success-green);
            margin-bottom: 12px;
            line-height: 1;
        }
        
        .ai-metric-label {
            font-size: 1rem;
            color: var(--text-gray);
            font-weight: 500;
        }
        
        /* Transform CTA Section */
        .transform-cta-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            padding: 64px 48px;
            border-radius: 16px;
            text-align: center;
        }
        /* Replace the button CSS section with this updated version */

/* Buttons - Updated Style */
.cta-button,
.btn-outline,
.transform-cta-button,
.strategy-button {
    background-color: transparent !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #ffffff !important;
    border-style: solid !important;
    border-width: 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.cta-button:hover,
.btn-outline:hover,
.transform-cta-button:hover,
.strategy-button:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

.cta-button {
    width: 100%;
}

/* Gravity Forms Button in Email Gate */
.email-gate-content .gform_button {
    width: 100%;
    background-color: transparent !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #0035af !important;
    border-style: solid !important;
    border-width: 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.email-gate-content .gform_button:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

/* Header CTA Button */
.header-cta {
    background-color: transparent !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #0035af !important;
    border-style: solid !important;
    border-width: 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.header-cta:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}
        .transform-cta-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color:#fff;
        }
        
        .transform-cta-content p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 32px;
            line-height: 1.7;
        }
        
        .transform-cta-button {
            background: var(--white);
            color: var(--primary-blue);
            border: none;
            padding: 18px 48px;
            border-radius: 12px;
            font-size: 1.15rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }
        
        .transform-cta-button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            align-items: center;
            justify-content: center;
        }
        
        .modal.active { display: flex; }
        
        .modal-content {
            background: var(--white);
            padding: 48px;
            border-radius: 16px;
            max-width: 500px;
            width: 90%;
            position: relative;
        }
        
        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--text-gray);
        }
        
        .modal-header { text-align: center; margin-bottom: 32px; }
        .modal-header i { font-size: 4rem; color: var(--accent-teal); margin-bottom: 16px; }
        .modal-header h3 { font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--text-dark); }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-light);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--accent-teal);
            box-shadow: 0 0 0 3px rgba(0, 184, 212, 0.1);
        }
        
        /* Email Gate Overlay */
        .calculator-right { position: relative; }
        
        .email-gate-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 12px;
        }
        
        .email-gate-overlay.hidden {
            display: none;
        }
        
        .email-gate-content {
            text-align: center;
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        
        .email-gate-content i {
            font-size: 3rem;
            color: var(--accent-teal);
            margin-bottom: 20px;
        }
        
        .email-gate-content h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }
        
        .email-gate-content p {
            color: var(--text-gray);
            margin-bottom: 24px;
            line-height: 1.6;
        }
        
        .gate-privacy {
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-top: 12px;
        }
        
        /* Gravity Forms Styling for Gate */
        .email-gate-content .gform_wrapper {
            margin: 0 !important;
        }
        
        .email-gate-content .gform_body {
            margin-bottom: 16px;
        }
        
        .email-gate-content .gfield {
            margin-bottom: 0 !important;
        }
        
        .email-gate-content .ginput_container input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border-light);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .email-gate-content .ginput_container input:focus {
            outline: none;
            border-color: var(--accent-teal);
            box-shadow: 0 0 0 3px rgba(0, 184, 212, 0.1);
        }
        
        .email-gate-content .gform_footer {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .email-gate-content .gform_button {
            width: 100%;
            /*//background: linear-gradient(135deg, var(--accent-teal) 0%, #0097a7 100%);*/
            color: var(--white);
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .email-gate-content .gform_button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 184, 212, 0.3);
        }
        
        .email-gate-content .gfield_label {
            display: none;
        }
        
        .email-gate-content .validation_error {
            display: none;
        }
        
        /* Blurred Results */
        .results-content.blurred {
            filter: blur(8px);
            pointer-events: none;
            user-select: none;
        }
        
        .results-content {
            transition: filter 0.5s ease;
        }
        
        /* Strategy CTA */
        .strategy-cta {
            margin-top: 24px;
            padding: 24px;
            background: linear-gradient(135deg, rgba(0, 184, 212, 0.08) 0%, rgba(0, 151, 167, 0.08) 100%);
            border-radius: 12px;
            border: 2px solid var(--accent-teal);
            text-align: center;
        }
        
        .strategy-cta-content h4 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .strategy-cta-content p {
            color: var(--text-gray);
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        
        .strategy-button {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .strategy-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 61, 130, 0.3);
        }
        
        /* Header/Navigation */
        .top-header {
            background: var(--white);
            border-bottom: 1px solid var(--border-light);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 800;
            font-size: 1.3rem;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-blue);
        }
        
        .logo-tagline {
            font-size: 0.75rem;
            color: var(--text-gray);
            font-weight: 500;
        }
        
        .header-cta {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: var(--white);
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .header-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 61, 130, 0.3);
        }
        
        /* Footer - Merlin AI Agents Band */
        .footer {
            background: linear-gradient(135deg, rgba(0, 71, 171, 0.03) 0%, rgba(0, 184, 212, 0.05) 100%);
            border-top: 1px solid var(--border-light);
            padding: 48px 0;
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            text-align: center;
        }
        
        .footer-tagline {
            font-size: 0.95rem;
            color: var(--text-gray);
            margin-bottom: 24px;
            font-weight: 500;
        }
        
        .footer-brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .footer-logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 800;
            font-size: 1.2rem;
        }
        
        .footer-logo-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
        
        .footer-credits {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-top: 16px;
        }
        
        .footer-credits strong {
            color: var(--primary-blue);
            font-weight: 600;
        }
        
        /* Powered By Badge */
        .powered-by {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-top: 12px;
        }
        
        .powered-by strong {
            color: var(--primary-blue);
            font-weight: 700;
        }
        
        /* Responsive */
       /* Responsive */
@media (max-width: 992px) {
    .savings-calculator-compact { grid-template-columns: 1fr; }
    .hero-section h1 { font-size: 2.25rem; }
    .primary-result-value { font-size: 2.5rem; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 768px) {
    .hero-section {
            background: var(--white);
            color: var(--text-dark);
            padding: 90px 0 40px;
            text-align: center;
        }
    /* Mobile Button Styles */
    .cta-button,
    .btn-outline,
    .transform-cta-button,
    .strategy-button,
    .header-cta,
    .email-gate-content .gform_button {
        padding: 10px 15px !important;
        font-size: 15px !important;
    }
    
    .secondary-results { grid-template-columns: 1fr; }
    .insights-grid { grid-template-columns: 1fr; }
    .footer-grid { grid-template-columns: 1fr; }
    .header-cta { display: none; }
}
    </style>
 
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="industry-badge">
                <i class="fas fa-industry"></i>
                <span>Specialty Food & Beverage</span>
            </div>
            <h1>Contract Leakage Calculator</h1>
            <p class="hero-subtitle">Discover how much you're losing to off-contract purchases and maverick spend</p>
        </div>
    </section>

    <!-- Calculator Section -->
    <section class="section">
        <div class="container">
            <div class="calculator-context">
                <h2 class="section-title">The Hidden Cost of Contract Non-Compliance</h2>
                <div class="section-divider"></div>
                <p class="context-description">Industry research shows <strong>18-25% of purchases</strong> occur outside negotiated contracts, costing companies <strong>3-7% in price variance</strong>. Calculate your contract leakage exposure based on Hackett Group, Deloitte, and McKinsey benchmarks.</p>
            </div>
            
            <!-- Compact Calculator Card -->
            <div class="savings-calculator-compact">
                <!-- Left Side: Inputs -->
                <div class="calculator-left">
                    <div class="calc-section-header">
                        <i class="fas fa-sliders-h"></i>
                        <h3>Your Contract Landscape</h3>
                    </div>

                    <!-- Input 1: Annual Spend -->
                    <div class="calc-input-group">
                        <label for="annualSpend">Annual Indirect Spend</label>
                        <div class="input-slider-container">
                            <input type="range" id="annualSpend" min="1" max="200" value="5" step="0.5" class="calc-slider">
                            <div class="slider-value">$<span id="annualSpendValue">5.0</span>M</div>
                        </div>
                    </div>

                    <!-- Input 2: Contract Coverage -->
                    <div class="calc-input-group">
                        <label for="contractCoverage">Estimated Contract Coverage Rate</label>
                        <div class="input-slider-container">
                            <input type="range" id="contractCoverage" min="40" max="95" value="70" step="5" class="calc-slider">
                            <div class="slider-value"><span id="contractCoverageValue">70</span>%</div>
                        </div>
                    </div>

                    <!-- Input 3: Active Contracts -->
                    <div class="calc-input-group">
                        <label for="numContracts">Number of Active Contracts</label>
                        <div class="input-slider-container">
                            <input type="range" id="numContracts" min="5" max="100" value="25" step="5" class="calc-slider">
                            <div class="slider-value"><span id="numContractsValue">25</span> contracts</div>
                        </div>
                    </div>

                    <!-- Input 4: Contract Management -->
                    <div class="calc-input-group">
                        <label>Current Contract Management Method</label>
                        <div class="radio-group-compact">
                            <label class="radio-option-compact">
                                <input type="radio" name="management" value="1" checked>
                                <span class="radio-content">
                                    <strong>Manual / Spreadsheets</strong>
                                    <small>No centralized visibility</small>
                                </span>
                            </label>
                            <label class="radio-option-compact">
                                <input type="radio" name="management" value="0.6">
                                <span class="radio-content">
                                    <strong>Basic Contract Repository</strong>
                                    <small>Limited tracking features</small>
                                </span>
                            </label>
                            <label class="radio-option-compact">
                                <input type="radio" name="management" value="0.3">
                                <span class="radio-content">
                                    <strong>CLM System</strong>
                                    <small>Automated compliance tracking</small>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="benchmark-note">
                        <i class="fas fa-info-circle"></i>
                        <span>Based on Hackett Group, Deloitte & McKinsey 2024 research</span>
                    </div>
                </div>

                <!-- Right Side: Results -->
                <div class="calculator-right" id="resultsContainer">
                    <!-- Email Gate Overlay with Gravity Form -->
                    <div class="email-gate-overlay" id="emailGate">
                        <div class="email-gate-content">
                            <i class="fas fa-lock"></i>
                            <h3>Unlock Your Leakage Report</h3>
                            <p>Enter your email to see your contract leakage analysis</p>
                            
                            <?php echo do_shortcode('[gravityform id="302" title="false" description="false" ajax="true"]'); ?>
                            
                            <p class="gate-privacy">🔒 Your information is secure. We respect your privacy.</p>
                        </div>
                    </div>

                    <!-- Results (initially blurred) -->
                    <div class="results-content blurred" id="resultsContent">
                        <div class="calc-section-header">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Your Leakage Exposure</h3>
                        </div>

                        <div class="primary-result">
                            <div class="primary-result-label">Estimated Annual Contract Leakage</div>
                            <div class="primary-result-value" id="totalLeakage">$375K</div>
                            <div class="primary-result-percent">
                                <span id="leakagePercent">7.5</span>% of your procurement spend
                            </div>
                        </div>

                        <div class="secondary-results">
                            <div class="secondary-result-item">
                                <i class="fas fa-hand-holding-usd"></i>
                                <div>
                                    <div class="sec-result-value" id="recoverableAmount">$225K</div>
                                    <div class="sec-result-label">Recoverable savings</div>
                                </div>
                            </div>
                            <div class="secondary-result-item">
                                <i class="fas fa-calendar-check"></i>
                                <div>
                                    <div class="sec-result-value" id="complianceGap">30%</div>
                                    <div class="sec-result-label">Contract compliance gap</div>
                                </div>
                            </div>
                        </div>

                        <div class="savings-breakdown-compact">
                            <h4>Leakage Breakdown</h4>
                            <div class="breakdown-bar-item">
                                <div class="breakdown-bar-label">
                                    <span>🚨 Maverick Spend</span>
                                    <span class="breakdown-bar-value" id="maverickSpend">$225K</span>
                                </div>
                                <div class="breakdown-bar-track">
                                    <div class="breakdown-bar-fill maverick" id="maverickBar" style="width: 60%"></div>
                                </div>
                            </div>
                            <div class="breakdown-bar-item">
                                <div class="breakdown-bar-label">
                                    <span>💸 Price Variance</span>
                                    <span class="breakdown-bar-value" id="priceVariance">$100K</span>
                                </div>
                                <div class="breakdown-bar-track">
                                    <div class="breakdown-bar-fill variance" id="varianceBar" style="width: 27%"></div>
                                </div>
                            </div>
                            <div class="breakdown-bar-item">
                                <div class="breakdown-bar-label">
                                    <span>⚡ Emergency Purchases</span>
                                    <span class="breakdown-bar-value" id="emergencyPurchases">$50K</span>
                                </div>
                                <div class="breakdown-bar-track">
                                    <div class="breakdown-bar-fill emergency" id="emergencyBar" style="width: 13%"></div>
                                </div>
                            </div>
                        </div>

                        <button class="cta-button" onclick="openReportModal()">
                            <i class="fas fa-file-download"></i>
                            Get Detailed Leakage Report
                        </button>
                    </div>

                    <!-- Strategy Call CTA (hidden until unlocked) -->
                    <div class="strategy-cta" id="strategyCTA" style="display: none;">
                        <div class="strategy-cta-content">
                            <h4>Ready to Plug the Leaks?</h4>
                            <p>Talk to our contract management specialists about automated compliance tracking</p>
                            <button class="strategy-button" onclick="openStrategyModal()">
                                <i class="fas fa-calendar-alt"></i>
                                Book a 15 Min Strategy Call
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Insights Section -->
    <section class="section insights-section">
        <div class="container">
            <div class="insights-header">
                <i class="fas fa-search" style="font-size: 2rem; color: var(--accent-teal); margin-bottom: 16px;"></i>
                <h2 class="section-title">Where Contract Leakage Happens</h2>
                <div class="section-divider"></div>
                <p class="context-description">Based on your inputs, here are the specific areas where you're likely losing money to contract non-compliance.</p>
            </div>
            
            <div class="insights-grid" id="insightsGrid">
                <!-- Dynamic insight cards will be inserted here by JavaScript -->
            </div>

            <!-- With AI-Powered Contract Management Section -->
            <div class="ai-powered-section">
                <div class="ai-powered-header">
                    <i class="fas fa-robot"></i>
                    <h3>With AI-Powered Contract Management</h3>
                </div>
                
                <div class="ai-metrics-grid">
                    <div class="ai-metric-card">
                        <div class="ai-metric-value" id="aiMetric1Value">85%</div>
                        <div class="ai-metric-label" id="aiMetric1Label">Contract Compliance Rate</div>
                    </div>
                    <div class="ai-metric-card">
                        <div class="ai-metric-value" id="aiMetric2Value">$225K</div>
                        <div class="ai-metric-label" id="aiMetric2Label">Annual Leakage Recovery</div>
                    </div>
                    <div class="ai-metric-card">
                        <div class="ai-metric-value" id="aiMetric3Value">4-6 mo</div>
                        <div class="ai-metric-label" id="aiMetric3Label">ROI Timeline</div>
                    </div>
                </div>
            </div>

            <!-- Strong CTA Section -->
            <div class="transform-cta-section">
                <div class="transform-cta-content">
                    <h2>Stop Losing Money to Contract Non-Compliance</h2>
                    <p>See how AI-powered contract lifecycle management catches maverick spend, enforces contract compliance, and captures price variances before they become losses.</p>
                    <button class="transform-cta-button" onclick="openStrategyModal()" style="margin-top:20px !important;border-color:#fff!important;color:#fff!important;">
                        <i class="fas fa-rocket"></i>
                        Request a Demo
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Report Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeReportModal()">&times;</span>
            <div class="modal-header">
                <i class="fas fa-file-pdf"></i>
                <h3>Get Your Detailed Report</h3>
                <p>Receive comprehensive leakage analysis + Contract Management Playbook</p>
                <div class="powered-by">
                    Powered by <strong>Zycus</strong> AI-Powered Procurement
                </div>
            </div>
            <form onsubmit="handleReportSubmit(event)">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" required placeholder="John Smith">
                </div>
                <div class="form-group">
                    <label>Work Email</label>
                    <input type="email" required placeholder="john@company.com">
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" required placeholder="Company Name">
                </div>
                <button type="submit" class="cta-button">
                    <i class="fas fa-paper-plane"></i>
                    Send Me The Report
                </button>
            </form>
        </div>
    </div>

    <!-- Strategy Call Modal -->
    <div id="strategyModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeStrategyModal()">&times;</span>
            <div class="modal-header">
                <i class="fas fa-calendar-alt"></i>
                <h3>Book Your Strategy Call</h3>
                <p>Schedule a 15-minute consultation with our contract management experts</p>
                <div class="powered-by">
                    Powered by <strong>Zycus</strong> AI-Powered Procurement
                </div>
            </div>
            <form onsubmit="handleStrategySubmit(event)">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" required placeholder="John Smith">
                </div>
                <div class="form-group">
                    <label>Work Email</label>
                    <input type="email" required placeholder="john@company.com">
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" required placeholder="Company Name">
                </div>
                <button type="submit" class="cta-button">
                    <i class="fas fa-calendar-check"></i>
                    Schedule My Call
                </button>
            </form>
        </div>
    </div>

   

    <script>
// Contract Leakage Calculator with Dynamic Insights

const BENCHMARKS = {
    MAVERICK_SPEND_RATE: 0.20,
    PRICE_VARIANCE_RATE: 0.05,
    EMERGENCY_BYPASS_RATE: 0.12,
    RECOVERY_RATE: 0.60,
    TARGET_COMPLIANCE: 0.85,
};

const INSIGHTS_DATABASE = {
    coverage: {
        low: {
            title: "Critical Contract Visibility Gap",
            icon: "fa-eye-slash",
            description: "With less than 60% contract coverage, your organization is exposed to significant maverick spend. Best-in-class companies achieve 80-90% coverage through centralized contract repositories and automated compliance tracking.",
            opportunity: "Opportunity: Increase coverage to 80%+ for 15-20% leakage reduction"
        },
        medium: {
            title: "Contract Awareness Challenge",
            icon: "fa-users",
            description: "Moderate contract coverage suggests buyers don't know contracts exist or can't easily access them. Implementing a searchable CLM system can boost compliance by 25-35% within 6 months.",
            opportunity: "Opportunity: Automated contract access improves compliance 25-35%"
        },
        high: {
            title: "Fine-Tuning Opportunity",
            icon: "fa-check-circle",
            description: "Strong contract coverage is a good foundation. Focus on edge cases: spot buys, emergency purchases, and contract expiration management to achieve best-in-class 90%+ compliance rates.",
            opportunity: "Opportunity: Eliminate remaining 5-10% leakage with automation"
        }
    },
    contracts: {
        low: {
            title: "Limited Leverage Utilization",
            icon: "fa-handshake",
            description: "With few contracts, you're likely relying heavily on spot purchases. Expanding contract coverage to more categories and suppliers can capture 8-15% savings through negotiated pricing.",
            opportunity: "Expansion potential: 8-15% savings from additional contracts"
        },
        medium: {
            title: "Contract Management Complexity",
            icon: "fa-tasks",
            description: "Managing 20-50 contracts manually creates tracking challenges. Contract expirations, renewal deadlines, and compliance monitoring become difficult, leading to 12-18% leakage risk.",
            opportunity: "Automation value: Reduce administrative burden by 40-50%"
        },
        high: {
            title: "High-Volume Contract Risk",
            icon: "fa-exclamation-triangle",
            description: "50+ contracts are nearly impossible to manage manually. Organizations at this scale experience 20-30% contract leakage due to limited visibility, missed renewals, and inconsistent enforcement.",
            opportunity: "Critical need: CLM systems prevent 20-30% leakage exposure"
        }
    },
    spend: {
        low: {
            title: "Foundational Contract Strategy",
            icon: "fa-building",
            description: "At your spend level, focusing on top 10-15 suppliers capturing 70-80% of spend (Pareto principle) creates quick wins. Contracting these relationships recovers $100K-$300K annually.",
            opportunity: "Quick win: Contract top 80% of spend for $100K-$300K recovery"
        },
        medium: {
            title: "Strategic Sourcing Imperative",
            icon: "fa-chart-line",
            description: "Mid-market F&B companies at your spend tier lose $400K-$700K annually to contract leakage. Strategic sourcing and category management become ROI-positive at this scale.",
            opportunity: "Typical recovery: $400K-$700K through contract enforcement"
        },
        high: {
            title: "Enterprise Contract Optimization",
            icon: "fa-trophy",
            description: "Large spend volumes justify advanced CLM systems with AI-powered compliance monitoring. Organizations at your scale recover $1M-$2M annually through automated contract management.",
            opportunity: "Enterprise opportunity: $1M-$2M recovery with CLM automation"
        }
    },
    management: {
        manual: {
            title: "Manual Process Vulnerability",
            icon: "fa-file-excel",
            description: "Spreadsheet-based contract management creates 40-50% higher leakage rates than automated systems. Buyers can't find contracts, expirations are missed, and compliance tracking is reactive rather than proactive.",
            opportunity: "Automation ROI: 400-600% first-year return on CLM investment"
        },
        basic: {
            title: "Repository Limitation Gap",
            icon: "fa-folder-open",
            description: "Basic repositories provide storage but lack intelligence. Without automated alerts, compliance tracking, and buyer integration, you're still experiencing 20-30% leakage from the manual baseline.",
            opportunity: "Intelligence upgrade: AI-powered CLM reduces leakage by 15-25%"
        },
        advanced: {
            title: "Optimization & Integration",
            icon: "fa-cogs",
            description: "CLM systems are strong but require ongoing optimization. Focus on procurement system integration, supplier portal adoption, and predictive analytics to achieve 90%+ compliance rates.",
            opportunity: "Integration value: 5-10% additional compliance improvement"
        }
    },
    universal: [
        {
            title: "Tail Spend Leakage Risk",
            icon: "fa-wind",
            description: "The bottom 20% of suppliers (by spend) typically account for 80% of contract leakage transactions. These small, frequent purchases bypass formal processes and accumulate 15-25% of total leakage cost.",
            opportunity: "Tail spend recovery: 15-25% of total leakage opportunity"
        },
        {
            title: "Contract Expiration Blindspot",
            icon: "fa-calendar-times",
            description: "Without automated renewal tracking, 30-40% of contracts expire before renegotiation, forcing buyers into spot purchases at 5-15% price premiums. Calendar-based alerts prevent this entirely.",
            opportunity: "Expiration prevention: $50K-$200K annual savings from renewal automation"
        }
    ]
};

document.addEventListener('DOMContentLoaded', function() {
    const annualSpend = document.getElementById('annualSpend');
    const contractCoverage = document.getElementById('contractCoverage');
    const numContracts = document.getElementById('numContracts');
    const managementRadios = document.querySelectorAll('input[name="management"]');
    
    annualSpend.addEventListener('input', updateSliderValue);
    contractCoverage.addEventListener('input', updateSliderValue);
    numContracts.addEventListener('input', updateSliderValue);
    
    managementRadios.forEach(radio => {
        radio.addEventListener('change', calculateLeakage);
    });
    
    calculateLeakage();
    generateInsights();
});

function updateSliderValue(e) {
    const slider = e.target;
    const valueSpan = document.getElementById(slider.id + 'Value');
    
    if (slider.id === 'annualSpend') {
        valueSpan.textContent = parseFloat(slider.value).toFixed(1);
    } else {
        valueSpan.textContent = slider.value;
    }
    
    calculateLeakage();
}

function calculateLeakage() {
    const annualSpend = parseFloat(document.getElementById('annualSpend').value) * 1000000;
    const contractCoverage = parseFloat(document.getElementById('contractCoverage').value) / 100;
    const numContracts = parseInt(document.getElementById('numContracts').value);
    const managementMultiplier = parseFloat(document.querySelector('input[name="management"]:checked').value);
    
    const offContractSpend = annualSpend * (1 - contractCoverage);
    const maverickSpend = offContractSpend * BENCHMARKS.MAVERICK_SPEND_RATE * managementMultiplier;
    const priceVariance = offContractSpend * BENCHMARKS.PRICE_VARIANCE_RATE * managementMultiplier;
    const emergencyPurchases = annualSpend * BENCHMARKS.EMERGENCY_BYPASS_RATE * managementMultiplier * 0.5;
    
    const totalLeakage = maverickSpend + priceVariance + emergencyPurchases;
    const leakagePercent = ((totalLeakage / annualSpend) * 100).toFixed(1);
    const recoverableAmount = totalLeakage * BENCHMARKS.RECOVERY_RATE;
    const complianceGap = ((1 - contractCoverage) * 100).toFixed(0);
    
    updateResults(totalLeakage, leakagePercent, recoverableAmount, complianceGap, maverickSpend, priceVariance, emergencyPurchases);
    generateInsights();
    updateAIMetrics(totalLeakage, recoverableAmount, contractCoverage);
}

function updateResults(total, percent, recoverable, gap, maverick, variance, emergency) {
    document.getElementById('totalLeakage').textContent = formatCompact(total);
    document.getElementById('leakagePercent').textContent = percent;
    document.getElementById('recoverableAmount').textContent = formatCompact(recoverable);
    document.getElementById('complianceGap').textContent = gap + '%';
    document.getElementById('maverickSpend').textContent = formatCompact(maverick);
    document.getElementById('priceVariance').textContent = formatCompact(variance);
    document.getElementById('emergencyPurchases').textContent = formatCompact(emergency);
    
    const maverickPercent = (maverick / total * 100).toFixed(0);
    const variancePercent = (variance / total * 100).toFixed(0);
    const emergencyPercent = (emergency / total * 100).toFixed(0);
    
    document.getElementById('maverickBar').style.width = maverickPercent + '%';
    document.getElementById('varianceBar').style.width = variancePercent + '%';
    document.getElementById('emergencyBar').style.width = emergencyPercent + '%';
}

function formatCompact(value) {
    if (value >= 1000000) return '$' + (value / 1000000).toFixed(1) + 'M';
    if (value >= 1000) return '$' + (value / 1000).toFixed(0) + 'K';
    return '$' + value.toFixed(0);
}

function generateInsights() {
    const annualSpend = parseFloat(document.getElementById('annualSpend').value);
    const contractCoverage = parseInt(document.getElementById('contractCoverage').value);
    const numContracts = parseInt(document.getElementById('numContracts').value);
    const managementValue = document.querySelector('input[name="management"]:checked').value;
    
    const insights = [];
    
    if (contractCoverage <= 60) insights.push(INSIGHTS_DATABASE.coverage.low);
    else if (contractCoverage <= 80) insights.push(INSIGHTS_DATABASE.coverage.medium);
    else insights.push(INSIGHTS_DATABASE.coverage.high);
    
    if (numContracts <= 20) insights.push(INSIGHTS_DATABASE.contracts.low);
    else if (numContracts <= 50) insights.push(INSIGHTS_DATABASE.contracts.medium);
    else insights.push(INSIGHTS_DATABASE.contracts.high);
    
    if (annualSpend <= 5) insights.push(INSIGHTS_DATABASE.spend.low);
    else if (annualSpend <= 10) insights.push(INSIGHTS_DATABASE.spend.medium);
    else insights.push(INSIGHTS_DATABASE.spend.high);
    
    if (managementValue == "1") insights.push(INSIGHTS_DATABASE.management.manual);
    else if (managementValue == "0.6") insights.push(INSIGHTS_DATABASE.management.basic);
    else insights.push(INSIGHTS_DATABASE.management.advanced);
    
    insights.push(...INSIGHTS_DATABASE.universal);
    renderInsightCards(insights);
}

function renderInsightCards(insights) {
    const container = document.getElementById('insightsGrid');
    const html = insights.map(insight => `
        <div class="insight-card">
            <div class="insight-header">
                <i class="insight-icon fas ${insight.icon}"></i>
                <h4 class="insight-title">${insight.title}</h4>
            </div>
            <p class="insight-description">${insight.description}</p>
            <div class="insight-opportunity">
                <i class="fas fa-lightbulb"></i>
                <span>${insight.opportunity}</span>
            </div>
        </div>
    `).join('');
    container.innerHTML = html;
}

function updateAIMetrics(totalLeakage, recoverableAmount, currentCoverage) {
    const targetCompliance = (BENCHMARKS.TARGET_COMPLIANCE * 100).toFixed(0);
    document.getElementById('aiMetric1Value').textContent = targetCompliance + '%';
    document.getElementById('aiMetric1Label').textContent = 'Target Contract Compliance Rate';
    document.getElementById('aiMetric2Value').textContent = formatCompact(recoverableAmount);
    document.getElementById('aiMetric2Label').textContent = 'Annual Leakage Recovery Potential';
    document.getElementById('aiMetric3Value').textContent = '4-6 mo';
    document.getElementById('aiMetric3Label').textContent = 'Typical ROI Timeline';
}

function openReportModal() { document.getElementById('reportModal').classList.add('active'); }
function closeReportModal() { document.getElementById('reportModal').classList.remove('active'); }
function handleReportSubmit(e) {
    e.preventDefault();
    alert('Thank you! Your detailed contract leakage report has been sent to your email.');
    closeReportModal();
}

function openStrategyModal() { document.getElementById('strategyModal').classList.add('active'); }
function closeStrategyModal() { document.getElementById('strategyModal').classList.remove('active'); }
function handleStrategySubmit(e) {
    e.preventDefault();
    alert('Thank you! We will send you a calendar invite to book your 15-minute strategy call.');
    closeStrategyModal();
}

// Listen for Gravity Forms submission for form ID 302
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 302) {
        console.log("GF 302 confirmation callback fired!");
        document.getElementById('emailGate').classList.add('hidden');
        document.getElementById('resultsContent').classList.remove('blurred');
        document.getElementById('strategyCTA').style.display = 'block';
        document.getElementById('resultsContainer').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
});

window.openReportModal = openReportModal;
window.closeReportModal = closeReportModal;
window.handleReportSubmit = handleReportSubmit;
window.openStrategyModal = openStrategyModal;
window.closeStrategyModal = closeStrategyModal;
window.handleStrategySubmit = handleStrategySubmit;
    </script>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 


<?php
get_footer(); // This includes the footer.php file
?>