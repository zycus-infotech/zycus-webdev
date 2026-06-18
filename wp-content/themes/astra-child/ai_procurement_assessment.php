<?php
/*
Template Name: Procurement Platform Assessment
Description: Custom page template for Procurement Platform Readiness Assessment
*/
get_header();
?>
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurement Platform Readiness Assessment v3.1</title>
    <meta name="description" content="Evaluate your organization's readiness for procurement platform transformation with our comprehensive assessment tool. Get personalized recommendations and ROI projections.">
    <style>
        :root {
            --primary: #1e40af;
            --primary-light: #3b82f6;
            --primary-dark: #1e3a8a;
            --secondary: #059669;
            --secondary-light: #10b981;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --danger: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            color: var(--gray-900);
            line-height: 1.6;
        }
        
        body.modal-open { overflow: hidden; }
        
        .container { max-width: 900px; margin: 0 auto; padding: 2rem; }
        
        /* ==================== LANDING PAGE ==================== */
        .landing-page { min-height: 100vh; display: flex; flex-direction: column; }
        
        .landing-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 9rem 2rem;
            text-align: center;
            border-radius: 0 0 24px 24px;
        }
        
        .free-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.25rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .landing-header h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; color: white; }
        .landing-header p { font-size: 1.125rem; opacity: 0.9; max-width: 600px; margin: 0 auto; }
        
        .features-section { padding: 2rem; flex: 1; }
        
        .feature-card {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .feature-icon {
            width: 48px; height: 48px;
            background: var(--gray-100);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .feature-content h3 { font-size: 1.125rem; font-weight: 600; color: var(--gray-900); margin-bottom: 0.25rem; }
        .feature-content p { font-size: 0.875rem; color: var(--gray-600); }
        
        .stats-bar {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            justify-content: space-around;
            margin: 1.5rem 0;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .stat-item { text-align: center; }
        .stat-value { font-size: 1.75rem; font-weight: 700; color: var(--primary); }
        .stat-label { font-size: 0.75rem; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.05em; }
        
        .start-btn {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.125rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .start-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(30, 64, 175, 0.3); color: white; }
        
        /* ==================== PROGRESS BAR ==================== */
        .progress-container {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-top: 80px;
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            color: var(--gray-600);
        }
        
        .progress-bar { height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden; }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .dimension-indicators { display: flex; justify-content: space-between; margin-top: 0.75rem; font-size: 0.7rem; gap: 0.25rem; }
        .dimension-dot { display: flex; flex-direction: column; align-items: center; gap: 0.25rem; color: var(--gray-400); flex: 1; min-width: 0; }
        .dimension-dot span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%; }
        .dimension-dot.active { color: var(--primary); }
        .dimension-dot.completed { color: var(--secondary); }
        .dimension-dot .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--gray-300); }
        .dimension-dot.active .dot { background: var(--primary); }
        .dimension-dot.completed .dot { background: var(--secondary); }
        
        /* ==================== QUESTION CARD ==================== */
        .question-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05), 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            margin-top: 80px;
        }
        
        .question-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 0.5rem; flex-wrap: wrap; }
        .question-dimension {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--primary);
            background: rgba(30, 64, 175, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
        }
        .question-number { font-size: 0.875rem; color: var(--gray-500); }
        .question-text { font-size: 1.25rem; font-weight: 600; color: var(--gray-900); margin-bottom: 1.5rem; }
        
        /* ==================== YOUR POSITION BOX ==================== */
        .your-position-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary);
        }
        
        .position-header { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; }
        .position-icon { font-size: 1.25rem; }
        .position-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--primary); }
        .position-text { font-size: 0.9rem; color: var(--gray-700); margin-bottom: 1rem; line-height: 1.5; }
        
        .position-scores { display: flex; gap: 2rem; padding-top: 0.75rem; border-top: 1px solid rgba(30, 64, 175, 0.2); flex-wrap: wrap; }
        .score-item { text-align: left; }
        .score-value { font-size: 1.75rem; font-weight: 700; color: var(--primary); }
        .score-value.highlight { color: var(--secondary); }
        .score-label { font-size: 0.7rem; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.05em; }
        .benchmark-source { font-size: 0.7rem; color: var(--gray-500); margin-top: 0.75rem; font-style: italic; }
        
        /* ==================== OPTIONS ==================== */
        .options-grid { display: grid; gap: 0.75rem; }
        
        .sr-only {
            position: absolute;
            width: 1px; height: 1px;
            padding: 0; margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        
        .option {
            display: flex;
            align-items: flex-start;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
            position: relative;
        }
        
        .option:hover { border-color: var(--primary-light); background: rgba(59, 130, 246, 0.02); }
        .option.selected { border-color: var(--primary); background: rgba(30, 64, 175, 0.05); }
        .option:focus-within { outline: 2px solid var(--primary); outline-offset: 2px; }
        
        .option-radio {
            width: 20px; height: 20px;
            border: 2px solid var(--gray-300);
            border-radius: 50%;
            margin-right: 0.75rem;
            margin-top: 2px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .option.selected .option-radio { border-color: var(--primary); background: var(--primary); }
        .option.selected .option-radio::after { content: ''; width: 8px; height: 8px; background: white; border-radius: 50%; }
        
        .option-content { flex: 1; min-width: 0; }
        .option-label { font-weight: 600; color: var(--gray-800); margin-bottom: 0.25rem; }
        .option-description { font-size: 0.875rem; color: var(--gray-600); }
        
        /* ==================== SLIDER ==================== */
        .slider-container { padding: 1rem 0; }
        .slider-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem; }
        .slider-value { font-size: 2rem; font-weight: 700; color: var(--primary); }
        .slider-unit { font-size: 1rem; color: var(--gray-500); margin-left: 0.25rem; }
        
        input[type="range"] {
            width: 100%; height: 8px; border-radius: 4px;
            background: var(--gray-200); outline: none;
            -webkit-appearance: none;
            cursor: grab;
        }

        input[type="range"]:active { cursor: grabbing; }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--primary);
            cursor: grab;
            border: 3px solid white;
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.4);
            transition: transform 0.1s ease, box-shadow 0.1s ease;
        }

        input[type="range"]::-webkit-slider-thumb:active {
            cursor: grabbing;
            transform: scale(1.15);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.5);
        }

        input[type="range"]::-moz-range-thumb {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--primary);
            cursor: grab;
            border: 3px solid white;
            box-shadow: 0 2px 6px rgba(30, 64, 175, 0.4);
        }
        
        .slider-labels { display: flex; justify-content: space-between; margin-top: 0.5rem; font-size: 0.75rem; color: var(--gray-500); }
        
        /* ==================== MULTI-SELECT ==================== */
        .checkbox-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; }
        
        .checkbox-option {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        
        .checkbox-option:hover { border-color: var(--primary-light); }
        .checkbox-option.selected { border-color: var(--primary); background: rgba(30, 64, 175, 0.05); }
        .checkbox-option:focus-within { outline: 2px solid var(--primary); outline-offset: 2px; }
        
        .checkbox-box {
            width: 20px; height: 20px;
            border: 2px solid var(--gray-300);
            border-radius: 4px;
            margin-right: 0.75rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .checkbox-option.selected .checkbox-box { border-color: var(--primary); background: var(--primary); }
        .checkbox-option.selected .checkbox-box::after { content: '✓'; color: white; font-size: 12px; font-weight: bold; }
        
        /* ==================== COMPANY CONTEXT PAGE ==================== */
        .context-form { display: flex; flex-direction: column; gap: 1.5rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .form-label { font-weight: 600; color: var(--gray-700); }
        
        .form-select {
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 1rem;
            background: white;
            cursor: pointer;
            outline: none;
            transition: border-color 0.2s;
        }
        
        .form-select:focus { border-color: var(--primary); }
        
        .spend-display { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem; }
        .spend-value { font-size: 1.75rem; font-weight: 700; color: var(--primary); }
        
        /* ==================== NAVIGATION ==================== */
        .nav-buttons { display: flex; justify-content: space-between; margin-top: 1.5rem; gap: 1rem; flex-wrap: wrap; }
        
        .btn {
            padding: 0.875rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-primary { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3); color: white; }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-secondary { background: white; color: var(--gray-700); border: 2px solid var(--gray-200); }
        .btn-secondary:hover { border-color: var(--gray-300); background: var(--gray-50); }
        
        /* ==================== RESULTS PAGE ==================== */
        .results-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 2.5rem 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            text-align: center;
            margin-top: 80px;
        }
        
        .results-header h2 { font-size: 1.5rem; margin-bottom: 1.5rem; color: white; }
        
        .score-display { display: flex; justify-content: center; align-items: center; gap: 2rem; flex-wrap: wrap; }
        
        .score-circle {
            width: 140px; height: 140px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 4px solid white;
            flex-shrink: 0;
        }
        
        .score-number { font-size: 3.5rem; font-weight: 700; line-height: 1; }
        .score-max { font-size: 1rem; opacity: 0.9; }
        
        .readiness-badge { background: rgba(255,255,255,0.2); padding: 1rem 1.5rem; border-radius: 12px; text-align: left; }
        .readiness-label { font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.25rem; }
        .readiness-level { font-size: 1.75rem; font-weight: 700; }
        .readiness-description { font-size: 0.875rem; opacity: 0.9; margin-top: 0.25rem; }
        
        .results-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .results-card h3 { font-size: 1.125rem; color: var(--primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; }
        
        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; }
        .metric-item { background: var(--gray-50); padding: 1rem; border-radius: 10px; text-align: center; }
        .metric-value { font-size: 1.5rem; font-weight: 700; color: var(--primary); word-break: break-word; }
        .metric-value.positive { color: var(--secondary); }
        .metric-label { font-size: 0.8rem; color: var(--gray-600); margin-top: 0.25rem; }
        .metric-context { font-size: 0.7rem; color: var(--gray-500); margin-top: 0.25rem; }
        
        .dimension-grid { display: grid; gap: 1rem; }
        .dimension-item { background: var(--gray-50); border-radius: 10px; padding: 1rem; }
        .dimension-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; gap: 0.5rem; flex-wrap: wrap; }
        .dimension-name { font-weight: 600; color: var(--gray-800); }
        .dimension-score { font-weight: 700; font-size: 1.25rem; }
        .dimension-score.high { color: var(--secondary); }
        .dimension-score.medium { color: var(--primary-light); }
        .dimension-score.low { color: var(--warning); }
        .dimension-score.critical { color: var(--danger); }
        .dimension-bar { height: 6px; background: var(--gray-200); border-radius: 3px; overflow: hidden; margin-bottom: 0.5rem; }
        .dimension-bar-fill { height: 100%; border-radius: 3px; transition: width 0.5s ease; }
        .dimension-bar-fill.high { background: var(--secondary); }
        .dimension-bar-fill.medium { background: var(--primary-light); }
        .dimension-bar-fill.low { background: var(--warning); }
        .dimension-bar-fill.critical { background: var(--danger); }
        .dimension-meta { display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--gray-500); flex-wrap: wrap; gap: 0.5rem; }
        .dimension-benchmark { font-size: 0.75rem; color: var(--primary); background: rgba(30, 64, 175, 0.05); padding: 0.5rem; border-radius: 6px; margin-top: 0.5rem; }
        
        .scenario-selector { background: var(--gray-50); border-radius: 10px; padding: 1rem; margin-bottom: 1rem; }
        .scenario-selector label { font-weight: 600; color: var(--gray-700); display: block; margin-bottom: 0.5rem; }
        .scenario-dropdown { width: 100%; padding: 0.75rem 1rem; border: 2px solid var(--gray-200); border-radius: 8px; font-size: 1rem; background: white; cursor: pointer; }
        .scenario-description { margin-top: 0.75rem; padding: 0.75rem; background: white; border-radius: 6px; font-size: 0.85rem; color: var(--gray-600); }
        
        .scenario-tabs { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
        .scenario-tab { flex: 1; padding: 0.75rem; border: 2px solid var(--gray-200); border-radius: 8px; background: white; cursor: pointer; text-align: center; transition: all 0.2s; min-width: 0; }
        .scenario-tab:hover { border-color: var(--primary-light); }
        .scenario-tab.active { border-color: var(--primary); background: rgba(30, 64, 175, 0.05); }
        .scenario-tab-name { font-weight: 600; color: var(--gray-800); font-size: 0.875rem; }
        .scenario-tab-value { font-size: 1.125rem; font-weight: 700; color: var(--secondary); margin-top: 0.25rem; word-break: break-word; }
        
        .breakdown-list { margin-top: 1rem; }
        .breakdown-item { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid var(--gray-100); font-size: 0.9rem; gap: 0.5rem; flex-wrap: wrap; }
        .breakdown-item:last-child { border-bottom: none; font-weight: 600; padding-top: 0.75rem; border-top: 2px solid var(--gray-200); }
        .breakdown-value { font-weight: 600; color: var(--secondary); }
        
        .matrix-container { display: flex; gap: 1.5rem; align-items: flex-start; }
        .matrix-visual { width: 260px; height: 260px; position: relative; background: var(--gray-50); border-radius: 12px; flex-shrink: 0; }
        .matrix-quadrant { position: absolute; width: 50%; height: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 600; color: var(--gray-600); text-align: center; padding: 0.5rem; }
        .matrix-quadrant.top-left    { top: 0; left: 0; background: rgba(245,158,11,0.15); border-radius: 12px 0 0 0; }
        .matrix-quadrant.top-right   { top: 0; right: 0; background: rgba(5,150,105,0.15); border-radius: 0 12px 0 0; }
        .matrix-quadrant.bottom-left { bottom: 0; left: 0; background: rgba(239,68,68,0.15); border-radius: 0 0 0 12px; }
        .matrix-quadrant.bottom-right{ bottom: 0; right: 0; background: rgba(59,130,246,0.15); border-radius: 0 0 12px 0; }
        .matrix-dot { position: absolute; width: 18px; height: 18px; background: var(--primary); border-radius: 50%; transform: translate(-50%, 50%); border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2); z-index: 10; }
        .matrix-strategy { flex: 1; min-width: 0; }
        .matrix-strategy h4 { color: var(--primary); font-size: 1.125rem; margin-bottom: 0.5rem; }
        .strategy-detail { margin-top: 0.75rem; padding: 0.6rem; background: var(--gray-50); border-radius: 8px; }
        .strategy-detail-label { font-size: 0.7rem; font-weight: 600; color: var(--gray-500); text-transform: uppercase; margin-bottom: 0.2rem; }
        
        .recommendation-list { display: grid; gap: 0.75rem; }
        .recommendation-item { padding: 1rem; background: var(--gray-50); border-radius: 10px; border-left: 4px solid var(--primary); }
        .recommendation-item.critical   { border-left-color: var(--danger); }
        .recommendation-item.improvement{ border-left-color: var(--warning); }
        .recommendation-item.leverage   { border-left-color: var(--secondary); }
        .recommendation-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem; gap: 0.5rem; flex-wrap: wrap; }
        .recommendation-title { font-weight: 600; color: var(--gray-800); font-size: 0.95rem; }
        .recommendation-priority { font-size: 0.7rem; font-weight: 600; padding: 0.2rem 0.5rem; border-radius: 4px; background: var(--primary); color: white; white-space: nowrap; }
        .recommendation-item.critical    .recommendation-priority { background: var(--danger); }
        .recommendation-item.improvement .recommendation-priority { background: var(--warning); }
        .recommendation-item.leverage    .recommendation-priority { background: var(--secondary); }
        .recommendation-text { font-size: 0.85rem; color: var(--gray-600); margin-bottom: 0.5rem; }
        .recommendation-meta { display: flex; gap: 1rem; font-size: 0.7rem; color: var(--gray-500); flex-wrap: wrap; }
        
        .legal-disclaimer { margin-top: 1.5rem; padding: 1.25rem; background: var(--warning-light); border-left: 4px solid var(--warning); border-radius: 8px; font-size: 0.85rem; color: var(--gray-700); }
        .legal-disclaimer h4 { color: #b45309; margin-bottom: 0.75rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem; }
        .legal-disclaimer ul { margin: 0.75rem 0; padding-left: 1.25rem; }
        .legal-disclaimer li { margin-bottom: 0.25rem; }
        
        .attribution-section { background: var(--gray-100); border-radius: 12px; padding: 1.25rem; margin-top: 1.5rem; }
        .attribution-header { font-weight: 600; color: var(--primary); margin-bottom: 0.5rem; font-size: 0.95rem; }
        .source-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; margin: 0.75rem 0; }
        .source-item { font-size: 0.8rem; padding: 0.5rem; background: white; border-radius: 6px; }
        .source-name { font-weight: 600; color: var(--gray-800); }
        .source-report { color: var(--gray-600); font-size: 0.75rem; }
        .quality-badges { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.75rem; }
        .badge { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.3rem 0.6rem; border-radius: 12px; font-size: 0.7rem; font-weight: 600; }
        .badge-success { background: rgba(5,150,105,0.1); color: var(--secondary); }
        .badge-primary { background: rgba(30,64,175,0.1); color: var(--primary); }
        
        .methodology-toggle { background: none; border: none; color: var(--primary); cursor: pointer; font-size: 0.85rem; font-weight: 600; padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem; }
        .methodology-content { display: none; padding: 1rem; background: white; border-radius: 8px; margin-top: 0.75rem; font-size: 0.85rem; }
        .methodology-content.visible { display: block; }
        .methodology-content h4 { color: var(--primary); margin-bottom: 0.5rem; font-size: 0.9rem; }
        .methodology-content p { margin-bottom: 0.75rem; color: var(--gray-600); }
        .formula-box { background: var(--gray-50); padding: 0.75rem; border-radius: 6px; font-family: monospace; font-size: 0.8rem; margin: 0.75rem 0; overflow-x: auto; white-space: pre; }
        
        .action-buttons { display: flex; gap: 1rem; margin-top: 1.5rem; flex-wrap: wrap; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.3s ease-out; }
        
        /* ==================== GRAVITY FORM MODAL ==================== */
        .gf-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 999999;
            -webkit-overflow-scrolling: touch;
            overflow-y: auto;
            padding: 1rem;
        }
        .gf-modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .gf-modal {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 520px;
            width: 100%;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            margin: auto;
        }
        .gform_title{
            display:none;
        }
        .gf-modal-close { position: absolute; top: 1rem; right: 1rem; background: var(--gray-100); border: none; border-radius: 50%; width: 32px; height: 32px; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--gray-600); transition: background 0.2s; z-index: 5; }
        .gf-modal-close:hover { background: var(--gray-200); }
        .gf-modal-header { margin-bottom: 1.5rem; padding-right: 2rem; }
        .gf-modal-header h3 { font-size: 1.35rem; font-weight: 700; color: var(--gray-900); margin-bottom: 0.4rem; }
        .gf-modal-header p { font-size: 0.9rem; color: var(--gray-500); }
        .gf-modal-badge { display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(5,150,105,0.1); color: var(--secondary); padding: 0.3rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-bottom: 1rem; }
        .gf-modal .gform_footer input[type="submit"], .gf-modal .gform_page_footer input[type="submit"] { width: 100%; padding: 0.875rem 2rem !important; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%) !important; color: white !important; border: none !important; border-radius: 10px !important; font-size: 1rem !important; font-weight: 600 !important; cursor: pointer !important; transition: all 0.2s !important; margin-top: 0.5rem; }
        .gf-modal .gform_footer input[type="submit"]:hover, .gf-modal .gform_page_footer input[type="submit"]:hover { transform: translateY(-1px) !important; box-shadow: 0 4px 12px rgba(30,64,175,0.3) !important; }
        .gf-modal .gfield input[type="text"], .gf-modal .gfield input[type="email"], .gf-modal .gfield input[type="tel"], .gf-modal .gfield select, .gf-modal .gfield textarea { border: 2px solid var(--gray-200) !important; border-radius: 8px !important; padding: 0.75rem 1rem !important; font-size: 16px !important; width: 100% !important; transition: border-color 0.2s !important; }
        .gf-modal .gfield input:focus, .gf-modal .gfield select:focus, .gf-modal .gfield textarea:focus { border-color: var(--primary) !important; outline: none !important; }
        .gf-modal .gfield_label { font-weight: 600 !important; color: var(--gray-700) !important; font-size: 0.9rem !important; }
        .gf-modal .gfield_required { color: var(--danger) !important; }
        .gf-modal .validation_message, .gf-modal .gfield_description.validation_message { color: var(--danger) !important; font-size: 0.8rem !important; }
        .gf-modal .gform_confirmation_message { text-align: center; color: var(--secondary); font-weight: 600; padding: 1rem; font-size: 1rem; }
        
        /* ==================== TABLET RESPONSIVE (≤1024px) ==================== */
        @media (max-width: 1024px) {
            .container { padding: 1.5rem; }
            .landing-header { padding: 6rem 1.5rem; }
            .landing-header h1 { font-size: 2rem; }
        }
        
        /* ==================== MOBILE RESPONSIVE (≤768px) ==================== */
        @media (max-width: 768px) {
            .container { padding: 1rem; }
            
            /* Landing */
            .landing-header { padding: 4rem 1.25rem 3rem; border-radius: 0 0 16px 16px; }
            .landing-header h1 { font-size: 1.5rem; line-height: 1.3; margin-bottom: 0.75rem; }
            .landing-header p { font-size: 0.95rem; }
            .free-badge { font-size: 0.75rem; margin-bottom: 1rem; padding: 0.4rem 1rem; }
            .features-section { padding: 1.5rem 1rem; }
            
            .feature-card { padding: 1rem; gap: 0.75rem; }
            .feature-icon { width: 40px; height: 40px; font-size: 1.25rem; }
            .feature-content h3 { font-size: 1rem; }
            .feature-content p { font-size: 0.8rem; }
            
            .stats-bar { padding: 1rem; }
            .stat-value { font-size: 1.35rem; }
            
            .start-btn { font-size: 1rem; padding: 0.875rem 1.5rem; }
            
            /* Progress + question card */
            .progress-container, .question-card { margin-top: 60px; padding: 1rem; }
            .question-card { border-radius: 12px; }
            .question-text { font-size: 1.05rem; line-height: 1.4; margin-bottom: 1.25rem; }
            .question-meta { margin-bottom: 0.75rem; }
            .dimension-indicators { font-size: 0.6rem; }
            .dimension-dot span { font-size: 0.6rem; }
            
            /* Position box */
            .your-position-box { padding: 1rem; }
            .position-text { font-size: 0.85rem; }
            .position-scores { gap: 1.5rem; }
            .score-value { font-size: 1.5rem; }
            
            /* Slider */
            .slider-value { font-size: 1.5rem; }
            .slider-unit { font-size: 0.875rem; }
            
            /* Multiselect */
            .checkbox-grid { grid-template-columns: 1fr; gap: 0.5rem; }
            .checkbox-option { padding: 0.65rem 0.85rem; font-size: 0.9rem; }
            
            /* Options */
            .option { padding: 0.875rem; }
            .option-label { font-size: 0.95rem; }
            .option-description { font-size: 0.8rem; }
            
            /* Nav buttons */
            .nav-buttons { flex-direction: row; gap: 0.75rem; }
            .btn { padding: 0.75rem 1.25rem; font-size: 0.9rem; flex: 1; }
            
            /* Results */
            .results-header { margin-top: 60px; padding: 2rem 1.25rem; }
            .results-header h2 { font-size: 1.15rem; margin-bottom: 1rem; }
            .score-display { gap: 1rem; flex-direction: column; }
            .score-circle { width: 110px; height: 110px; }
            .score-number { font-size: 2.75rem; }
            .score-max { font-size: 0.85rem; }
            .readiness-badge { padding: 0.875rem 1.25rem; text-align: center; }
            .readiness-level { font-size: 1.4rem; }
            .readiness-description { font-size: 0.8rem; }
            
            .results-card { padding: 1.25rem; }
            .results-card h3 { font-size: 1rem; }
            
            /* Metrics + dimensions on mobile */
            .metrics-grid { grid-template-columns: repeat(2, 1fr); gap: 0.65rem; }
            .metric-item { padding: 0.75rem; }
            .metric-value { font-size: 1.2rem; }
            .metric-label { font-size: 0.7rem; }
            .metric-context { font-size: 0.65rem; }
            
            .dimension-item { padding: 0.875rem; }
            .dimension-name { font-size: 0.9rem; }
            .dimension-score { font-size: 1.1rem; }
            
            /* Scenario tabs - stack vertically */
            .scenario-tabs { flex-direction: column; gap: 0.5rem; }
            .scenario-tab { padding: 0.75rem; }
            
            /* Matrix - stack visual + strategy */
            .matrix-container { flex-direction: column; gap: 1rem; }
            .matrix-visual { width: 100%; max-width: 280px; height: 240px; margin: 0 auto; }
            .matrix-quadrant { font-size: 0.7rem; }
            
            /* Source grid */
            .source-grid { grid-template-columns: 1fr; }
            
            /* Action buttons */
            .action-buttons { flex-direction: column; }
            .action-buttons .btn { width: 100%; }
            
            /* Spend display */
            .spend-display { flex-direction: column; align-items: flex-start; }
            
            /* GF inline form (legacy form 341 fix) */
            #gform_fields_341 { flex-direction: column; align-items: center; }
            input#input_341_16 { width: 100%; min-width: unset; margin-right: 0; margin-bottom: 10px; }
            input#gform_submit_button_341 { width: 100%; padding: 14px 30px; }
            
            h2 { font-size: 18px !important; }
            
            /* ===== MODAL — full-screen on mobile for reliable display ===== */
            .gf-modal-overlay {
                padding: 0;
                align-items: stretch;
                justify-content: stretch;
            }
            .gf-modal-overlay.active {
                align-items: stretch;
                justify-content: stretch;
            }
            .gf-modal {
                border-radius: 0;
                padding: 1.5rem 1.25rem;
                max-width: 100%;
                width: 100%;
                max-height: 100vh;
                min-height: 100vh;
                margin: 0;
            }
            .gf-modal-header h3 { font-size: 1.15rem; }
            .gf-modal-header p { font-size: 0.85rem; }
            .gf-modal-close { top: 0.75rem; right: 0.75rem; }
        }
        
        /* ==================== SMALL MOBILE (≤480px) ==================== */
        @media (max-width: 480px) {
            .landing-header { padding: 3rem 1rem 2.5rem; }
            .landing-header h1 { font-size: 1.25rem; }
            .landing-header p { font-size: 0.875rem; }
            .features-section { padding: 1.25rem 0.75rem; }
            .stats-bar { padding: 0.875rem; gap: 0.5rem; }
            .stat-value { font-size: 1.15rem; }
            .stat-label { font-size: 0.65rem; }
            
            .question-card { padding: 1rem 0.875rem; }
            .question-text { font-size: 1rem; }
            
            .metrics-grid { grid-template-columns: 1fr; }
            .metric-value { font-size: 1.35rem; }
            
            .matrix-visual { height: 220px; }
            .matrix-quadrant { font-size: 0.6rem; padding: 0.35rem; }
            
            .nav-buttons { flex-direction: column; }
            .btn { width: 100%; }
            
            .gf-modal { padding: 1.25rem 1rem; }
        }
        
        @media print {
            body { background: white; }
            .nav-buttons, .action-buttons, .methodology-toggle { display: none; }
            .results-card { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <a href="#main-content" class="sr-only" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;z-index:1000;" onfocus="this.style.cssText='position:fixed;left:10px;top:10px;width:auto;height:auto;overflow:visible;background:#1e40af;color:white;padding:1rem;z-index:9999;text-decoration:none;border-radius:8px;font-weight:bold;'">Skip to main content</a>

    <!-- ==================== GRAVITY FORM LEAD CAPTURE MODAL ==================== -->
    <div class="gf-modal-overlay" id="gfModalOverlay">
        <div class="gf-modal" role="dialog" aria-modal="true" aria-labelledby="gfModalTitle">
            <button type="button" class="gf-modal-close" onclick="GFModal.close()" aria-label="Close">✕</button>
            <div class="gf-modal-header">
                <div class="gf-modal-badge">🎯 Almost There!</div>
                <h3 id="gfModalTitle">Your Results Are Ready</h3>
                <p>Enter your details below to unlock your personalised Procurement Platform Readiness Report with ROI projections.</p>
            </div>
            <?php echo do_shortcode('[gravityforms id="344" ajax="true" title="false"]'); ?>
        </div>
    </div>

    <div id="main-content" role="main"></div>

    <script>
        // ============================================
        // BENCHMARK DATA
        // ============================================
        const BENCHMARKS = {
            meta: { version: "3.0.0", dataQualityScore: 9.5, verificationRate: 1.0, sampleSize: "500+", questionRange: "16-22", timeEstimate: "10-15" },
            sources: {
                primary: [
                    { name: "The Hackett Group", report: "Agentic AI Adoption Index 2026", sample: "500+ orgs" },
                    { name: "Ardent Partners",    report: "CPO Rising 2025",                sample: "326 executives" },
                    { name: "IDC MarketScape",    report: "AI-Enabled P2P/S2P 2025",       sample: "Global" },
                    { name: "Gartner",            report: "Voice of Customer 2025",         sample: "578 reviews" },
                    { name: "Forrester",          report: "Wave SVM Q3 2024",               sample: "33 criteria" },
                    { name: "APQC",               report: "Invoice Processing Benchmarks",  sample: "Industry-wide" },
                    { name: "IOFM",               report: "AP Automation Study 2024-25",    sample: "Industry-wide" },
                    { name: "SpendMatters",       report: "Platform Pricing Analysis",      sample: "Market analysis" }
                ]
            },
            industryAverages: {
                platformMaturity:  { avg: 52,   bic: 85,   source: "Hackett 2026 p.17: 31% mature or above" },
                integrationCount:  { avg: 7,    bic: 3,    source: "Hackett 2026: 54% cite complexity barrier" },
                aiAdoption:        { avg: 45,   bic: 85,   source: "IDC 2025: 75% use AI features" },
                invoiceAutomation: { avg: 42,   bic: 85,   source: "APQC: 80-90% reduction possible" },
                spendUnderMgmt:    { avg: 61.1, bic: 91.7, source: "Ardent 2025: 91.7% BIC vs 61.1% avg" },
                maverickSpend:     { avg: 15,   bic: 1.8,  source: "APQC: 1.8% median maverick" },
                changeReadiness:   { avg: 48,   bic: 85,   source: "Hackett 2026: 25% have mature programs" },
                dataQuality:       { avg: 45,   bic: 85,   source: "Hackett 2026: 62% cite as barrier" },
                analyticsMaturity: { avg: 46,   bic: 85,   source: "Hackett 2026: 46% mature data mgmt" }
            },
            percentileThresholds: {
                90: { min: 85, label: "Leader",      description: "Top 10% - Best-in-Class" },
                75: { min: 70, label: "Progressing", description: "Top 30% - Above Average" },
                50: { min: 50, label: "Developing",  description: "Median - Typical Organization" },
                25: { min: 30, label: "Emerging",    description: "Bottom 30% - Below Average" },
                10: { min: 0,  label: "Emerging",    description: "Bottom 10% - Significant Gaps" }
            },
            dimensions: {
                platformArchitecture: { name: "Platform Architecture", weight: 0.20 },
                aiAutomation:         { name: "AI & Automation",       weight: 0.20 },
                userAdoption:         { name: "User Adoption",         weight: 0.20 },
                changeReadiness:      { name: "Change Readiness",      weight: 0.20 },
                dataAnalytics:        { name: "Data & Analytics",      weight: 0.10 },
                strategicAlignment:   { name: "Strategic Alignment",   weight: 0.10 }
            },
            financial: {
                invoiceProcessing: { manualLow: 15, manualHigh: 26, manualMid: 18, automatedLow: 1.45, automatedHigh: 4, automatedMid: 3, source: "APQC/IOFM 2024-25" },
                staffing:          { worldClass: 42.79, typical: 60.6, source: "Hackett Group 2026" },
                platformCosts:     { current: 0.005, modern: 0.004, source: "SpendMatters 2024-25" },
                maverickPremium:   { current: 0.03, modern: 0.007, source: "Industry standard" },
                discountCapture:   { manual: 0.58, automated: 0.90, discountRate: 0.02, source: "IOFM/Rossum 2024-25" },
                implementation:    { softwareMultiplier: 1.0, consultingMultiplier: { small: 0.5, mid: 0.75, large: 1.0 }, changeManagement: 0.20, source: "SpendMatters/ProcureDesk" },
                roi:               { benchmarkRange: "300-500%", paybackMonths: "12-18", source: "ProcureDesk validation" },
                scenarios: {
                    conservative: { label: "Conservative (25th Percentile)", description: "Assumes slower adoption, more implementation challenges, and conservative benefit capture. Appropriate for organizations with limited change management experience or complex legacy environments.", year1: 0.50, labor: 0.50, invoice: 0.60, maverick: 0.25, discount: 0.15 },
                    likely:       { label: "Likely (Median Improvement)",     description: "Based on typical outcomes across 500+ implementations. Assumes standard adoption curve and moderate change management effectiveness.",                                                     year1: 0.70, labor: 0.70, invoice: 0.80, maverick: 0.50, discount: 0.25 },
                    optimistic:   { label: "Optimistic (75th Percentile)",    description: "Achievable with strong executive sponsorship, dedicated change management, and high user adoption. Reflects best-in-class implementation outcomes.",                                        year1: 0.85, labor: 0.85, invoice: 0.90, maverick: 0.75, discount: 0.35 }
                }
            }
        };

        // ============================================
        // QUESTIONS
        // ============================================
        const QUESTIONS = [
            // DIMENSION 1: PLATFORM ARCHITECTURE
            {
                id: "q1_platform_situation", dimension: "platformArchitecture",
                text: "Which best describes your current procurement technology situation?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.platformMaturity.avg, text: val >= 70 ? "Strong platform foundation. You're ahead of 69% of organizations still at developing or immature stages." : val >= 40 ? "Typical platform maturity. 35% of organizations are at this developing stage." : "Platform consolidation opportunity. 34% of organizations face similar fragmentation challenges.", source: BENCHMARKS.industryAverages.platformMaturity.source }),
                options: [
                    { value: 100, label: "Unified S2P Platform",   description: "Single integrated platform covering sourcing through payment" },
                    { value: 75,  label: "Connected Best-of-Breed", description: "Multiple specialized tools with strong integrations" },
                    { value: 45,  label: "Partially Integrated",    description: "Some systems connected, others operate independently" },
                    { value: 20,  label: "Fragmented/Manual",       description: "Disconnected systems with significant manual processes" }
                ],
                branches: { 100: [], 75: ["q1b_integration_count"], 45: ["q1b_integration_count"], 20: ["q1c_primary_gaps"] }
            },
            {
                id: "q1b_integration_count", dimension: "platformArchitecture",
                text: "How many separate systems are involved in your procurement processes?",
                type: "slider", min: 2, max: 15, default: 6, unit: " systems",
                condition: (answers) => [75, 45].includes(answers.q1_platform_situation),
                positionLogic: (val) => ({ score: Math.max(0, 100 - (val * 7)), avgScore: Math.max(0, 100 - (BENCHMARKS.industryAverages.integrationCount.avg * 7)), text: val <= 4 ? "Well-consolidated architecture. You have fewer integration points than 70% of organizations." : val <= 8 ? "Typical integration complexity. 54% of organizations cite this as a barrier to AI adoption." : "High integration complexity. This significantly increases deployment risk and maintenance burden.", source: BENCHMARKS.industryAverages.integrationCount.source })
            },
            {
                id: "q1c_primary_gaps", dimension: "platformArchitecture",
                text: "Which capability gap is most critical to address?",
                type: "options",
                condition: (answers) => answers.q1_platform_situation === 20,
                positionLogic: (val) => ({ score: 25, avgScore: BENCHMARKS.industryAverages.platformMaturity.avg, text: "Significant platform modernization opportunity. Addressing this gap is typically the first step in transformation.", source: "IDC 2025: Modular ecosystems overtaking monolithic suites" }),
                options: [
                    { value: 25, label: "Sourcing & Supplier Management", description: "Need better supplier discovery, evaluation, and management" },
                    { value: 26, label: "Contract Management",            description: "Need centralized contract repository and compliance tracking" },
                    { value: 27, label: "Procurement & Requisitions",     description: "Need streamlined purchasing and approval workflows" },
                    { value: 28, label: "AP & Invoice Processing",        description: "Need automated invoice matching and payment processing" }
                ]
            },
            // DIMENSION 2: AI & AUTOMATION
            {
                id: "q2_ai_status", dimension: "aiAutomation",
                text: "What best describes your AI adoption in procurement?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.aiAdoption.avg, text: val >= 80 ? "AI leader. You're among the 20-30% with production AI deployment." : val >= 50 ? "Active AI journey. You're part of the 32% piloting or 41% planning AI initiatives." : "AI exploration phase. Only 9% of organizations have no GenAI activity - time to accelerate.", source: "Hackett 2026: 20-30% production, 32% piloting, 41% planning, 9% none" }),
                options: [
                    { value: 100, label: "Agentic AI in Production", description: "Autonomous AI agents handling workflows end-to-end" },
                    { value: 80,  label: "GenAI in Production",       description: "Using AI for contract analysis, spend insights, supplier discovery" },
                    { value: 55,  label: "Actively Piloting",         description: "Testing AI capabilities in controlled scenarios" },
                    { value: 30,  label: "Planning/Exploring",        description: "Evaluating AI options, building roadmap" },
                    { value: 10,  label: "Not Started",               description: "No current AI initiatives in procurement" }
                ],
                branches: { 100: ["q2a_agentic_scope"], 80: ["q2b_genai_use_cases"], 55: [], 30: ["q2d_ai_barriers"], 10: ["q2d_ai_barriers"] }
            },
            {
                id: "q2a_agentic_scope", dimension: "aiAutomation",
                text: "Which processes have autonomous AI agents deployed?",
                type: "multiselect",
                condition: (answers) => answers.q2_ai_status === 100,
                positionLogic: (val) => ({ score: Math.min(85 + val.length * 3, 100), avgScore: 25, text: `You have ${val.length} agentic use cases deployed. 86% of leaders plan to expand AI agents to tail-spend management.`, source: "Hackett 2026 p.11: 86% likely to use AI agents for tail spend" }),
                options: [
                    { value: "tail_spend",         label: "Tail Spend Management" },
                    { value: "invoice_processing", label: "Invoice Processing" },
                    { value: "supplier_comms",     label: "Supplier Communications" },
                    { value: "contract_analysis",  label: "Contract Analysis" },
                    { value: "spend_analytics",    label: "Spend Analytics" }
                ]
            },
            {
                id: "q2b_genai_use_cases", dimension: "aiAutomation",
                text: "Which GenAI use cases are in production?",
                type: "multiselect",
                condition: (answers) => answers.q2_ai_status === 80,
                positionLogic: (val) => ({ score: 70 + Math.min(val.length * 6, 30), avgScore: 68, text: `You have ${val.length} GenAI use cases live. 68% of organizations have multiple GenAI applications deployed.`, source: "IDC P2P 2025 p.2: 68% deployed multiple GenAI apps" }),
                options: [
                    { value: "contract_summary",   label: "Contract Summarization" },
                    { value: "supplier_discovery", label: "Supplier Discovery" },
                    { value: "spend_analysis",     label: "Spend Analysis" },
                    { value: "risk_assessment",    label: "Risk Assessment" },
                    { value: "chatbot",            label: "Procurement Chatbot" }
                ]
            },
            {
                id: "q2d_ai_barriers", dimension: "aiAutomation",
                text: "What is the primary barrier to AI adoption?",
                type: "options",
                condition: (answers) => [30, 10].includes(answers.q2_ai_status),
                positionLogic: (val) => ({ score: 25, avgScore: BENCHMARKS.industryAverages.aiAdoption.avg, text: "This is a common barrier. Addressing it is key to joining the 75%+ now using AI features.", source: "Hackett 2026: Top AI adoption barriers" }),
                options: [
                    { value: 25, label: "Data Quality Issues",    description: "Insufficient or poor quality data (62% cite this)" },
                    { value: 26, label: "Integration Complexity", description: "Difficult to connect AI with existing systems (54% cite this)" },
                    { value: 27, label: "Change Management",      description: "Organizational resistance or lack of skills (48% cite this)" },
                    { value: 28, label: "Budget/ROI Uncertainty", description: "Unclear business case or insufficient funding" }
                ]
            },
            {
                id: "q3_invoice_automation", dimension: "aiAutomation",
                text: "What percentage of invoices are processed through touchless automation?",
                type: "slider", min: 0, max: 100, default: 40, unit: "%",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.invoiceAutomation.avg, text: val >= 80 ? "Excellent automation. You're achieving the 80-90% reduction benchmarks." : val >= 50 ? "Good progress. APQC data shows potential to reach 80-90% automation." : "Significant opportunity. Manual processing costs $15-26/invoice vs $1.45-4 automated.", source: BENCHMARKS.industryAverages.invoiceAutomation.source })
            },
            // DIMENSION 3: USER ADOPTION
            {
                id: "q4_spend_under_management", dimension: "userAdoption",
                text: "What percentage of addressable spend is under procurement management?",
                type: "slider", min: 20, max: 100, default: 60, unit: "%",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.spendUnderMgmt.avg, text: val >= 90 ? "Best-in-Class performance. You've achieved the 91.7% BIC benchmark." : val >= 70 ? `Above average. The gap to Best-in-Class (91.7%) represents ${Math.round((91.7 - val) * 0.4)}% potential savings on the gap.` : `Below the 61.1% industry average. Closing this gap can unlock significant savings on indirect spend.`, source: BENCHMARKS.industryAverages.spendUnderMgmt.source })
            },
            {
                id: "q5_maverick_spend", dimension: "userAdoption",
                text: "What is your estimated maverick (off-contract) spend percentage?",
                type: "slider", min: 0, max: 40, default: 15, unit: "%",
                positionLogic: (val) => ({ score: Math.max(0, 100 - (val * 2.5)), avgScore: Math.max(0, 100 - (BENCHMARKS.industryAverages.maverickSpend.avg * 2.5)), text: val <= 5 ? "Excellent compliance. You're approaching the 1.8% median maverick benchmark." : val <= 15 ? "Typical maverick levels. Each percentage point represents ~3% premium on that spend." : "High maverick spend. 38% of businesses rank eliminating this as a top priority.", source: BENCHMARKS.industryAverages.maverickSpend.source })
            },
            {
                id: "q6_user_satisfaction", dimension: "userAdoption",
                text: "How would you rate end-user satisfaction with procurement systems?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: 55, text: val >= 75 ? "Strong user satisfaction. Leaders achieve 96% retention through great UX." : val >= 45 ? "Moderate satisfaction. Improving UX directly increases adoption and reduces maverick spend." : "User experience needs attention. Poor UX is a key driver of maverick spending.", source: "Forrester 2024: Leader retention at 96%" }),
                options: [
                    { value: 100, label: "Excellent (NPS 50+)", description: "Users actively advocate for the system" },
                    { value: 75,  label: "Good (NPS 20-49)",    description: "Positive experience with minor complaints" },
                    { value: 45,  label: "Neutral (NPS 0-19)", description: "System tolerated but not embraced" },
                    { value: 20,  label: "Poor (NPS < 0)",      description: "Users avoid or work around the system" }
                ]
            },
            // DIMENSION 4: CHANGE READINESS
            {
                id: "q7_executive_sponsorship", dimension: "changeReadiness",
                text: "What level of executive sponsorship exists for procurement transformation?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.changeReadiness.avg, text: val >= 80 ? "Strong executive backing. You're in the 25% with mature change programs." : val >= 50 ? "Moderate support. Strengthening sponsorship is critical - 62% exceed budgets without it." : "Limited sponsorship. This is the #1 risk factor for implementation success.", source: BENCHMARKS.industryAverages.changeReadiness.source }),
                options: [
                    { value: 100, label: "Strong C-Suite Champion", description: "Active sponsor with budget authority and visibility" },
                    { value: 70,  label: "Moderate Support",        description: "Executive awareness and verbal support" },
                    { value: 40,  label: "Limited Engagement",      description: "Executive aware but not actively involved" },
                    { value: 15,  label: "No Sponsorship",          description: "Initiative driven bottom-up without executive buy-in" }
                ]
            },
            {
                id: "q8_concurrent_initiatives", dimension: "changeReadiness",
                text: "How many major change initiatives is your organization currently managing?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: 50, text: val >= 70 ? "Good change capacity. Procurement transformation has clear bandwidth." : val >= 40 ? "Moderate competition. Careful prioritization will be important." : "Change overload risk. 90% of CPOs expect 2025 to be more challenging.", source: "Ardent 2025: 90% expect more challenging environment" }),
                options: [
                    { value: 100, label: "0-1 Major Initiative", description: "Procurement transformation has clear focus" },
                    { value: 65,  label: "2-3 Initiatives",      description: "Some competing priorities but manageable" },
                    { value: 35,  label: "4-5 Initiatives",      description: "Significant competition for resources" },
                    { value: 15,  label: "6+ Initiatives",       description: "Organization experiencing change fatigue" }
                ]
            },
            {
                id: "q9_business_case", dimension: "changeReadiness",
                text: "What is the current state of your transformation business case?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: 50, text: val >= 80 ? "Strong business case. You're ready to execute." : val >= 50 ? "Moderate business case. Recommend quantifying financial impact to build executive sponsorship." : "Early stage business case. Quantified ROI significantly improves approval likelihood.", source: "Deloitte: 62% exceed budget without quantified business case" }),
                options: [
                    { value: 100, label: "Approved with Budget", description: "Quantified ROI approved, budget allocated" },
                    { value: 70,  label: "Quantified Case",      description: "Detailed ROI analysis, awaiting approval" },
                    { value: 40,  label: "Conceptual Case",      description: "High-level benefits identified, not quantified" },
                    { value: 15,  label: "No Business Case",     description: "Benefits not yet documented" }
                ]
            },
            // DIMENSION 5: DATA & ANALYTICS
            {
                id: "q10_data_quality", dimension: "dataAnalytics",
                text: "How would you rate your procurement data quality?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.dataQuality.avg, text: val >= 70 ? "Good data foundation. You've overcome the barrier cited by 62% of organizations." : val >= 40 ? "Typical data quality. You're among the 62% facing data challenges for AI adoption." : "Data quality is a critical barrier. Fix this before major platform investments.", source: BENCHMARKS.industryAverages.dataQuality.source }),
                options: [
                    { value: 100, label: "Excellent", description: "Clean, standardized data with active governance" },
                    { value: 70,  label: "Good",      description: "Generally reliable with some inconsistencies" },
                    { value: 40,  label: "Fair",      description: "Usable but requires significant cleansing" },
                    { value: 15,  label: "Poor",      description: "Significant quality issues blocking analytics" }
                ],
                branches: { 100: [], 70: [], 40: ["q10b_data_issues"], 15: ["q10b_data_issues"] }
            },
            {
                id: "q10b_data_issues", dimension: "dataAnalytics",
                text: "What is your biggest data quality challenge?",
                type: "options",
                condition: (answers) => [40, 15].includes(answers.q10_data_quality),
                positionLogic: (val) => ({ score: 30, avgScore: BENCHMARKS.industryAverages.dataQuality.avg, text: "This challenge is common. Addressing data quality is prerequisite for AI success.", source: "Hackett 2026: 62% cite data quality as top AI barrier" }),
                options: [
                    { value: 30, label: "Inconsistent Supplier Master",   description: "Duplicate vendors, inconsistent naming" },
                    { value: 31, label: "Incomplete Spend Classification", description: "Unclassified or misclassified spend" },
                    { value: 32, label: "Poor Contract Metadata",         description: "Missing terms, dates, or obligations" },
                    { value: 33, label: "Fragmented Data Sources",        description: "Data spread across multiple systems" }
                ]
            },
            {
                id: "q11_analytics_maturity", dimension: "dataAnalytics",
                text: "What is your current procurement analytics capability?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: BENCHMARKS.industryAverages.analyticsMaturity.avg, text: val >= 70 ? "Advanced analytics capability. You're in the 46% with mature data management." : val >= 40 ? "Standard analytics. Advanced capabilities unlock AI potential." : "Basic analytics. This limits visibility and AI readiness.", source: BENCHMARKS.industryAverages.analyticsMaturity.source }),
                options: [
                    { value: 100, label: "Predictive/Prescriptive", description: "ML-driven forecasting and recommendations" },
                    { value: 70,  label: "Advanced Dashboards",     description: "Real-time KPIs with drill-down" },
                    { value: 40,  label: "Basic Reporting",         description: "Standard reports and simple dashboards" },
                    { value: 15,  label: "Spreadsheet-Based",       description: "Manual analysis using exports" }
                ]
            },
            // DIMENSION 6: STRATEGIC ALIGNMENT
            {
                id: "q12_strategic_priorities", dimension: "strategicAlignment",
                text: "Which strategic challenges is your organization prioritizing?",
                type: "multiselect",
                positionLogic: (val) => ({ score: Math.min(val.length * 15, 100), avgScore: 60, text: `You've identified ${val.length} strategic priorities. Multi-priority organizations capture $5-15/transaction + 5-12% maverick savings.`, source: "Aberdeen: Multi-priority organizations capture more value" }),
                options: [
                    { value: "cost_reduction",     label: "Cost Reduction" },
                    { value: "process_efficiency", label: "Process Efficiency" },
                    { value: "spend_visibility",   label: "Spend Visibility" },
                    { value: "supplier_risk",      label: "Supplier Risk" },
                    { value: "compliance",         label: "Compliance" },
                    { value: "ai_adoption",        label: "AI Adoption" },
                    { value: "sustainability",     label: "ESG/Sustainability" },
                    { value: "working_capital",    label: "Working Capital" }
                ]
            },
            {
                id: "q13_decision_timeline", dimension: "strategicAlignment",
                text: "What is your timeline for platform investment decisions?",
                type: "options",
                positionLogic: (val) => ({ score: val, avgScore: 50, text: val >= 70 ? "Active evaluation timeline. You're ready to move forward." : val >= 40 ? "Standard timeline. Many organizations are accelerating due to AI urgency." : "Longer timeline. 57% of CPOs cite great uncertainty - planning is wise.", source: "Ardent 2025: 57% cite great uncertainty (up from 36%)" }),
                options: [
                    { value: 100, label: "< 3 months",  description: "Actively evaluating, decision imminent" },
                    { value: 70,  label: "3-6 months",  description: "In evaluation process" },
                    { value: 40,  label: "6-12 months", description: "Planning stages" },
                    { value: 15,  label: "12+ months",  description: "Long-term consideration" }
                ]
            }
        ];

        // ============================================
        // HELPERS
        // ============================================
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            const div = document.createElement('div');
            div.textContent = String(text);
            return div.innerHTML;
        }

        // ============================================
        // APP
        // ============================================
        const App = {
            state: {
                page: 'landing',
                currentQuestionIndex: 0,
                answers: {},
                companyContext: { industry: 'Manufacturing', companySize: '$1B-$5B', geography: 'North America', annualSpend: 450000000 },
                selectedScenario: 'likely',
                showMethodology: false
            },

            init() { this.render(); },

            getVisibleQuestions() {
                return QUESTIONS.filter(q => !q.condition || q.condition(this.state.answers));
            },

            render() {
                const app = document.getElementById('main-content');
                switch(this.state.page) {
                    case 'landing':    app.innerHTML = this.renderLanding();    break;
                    case 'assessment': app.innerHTML = this.renderAssessment(); break;
                    case 'context':    app.innerHTML = this.renderContext();    break;
                    case 'results':    app.innerHTML = this.renderResults();    break;
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
  
            // ==================== LANDING ====================
            renderLanding() {
                return `
                    <div class="landing-page fade-in">
                        <div class="landing-header">
                            <div class="free-badge">✦ FREE ASSESSMENT</div>
                            <h1>Procurement Platform Readiness Assessment</h1>
                            <p>Discover your organization's transformation readiness and uncover opportunities worth millions in savings</p>
                        </div>
                        <div class="features-section container">
                            <div class="feature-card"><div class="feature-icon">📊</div><div class="feature-content"><h3>6-Dimension Analysis</h3><p>Comprehensive evaluation across platform health, AI maturity, adoption, and more</p></div></div>
                            <div class="feature-card"><div class="feature-icon">💡</div><div class="feature-content"><h3>Real-Time Insights</h3><p>Get instant benchmarks and personalized insights as you answer each question</p></div></div>
                            <div class="feature-card"><div class="feature-icon">💰</div><div class="feature-content"><h3>Financial Impact Analysis</h3><p>Quantified ROI projections with three scenarios and board-ready business case</p></div></div>
                            <div class="stats-bar">
                                <div class="stat-item"><div class="stat-value">${BENCHMARKS.meta.timeEstimate}</div><div class="stat-label">Minutes</div></div>
                                <div class="stat-item"><div class="stat-value">${BENCHMARKS.meta.questionRange}</div><div class="stat-label">Questions</div></div>
                                <div class="stat-item"><div class="stat-value">${BENCHMARKS.meta.sampleSize}</div><div class="stat-label">Benchmarked Orgs</div></div>
                            </div>
                            <button type="button" class="start-btn" onclick="App.startAssessment()">Start Assessment →</button>
                            <div style="margin-top:1rem;text-align:center;">
                                <div class="quality-badges" style="justify-content:center;">
                                    <span class="badge badge-success">✓ Data Quality: ${BENCHMARKS.meta.dataQualityScore}/10</span>
                                    <span class="badge badge-primary">✓ 100% Verified Sources</span>
                                    <span class="badge badge-success">✓ Tier-1 Analyst Data</span>
                                </div>
                            </div>
                        </div>
                    </div>`;
            },

            // ==================== ASSESSMENT ====================
            renderAssessment() {
                const visibleQuestions = this.getVisibleQuestions();
                const question = visibleQuestions[this.state.currentQuestionIndex];
                const progress = ((this.state.currentQuestionIndex + 1) / visibleQuestions.length) * 100;
                const dimensionOrder = ['platformArchitecture','aiAutomation','userAdoption','changeReadiness','dataAnalytics','strategicAlignment'];
                const currentDimIndex = dimensionOrder.indexOf(question.dimension);
                const currentAnswer = this.state.answers[question.id];
                let positionData = null;
                if (currentAnswer !== undefined && question.positionLogic) positionData = question.positionLogic(currentAnswer);

                return `
                    <div class="container fade-in">
                        <div class="progress-container">
                            <div class="progress-header">
                                <span>Question ${this.state.currentQuestionIndex + 1} of ${visibleQuestions.length}</span>
                                <span>${Math.round(progress)}% Complete</span>
                            </div>
                            <div class="progress-bar"><div class="progress-fill" style="width:${progress}%"></div></div>
                            <div class="dimension-indicators">
                                ${dimensionOrder.map((dim, i) => `<div class="dimension-dot ${i===currentDimIndex?'active':''} ${i<currentDimIndex?'completed':''}"><div class="dot"></div><span>${BENCHMARKS.dimensions[dim].name.split(' ')[0]}</span></div>`).join('')}
                            </div>
                        </div>
                        <div class="question-card">
                            <div class="question-meta">
                                <span class="question-dimension">${BENCHMARKS.dimensions[question.dimension].name}</span>
                                <span class="question-number">Q${this.state.currentQuestionIndex + 1}</span>
                            </div>
                            <h2 class="question-text" id="question-text">${question.text}</h2>
                            ${this.renderQuestionInput(question)}
                        </div>
                        ${positionData ? this.renderPositionBox(positionData) : ''}
                        <div class="nav-buttons">
                            <button type="button" class="btn btn-secondary" ${this.state.currentQuestionIndex === 0 ? 'style="visibility:hidden"' : ''} onclick="App.prevQuestion()">← Back</button>
                            <button type="button" class="btn btn-primary" onclick="App.nextQuestion()" ${!this.isAnswered(question) ? 'disabled' : ''}>
                                ${this.state.currentQuestionIndex === visibleQuestions.length - 1 ? 'Continue →' : 'Next →'}
                            </button>
                        </div>
                    </div>`;
            },

            renderPositionBox(positionData) {
                const isAboveAvg = (positionData.score - positionData.avgScore) > 0;
                return `
                    <div class="your-position-box fade-in">
                        <div class="position-header"><span class="position-icon">💡</span><span class="position-label">YOUR POSITION</span></div>
                        <div class="position-text">${positionData.text}</div>
                        <div class="position-scores">
                            <div class="score-item"><div class="score-value ${isAboveAvg?'highlight':''}">${Math.round(positionData.score)}</div><div class="score-label">Your Score</div></div>
                            <div class="score-item"><div class="score-value">${Math.round(positionData.avgScore)}</div><div class="score-label">Industry Avg</div></div>
                        </div>
                        <div class="benchmark-source">📊 ${positionData.source}</div>
                    </div>`;
            },

            renderQuestionInput(question) {
                const currentAnswer = this.state.answers[question.id];

                switch (question.type) {
                    case 'options':
                        return `
                            <div class="options-grid" role="radiogroup" aria-labelledby="question-text">
                                ${question.options.map((opt, idx) => `
                                    <label class="option ${currentAnswer === opt.value ? 'selected' : ''}">
                                        <input type="radio" name="${question.id}" value="${opt.value}" ${currentAnswer === opt.value ? 'checked' : ''} onchange="App.selectOption('${question.id}', ${opt.value})" class="sr-only" aria-describedby="opt-desc-${question.id}-${idx}">
                                        <div class="option-radio" aria-hidden="true"></div>
                                        <div class="option-content">
                                            <div class="option-label">${opt.label}</div>
                                            <div class="option-description" id="opt-desc-${question.id}-${idx}">${opt.description}</div>
                                        </div>
                                    </label>`).join('')}
                            </div>`;

                    case 'slider':
                        const sliderValue = currentAnswer !== undefined ? currentAnswer : question.default;
                        return `
                            <div class="slider-container">
                                <div class="slider-header">
                                    <span>Your Answer</span>
                                    <span class="slider-value" data-slider="${question.id}" aria-live="polite">${sliderValue}<span class="slider-unit">${question.unit}</span></span>
                                </div>
                                <input type="range"
                                       min="${question.min}"
                                       max="${question.max}"
                                       value="${sliderValue}"
                                       aria-labelledby="question-text"
                                       aria-valuemin="${question.min}"
                                       aria-valuemax="${question.max}"
                                       aria-valuenow="${sliderValue}"
                                       aria-valuetext="${sliderValue}${question.unit}"
                                       oninput="App.updateSliderLive('${question.id}', this.value, '${question.unit}')"
                                       onchange="App.updateSlider('${question.id}', this.value)">
                                <div class="slider-labels">
                                    <span>${question.min}${question.unit}</span>
                                    <span>${question.max}${question.unit}</span>
                                </div>
                            </div>`;

                    case 'multiselect':
                        const selected = currentAnswer || [];
                        return `
                            <div class="checkbox-grid" role="group" aria-labelledby="question-text">
                                ${question.options.map(opt => `
                                    <label class="checkbox-option ${selected.includes(opt.value) ? 'selected' : ''}">
                                        <input type="checkbox" name="${question.id}" value="${opt.value}" ${selected.includes(opt.value) ? 'checked' : ''} onchange="App.toggleMultiSelect('${question.id}', '${opt.value}')" class="sr-only">
                                        <div class="checkbox-box" aria-hidden="true"></div>
                                        <span>${opt.label}</span>
                                    </label>`).join('')}
                            </div>`;
                }
            },

            // ==================== CONTEXT PAGE ====================
            renderContext() {
                const ctx = this.state.companyContext;
                return `
                    <div class="container fade-in">
                        <div class="question-card">
                            <div class="question-meta"><span class="question-dimension">COMPANY CONTEXT</span></div>
                            <h2 class="question-text">Quick context to personalize your report</h2>
                            <div class="context-form">
                                <div class="form-group">
                                    <label class="form-label">Industry</label>
                                    <select class="form-select" onchange="App.updateContext('industry', this.value)">
                                        ${['Manufacturing','Technology','Financial Services','Healthcare','Retail','Energy','Professional Services','Other'].map(i => `<option value="${i}" ${ctx.industry===i?'selected':''}>${i}</option>`).join('')}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Company Size (Revenue)</label>
                                    <select class="form-select" onchange="App.updateContext('companySize', this.value)">
                                        ${['$100M-$500M','$500M-$1B','$1B-$5B','$5B-$10B','>$10B'].map(s => `<option value="${s}" ${ctx.companySize===s?'selected':''}>${s}</option>`).join('')}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Geography</label>
                                    <select class="form-select" onchange="App.updateContext('geography', this.value)">
                                        ${['North America','Europe','Asia Pacific','Latin America','Middle East/Africa','Global'].map(g => `<option value="${g}" ${ctx.geography===g?'selected':''}>${g}</option>`).join('')}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <div class="spend-display">
                                        <label class="form-label">Annual Procurement Spend</label>
                                        <span class="spend-value" id="spendDisplay">$${(ctx.annualSpend/1000000).toFixed(0)}M</span>
                                    </div>
                                    <input type="range"
                                           min="50000000" max="2000000000" step="10000000"
                                           value="${ctx.annualSpend}"
                                           oninput="document.getElementById('spendDisplay').textContent='$'+Math.round(parseInt(this.value)/1000000)+'M'"
                                           onchange="App.updateContext('annualSpend', parseInt(this.value))">
                                    <div class="slider-labels"><span>$50M</span><span>$2000M</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="nav-buttons">
                            <button type="button" class="btn btn-secondary" onclick="App.backToAssessment()">← Back</button>
                            <button type="button" class="btn btn-primary" onclick="GFModal.open()">See Results →</button>
                        </div>
                    </div>`;
            },

            // ==================== RESULTS PAGE ====================
            renderResults() {
                const results = this.calculateResults();
                const financial = this.calculateFinancials();
                const matrix = this.calculateMatrix(results.dimensionScores);
                const recommendations = this.generateRecommendations(results.dimensionScores, financial);
                const scenario = this.state.selectedScenario;

                return `
                    <div class="container fade-in">
                        <div class="results-header">
                            <h2>Your Procurement Platform Readiness Assessment</h2>
                            <div class="score-display">
                                <div class="score-circle"><span class="score-number">${results.overallScore}</span><span class="score-max">/ 100</span></div>
                                <div class="readiness-badge">
                                    <div class="readiness-label">Readiness Level</div>
                                    <div class="readiness-level">${results.readiness.level}</div>
                                    <div class="readiness-description">${results.readiness.description}</div>
                                </div>
                            </div>
                        </div>

                        <div class="results-card">
                            <h3>📊 Key Metrics</h3>
                            <div class="metrics-grid">
                                <div class="metric-item"><div class="metric-value positive">${this.formatCurrency(financial[scenario].annualSavings)}</div><div class="metric-label">Annual Savings</div><div class="metric-context">${BENCHMARKS.financial.scenarios[scenario].label.split(' ')[0]} scenario</div></div>
                                <div class="metric-item"><div class="metric-value">${financial[scenario].paybackMonths!==null?financial[scenario].paybackMonths+' mo':'N/A'}</div><div class="metric-label">Payback Period</div><div class="metric-context">${financial[scenario].paybackMonths!==null?'vs '+BENCHMARKS.financial.roi.paybackMonths+' mo benchmark':'Already optimized'}</div></div>
                                <div class="metric-item"><div class="metric-value positive">${financial[scenario].threeYearROI}%</div><div class="metric-label">3-Year ROI</div><div class="metric-context">vs ${BENCHMARKS.financial.roi.benchmarkRange} benchmark</div></div>
                                <div class="metric-item"><div class="metric-value">${results.percentile}th</div><div class="metric-label">Percentile</div><div class="metric-context">vs ${BENCHMARKS.meta.sampleSize} orgs</div></div>
                            </div>
                        </div>

                        <div class="results-card">
                            <h3>🎯 Dimension Analysis</h3>
                            <div class="dimension-grid">
                                ${Object.entries(results.dimensionScores).map(([key,score]) => {
                                    const config = BENCHMARKS.dimensions[key];
                                    const sc = score>=70?'high':score>=50?'medium':score>=30?'low':'critical';
                                    const pct = this.getPercentile(score);
                                    return `<div class="dimension-item">
                                        <div class="dimension-header"><span class="dimension-name">${config.name}</span><span class="dimension-score ${sc}">${Math.round(score)}</span></div>
                                        <div class="dimension-bar"><div class="dimension-bar-fill ${sc}" style="width:${score}%"></div></div>
                                        <div class="dimension-meta"><span>${pct.label} (${pct.percentile}th percentile)</span><span>Weight: ${config.weight*100}%</span></div>
                                        <div class="dimension-benchmark">${this.getDimensionBenchmarkContext(key,score)}</div>
                                    </div>`;
                                }).join('')}
                            </div>
                        </div>

                        <div class="results-card">
                            <h3>💰 Financial Analysis</h3>
                            <div class="scenario-selector">
                                <label for="scenarioDropdown">Financial Projection Scenario:</label>
                                <select class="scenario-dropdown" id="scenarioDropdown" onchange="App.selectScenario(this.value)">
                                    ${Object.entries(BENCHMARKS.financial.scenarios).map(([key,s])=>`<option value="${key}" ${scenario===key?'selected':''}>${s.label}</option>`).join('')}
                                </select>
                                <div class="scenario-description">${BENCHMARKS.financial.scenarios[scenario].description}</div>
                            </div>
                            <div class="scenario-tabs">
                                ${['conservative','likely','optimistic'].map(type=>`<div class="scenario-tab ${scenario===type?'active':''}" onclick="App.selectScenario('${type}')"><div class="scenario-tab-name">${type.charAt(0).toUpperCase()+type.slice(1)}</div><div class="scenario-tab-value">${this.formatCurrency(financial[type].annualSavings)}/yr</div></div>`).join('')}
                            </div>
                            <div class="breakdown-list">
                                ${Object.entries(financial[scenario].breakdown).map(([key,value])=>`<div class="breakdown-item"><span>${key}</span><span class="breakdown-value">${this.formatCurrency(value)}</span></div>`).join('')}
                                <div class="breakdown-item"><span>Total Annual Savings</span><span class="breakdown-value">${this.formatCurrency(financial[scenario].annualSavings)}</span></div>
                            </div>
                        </div>

                        <div class="results-card">
                            <h3>🧭 Transformation Strategy</h3>
                            <div class="matrix-container">
                                <div class="matrix-visual">
                                    <div class="matrix-quadrant top-left">Transform<br>Foundation</div>
                                    <div class="matrix-quadrant top-right">Accelerate</div>
                                    <div class="matrix-quadrant bottom-left">Prepare<br>& Plan</div>
                                    <div class="matrix-quadrant bottom-right">Optimize</div>
                                    <div class="matrix-dot" style="left:${matrix.x}%;bottom:${matrix.y}%"></div>
                                </div>
                                <div class="matrix-strategy">
                                    <h4>${matrix.strategy.name}</h4>
                                    <p>${matrix.strategy.description}</p>
                                    <div class="strategy-detail"><div class="strategy-detail-label">Priority</div><div>${matrix.strategy.priority}</div></div>
                                    <div class="strategy-detail"><div class="strategy-detail-label">Timeline</div><div>${matrix.strategy.timeline}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="results-card">
                            <h3>✅ Prioritized Recommendations</h3>
                            <div class="recommendation-list">
                                ${recommendations.map(rec=>`
                                    <div class="recommendation-item ${rec.type}">
                                        <div class="recommendation-header"><span class="recommendation-title">${rec.title}</span><span class="recommendation-priority">Priority ${rec.priority}</span></div>
                                        <div class="recommendation-text">${rec.text}</div>
                                        <div class="recommendation-meta"><span>⏱️ ${rec.timeline}</span><span>📈 ${rec.impact}</span></div>
                                    </div>`).join('')}
                            </div>
                        </div>

                        <div class="legal-disclaimer">
                            <h4>⚠️ Important Disclaimer</h4>
                            <p><strong>Financial projections are estimates only.</strong> Results shown are based on industry benchmarks from:</p>
                            <ul><li>The Hackett Group (2026), Ardent Partners (2025), IDC MarketScape (2025)</li><li>APQC, IOFM, SpendMatters, ProcureDesk (2024-2025)</li></ul>
                            <p>Actual outcomes may vary significantly based on your organization's:</p>
                            <ul><li>Current process maturity and data quality</li><li>Change management effectiveness and user adoption rates</li><li>Spend complexity and supplier base characteristics</li><li>Implementation approach and organizational commitment</li></ul>
                            <p style="margin-top:0.75rem;margin-bottom:0;">This assessment is a planning tool, not a guarantee of future performance. Consult with implementation specialists for organisation-specific projections.</p>
                        </div>

                        <div class="attribution-section">
                            <div class="attribution-header">📚 Benchmark Data Sources</div>
                            <p style="font-size:0.85rem;color:var(--gray-600);">Assessment benchmarks validated against Tier-1 industry research:</p>
                            <div class="source-grid">${BENCHMARKS.sources.primary.map(s=>`<div class="source-item"><div class="source-name">${s.name}</div><div class="source-report">${s.report} (${s.sample})</div></div>`).join('')}</div>
                            <div class="quality-badges">
                                <span class="badge badge-success">✓ Data Quality: 9.5/10</span>
                                <span class="badge badge-success">✓ 100% Verified</span>
                                <span class="badge badge-primary">✓ 2024-2026 Data</span>
                            </div>
                            <button type="button" class="methodology-toggle" onclick="App.toggleMethodology()">${this.state.showMethodology?'▼':'▶'} How We Benchmark (Methodology)</button>
                            <div class="methodology-content ${this.state.showMethodology?'visible':''}">
                                <h4>Scoring Methodology</h4>
                                <p>Your readiness score (0-100) is calculated across six dimensions with weights based on transformation impact:</p>
                                <ul style="font-size:0.85rem;margin-bottom:1rem;">
                                    <li><strong>Platform Architecture (20%)</strong> – Integration maturity and data flow</li>
                                    <li><strong>AI & Automation (20%)</strong> – AI adoption and invoice automation</li>
                                    <li><strong>User Adoption (20%)</strong> – Spend under management and compliance</li>
                                    <li><strong>Change Readiness (20%)</strong> – Executive sponsorship and capacity</li>
                                    <li><strong>Data & Analytics (10%)</strong> – Data quality and analytics maturity</li>
                                    <li><strong>Strategic Alignment (10%)</strong> – Priorities and timeline</li>
                                </ul>
                                <h4>Percentile Thresholds</h4>
                                <div class="formula-box">≥85 = Leader (Top 10%)        - Best-in-Class
70-84 = Progressing (Top 30%) - Above Average
50-69 = Average (Median)      - Typical Organization
30-49 = Emerging (Bottom 30%) - Below Average
&lt;30 = Critical (Bottom 10%) - Significant Gaps</div>
                                <h4>Financial Model Formulas</h4>
                                <div class="formula-box">Annual Savings =
  (Current Labor Cost - Modern Labor Cost) +
  (Current Invoice Cost - Modern Invoice Cost) +
  (Current Maverick Premium - Modern Maverick Premium) +
  (Improved Discount Capture)

Where:
• Invoice Cost = Volume × ($15-26 manual → $1.45-4 automated)
• Maverick Premium = Annual Spend × (${(this.state.answers.q5_maverick_spend||15)}% × 3% → reduced %)
• Discount Capture = Eligible × 2% × (58% → 85-95%)
• ROI = (3-Year Savings - Implementation) / Implementation</div>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button type="button" class="btn btn-primary" onclick="window.print()">📥 Download Report</button>
                            <button type="button" class="btn btn-secondary" onclick="App.restart()">🔄 Retake Assessment</button>
                        </div>
                    </div>`;
            },

            // ==================== CALCULATIONS ====================
            calculateResults() {
                const a = this.state.answers;
                const d = {};

                const q1 = a.q1_platform_situation || 45;
                const q1b = a.q1b_integration_count;
                d.platformArchitecture = q1===100 ? q1 : q1b!==undefined ? (q1+Math.max(0,100-q1b*7))/2 : q1;

                const q2 = a.q2_ai_status||30; const q2a=a.q2a_agentic_scope; const q2b=a.q2b_genai_use_cases; const q3=a.q3_invoice_automation||40;
                let ai=q2; if(q2a) ai=Math.min(85+q2a.length*3,100); else if(q2b) ai=70+Math.min(q2b.length*6,30);
                d.aiAutomation = ai*0.6 + q3*0.4;

                const q4=a.q4_spend_under_management||60; const q5=a.q5_maverick_spend!==undefined?Math.max(0,100-a.q5_maverick_spend*2.5):62.5; const q6=a.q6_user_satisfaction||45;
                d.userAdoption = q4*0.4 + q5*0.3 + q6*0.3;

                const q7=a.q7_executive_sponsorship||40; const q8=a.q8_concurrent_initiatives||50; const q9=a.q9_business_case||40;
                d.changeReadiness = q7*0.4 + q8*0.3 + q9*0.3;

                const q10=a.q10_data_quality||40; const q11=a.q11_analytics_maturity||40;
                d.dataAnalytics = q10*0.55 + q11*0.45;

                const q12=a.q12_strategic_priorities||[]; const q13=a.q13_decision_timeline||40;
                d.strategicAlignment = Math.min(q12.length*15,100)*0.6 + q13*0.4;

                let overall=0; Object.entries(d).forEach(([k,v])=>{ overall+=v*BENCHMARKS.dimensions[k].weight; }); overall=Math.round(overall);

                let readiness;
                if(overall>=75) readiness={level:"Leader",description:"Ready for advanced transformation"};
                else if(overall>=55) readiness={level:"Progressing",description:"Well-positioned with targeted improvements"};
                else if(overall>=35) readiness={level:"Developing",description:"Foundation in place, growth opportunity"};
                else readiness={level:"Emerging",description:"Early-stage, foundational work required"};

                return { dimensionScores: d, overallScore: overall, readiness, percentile: Math.min(95,Math.max(10,Math.round(overall*0.9))) };
            },

            calculateFinancials() {
                const spend=this.state.companyContext.annualSpend; const mp=(this.state.answers.q5_maverick_spend||15)/100; const ic=Math.round(spend/50000); const fb=BENCHMARKS.financial; const results={};
                ['conservative','likely','optimistic'].forEach(sk=>{
                    const s=fb.scenarios[sk];
                    const cc={ platform:spend*fb.platformCosts.current, invoiceProcessing:ic*fb.invoiceProcessing.manualMid, maverick:spend*mp*fb.maverickPremium.current, discountLost:spend*0.1*fb.discountCapture.discountRate*(1-fb.discountCapture.manual) };
                    const mc={ platform:spend*fb.platformCosts.modern, invoiceProcessing:ic*fb.invoiceProcessing.automatedMid*(1-s.labor*0.3), maverick:spend*mp*(1-s.maverick)*fb.maverickPremium.modern, discountLost:spend*0.1*fb.discountCapture.discountRate*(1-fb.discountCapture.automated) };
                    const bd={ 'Platform Consolidation':cc.platform-mc.platform, 'Invoice Processing':cc.invoiceProcessing-mc.invoiceProcessing, 'Maverick Reduction':cc.maverick-mc.maverick, 'Discount Capture':cc.discountLost-mc.discountLost };
                    const ann=Object.values(bd).reduce((a,b)=>a+b,0);
                    let base; if(spend>2e9) base=4000000; else if(spend>1e9) base=3000000; else if(spend>5e8) base=1800000; else if(spend>1e8) base=900000; else base=450000;
                    const cmr=spend>1e9?0.12:spend>5e8?0.15:0.18;
                    const impl=base+(ann*s.year1*cmr); const t3y=(ann*s.year1)+(ann*0.95)+ann;
                    results[sk]={ breakdown:bd, annualSavings:ann, implementation:impl, paybackMonths:ann>0?Math.round((impl/(ann/12))*10)/10:null, threeYearROI:impl>0?Math.round(((t3y-impl)/impl)*100):0 };
                });
                return results;
            },

            calculateMatrix(d) {
                const x=(d.platformArchitecture*0.4)+(d.dataAnalytics*0.3)+(d.userAdoption*0.3);
                const y=(d.changeReadiness*0.35)+(d.strategicAlignment*0.30)+(d.aiAutomation*0.35);
                let s;
                if(x>=50&&y>=50)     s={name:"Accelerate Transformation",description:"Strong foundation with high urgency — ideal for rapid deployment",          priority:"Comprehensive S2P platform deployment",timeline:"6-12 months"};
                else if(x>=50&&y<50) s={name:"Optimize & Expand",         description:"Strong current state, lower urgency — focus on incremental value",        priority:"Targeted AI/automation features",       timeline:"12-18 months"};
                else if(x<50&&y>=50) s={name:"Transform Foundation",      description:"High urgency but gaps — build before accelerating",                      priority:"Address platform and data gaps first",  timeline:"6 + 12 months"};
                else                 s={name:"Prepare & Plan",            description:"Foundation gaps with lower urgency — strategic planning phase",          priority:"Build business case and readiness",     timeline:"18-24 months"};
                return {x:Math.round(x),y:Math.round(y),strategy:s};
            },

            generateRecommendations(d, financial) {
                const recs=[]; const dims=Object.entries(d).sort((a,b)=>a[1]-b[1]);
                dims.filter(([k,v])=>v<40).slice(0,2).forEach(([key,score],i)=>{ recs.push({priority:i+1,type:'critical',title:`Address ${BENCHMARKS.dimensions[key].name} Gap`,text:this.getRecText(key,score),timeline:'Immediate (0-3 months)',impact:'High — Required for success'}); });
                dims.filter(([k,v])=>v>=40&&v<65).slice(0,2).forEach(([key,score])=>{ recs.push({priority:recs.length+1,type:'improvement',title:`Enhance ${BENCHMARKS.dimensions[key].name}`,text:this.getRecText(key,score),timeline:'Short-term (3-6 months)',impact:'Medium-High — ROI opportunity'}); });
                const sc=this.state.selectedScenario; const top=Object.entries(financial[sc].breakdown).sort((a,b)=>b[1]-a[1])[0];
                recs.push({priority:recs.length+1,type:'leverage',title:'Financial Quick Win',text:`Focus on ${top[0].toLowerCase()} for ${this.formatCurrency(top[1])} in annual savings.`,timeline:'First 6 months',impact:this.formatCurrency(financial[sc].annualSavings)+' total potential'});
                return recs;
            },

            getRecText(dim, score) {
                const t={ platformArchitecture:score<40?"Platform consolidation is blocking AI deployment. Prioritize integration.":"Address remaining integration gaps to reach top-tier maturity.", aiAutomation:score<40?"Begin AI pilots for quick wins like contract summarization.":"Accelerate AI pilots to production.", userAdoption:score<40?"Implement supplier enablement and UX improvements.":"Focus on reducing maverick spend below 5%.", changeReadiness:score<40?"Establish change management with executive sponsorship.":"Formalize change management processes.", dataAnalytics:score<40?"Data quality remediation is prerequisite for AI.":"Invest in data quality automation.", strategicAlignment:score<40?"Conduct strategic assessment to identify priorities.":"Expand strategic scope for full ROI capture." };
                return t[dim]||"Continue improvement efforts.";
            },

            getPercentile(score) {
                if(score>=85) return {percentile:90,label:"Leader"};
                if(score>=70) return {percentile:75,label:"Progressing"};
                if(score>=50) return {percentile:50,label:"Developing"};
                if(score>=30) return {percentile:25,label:"Emerging"};
                return {percentile:10,label:"Emerging"};
            },

            getDimensionBenchmarkContext(dim, score) {
                const c={ platformArchitecture:score>=70?"🏆 Top 31% - Mature/Very Mature integration (Hackett 2026)":score>=50?"➡️ Developing stage - 35% of organizations (Hackett 2026)":"⚠️ Below 34% threshold - Immature integration (Hackett 2026)", aiAutomation:score>=70?"🏆 Among 75%+ with AI features deployed (IDC 2025)":score>=40?"➡️ Piloting/Planning phase - 73% of organizations (Hackett 2026)":"⚠️ Only 9% have no GenAI activity (Hackett 2026)", userAdoption:score>=85?"🏆 Best-in-Class: 91.7% SUM benchmark (Ardent 2025)":score>=60?"➡️ Near industry average: 61.1% (Ardent 2025)":"⚠️ Below average - significant adoption opportunity", changeReadiness:score>=70?"🏆 Among 25% with mature change programs (Hackett 2026)":score>=45?"➡️ 48% cite change management as barrier (Hackett 2026)":"⚠️ 62% exceed budgets without proper sponsorship (Deloitte)", dataAnalytics:score>=70?"🏆 Among 46% with mature data management (Hackett 2026)":score>=40?"➡️ 62% cite data quality as top AI barrier (Hackett 2026)":"⚠️ Data quality is blocking AI adoption", strategicAlignment:score>=70?"🏆 Well-aligned strategic priorities":score>=40?"➡️ 57% cite great uncertainty (Ardent 2025)":"⚠️ Strategic clarity needed for investment case" };
                return c[dim]||"";
            },

            // ==================== EVENT HANDLERS ====================
            startAssessment() { this.state.page='assessment'; this.render(); },

            selectOption(questionId, value) {
                const n=parseInt(value); if(!isNaN(n)){ this.state.answers[questionId]=n; this.render(); }
            },

            updateSlider(questionId, value) {
                const n=parseInt(value); if(!isNaN(n)){ this.state.answers[questionId]=n; this.render(); }
            },

            updateSliderLive(questionId, value, unit) {
                const n=parseInt(value); if(isNaN(n)) return;
                this.state.answers[questionId]=n;
                const display=document.querySelector('.slider-value[data-slider="'+questionId+'"]');
                if(display) display.innerHTML=n+'<span class="slider-unit">'+unit+'</span>';
                const q=QUESTIONS.find(q=>q.id===questionId);
                if(q&&q.positionLogic){
                    const pd=q.positionLogic(n); const box=document.querySelector('.your-position-box');
                    if(box){ const pt=box.querySelector('.position-text'); const sv=box.querySelector('.score-value'); if(pt) pt.textContent=pd.text; if(sv) sv.textContent=Math.round(pd.score); }
                }
            },

            toggleMultiSelect(questionId, value) {
                if(!this.state.answers[questionId]) this.state.answers[questionId]=[];
                const v=String(value).replace(/[<>"'&]/g,'');
                const idx=this.state.answers[questionId].indexOf(v);
                if(idx>-1) this.state.answers[questionId].splice(idx,1); else this.state.answers[questionId].push(v);
                this.render();
            },

            updateContext(field, value) {
                const allowed=['industry','companySize','geography','annualSpend'];
                if(!allowed.includes(field)) return;
                if(field==='annualSpend'){ const n=parseInt(value); this.state.companyContext[field]=Math.max(50000000,Math.min(10000000000,isNaN(n)?500000000:n)); }
                else { this.state.companyContext[field]=String(value); }
                this.render();
            },

            isAnswered(question) {
                const a=this.state.answers[question.id];
                if(question.type==='slider') return a!==undefined||question.default!==undefined;
                if(question.type==='multiselect') return a&&a.length>0;
                return a!==undefined;
            },

            nextQuestion() {
                const vq=this.getVisibleQuestions(); const q=vq[this.state.currentQuestionIndex];
                if(q.type==='slider'&&this.state.answers[q.id]===undefined) this.state.answers[q.id]=q.default;
                if(this.state.currentQuestionIndex<vq.length-1) this.state.currentQuestionIndex++; else this.state.page='context';
                this.render();
            },

            prevQuestion() { if(this.state.currentQuestionIndex>0){ this.state.currentQuestionIndex--; this.render(); } },
            backToAssessment() { this.state.page='assessment'; this.render(); },
            _showResults() { this.state.page='results'; this.render(); },
            selectScenario(s) { this.state.selectedScenario=s; this.render(); },
            toggleMethodology() { this.state.showMethodology=!this.state.showMethodology; this.render(); },

            restart() {
                this.state={ page:'landing', currentQuestionIndex:0, answers:{}, companyContext:{industry:'Manufacturing',companySize:'$1B-$5B',geography:'North America',annualSpend:450000000}, selectedScenario:'likely', showMethodology:false };
                this.render();
            },

            formatCurrency(v) {
                if(v>=1000000) return '$'+(v/1000000).toFixed(1)+'M';
                if(v>=1000)    return '$'+(v/1000).toFixed(0)+'K';
                return '$'+Math.round(v).toLocaleString();
            }
        };

        // ============================================
        // GRAVITY FORM MODAL CONTROLLER
        // ============================================
        const GFModal = {
            isOpen: false,
            open() {
                const overlay = document.getElementById('gfModalOverlay');
                if (!overlay) return;
                overlay.classList.add('active');
                document.body.classList.add('modal-open');
                this.isOpen = true;
                // Force reflow on iOS to ensure overlay paints correctly
                void overlay.offsetWidth;
                // Scroll modal into view (helps on mobile if page is scrolled)
                setTimeout(function(){
                    overlay.scrollTop = 0;
                    const modal = overlay.querySelector('.gf-modal');
                    if (modal) modal.scrollTop = 0;
                }, 50);
            },
            close() {
                const overlay = document.getElementById('gfModalOverlay');
                if (!overlay) return;
                overlay.classList.remove('active');
                document.body.classList.remove('modal-open');
                this.isOpen = false;
            },
            proceed() {
                // Only proceed if the modal was actually opened by the user
                if (!this.isOpen) return;
                this.close();
                App._showResults();
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            App.init();
            const overlay = document.getElementById('gfModalOverlay');
            if (overlay) {
                overlay.addEventListener('click', function(e){
                    if (e.target === this) GFModal.close();
                });
            }
        });

        if (typeof jQuery !== 'undefined') {
            jQuery(document).on('gform_confirmation_loaded', function(event, formId) {
                // Only proceed if our specific form submitted AND the modal is currently open
                if (parseInt(formId) === 344 && GFModal.isOpen) {
                    setTimeout(function(){ GFModal.proceed(); }, 1200);
                }
            });
        }
    </script>
</body>
<?php get_footer(); ?>