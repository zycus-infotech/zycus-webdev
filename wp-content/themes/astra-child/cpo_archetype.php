<?php
/*
Template Name: CPO Archetype
Description: Custom page template for displaying the CPO Archetype
*/
get_header(); // This includes the header.php file
?>
 
<head>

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
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            padding: 30px;
            border-radius: 16px 16px 0 0;
            color: white;
            text-align: center;
            margin-top: 90px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
            color: white;
        }

        .header p {
            font-size: 18px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .quiz-container {
            background: white;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .intro-screen {
            text-align: center;
        }

        .intro-screen h2 {
            font-size: 28px;
            color: #003DA5;
            margin-bottom: 20px;
        }

        .intro-screen p {
            font-size: 16px;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 16px;
        }

        .archetype-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin: 30px 0;
        }

        .archetype-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            text-align: center;
        }

        .archetype-card h3 {
            color: #003DA5;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .archetype-card p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .start-button {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
            border: none;
            padding: 18px 48px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 30px;
        }

        .start-button:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(0, 61, 165, 0.3);
        }

        .question-container {
            display: none;
        }

        .question-container.active {
            display: block;
            animation: fadeIn 0.4s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .progress-bar {
            background: #e2e8f0;
            height: 8px;
            border-radius: 4px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(90deg, #003DA5 0%, #0095C8 100%);
            height: 100%;
            transition: width 0.3s ease;
            border-radius: 4px;
        }

        .progress-text {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .question-header {
            margin-bottom: 30px;
        }

        .question-number {
            font-size: 14px;
            font-weight: 600;
            color: #0095C8;
            margin-bottom: 12px;
        }

        .question-text {
            font-size: 22px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .question-subtext {
            font-size: 15px;
            color: #64748b;
            line-height: 1.6;
        }

        .answers-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 30px;
        }

        .answer-option {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 20px 24px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: left;
        }

        .answer-option:hover {
            border-color: #0095C8;
            background: #f0f9ff;
            transform: translateX(4px);
        }

        .answer-option.selected {
            border-color: #003DA5;
            background: linear-gradient(135deg, #e6f2ff 0%, #f0f9ff 100%);
        }

        .answer-label {
            font-size: 15px;
            font-weight: 600;
            color: #0095C8;
            margin-bottom: 6px;
            display: block;
        }

        .answer-text {
            font-size: 16px;
            color: #1e293b;
            line-height: 1.5;
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }

        .nav-button {
            padding: 12px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .nav-button.back {
            background: #f1f5f9;
            color: #475569;
        }

        .nav-button.back:hover {
            background: #e2e8f0;
        }

        .nav-button.next {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            color: white;
        }

        .nav-button.next:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 61, 165, 0.3);
        }

        .nav-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        .results-container {
            display: none;
            text-align: center;
        }

        .results-container.active {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }

        .archetype-badge {
            display: inline-block;
            padding: 60px;
            border-radius: 20px;
            margin: 30px 0;
            position: relative;
        }

        .archetype-badge.rescue {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        }

        .archetype-badge.accelerator {
            background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
        }

        .archetype-badge.builder {
            background: linear-gradient(135deg, #ea580c 0%, #fb923c 100%);
        }

        .archetype-badge.optimizer {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }

        .badge-emoji {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .badge-title {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .badge-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        .result-description {
            background: #f8fafc;
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: left;
        }

        .result-description h3 {
            font-size: 22px;
            color: #003DA5;
            margin-bottom: 16px;
        }

        .result-description p {
            font-size: 16px;
            color: #475569;
            line-height: 1.8;
            margin-bottom: 12px;
        }

        .result-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-box {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            text-align: center;
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-value {
            font-size: 18px;
            color: #1e293b;
            font-weight: 600;
        }

        .recommendations {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: left;
        }

        .recommendations h3 {
            font-size: 22px;
            color: #003DA5;
            margin-bottom: 20px;
        }

        .recommendation-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 4px solid #0095C8;
        }

        .recommendation-item h4 {
            font-size: 16px;
            color: #003DA5;
            margin-bottom: 8px;
        }

        .recommendation-item p {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
        }

        .cta-section {
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
            padding: 40px;
            border-radius: 16px;
            color: white;
            margin-top: 40px;
        }

        .cta-section h3 {
            font-size: 26px;
            margin-bottom: 16px;
             color: white;
        }

        .cta-section p {
            font-size: 16px;
            padding-bottom: 24px;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .cta-button {
            padding: 16px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .cta-button.primary {
            background: white;
            color: #003DA5;
        }

        .cta-button.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .cta-button.secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .cta-button.secondary:hover {
            background: rgba(255, 255, 255, 0.3);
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
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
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
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-input-group input:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        .gate-input-group input::placeholder {
            color: #94a3b8;
        }

        .gate-submit {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%);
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
            color: #0095C8;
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
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
        }

        .gate-body .ginput_container input:focus {
            outline: none;
            border-color: #0095C8;
            box-shadow: 0 0 0 3px rgba(0, 149, 200, 0.1);
        }

        .gate-body .gform_button {
            width: 100%;
            background: linear-gradient(135deg, #003DA5 0%, #0095C8 100%) !important;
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

        @media (max-width: 768px) {
            .header h1 {
                font-size: 24px;
            }
            
            .header p {
                font-size: 16px;
            }
            
            .quiz-container {
                padding: 24px;
            }
            
            .question-text {
                font-size: 18px;
            }
            
            .archetype-preview {
                grid-template-columns: 1fr;
            }

            .badge-title {
                font-size: 28px;
            }

            .result-stats {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .gate-modal {
                width: 95%;
            }

            .gate-body {
                padding: 24px;
            }
        }
    </style>
    <div class="container">
        <div class="header">
            <h1>Which CPO Archetype Are You?</h1>
            <p>Discover your procurement leadership style and get personalized playbook recommendations</p>
        </div>

        <div class="quiz-container">
            <!-- Intro Screen -->
            <div class="intro-screen" id="introScreen">
                <h2>Every New CPO Inherits a Different Reality</h2>
                <p>Are you fighting fires? Building from scratch? Optimizing what works? Or accelerating beyond cost savings?</p>
                <p>Your first 90 days depend on <strong>which archetype you inherited</strong>.</p>

                <div class="archetype-preview">
                    <div class="archetype-card">
                        <h3>🔥 THE RESCUE</h3>
                        <p>Struggling function. You're fighting fires.</p>
                    </div>
                    <div class="archetype-card">
                        <h3>⚡ THE ACCELERATOR</h3>
                        <p>Mature function. Leadership wants "next level."</p>
                    </div>
                    <div class="archetype-card">
                        <h3>🏗️ THE BUILDER</h3>
                        <p>Big expectations. No foundation. Classic mid-market.</p>
                    </div>
                    <div class="archetype-card">
                        <h3>⚙️ THE OPTIMIZER</h3>
                        <p>Things work. Could work better. High expectations.</p>
                    </div>
                </div>

                <p><strong>12 questions. 3 minutes. Your personalized 90-day playbook.</strong></p>
                
                <button class="start-button" onclick="startQuiz()">Start the Quiz →</button>
            </div>

            <!-- Quiz Questions -->
            <div class="question-container" id="quizContainer">
                <div class="progress-text" id="progressText">Question 1 of 12</div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>

                <div class="question-header">
                    <div class="question-number" id="questionNumber">QUESTION 1</div>
                    <div class="question-text" id="questionText"></div>
                    <div class="question-subtext" id="questionSubtext"></div>
                </div>

                <div class="answers-container" id="answersContainer"></div>

                <div class="navigation-buttons">
                    <button class="nav-button back" id="backButton" onclick="previousQuestion()">← Back</button>
                    <button class="nav-button next" id="nextButton" onclick="nextQuestion()" disabled>Next →</button>
                </div>
            </div>

            <!-- Results Screen -->
            <div class="results-container" id="resultsContainer"></div>
        </div>
    </div>

    <!-- Lead Capture Gate Modal -->
    <div class="gate-overlay" id="gateOverlay">
        <div class="gate-modal">
            <div class="gate-header">
                <button class="gate-close" onclick="closeGate()">×</button>
                 <h3 style="coolor:#ffffff;">Discover Your CPO Archetype!</h3>
            </div>
            <div class="gate-body">
                <h3>Discover Your CPO Archetype!</h3>
                <p>Enter your details below to see your personalized leadership profile and 90-day playbook.</p>
                
                <div class="gate-benefits">
                    <div class="gate-benefit">
                        <span class="benefit-icon">🎯</span>
                        <span>Your complete archetype analysis</span>
                    </div>
                    <div class="gate-benefit">
                        <span class="benefit-icon">📋</span>
                        <span>Personalized 90-day roadmap</span>
                    </div>
                    <div class="gate-benefit">
                        <span class="benefit-icon">📚</span>
                        <span>Custom playbook recommendations</span>
                    </div>
                </div>

                <?php echo do_shortcode('[gravityform id="309" title="false" description="false" ajax="true"]'); ?>
                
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
        const questions = [
            {
                id: 1,
                question: "It's Day 10. The CFO asks for your transformation plan. You say:",
                subtext: "How do you respond when leadership wants 'the vision' before you've diagnosed reality?",
                answers: [
                    { text: "I need 60 more days to assess what we have before I commit to a plan", archetype: "builder" },
                    { text: "Here are 3 quick wins I can deliver by Q2 while we plan the bigger transformation", archetype: "accelerator" },
                    { text: "I've identified the biggest fire—let me walk you through stabilizing it first", archetype: "rescue" },
                    { text: "I'm analyzing where we can optimize the current model to reach the next level", archetype: "optimizer" }
                ]
            },
            {
                id: 2,
                question: "You discover 68% of spend is maverick. Your first move:",
                subtext: "How do you approach the gap between policy and reality?",
                answers: [
                    { text: "Map WHO controls that spend and WHY they bypass procurement before trying to change it", archetype: "builder" },
                    { text: "Launch a pilot to bring 20% under management quickly and prove the value", archetype: "accelerator" },
                    { text: "Focus on the 32% I control and stabilize it before expanding scope", archetype: "rescue" },
                    { text: "Analyze the maverick spend patterns to find hidden consolidation opportunities", archetype: "optimizer" }
                ]
            },
            {
                id: 3,
                question: "Your inherited team is overwhelmed and skeptical. You:",
                subtext: "How do you approach team dynamics in your first 30 days?",
                answers: [
                    { text: "Acknowledge they've been under-resourced and focus on understanding their pain points", archetype: "builder" },
                    { text: "Show them how we'll work differently by delivering a visible win together quickly", archetype: "accelerator" },
                    { text: "Take the most painful tasks off their plate immediately to build trust", archetype: "rescue" },
                    { text: "Interview each person to understand their strengths and how to leverage them better", archetype: "optimizer" }
                ]
            },
            {
                id: 4,
                question: "You find contracts in desk drawers, email attachments, and 'somewhere in legal.' You:",
                subtext: "How do you approach the contract chaos?",
                answers: [
                    { text: "Start with top 20 suppliers—find those contracts first, worry about the rest later", archetype: "builder" },
                    { text: "Focus on contracts expiring in next 90 days—turn chaos into quick renegotiation wins", archetype: "accelerator" },
                    { text: "Identify which critical suppliers we're exposed to and secure those contracts immediately", archetype: "rescue" },
                    { text: "Build a contract repository roadmap and systematically organize by risk tier", archetype: "optimizer" }
                ]
            },
            {
                id: 5,
                question: "The VP of Operations says 'Procurement just slows us down.' You respond:",
                subtext: "How do you handle the stakeholder who doesn't value procurement?",
                answers: [
                    { text: "I hear you. Help me understand your current process so I can make it faster, not slower", archetype: "builder" },
                    { text: "Let me prove otherwise. Give me one purchase—I'll handle it faster AND save you money", archetype: "accelerator" },
                    { text: "What's the most urgent thing you need? Let me solve that problem first", archetype: "rescue" },
                    { text: "Tell me where the friction is. I'll eliminate bottlenecks while adding value", archetype: "optimizer" }
                ]
            },
            {
                id: 6,
                question: "Your procurement software demo is scheduled for Week 2. You:",
                subtext: "How do you approach technology decisions early on?",
                answers: [
                    { text: "Postpone it—I need to understand the broken process before automating it", archetype: "builder" },
                    { text: "Attend, but focus on modular quick-win features, not 18-month implementations", archetype: "accelerator" },
                    { text: "Cancel it—I have more urgent fires to fight than evaluating software", archetype: "rescue" },
                    { text: "Attend and evaluate how it could enhance our existing workflows efficiently", archetype: "optimizer" }
                ]
            },
            {
                id: 7,
                question: "You're asked to present to the board in Month 2. You lead with:",
                subtext: "What story do you tell leadership early in your tenure?",
                answers: [
                    { text: "Here's what I've learned. Here's what's realistic. Here's what I need to deliver bigger wins", archetype: "builder" },
                    { text: "Here's what I've delivered already. Here's what's coming in Q2. Here's the ROI projection", archetype: "accelerator" },
                    { text: "Here's what was broken. Here's what I've stabilized. Here's the plan to build from here", archetype: "rescue" },
                    { text: "Here's where we are vs. best-in-class. Here's where the optimization opportunities exist", archetype: "optimizer" }
                ]
            },
            {
                id: 8,
                question: "Your top category manager threatens to quit. The reason: burnout. You:",
                subtext: "How do you handle talent risk?",
                answers: [
                    { text: "Listen deeply—their burnout is data about what's broken in this function", archetype: "builder" },
                    { text: "Deliver a win that makes their job easier—show them things are changing", archetype: "accelerator" },
                    { text: "Take their most painful task off their plate immediately. Buy time to fix root cause", archetype: "rescue" },
                    { text: "Work with them to redesign their role to play to their strengths better", archetype: "optimizer" }
                ]
            },
            {
                id: 9,
                question: "You find a vendor relationship based on 'friendship' not value. It's costing $200K/year. You:",
                subtext: "How do you handle entrenched vendor relationships?",
                answers: [
                    { text: "Map the politics first—who owns this relationship and why before I move", archetype: "builder" },
                    { text: "Run a competitive bid immediately—let the data make the case for change", archetype: "accelerator" },
                    { text: "Note it but focus on easier wins first—this is a political minefield for later", archetype: "rescue" },
                    { text: "Benchmark the vendor against alternatives and present objective analysis to stakeholders", archetype: "optimizer" }
                ]
            },
            {
                id: 10,
                question: "Your savings target for Year 1 is aggressive. You:",
                subtext: "How do you approach the pressure to deliver savings?",
                answers: [
                    { text: "Push back with reality—'Here's what's achievable given what I've inherited'", archetype: "builder" },
                    { text: "Commit to it—then execute a quick win sprint to prove I can deliver", archetype: "accelerator" },
                    { text: "Focus on stabilization first—you can't save money in a burning building", archetype: "rescue" },
                    { text: "Accept it and systematically identify optimization opportunities across all categories", archetype: "optimizer" }
                ]
            },
            {
                id: 11,
                question: "You inherited a 1-person 'team' (really just a buyer). Your immediate priority:",
                subtext: "How do you approach the resource constraint?",
                answers: [
                    { text: "Document what they're doing now—then make the case for what we could do with more resources", archetype: "builder" },
                    { text: "Deliver quick wins to prove ROI—earn budget for team expansion", archetype: "accelerator" },
                    { text: "Protect them from drowning—take the most critical tasks myself until I can hire", archetype: "rescue" },
                    { text: "Work with them to eliminate low-value tasks and focus energy on high-impact work", archetype: "optimizer" }
                ]
            },
            {
                id: 12,
                question: "If you had to describe your first 90 days in one sentence:",
                subtext: "What's your core approach?",
                answers: [
                    { text: "Understand what I've inherited before I promise to transform it", archetype: "builder" },
                    { text: "Deliver visible wins fast to earn credibility for bigger changes", archetype: "accelerator" },
                    { text: "Stop the bleeding and stabilize the function before building anything new", archetype: "rescue" },
                    { text: "Find the 10% improvements everywhere and prove procurement's strategic value", archetype: "optimizer" }
                ]
            }
        ];

        const archetypes = {
            rescue: {
                emoji: "🔥",
                title: "THE RESCUE",
                subtitle: "You're fighting fires—and that's exactly what you should be doing",
                description: "You've inherited a struggling procurement function where basic blocking and tackling isn't happening. Contracts are missing. Processes are broken. Your team is overwhelmed. Stakeholders are frustrated. And you have about 90 days before everyone decides procurement is unfixable.",
                superpower: "Crisis management and rapid stabilization",
                priority: "Put out fires, establish credibility through quick stability wins",
                challenge: "Resisting the urge to build before you've stabilized",
                profile: "You inherited chaos. Basic blocking and tackling isn't happening. Your first job isn't transformation—it's triage. Find the biggest fires. Stabilize what's broken. Prove that procurement can at least handle the fundamentals before you talk about strategic impact.",
                recommendations: [
                    {
                        title: "Week 1-4: Stop the Bleeding",
                        description: "Identify critical supplier risks, secure at-risk contracts, and take the most painful tasks off your team's plate. Document what's actually broken vs. what just looks bad."
                    },
                    {
                        title: "Week 5-8: Quick Stabilization Wins",
                        description: "Focus on contract renewal blitz for expiring agreements. Fix the most painful process bottleneck. Get one 'hero' stakeholder back on your side."
                    },
                    {
                        title: "Week 9-12: Build Credibility Foundation",
                        description: "Present stability wins to CFO. Make the case for resources you need. Start planning transformation AFTER you've proven you can stabilize."
                    }
                ],
                playbook: "The CPO's First 90 Days: Assessment Playbook",
                playbookFocus: "Chapters 1-4: Focus on rapid diagnostic and stakeholder reality mapping",
                famousCPOs: "Leaders who turned around struggling procurement functions by stabilizing first, transforming second"
            },
            accelerator: {
                emoji: "⚡",
                title: "THE ACCELERATOR",
                subtitle: "You inherited momentum—your job is to amplify it",
                description: "You've inherited a mature procurement function where the fundamentals work. Contracts are managed. Processes exist. But leadership wants 'the next level.' The easy cost savings are gone. They want innovation, strategic value, and competitive advantage through procurement.",
                superpower: "Innovation and value creation beyond cost savings",
                priority: "Identify untapped value levers and build case for expanded strategic scope",
                challenge: "Proving value beyond cost savings in a skeptical environment",
                profile: "Things mostly work. Your challenge isn't fixing what's broken—it's identifying the next frontier. Procurement has credibility. Now you need to expand the mandate beyond cost reduction into innovation, risk management, sustainability, and strategic sourcing.",
                recommendations: [
                    {
                        title: "Week 1-4: Find the White Space",
                        description: "Identify categories where procurement hasn't played strategically. Map stakeholder needs beyond cost savings. Analyze where value is being left on the table."
                    },
                    {
                        title: "Week 5-8: Deliver 'New Value' Quick Wins",
                        description: "Launch innovation sourcing pilot. Introduce e-auctions for competitive leverage. Demonstrate supplier performance improvement. Show stakeholders procurement can deliver beyond savings."
                    },
                    {
                        title: "Week 9-12: Build the Strategic Case",
                        description: "Present expanded value framework to leadership. Quantify opportunity in innovation, risk, sustainability. Make the investment case for strategic procurement expansion."
                    }
                ],
                playbook: "The Quick Win Playbook",
                playbookFocus: "Advanced quick wins + strategic expansion tactics",
                famousCPOs: "CPOs who elevated procurement from cost center to strategic partner"
            },
            builder: {
                emoji: "🏗️",
                title: "THE BUILDER",
                subtitle: "Big expectations. No foundation. This is your fight.",
                description: "You've inherited the classic mid-market scenario: A broad mandate to transform procurement, but you're starting from near-zero infrastructure. No systems. No documented processes. A tiny (or non-existent) team. And stakeholders who expect strategic impact without the foundation to deliver it.",
                superpower: "Building strategic capability from scratch",
                priority: "Assess everything. Prioritize ruthlessly. Under-promise and over-deliver.",
                challenge: "Resisting pressure to promise transformation before you understand reality",
                profile: "This is the hardest archetype. You have big expectations but no foundation. Your job is to build infrastructure while delivering results. Assess what you've inherited. Identify quick wins that prove value. Build the case for investment. Resist the urge to over-promise before you understand what's realistic.",
                recommendations: [
                    {
                        title: "Week 1-4: Complete the Diagnostic",
                        description: "Run the full 5-day diagnostic. Map stakeholder reality. Document actual vs. desired state. Size the gap honestly. Set realistic expectations with leadership."
                    },
                    {
                        title: "Week 5-8: Deliver Foundation Wins",
                        description: "Execute 2-3 quick wins that require no infrastructure. Build stakeholder trust. Document processes that don't exist. Make the case for resources you need."
                    },
                    {
                        title: "Week 9-12: Present the Roadmap",
                        description: "Show what you've learned. Show what you've delivered. Present phased transformation plan: Quick wins → Foundation → Strategic capability. Get buy-in for investment."
                    }
                ],
                playbook: "The CPO's First 90 Days: Assessment Playbook",
                playbookFocus: "Full diagnostic + realistic roadmap development",
                famousCPOs: "CPOs who built strategic procurement functions from nothing in mid-market companies"
            },
            optimizer: {
                emoji: "⚙️",
                title: "THE OPTIMIZER",
                subtitle: "Things work. Your job is making them work better.",
                description: "You've inherited a mature, well-functioning procurement operation. Processes exist and mostly work. The team is capable. Contracts are managed. But leadership knows there's opportunity for improvement—and they're expecting you to find it.",
                superpower: "Finding 10% improvements everywhere",
                priority: "Demonstrate strategic impact beyond cost savings",
                challenge: "Finding meaningful improvements when things already work reasonably well",
                profile: "You inherited a mature function. Your challenge is finding optimization opportunities when the obvious wins are already captured. Focus on efficiency gains, process refinement, technology leverage, and demonstrating strategic value beyond traditional cost savings.",
                recommendations: [
                    {
                        title: "Week 1-4: Find the Hidden Opportunities",
                        description: "Benchmark against best-in-class. Analyze process efficiency. Identify technology gaps. Map where 10% improvements compound into meaningful value."
                    },
                    {
                        title: "Week 5-8: Execute Optimization Pilots",
                        description: "Implement payment term optimization. Introduce category management best practices. Automate manual processes. Demonstrate incremental value quickly."
                    },
                    {
                        title: "Week 9-12: Build the Strategic Narrative",
                        description: "Show cumulative impact of optimizations. Present procurement's contribution to broader business goals. Make case for innovation investment to reach world-class."
                    }
                ],
                playbook: "The Quick Win Playbook + Advanced Optimization Techniques",
                playbookFocus: "Advanced quick wins, efficiency optimization, strategic value demonstration",
                famousCPOs: "CPOs who took good procurement functions and made them world-class"
            }
        };

        let currentQuestion = 0;
        let answers = [];
        let calculatedArchetype = null;

        function startQuiz() {
            document.getElementById('introScreen').style.display = 'none';
            document.getElementById('quizContainer').classList.add('active');
            showQuestion(0);
        }

        function showQuestion(index) {
            currentQuestion = index;
            const question = questions[index];
            
            document.getElementById('progressText').textContent = `Question ${index + 1} of ${questions.length}`;
            document.getElementById('progressFill').style.width = ((index + 1) / questions.length * 100) + '%';
            document.getElementById('questionNumber').textContent = `QUESTION ${index + 1}`;
            document.getElementById('questionText').textContent = question.question;
            document.getElementById('questionSubtext').textContent = question.subtext;

            const answersContainer = document.getElementById('answersContainer');
            answersContainer.innerHTML = '';

            question.answers.forEach((answer, i) => {
                const answerDiv = document.createElement('div');
                answerDiv.className = 'answer-option';
                if (answers[index] === i) {
                    answerDiv.classList.add('selected');
                }
                answerDiv.onclick = () => selectAnswer(i);
                answerDiv.innerHTML = `
                    <span class="answer-label">Option ${String.fromCharCode(65 + i)}</span>
                    <div class="answer-text">${answer.text}</div>
                `;
                answersContainer.appendChild(answerDiv);
            });

            document.getElementById('backButton').disabled = index === 0;
            document.getElementById('nextButton').disabled = answers[index] === undefined;
            document.getElementById('nextButton').textContent = index === questions.length - 1 ? 'See Results →' : 'Next →';
        }

        function selectAnswer(answerIndex) {
            answers[currentQuestion] = answerIndex;
            
            document.querySelectorAll('.answer-option').forEach((el, i) => {
                el.classList.toggle('selected', i === answerIndex);
            });

            document.getElementById('nextButton').disabled = false;
        }

        function nextQuestion() {
            if (currentQuestion < questions.length - 1) {
                showQuestion(currentQuestion + 1);
            } else {
                calculateAndShowGate();
            }
        }

        function previousQuestion() {
            if (currentQuestion > 0) {
                showQuestion(currentQuestion - 1);
            }
        }

        function calculateAndShowGate() {
            // Calculate archetype scores
            const scores = { rescue: 0, accelerator: 0, builder: 0, optimizer: 0 };
            
            answers.forEach((answerIndex, questionIndex) => {
                const archetype = questions[questionIndex].answers[answerIndex].archetype;
                scores[archetype]++;
            });

            // Find dominant archetype
            calculatedArchetype = Object.keys(scores).reduce((a, b) => 
                scores[a] > scores[b] ? a : b
            );

            // Show the gate modal
            showGate();
        }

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

        function showResults() {
            if (!calculatedArchetype) return;

            const result = archetypes[calculatedArchetype];

            document.getElementById('quizContainer').style.display = 'none';
            const resultsContainer = document.getElementById('resultsContainer');
            resultsContainer.classList.add('active');

            resultsContainer.innerHTML = `
                <div class="archetype-badge ${calculatedArchetype}">
                    <div class="badge-emoji">${result.emoji}</div>
                    <div class="badge-title">${result.title}</div>
                    <div class="badge-subtitle">${result.subtitle}</div>
                </div>

                <div class="result-description">
                    <h3>Your Procurement Reality</h3>
                    <p>${result.description}</p>
                    <p><strong>${result.profile}</strong></p>
                </div>

                <div class="result-stats">
                    <div class="stat-box">
                        <div class="stat-icon">💪</div>
                        <div class="stat-label">Your Superpower</div>
                        <div class="stat-value">${result.superpower}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon">🎯</div>
                        <div class="stat-label">90-Day Priority</div>
                        <div class="stat-value">${result.priority}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon">⚠️</div>
                        <div class="stat-label">Biggest Challenge</div>
                        <div class="stat-value">${result.challenge}</div>
                    </div>
                </div>

                <div class="recommendations">
                    <h3>Your 90-Day Playbook</h3>
                    ${result.recommendations.map(rec => `
                        <div class="recommendation-item">
                            <h4>${rec.title}</h4>
                            <p>${rec.description}</p>
                        </div>
                    `).join('')}
                </div>

                <div class="cta-section">
                    <h3>Ready to Execute Your 90-Day Plan?</h3>
                    <p>Download the playbook designed specifically for ${result.title} CPOs:</p>
                    <p><strong>${result.playbook}</strong><br>${result.playbookFocus}</p>
                    <div class="cta-buttons" style="margin-top:20px;">
                        <button class="cta-button primary" onclick="window.open('https://zycus.com/assessment-playbook', '_blank')">
                            Download Your Playbook
                        </button>
                        <button class="cta-button secondary" onclick="window.open('https://zycus.com/quick-wins', '_blank')">
                            Get Quick Win Calculator
                        </button>
                    </div>
                </div>
            `;

            resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Close modal when clicking outside
        document.getElementById('gateOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeGate();
        });
    </script>

    <script>
    jQuery(document).on('gform_confirmation_loaded', function(e, formId){
        if (formId == 309) {
            console.log("GF 309 confirmation callback fired!");
            
            // Close gate and show results
            closeGate();
            showResults();
        }
    });
    </script>

 
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>