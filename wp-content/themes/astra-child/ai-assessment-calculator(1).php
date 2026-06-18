<?php
/*
Template Name: AI Assessment Calculator
Description: Custom page template for displaying the AI Assessment Calculator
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
            
            font-family: "Inter", Sans-serif;
            color: #2d2d2d;
            
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo {
            font-size: 14px;
            color: #003da5;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(90deg, #003DA5 0%, #003DA5 50%, #003DA5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            font-size: 18px;
            color: #2d2d2d;
            margin-bottom: 10px;
        }
        
        .assessment-promise {
    background: #00f3ff24;
    border: 1px solid #00f3ff;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 30px;
    font-size: 14px;
    color: #2d2d2d;
    text-align: center;
}
        
        .assessment-promise strong {
            color: #003da5;
        }
        
        /* Progress */
        .progress-section {
            margin-bottom: 30px;
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .progress-text {
            color: #2d2d2d;
            font-size: 14px;
        }
        
        .question-counter {
            color: #003da5;
            font-size: 14px;
            font-weight: 600;
        }
        
       .progress-container {
    background: #002c763b;
    border-radius: 20px;
    height: 8px;
    overflow: hidden;
}
        
        .progress-bar {
            height: 100%;
            background-color: #003da5;
            border-radius: 20px;
            transition: width 0.5s ease;
            width: 0%;
        }
        
        /* Sections */
        .assessment-section {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .assessment-section.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Start Screen */
        .start-screen {
            background: rgba(102, 126, 234, 0.1);
            border: 1px solid #003da5;
            border-radius: 24px;
            padding: 50px 30px;
            text-align: center;
        }
        
        .brain-visual {
            font-size: 80px;
            margin-bottom: 30px;
            filter: drop-shadow(0 0 30px rgba(102, 126, 234, 0.5));
        }
        
        .start-title {
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
       .start-description
 {
    font-size: 16px;
    color: #2d2d2d;
    line-height: 1.8;
    max-width: 80%;
    margin-bottom: 30px;
    margin: auto;
}
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .feature-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid #00f3ff;
}
        
        .feature-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .feature-title {
            font-size: 17px;
            color: #003da5;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .feature-text {
            font-size: 15px;
            color: #2d2d2d;
        }
        
        /* Question Card */
        .question-card {
    background: #F8F9FA;
    border: 1px solid rgb(0 60 163);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 30px;
}
        
       .dimension-header
 {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgb(150 160 177);
}
        
        .dimension-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
			color:#fff;
            background: linear-gradient(135deg, #003da5, #00F3FF);
        }
        
        .function-icon {
            background: linear-gradient(135deg, #00F3FF, #003da5);
        }
        
        .dimension-info {
            flex: 1;
        }
        
        .dimension-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .dimension-layer {
            font-size: 12px;
            color: #2d2d2d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .question-content {
            margin-bottom: 30px;
        }
        
        .question-text {
            font-size: 18px;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .question-highlight {
            color: #003da5;
        }
        
        .options-list {
            display: grid;
            gap: 12px;
        }
        
        .option-item {
    background: #fff;
    border: 1px solid #003ca191;
    border-radius: 12px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s 
ease;
    display: flex;
    align-items:center;
    gap: 15px;
}
        
        .option-item:hover {
            background: #003da5;
            border-color: #003da5;
            transform: translateX(5px);
			color:#fff;
        }
        
        .option-item.selected {
             background: #003da5;
            border-color: #003da5;
			color:#fff;
        }
        
        .option-item.not-applicable {
            background: rgba(255, 255, 255, 0.02);
            border-style: dashed;
            opacity: 0.7;
        }
        
        .option-radio {
            width: 20px;
            height: 20px;
            border: 2px solid #2d2d2d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .option-item.selected .option-radio {
            border-color: #fff;
            background: #003da5;
        }
		.option-item:hover .option-radio {
            border-color: #fff;
            background: #003da5;
        }
        
        .option-item.selected .option-radio::after {
            content: '✓';
            color: white;
            font-size: 12px;
        }
        
        .option-label {
            flex: 1;
            font-size: 15px;
            line-height: 1.4;
        }
        
        /* Navigation */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
        }
        
        .btn {
            padding: 14px 36px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            color: white;
            text-decoration: none;
        }
       
        .btn-primary, .gform_button, .btn-secondary {
            background-color: #0036B000 !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #0035af !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 17px 25px 17px 25px !important;
        }
        
        .btn-primary:hover, .gform_button:hover, .btn-secondary:hover {
                background-color: #0035af !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 16px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #fff !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0035af !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 17px 25px 17px 25px !important;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .save-progress {
    font-size: 13px;
    color: #003da5;
    display: flex;
    align-items: center;
    font-weight: bold;
    gap: 5px;
}
        
        /* Lead Capture Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .lead-modal {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.4s ease;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #003da5, #003da5);
            padding: 30px;
            text-align: center;
            border-radius: 16px 16px 0 0;
            position: relative;
			color:#fff;
        }
        .ginput_container input[type="text"],
.ginput_container input[type="email"],
.ginput_container input[type="tel"] {
    width: 100%;
    border: 2px solid #c4ced9;
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 15px;
    font-family: inherit;
    outline: none;
    transition: all .2s;
    background: #fff;
}
       .modal-close{
    position: absolute;
    top: 15px;
    right: 15px;
    width: 32px !important;
    height: 32px !important;
    padding: 20px !important;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}
        
        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .modal-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }
        
        .modal-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            color: #2d3748;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #0077b6;
            box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
        }
        
        .form-input::placeholder {
            color: #a0aec0;
        }
        
        .form-input.error {
            border-color: #e53e3e;
        }
        
        .error-message {
            color: #e53e3e;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        
        .form-input.error + .error-message {
            display: block;
        }
        
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 119, 182, 0.3);
        }
        
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .privacy-text {
            text-align: center;
            font-size: 12px;
            color: #718096;
            margin-top: 20px;
            line-height: 1.5;
        }
        
        .privacy-text a {
            color: #003da5;
            text-decoration: none;
        }
        
        .privacy-text a:hover {
            text-decoration: underline;
        }
        
        /* Results Screen */
        .results-screen {
            text-align: center;
        }
        
        .results-header {
            margin-bottom: 40px;
        }
        
        .results-title {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .results-subtitle {
            color: #2d2d2d;
            font-size: 16px;
        }
        
        /* Brain Score Visual */
        .brain-score-visual {
            position: relative;
            margin: 40px auto;
            width: 400px;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .brain-background {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0.3;
            background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 400 350" xmlns="http://www.w3.org/2000/svg"><path d="M 100 175 C 100 100, 150 60, 250 60 C 320 60, 360 90, 370 140 C 380 190, 360 240, 320 270 C 280 290, 220 290, 160 270 C 110 250, 100 210, 100 175 Z" stroke="%2300d4ff" stroke-width="2" fill="none"/></svg>') no-repeat center;
            background-size: contain;
            filter: drop-shadow(0 0 30px rgba(0, 212, 255, 0.5));
        }
        
        .score-display {
    position: relative;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle,  rgb(0 61 165) 0%,rgb(0 243 255) 100%);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 60px rgba(102, 126, 234, 0.6);
}
        .score-number {
    font-size: 56px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #fff;
}
        
        .score-max {
            font-size: 14px;
            color: #fff;
            font-weight: 600;
        }
        
        /* Maturity Stage */
        .maturity-stage {
            margin: 40px 0;
        }
        
        .stage-badge {
            display: inline-block;
            padding: 20px 60px;
            border-radius: 50px;
            font-size: 24px;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .stage-exploring { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .stage-piloting { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stage-scaling { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stage-optimizing { background: linear-gradient(135deg, #27ae60, #229954); }
        
        .stage-description {
            margin-top: 15px;
            color: #2d2d2d;
            font-size: 16px;
        }
        
        /* Score Breakdown */
        .score-breakdown {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 40px 0;
        }
        
        .breakdown-card {
            background: #F8F9FA;
            border-radius: 16px;
            padding: 25px;
            border: 2px solid;
            text-align: left;
        }
        
        .dimensions-card { border-color: #00f3ff; }
        .functions-card { border-color: #0035af; }
        
        .breakdown-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .dimensions-card .breakdown-title { color: #0035af; }
        .functions-card .breakdown-title { color: #0035af; }
        
        .score-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .score-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .score-name {
            font-size: 14px;
            color: #2d2d2d;
        }
        
        .score-value {
            font-size: 14px;
            font-weight: 600;
            color: #0035af;
        }
        
        .total-row {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid;
            font-weight: 700;
            font-size: 16px;
        }
        
        .dimensions-card .total-row { 
            border-color: #00f3ff; 
            color: #ff00ff;
        }
        
        .functions-card .total-row { 
            border-color: #0035af;
            color: #0035af;
        }
        
        /* Product Recommendations */
        .recommendations-section {
            background: rgba(0, 212, 255, 0.1);
            border: 2px solid #00f3ff;
            border-radius: 20px;
            padding: 30px;
            margin: 40px 0;
            text-align: left;
        }
        
        .recommendations-title {
            font-size: 20px;
            font-weight: 600;
            color: #003da5;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .product-recommendations {
            display: grid;
            gap: 20px;
        }
        
        .product-item {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        
        .product-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(90deg, #003DA5 0%, #003DA5 50%, #003DA5 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .product-info {
            flex: 1;
        }
        
        .product-name {
            font-weight: 600;
            color:#2d2d2d;
            margin-bottom: 5px;
            font-size: 16px;
        }
        
        .product-benefit {
            font-size: 14px;
            color: #2d2d2d;
            margin-bottom: 10px;
        }
        
        .module-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        
       .module-tag {
    background: rgb(0 243 255 / 21%);
    /* border: 1px solid rgba(0, 212, 255, 0.4); */
    color: #003da5;
    padding: 4px 10px;
    border-radius: 0px;
    font-size: 12px;
    font-weight: 500;
    border-left: 3px solid #00f3ff;
}
        
        /* Certificate Section */
        .certificate-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(116, 75, 162, 0.1));
            border: 2px solid #0035af;
            border-radius: 20px;
            padding: 30px;
            margin: 40px 0;
        }
        
        .certificate-title {
            font-size: 20px;
            font-weight: 600;
            color:#0035af;
            margin-bottom: 15px;
        }
        
        .certificate-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        
        /* ROI Helper */
        .roi-helper {
            position: relative;
            display: inline-block;
        }
        
        .roi-tooltip {
            display: none;
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(10, 10, 30, 0.95);
            border: 1px solid #003da5;
            border-radius: 8px;
            padding: 15px;
            width: 300px;
            font-size: 13px;
            z-index: 100;
            margin-bottom: 10px;
        }
        
        .roi-helper:hover .roi-tooltip {
            display: block;
        }
        
        .roi-formula {
            background: rgba(0, 212, 255, 0.1);
            padding: 8px;
            border-radius: 4px;
            margin: 10px 0;
            font-family: monospace;
        }
        .htop{
            margin-top:120px;
        }
        .assessmentimg {
    width: 40px;
    margin: auto;
}
        /* Responsive */
        @media (max-width: 768px) {
            .brain-score-visual {
    position: relative;
    margin: 0px auto;
    width: 100%;
    height: 350px;
    display: flex;
    align-items: center;
    justify-content: center;
}
            .modal-close{
    position: absolute;
    top: 1px;
    right: 1px;
    width: 25px !important;
    height: 25px !important;
    padding: 14px !important;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}
            .question-card {
    padding: 14px;
    margin-bottom: 30px;
}
            .save-progress {
    font-size: 10px;
    color: #003da5;
    display: flex;
    align-items: center;
    font-weight: bold;
    gap: 5px;
}
            .start-description
{
    
    max-width: 100%;
    margin: auto;
}
           .htop{
            margin-top:80px;
        }
            h1 { font-size: 28px; }
            .score-breakdown { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
            .certificate-actions { flex-direction: column; }
            .lead-modal { width: 95%; margin: 10px; }
            .modal-header { padding: 25px 20px; }
            .modal-body { padding: 25px 20px; }
            .modal-title { font-size: 24px; }
             .btn-primary, .gform_button, .btn-secondary {
            background-color: #0036B000 !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #0035af !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 10px 15px 10px 15px !important;
        }
        
        .btn-primary:hover, .gform_button:hover, .btn-secondary:hover {
                background-color: #0035af !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #fff !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0035af !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 10px 15px 10px 15px !important;
        }
        }
    </style>

    <div class="container htop">
        <header class="header">
            <div class="logo">Zycus Research Institute</div>
            <h1>AI Procurement Brain Assessment</h1>
            <p class="subtitle">Measure Your Agentic AI Maturity in 5 Minutes</p>
        </header>
        
        <div class="assessment-promise">
            <strong>18 Strategic Questions</strong> across 6 Dimensions + 6 Functions = Your Complete AI Readiness Score
        </div>
        
        <div class="progress-section">
            <div class="progress-header">
                <span class="progress-text" id="progressText">Ready to Begin</span>
                <span class="question-counter" id="questionCounter">0 of 18</span>
            </div>
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
        </div>
        
        <!-- Start Screen -->
        <div class="assessment-section active" id="startScreen">
            <div class="start-screen">
                <div class="brain-visual">🧠</div>
                <h2 class="start-title">Discover Your AI Procurement Maturity</h2>
                <p class="start-description">
                    This comprehensive assessment evaluates your organization across 
                    <strong>6 organizational dimensions</strong> and <strong>6 procurement functions</strong>.<br><br>
                    This assessment generates a comprehensive maturity profile with actionable insights.
                </p>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon"><img src="/wp-content/uploads/2025/12/18-Questions.png" class="assessmentimg"></div>
                        <div class="feature-title">18 Questions</div>
                        <div class="feature-text">Comprehensive assessment covering all critical areas</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><img src="/wp-content/uploads/2025/12/5-Minutes.png" class="assessmentimg"></div>
                        <div class="feature-title">5 Minutes</div>
                        <div class="feature-text">Quick completion with auto-save progress</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><img src="/wp-content/uploads/2025/12/100-Point-Score.png" class="assessmentimg"></div>
                        <div class="feature-title">100-Point Score</div>
                        <div class="feature-text">Industry-standard maturity measurement</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon"><img src="/wp-content/uploads/2025/12/ZRI-Certificate.png" class="assessmentimg"></div>
                        <div class="feature-title">ZRI Certificate</div>
                        <div class="feature-text">LinkedIn-shareable achievement</div>
                    </div>
                </div>
                
                <button class="btn btn-primary" onclick="startAssessment()">
                    Begin Assessment
                </button>
            </div>
        </div>
        
        <!-- Questions Screen -->
        <div class="assessment-section" id="questionsScreen">
            <div class="question-card" id="questionCard">
                <!-- Questions will be dynamically loaded -->
            </div>
            
            <div class="nav-buttons">
                <button class="btn btn-secondary" onclick="previousQuestion()" id="prevBtn">
                     Previous
                </button>
                <div class="save-progress">
                    <span>✓</span> Progress saved
                </div>
                <button class="btn btn-primary" onclick="nextQuestion()" id="nextBtn" disabled>
                    Next
                </button>
            </div>
        </div>
        
        <!-- Results Screen -->
        <div class="assessment-section" id="resultsScreen">
            <div class="results-screen">
                <div class="results-header">
                    <h2 class="results-title">Your AI Maturity Assessment Results</h2>
                    <p class="results-subtitle">Comprehensive analysis of your procurement AI readiness</p>
                </div>
                
                <!-- Brain Score Visual -->
                <div class="brain-score-visual">
                    <div class="brain-background"></div>
                    <div class="score-display">
                        <div class="score-number" id="finalScore">0</div>
                        <div class="score-max">/ 100</div>
                    </div>
                </div>
                
                <!-- Maturity Stage -->
                <div class="maturity-stage">
                    <div class="stage-badge" id="stageBadge">
                        <!-- Stage will be displayed here -->
                    </div>
                    <div class="stage-description" id="stageDescription">
                        <!-- Description will be displayed here -->
                    </div>
                </div>
                
                <!-- Score Breakdown -->
                <div class="score-breakdown">
                    <div class="breakdown-card dimensions-card">
                        <div class="breakdown-title">
                            <span>📊</span>
                            SIX DIMENSIONS (60% Weight)
                        </div>
                        <div class="score-list" id="dimensionsScores">
                            <!-- Dimension scores will be listed here -->
                        </div>
                    </div>
                    
                    <div class="breakdown-card functions-card">
                        <div class="breakdown-title">
                            <span>⚡</span>
                            SIX FUNCTIONS (40% Weight)
                        </div>
                        <div class="score-list" id="functionsScores">
                            <!-- Function scores will be listed here -->
                        </div>
                    </div>
                </div>
                
                <!-- Product Recommendations -->
                <div class="recommendations-section">
                    <div class="recommendations-title">
                        <span>🚀</span>
                        Your Personalized Zycus Solution Map
                    </div>
                    <div class="product-recommendations" id="productRecommendations">
                        <!-- Product recommendations will be displayed here -->
                    </div>
                </div>
                
                <!-- Certificate Section -->
                <div class="certificate-section">
                    <div class="certificate-title">🏆 Your ZRI Certificate of AI Readiness</div>
                    <p style="margin-bottom: 20px; color: #2d2d2d;">
                        You've earned your official AI maturity certification. Share your achievement!
                    </p>
                    <div class="certificate-actions">
                        <button class="btn btn-primary" onclick="downloadCertificate()">
                            Download Certificate
                        </button>
                        <button class="btn btn-secondary" onclick="shareLinkedIn()">
                            Share on LinkedIn
                        </button>
                        <button class="btn btn-secondary" onclick="downloadReport()">
                            Download Full Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lead Capture Modal -->
    <div class="modal-overlay" id="leadModal">
        <div class="lead-modal">
            <div class="modal-header">
                <button class="modal-close" onclick="closeModal()">✕</button>
                <h2 class="modal-title">Unlock Your Results</h2>
                <p class="modal-subtitle">Get your personalized maturity score and recommendations</p>
            </div>
            <div class="modal-body">
			<?php echo do_shortcode('[gravityform id="294" title="false" description="false" ajax="true" ajax="true"]'); ?>
                <form id="leadForm" onsubmit="submitLeadForm(event)" style="display:none;">
                    <div class="form-group">
                        <input type="text" class="form-input" id="firstName" placeholder="First Name *" required>
                        <div class="error-message">Please enter your first name</div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-input" id="lastName" placeholder="Last Name *" required>
                        <div class="error-message">Please enter your last name</div>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-input" id="businessEmail" placeholder="Business Email *" required>
                        <div class="error-message">Please enter a valid business email</div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-input" id="companyName" placeholder="Company Name *" required>
                        <div class="error-message">Please enter your company name</div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-input" id="jobTitle" placeholder="Job Title *" required>
                        <div class="error-message">Please enter your job title</div>
                    </div>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        View My Results
                    </button>
                </form>
                <p class="privacy-text">
                    By submitting, you agree to our <a href="https://www.zycus.com/privacy-policy" target="_blank">Privacy Policy</a>.<br>
                    We'll never share your information.
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Assessment Questions Data
        const assessmentQuestions = {
            dimensions: [
                // Strategic Readiness
                {
                    name: "Strategic Readiness",
                    questions: [
                        {
                            text: "How would you describe your organization's strategic and budgetary commitment to AI in procurement?",
                            options: [
                                { label: "No AI vision or investment", points: 0 },
                                { label: "Exploring opportunities with minimal funding (<1% of procurement budget)", points: 25 },
                                { label: "Approved roadmap with dedicated budget (1-3% investment)", points: 50 },
                                { label: "Multi-year transformation program (3-5% investment)", points: 75 },
                                { label: "Board-sponsored initiative with >5% investment", points: 100 }
                            ]
                        },
                        {
                            text: "What level of executive sponsorship and cross-functional collaboration exists?",
                            options: [
                                { label: "No formal sponsorship or collaboration", points: 0 },
                                { label: "Department-level interest only", points: 25 },
                                { label: "CPO champion with IT partnership", points: 50 },
                                { label: "C-suite mandate with cross-functional steering committee", points: 75 },
                                { label: "Enterprise-wide center of excellence driving transformation", points: 100 }
                            ]
                        }
                    ]
                },
                // Functional Adoption
                {
                    name: "Functional Adoption",
                    questions: [
                        {
                            text: "What is your current stage of AI deployment across procurement processes?",
                            options: [
                                { label: "Planning and exploration phase", points: 0 },
                                { label: "1-2 proof of concepts in testing", points: 25 },
                                { label: "3-5 active pilots showing results", points: 50 },
                                { label: "Production deployment in multiple areas", points: 75 },
                                { label: "Scaled adoption across all functions", points: 100 }
                            ]
                        },
                        {
                            text: "How integrated are AI capabilities with existing systems and what's the adoption rate?",
                            options: [
                                { label: "Standalone tools with <10% user adoption", points: 0 },
                                { label: "Basic integration with 10-30% users actively engaged", points: 25 },
                                { label: "ERP-connected with 30-50% regular users", points: 50 },
                                { label: "End-to-end workflow automation with 50-70% adoption", points: 75 },
                                { label: "Seamless orchestration with >70% daily users", points: 100 }
                            ]
                        }
                    ]
                },
                // Technology Enablement
                {
                    name: "Technology Enablement",
                    questions: [
                        {
                            text: "How would you characterize your procurement technology platform and data infrastructure?",
                            options: [
                                { label: "Legacy systems with fragmented data", points: 0 },
                                { label: "Modern platform with consolidated data warehouse", points: 25 },
                                { label: "AI-enhanced platform with integrated data lake", points: 50 },
                                { label: "Advanced platform with unified real-time data", points: 75 },
                                { label: "Autonomous agents with self-scaling infrastructure", points: 100 }
                            ]
                        },
                        {
                            text: "What level of AI capabilities are deployed and how does your infrastructure scale?",
                            options: [
                                { label: "No AI capabilities, limited infrastructure", points: 0 },
                                { label: "Basic analytics and reporting, manual scaling", points: 25 },
                                { label: "Machine learning models, semi-automated scaling", points: 50 },
                                { label: "Advanced AI (NLP, predictive), cloud-native architecture", points: 75 },
                                { label: "Reasoning-based AI with dynamic, infinite scaling", points: 100 }
                            ]
                        }
                    ]
                },
                // Workforce Transformation
                {
                    name: "Workforce Transformation",
                    questions: [
                        {
                            text: "What is your procurement team's AI proficiency and training approach?",
                            options: [
                                { label: "Limited AI understanding, no formal training", points: 0 },
                                { label: "Basic awareness with occasional workshops", points: 25 },
                                { label: "Growing competency with structured learning programs", points: 50 },
                                { label: "Advanced skills with continuous upskilling paths", points: 75 },
                                { label: "Innovation-driven team with AI certification programs", points: 100 }
                            ]
                        },
                        {
                            text: "How is your organization managing AI-driven change and evolving job roles?",
                            options: [
                                { label: "Significant resistance with unchanged roles", points: 0 },
                                { label: "Cautious acceptance with minor role adjustments", points: 25 },
                                { label: "Active adaptation with emerging hybrid positions", points: 50 },
                                { label: "Strong embrace with AI-augmented responsibilities", points: 75 },
                                { label: "Change champions with fully transformed workforce", points: 100 }
                            ]
                        }
                    ]
                },
                // Value Realization
                {
                    name: "Value Realization",
                    questions: [
                        {
                            text: "What measurable improvements in cost, efficiency, and risk has AI delivered?",
                            hasTooltip: true,
                            options: [
                                { label: "No measurable improvements yet", points: 0 },
                                { label: "<2% cost savings, 10% faster processing, basic risk visibility", points: 25 },
                                { label: "2-5% savings, 25% acceleration, proactive risk alerts", points: 50 },
                                { label: "5-10% savings, 50% faster, predictive risk management", points: 75 },
                                { label: ">10% savings, 75%+ speed improvement, autonomous risk prevention", points: 100 }
                            ]
                        },
                        {
                            text: "What return on AI investment and business impact have you achieved?",
                            hasTooltip: true,
                            options: [
                                { label: "Investment stage, no returns yet", points: 0 },
                                { label: "Breaking even with team-level benefits", points: 25 },
                                { label: "1.5x ROI with department-wide improvements", points: 50 },
                                { label: "2-3x ROI driving cross-functional value and supplier satisfaction", points: 75 },
                                { label: ">3x ROI enabling enterprise transformation and competitive advantage", points: 100 }
                            ]
                        }
                    ]
                },
                // Governance & Ethics
                {
                    name: "Governance & Ethics",
                    questions: [
                        {
                            text: "How mature are your AI governance policies and risk management practices?",
                            options: [
                                { label: "No formal AI governance structure", points: 0 },
                                { label: "Basic guidelines under development", points: 25 },
                                { label: "Documented policies with risk assessment protocols", points: 50 },
                                { label: "Comprehensive framework with active monitoring", points: 75 },
                                { label: "Industry-leading governance with predictive risk management", points: 100 }
                            ]
                        },
                        {
                            text: "What mechanisms ensure ethical AI use and regulatory compliance?",
                            options: [
                                { label: "No formal ethical guidelines", points: 0 },
                                { label: "Awareness of ethical considerations", points: 25 },
                                { label: "Documented principles with periodic reviews", points: 50 },
                                { label: "Structured ethics program with automated compliance checks", points: 75 },
                                { label: "Ethics board with real-time AI compliance monitoring", points: 100 }
                            ]
                        }
                    ]
                }
            ],
            functions: [
                {
                    name: "Spend Intelligence",
                    question: {
                        text: "How would you rate your AI maturity in Spend Intelligence and Analytics?",
                        options: [
                            { label: "Manual spend tracking via spreadsheets with no visibility", points: 0 },
                            { label: "Basic spend reporting with partial categorization", points: 25 },
                            { label: "AI-powered spend classification with category-level analytics", points: 50 },
                            { label: "Predictive spend insights with real-time dashboards and savings identification", points: 75 },
                            { label: "Autonomous spend optimization with prescriptive recommendations", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["Spend Analysis", "iAnalyze", "Category Intelligence", "Savings Tracking"],
                    recommendation: {
                        product: "Zycus Spend Analysis Suite",
                        benefit: "Achieve 100% spend visibility with AI-powered classification and unlock 15-20% savings opportunities"
                    }
                },
                {
                    name: "Strategic Sourcing",
                    question: {
                        text: "How would you rate your AI maturity in Strategic Sourcing?",
                        options: [
                            { label: "Manual sourcing processes", points: 0 },
                            { label: "AI-assisted spend analysis and insights", points: 25 },
                            { label: "AI-powered RFX creation and supplier discovery", points: 50 },
                            { label: "AI-optimized sourcing decisions and negotiations", points: 75 },
                            { label: "Fully autonomous sourcing from request to award", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["eSourcing", "eAuctions", "Quick Source", "Autonomous Negotiation Agent (ANA)"],
                    recommendation: {
                        product: "Zycus Strategic Sourcing Suite",
                        benefit: "Automate 70% of sourcing events and reduce cycle times by 50% with AI-powered negotiations"
                    }
                },
                {
                    name: "Contract Management",
                    question: {
                        text: "What is your AI maturity level in Contract Lifecycle Management?",
                        options: [
                            { label: "Manual contract processes", points: 0 },
                            { label: "Template-based creation with basic automation", points: 25 },
                            { label: "AI-powered risk scoring and obligation extraction", points: 50 },
                            { label: "AI-generated contracts with automated compliance monitoring", points: 75 },
                            { label: "AI-generated, self-updating contracts based on business rules/triggers", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["iContract CLM", "Contract Authoring", "Risk Scoring", "Obligation Management", "Merlin Contract Agent"],
                    recommendation: {
                        product: "Zycus Contract Lifecycle Management",
                        benefit: "Eliminate 90% of manual contract review with AI extraction and reduce legal risk exposure"
                    }
                },
                {
                    name: "Supplier Management",
                    question: {
                        text: "How advanced is AI in your Supplier Relationship Management?",
                        options: [
                            { label: "Manual supplier processes and assessments", points: 0 },
                            { label: "Digital onboarding with performance dashboards", points: 25 },
                            { label: "AI-driven performance analytics and insights", points: 50 },
                            { label: "Predictive risk monitoring with relationship optimization", points: 75 },
                            { label: "Autonomous supplier ecosystem management", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["Supplier Information Management", "Supplier Performance Management", "Supplier Risk Management", "Supplier Network (ZSN)", "ESG Management"],
                    recommendation: {
                        product: "Zycus Supplier Management Suite",
                        benefit: "Predict 95% of supplier risks before impact and improve supplier performance by 40%"
                    }
                },
                {
                    name: "Procure-to-Pay",
                    question: {
                        text: "What level of AI automation exists in your P2P operations?",
                        options: [
                            { label: "Manual requisitions and invoice processing", points: 0 },
                            { label: "Electronic forms with OCR scanning", points: 25 },
                            { label: "Guided buying with AI-powered invoice extraction", points: 50 },
                            { label: "Touchless processing for 80%+ of transactions", points: 75 },
                            { label: "Fully autonomous P2P with self-healing capabilities", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["eProcurement", "Guided Buying", "Catalog Management", "eInvoicing", "Merlin AP Agent"],
                    recommendation: {
                        product: "Zycus Procure-to-Pay Suite",
                        benefit: "Achieve 80%+ touchless invoice processing and reduce P2P cycle time by 60%"
                    }
                },
                {
                    name: "Intake & Orchestration",
                    question: {
                        text: "What is your AI maturity level in Procurement Intake and Request Orchestration?",
                        options: [
                            { label: "Email or phone-based requests with no formal intake process", points: 0 },
                            { label: "Digital forms with manual routing and approval workflows", points: 25 },
                            { label: "Centralized intake portal with automated request routing", points: 50 },
                            { label: "AI-guided intake with intelligent orchestration and stakeholder collaboration", points: 75 },
                            { label: "Conversational AI front-door with autonomous request fulfillment", points: 100 },
                            { label: "[Not Applicable to our organization]", points: -1 }
                        ]
                    },
                    modules: ["Merlin Intake Agent", "Request Management", "Workflow Orchestration", "Merlin Assist (MS Teams)", "AppXtend"],
                    recommendation: {
                        product: "Zycus Intake & Orchestration Suite",
                        benefit: "Reduce request-to-fulfillment time by 70% with conversational AI and intelligent routing"
                    }
                }
            ]
        };
        
        // Assessment State
        let currentQuestionIndex = 0;
        let answers = {};
        let userInfo = {};
        const totalQuestions = 18;
        
        // Question Order (flattened)
        const questionOrder = [];
        
        // Build question order
        assessmentQuestions.dimensions.forEach(dim => {
            dim.questions.forEach((q, idx) => {
                questionOrder.push({
                    type: 'dimension',
                    category: dim.name,
                    question: q,
                    index: idx
                });
            });
        });
        
        assessmentQuestions.functions.forEach(func => {
            questionOrder.push({
                type: 'function',
                category: func.name,
                question: func.question,
                index: 0
            });
        });
        
        // Start Assessment
        function startAssessment() {
            document.getElementById('startScreen').classList.remove('active');
            document.getElementById('questionsScreen').classList.add('active');
            loadQuestion();
            updateProgress();
            
            // Load saved progress if exists
            const savedProgress = localStorage.getItem('aiAssessmentProgress');
            if (savedProgress) {
                answers = JSON.parse(savedProgress);
            }
        }
        
        // Load Question
        function loadQuestion() {
            const questionData = questionOrder[currentQuestionIndex];
            const isFunction = questionData.type === 'function';
            
            let html = `
                <div class="dimension-header">
                    <div class="dimension-icon ${isFunction ? 'function-icon' : ''}">
                        ${isFunction ? 'F' : 'D'}
                    </div>
                    <div class="dimension-info">
                        <div class="dimension-name">${questionData.category}</div>
                        <div class="dimension-layer">
                            ${isFunction ? 'Layer 2: Functional Benchmark' : 'Layer 1: Organizational Dimension'}
                        </div>
                    </div>
                </div>
                <div class="question-content">
                    <div class="question-text">
                        ${questionData.question.text}
                        ${questionData.question.hasTooltip ? `
                            <span class="roi-helper">
                                <span style="color: #003da5; cursor: help;">ⓘ</span>
                                <div class="roi-tooltip">
                                    <strong>ROI Calculation Guide:</strong><br>
                                    ROI measures the return on your AI investment.
                                    <div class="roi-formula">
                                        ROI = (Savings + Efficiency Gains - AI Cost) / AI Cost × 100
                                    </div>
                                    <strong>Example:</strong> $500K savings + $300K efficiency - $400K investment = 100% ROI
                                </div>
                            </span>
                        ` : ''}
                    </div>
                    <div class="options-list">
            `;
            
            questionData.question.options.forEach((option, idx) => {
                const isNA = option.points === -1;
                const isSelected = answers[`${questionData.category}_${questionData.index}`] === option.points;
                
                html += `
                    <div class="option-item ${isSelected ? 'selected' : ''} ${isNA ? 'not-applicable' : ''}" 
                         data-points="${option.points}" 
                         onclick="selectOption(this, '${questionData.category}', ${questionData.index}, ${option.points})">
                        <div class="option-radio"></div>
                        <div class="option-label">${option.label}</div>
                    </div>
                `;
            });
            
            html += `
                    </div>
                </div>
            `;
            
            document.getElementById('questionCard').innerHTML = html;
            
            // Update navigation
            document.getElementById('prevBtn').style.display = currentQuestionIndex === 0 ? 'none' : 'block';
            document.getElementById('nextBtn').textContent = currentQuestionIndex === totalQuestions - 1 ? 'View Results' : 'Next';
            
            // Enable next if answered
            const answerKey = `${questionData.category}_${questionData.index}`;
            document.getElementById('nextBtn').disabled = answers[answerKey] === undefined;
        }
        
        // Select Option
        function selectOption(element, category, index, points) {
            // Update UI
            document.querySelectorAll('.option-item').forEach(opt => {
                opt.classList.remove('selected');
            });
            element.classList.add('selected');
            
            // Store answer
            answers[`${category}_${index}`] = points;
            
            // Save progress
            localStorage.setItem('aiAssessmentProgress', JSON.stringify(answers));
            
            // Enable next button
            document.getElementById('nextBtn').disabled = false;
        }
        
        // Navigation
        function nextQuestion() {
            if (currentQuestionIndex < totalQuestions - 1) {
                currentQuestionIndex++;
                loadQuestion();
                updateProgress();
            } else {
                // Show lead capture modal instead of results
                openModal();
            }
        }
        
        function previousQuestion() {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                loadQuestion();
                updateProgress();
            }
        }
        
        // Update Progress
        function updateProgress() {
            const progress = ((currentQuestionIndex + 1) / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('questionCounter').textContent = `${currentQuestionIndex + 1} of ${totalQuestions}`;
            
            const questionData = questionOrder[currentQuestionIndex];
            document.getElementById('progressText').textContent = 
                questionData.type === 'function' ? 'Functional Benchmark' : 'Organizational Dimension';
        }
        
        // Modal Functions
        function openModal() {
            document.getElementById('leadModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            document.getElementById('leadModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // Form Validation
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validateForm() {
            let isValid = true;
            const fields = ['firstName', 'lastName', 'businessEmail', 'companyName', 'jobTitle'];
            
            fields.forEach(fieldId => {
                const input = document.getElementById(fieldId);
                const value = input.value.trim();
                
                if (!value) {
                    input.classList.add('error');
                    isValid = false;
                } else if (fieldId === 'businessEmail' && !validateEmail(value)) {
                    input.classList.add('error');
                    isValid = false;
                } else {
                    input.classList.remove('error');
                }
            });
            
            return isValid;
        }
        
        // Submit Lead Form
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 294) {
                console.log("GF 293 confirmation callback fired!");
        
                closeModal();
                showResults();
            }
        });
        // function submitLeadForm(event) {
        //     event.preventDefault();
            
        //     if (!validateForm()) {
        //         return;
        //     }
            
        //     // Collect user info
        //     userInfo = {
        //         firstName: document.getElementById('firstName').value.trim(),
        //         lastName: document.getElementById('lastName').value.trim(),
        //         email: document.getElementById('businessEmail').value.trim(),
        //         company: document.getElementById('companyName').value.trim(),
        //         jobTitle: document.getElementById('jobTitle').value.trim(),
        //         submittedAt: new Date().toISOString()
        //     };
            
        //     // Store user info
        //     localStorage.setItem('aiAssessmentUserInfo', JSON.stringify(userInfo));
            
        //     // Here you would typically send data to your backend/CRM
        //     // sendToBackend(userInfo, answers);
            
        //     // Close modal and show results
        //     closeModal();
        //     showResults();
        // }
        
        // Input event listeners for real-time validation
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('error');
            });
        });
        
        // Calculate Results
        function calculateResults() {
            const results = {
                dimensions: {},
                functions: {},
                dimensionAverage: 0,
                functionAverage: 0,
                weightedDimension: 0,
                weightedFunction: 0,
                finalScore: 0,
                maturityStage: ''
            };
            
            // Calculate dimension scores
            assessmentQuestions.dimensions.forEach(dim => {
                let total = 0;
                let count = 0;
                dim.questions.forEach((q, idx) => {
                    const score = answers[`${dim.name}_${idx}`] || 0;
                    total += score;
                    count++;
                });
                results.dimensions[dim.name] = Math.round(total / count);
            });
            
            // Calculate function scores (excluding N/A)
            let functionCount = 0;
            assessmentQuestions.functions.forEach(func => {
                const score = answers[`${func.name}_0`];
                if (score !== undefined && score !== -1) {
                    results.functions[func.name] = score;
                    functionCount++;
                }
            });
            
            // Calculate averages
            const dimValues = Object.values(results.dimensions);
            results.dimensionAverage = Math.round(dimValues.reduce((a, b) => a + b, 0) / dimValues.length);
            
            if (functionCount > 0) {
                const funcValues = Object.values(results.functions);
                results.functionAverage = Math.round(funcValues.reduce((a, b) => a + b, 0) / funcValues.length);
            } else {
                results.functionAverage = results.dimensionAverage; // Fallback if all N/A
            }
            
            // Calculate weighted scores
            results.weightedDimension = results.dimensionAverage * 0.6;
            results.weightedFunction = results.functionAverage * 0.4;
            results.finalScore = Math.round(results.weightedDimension + results.weightedFunction);
            
            // Determine maturity stage
            if (results.finalScore <= 25) {
                results.maturityStage = 'EXPLORING';
                results.stageDescription = 'Initial investigation phase with limited AI understanding';
            } else if (results.finalScore <= 50) {
                results.maturityStage = 'PILOTING';
                results.stageDescription = 'Active trials with defined use cases showing early results';
            } else if (results.finalScore <= 75) {
                results.maturityStage = 'SCALING';
                results.stageDescription = 'Multi-function deployment with consistent value delivery';
            } else {
                results.maturityStage = 'OPTIMIZING';
                results.stageDescription = 'Autonomous operations with market leadership position';
            }
            
            return results;
        }
        
        // Show Results
        function showResults() {
            const results = calculateResults();
            
            document.getElementById('questionsScreen').classList.remove('active');
            document.getElementById('resultsScreen').classList.add('active');
            
            // Update progress
            document.getElementById('progressBar').style.width = '100%';
            document.getElementById('progressText').textContent = 'Assessment Complete';
            document.getElementById('questionCounter').textContent = '18 of 18';
            
            // Animate score
            let currentScore = 0;
            const scoreInterval = setInterval(() => {
                if (currentScore < results.finalScore) {
                    currentScore += 2;
                    if (currentScore > results.finalScore) currentScore = results.finalScore;
                    document.getElementById('finalScore').textContent = currentScore;
                } else {
                    clearInterval(scoreInterval);
                }
            }, 30);
            
            // Set maturity stage
            const badge = document.getElementById('stageBadge');
            badge.className = `stage-badge stage-${results.maturityStage.toLowerCase()}`;
            badge.textContent = results.maturityStage;
            document.getElementById('stageDescription').textContent = results.stageDescription;
            
            // Display dimension scores
            let dimHTML = '';
            for (const [name, score] of Object.entries(results.dimensions)) {
                dimHTML += `
                    <div class="score-row">
                        <span class="score-name">${name}</span>
                        <span class="score-value">${score}/100</span>
                    </div>
                `;
            }
            dimHTML += `
                <div class="score-row total-row">
                    <span class="score-name">Weighted Contribution</span>
                    <span class="score-value">${results.weightedDimension.toFixed(1)} pts</span>
                </div>
            `;
            document.getElementById('dimensionsScores').innerHTML = dimHTML;
            
            // Display function scores
            let funcHTML = '';
            for (const [name, score] of Object.entries(results.functions)) {
                funcHTML += `
                    <div class="score-row">
                        <span class="score-name">${name}</span>
                        <span class="score-value">${score}/100</span>
                    </div>
                `;
            }
            if (Object.keys(results.functions).length === 0) {
                funcHTML = '<div style="color: #2d2d2d; font-style: italic;">All functions marked as N/A</div>';
            }
            funcHTML += `
                <div class="score-row total-row">
                    <span class="score-name">Weighted Contribution</span>
                    <span class="score-value">${results.weightedFunction.toFixed(1)} pts</span>
                </div>
            `;
            document.getElementById('functionsScores').innerHTML = funcHTML;
            
            // Generate product recommendations
            generateProductRecommendations(results);
            
            // Clear saved progress
            localStorage.removeItem('aiAssessmentProgress');
        }
        
        // Generate Product Recommendations with Modules
        function generateProductRecommendations(results) {
            let recommendations = '';
            
            // Check each function score and generate recommendations
            assessmentQuestions.functions.forEach(func => {
                const score = results.functions[func.name];
                
                // Show recommendation if score is less than 50 or undefined (but not N/A)
                if (score !== undefined && score < 50) {
                    const moduleTags = func.modules.map(m => `<span class="module-tag">${m}</span>`).join('');
                    
                    recommendations += `
                        <div class="product-item">
                            <div class="product-icon">${func.name.charAt(0)}</div>
                            <div class="product-info">
                                <div class="product-name">${func.recommendation.product}</div>
                                <div class="product-benefit">${func.recommendation.benefit}</div>
                                <div class="module-tags">
                                    ${moduleTags}
                                </div>
                            </div>
                        </div>
                    `;
                }
            });
            
            // Add generic recommendation if scoring high overall
            if (results.finalScore > 50 && recommendations === '') {
                recommendations += `
                    <div class="product-item">
                        <div class="product-icon">Z</div>
                        <div class="product-info">
                            <div class="product-name">Zycus Merlin Agentic Platform</div>
                            <div class="product-benefit">Orchestrate your entire Source-to-Pay with autonomous AI agents for 10x efficiency</div>
                            <div class="module-tags">
                                <span class="module-tag">Merlin Intake Agent</span>
                                <span class="module-tag">Autonomous Negotiation Agent</span>
                                <span class="module-tag">Merlin Contract Agent</span>
                                <span class="module-tag">Merlin AP Agent</span>
                                <span class="module-tag">GenAI Power Apps</span>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            // If no specific recommendations, show general improvement path
            if (recommendations === '') {
                recommendations = `
                    <div class="product-item">
                        <div class="product-icon">✓</div>
                        <div class="product-info">
                            <div class="product-name">Congratulations! You're on the right track</div>
                            <div class="product-benefit">Your organization shows strong AI maturity across procurement functions. Contact us to explore advanced optimization opportunities.</div>
                        </div>
                    </div>
                `;
            }
            
            document.getElementById('productRecommendations').innerHTML = recommendations;
        }
        
        // Download Certificate
        function downloadCertificate() {
            const results = calculateResults();
            const userName = userInfo.firstName ? `${userInfo.firstName} ${userInfo.lastName}` : 'Assessment Participant';
            const companyName = userInfo.company || 'Your Organization';
            
            const certificateContent = `
╔══════════════════════════════════════════════════════════════╗
║                                                              ║
║            ZYCUS RESEARCH INSTITUTE                         ║
║                                                              ║
║         CERTIFICATE OF AI READINESS                         ║
║                                                              ║
║    This certifies that                                      ║
║                                                              ║
║    ${userName.padEnd(50)}║
║    ${companyName.padEnd(50)}║
║                                                              ║
║    has achieved                                             ║
║                                                              ║
║              ${results.finalScore}/100 POINTS                           ║
║           ${results.maturityStage} STAGE                               ║
║                                                              ║
║    in the AI Procurement Brain Maturity Assessment          ║
║                                                              ║
║    Date: ${new Date().toLocaleDateString()}                              ║
║    Valid for: 12 months                                     ║
║                                                              ║
║    Verify at: zycus.com/agentic-index                      ║
║                                                              ║
╚══════════════════════════════════════════════════════════════╝
            `;
            
            const blob = new Blob([certificateContent], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `ZRI_AI_Certificate_${results.finalScore}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
        
        // Share on LinkedIn
        function shareLinkedIn() {
            const results = calculateResults();
            const shareText = `I just completed the Zycus AI Procurement Brain Assessment and achieved a score of ${results.finalScore}/100, placing my organization in the ${results.maturityStage} stage of AI maturity! Take the assessment yourself at zycus.com/agentic-index`;
            const linkedInUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent('https://zycus.com/agentic-index')}&summary=${encodeURIComponent(shareText)}`;
            window.open(linkedInUrl, '_blank');
        }
        
        // Download Report
        function downloadReport() {
            const results = calculateResults();
            const userName = userInfo.firstName ? `${userInfo.firstName} ${userInfo.lastName}` : 'Assessment Participant';
            const companyName = userInfo.company || 'Your Organization';
            
            // Build function recommendations for report
            let functionRecommendations = '';
            assessmentQuestions.functions.forEach(func => {
                const score = results.functions[func.name];
                if (score !== undefined && score < 50) {
                    functionRecommendations += `
${func.name} (Score: ${score}/100)
  Recommended: ${func.recommendation.product}
  Benefit: ${func.recommendation.benefit}
  Modules: ${func.modules.join(', ')}

`;
                }
            });
            
            if (functionRecommendations === '') {
                functionRecommendations = 'Your organization shows strong AI maturity across all assessed functions.\n';
            }
            
            let report = `
AI PROCUREMENT BRAIN ASSESSMENT REPORT
=====================================
Zycus Research Institute
Date: ${new Date().toLocaleDateString()}

PARTICIPANT INFORMATION
-----------------------
Name: ${userName}
Company: ${companyName}
Job Title: ${userInfo.jobTitle || 'N/A'}
Email: ${userInfo.email || 'N/A'}

EXECUTIVE SUMMARY
-----------------
Final Score: ${results.finalScore}/100
Maturity Stage: ${results.maturityStage}
${results.stageDescription}

DIMENSIONAL ANALYSIS (60% Weight)
----------------------------------
${Object.entries(results.dimensions).map(([name, score]) => 
    `${name}: ${score}/100`).join('\n')}

Average: ${results.dimensionAverage}/100
Weighted Contribution: ${results.weightedDimension.toFixed(1)} points

FUNCTIONAL ANALYSIS (40% Weight)
---------------------------------
${Object.entries(results.functions).map(([name, score]) => 
    `${name}: ${score}/100`).join('\n') || 'All functions marked as N/A'}

Average: ${results.functionAverage}/100
Weighted Contribution: ${results.weightedFunction.toFixed(1)} points

RECOMMENDED SOLUTIONS
---------------------
${functionRecommendations}

NEXT STEPS
----------
1. Focus on improving your lowest-scoring dimensions
2. Leverage Zycus solutions for functional gaps identified above
3. Build a roadmap aligned with your ${results.maturityStage} stage
4. Schedule a consultation for personalized recommendations

For personalized recommendations and solution demos:
Contact: agentic-index@zycus.com
Visit: zycus.com/agentic-index

=====================================
© 2025 Zycus Inc. All Rights Reserved.
            `;
            
            const blob = new Blob([report], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `AI_Procurement_Assessment_Report_${results.finalScore}.txt`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
        
        // Close modal when clicking outside
        document.getElementById('leadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                // Optional: uncomment below to allow closing by clicking outside
                // closeModal();
            }
        });
    </script>
<?php
get_footer(); // This includes the footer.php file
?>
