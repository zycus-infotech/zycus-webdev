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
            <h1>AI Procurement Maturity Assessment</h1>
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
        modules: [
            { name: "Spend Analysis", url: "https://www.zycus.com/solution/spend-analysis?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "iAnalyze", url: "https://www.zycus.com/solution/spend-analysis?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Category Intelligence", url: "https://www.zycus.com/solution/spend-analysis?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Savings Tracking", url: "https://www.zycus.com/solution/spend-management-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
        modules: [
            { name: "eSourcing", url: "https://www.zycus.com/solution/esourcing-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "eAuctions", url: "https://www.zycus.com/solution/strategic-sourcing-suite?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Quick Source", url: "https://www.zycus.com/solution/esourcing-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Autonomous Negotiation Agent (ANA)", url: "https://www.zycus.com/solution/autonomous-negotiation-agents?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
        modules: [
            { name: "iContract CLM", url: "https://www.zycus.com/solution/contract-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Contract Authoring", url: "https://www.zycus.com/solution/contract-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Risk Scoring", url: "https://www.zycus.com/solution/contract-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Obligation Management", url: "https://www.zycus.com/solution/contract-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Merlin Contract Agent", url: "https://www.zycus.com/solution/merlin-for-contracts?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
        modules: [
            { name: "Supplier Information Management", url: "https://www.zycus.com/solution/supplier-information-management-software-new?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Supplier Performance Management", url: "https://www.zycus.com/solution/supplier-performance-management-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Supplier Risk Management", url: "https://www.zycus.com/solution/supplier-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Supplier Network (ZSN)", url: "https://www.zycus.com/solution/supplier-network?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "ESG Management", url: "https://www.zycus.com/solution/agentic-ai-for-sustainable-procurement?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
        modules: [
            { name: "eProcurement", url: "https://www.zycus.com/solution/procure-to-pay/e-procurement-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Guided Buying", url: "https://www.zycus.com/solution/procure-to-pay/guided-buying?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Catalog Management", url: "https://www.zycus.com/solution/procure-to-pay/e-procurement/catalog-management-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "eInvoicing", url: "https://www.zycus.com/solution/e-invoicing?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Merlin AP Agent", url: "https://www.zycus.com/solution/e-invoicing?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
        modules: [
            { name: "Merlin Intake Agent", url: "https://www.zycus.com/solution/intake-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Request Management", url: "https://www.zycus.com/solution/intake-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Workflow Orchestration", url: "https://www.zycus.com/solution/procurement-orchestration?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "Merlin Assist (MS Teams)", url: "https://www.zycus.com/solution/intake-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" },
            { name: "AppXtend", url: "https://appxtend.zycus.com/?utm_source=organic&utm_campaign=AI+Adoption+Assesment" }
        ],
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
// Generate Product Recommendations with Clickable Module Links
function generateProductRecommendations(results) {
    let recommendations = '';
    
    // Check each function score and generate recommendations
    assessmentQuestions.functions.forEach(func => {
        const score = results.functions[func.name];
        
        // Show recommendation if score is less than 50 or undefined (but not N/A)
        if (score !== undefined && score < 50) {
            // Generate clickable module tags
            const moduleTags = func.modules.map(module => {
                if (typeof module === 'object' && module.name && module.url) {
                    return `<a href="${module.url}" class="module-tag" target="_blank" rel="noopener noreferrer">${module.name}</a>`;
                }
                return `<span class="module-tag">${module}</span>`;
            }).join('');
            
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
                        <a href="https://www.zycus.com/solution/intake-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment" class="module-tag" target="_blank">Merlin Intake Agent</a>
                        <a href="https://www.zycus.com/solution/autonomous-negotiation-agents?utm_source=organic&utm_campaign=AI+Adoption+Assesment" class="module-tag" target="_blank">Autonomous Negotiation Agent</a>
                        <a href="https://www.zycus.com/solution/merlin-for-contracts?utm_source=organic&utm_campaign=AI+Adoption+Assesment" class="module-tag" target="_blank">Merlin Contract Agent</a>
                        <a href="https://www.zycus.com/solution/e-invoicing?utm_source=organic&utm_campaign=AI+Adoption+Assesment" class="module-tag" target="_blank">Merlin AP Agent</a>
                        <a href="https://www.zycus.com/solution/source-to-pay?utm_source=organic&utm_campaign=AI+Adoption+Assesment" class="module-tag" target="_blank">GenAI Power Apps</a>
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

        
        // Share on LinkedIn
        function shareLinkedIn() {
            const results = calculateResults();
            const shareText = `I just completed the Zycus AI Procurement Maturity Assessment and achieved a score of ${results.finalScore}/100, placing my organization in the ${results.maturityStage} stage of AI maturity! Take the assessment yourself at zycus.com/agentic-index`;
            const linkedInUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent('https://zycus.com/agentic-index')}&summary=${encodeURIComponent(shareText)}`;
            window.open(linkedInUrl, '_blank');
        }
        

        
        // Close modal when clicking outside
        document.getElementById('leadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                // Optional: uncomment below to allow closing by clicking outside
                // closeModal();
            }
        });
        
// Capture form values in real-time as user types (CRITICAL - MUST KEEP THIS)
jQuery(document).ready(function() {
    console.log("Setting up real-time form capture");
    
    // Monitor form inputs and save to localStorage as user types
    jQuery('#gform_294').on('input change', 'input', function() {
        const formData = {
            firstName: jQuery('#input_294_11').val() || '',
            lastName: jQuery('#input_294_35').val() || '',
            company: jQuery('#input_294_33').val() || '',
            email: jQuery('#input_294_16').val() || '',
            jobTitle: jQuery('#input_294_34').val() || ''
        };
        
        // Save to localStorage immediately as user types
        localStorage.setItem('aiAssessmentUserInfo', JSON.stringify(formData));
        userInfo = formData;
        
        console.log("Form data updated:", formData);
    });
});

// Store user info when Gravity Form is submitted
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 294) {
        console.log("Form confirmed, showing results");
        closeModal();
        showResults();
    }
});

// BACKUP: Capture form values on form submission
jQuery(document).on('submit', '#gform_294', function(e) {
    console.log("Form submitting - final capture");
    
    const formData = {
        firstName: jQuery('#input_294_11').val() || '',
        lastName: jQuery('#input_294_35').val() || '',
        company: jQuery('#input_294_33').val() || '',
        email: jQuery('#input_294_16').val() || '',
        jobTitle: jQuery('#input_294_34').val() || ''
    };
    
    console.log("Final form capture:", formData);
    
    userInfo = formData;
    localStorage.setItem('aiAssessmentUserInfo', JSON.stringify(formData));
});
    </script>
     <script>
// Download Report
function downloadReport() {
    const results = calculateResults();
    
    // Try to get user info from stored data
    let storedUserInfo = userInfo;
    
    // Fallback to localStorage if userInfo is empty
    if (!storedUserInfo || !storedUserInfo.firstName) {
        const savedInfo = localStorage.getItem('aiAssessmentUserInfo');
        if (savedInfo) {
            storedUserInfo = JSON.parse(savedInfo);
        }
    }
    
    // Last resort: try to read from form directly
    if (!storedUserInfo || !storedUserInfo.firstName) {
        storedUserInfo = {
            firstName: jQuery('#input_294_11').val() || '',
            lastName: jQuery('#input_294_35').val() || '',
            company: jQuery('#input_294_33').val() || '',
            email: jQuery('#input_294_16').val() || '',
            jobTitle: jQuery('#input_294_34').val() || ''
        };
    }
    
    const userName = (storedUserInfo && storedUserInfo.firstName && storedUserInfo.lastName) 
        ? (storedUserInfo.firstName + ' ' + storedUserInfo.lastName)
        : (storedUserInfo && storedUserInfo.firstName) 
            ? storedUserInfo.firstName 
            : 'Assessment Participant';
    
    const companyName = (storedUserInfo && storedUserInfo.company) 
        ? storedUserInfo.company 
        : 'Your Organization';
    
    const jobTitle = (storedUserInfo && storedUserInfo.jobTitle) 
        ? storedUserInfo.jobTitle 
        : 'N/A';
    
    const email = (storedUserInfo && storedUserInfo.email) 
        ? storedUserInfo.email 
        : 'N/A';
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    
    // Product recommendations mapping with UTM-tracked links
    const productsMap = {
        'Spend Intelligence': {
            icon: '📊',
            title: 'Zycus Spend Analysis Suite',
            benefit: 'Achieve 100% spend visibility with AI-powered classification and unlock 15-20% savings opportunities.',
            modules: ['Spend Analysis', 'iAnalyze', 'Category Intelligence', 'Savings Tracking'],
            link: 'https://www.zycus.com/solution/spend-analysis?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        },
        'Strategic Sourcing': {
            icon: '🎯',
            title: 'Zycus Strategic Sourcing Suite',
            benefit: 'Automate 70% of sourcing events and reduce cycle times by 50% with AI-powered negotiations.',
            modules: ['eSourcing', 'eAuctions', 'Quick Source', 'ANA'],
            link: 'https://www.zycus.com/solution/esourcing-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        },
        'Contract Management': {
            icon: '📄',
            title: 'Zycus Contract Lifecycle Management',
            benefit: 'Eliminate 90% of manual contract review with AI extraction and reduce legal risk exposure.',
            modules: ['iContract CLM', 'Contract Authoring', 'Risk Scoring', 'Obligation Mgmt', 'Merlin Contract Agent'],
            link: 'https://www.zycus.com/solution/contract-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        },
        'Supplier Management': {
            icon: '🤝',
            title: 'Zycus Supplier Management Suite',
            benefit: 'Predict 95% of supplier risks before impact and improve supplier performance by 40%.',
            modules: ['Supplier Info Mgmt', 'Performance Mgmt', 'Risk Mgmt', 'ZSN', 'ESG Mgmt'],
            link: 'https://www.zycus.com/solution/supplier-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        },
        'Procure-to-Pay': {
            icon: '💳',
            title: 'Zycus Procure-to-Pay Suite',
            benefit: 'Achieve 80%+ touchless invoice processing and reduce P2P cycle time by 60%.',
            modules: ['eProcurement', 'Guided Buying', 'Catalog Mgmt', 'eInvoicing', 'Merlin AP Agent'],
            link: 'https://www.zycus.com/solution/procure-to-pay-software?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        },
        'Intake & Orchestration': {
            icon: '🔄',
            title: 'Zycus Intake & Orchestration Suite',
            benefit: 'Reduce request-to-fulfillment time by 70% with conversational AI and intelligent routing.',
            modules: ['Merlin Intake Agent', 'Request Mgmt', 'Workflow Orchestration', 'Merlin Assist', 'AppXtend'],
            link: 'https://www.zycus.com/solution/intake-management?utm_source=organic&utm_campaign=AI+Adoption+Assesment'
        }
    };
    
    // Build personalized function recommendations for report
    let functionRecommendations = '';
    let lowScoringFunctions = [];
    
    // Collect low-scoring functions
    Object.entries(results.functions).forEach(([name, score]) => {
        if (score !== undefined && score < 50 && productsMap[name]) {
            lowScoringFunctions.push({ name: name, score: score });
        }
    });
    
    // Sort by score (lowest first for priority)
    lowScoringFunctions.sort((a, b) => a.score - b.score);
    
    // Build recommendation cards (max 3)
    lowScoringFunctions.slice(0, 3).forEach(func => {
        const product = productsMap[func.name];
        if (product) {
            functionRecommendations += `
                <div class="recommendation-card">
                    <div class="rec-card-header">
                        <div class="rec-icon">${product.icon}</div>
                        <div class="rec-title-section">
                            <div class="rec-product-title">${product.title}</div>
                            <div class="rec-function-score">${func.name} • Score: ${func.score}/100</div>
                        </div>
                    </div>
                    <div class="rec-benefit">${product.benefit}</div>
                    <div class="rec-modules">
                        ${product.modules.map(m => '<span class="module-tag">' + m + '</span>').join('')}
                    </div>
                    <a href="${product.link}" target="_blank" class="rec-link">Learn More →</a>
                </div>
            `;
        }
    });
    
    if (functionRecommendations === '') {
        functionRecommendations = `
            // <div class="high-scorer-box">
            //     <div class="high-scorer-icon">🏆</div>
            //     <div class="high-scorer-title">Congratulations! You're an AI Leader!</div>
            //     <div class="high-scorer-text">Your organization has achieved exceptional AI maturity across all assessed functions. Consider the Zycus Merlin Agentic Platform to maintain your competitive edge and drive autonomous procurement operations.</div>
            //     <a href="https://www.zycus.com/solution/merlin-ai?utm_source=organic&utm_campaign=AI+Adoption+Assesment" target="_blank" class="rec-link">Explore Merlin Agentic Platform →</a>
            // </div>
        `;
    }
    
    // Build dimension analysis HTML
    let dimensionHTML = '';
    Object.entries(results.dimensions).forEach(([name, score]) => {
        const percentage = score;
        dimensionHTML += `
            <div class="metric-row">
                <div class="metric-label">${name}</div>
                <div class="metric-bar">
                    <div class="metric-fill" style="width: ${percentage}%"></div>
                </div>
                <div class="metric-score">${score}/100</div>
            </div>
        `;
    });
    
    // Build function analysis HTML
    let functionHTML = '';
    if (Object.keys(results.functions).length > 0) {
        Object.entries(results.functions).forEach(([name, score]) => {
            const percentage = score;
            functionHTML += `
                <div class="metric-row">
                    <div class="metric-label">${name}</div>
                    <div class="metric-bar">
                        <div class="metric-fill" style="width: ${percentage}%"></div>
                    </div>
                    <div class="metric-score">${score}/100</div>
                </div>
            `;
        });
    } else {
        functionHTML = '<p class="no-data">All functions marked as N/A</p>';
    }
    
    // Build the HTML
    const htmlParts = [];
    htmlParts.push('<!DOCTYPE html>');
    htmlParts.push('<html lang="en">');
    htmlParts.push('<head>');
    htmlParts.push('<meta charset="UTF-8">');
    htmlParts.push('<meta name="viewport" content="width=device-width, initial-scale=1.0">');
    htmlParts.push('<title>AI Procurement Maturity Assessment Report</title>');
    htmlParts.push('<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">');
    htmlParts.push('<style>');
    htmlParts.push('* { margin: 0; padding: 0; box-sizing: border-box; }');
    htmlParts.push('@page { size: A4; margin: 0; }');
    htmlParts.push('body { background: white; font-family: "Montserrat", sans-serif; font-size: 10px; line-height: 1.5; color: #333; }');
    htmlParts.push('.report-container { width: 210mm; min-height: 297mm; background: linear-gradient(145deg, #fffef8 0%, #f8f6f0 50%, #fffef8 100%); padding: 15mm; position: relative; }');
    htmlParts.push('.border-pattern { position: absolute; top: 8mm; left: 8mm; right: 8mm; bottom: 8mm; border: 2px solid #005293; border-radius: 3px; pointer-events: none; }');
    htmlParts.push('.border-pattern::before { content: ""; position: absolute; top: 4px; left: 4px; right: 4px; bottom: 4px; border: 1px solid #0096A7; border-radius: 2px; }');
    htmlParts.push('.report-content { position: relative; z-index: 1; }');
    htmlParts.push('.logo-section { text-align: center; margin-bottom: 15px; }');
    htmlParts.push('.logo-section img { height: 35px; }');
    htmlParts.push('.report-title { font-size: 18px; font-weight: 700; color: #005293; text-align: center; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 3px; }');
    htmlParts.push('.report-subtitle { font-size: 10px; font-weight: 500; color: #0096A7; text-align: center; letter-spacing: 1px; margin-bottom: 15px; }');
    htmlParts.push('.section { margin-bottom: 15px; page-break-inside: avoid; }');
    htmlParts.push('.section-title { font-size: 12px; font-weight: 700; color: #005293; border-bottom: 2px solid #0096A7; padding-bottom: 3px; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }');
    htmlParts.push('.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px; }');
    htmlParts.push('.info-item { }');
    htmlParts.push('.info-label { font-weight: 600; color: #005293; font-size: 9px; }');
    htmlParts.push('.info-value { color: #555; font-size: 9px; }');
    htmlParts.push('.summary-box { background: linear-gradient(135deg, #005293 0%, #003d6e 100%); color: white; padding: 12px; border-radius: 5px; margin-bottom: 10px; }');
    htmlParts.push('.summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center; }');
    htmlParts.push('.summary-item { }');
    htmlParts.push('.summary-label { font-size: 8px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px; }');
    htmlParts.push('.summary-value { font-size: 16px; font-weight: 700; margin-top: 3px; }');
    htmlParts.push('.stage-description { font-size: 9px; margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.3); font-style: italic; opacity: 0.95; }');
    htmlParts.push('.metric-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }');
    htmlParts.push('.metric-label { width: 140px; font-size: 9px; font-weight: 500; color: #333; }');
    htmlParts.push('.metric-bar { flex: 1; height: 16px; background: #e0e0e0; border-radius: 8px; overflow: hidden; position: relative; }');
    htmlParts.push('.metric-fill { height: 100%; background: linear-gradient(90deg, #0096A7 0%, #005293 100%); transition: width 0.3s ease; }');
    htmlParts.push('.metric-score { width: 50px; text-align: right; font-weight: 600; color: #005293; font-size: 9px; }');
    htmlParts.push('.stats-row { display: flex; justify-content: space-between; margin-top: 8px; padding: 6px 0; border-top: 1px solid #ddd; }');
    htmlParts.push('.stat-item { font-size: 9px; }');
    htmlParts.push('.stat-label { color: #666; }');
    htmlParts.push('.stat-value { font-weight: 600; color: #005293; }');
    // Enhanced recommendation card styles
    htmlParts.push('.recommendation-card { background: #fff; border: 1px solid #e0e0e0; border-left: 4px solid #0096A7; padding: 10px; margin-bottom: 10px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }');
    htmlParts.push('.rec-card-header { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px; }');
    htmlParts.push('.rec-icon { font-size: 20px; line-height: 1; }');
    htmlParts.push('.rec-title-section { flex: 1; }');
    htmlParts.push('.rec-product-title { font-size: 11px; font-weight: 700; color: #005293; margin-bottom: 2px; }');
    htmlParts.push('.rec-function-score { font-size: 9px; color: #0096A7; font-weight: 500; }');
    htmlParts.push('.rec-benefit { font-size: 9px; color: #555; line-height: 1.5; margin-bottom: 8px; }');
    htmlParts.push('.rec-modules { display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 8px; }');
    htmlParts.push('.module-tag { background: #e0f2fe; color: #005293; font-size: 7px; padding: 2px 6px; border-radius: 10px; font-weight: 500; }');
    htmlParts.push('.rec-link { font-size: 9px; color: #0096A7; text-decoration: none; font-weight: 600; display: inline-block; }');
    htmlParts.push('.rec-link:hover { text-decoration: underline; }');
    // High scorer styles
    htmlParts.push('.high-scorer-box { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid #10b981; border-radius: 6px; padding: 15px; text-align: center; }');
    htmlParts.push('.high-scorer-icon { font-size: 28px; margin-bottom: 8px; }');
    htmlParts.push('.high-scorer-title { font-size: 12px; font-weight: 700; color: #059669; margin-bottom: 6px; }');
    htmlParts.push('.high-scorer-text { font-size: 9px; color: #555; line-height: 1.5; margin-bottom: 10px; }');
    htmlParts.push('.no-recommendations, .no-data { font-size: 9px; color: #666; font-style: italic; padding: 8px; text-align: center; background: #f8f9fa; border-radius: 3px; }');
    htmlParts.push('.next-steps { }');
    htmlParts.push('.next-steps ol { margin-left: 18px; }');
    htmlParts.push('.next-steps li { margin-bottom: 5px; font-size: 9px; color: #555; line-height: 1.4; }');
    htmlParts.push('.contact-box { background: #f8f9fa; border: 1px solid #0096A7; padding: 10px; border-radius: 5px; margin-top: 10px; text-align: center; }');
    htmlParts.push('.contact-title { font-weight: 600; color: #005293; font-size: 10px; margin-bottom: 5px; }');
    htmlParts.push('.contact-info { font-size: 9px; color: #555; }');
    htmlParts.push('.contact-info a { color: #0096A7; text-decoration: none; }');
    htmlParts.push('.footer { text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd; font-size: 8px; color: #999; }');
    htmlParts.push('</style>');
    htmlParts.push('</head>');
    htmlParts.push('<body>');
    htmlParts.push('<div class="report-container">');
    htmlParts.push('<div class="border-pattern"></div>');
    htmlParts.push('<div class="report-content">');
    
    // Logo
    htmlParts.push('<div class="logo-section">');
    htmlParts.push('<img src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo.webp" alt="Zycus Logo" />');
    htmlParts.push('</div>');
    
    // Title
    htmlParts.push('<h1 class="report-title">AI Procurement Maturity Assessment Report</h1>');
    htmlParts.push('<div class="report-subtitle">Zycus Research Institute • ' + today + '</div>');
    
    // Participant Information
    htmlParts.push('<div class="section">');
    htmlParts.push('<h2 class="section-title">Participant Information</h2>');
    htmlParts.push('<div class="info-grid">');
    htmlParts.push('<div class="info-item"><span class="info-label">Name:</span> <span class="info-value">' + userName + '</span></div>');
    htmlParts.push('<div class="info-item"><span class="info-label">Company:</span> <span class="info-value">' + companyName + '</span></div>');
    htmlParts.push('<div class="info-item"><span class="info-label">Job Title:</span> <span class="info-value">' + jobTitle + '</span></div>');
    htmlParts.push('<div class="info-item"><span class="info-label">Email:</span> <span class="info-value">' + email + '</span></div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    
    // Executive Summary
    htmlParts.push('<div class="section">');
    htmlParts.push('<h2 class="section-title">Executive Summary</h2>');
    htmlParts.push('<div class="summary-box">');
    htmlParts.push('<div class="summary-grid">');
    htmlParts.push('<div class="summary-item">');
    htmlParts.push('<div class="summary-label">Final Score</div>');
    htmlParts.push('<div class="summary-value">' + results.finalScore + '/100</div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="summary-item">');
    htmlParts.push('<div class="summary-label">Maturity Stage</div>');
    htmlParts.push('<div class="summary-value">' + results.maturityStage + '</div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="summary-item">');
    htmlParts.push('<div class="summary-label">Assessment Date</div>');
    htmlParts.push('<div class="summary-value">' + new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + '</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="stage-description">' + results.stageDescription + '</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    
    // Dimensional Analysis
    htmlParts.push('<div class="section">');
    htmlParts.push('<h2 class="section-title">Dimensional Analysis (60% Weight)</h2>');
    htmlParts.push(dimensionHTML);
    htmlParts.push('<div class="stats-row">');
    htmlParts.push('<div class="stat-item"><span class="stat-label">Average:</span> <span class="stat-value">' + results.dimensionAverage + '/100</span></div>');
    htmlParts.push('<div class="stat-item"><span class="stat-label">Weighted Contribution:</span> <span class="stat-value">' + results.weightedDimension.toFixed(1) + ' points</span></div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    
    // Functional Analysis
    htmlParts.push('<div class="section">');
    htmlParts.push('<h2 class="section-title">Functional Analysis (40% Weight)</h2>');
    htmlParts.push(functionHTML);
    if (Object.keys(results.functions).length > 0) {
        htmlParts.push('<div class="stats-row">');
        htmlParts.push('<div class="stat-item"><span class="stat-label">Average:</span> <span class="stat-value">' + results.functionAverage + '/100</span></div>');
        htmlParts.push('<div class="stat-item"><span class="stat-label">Weighted Contribution:</span> <span class="stat-value">' + results.weightedFunction.toFixed(1) + ' points</span></div>');
        htmlParts.push('</div>');
    }
    htmlParts.push('</div>');
    
    // Recommended Solutions
    // htmlParts.push('<div class="section">');
    // htmlParts.push('<h2 class="section-title">Recommended Solutions</h2>');
    // htmlParts.push(functionRecommendations);
    // htmlParts.push('</div>');
    
    // Next Steps
    htmlParts.push('<div class="section next-steps">');
    htmlParts.push('<h2 class="section-title">Next Steps</h2>');
    htmlParts.push('<ol>');
    htmlParts.push('<li>Focus on improving your lowest-scoring dimensions</li>');
    htmlParts.push('<li>Leverage Zycus solutions for functional gaps identified above</li>');
    htmlParts.push('<li>Build a roadmap aligned with your ' + results.maturityStage + ' stage</li>');
    htmlParts.push('<li>Schedule a consultation for personalized recommendations</li>');
    htmlParts.push('</ol>');
    htmlParts.push('<div class="contact-box">');
    htmlParts.push('<div class="contact-title">For Personalized Recommendations & Solution Demos</div>');
    htmlParts.push('<div class="contact-info">');
    htmlParts.push('Contact: <a href="mailto:agentic-index@zycus.com">agentic-index@zycus.com</a><br>');
    htmlParts.push('Visit: <a href="https://zycus.com/agentic-index">zycus.com/agentic-index</a>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    
    // Footer
    htmlParts.push('<div class="footer">© 2025 Zycus Inc. All Rights Reserved.</div>');
    
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    
    htmlParts.push('<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></' + 'script>');
    htmlParts.push('<script>');
    htmlParts.push('window.onload = function() {');
    htmlParts.push('  setTimeout(function() {');
    htmlParts.push('    var element = document.querySelector(".report-container");');
    htmlParts.push('    var opt = {');
    htmlParts.push('      margin: 0,');
    htmlParts.push('      filename: "Zycus_AI_Assessment_Report_' + userName.replace(/\s+/g, '_') + '.pdf",');
    htmlParts.push('      image: { type: "jpeg", quality: 0.95 },');
    htmlParts.push('      html2canvas: { scale: 2, useCORS: true, logging: false, letterRendering: true },');
    htmlParts.push('      jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }');
    htmlParts.push('    };');
    htmlParts.push('    html2pdf().set(opt).from(element).save().then(function() {');
    htmlParts.push('      if (window.parent !== window) {');
    htmlParts.push('        window.parent.postMessage("pdf-complete", "*");');
    htmlParts.push('      }');
    htmlParts.push('    }).catch(function(error) {');
    htmlParts.push('      console.error("PDF generation error:", error);');
    htmlParts.push('    });');
    htmlParts.push('  }, 1500);');
    htmlParts.push('};');
    htmlParts.push('</' + 'script>');
    htmlParts.push('</body>');
    htmlParts.push('</html>');
    
    const reportHTML = htmlParts.join('');
    
    // Create a temporary iframe for silent PDF generation
    const iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.top = '-9999px';
    iframe.style.left = '-9999px';
    iframe.style.width = '210mm';
    iframe.style.height = '297mm';
    document.body.appendChild(iframe);
    
    const iframeDoc = iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write(reportHTML);
    iframeDoc.close();
    
    // Listen for PDF completion and cleanup
    window.addEventListener('message', function(event) {
        if (event.data === 'pdf-complete') {
            setTimeout(function() {
                document.body.removeChild(iframe);
            }, 2000);
        }
    });
}
    </script>
<script>
    // Updated downloadCertificate function with premium styling - Single Page Optimized
function downloadCertificate() {
    console.log("=== DOWNLOAD CERTIFICATE CALLED ===");
    
    const results = calculateResults();
    console.log("Results:", results);
    
    // Try to get user info from stored data
    let storedUserInfo = userInfo;
    console.log("userInfo variable:", storedUserInfo);
    
    // Fallback to localStorage if userInfo is empty
    if (!storedUserInfo || !storedUserInfo.firstName) {
        console.log("userInfo empty, checking localStorage...");
        const savedInfo = localStorage.getItem('aiAssessmentUserInfo');
        console.log("localStorage content:", savedInfo);
        if (savedInfo) {
            storedUserInfo = JSON.parse(savedInfo);
            console.log("Parsed from localStorage:", storedUserInfo);
        }
    }
    
    // Last resort: try to read from form directly
    if (!storedUserInfo || !storedUserInfo.firstName) {
        console.log("Still no user info, trying to read from form directly...");
        storedUserInfo = {
            firstName: jQuery('#input_294_11').val() || '',
            lastName: jQuery('#input_294_35').val() || '',
            company: jQuery('#input_294_33').val() || '',
            email: jQuery('#input_294_16').val() || '',
            jobTitle: jQuery('#input_294_34').val() || ''
        };
        console.log("Read from form:", storedUserInfo);
    }
    
    // Construct names with fallbacks
    const userName = (storedUserInfo && storedUserInfo.firstName && storedUserInfo.lastName) 
        ? (storedUserInfo.firstName + ' ' + storedUserInfo.lastName)
        : (storedUserInfo && storedUserInfo.firstName) 
            ? storedUserInfo.firstName 
            : 'Assessment Participant';
    
    const companyName = (storedUserInfo && storedUserInfo.company) 
        ? storedUserInfo.company 
        : 'Your Organization';
    
    console.log("=== FINAL VALUES ===");
    console.log("User Name:", userName);
    console.log("Company Name:", companyName);
    console.log("===================");
    
    const today = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    const certificateId = 'ZRI-AI-' + Math.random().toString(36).substr(2, 8).toUpperCase();
    
    // Get stage description
    function getStageDesc(stage) {
        const descriptions = {
            'EXPLORING': 'Initial investigation phase with limited AI understanding',
            'PILOTING': 'Active trials with defined use cases showing early results',
            'SCALING': 'Multi-function deployment with consistent value delivery',
            'OPTIMIZING': 'Autonomous operations with market leadership position',
            'Foundational': 'Building basic AI capabilities and infrastructure',
            'Emerging': 'Developing initial AI use cases and pilot programs',
            'Scaling': 'Expanding AI deployment across multiple procurement functions',
            'Advanced': 'Optimizing AI-driven procurement with enterprise-wide integration',
            'Leading': 'Pioneering AI innovation with autonomous procurement systems'
        };
        return descriptions[stage] || 'AI procurement maturity assessment completed';
    }
    
    // Build the HTML with premium styling matching the reference
    const htmlParts = [];
    htmlParts.push('<!DOCTYPE html>');
    htmlParts.push('<html lang="en">');
    htmlParts.push('<head>');
    htmlParts.push('<meta charset="UTF-8">');
    htmlParts.push('<meta name="viewport" content="width=device-width, initial-scale=1.0">');
    htmlParts.push('<title>Zycus AI Readiness Certificate</title>');
    htmlParts.push('<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">');
    htmlParts.push('<style>');
    htmlParts.push('* { margin: 0; padding: 0; box-sizing: border-box; }');
    htmlParts.push('@page { size: A4 landscape; margin: 0; }');
    htmlParts.push('@media print { body { margin: 0; padding: 0; } .certificate-container { page-break-inside: avoid; } }');
    htmlParts.push('body { background: white; margin: 0; padding: 0; font-family: "Montserrat", sans-serif; width: 297mm; height: 210mm; overflow: hidden; }');
    htmlParts.push('.certificate-container { width: 297mm; height: 210mm; position: relative; background: linear-gradient(145deg, #fffef8 0%, #f8f6f0 50%, #fffef8 100%); box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1), inset 0 0 100px rgba(255, 255, 255, 0.1); overflow: hidden; }');
    htmlParts.push('.border-pattern { position: absolute; top: 12px; left: 12px; right: 12px; bottom: 12px; border: 3px solid #005293; border-radius: 4px; pointer-events: none; }');
    htmlParts.push('.border-pattern::before { content: ""; position: absolute; top: 6px; left: 6px; right: 6px; bottom: 6px; border: 1px solid #0096A7; border-radius: 2px; }');
    htmlParts.push('.corner { position: absolute; width: 80px; height: 80px; pointer-events: none; }');
    htmlParts.push('.corner svg { width: 100%; height: 100%; }');
    htmlParts.push('.corner-tl { top: 20px; left: 20px; }');
    htmlParts.push('.corner-tr { top: 20px; right: 20px; transform: scaleX(-1); }');
    htmlParts.push('.corner-bl { bottom: 20px; left: 20px; transform: scaleY(-1); }');
    htmlParts.push('.corner-br { bottom: 20px; right: 20px; transform: scale(-1, -1); }');
    htmlParts.push('.certificate-content { position: relative; z-index: 1; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: space-between; padding: 38px 60px 30px; }');
    htmlParts.push('.institute-name { font-family: "Montserrat", sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 4px; color: #005293; text-transform: uppercase; margin-bottom: 3px; }');
    htmlParts.push('.institute-divider { width: 160px; height: 2px; background: linear-gradient(90deg, transparent, #0096A7, transparent); margin-bottom: 10px; }');
    htmlParts.push('.certificate-title { font-family: "Playfair Display", serif; font-size: 44px; font-weight: 700; color: #005293; letter-spacing: 6px; text-transform: uppercase; margin-bottom: 3px; text-shadow: 2px 2px 4px rgba(0, 82, 147, 0.1); }');
    htmlParts.push('.certificate-subtitle { font-family: "Montserrat", sans-serif; font-size: 12px; font-weight: 500; letter-spacing: 3px; color: #0096A7; text-transform: uppercase; margin-bottom: 12px; }');
    htmlParts.push('.certify-text { font-family: "Montserrat", sans-serif; font-size: 10px; font-weight: 400; color: #666; letter-spacing: 1.5px; margin-bottom: 6px; }');
    htmlParts.push('.recipient-name { font-family: "Great Vibes", cursive; font-size: 40px; color: #005293; margin-bottom: 3px; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); }');
    htmlParts.push('.company-name { font-family: "Montserrat", sans-serif; font-size: 12px; font-weight: 500; color: #555; letter-spacing: 1.5px; margin-bottom: 8px; }');
    htmlParts.push('.achievement-text { font-family: "Montserrat", sans-serif; font-size: 9.5px; font-weight: 400; color: #666; text-align: center; max-width: 450px; line-height: 1.4; margin-bottom: 10px; }');
    htmlParts.push('.score-section { display: flex; align-items: center; gap: 20px; margin-bottom: 8px; }');
    htmlParts.push('.score-badge { position: relative; width: 100px; height: 100px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(145deg, #005293 0%, #003d6e 100%); border-radius: 50%; box-shadow: 0 10px 30px rgba(0, 82, 147, 0.4), inset 0 2px 10px rgba(255, 255, 255, 0.2); }');
    htmlParts.push('.score-badge::before { content: ""; position: absolute; top: 4px; left: 4px; right: 4px; bottom: 4px; border: 2px solid rgba(255, 255, 255, 0.3); border-radius: 50%; }');
    htmlParts.push('.score-number { font-family: "Playfair Display", serif; font-size: 32px; font-weight: 700; color: #fff; line-height: 1; }');
    htmlParts.push('.score-total { font-family: "Montserrat", sans-serif; font-size: 10px; font-weight: 400; color: rgba(255, 255, 255, 0.8); margin-top: 2px; }');
    htmlParts.push('.score-label { font-family: "Montserrat", sans-serif; font-size: 7px; font-weight: 600; letter-spacing: 1.5px; color: rgba(255, 255, 255, 0.7); text-transform: uppercase; margin-top: 3px; }');
    htmlParts.push('.stage-info { text-align: center; }');
    htmlParts.push('.stage-name { font-family: "Montserrat", sans-serif; font-size: 18px; font-weight: 700; color: #0096A7; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 3px; }');
    htmlParts.push('.stage-description { font-family: "Montserrat", sans-serif; font-size: 9.5px; font-weight: 400; color: #777; font-style: italic; max-width: 240px; line-height: 1.3; }');
    htmlParts.push('.decorative-line { width: 100%; max-width: 520px; height: 1px; background: linear-gradient(90deg, transparent, #0096A7 20%, #0096A7 80%, transparent); margin: 10px 0; position: relative; }');
    htmlParts.push('.decorative-line::before { content: "✦"; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); background: #fffef8; padding: 0 10px; color: #0096A7; font-size: 11px; }');
    htmlParts.push('.footer-section { width: 100%; display: flex; justify-content: center; align-items: flex-end; gap: 90px; padding: 0 20px; }');
    htmlParts.push('.footer-left, .footer-right { text-align: center; }');
    htmlParts.push('.footer-label { font-family: "Montserrat", sans-serif; font-size: 7.5px; font-weight: 600; color: #999; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 2px; }');
    htmlParts.push('.footer-value { font-family: "Montserrat", sans-serif; font-size: 9.5px; font-weight: 500; color: #555; }');
    htmlParts.push('.footer-link { color: #005293; text-decoration: none; }');
    htmlParts.push('.watermark { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-family: "Playfair Display", serif; font-size: 160px; font-weight: 700; color: rgba(0, 82, 147, 0.03); pointer-events: none; white-space: nowrap; letter-spacing: 16px; }');
    htmlParts.push('.ribbon { position: absolute; top: 25px; right: -35px; background: linear-gradient(135deg, #0096A7 0%, #007a8a 100%); color: white; padding: 6px 36px; font-family: "Montserrat", sans-serif; font-size: 8.5px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; transform: rotate(45deg); box-shadow: 0 3px 10px rgba(0, 150, 167, 0.3); }');
    htmlParts.push('.gold-accent { background: linear-gradient(135deg, #d4af37 0%, #f4d03f 50%, #d4af37 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }');
    htmlParts.push('</style>');
    htmlParts.push('</head>');
    htmlParts.push('<body>');
    htmlParts.push('<div class="certificate-container">');
    htmlParts.push('<div class="watermark">ZRI</div>');
    htmlParts.push('<div class="border-pattern"></div>');
    
    // Corner decorations with SVG
    const cornerSVG = '<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0 L80 0 L80 10 L10 10 L10 80 L0 80 Z" fill="#005293" opacity="0.1"/><path d="M5 5 L40 5 L40 8 L8 8 L8 40 L5 40 Z" fill="#005293"/><circle cx="20" cy="20" r="3" fill="#0096A7"/><path d="M15 25 Q20 20 25 25" stroke="#0096A7" stroke-width="1" fill="none"/><path d="M25 15 Q20 20 25 25" stroke="#0096A7" stroke-width="1" fill="none"/></svg>';
    
    // htmlParts.push('<div class="corner corner-tl">' + cornerSVG + '</div>');
    // htmlParts.push('<div class="corner corner-tr">' + cornerSVG + '</div>');
    // htmlParts.push('<div class="corner corner-bl">' + cornerSVG + '</div>');
    // htmlParts.push('<div class="corner corner-br">' + cornerSVG + '</div>');
    
    htmlParts.push('<div class="ribbon">Verified</div>');
    htmlParts.push('<div class="certificate-content">');
    htmlParts.push('<div>');
    htmlParts.push('<div class="institute-name">Zycus Research Institute</div>');
    htmlParts.push('<div class="institute-divider"></div>');
    htmlParts.push('</div>');
    htmlParts.push('<div style="text-align: center;">');
    htmlParts.push('<h1 class="certificate-title">Certificate</h1>');
    htmlParts.push('<div class="certificate-subtitle">of AI Procurement Readiness</div>');
    htmlParts.push('<p class="certify-text">This is to certify that</p>');
    htmlParts.push('<h2 class="recipient-name">' + userName + '</h2>');
    htmlParts.push('<p class="company-name">' + companyName + '</p>');
    htmlParts.push('<p class="achievement-text">has successfully completed the AI Procurement Brain Assessment and demonstrated exceptional competency in organizational AI readiness</p>');
    htmlParts.push('<div class="score-section">');
    htmlParts.push('<div class="score-badge">');
    htmlParts.push('<span class="score-number">' + results.finalScore + '</span>');
    htmlParts.push('<span class="score-total">out of 100</span>');
    htmlParts.push('<span class="score-label">Points</span>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="stage-info">');
    htmlParts.push('<div class="stage-name">' + results.maturityStage + '</div>');
    htmlParts.push('<p class="stage-description">' + getStageDesc(results.maturityStage) + '</p>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="decorative-line"></div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="footer-section">');
    htmlParts.push('<div class="footer-left">');
    htmlParts.push('<div class="footer-label">Date Issued</div>');
    htmlParts.push('<div class="footer-value">' + today + '</div>');
    htmlParts.push('<div class="footer-label" style="margin-top: 5px;">Valid For</div>');
    htmlParts.push('<div class="footer-value">12 Months</div>');
    htmlParts.push('</div>');
    htmlParts.push('<div class="footer-right">');
    htmlParts.push('<div class="footer-label">Verification</div>');
    htmlParts.push('<div class="footer-value"><a href="#" class="footer-link">zycus.com/ai-index</a></div>');
    htmlParts.push('<div class="footer-label" style="margin-top: 5px;">Assessment</div>');
    htmlParts.push('<div class="footer-value">AI Procurement Brain</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('</div>');
    htmlParts.push('<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></' + 'script>');
    htmlParts.push('<script>');
    htmlParts.push('window.onload = function() {');
    htmlParts.push('  setTimeout(function() {');
    htmlParts.push('    var element = document.querySelector(".certificate-container");');
    htmlParts.push('    var opt = {');
    htmlParts.push('      margin: 0,');
    htmlParts.push('      filename: "Zycus_AI_Readiness_Certificate_' + userName.replace(/\s+/g, '_') + '.pdf",');
    htmlParts.push('      image: { type: "jpeg", quality: 0.98 },');
    htmlParts.push('      html2canvas: { scale: 2, useCORS: true, logging: false, letterRendering: true },');
    htmlParts.push('      jsPDF: { unit: "mm", format: "a4", orientation: "landscape" }');
    htmlParts.push('    };');
    htmlParts.push('    html2pdf().set(opt).from(element).save().then(function() {');
    htmlParts.push('      if (window.parent !== window) {');
    htmlParts.push('        window.parent.postMessage("pdf-complete", "*");');
    htmlParts.push('      }');
    htmlParts.push('    }).catch(function(error) {');
    htmlParts.push('      console.error("PDF generation error:", error);');
    htmlParts.push('    });');
    htmlParts.push('  }, 1000);');
    htmlParts.push('};');
    htmlParts.push('</' + 'script>');
    htmlParts.push('</body>');
    htmlParts.push('</html>');
    
    const certificateHTML = htmlParts.join('');
    
    // Create a temporary iframe for silent PDF generation
    const iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.top = '-9999px';
    iframe.style.left = '-9999px';
    iframe.style.width = '297mm';
    iframe.style.height = '210mm';
    document.body.appendChild(iframe);
    
    const iframeDoc = iframe.contentWindow.document;
    iframeDoc.open();
    iframeDoc.write(certificateHTML);
    iframeDoc.close();
    
    // Listen for PDF completion and cleanup
    window.addEventListener('message', function(event) {
        if (event.data === 'pdf-complete') {
            setTimeout(function() {
                document.body.removeChild(iframe);
            }, 2000);
        }
    });
}
</script>
<?php
get_footer(); // This includes the footer.php file
?>
