<?php
/*
Template Name: Tailspend Calculator
Description: Custom page template for displaying the PEP Trend Report
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Merlin ANA - Autonomous Negotiation Agent Savings Calculator</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      background: #f0f4f8;
      font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      color: #1a2b4a;
    }

    /* Header */
    .header {
      background: linear-gradient(135deg, #0a4d8c 0%, #1565c0 50%, #0d47a1 100%);
      padding: 160px 40px 80px;
      text-align: center;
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
      background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 1px, transparent 1px),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 1px, transparent 1px),
        radial-gradient(circle at 40% 80%, rgba(255,255,255,0.1) 1px, transparent 1px);
      background-size: 60px 60px, 80px 80px, 100px 100px;
      opacity: 0.5;
    }

    .header-badge {
      display: inline-block;
      padding: 10px 24px;
      background: #00c853;
      border-radius: 25px;
      font-size: 13px;
      font-weight: 600;
      color: #fff;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 24px;
      position: relative;
      z-index: 1;
    }

    .header h1 {
      font-size: 48px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 16px;
      position: relative;
      z-index: 1;
      line-height: 1.2;
    }

    .header p {
      font-size: 18px;
      color: rgba(255,255,255,0.9);
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    /* Main */
    main {
      padding: 0 40px 40px;
      max-width: 1400px;
      margin: -40px auto 0;
      position: relative;
      z-index: 2;
    }

    /* Section */
    .section {
      background: #fff;
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 32px;
    }

    .section-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 8px;
    }

    .section-header-emoji {
      font-size: 24px;
    }

    .section-header h2 {
      font-size: 20px;
      font-weight: 700;
      margin: 0;
      color: #0d47a1;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .section-subtitle {
      font-size: 14px;
      color: #64748b;
      margin-bottom: 28px;
    }

    /* Form Grid */
    .form-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    @media (max-width: 900px) {
      .form-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Form Field */
    .form-field label {
      display: block;
      font-size: 14px;
      color: #1a2b4a;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .form-field label span {
      font-weight: 400;
      color: #64748b;
    }

    .select-wrapper {
      position: relative;
    }

    .select-wrapper select {
      width: 100%;
      padding: 16px 40px 16px 16px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      color: #1a2b4a;
      font-size: 16px;
      cursor: pointer;
      appearance: none;
      outline: none;
      font-family: inherit;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .select-wrapper select:focus {
      border-color: #1565c0;
      box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
    }

    .select-wrapper svg {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      pointer-events: none;
      width: 18px;
      height: 18px;
      color: #64748b;
    }

    .input-wrapper {
      position: relative;
    }

    .input-wrapper .prefix {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 16px;
      color: #64748b;
    }

    .input-wrapper .suffix {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 14px;
      color: #94a3b8;
    }

    .input-wrapper input[type="number"] {
      width: 100%;
      padding: 16px;
      padding-left: 32px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      color: #1a2b4a;
      font-size: 16px;
      outline: none;
      font-family: inherit;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-wrapper input[type="number"]:focus {
      border-color: #1565c0;
      box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
    }

    .input-wrapper.has-suffix input {
      padding-right: 60px;
    }

    .form-field .hint {
      font-size: 12px;
      color: #94a3b8;
      margin-top: 6px;
    }

    /* Range Slider */
    .range-container {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .range-container input[type="range"] {
      flex: 1;
      accent-color: #1565c0;
      height: 6px;
    }

    .range-value {
      padding: 8px 14px;
      background: #e3f2fd;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      color: #1565c0;
      min-width: 60px;
      text-align: center;
    }

    .range-value.blue {
      background: #e0f2f1;
      color: #00897b;
    }

    /* Scenario Buttons */
    .scenario-buttons {
      display: flex;
      gap: 8px;
    }

    .scenario-btn {
      flex: 1;
      padding: 14px 8px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      color: #64748b;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      font-family: inherit;
    }

    .scenario-btn:hover {
      border-color: #1565c0;
      color: #1565c0;
    }

    .scenario-btn.active {
      background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%);
      border: none;
      color: #fff;
      font-weight: 600;
    }

    /* Categories Section */
    .categories-section {
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid #e2e8f0;
    }

    .categories-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .categories-header h3 {
      font-size: 16px;
      font-weight: 600;
      margin: 0;
      color: #1a2b4a;
    }

    .categories-header label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }

    .categories-header label input {
      accent-color: #1565c0;
      width: 18px;
      height: 18px;
    }

    .categories-header label span {
      font-size: 14px;
      color: #64748b;
    }

    .categories-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
    }

    .category-card {
      padding: 16px;
      background: #f8fafc;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
    }

    .category-card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 8px;
    }

    .category-card-header span:first-child {
      font-size: 13px;
      color: #475569;
    }

    .category-card-header span:last-child {
      font-size: 14px;
      font-weight: 600;
      color: #1565c0;
    }

    .category-card input[type="range"] {
      width: 100%;
      accent-color: #1565c0;
      display: none;
    }

    .category-card input[type="range"].visible {
      display: block;
    }

    .category-sum {
      font-size: 13px;
      margin-top: 12px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .category-sum.valid {
      color: #00897b;
    }

    .category-sum.invalid {
      color: #e53935;
    }

    .category-sum svg {
      width: 16px;
      height: 16px;
    }

    /* Calculate Button */
    .calculate-btn-wrapper {
      margin-top: 32px;
    }

    .calculate-btn {
      width: 100%;
      padding: 18px 48px;
      background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
      border: none;
      border-radius: 12px;
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(21, 101, 192, 0.3);
      transition: transform 0.2s, box-shadow 0.2s;
      font-family: inherit;
    }

    .calculate-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(21, 101, 192, 0.4);
    }

    .calculate-btn svg {
      width: 20px;
      height: 20px;
    }

    /* Modal Overlay */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-overlay.visible {
      display: flex;
    }

    .modal-content {
      background: #fff;
      border-radius: 20px;
      padding: 40px;
      max-width: 500px;
      width: 100%;
      position: relative;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
      animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-close {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 36px;
      height: 36px;
      background: #f1f5f9;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }

    .modal-close:hover {
      background: #e2e8f0;
    }

    .modal-close svg {
      width: 20px;
      height: 20px;
      color: #64748b;
    }

    .modal-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .modal-header h3 {
      font-size: 24px;
      font-weight: 700;
      color: #0d47a1;
      margin-bottom: 8px;
    }

    .modal-header p {
      font-size: 14px;
      color: #64748b;
    }

    .modal-form-group {
      margin-bottom: 20px;
    }

    .modal-form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #1a2b4a;
      margin-bottom: 8px;
    }

    .modal-form-group input[type="text"],
    .modal-form-group input[type="email"] {
      width: 100%;
      padding: 14px 16px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      font-size: 15px;
      color: #1a2b4a;
      font-family: inherit;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .modal-form-group input:focus {
      outline: none;
      border-color: #1565c0;
      box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1);
    }

    .toggle-group {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 16px;
      background: #f8fafc;
      border-radius: 10px;
      margin-bottom: 24px;
    }

    .toggle-switch {
      position: relative;
      width: 48px;
      height: 26px;
      flex-shrink: 0;
    }

    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #cbd5e1;
      border-radius: 26px;
      transition: 0.3s;
    }

    .toggle-slider:before {
      position: absolute;
      content: "";
      height: 20px;
      width: 20px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      border-radius: 50%;
      transition: 0.3s;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .toggle-switch input:checked + .toggle-slider {
      background-color: #1565c0;
    }

    .toggle-switch input:checked + .toggle-slider:before {
      transform: translateX(22px);
    }

    .toggle-label {
      font-size: 14px;
      color: #475569;
      line-height: 1.4;
    }

    .modal-submit-btn {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
      border: none;
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .modal-submit-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(21, 101, 192, 0.3);
    }

    /* Gravity Form Placeholder - WordPress will replace this */
    .gravity-form-container {
      /* Styles for when Gravity Form is loaded */
    }

    /* Results Section */
    #results-section {
      display: none;
      animation: fadeIn 0.5s ease-out;
    }

    #results-section.visible {
      display: block;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Alert Box */
    .alert-box {
      background: #e0f2f1;
      border: 1px solid #80cbc4;
      border-radius: 12px;
      padding: 16px 20px;
      display: none;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
    }

    .alert-box.visible {
      display: flex;
    }

    .alert-box svg {
      width: 20px;
      height: 20px;
      color: #00897b;
      flex-shrink: 0;
    }

    .alert-box p {
      margin: 0;
      font-size: 14px;
      color: #00695c;
    }

    .alert-box strong {
      color: #00897b;
    }

    /* Summary Cards */
    .summary-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-bottom: 32px;
    }

    .summary-card {
      border-radius: 16px;
      padding: 24px;
      position: relative;
      overflow: hidden;
    }

    .summary-card.highlight {
      background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
      color: #fff;
    }

    .summary-card.highlight::before {
      content: '';
      position: absolute;
      top: -30px;
      right: -30px;
      width: 120px;
      height: 120px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
    }

    .summary-card.default {
      background: #fff;
      border: 1px solid #e2e8f0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .summary-card svg {
      width: 24px;
      height: 24px;
    }

    .summary-card.highlight svg {
      color: rgba(255,255,255,0.8);
    }

    .summary-card .card-label {
      font-size: 14px;
      margin-top: 12px;
      margin-bottom: 4px;
    }

    .summary-card.highlight .card-label {
      color: rgba(255,255,255,0.85);
    }

    .summary-card.default .card-label {
      color: #64748b;
    }

    .summary-card .card-value {
      font-size: 32px;
      font-weight: 700;
      margin: 0;
    }

    .summary-card.highlight .card-value {
      color: #fff;
    }

    .summary-card .card-subtext {
      font-size: 13px;
      margin-top: 8px;
    }

    .summary-card.highlight .card-subtext {
      color: rgba(255,255,255,0.7);
    }

    .summary-card.default .card-subtext {
      color: #94a3b8;
    }

    .summary-card.teal .card-value { color: #00897b; }
    .summary-card.teal svg { color: #00897b; }
    .summary-card.blue .card-value { color: #1565c0; }
    .summary-card.blue svg { color: #1565c0; }
    .summary-card.cyan .card-value { color: #0097a7; }
    .summary-card.cyan svg { color: #0097a7; }

    /* Charts Row */
    .charts-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 24px;
      margin-bottom: 32px;
    }

    @media (max-width: 860px) {
      .charts-row {
        grid-template-columns: 1fr;
      }
    }

    .chart-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .chart-card h3 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #1a2b4a;
    }

    .chart-container {
      height: 280px;
      position: relative;
    }

    /* Benchmark Section */
    .benchmark-section h3 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 24px;
      color: #1a2b4a;
    }

    .benchmark-bar-container {
      position: relative;
      height: 80px;
      margin-bottom: 20px;
    }

    .benchmark-bar {
      position: absolute;
      top: 20px;
      left: 0;
      right: 0;
      height: 40px;
      background: #f1f5f9;
      border-radius: 20px;
      overflow: hidden;
    }

    .benchmark-zone {
      position: absolute;
      height: 100%;
    }

    .benchmark-zone.below {
      left: 0;
      background: rgba(229, 57, 53, 0.2);
    }

    .benchmark-zone.average {
      background: rgba(255, 193, 7, 0.3);
    }

    .benchmark-zone.above {
      background: rgba(0, 200, 83, 0.2);
    }

    .benchmark-zone.top {
      right: 0;
      background: rgba(0, 200, 83, 0.4);
    }

    .benchmark-marker {
      position: absolute;
      top: 12px;
      transform: translateX(-50%);
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 10;
    }

    .benchmark-marker-label {
      padding: 4px 12px;
      background: #1565c0;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
    }

    .benchmark-marker-line {
      width: 3px;
      height: 48px;
      background: #1565c0;
    }

    .benchmark-labels {
      position: absolute;
      top: 68px;
      left: 0;
      right: 0;
      display: flex;
      justify-content: space-between;
      font-size: 11px;
      color: #64748b;
    }

    .benchmark-labels span {
      position: absolute;
      transform: translateX(-50%);
    }

    .benchmark-labels span:first-child {
      left: 0;
      transform: none;
    }

    .benchmark-labels span:last-child {
      right: 0;
      left: auto;
      transform: none;
    }

    .benchmark-legend {
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
      margin-top: 32px;
    }

    .benchmark-legend-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .benchmark-legend-color {
      width: 16px;
      height: 16px;
      border-radius: 4px;
    }

    .benchmark-legend-color.below { background: rgba(229, 57, 53, 0.3); }
    .benchmark-legend-color.average { background: rgba(255, 193, 7, 0.4); }
    .benchmark-legend-color.above { background: rgba(0, 200, 83, 0.3); }
    .benchmark-legend-color.top { background: rgba(0, 200, 83, 0.5); }

    .benchmark-legend-item span {
      font-size: 13px;
      color: #475569;
    }

    .benchmark-status-box {
      margin-top: 24px;
      padding: 20px;
      border-radius: 12px;
      border-left-width: 4px;
      border-left-style: solid;
    }

    .benchmark-status-box.top {
      background: #e8f5e9;
      border-left-color: #00c853;
    }

    .benchmark-status-box.above {
      background: #e8f5e9;
      border-left-color: #00c853;
    }

    .benchmark-status-box.average {
      background: #fff8e1;
      border-left-color: #ffc107;
    }

    .benchmark-status-box.below {
      background: #ffebee;
      border-left-color: #e53935;
    }

    .benchmark-status-box p {
      margin: 0;
      font-size: 15px;
      color: #1a2b4a;
    }

    .benchmark-status-box strong.top { color: #00c853; }
    .benchmark-status-box strong.above { color: #00c853; }
    .benchmark-status-box strong.average { color: #f9a825; }
    .benchmark-status-box strong.below { color: #e53935; }

    /* Data Table */
    .data-table-container {
      overflow-x: auto;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 700px;
    }

    .data-table th {
      text-align: left;
      padding: 14px 16px;
      font-size: 12px;
      color: #64748b;
      font-weight: 600;
      border-bottom: 2px solid #e2e8f0;
      background: #f8fafc;
    }

    .data-table th.right {
      text-align: right;
    }

    .data-table td {
      padding: 14px 16px;
      font-size: 14px;
      border-bottom: 1px solid #f1f5f9;
    }

    .data-table td.name {
      color: #1a2b4a;
      font-weight: 500;
    }

    .data-table td.value {
      color: #475569;
      text-align: right;
    }

    .data-table td.savings {
      color: #00897b;
      text-align: right;
      font-weight: 600;
    }

    .data-table td.rate {
      color: #1565c0;
      text-align: right;
    }

    .data-table tr.total-row {
      background: #e3f2fd;
    }

    .data-table tr.total-row td {
      font-weight: 600;
      color: #0d47a1;
    }

    .data-table tr.total-row td.savings,
    .data-table tr.total-row td.rate {
      color: #00897b;
      font-weight: 700;
    }

    /* Metrics Grid */
    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .metric-card {
      padding: 20px;
      background: #f8fafc;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
    }

    .metric-card .metric-label {
      font-size: 12px;
      color: #64748b;
      margin-bottom: 6px;
    }

    .metric-card .metric-value {
      font-size: 28px;
      font-weight: 700;
      margin: 0;
    }

    .metric-card.teal .metric-value { color: #00897b; }
    .metric-card.blue .metric-value { color: #1565c0; }
    .metric-card.cyan .metric-value { color: #0097a7; }
    .metric-card.green .metric-value { color: #00c853; }

    /* Download Button */
    .download-btn-wrapper {
      text-align: center;
    }

    .download-btn {
      padding: 16px 32px;
      background: #fff;
      border: 2px solid #1565c0;
      border-radius: 12px;
      color: #1565c0;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.2s;
      font-family: inherit;
    }

    .download-btn:hover {
      background: #1565c0;
      color: #fff;
    }

    .download-btn svg {
      width: 18px;
      height: 18px;
    }

    /* Methodology Note */
    .methodology-note {
      margin-top: 40px;
      padding: 20px;
      background: #f8fafc;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
    }

    .methodology-note p {
      font-size: 12px;
      color: #64748b;
      margin: 0;
      line-height: 1.8;
    }

    .methodology-note strong {
      color: #475569;
    }

    /* Footer */
    footer {
      padding: 24px 40px;
      text-align: center;
      margin-top: 40px;
    }

    footer p {
      font-size: 13px;
      color: #94a3b8;
      margin: 0;
    }

    footer strong {
      color: #1565c0;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header {
        padding: 30px 20px 60px;
      }

      .header h1 {
        font-size: 32px;
      }

      main {
        padding: 0 20px 20px;
      }

      .section {
        padding: 20px;
      }

      .modal-content {
        padding: 24px;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-badge">TAIL SPEND MANAGEMENT</div>
    <h1>MERLIN ANA SAVINGS CALCULATOR</h1>
    <p>Quantify the savings potential of autonomous negotiation across your tail spend categories</p>
  </header>

  <main>
    <!-- Input Section -->
    <section class="section">
      <div class="section-header">
        <span class="section-header-emoji">📊</span>
        <h2>ENTER YOUR ORGANIZATION'S DETAILS</h2>
      </div>
      <p class="section-subtitle">We'll calculate your savings potential and benchmark performance</p>

      <div class="form-grid">
        <!-- Industry Select -->
        <div class="form-field">
          <label>Industry Sector</label>
          <div class="select-wrapper">
            <select id="industry">
              <option value="manufacturing">Manufacturing</option>
              <option value="healthcare">Healthcare & Pharmaceuticals</option>
              <option value="technology">Information Technology</option>
              <option value="financial">Financial Services</option>
              <option value="retail">Retail</option>
              <option value="consumer_staples">Consumer Staples</option>
              <option value="consumer_disc">Consumer Discretionary</option>
              <option value="energy">Energy & Utilities</option>
              <option value="materials">Materials & Chemicals</option>
              <option value="industrials">Industrials & Manufacturing</option>
              <option value="telecom">Telecommunications</option>
              <option value="media">Media & Entertainment</option>
              <option value="transportation">Transportation & Logistics</option>
              <option value="aerospace">Aerospace & Defense</option>
              <option value="automotive">Automotive</option>
              <option value="pharma">Pharmaceuticals & Biotech</option>
              <option value="construction">Construction & Engineering</option>
              <option value="hospitality">Hospitality & Travel</option>
              <option value="education">Education</option>
              <option value="government">Government & Public Sector</option>
              <option value="professional">Professional Services</option>
              <option value="other">Other</option>
            </select>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
          </div>
        </div>

        <!-- Total Spend -->
        <div class="form-field">
          <label>Annual Addressable Spend <span>($ millions)</span></label>
          <div class="input-wrapper has-suffix">
            <span class="prefix">$</span>
            <input type="number" id="totalSpend" value="500">
            <span class="suffix">million</span>
          </div>
        </div>

        <!-- Tail Spend % -->
        <div class="form-field">
          <label>Tail Spend Percentage</label>
          <div class="range-container">
            <input type="range" id="tailSpendPct" min="5" max="30" value="15">
            <span class="range-value" id="tailSpendPctValue">15%</span>
          </div>
          <p class="hint" id="tailSpendFormatted">Tail Spend: $75.0M</p>
        </div>

        <!-- Scenario -->
        <div class="form-field">
          <label>Projection Scenario</label>
          <div class="scenario-buttons">
            <button class="scenario-btn" data-scenario="low">Conservative</button>
            <button class="scenario-btn active" data-scenario="mid">Moderate</button>
            <button class="scenario-btn" data-scenario="high">Optimistic</button>
          </div>
        </div>

        <!-- Current Savings Rate -->
        <div class="form-field">
          <label>Current Tail Spend Savings Rate</label>
          <div class="range-container">
            <input type="range" id="currentSavingsRate" min="0" max="15" step="0.5" value="3">
            <span class="range-value blue" id="currentSavingsRateValue">3%</span>
          </div>
          <p class="hint">Based on Hackett: 51% achieve 1-3%, 28% achieve 4-6%</p>
        </div>

        <!-- Procurement Staff -->
        <div class="form-field">
          <label>Procurement/Finance Staff <span>(FTEs)</span></label>
          <div class="input-wrapper">
            <input type="number" id="procurementStaff" value="3" style="padding-left: 16px;">
          </div>
        </div>
      </div>

      <!-- Category Distribution -->
      <div class="categories-section">
        <div class="categories-header">
          <h3>Tail Spend Category Distribution</h3>
          <label>
            <input type="checkbox" id="useCustomCategories">
            <span>Customize categories</span>
          </label>
        </div>

        <div class="categories-grid" id="categoriesGrid">
          <!-- Categories will be populated by JavaScript -->
        </div>

        <p class="category-sum valid" id="categorySum" style="display: none;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <span>Categories sum to 100%</span>
        </p>
      </div>

      <!-- Calculate Button -->
      <div class="calculate-btn-wrapper">
        <button class="calculate-btn" id="calculateBtn">
          Calculate Your Savings Potential
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </div>
    </section>

    <!-- Results Section -->
    <section id="results-section">
      <!-- Alert Box -->
      <div class="alert-box" id="alertBox">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <p id="alertText"></p>
      </div>

      <!-- Summary Cards -->
      <div class="summary-grid" id="summaryGrid">
        <!-- Cards will be populated by JavaScript -->
      </div>

      <!-- Charts Row -->
      <div class="charts-row">
        <div class="chart-card">
          <h3>Savings Distribution by Category</h3>
          <div class="chart-container">
            <canvas id="pieChart"></canvas>
          </div>
        </div>
        <div class="chart-card">
          <h3>Category Savings Rate vs Industry Top Quartile</h3>
          <div class="chart-container">
            <canvas id="barChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Benchmark Section -->
      <div class="section benchmark-section">
        <h3>Industry Benchmark Comparison</h3>
        <div class="benchmark-bar-container">
          <div class="benchmark-bar">
            <div class="benchmark-zone below" id="benchmarkBelow"></div>
            <div class="benchmark-zone average" id="benchmarkAverage"></div>
            <div class="benchmark-zone above" id="benchmarkAbove"></div>
            <div class="benchmark-zone top" id="benchmarkTop"></div>
          </div>
          <div class="benchmark-marker" id="benchmarkMarker">
            <span class="benchmark-marker-label" id="benchmarkMarkerLabel">You: 0%</span>
            <div class="benchmark-marker-line"></div>
          </div>
          <div class="benchmark-labels" id="benchmarkLabels">
            <span style="left: 0%;">0%</span>
            <span id="labelLow">4%</span>
            <span id="labelMid">8%</span>
            <span id="labelHigh">14%</span>
            <span style="right: 0;">20%</span>
          </div>
        </div>
        <div class="benchmark-legend">
          <div class="benchmark-legend-item">
            <div class="benchmark-legend-color below"></div>
            <span id="legendBelow">Below Average (&lt;4%)</span>
          </div>
          <div class="benchmark-legend-item">
            <div class="benchmark-legend-color average"></div>
            <span id="legendAverage">Average (4-8%)</span>
          </div>
          <div class="benchmark-legend-item">
            <div class="benchmark-legend-color above"></div>
            <span id="legendAbove">Above Average (8-14%)</span>
          </div>
          <div class="benchmark-legend-item">
            <div class="benchmark-legend-color top"></div>
            <span id="legendTop">Top Quartile (&gt;14%)</span>
          </div>
        </div>
        <div class="benchmark-status-box" id="benchmarkStatusBox">
          <p id="benchmarkStatusText"></p>
        </div>
      </div>

      <!-- Category Table -->
      <div class="section">
        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: #1a2b4a;">Category-Level Analysis</h3>
        <div class="data-table-container">
          <table class="data-table">
            <thead>
              <tr>
                <th>Category</th>
                <th class="right">Spend</th>
                <th class="right">Addressable</th>
                <th class="right">Vendor Response</th>
                <th class="right">Addressability</th>
                <th class="right">Savings</th>
                <th class="right">Rate</th>
              </tr>
            </thead>
            <tbody id="categoryTableBody">
              <!-- Rows will be populated by JavaScript -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Operational Metrics -->
      <div class="section">
        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: #1a2b4a;">Operational Metrics</h3>
        <div class="metrics-grid" id="metricsGrid">
          <!-- Metrics will be populated by JavaScript -->
        </div>
      </div>

      <!-- Download Button -->
      <div class="download-btn-wrapper">
        <button class="download-btn" id="downloadBtn">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Download Report
        </button>
      </div>

      <!-- Methodology Note -->
      <div class="methodology-note">
        <p>
          <strong>Methodology:</strong> This calculator uses data from The Hackett Group 2025 Tail Spend Management Study.
          Savings projections factor in category-specific price elasticity, vendor response rates to autonomous negotiation,
          and addressability constraints. Actual results may vary based on implementation approach, vendor relationships,
          market conditions, and organizational readiness. The benchmark comparisons reflect typical performance ranges
          observed across similar organizations in your industry sector.
        </p>
      </div>
    </section>
  </main>

  <!-- Modal Overlay -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal-content">
      <button class="modal-close" id="modalClose">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
      <div class="modal-header">
        <h3>Get Your Results</h3>
        <p>Please provide your details to view your personalized savings analysis</p>
      </div>
      
      <!-- For WordPress: Replace this div with Gravity Form shortcode -->
      <div id="gravityFormContainer">
        <!-- In WordPress, this will be replaced by:
        <?php echo do_shortcode('[gravityform id="298" title="false" description="false" ajax="true"]'); ?>
        -->
        
        <!-- Fallback HTML form for standalone use -->
        <form id="leadCaptureForm">
          <div class="modal-form-group">
            <label for="userName">Full Name *</label>
            <input type="text" id="userName" name="name" required placeholder="John Smith">
          </div>
          <div class="modal-form-group">
            <label for="userCompany">Company Name *</label>
            <input type="text" id="userCompany" name="company" required placeholder="Acme Corporation">
          </div>
          <div class="modal-form-group">
            <label for="userEmail">Work Email *</label>
            <input type="email" id="userEmail" name="email" required placeholder="john@acmecorp.com">
          </div>
          <div class="toggle-group">
            <label class="toggle-switch">
              <input type="checkbox" id="emailConsent" name="emailConsent">
              <span class="toggle-slider"></span>
            </label>
            <span class="toggle-label">I'd like to receive updates, insights, and promotional content from Zycus</span>
          </div>
          <button type="submit" class="modal-submit-btn">View My Results →</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>Based on The Hackett Group 2025 Tail Spend Management Study • Powered by <strong>Zycus Merlin AI</strong></p>
  </footer>

  <script>
    // Industry presets
    const industryPresets = {
      'manufacturing': { name: 'Manufacturing', tailSpendPct: 15, categories: { marketing: 12, facilities: 22, office: 10, packaging: 20, tempLabor: 15, it: 8, other: 13 }, benchmark: { low: 4, mid: 8, high: 14 } },
      'healthcare': { name: 'Healthcare & Pharmaceuticals', tailSpendPct: 12, categories: { marketing: 10, facilities: 25, office: 15, packaging: 8, tempLabor: 20, it: 12, other: 10 }, benchmark: { low: 3, mid: 7, high: 12 } },
      'technology': { name: 'Information Technology', tailSpendPct: 18, categories: { marketing: 25, facilities: 10, office: 12, packaging: 5, tempLabor: 18, it: 20, other: 10 }, benchmark: { low: 5, mid: 9, high: 15 } },
      'financial': { name: 'Financial Services', tailSpendPct: 14, categories: { marketing: 20, facilities: 18, office: 18, packaging: 3, tempLabor: 15, it: 16, other: 10 }, benchmark: { low: 4, mid: 8, high: 13 } },
      'retail': { name: 'Retail', tailSpendPct: 16, categories: { marketing: 22, facilities: 20, office: 12, packaging: 15, tempLabor: 12, it: 9, other: 10 }, benchmark: { low: 5, mid: 9, high: 14 } },
      'consumer_staples': { name: 'Consumer Staples', tailSpendPct: 14, categories: { marketing: 25, facilities: 15, office: 10, packaging: 22, tempLabor: 10, it: 8, other: 10 }, benchmark: { low: 4, mid: 8, high: 13 } },
      'consumer_disc': { name: 'Consumer Discretionary', tailSpendPct: 17, categories: { marketing: 28, facilities: 14, office: 10, packaging: 18, tempLabor: 12, it: 8, other: 10 }, benchmark: { low: 5, mid: 9, high: 14 } },
      'energy': { name: 'Energy & Utilities', tailSpendPct: 11, categories: { marketing: 8, facilities: 28, office: 12, packaging: 10, tempLabor: 18, it: 10, other: 14 }, benchmark: { low: 3, mid: 6, high: 11 } },
      'materials': { name: 'Materials & Chemicals', tailSpendPct: 13, categories: { marketing: 10, facilities: 24, office: 10, packaging: 20, tempLabor: 14, it: 8, other: 14 }, benchmark: { low: 4, mid: 7, high: 12 } },
      'industrials': { name: 'Industrials & Manufacturing', tailSpendPct: 15, categories: { marketing: 12, facilities: 24, office: 10, packaging: 18, tempLabor: 16, it: 8, other: 12 }, benchmark: { low: 4, mid: 8, high: 14 } },
      'telecom': { name: 'Telecommunications', tailSpendPct: 16, categories: { marketing: 22, facilities: 15, office: 12, packaging: 5, tempLabor: 18, it: 18, other: 10 }, benchmark: { low: 5, mid: 9, high: 14 } },
      'media': { name: 'Media & Entertainment', tailSpendPct: 19, categories: { marketing: 30, facilities: 12, office: 10, packaging: 5, tempLabor: 22, it: 12, other: 9 }, benchmark: { low: 5, mid: 10, high: 16 } },
      'transportation': { name: 'Transportation & Logistics', tailSpendPct: 14, categories: { marketing: 10, facilities: 25, office: 12, packaging: 15, tempLabor: 16, it: 10, other: 12 }, benchmark: { low: 4, mid: 7, high: 12 } },
      'aerospace': { name: 'Aerospace & Defense', tailSpendPct: 12, categories: { marketing: 8, facilities: 22, office: 12, packaging: 12, tempLabor: 18, it: 14, other: 14 }, benchmark: { low: 3, mid: 7, high: 11 } },
      'automotive': { name: 'Automotive', tailSpendPct: 13, categories: { marketing: 15, facilities: 20, office: 10, packaging: 18, tempLabor: 15, it: 10, other: 12 }, benchmark: { low: 4, mid: 8, high: 13 } },
      'pharma': { name: 'Pharmaceuticals & Biotech', tailSpendPct: 11, categories: { marketing: 18, facilities: 20, office: 12, packaging: 12, tempLabor: 16, it: 12, other: 10 }, benchmark: { low: 3, mid: 7, high: 12 } },
      'construction': { name: 'Construction & Engineering', tailSpendPct: 16, categories: { marketing: 8, facilities: 25, office: 10, packaging: 15, tempLabor: 22, it: 8, other: 12 }, benchmark: { low: 4, mid: 8, high: 13 } },
      'hospitality': { name: 'Hospitality & Travel', tailSpendPct: 18, categories: { marketing: 25, facilities: 22, office: 10, packaging: 8, tempLabor: 18, it: 8, other: 9 }, benchmark: { low: 5, mid: 9, high: 15 } },
      'education': { name: 'Education', tailSpendPct: 17, categories: { marketing: 12, facilities: 25, office: 18, packaging: 5, tempLabor: 18, it: 14, other: 8 }, benchmark: { low: 4, mid: 8, high: 13 } },
      'government': { name: 'Government & Public Sector', tailSpendPct: 15, categories: { marketing: 5, facilities: 28, office: 20, packaging: 8, tempLabor: 15, it: 14, other: 10 }, benchmark: { low: 3, mid: 6, high: 10 } },
      'professional': { name: 'Professional Services', tailSpendPct: 20, categories: { marketing: 22, facilities: 15, office: 18, packaging: 3, tempLabor: 20, it: 14, other: 8 }, benchmark: { low: 5, mid: 10, high: 16 } },
      'other': { name: 'Other', tailSpendPct: 15, categories: { marketing: 18, facilities: 18, office: 14, packaging: 12, tempLabor: 14, it: 12, other: 12 }, benchmark: { low: 4, mid: 8, high: 13 } }
    };

    // Category factors
    const categoryFactors = {
      marketing: { name: 'Marketing Services', vendorResponse: 85, addressability: 80, effectiveRates: { low: 7, mid: 11, high: 16 } },
      facilities: { name: 'Facilities Maintenance', vendorResponse: 75, addressability: 75, effectiveRates: { low: 6, mid: 10, high: 15 } },
      office: { name: 'Office Supplies', vendorResponse: 95, addressability: 92, effectiveRates: { low: 10, mid: 16, high: 22 } },
      packaging: { name: 'Packaging & Consumables', vendorResponse: 88, addressability: 85, effectiveRates: { low: 8, mid: 13, high: 18 } },
      tempLabor: { name: 'Temp Labor & Freelance', vendorResponse: 78, addressability: 72, effectiveRates: { low: 5, mid: 9, high: 14 } },
      it: { name: 'IT Accessories & Peripherals', vendorResponse: 92, addressability: 90, effectiveRates: { low: 9, mid: 15, high: 21 } },
      other: { name: 'Other / Miscellaneous', vendorResponse: 80, addressability: 78, effectiveRates: { low: 6, mid: 11, high: 16 } }
    };

    const COLORS = ['#0d47a1', '#1565c0', '#1976d2', '#1e88e5', '#2196f3', '#42a5f5', '#64b5f6'];

    // State
    let state = {
      industry: 'manufacturing',
      totalSpend: 500000000,
      tailSpendPct: 15,
      scenario: 'mid',
      currentSavingsRate: 3,
      useCustomCategories: false,
      categories: { ...industryPresets.manufacturing.categories }
    };

    let pieChart = null;
    let barChart = null;
    let formSubmitted = false;

    // Utility functions
    function formatCurrency(value) {
      if (value >= 1000000000) return `$${(value / 1000000000).toFixed(1)}B`;
      if (value >= 1000000) return `$${(value / 1000000).toFixed(1)}M`;
      if (value >= 1000) return `$${(value / 1000).toFixed(0)}K`;
      return `$${value.toFixed(0)}`;
    }

    function formatNumber(value) {
      return new Intl.NumberFormat('en-US').format(Math.round(value));
    }

    // Initialize categories grid
    function renderCategories() {
      const grid = document.getElementById('categoriesGrid');
      grid.innerHTML = '';
      
      Object.entries(state.categories).forEach(([key, value]) => {
        const card = document.createElement('div');
        card.className = 'category-card';
        card.innerHTML = `
          <div class="category-card-header">
            <span>${categoryFactors[key].name}</span>
            <span id="cat-value-${key}">${value}%</span>
          </div>
          <input type="range" id="cat-range-${key}" min="0" max="40" value="${value}" class="${state.useCustomCategories ? 'visible' : ''}" data-category="${key}">
        `;
        grid.appendChild(card);
      });

      // Add event listeners
      document.querySelectorAll('.category-card input[type="range"]').forEach(input => {
        input.addEventListener('input', (e) => {
          const cat = e.target.dataset.category;
          state.categories[cat] = parseInt(e.target.value);
          document.getElementById(`cat-value-${cat}`).textContent = `${e.target.value}%`;
          updateCategorySum();
        });
      });

      updateCategorySum();
    }

    function updateCategorySum() {
      if (!state.useCustomCategories) {
        document.getElementById('categorySum').style.display = 'none';
        return;
      }

      const sum = Object.values(state.categories).reduce((a, b) => a + b, 0);
      const sumEl = document.getElementById('categorySum');
      sumEl.style.display = 'flex';
      
      if (sum === 100) {
        sumEl.className = 'category-sum valid';
        sumEl.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <span>Categories sum to 100%</span>
        `;
      } else {
        sumEl.className = 'category-sum invalid';
        sumEl.innerHTML = `
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span>Categories sum to ${sum}% (should be 100%)</span>
        `;
      }
    }

    // Calculate results
    function calculateResults() {
      const tailSpend = state.totalSpend * (state.tailSpendPct / 100);
      const benchmark = industryPresets[state.industry].benchmark;

      const categoryResults = Object.keys(state.categories).map(cat => {
        const catSpend = tailSpend * (state.categories[cat] / 100);
        const factors = categoryFactors[cat];
        const effectiveRate = factors.effectiveRates[state.scenario] / 100;
        const savings = catSpend * effectiveRate;
        const addressable = catSpend * (factors.addressability / 100);
        const negotiable = addressable * (factors.vendorResponse / 100);

        return {
          category: cat,
          name: factors.name,
          spend: catSpend,
          addressable,
          negotiable,
          savings,
          savingsRate: factors.effectiveRates[state.scenario],
          vendorResponse: factors.vendorResponse,
          addressabilityPct: factors.addressability
        };
      });

      const totalSavings = categoryResults.reduce((sum, c) => sum + c.savings, 0);
      const totalAddressable = categoryResults.reduce((sum, c) => sum + c.addressable, 0);
      const savingsRate = tailSpend > 0 ? (totalSavings / tailSpend) * 100 : 0;
      const currentSavings = tailSpend * (state.currentSavingsRate / 100);
      const rawIncremental = totalSavings - currentSavings;
      const incrementalSavings = Math.max(0, rawIncremental);
      const currentExceedsProjection = rawIncremental < 0;

      const avgTransactionValue = 2500;
      const negotiationsPerYear = Math.round(tailSpend / avgTransactionValue);
      const hoursPerManualNegotiation = 2;
      const hoursPerANANegotiation = 0.1;
      const hoursSaved = negotiationsPerYear * (hoursPerManualNegotiation - hoursPerANANegotiation);
      const fteSaved = hoursSaved / 2080;
      const costPerFTE = 85000;
      const laborSavings = fteSaved * costPerFTE;
      const effectiveSavings = Math.max(totalSavings, currentSavings);
      const totalValue = effectiveSavings + laborSavings;

      return {
        tailSpend,
        totalSavings,
        savingsRate,
        currentSavings,
        incrementalSavings,
        currentExceedsProjection,
        categoryResults,
        totalAddressable,
        negotiationsPerYear,
        hoursSaved,
        fteSaved,
        laborSavings,
        benchmark,
        totalValue,
        effectiveSavings
      };
    }

    // Render results
    function renderResults(results) {
      const resultsSection = document.getElementById('results-section');
      resultsSection.classList.add('visible');

      // Alert box
      const alertBox = document.getElementById('alertBox');
      if (results.currentExceedsProjection) {
        alertBox.classList.add('visible');
        document.getElementById('alertText').innerHTML = `
          <strong>You're already a top performer!</strong> Your current ${state.currentSavingsRate}% savings rate exceeds typical ANA projections.
          The primary value for you is <strong>automation efficiency</strong> – achieving similar results with ${results.fteSaved.toFixed(1)} fewer FTEs,
          saving ${formatCurrency(results.laborSavings)} annually in labor costs.
        `;
      } else {
        alertBox.classList.remove('visible');
      }

      // Summary cards
      const summaryGrid = document.getElementById('summaryGrid');
      summaryGrid.innerHTML = `
        <div class="summary-card highlight">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
          <p class="card-label">Projected Annual Savings</p>
          <p class="card-value">${formatCurrency(results.totalSavings)}</p>
          <p class="card-subtext">${results.savingsRate.toFixed(1)}% of tail spend</p>
        </div>
        <div class="summary-card default teal">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
          <p class="card-label">${results.currentExceedsProjection ? 'Automation Value' : 'Incremental vs Current'}</p>
          <p class="card-value">${results.currentExceedsProjection ? formatCurrency(results.laborSavings) : formatCurrency(results.incrementalSavings)}</p>
          <p class="card-subtext">${results.currentExceedsProjection ? `Maintain ${state.currentSavingsRate}% with ${results.fteSaved.toFixed(1)} fewer FTEs` : `Above your current ${state.currentSavingsRate}% rate`}</p>
        </div>
        <div class="summary-card default blue">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <p class="card-label">FTE Equivalent Freed</p>
          <p class="card-value">${results.fteSaved.toFixed(1)}</p>
          <p class="card-subtext">${formatNumber(results.hoursSaved)} hours/year saved</p>
        </div>
        <div class="summary-card default cyan">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
          <p class="card-label">Total Annual Value</p>
          <p class="card-value">${formatCurrency(results.totalValue)}</p>
          <p class="card-subtext">${results.currentExceedsProjection ? `Maintained savings + ${formatCurrency(results.laborSavings)} labor` : 'Savings + Labor value'}</p>
        </div>
      `;

      // Charts
      renderCharts(results);

      // Benchmark
      renderBenchmark(results);

      // Category table
      renderCategoryTable(results);

      // Metrics
      renderMetrics(results);

      // Scroll to results
      setTimeout(() => {
        resultsSection.scrollIntoView({ behavior: 'smooth' });
      }, 100);
    }

    function renderCharts(results) {
      const pieData = results.categoryResults.map((c, i) => ({
        name: c.name,
        value: c.savings,
        color: COLORS[i % COLORS.length]
      })).filter(d => d.value > 0);

      // Pie Chart
      const pieCtx = document.getElementById('pieChart').getContext('2d');
      if (pieChart) pieChart.destroy();
      pieChart = new Chart(pieCtx, {
        type: 'doughnut',
        data: {
          labels: pieData.map(d => d.name),
          datasets: [{
            data: pieData.map(d => d.value),
            backgroundColor: pieData.map(d => d.color),
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '60%',
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: '#475569',
                font: { size: 11, family: "'DM Sans', sans-serif" },
                padding: 12
              }
            },
            tooltip: {
              backgroundColor: '#1a2b4a',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: 'rgba(255,255,255,0.1)',
              borderWidth: 1,
              callbacks: {
                label: function(context) {
                  return formatCurrency(context.raw);
                }
              }
            }
          }
        }
      });

      // Bar Chart
      const barData = results.categoryResults.map(c => ({
        name: c.name.split(' ')[0],
        savings: c.savingsRate,
        benchmark: results.benchmark.high
      }));

      const barCtx = document.getElementById('barChart').getContext('2d');
      if (barChart) barChart.destroy();
      barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
          labels: barData.map(d => d.name),
          datasets: [
            {
              label: 'Projected Savings',
              data: barData.map(d => d.savings),
              backgroundColor: '#1565c0',
              borderRadius: 4
            },
            {
              label: `Top Quartile (${results.benchmark.high}%)`,
              data: barData.map(d => d.benchmark),
              backgroundColor: 'rgba(21, 101, 192, 0.2)',
              borderRadius: 4
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          indexAxis: 'y',
          scales: {
            x: {
              grid: { color: 'rgba(0,0,0,0.05)' },
              ticks: { color: '#64748b', font: { size: 11 } }
            },
            y: {
              grid: { display: false },
              ticks: { color: '#64748b', font: { size: 11 } }
            }
          },
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: '#475569',
                font: { size: 11, family: "'DM Sans', sans-serif" },
                padding: 12
              }
            },
            tooltip: {
              backgroundColor: '#1a2b4a',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: 'rgba(255,255,255,0.1)',
              borderWidth: 1,
              callbacks: {
                label: function(context) {
                  return `${context.dataset.label}: ${context.raw.toFixed(1)}%`;
                }
              }
            }
          }
        }
      });
    }

    function renderBenchmark(results) {
      const benchmark = results.benchmark;
      
      // Update zones
      document.getElementById('benchmarkBelow').style.width = `${(benchmark.low / 20) * 100}%`;
      document.getElementById('benchmarkAverage').style.left = `${(benchmark.low / 20) * 100}%`;
      document.getElementById('benchmarkAverage').style.width = `${((benchmark.mid - benchmark.low) / 20) * 100}%`;
      document.getElementById('benchmarkAbove').style.left = `${(benchmark.mid / 20) * 100}%`;
      document.getElementById('benchmarkAbove').style.width = `${((benchmark.high - benchmark.mid) / 20) * 100}%`;
      document.getElementById('benchmarkTop').style.left = `${(benchmark.high / 20) * 100}%`;

      // Update marker
      const markerPos = Math.min((results.savingsRate / 20) * 100, 98);
      document.getElementById('benchmarkMarker').style.left = `${markerPos}%`;
      document.getElementById('benchmarkMarkerLabel').textContent = `You: ${results.savingsRate.toFixed(1)}%`;

      // Update labels
      document.getElementById('labelLow').style.left = `${(benchmark.low / 20) * 100}%`;
      document.getElementById('labelLow').textContent = `${benchmark.low}%`;
      document.getElementById('labelMid').style.left = `${(benchmark.mid / 20) * 100}%`;
      document.getElementById('labelMid').textContent = `${benchmark.mid}%`;
      document.getElementById('labelHigh').style.left = `${(benchmark.high / 20) * 100}%`;
      document.getElementById('labelHigh').textContent = `${benchmark.high}%`;

      // Update legend
      document.getElementById('legendBelow').textContent = `Below Average (<${benchmark.low}%)`;
      document.getElementById('legendAverage').textContent = `Average (${benchmark.low}-${benchmark.mid}%)`;
      document.getElementById('legendAbove').textContent = `Above Average (${benchmark.mid}-${benchmark.high}%)`;
      document.getElementById('legendTop').textContent = `Top Quartile (>${benchmark.high}%)`;

      // Update status box
      const statusBox = document.getElementById('benchmarkStatusBox');
      const statusText = document.getElementById('benchmarkStatusText');
      let status, statusLabel, statusMessage;

      if (results.savingsRate >= benchmark.high) {
        status = 'top';
        statusLabel = 'Top Quartile Performance!';
        statusMessage = 'positions you among the best performers in your industry.';
      } else if (results.savingsRate >= benchmark.mid) {
        status = 'above';
        statusLabel = 'Above Average Performance';
        statusMessage = 'exceeds the industry average.';
      } else if (results.savingsRate >= benchmark.low) {
        status = 'average';
        statusLabel = 'Average Performance';
        statusMessage = 'aligns with typical industry performance.';
      } else {
        status = 'below';
        statusLabel = 'Below Average - High Improvement Potential';
        statusMessage = 'suggests significant room for improvement with ANA.';
      }

      statusBox.className = `benchmark-status-box ${status}`;
      statusText.innerHTML = `<strong class="${status}">${statusLabel}</strong> - Your projected savings rate of ${results.savingsRate.toFixed(1)}% ${statusMessage}`;
    }

    function renderCategoryTable(results) {
      const tbody = document.getElementById('categoryTableBody');
      tbody.innerHTML = '';

      results.categoryResults.forEach(c => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td class="name">${c.name}</td>
          <td class="value">${formatCurrency(c.spend)}</td>
          <td class="value">${formatCurrency(c.addressable)}</td>
          <td class="value">${c.vendorResponse.toFixed(0)}%</td>
          <td class="value">${c.addressabilityPct.toFixed(0)}%</td>
          <td class="savings">${formatCurrency(c.savings)}</td>
          <td class="rate">${c.savingsRate.toFixed(1)}%</td>
        `;
        tbody.appendChild(row);
      });

      // Total row
      const totalRow = document.createElement('tr');
      totalRow.className = 'total-row';
      totalRow.innerHTML = `
        <td>Total</td>
        <td class="value">${formatCurrency(results.tailSpend)}</td>
        <td class="value">${formatCurrency(results.totalAddressable)}</td>
        <td class="value">-</td>
        <td class="value">-</td>
        <td class="savings">${formatCurrency(results.totalSavings)}</td>
        <td class="rate">${results.savingsRate.toFixed(1)}%</td>
      `;
      tbody.appendChild(totalRow);
    }

    function renderMetrics(results) {
      const grid = document.getElementById('metricsGrid');
      grid.innerHTML = `
        <div class="metric-card teal">
          <p class="metric-label">Est. Negotiations/Year</p>
          <p class="metric-value">${formatNumber(results.negotiationsPerYear)}</p>
        </div>
        <div class="metric-card blue">
          <p class="metric-label">Hours Saved/Year</p>
          <p class="metric-value">${formatNumber(results.hoursSaved)}</p>
        </div>
        <div class="metric-card cyan">
          <p class="metric-label">Labor Cost Savings</p>
          <p class="metric-value">${formatCurrency(results.laborSavings)}</p>
        </div>
        <div class="metric-card green">
          <p class="metric-label">3-Year Projected Value</p>
          <p class="metric-value">${formatCurrency(results.totalValue * 3)}</p>
        </div>
      `;
    }

    // Modal functions
    function openModal() {
      document.getElementById('modalOverlay').classList.add('visible');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      document.getElementById('modalOverlay').classList.remove('visible');
      document.body.style.overflow = '';
    }

    // Download report
    function generateReport() {
      const results = calculateResults();
      const benchmarkStatus = results.savingsRate >= results.benchmark.high ? 'Top Quartile' :
        results.savingsRate >= results.benchmark.mid ? 'Above Average' :
          results.savingsRate >= results.benchmark.low ? 'Average' : 'Below Average';

      const htmlContent = `
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset="UTF-8">
          <title>Merlin ANA Savings Analysis</title>
          <style>
            @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif; padding: 40px; color: #1a2b4a; line-height: 1.6; max-width: 1000px; margin: 0 auto; }
            .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 3px solid #0d47a1; }
            .logo { font-size: 28px; font-weight: 700; color: #0d47a1; }
            .logo span { color: #1565c0; }
            .date { color: #666; font-size: 14px; }
            h1 { font-size: 28px; color: #0d47a1; margin-bottom: 10px; }
            h2 { font-size: 20px; color: #0d47a1; margin: 30px 0 15px; padding-bottom: 8px; border-bottom: 2px solid #e0e0e0; }
            .subtitle { font-size: 16px; color: #666; margin-bottom: 30px; }
            .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: 30px 0; }
            .summary-card { background: #0d47a1; color: white; padding: 20px; border-radius: 12px; }
            .summary-card.highlight { background: #1565c0; }
            .summary-label { font-size: 12px; opacity: 0.9; margin-bottom: 5px; }
            .summary-value { font-size: 28px; font-weight: 700; }
            .summary-subtext { font-size: 11px; opacity: 0.8; margin-top: 5px; }
            table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 14px; }
            th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e0e0e0; }
            th { background: #f5f5f5; font-weight: 600; color: #0d47a1; }
            .total-row { font-weight: 600; background: #e3f2fd; }
            .benchmark-box { background: #f8f9fa; padding: 20px; border-radius: 12px; border-left: 4px solid #1565c0; }
            .benchmark-status { font-size: 18px; font-weight: 600; color: #1565c0; margin: 8px 0; }
            .input-summary { background: #f8f9fa; padding: 16px 20px; border-radius: 12px; margin: 20px 0; }
            .input-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #e8e8e8; font-size: 14px; }
            .input-row:last-child { border-bottom: none; }
            .footer { margin-top: 50px; padding-top: 20px; border-top: 2px solid #e0e0e0; text-align: center; color: #666; font-size: 12px; }
            .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
            .insights p { margin: 8px 0; font-size: 14px; }
            .print-btn { display: block; margin: 20px auto; padding: 12px 32px; background: #1565c0; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
            .print-btn:hover { background: #0d47a1; }
            @media print { 
              .print-btn { display: none; }
              body { padding: 20px; } 
              .summary-card { -webkit-print-color-adjust: exact; print-color-adjust: exact; } 
            }
          </style>
        </head>
        <body>
          <button class="print-btn" onclick="window.print()">🖨️ Print / Save as PDF</button>
          
          <div class="header">
            <div class="logo">Merlin <span>ANA</span> Savings Analysis</div>
            <div class="date">Generated: ${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</div>
          </div>
          
          <h1>Autonomous Negotiation Agent ROI Analysis</h1>
          <p class="subtitle">Projected savings potential for ${industryPresets[state.industry].name} sector</p>
          
          <div class="summary-grid">
            <div class="summary-card highlight">
              <div class="summary-label">Projected Annual Savings</div>
              <div class="summary-value">${formatCurrency(results.totalSavings)}</div>
              <div class="summary-subtext">${results.savingsRate.toFixed(1)}% of tail spend</div>
            </div>
            <div class="summary-card">
              <div class="summary-label">${results.currentExceedsProjection ? 'Automation Value' : 'Incremental Savings vs Current'}</div>
              <div class="summary-value">${results.currentExceedsProjection ? formatCurrency(results.laborSavings) : formatCurrency(results.incrementalSavings)}</div>
              <div class="summary-subtext">${results.currentExceedsProjection ? `Maintain ${state.currentSavingsRate}% with fewer resources` : `Above current ${state.currentSavingsRate}% rate`}</div>
            </div>
            <div class="summary-card">
              <div class="summary-label">Total Value (Savings + Labor)</div>
              <div class="summary-value">${formatCurrency(results.totalValue)}</div>
              <div class="summary-subtext">Including ${results.fteSaved.toFixed(1)} FTE equivalent</div>
            </div>
          </div>

          <h2>Input Parameters</h2>
          <div class="input-summary">
            <div class="input-row"><span>Industry</span><strong>${industryPresets[state.industry].name}</strong></div>
            <div class="input-row"><span>Total Annual Spend</span><strong>${formatCurrency(state.totalSpend)}</strong></div>
            <div class="input-row"><span>Tail Spend Percentage</span><strong>${state.tailSpendPct}%</strong></div>
            <div class="input-row"><span>Tail Spend Amount</span><strong>${formatCurrency(results.tailSpend)}</strong></div>
            <div class="input-row"><span>Scenario</span><strong>${state.scenario === 'low' ? 'Conservative' : state.scenario === 'mid' ? 'Moderate' : 'Optimistic'}</strong></div>
            <div class="input-row"><span>Current Savings Rate</span><strong>${state.currentSavingsRate}%</strong></div>
          </div>

          <h2>Savings by Category</h2>
          <table>
            <thead>
              <tr>
                <th>Category</th>
                <th style="text-align:right">Spend</th>
                <th style="text-align:right">Addressable</th>
                <th style="text-align:right">Projected Savings</th>
                <th style="text-align:right">Savings Rate</th>
              </tr>
            </thead>
            <tbody>
              ${results.categoryResults.map(c => `
                <tr>
                  <td>${c.name}</td>
                  <td style="text-align:right">${formatCurrency(c.spend)}</td>
                  <td style="text-align:right">${formatCurrency(c.addressable)}</td>
                  <td style="text-align:right">${formatCurrency(c.savings)}</td>
                  <td style="text-align:right">${c.savingsRate.toFixed(1)}%</td>
                </tr>
              `).join('')}
              <tr class="total-row">
                <td>Total</td>
                <td style="text-align:right">${formatCurrency(results.tailSpend)}</td>
                <td style="text-align:right">${formatCurrency(results.totalAddressable)}</td>
                <td style="text-align:right">${formatCurrency(results.totalSavings)}</td>
                <td style="text-align:right">${results.savingsRate.toFixed(1)}%</td>
              </tr>
            </tbody>
          </table>

          <div class="two-col">
            <div>
              <h2>Operational Impact</h2>
              <div class="input-summary">
                <div class="input-row"><span>Estimated Negotiations/Year</span><strong>${formatNumber(results.negotiationsPerYear)}</strong></div>
                <div class="input-row"><span>Hours Saved Annually</span><strong>${formatNumber(results.hoursSaved)}</strong></div>
                <div class="input-row"><span>FTE Equivalent</span><strong>${results.fteSaved.toFixed(1)}</strong></div>
                <div class="input-row"><span>Labor Cost Savings</span><strong>${formatCurrency(results.laborSavings)}</strong></div>
              </div>
            </div>
            <div>
              <h2>Industry Benchmark</h2>
              <div class="benchmark-box">
                <p><strong>Your Projected Performance:</strong></p>
                <p class="benchmark-status">${benchmarkStatus}</p>
                <p style="margin-top: 12px;">Industry benchmarks for tail spend savings:</p>
                <p>• Top Quartile: ≥${results.benchmark.high}%</p>
                <p>• Above Average: ${results.benchmark.mid}% - ${results.benchmark.high}%</p>
                <p>• Average: ${results.benchmark.low}% - ${results.benchmark.mid}%</p>
              </div>
            </div>
          </div>

          <h2>Key Insights</h2>
          <div class="input-summary insights">
            <p>• <strong>Highest opportunity category:</strong> ${[...results.categoryResults].sort((a, b) => b.savings - a.savings)[0].name} with ${formatCurrency([...results.categoryResults].sort((a, b) => b.savings - a.savings)[0].savings)} in projected savings</p>
            <p>• <strong>Best savings rate:</strong> ${[...results.categoryResults].sort((a, b) => b.savingsRate - a.savingsRate)[0].name} at ${[...results.categoryResults].sort((a, b) => b.savingsRate - a.savingsRate)[0].savingsRate.toFixed(1)}%</p>
            <p>• <strong>Total addressable spend:</strong> ${formatCurrency(results.totalAddressable)} (${((results.totalAddressable / results.tailSpend) * 100).toFixed(0)}% of tail spend)</p>
            <p>• <strong>3-Year projected value:</strong> ${formatCurrency(results.totalValue * 3)} (assuming consistent performance)</p>
          </div>

          <div class="footer">
            <p>This analysis is based on The Hackett Group 2025 Tail Spend Management Study findings and industry benchmarks.</p>
            <p>Actual results may vary based on implementation, vendor relationships, and market conditions.</p>
            <p style="margin-top: 15px;"><strong>Powered by Zycus Merlin AI</strong> | zycus.com</p>
          </div>
        </body>
        </html>
      `;

      const blob = new Blob([htmlContent], { type: 'text/html' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = `Merlin-ANA-Savings-Report-${new Date().toISOString().split('T')[0]}.html`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    }

    // Event listeners
    document.getElementById('industry').addEventListener('change', (e) => {
      state.industry = e.target.value;
      if (!state.useCustomCategories) {
        state.categories = { ...industryPresets[state.industry].categories };
        state.tailSpendPct = industryPresets[state.industry].tailSpendPct;
        document.getElementById('tailSpendPct').value = state.tailSpendPct;
        document.getElementById('tailSpendPctValue').textContent = `${state.tailSpendPct}%`;
        document.getElementById('tailSpendFormatted').textContent = `Tail Spend: ${formatCurrency(state.totalSpend * state.tailSpendPct / 100)}`;
        renderCategories();
      }
    });

    document.getElementById('totalSpend').addEventListener('input', (e) => {
      state.totalSpend = Number(e.target.value) * 1000000; // Convert millions to actual value
      document.getElementById('tailSpendFormatted').textContent = `Tail Spend: ${formatCurrency(state.totalSpend * state.tailSpendPct / 100)}`;
    });

    document.getElementById('tailSpendPct').addEventListener('input', (e) => {
      state.tailSpendPct = Number(e.target.value);
      document.getElementById('tailSpendPctValue').textContent = `${state.tailSpendPct}%`;
      document.getElementById('tailSpendFormatted').textContent = `Tail Spend: ${formatCurrency(state.totalSpend * state.tailSpendPct / 100)}`;
    });

    document.getElementById('currentSavingsRate').addEventListener('input', (e) => {
      state.currentSavingsRate = Number(e.target.value);
      document.getElementById('currentSavingsRateValue').textContent = `${state.currentSavingsRate}%`;
    });

    document.querySelectorAll('.scenario-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        document.querySelectorAll('.scenario-btn').forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
        state.scenario = e.target.dataset.scenario;
      });
    });

    document.getElementById('useCustomCategories').addEventListener('change', (e) => {
      state.useCustomCategories = e.target.checked;
      if (!state.useCustomCategories) {
        state.categories = { ...industryPresets[state.industry].categories };
      }
      document.querySelectorAll('.category-card input[type="range"]').forEach(input => {
        input.classList.toggle('visible', state.useCustomCategories);
      });
      renderCategories();
    });

    // Calculate button - opens modal if form not submitted, otherwise shows results
    document.getElementById('calculateBtn').addEventListener('click', () => {
      if (formSubmitted) {
        const results = calculateResults();
        renderResults(results);
      } else {
        openModal();
      }
    });

    // Modal close button
    document.getElementById('modalClose').addEventListener('click', closeModal);

    // Close modal on overlay click
    document.getElementById('modalOverlay').addEventListener('click', (e) => {
      if (e.target === document.getElementById('modalOverlay')) {
        closeModal();
      }
    });

    // Form submission (fallback HTML form)
    document.getElementById('leadCaptureForm').addEventListener('submit', (e) => {
      e.preventDefault();
      
      // Get form data
      const formData = {
        name: document.getElementById('userName').value,
        company: document.getElementById('userCompany').value,
        email: document.getElementById('userEmail').value,
        emailConsent: document.getElementById('emailConsent').checked
      };
      
      // Store form data (you can send this to your backend)
      console.log('Form submitted:', formData);
      
      // Mark form as submitted
      formSubmitted = true;
      
      // Close modal
      closeModal();
      
      // Show results
      const results = calculateResults();
      renderResults(results);
    });

    // Gravity Forms integration (for WordPress)
    // This listens for Gravity Forms submission confirmation
    if (typeof jQuery !== 'undefined') {
      jQuery(document).on('gform_confirmation_loaded', function(event, formId) {
        if (formId == 298) {
          formSubmitted = true;
          closeModal();
          const results = calculateResults();
          renderResults(results);
        }
      });
    }

    document.getElementById('downloadBtn').addEventListener('click', generateReport);

    // Initialize
    renderCategories();
  </script>

  <!-- WordPress Gravity Form Integration Script -->
  <!-- Add this to your WordPress theme or page template -->
  <!--
  <script>
    // Replace the fallback form with Gravity Form in WordPress
    document.addEventListener('DOMContentLoaded', function() {
      // Check if we're in WordPress with Gravity Forms
      if (typeof gf !== 'undefined' || document.querySelector('.gform_wrapper')) {
        document.getElementById('leadCaptureForm').style.display = 'none';
      }
    });
    
    // Listen for Gravity Forms AJAX submission
    jQuery(document).on('gform_confirmation_loaded', function(event, formId) {
      if (formId == 298) {
        // Form submitted successfully
        formSubmitted = true;
        closeModal();
        const results = calculateResults();
        renderResults(results);
      }
    });
  </script>
  -->
</body>

<?php
get_footer(); // This includes the footer.php file
?>