<?php
/*
Template Name: CDMO Procurement Assesment
Description: Custom page template for CDMO Procurement Assesment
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
            font-family: 'Montserrat', sans-serif;
            color: #002d72;
            line-height: 1.6;
            background: #ffffff;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Raleway', sans-serif;
            font-weight: 600;
            color: #002d72;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 45, 114, 0.05) 0%, rgba(26, 77, 143, 0.05) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
/* Update the button styles section */
.btn-primary {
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
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

.btn-outline {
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
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-outline:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

.btn-nav {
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
    transition: all 0.3s ease;
}

.btn-nav:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

.btn-nav:disabled {
    background-color: #e5e7eb !important;
    color: #9ca3af !important;
    border-color: #e5e7eb !important;
    cursor: not-allowed;
    opacity: 0.6;
}
        .hero-section::before {
            content: '';
            position: absolute;
            top: 10%;
            right: 5%;
            width: 150px;
            height: 150px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cpath d='M50 10 L90 50 L50 90 L10 50 Z M50 30 L70 50 L50 70 L30 50 Z' fill='none' stroke='%2300B5AD' stroke-width='1' opacity='0.1'/%3E%3Ccircle cx='50' cy='50' r='5' fill='%2300B5AD' opacity='0.1'/%3E%3C/svg%3E");
            background-size: contain;
            opacity: 0.1;
            pointer-events: none;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 15%;
            left: 5%;
            width: 120px;
            height: 120px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cpath d='M30 50 Q30 30 50 30 T70 50 T50 70 T30 50' fill='none' stroke='%23002d72' stroke-width='1.5' opacity='0.08'/%3E%3Ccircle cx='50' cy='20' r='4' fill='%23002d72' opacity='0.08'/%3E%3Ccircle cx='80' cy='50' r='4' fill='%23002d72' opacity='0.08'/%3E%3Ccircle cx='50' cy='80' r='4' fill='%23002d72' opacity='0.08'/%3E%3Ccircle cx='20' cy='50' r='4' fill='%23002d72' opacity='0.08'/%3E%3C/svg%3E");
            background-size: contain;
            opacity: 0.08;
            pointer-events: none;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 55% 45%;
            gap: 40px;
            align-items: center;
        }

        .hero-left h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #002d72;
        }

        .hero-left p {
            font-size: 18px;
            color: #002d72;
            margin-bottom: 30px;
        }

        .benefits-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .benefits-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 16px;
            color: #002d72;
        }

        .benefits-list li i {
            color: #00B5AD;
            margin-right: 12px;
            font-size: 20px;
        }

        .trust-element {
            font-size: 14px;
            color: #6B7280;
            margin-bottom: 20px;
        }

        .btn-primary {
            background: #002d72;
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #001a3d;
        }

        .btn-outline {
            background: transparent;
            color: #002d72;
            padding: 14px 28px;
            border: 2px solid #002d72;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            background: #002d72;
            color: white;
        }

        /* Assessment Form */
        .assessment-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 45, 114, 0.1);
            position: relative;
        }

        .assessment-card h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #002d72;
        }

        .assessment-subtitle {
            font-size: 14px;
            color: #6B7280;
            margin-bottom: 20px;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #00B5AD;
            transition: width 0.3s ease;
        }

        .question-container {
            min-height: 300px;
        }

        .question {
            display: none;
        }

        .question.active {
            display: block;
        }

        .question-badge {
            display: inline-block;
            background: #00B5AD;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .dimension-label {
            font-size: 12px;
            color: #6B7280;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .question-text {
            font-size: 16px;
            font-weight: 500;
            color: #002d72;
            margin-bottom: 20px;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .option {
            display: flex;
            align-items: flex-start;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .option:hover {
            border-color: #002d72;
            background: #f8f9fa;
        }

        .option input[type="radio"] {
            margin-right: 12px;
            margin-top: 4px;
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #00B5AD;
        }

        .option label {
            cursor: pointer;
            font-size: 14px;
            color: #002d72;
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-nav {
            background: #002d72;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-nav:hover {
            background: #001a3d;
        }

        .btn-nav:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .time-indicator {
            text-align: center;
            font-size: 12px;
            color: #6B7280;
            margin-top: 10px;
        }

        /* Section Styling */
        .section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 36px;
            text-align: center;
            margin-bottom: 20px;
            color: #002d72;
        }

        .section-divider {
            width: 60px;
            height: 3px;
            background: #002d72;
            margin: 0 auto 60px;
        }

        /* Value Section */
        .value-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .value-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .value-card:hover {
            box-shadow: 0 4px 12px rgba(0, 45, 114, 0.1);
            border-color: #002d72;
        }

        .value-icon {
            font-size: 32px;
            color: #00B5AD;
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .value-card p {
            font-size: 14px;
            color: #6B7280;
            margin-bottom: 15px;
        }

        .value-list {
            list-style: none;
            margin-bottom: 20px;
        }

        .value-list li {
            font-size: 14px;
            color: #002d72;
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
        }

        .value-list li::before {
            content: '✓';
            color: #00B5AD;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .metric-boxes {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 15px;
        }

        .metric-box {
            background: #f8f9fa;
            border-left: 3px solid #00B5AD;
            padding: 10px 15px;
            border-radius: 4px;
        }

        .metric-box strong {
            display: block;
            font-size: 18px;
            color: #002d72;
            margin-bottom: 4px;
        }

        .metric-box span {
            font-size: 12px;
            color: #6B7280;
        }

        /* Proof Section */
        .proof-section {
            padding: 60px 0;
        }

        .case-study-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0, 45, 114, 0.05);
        }

        .case-study-title {
            font-size: 20px;
            font-weight: 600;
            color: #002d72;
            margin-bottom: 30px;
        }

        .case-study-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .case-study-section h4 {
            font-size: 18px;
            font-weight: 600;
            color: #002d72;
            margin-bottom: 15px;
        }

        .case-study-section ul {
            list-style: none;
        }

        .case-study-section ul li {
            font-size: 14px;
            color: #002d72;
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }

        .case-study-section ul li::before {
            content: '•';
            color: #002d72;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        .results-metrics {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .result-metric {
            background: #f8f9fa;
            border-left: 3px solid #00B5AD;
            padding: 15px;
            border-radius: 6px;
        }

        .result-metric strong {
            display: block;
            font-size: 24px;
            color: #002d72;
            margin-bottom: 5px;
        }

        .result-metric span {
            font-size: 13px;
            color: #6B7280;
        }

        /* Timeline Section */
        .timeline-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 60px;
            position: relative;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 16.6%;
            right: 16.6%;
            height: 2px;
            background: #002d72;
        }

        .timeline-phase {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .timeline-dot {
            width: 12px;
            height: 12px;
            background: #00B5AD;
            border-radius: 50%;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
        }

        .timeline-icon {
            font-size: 32px;
            color: #002d72;
            margin-bottom: 15px;
        }

        .timeline-phase h4 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .timeline-phase ul {
            list-style: none;
            text-align: left;
            display: inline-block;
        }

        .timeline-phase ul li {
            font-size: 13px;
            color: #002d72;
            margin-bottom: 8px;
            padding-left: 18px;
            position: relative;
        }

        .timeline-phase ul li::before {
            content: '→';
            color: #00B5AD;
            position: absolute;
            left: 0;
        }

        .timeline-milestone {
            font-size: 12px;
            color: #00B5AD;
            font-weight: 600;
            margin-top: 10px;
        }

        .friction-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .friction-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .friction-card h5 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .friction-card p {
            font-size: 13px;
            color: #6B7280;
        }

        /* Merlin AI Agents Banner */
        .merlin-section {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .merlin-title {
            font-size: 28px;
            text-align: center;
            margin-bottom: 10px;
            color: #002d72;
        }

        .merlin-subtitle {
            font-size: 16px;
            text-align: center;
            color: #6B7280;
            margin-bottom: 40px;
        }

        .merlin-agents {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .agent-card {
            border-radius: 8px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .agent-card.active {
            background: #002d72;
            color: white;
        }

        .agent-card.inactive {
            background: #e8edf2;
            color: #002d72;
        }

        .agent-icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .agent-card.active .agent-icon {
            color: white;
        }

        .agent-card.inactive .agent-icon {
            color: #6B7280;
        }

        .agent-card h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .agent-card.active h4 {
            color: white;
        }

        .agent-card.inactive h4 {
            color: #002d72;
        }

        .agent-card p {
            font-size: 14px;
        }

        .agent-card.active p {
            color: #e5e7eb;
        }

        .agent-card.inactive p {
            color: #6B7280;
        }

        .merlin-cta {
            text-align: center;
        }

        .merlin-cta a {
            color: #002d72;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            border-bottom: 2px solid #002d72;
            padding-bottom: 2px;
            transition: all 0.3s ease;
        }

        .merlin-cta a:hover {
            color: #00B5AD;
            border-color: #00B5AD;
        }

        /* CTA Section */
        .cta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 60px;
        }

        .cta-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
        }

        .cta-icon {
            font-size: 32px;
            color: #00B5AD;
            margin-bottom: 20px;
        }

        .cta-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .cta-card ul {
            list-style: none;
            text-align: left;
            margin-bottom: 20px;
        }

        .cta-card ul li {
            font-size: 14px;
            color: #002d72;
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }

        .cta-card ul li::before {
            content: '✓';
            color: #00B5AD;
            position: absolute;
            left: 0;
            font-weight: bold;
        }

        /* FAQ Section */
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 20px;
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            color: #002d72;
        }

        .faq-question i {
            color: #00B5AD;
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 0 20px 0;
            font-size: 14px;
            color: #6B7280;
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
        }

        /* Footer */
        .footer {
            background: #002d72;
            color: white;
            padding: 60px 0 20px;
            border-top: 3px solid #00B5AD;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer h4 {
            color: white;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .footer ul {
            list-style: none;
        }

        .footer ul li {
            margin-bottom: 10px;
        }

        .footer ul li a {
            color: #e5e7eb;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .footer ul li a:hover {
            color: #00B5AD;
        }

        .footer-contact {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
            color: #e5e7eb;
        }

        .footer-contact i {
            color: #00B5AD;
            margin-right: 10px;
            font-size: 16px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            color: #e5e7eb;
            font-size: 20px;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #00B5AD;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #e5e7eb;
        }

        .footer-bottom a {
            color: #e5e7eb;
            text-decoration: none;
            margin: 0 10px;
        }

        .footer-bottom a:hover {
            color: #00B5AD;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            opacity: 0;
            pointer-events: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background: #fff;
            border-radius: 12px;
            max-width: 480px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: modalSlideUp 0.3s ease-out;
        }

        @keyframes modalSlideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            background: linear-gradient(135deg, #003da5, #0095c8);
            color: #fff;
            padding: 30px;
            border-radius: 12px 12px 0 0;
            position: relative;
        }

        .modal-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #fff !important;
            margin: 0 0 8px;
        }

        .modal-header p {
            font-size: 14px;
            margin: 0;
            opacity: 0.95;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 0;
            color: #fff;
            font-size: 24px;
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            line-height: 1;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .modal-body {
            padding: 30px;
        }

        .modal-footer {
            font-size: 12px;
            color: #6B7280;
            text-align: center;
            margin-top: 16px;
            line-height: 1.6;
        }

        .modal-footer a {
            color: #003DA5;
            text-decoration: underline;
        }

        /* Results Modal - Simplified */
        .results-modal {
            display: none;
            opacity: 0;
            pointer-events: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .results-modal.active {
            display: flex;
            opacity: 1;
            pointer-events: auto;
        }

        .results-modal-content {
            background: #fff;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: modalSlideUp 0.3s ease-out;
            position: relative;
        }

        .results-modal-header {
            background: linear-gradient(135deg, #003da5, #0095c8);
            color: #fff;
            padding: 30px;
            border-radius: 12px 12px 0 0;
            text-align: center;
            position: relative;
        }

        .results-modal-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #fff !important;
            margin: 0;
        }

        .results-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 0;
            color: #fff;
            font-size: 24px;
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            line-height: 1;
        }

        .results-modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }

        .results-modal-body {
            padding: 40px;
            text-align: center;
        }

        .score-display {
            margin-bottom: 30px;
        }

        .score-number {
            font-size: 72px;
            font-weight: 700;
            color: #002d72;
            line-height: 1;
            margin-bottom: 10px;
        }

        .maturity-level {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            padding: 8px 20px;
            border-radius: 6px;
            display: inline-block;
        }

        .maturity-level.early {
            background: #fef2f2;
            color: #dc2626;
        }

        .maturity-level.developing {
            background: #fffbeb;
            color: #d97706;
        }

        .maturity-level.mature {
            background: #f0fdf4;
            color: #16a34a;
        }

        .maturity-level.leading {
            background: #f0f9ff;
            color: #0369a1;
        }

        .results-message {
            font-size: 16px;
            color: #6B7280;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .results-cta {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .results-cta .btn-primary {
            flex: 1;
            min-width: 180px;
        }

        .ginput_container input[type="text"],
        .ginput_container input[type="email"],
        .ginput_container input[type="tel"] {
            width: 100%;
            border: 2px solid #e1e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: all .2s;
            background: #fff;
        }

        .ginput_container input[type="text"]:focus,
        .ginput_container input[type="email"]:focus,
        .ginput_container input[type="tel"]:focus {
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        /* Responsive */
       /* Responsive - Update the existing section */
@media (max-width: 768px) {
    .hero-content {
        grid-template-columns: 1fr;
    }

    .hero-left h1 {
        font-size: 32px;
    }

    /* Mobile button styles */
    .btn-primary,
    .btn-outline,
    .btn-nav {
        padding: 10px 15px !important;
        font-size: 15px !important;
    }

    .value-grid,
    .friction-grid,
    .cta-grid,
    .merlin-agents {
        grid-template-columns: 1fr;
    }

    .case-study-grid {
        grid-template-columns: 1fr;
    }

    .timeline-container {
        flex-direction: column;
    }

    .timeline-container::before {
        display: none;
    }

    .results-metrics {
        grid-template-columns: 1fr;
    }

    .footer-grid {
        grid-template-columns: 1fr;
    }

    .results-modal-body {
        padding: 30px 20px;
    }

    .results-cta {
        flex-direction: column;
    }

    .results-cta .btn-primary {
        width: 100%;
    }
}
    </style>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-left">
                    <h1>Transform CDMO Procurement with AI-Powered Intelligence</h1>
                    <p>Reduce costs by 25% and accelerate sourcing cycles by 60% with Zycus Agentic AI</p>
                    
                    <ul class="benefits-list">
                        <li><i class="fas fa-chart-line"></i> 25% Average Cost Reduction</li>
                        <li><i class="fas fa-clock"></i> 60% Faster Sourcing Cycles</li>
                        <li><i class="fas fa-check-circle"></i> 99% Spend Classification Accuracy</li>
                    </ul>
                    
                    <p class="trust-element" style="margin-bottom:15px !important;">Trusted by 500+ Mid-Market Pharma &amp; Biotech Companies</p>
                    
                    <button class="btn-primary" onclick="scrollToAssessment()">Get Your Free Assessment</button>
                    <button class="btn-outline" style="margin-left: 15px;" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Download Playbook</button>
                </div>

                <div class="hero-right">
                    <div class="assessment-card" id="assessmentCard">
                        <h3>CDMO Procurement Maturity Assessment</h3>
                        <p class="assessment-subtitle">Complete in 5 minutes - Get instant insights</p>
                        
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressBar" style="width: 10%;"></div>
                        </div>
                        
                        <div class="question-container" id="questionContainer">
                            <!-- Question 1 -->
                            <div class="question active" data-question="1">
                                <span class="question-badge">Q1</span>
                                <p class="dimension-label">Strategic Selection</p>
                                <p class="question-text">How do you currently identify and shortlist CDMO partners?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q1" id="q1a" value="10">
                                        <label for="q1a">Ad-hoc, relationship-based approach</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q1" id="q1b" value="25">
                                        <label for="q1b">Basic RFI process with limited criteria</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q1" id="q1c" value="40">
                                        <label for="q1c">Structured RFP with defined evaluation matrix</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q1" id="q1d" value="50">
                                        <label for="q1d">Comprehensive multi-phase selection with weighted scoring, site visits, and cross-functional evaluation</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 2 -->
                            <div class="question" data-question="2">
                                <span class="question-badge">Q2</span>
                                <p class="dimension-label">Strategic Selection</p>
                                <p class="question-text">What is your typical CDMO selection timeline?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q2" id="q2a" value="10">
                                        <label for="q2a">&gt;24 months</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q2" id="q2b" value="25">
                                        <label for="q2b">18-24 months</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q2" id="q2c" value="40">
                                        <label for="q2c">12-18 months</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q2" id="q2d" value="50">
                                        <label for="q2d">8-12 months with structured process</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 3 -->
                            <div class="question" data-question="3">
                                <span class="question-badge">Q3</span>
                                <p class="dimension-label">Strategic Selection</p>
                                <p class="question-text">How do you evaluate CDMO technical capabilities?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q3" id="q3a" value="10">
                                        <label for="q3a">Rely on CDMO-provided information only</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q3" id="q3b" value="25">
                                        <label for="q3b">Basic questionnaire + references</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q3" id="q3c" value="40">
                                        <label for="q3c">Detailed technical audit + on-site inspection</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q3" id="q3d" value="50">
                                        <label for="q3d">Multi-disciplinary due diligence with QA, technical, and supply chain validation</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 4 -->
                            <div class="question" data-question="4">
                                <span class="question-badge">Q4</span>
                                <p class="dimension-label">Cost Management</p>
                                <p class="question-text">How do you approach CDMO pricing negotiation?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q4" id="q4a" value="10">
                                        <label for="q4a">Accept quoted prices with minimal negotiation</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q4" id="q4b" value="25">
                                        <label for="q4b">Basic price comparison across 2-3 vendors</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q4" id="q4c" value="40">
                                        <label for="q4c">Total Cost of Ownership (TCO) analysis with structured negotiation</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q4" id="q4d" value="50">
                                        <label for="q4d">Advanced TCO modeling with risk-adjusted pricing, competitive intelligence, and multi-year optimization</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 5 -->
                            <div class="question" data-question="5">
                                <span class="question-badge">Q5</span>
                                <p class="dimension-label">Cost Management</p>
                                <p class="question-text">What percentage of cost overruns do you typically experience with CDMO projects?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q5" id="q5a" value="10">
                                        <label for="q5a">&gt;40% over budget</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q5" id="q5b" value="25">
                                        <label for="q5b">20-40% over budget</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q5" id="q5c" value="40">
                                        <label for="q5c">10-20% over budget</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q5" id="q5d" value="50">
                                        <label for="q5d">&lt;10% over budget with contingency planning</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 6 -->
                            <div class="question" data-question="6">
                                <span class="question-badge">Q6</span>
                                <p class="dimension-label">Cost Management</p>
                                <p class="question-text">How do you track and optimize CDMO spend?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q6" id="q6a" value="10">
                                        <label for="q6a">Basic invoice tracking in spreadsheets</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q6" id="q6b" value="25">
                                        <label for="q6b">ERP-based spend tracking</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q6" id="q6c" value="40">
                                        <label for="q6c">Dedicated spend analytics with category insights</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q6" id="q6d" value="50">
                                        <label for="q6d">AI-powered spend intelligence with real-time alerts and optimization recommendations</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 7 -->
                            <div class="question" data-question="7">
                                <span class="question-badge">Q7</span>
                                <p class="dimension-label">Risk Mitigation</p>
                                <p class="question-text">How do you assess CDMO supply chain risks?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q7" id="q7a" value="10">
                                        <label for="q7a">Minimal risk assessment, reactive approach</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q7" id="q7b" value="25">
                                        <label for="q7b">Annual supplier audit</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q7" id="q7c" value="40">
                                        <label for="q7c">Quarterly risk assessment with supplier scorecards</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q7" id="q7d" value="50">
                                        <label for="q7d">Continuous monitoring with AI-powered risk prediction and multi-sourcing strategy</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 8 -->
                            <div class="question" data-question="8">
                                <span class="question-badge">Q8</span>
                                <p class="dimension-label">Risk Mitigation</p>
                                <p class="question-text">What is your approach to CDMO contract management?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q8" id="q8a" value="10">
                                        <label for="q8a">Paper-based contracts, limited tracking</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q8" id="q8b" value="25">
                                        <label for="q8b">Digital contracts with basic milestone tracking</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q8" id="q8c" value="40">
                                        <label for="q8c">Contract lifecycle management (CLM) system with alerts</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q8" id="q8d" value="50">
                                        <label for="q8d">AI-powered CLM with automatic clause analysis, obligation tracking, and performance-linked SLAs</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 9 -->
                            <div class="question" data-question="9">
                                <span class="question-badge">Q9</span>
                                <p class="dimension-label">Digital Readiness</p>
                                <p class="question-text">What procurement technology do you use for CDMO sourcing?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q9" id="q9a" value="10">
                                        <label for="q9a">Email and spreadsheets</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q9" id="q9b" value="25">
                                        <label for="q9b">Basic e-procurement or ERP module</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q9" id="q9c" value="40">
                                        <label for="q9c">Dedicated e-sourcing platform</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q9" id="q9d" value="50">
                                        <label for="q9d">AI-powered procurement platform with supplier intelligence, predictive analytics, and automation</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Question 10 -->
                            <div class="question" data-question="10">
                                <span class="question-badge">Q10</span>
                                <p class="dimension-label">Digital Readiness</p>
                                <p class="question-text">How do you leverage data and analytics in CDMO procurement?</p>
                                <div class="options">
                                    <div class="option">
                                        <input type="radio" name="q10" id="q10a" value="10">
                                        <label for="q10a">Limited data analysis, manual reporting</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q10" id="q10b" value="25">
                                        <label for="q10b">Basic dashboards with historical data</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q10" id="q10c" value="40">
                                        <label for="q10c">Advanced analytics with trend analysis</label>
                                    </div>
                                    <div class="option">
                                        <input type="radio" name="q10" id="q10d" value="50">
                                        <label for="q10d">AI-driven predictive analytics with prescriptive recommendations and real-time insights</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button class="btn-nav" id="prevBtn" onclick="previousQuestion()" disabled="">
                                 Previous
                            </button>
                            <button class="btn-nav" id="nextBtn" onclick="nextQuestion()">Next </button>
                        </div>

                        <p class="time-indicator">⏱ 5 minutes</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Master CDMO Procurement with Expert Resources</h2>
            <div class="section-divider"></div>
            
            <div class="value-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-book"></i></div>
                    <h3>Comprehensive Procurement Playbook</h3>
                    <p>24-page guide covering industry challenges, selection frameworks, cost optimization, and risk mitigation strategies</p>
                    <ul class="value-list">
                        <li>Industry challenges &amp; solutions</li>
                        <li>The Five Cs Framework</li>
                        <li>90-day implementation roadmap</li>
                        <li>Essential templates &amp; tools</li>
                    </ul>
                    <button class="btn-primary" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Download Playbook</button>
                </div>

                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Real-World Success Stories</h3>
                    <p><strong>Leading Mid-Market Biopharma Company</strong></p>
                    <p style="font-size: 13px; margin-bottom: 10px;"><strong>Challenge:</strong> 26-month selection timeline, 35% cost overruns</p>
                    <p style="font-size: 13px; margin-bottom: 15px;"><strong>Solution:</strong> Zycus CDMO Procurement Platform with Agentic AI</p>
                    <div class="metric-boxes">
                        <div class="metric-box">
                            <strong>$8.4M</strong>
                            <span>saved</span>
                        </div>
                        <div class="metric-box">
                            <strong>95%</strong>
                            <span>on-time</span>
                        </div>
                        <div class="metric-box">
                            <strong>90</strong>
                            <span>days</span>
                        </div>
                        <div class="metric-box">
                            <strong>60%</strong>
                            <span>faster</span>
                        </div>
                    </div>
                    <button class="btn-primary" style="margin-top: 15px;" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">View Case Studies</button>
                </div>

                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-tools"></i></div>
                    <h3>Interactive Assessment Tools</h3>
                    <p>Evaluate your procurement maturity and calculate potential ROI</p>
                    <ul class="value-list">
                        <li>CDMO Procurement Maturity Assessment</li>
                        <li>CDMO AI Use Case Library</li>
                        <li>CDMO Supplier Risk Calculator</li>
                    </ul>
                    <div style="margin-top: 15px;">
                        <a href="#" style="color: #002d72; font-size: 14px; font-weight: 500;">Explore Use Cases →</a><br>
                        <a href="#" style="color: #002d72; font-size: 14px; font-weight: 500;">Calculate Risk →</a>
                    </div>
                    <button class="btn-primary" style="margin-top: 15px;" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Access Tools</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Proof Section -->
    <section class="section proof-section">
        <div class="container">
            <h2 class="section-title">Proven Results in CDMO Procurement</h2>
            <div class="section-divider"></div>
            
            <div class="case-study-card">
                <p class="case-study-title">Leading Mid-Market Biopharma Company - USA</p>
                
                <div class="case-study-grid">
                    <div class="case-study-section">
                        <h4>Challenge</h4>
                        <ul>
                            <li>26-month CDMO selection cycle causing significant delays</li>
                            <li>35% cost overruns on average across projects</li>
                            <li>Limited supplier visibility and fragmented data</li>
                            <li>Manual, time-consuming procurement processes</li>
                        </ul>
                    </div>

                    <div class="case-study-section">
                        <h4>Solution</h4>
                        <ul>
                            <li>Implemented Zycus CDMO Procurement Platform</li>
                            <li>AI-powered supplier intelligence and matching</li>
                            <li>Automated RFP creation and evaluation</li>
                            <li>Real-time spend analytics and monitoring</li>
                        </ul>
                    </div>

                    <div class="case-study-section">
                        <h4>Results</h4>
                        <div class="results-metrics">
                            <div class="result-metric">
                                <strong>60%</strong>
                                <span>Faster Sourcing (26→10 months)</span>
                            </div>
                            <div class="result-metric">
                                <strong>25%</strong>
                                <span>Cost Reduction ($8.4M saved)</span>
                            </div>
                            <div class="result-metric">
                                <strong>95%</strong>
                                <span>On-Time Deliveries (↑ from 65%)</span>
                            </div>
                            <div class="result-metric">
                                <strong>99%</strong>
                                <span>Spend Classification Accuracy</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Simple 90-Day Implementation</h2>
            <div class="section-divider"></div>
            
            <div class="timeline-container">
                <div class="timeline-phase">
                    <div class="timeline-dot"></div>
                    <div class="timeline-icon"><i class="fas fa-cogs"></i></div>
                    <h4>Phase 1: Foundation &amp; Setup</h4>
                    <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">Days 1-30</p>
                    <ul>
                        <li>Needs assessment &amp; requirements gathering</li>
                        <li>Platform configuration</li>
                        <li>Data migration planning</li>
                        <li>Integration setup (ERP, systems)</li>
                    </ul>
                    <p class="timeline-milestone">Platform Configured</p>
                </div>

                <div class="timeline-phase">
                    <div class="timeline-dot"></div>
                    <div class="timeline-icon"><i class="fas fa-puzzle-piece"></i></div>
                    <h4>Phase 2: Integration &amp; Training</h4>
                    <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">Days 31-60</p>
                    <ul>
                        <li>ERP/system integration completion</li>
                        <li>Team training &amp; onboarding</li>
                        <li>Workflow optimization</li>
                        <li>Supplier onboarding</li>
                    </ul>
                    <p class="timeline-milestone">Team Onboarded &amp; Active</p>
                </div>

                <div class="timeline-phase">
                    <div class="timeline-dot"></div>
                    <div class="timeline-icon"><i class="fas fa-rocket"></i></div>
                    <h4>Phase 3: Optimization &amp; Scale</h4>
                    <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">Days 61-90</p>
                    <ul>
                        <li>Full platform deployment</li>
                        <li>Advanced features activation</li>
                        <li>Performance monitoring</li>
                        <li>Continuous improvement</li>
                    </ul>
                    <p class="timeline-milestone">Full Operational Excellence</p>
                </div>
            </div>

            <div class="friction-grid">
                <div class="friction-card">
                    <h5>ERP Integration</h5>
                    <p>SAP, Oracle, Coupa, Ariba - seamless integration</p>
                </div>
                <div class="friction-card">
                    <h5>Modular Pricing</h5>
                    <p>Transparent, no hidden costs</p>
                </div>
                <div class="friction-card">
                    <h5>GMP Compliance</h5>
                    <p>Built-in regulatory compliance</p>
                </div>
                <div class="friction-card">
                    <h5>Rapid Time-to-Value</h5>
                    <p>Proven 90-day implementation</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Merlin AI Agents Section -->
    <section class="merlin-section">
        <div class="container">
            <h2 class="merlin-title">Powered by Zycus Merlin AI Agents</h2>
            <p class="merlin-subtitle">Intelligent automation across your CDMO procurement workflow</p>
            
            <div class="merlin-agents">
                <div class="agent-card active">
                    <div class="agent-icon"><i class="fas fa-file-import"></i></div>
                    <h4>Merlin Intake Agent</h4>
                    <p>Automates RFP creation and requirement gathering</p>
                </div>

                <div class="agent-card inactive">
                    <div class="agent-icon"><i class="fas fa-handshake"></i></div>
                    <h4>Merlin Negotiation Agent</h4>
                    <p>AI-powered pricing analysis and negotiation support</p>
                </div>

                <div class="agent-card inactive">
                    <div class="agent-icon"><i class="fas fa-file-contract"></i></div>
                    <h4>Merlin Contract Agent</h4>
                    <p>Intelligent contract analysis and risk detection</p>
                </div>

                <div class="agent-card inactive">
                    <div class="agent-icon"><i class="fas fa-money-check-alt"></i></div>
                    <h4>Merlin AP Agent</h4>
                    <p>Automated invoice processing and payment optimization</p>
                </div>
            </div>

            <div class="merlin-cta">
                <a href="#">Learn More About Merlin AI</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Choose Your Next Step</h2>
            <div class="section-divider"></div>
            
            <div class="cta-grid">
                <div class="cta-card">
                    <div class="cta-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Get Strategic Assessment</h3>
                    <ul>
                        <li>30-minute consultation with CDMO procurement expert</li>
                        <li>Customized ROI analysis</li>
                        <li>Strategic implementation roadmap</li>
                    </ul>
                    <button class="btn-primary" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Schedule Assessment</button>
                </div>

                <div class="cta-card">
                    <div class="cta-icon"><i class="fas fa-desktop"></i></div>
                    <h3>Request Product Demo</h3>
                    <ul>
                        <li>Live platform walkthrough</li>
                        <li>Technical Q&amp;A session</li>
                        <li>Integration review &amp; feasibility</li>
                    </ul>
                    <button class="btn-primary" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Request Demo</button>
                </div>

                <div class="cta-card">
                    <div class="cta-icon"><i class="fas fa-download"></i></div>
                    <h3>Access Resources</h3>
                    <ul>
                        <li>Download CDMO Procurement Playbook</li>
                        <li>View CDMO Benchmark Report</li>
                        <li>Watch Webinar Recording</li>
                        <li>Access AI Use Case Library</li>
                    </ul>
                    <button class="btn-primary" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Get Resources</button>
                </div>
            </div>

            <div class="faq-container">
                <h3 style="text-align: center; margin-bottom: 30px; font-size: 24px;">Frequently Asked Questions</h3>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How long does implementation take?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our proven 90-day implementation approach ensures you're fully operational in three months. Phase 1 (Days 1-30) focuses on foundation and setup, Phase 2 (Days 31-60) covers integration and training, and Phase 3 (Days 61-90) ensures optimization and scale.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What ERP systems do you integrate with?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Zycus seamlessly integrates with all major ERP systems including SAP, Oracle, Coupa, Ariba, and more. Our platform uses pre-built connectors and APIs to ensure smooth data flow and minimal disruption to your existing workflows.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Is the platform GMP compliant?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, Zycus is built with GMP compliance at its core. Our platform meets all regulatory requirements for pharmaceutical procurement, including audit trails, electronic signatures, and data integrity controls.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What ROI can we expect?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our customers typically achieve 25% cost reduction, 60% faster sourcing cycles, and 99% spend classification accuracy. For a $10M CDMO spend portfolio, this translates to $2.5M in annual savings with improved supplier relationships and reduced risk.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Do you offer training and support?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. We provide comprehensive training during implementation and ongoing support through dedicated account managers, 24/7 technical support, regular business reviews, and access to our customer success team and knowledge base.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lead Capture Modal -->
    <div class="modal-overlay" id="leadModal">
        <div class="modal-content">
            <div class="modal-header">
                <button class="modal-close" onclick="closeModal()">×</button>
                <h3>Unlock Your Results</h3>
                <p>CDMO Procurement Maturity Assessment</p>
            </div>
            <div class="modal-body">
                <?php echo do_shortcode('[gravityform id="301" title="false" description="false" ajax="true"]'); ?>
                <p class="modal-footer">
                    By submitting, you agree to our <a href="/privacy-policy" target="_blank">Privacy Policy</a>.<br>
                    We'll never share your information.
                </p>
            </div>
        </div>
    </div>

    <!-- Results Modal - Simplified -->
    <div class="results-modal" id="resultsModal">
        <div class="results-modal-content">
            <div class="results-modal-header">
                <button class="results-modal-close" onclick="closeResultsModal()">×</button>
                <h3>Your Assessment Results</h3>
            </div>
            <div class="results-modal-body">
                <div class="score-display">
                    <div class="score-number" id="scoreNumber">0%</div>
                    <div class="maturity-level" id="maturityLevel">Early Stage</div>
                </div>
                <p class="results-message" id="resultsMessage">
                    Thank you for completing the assessment! A detailed report will be sent to your email.
                </p>
                <div class="results-cta" style="margin-top:20px;">
                    <button class="btn-primary" onclick="window.location.href='https://staging.zycus.com/request-a-demo'">Schedule a Demo</button>
                    
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentQuestion = 1;
        const totalQuestions = 10;
        const answers = {};

        function scrollToAssessment() {
            document.getElementById('assessmentCard').scrollIntoView({ behavior: 'smooth' });
        }

        function updateProgressBar() {
            const progress = (currentQuestion / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
        }

        function showQuestion(questionNumber) {
            document.querySelectorAll('.question').forEach(q => q.classList.remove('active'));
            document.querySelector(`[data-question="${questionNumber}"]`).classList.add('active');
            
            document.getElementById('prevBtn').disabled = questionNumber === 1;
            
            if (questionNumber === totalQuestions) {
                document.getElementById('nextBtn').textContent = 'Calculate My Score';
            } else {
                document.getElementById('nextBtn').innerHTML = 'Next <i class="fas fa-arrow-right"></i>';
            }
            
            updateProgressBar();
        }

        function nextQuestion() {
            const selectedAnswer = document.querySelector(`input[name="q${currentQuestion}"]:checked`);
            
            if (!selectedAnswer) {
                alert('Please select an answer before proceeding.');
                return;
            }
            
            answers[`q${currentQuestion}`] = parseInt(selectedAnswer.value);
            
            if (currentQuestion < totalQuestions) {
                currentQuestion++;
                showQuestion(currentQuestion);
            } else {
                calculateScore();
            }
        }

        function previousQuestion() {
            if (currentQuestion > 1) {
                currentQuestion--;
                showQuestion(currentQuestion);
            }
        }

        function calculateScore() {
            let totalScore = 0;
            for (let key in answers) {
                totalScore += answers[key];
            }
            
            const percentageScore = (totalScore / 500) * 100;
            
            let maturityLevel = '';
            let maturityClass = '';
            if (percentageScore <= 25) {
                maturityLevel = 'Early Stage';
                maturityClass = 'early';
            } else if (percentageScore <= 50) {
                maturityLevel = 'Developing';
                maturityClass = 'developing';
            } else if (percentageScore <= 75) {
                maturityLevel = 'Mature';
                maturityClass = 'mature';
            } else {
                maturityLevel = 'Leading';
                maturityClass = 'leading';
            }
            
            // Store results
            window.assessmentResults = {
                percentageScore: percentageScore,
                maturityLevel: maturityLevel,
                maturityClass: maturityClass
            };
            
            // Open lead modal
            openModal();
        }

        function displayResults() {
            const results = window.assessmentResults;
            
            document.getElementById('scoreNumber').textContent = results.percentageScore.toFixed(0) + '%';
            document.getElementById('maturityLevel').textContent = results.maturityLevel;
            document.getElementById('maturityLevel').className = 'maturity-level ' + results.maturityClass;
            document.getElementById('resultsMessage').textContent = 
                'Thank you for completing the assessment! A detailed report will be sent to your email.';
            
            openResultsModal();
        }

        function openModal() {
            const modal = document.getElementById('leadModal');
            modal.classList.remove('active');
            modal.style.display = 'flex';
            modal.offsetHeight;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('leadModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function openResultsModal() {
            const modal = document.getElementById('resultsModal');
            modal.classList.remove('active');
            modal.style.display = 'flex';
            modal.offsetHeight;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeResultsModal() {
            const modal = document.getElementById('resultsModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // Reset assessment
            currentQuestion = 1;
            showQuestion(1);
            document.querySelectorAll('input[type="radio"]').forEach(input => input.checked = false);
        }

        function toggleFaq(element) {
            const faqItem = element.parentElement;
            const isActive = faqItem.classList.contains('active');
            
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            if (!isActive) {
                faqItem.classList.add('active');
            }
        }

        // Close modals on overlay click
        document.getElementById('leadModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.getElementById('resultsModal').addEventListener('click', function(e) {
            if (e.target === this) closeResultsModal();
        });

        // Listen for Gravity Forms submission
        jQuery(document).on('gform_confirmation_loaded', function(e, formId){
            if (formId == 301) {
                console.log("GF 301 confirmation callback fired!");
                closeModal();
                displayResults();
            }
        });

        // Initialize
        showQuestion(1);
    </script>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 


<?php
get_footer();
?>