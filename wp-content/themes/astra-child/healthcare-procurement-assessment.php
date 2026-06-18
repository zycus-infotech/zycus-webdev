<?php
/*
Template Name: Healthcare Procurement Assessment
Description: Custom page template for displaying the Healthcare Procurement Assessment
*/
get_header(); // This includes the header.php file
?>

<style>
h1,h2,h3,h4,h5,p, span{
font-family: "Open Sans", sans-serif !important;
}
.brand img{
    max-width: 150px;
}
/*.page-id-245017 .ekit-template-content-header{*/
/*    display:none;*/
/*}*/
/*.page-id-245017 .ekit-template-content-footer{*/
/*    display:none;*/
/*}*/

:root {
  --blue-288: #002D72;
  --blue-293: #003DA5;
  --blue-639: #0095C8;
  --teal-3265: #00C7B1;
  --green: #10b981;
  --orange: #f59e0b;
  --red: #ef4444;
  --bg: #f7f9fc;
  --text: #0b1220;
  --muted: #5b6b86;
  --border: rgba(0,0,0,.08);
  --shadow: 0 14px 40px rgba(0,0,0,.12);
  --radius: 18px;
  --container: 900px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { margin: 0; padding: 0; }
body {
  font-family: "Open Sans", sans-serif !important;
  color: var(--text);
  background: var(--bg);
  line-height: 1.6;
}

.container { max-width: var(--container); margin: 0 auto; padding: 0 20px; }

/* Header */
.header {
  background: #fff;
  border-bottom: 1px solid var(--border);
  padding: 20px 0;
  text-align: center;
}
.brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-weight: 800;
  font-size: 18px;
  color: var(--blue-293);
}
.brand-dot {
  width: 18px;
  height: 18px;
  border-radius: 5px;
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-293));
}

/* Hero */
.hero {
  background: #fff;
  padding: 50px 0 60px;
  position: relative;
  overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(0,199,177,.03), rgba(0,61,165,.05));
  z-index: 0;
}
.hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
  max-width: 720px;
  margin: 0 auto;
}

.badge {
  display: inline-flex;
  gap: 8px;
  align-items: center;
  font-weight: 700;
  font-size: 13px;
  color: var(--blue-293);
  background: linear-gradient(135deg, rgba(0,199,177,.12), rgba(0,61,165,.12));
  padding: 7px 14px;
  border-radius: 999px;
  margin-bottom: 16px;
  border: 1px solid rgba(0,61,165,.15);
}
.badge-icon {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-639));
}

h1 {
  font-size: clamp(32px, 4.5vw, 46px);
  line-height: 1.1;
  margin: 0 0 16px;
  font-weight: 800;
  letter-spacing: -.02em;
  color: #0a1628;
  font-family: "Open Sans", sans-serif !important;
  text-transform: capitalize;
}
.h1-accent {
  background: linear-gradient(90deg, var(--blue-293), var(--blue-639) 50%, var(--teal-3265));
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline;
}

.subhead {
  font-size: 17px;
  color: #2d4461;
  line-height: 1.6;
  font-family: "Open Sans", sans-serif !important;
}

/* Progress Bar */
.progress-container {
  /*background: #fff;*/
  border-bottom: 1px solid var(--border);
  padding: 16px 0;
  position: sticky;
  top: 0;
  z-index: 100;
}
.progress-inner {
  max-width: var(--container);
  margin: 0 auto;
  padding: 0 20px;
}
.progress-bar {
  height: 8px;
  background: #e1e8f0;
  border-radius: 4px;
  overflow: hidden;
}
.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--teal-3265), var(--blue-293));
  border-radius: 4px;
  transition: width 0.4s ease;
  width: 0%;
}
.progress-text {
  display: flex;
  justify-content: space-between;
  margin-top: 8px;
  font-size: 13px;
  font-weight: 700;
  color: var(--muted);
}
.progress-text span:last-child { color: var(--blue-293); }

/* Assessment Section */
.assessment-section { padding: 50px 0 80px; }

/* Section Card */
.section-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  margin-bottom: 24px;
  overflow: hidden;
  transition: all .3s;
}
.section-card:hover {
  box-shadow: 0 20px 50px rgba(0,61,165,.15);
}
.section-card.completed {
  border-color: var(--teal-3265);
}

.section-header {
  padding: 24px 28px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 16px;
  cursor: pointer;
}
.btn-modal-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(0, 61, 165, .25);
}
.modal-content .gform_button {
    background: linear-gradient(135deg, #003da5, #0095c8) !important;
    color: #fff!important;
    box-shadow: 0 8px 20px rgba(0, 61, 165, .25)!important;
   
}
.modal-content .gform_button:hover {
    transform: translateY(-2px)!important;
    box-shadow: 0 12px 24px rgba(0, 61, 165, .25)!important;
    color:#fff;
}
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
.section-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}
.section-icon.blue { background: linear-gradient(135deg, rgba(0,61,165,.1), rgba(0,149,200,.1)); }
.section-icon.teal { background: linear-gradient(135deg, rgba(0,199,177,.1), rgba(0,149,200,.1)); }
.section-icon.green { background: linear-gradient(135deg, rgba(16,185,129,.1), rgba(0,199,177,.1)); }
.section-icon.orange { background: linear-gradient(135deg, rgba(245,158,11,.1), rgba(245,158,11,.05)); }
.section-icon.red { background: linear-gradient(135deg, rgba(239,68,68,.1), rgba(239,68,68,.05)); }

.section-info { flex: 1; }
.section-info h3 {
  font-size: 18px;
  font-weight: 700;
  color: #0a1628;
  margin: 0 0 4px;
}
.modal-header h3 {
  font-size: 18px;
  font-weight: 700;
  color: #fff !important;
  margin: 0 0 4px;
}
.section-info p {
  font-size: 14px;
  color: var(--muted);
  margin: 0;
}
.section-status {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #e1e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  color: #fff;
  transition: all .3s;
}
.section-status.done {
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-639));
}

.section-body {
  padding: 28px;
  display: none;
}
.section-card.active .section-body { display: block; }

/* Question */
.question { margin-bottom: 28px; }
.question:last-child { margin-bottom: 0; }
.question-label {
  font-size: 15px;
  font-weight: 600;
  color: #1e3a5f;
  margin-bottom: 14px;
  line-height: 1.5;
}

.options { display: grid; gap: 10px; }
.option {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  background: #fff;
  border: 2px solid #e1e8f0;
  border-radius: 12px;
  cursor: pointer;
  transition: all .2s;
}
.option:hover {
  border-color: var(--blue-639);
  background: rgba(0,149,200,.03);
}
.option.selected {
  border-color: var(--blue-293);
  background: linear-gradient(135deg, rgba(0,61,165,.05), rgba(0,149,200,.05));
}
.option-radio {
  width: 22px;
  height: 22px;
  border: 2px solid #c4d1dc;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all .2s;
}
.option.selected .option-radio {
  border-color: var(--blue-293);
  background: var(--blue-293);
}
.option.selected .option-radio::after {
  content: '✓';
  color: #fff;
  font-size: 12px;
  font-weight: 800;
}
.option-text {
  font-size: 14px;
  color: #2d4461;
  font-weight: 500;
}
.option.selected .option-text { color: var(--blue-293); }

/* Navigation */
.nav-buttons {
  display: flex;
  gap: 12px;
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid var(--border);
}
.btn {
  appearance: none;
  border: 0;
  cursor: pointer;
  font-weight: 700;
  font-size: 15px;
  border-radius: 12px;
  padding: 14px 24px;
  transition: all .15s;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-family: inherit;
}
.btn:active { transform: translateY(1px); }
.btn-secondary {
  background: #fff;
  border: 2px solid var(--blue-293);
  color: var(--blue-293);
}
.btn-secondary:hover { background: rgba(0,61,165,.04); color:#fff; }
.btn-primary {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  box-shadow: 0 8px 20px rgba(0,61,165,.25);
  flex: 1;
}
.btn-primary:hover {
  box-shadow: 0 12px 28px rgba(0,61,165,.35);
  transform: translateY(-2px);
  color:#fff;
}
.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

/* Results */
.results-section { display: none; padding: 50px 0 80px; }
.results-section.visible { display: block; }

.results-card {
  background: #fff;
  border: 2px solid var(--blue-293);
  border-radius: var(--radius);
  box-shadow: 0 20px 50px rgba(0,61,165,.15);
  overflow: hidden;
}
.results-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 32px;
  text-align: center;
}
.results-header h2 {
  font-size: 26px;
  font-weight: 800;
  margin: 0 0 8px;
  color:#fff;
}
.results-header p {
  font-size: 15px;
  opacity: .9;
  margin: 0;
}

.results-body { padding: 32px; }

/* Score Circle */
.score-container {
  display: flex;
  justify-content: center;
  margin-bottom: 32px;
}
.score-circle {
  width: 180px;
  height: 180px;
  border-radius: 50%;
  background: conic-gradient(var(--blue-293) 0deg, #e1e8f0 0deg);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  transition: background 1s ease;
}
.score-circle::before {
  content: '';
  width: 140px;
  height: 140px;
  background: #fff;
  border-radius: 50%;
  position: absolute;
}
.score-inner {
  position: relative;
  z-index: 1;
  text-align: center;
}
.score-value {
  font-size: 48px;
  font-weight: 800;
  color: var(--blue-293);
  line-height: 1;
}
.score-label {
  font-size: 13px;
  font-weight: 700;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .05em;
}

.maturity-badge {
  text-align: center;
  margin-bottom: 32px;
}
.maturity-level {
  display: inline-block;
  padding: 10px 24px;
  border-radius: 999px;
  font-size: 16px;
  font-weight: 700;
}
.maturity-level.beginner { background: linear-gradient(135deg, rgba(239,68,68,.1), rgba(239,68,68,.05)); color: #991b1b; }
.maturity-level.developing { background: linear-gradient(135deg, rgba(245,158,11,.1), rgba(245,158,11,.05)); color: #92400e; }
.maturity-level.established { background: linear-gradient(135deg, rgba(0,149,200,.1), rgba(0,149,200,.05)); color: #0369a1; }
.maturity-level.advanced { background: linear-gradient(135deg, rgba(0,199,177,.1), rgba(0,199,177,.05)); color: #047857; }
.maturity-level.leading { background: linear-gradient(135deg, rgba(16,185,129,.1), rgba(16,185,129,.05)); color: #065f46; }

/* Dimension Bars */
.dimensions {
  margin-bottom: 32px;
}
.dimensions h4 {
  font-size: 15px;
  font-weight: 700;
  color: #1e3a5f;
  margin: 0 0 16px;
  text-transform: uppercase;
  letter-spacing: .03em;
}
.dimension {
  margin-bottom: 16px;
}
.dimension-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 6px;
}
.dimension-name {
  font-size: 14px;
  font-weight: 700;
  color: #2d4461;
}
.dimension-score {
  font-size: 14px;
  font-weight: 700;
  color: var(--blue-293);
}
.dimension-bar {
  height: 10px;
  background: #e1e8f0;
  border-radius: 5px;
  overflow: hidden;
}
.dimension-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--teal-3265), var(--blue-293));
  border-radius: 5px;
  transition: width 0.8s ease;
}

/* Recommendations */
.recommendations {
  border-top: 1px solid var(--border);
  padding-top: 28px;
  margin-bottom: 28px;
}
.recommendations h4 {
  font-size: 15px;
  font-weight: 700;
  color: #1e3a5f;
  margin: 0 0 16px;
  text-transform: uppercase;
  letter-spacing: .03em;
}
.recommendation {
  display: flex;
  align-items: start;
  gap: 14px;
  padding: 16px;
  background: linear-gradient(135deg, rgba(0,199,177,.05), rgba(0,149,200,.05));
  border: 1px solid rgba(0,149,200,.15);
  border-radius: 12px;
  margin-bottom: 12px;
}
.recommendation:last-child { margin-bottom: 0; }
.recommendation-priority {
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  flex-shrink: 0;
}
.recommendation-priority.high { background: rgba(239,68,68,.1); color: #991b1b; }
.recommendation-priority.medium { background: rgba(245,158,11,.1); color: #92400e; }
.recommendation-priority.low { background: rgba(16,185,129,.1); color: #065f46; }
.recommendation-text {
  font-size: 14px;
  color: #2d4461;
  font-weight: 600;
  line-height: 1.5;
}

/* Benchmark */
.benchmark {
  background: linear-gradient(135deg, rgba(0,61,165,.03), rgba(0,149,200,.03));
  border: 1px solid rgba(0,61,165,.1);
  border-radius: 14px;
  padding: 20px 24px;
}
.benchmark h4 {
  font-size: 14px;
  font-weight: 700;
  color: #1e3a5f;
  margin: 0 0 14px;
  text-transform: uppercase;
  letter-spacing: .03em;
}
.benchmark-row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
}
.benchmark-row:last-child { margin-bottom: 0; }
.benchmark-label {
  width: 120px;
  font-size: 13px;
  font-weight: 700;
  color: var(--muted);
}
.benchmark-bar {
  flex: 1;
  height: 8px;
  background: #e1e8f0;
  border-radius: 4px;
  position: relative;
}
.benchmark-fill {
  height: 100%;
  border-radius: 4px;
}
.benchmark-fill.you { background: linear-gradient(90deg, var(--blue-293), var(--blue-639)); }
.benchmark-fill.avg { background: var(--orange); }
.benchmark-fill.leaders { background: var(--green); }
.benchmark-value {
  width: 40px;
  font-size: 13px;
  font-weight: 700;
  color: #1e3a5f;
  text-align: right;
}

/* Modal */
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
.modal-overlay.active { display: flex; }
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
@keyframes modalSlideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
.modal-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 30px;
  border-radius: 20px 20px 0 0;
  position: relative;
}
.modal-header h3 {
  font-size: 24px;
  margin: 0 0 8px;
  font-weight: 800;
}
.modal-header p {
  font-size: 14px;
  margin: 0;
  opacity: .95;
}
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
.modal-body { padding: 30px; }
.modal-field { margin-bottom: 20px; }
.modal-field label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #1e3a5f;
  text-transform: uppercase;
  letter-spacing: .03em;
  margin-bottom: 8px;
}
.modal-field label .required { color: var(--red); }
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

/* Footer */
footer {
  padding: 40px 0;
  color: #4b5a73;
  border-top: 1px solid var(--border);
  text-align: center;
}
.foot-text {
  font-size: 13px;
  color: var(--muted);
}
.cta-section {
  max-width: 900px;
    width: 100%;
    margin: auto;
    text-align: center;
    background: #ffffff;
    border-radius: 20px;
    padding: 50px;
    border: 2px solid #2575fc;
}

.cta-description {
     font-size: 18px;
  color: #2d4461;
  line-height: 1.6;
  font-family: "Open Sans", sans-serif !important;
    padding-bottom: 20px;
   
}

.cta-button {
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

.cta-button:hover {
    transform: translateY(-2px);
             color: white;
            box-shadow: 0 8px 20px rgba(0, 61, 165, 0.3);
}

.cta-button:active {
    transform: translateY(0);
}

.cta-disclaimer {
    font-size: 16px;
    color: #86868b;
    font-style: italic;
    line-height: 1.6;
    max-width: 680px;
    margin: 25px auto;
     padding: 25px auto;
}
.htop {
    margin-top: 120px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .htop {
    margin-top: 80px;
}
    .cta-description {
        font-size: 18px;
        margin-bottom: 28px;
    }
    
    .cta-button {
        font-size: 17px;
        padding: 16px 36px;
        width: 100%;
        max-width: 400px;
    }
    
    .cta-disclaimer {
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .htop {
    margin-top: 80px;
}
    body {
        padding: 40px 20px;
    }
    
    .cta-description {
        font-size: 16px;
    }
    
    .cta-button {
        font-size: 16px;
        padding: 15px 32px;
        max-width: 100%;
    }
    
    .cta-disclaimer {
        font-size: 14px;
    }
}

/* Responsive */
@media (max-width: 640px) {
  h1 { font-size: 28px; }
  .section-header { padding: 18px 20px; }
  .section-body { padding: 20px; }
  .results-body { padding: 24px; }
  .nav-buttons { flex-direction: column; }
  .btn-secondary { order: 2; }
}
</style>
<body>

<!-- Header -->
<!-- <header class="header">-->
<!--  <div class="brand">-->
<!--      <a href="https://www.zycus.com" target="_blank" rel="noopener noreferrer">-->
<!--    <img src="/wp-content/uploads/2025/01/zycus-new-logo.webp" alt="Zycus Logo">-->
<!--</a>-->
    <!--<div class="brand-dot"></div>-->
    <!--<span>Zycus</span>-->
<!--  </div> */-->
<!--</header> -->

<!-- Hero -->
<section class="hero htop">
  <div class="container hero-content">
    <div class="badge">
      <div class="badge-icon"></div>
      <span>Healthcare Procurement • Assessment Tool</span>
    </div>
    <h1>Healthcare Procurement <span class="h1-accent">Maturity Assessment</span></h1>
    <p class="subhead">
      Evaluate your procurement capabilities across 5 critical dimensions. Get personalized recommendations to accelerate your digital transformation.
    </p>
  </div>
</section>

<!-- Progress Bar -->
<div class="progress-container" id="progressContainer">
  <div class="progress-inner">
    <div class="progress-bar">
      <div class="progress-fill" id="progressFill"></div>
    </div>
    <div class="progress-text">
      <span id="progressLabel">Section 1 of 5</span>
      <span id="progressPercent">0% Complete</span>
    </div>
  </div>
</div>

<!-- Assessment Section -->
<section class="assessment-section" id="assessmentSection">
  <div class="container">
    
    <!-- Section 1: Process -->
    <div class="section-card active" data-section="1">
      <div class="section-header" onclick="toggleSection(1)">
        <div class="section-icon blue">📋</div>
        <div class="section-info">
          <h3>Process Maturity</h3>
          <p>Standardization and workflow efficiency</p>
        </div>
        <div class="section-status" id="status1"></div>
      </div>
      <div class="section-body">
        <div class="question" data-question="1">
          <div class="question-label">How would you describe your procurement process standardization?</div>
          <div class="options">
            <div class="option" onclick="selectOption(1, 1, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Ad-hoc processes, varies by department</div>
            </div>
            <div class="option" onclick="selectOption(1, 1, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Some documented procedures, inconsistent adoption</div>
            </div>
            <div class="option" onclick="selectOption(1, 1, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Standardized processes with regular compliance checks</div>
            </div>
            <div class="option" onclick="selectOption(1, 1, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Optimized, continuously improved processes with automation</div>
            </div>
          </div>
        </div>
        <div class="question" data-question="2">
          <div class="question-label">What percentage of purchase requests go through a formal intake workflow?</div>
          <div class="options">
            <div class="option" onclick="selectOption(1, 2, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Less than 25%</div>
            </div>
            <div class="option" onclick="selectOption(1, 2, 2)">
              <div class="option-radio"></div>
              <div class="option-text">25% - 50%</div>
            </div>
            <div class="option" onclick="selectOption(1, 2, 3)">
              <div class="option-radio"></div>
              <div class="option-text">50% - 80%</div>
            </div>
            <div class="option" onclick="selectOption(1, 2, 4)">
              <div class="option-radio"></div>
              <div class="option-text">More than 80%</div>
            </div>
          </div>
        </div>
        <div class="nav-buttons">
          <button class="btn btn-primary" onclick="nextSection(1)" id="nextBtn1" disabled>Continue →</button>
        </div>
      </div>
    </div>
    
    <!-- Section 2: Technology -->
    <div class="section-card" data-section="2">
      <div class="section-header" onclick="toggleSection(2)">
        <div class="section-icon teal">💻</div>
        <div class="section-info">
          <h3>Technology Maturity</h3>
          <p>Systems and digital capabilities</p>
        </div>
        <div class="section-status" id="status2"></div>
      </div>
      <div class="section-body">
        <div class="question" data-question="1">
          <div class="question-label">What best describes your current procurement technology environment?</div>
          <div class="options">
            <div class="option" onclick="selectOption(2, 1, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Spreadsheets and email-based processes</div>
            </div>
            <div class="option" onclick="selectOption(2, 1, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Basic ERP modules with limited functionality</div>
            </div>
            <div class="option" onclick="selectOption(2, 1, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Dedicated procurement platform with integrations</div>
            </div>
            <div class="option" onclick="selectOption(2, 1, 4)">
              <div class="option-radio"></div>
              <div class="option-text">AI-powered procurement suite with advanced analytics</div>
            </div>
          </div>
        </div>
        <div class="question" data-question="2">
          <div class="question-label">What is your current level of invoice processing automation?</div>
          <div class="options">
            <div class="option" onclick="selectOption(2, 2, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Fully manual processing</div>
            </div>
            <div class="option" onclick="selectOption(2, 2, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Some OCR scanning, manual validation</div>
            </div>
            <div class="option" onclick="selectOption(2, 2, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Automated 3-way matching for most invoices</div>
            </div>
            <div class="option" onclick="selectOption(2, 2, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Intelligent automation with exception handling</div>
            </div>
          </div>
        </div>
        <div class="nav-buttons">
          <button class="btn btn-secondary" onclick="prevSection(2)">← Back</button>
          <button class="btn btn-primary" onclick="nextSection(2)" id="nextBtn2" disabled>Continue →</button>
        </div>
      </div>
    </div>
    
    <!-- Section 3: Data & Analytics -->
    <div class="section-card" data-section="3">
      <div class="section-header" onclick="toggleSection(3)">
        <div class="section-icon green">📊</div>
        <div class="section-info">
          <h3>Data & Analytics</h3>
          <p>Spend visibility and insights</p>
        </div>
        <div class="section-status" id="status3"></div>
      </div>
      <div class="section-body">
        <div class="question" data-question="1">
          <div class="question-label">What level of spend visibility do you currently have?</div>
          <div class="options">
            <div class="option" onclick="selectOption(3, 1, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Less than 40% of spend is visible and classified</div>
            </div>
            <div class="option" onclick="selectOption(3, 1, 2)">
              <div class="option-radio"></div>
              <div class="option-text">40% - 60% visibility with basic categorization</div>
            </div>
            <div class="option" onclick="selectOption(3, 1, 3)">
              <div class="option-radio"></div>
              <div class="option-text">60% - 85% visibility with detailed taxonomy</div>
            </div>
            <div class="option" onclick="selectOption(3, 1, 4)">
              <div class="option-radio"></div>
              <div class="option-text">85%+ visibility with AI-driven classification</div>
            </div>
          </div>
        </div>
        <div class="question" data-question="2">
          <div class="question-label">How accurate is your commodity code classification?</div>
          <div class="options">
            <div class="option" onclick="selectOption(3, 2, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Poor - significant miscategorization issues</div>
            </div>
            <div class="option" onclick="selectOption(3, 2, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Fair - 60-75% accuracy</div>
            </div>
            <div class="option" onclick="selectOption(3, 2, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Good - 75-90% accuracy</div>
            </div>
            <div class="option" onclick="selectOption(3, 2, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Excellent - 95%+ with continuous improvement</div>
            </div>
          </div>
        </div>
        <div class="nav-buttons">
          <button class="btn btn-secondary" onclick="prevSection(3)">← Back</button>
          <button class="btn btn-primary" onclick="nextSection(3)" id="nextBtn3" disabled>Continue →</button>
        </div>
      </div>
    </div>
    
    <!-- Section 4: Regulatory -->
    <div class="section-card" data-section="4">
      <div class="section-header" onclick="toggleSection(4)">
        <div class="section-icon orange">⚖️</div>
        <div class="section-info">
          <h3>Regulatory Readiness</h3>
          <p>Compliance and audit capabilities</p>
        </div>
        <div class="section-status" id="status4"></div>
      </div>
      <div class="section-body">
        <div class="question" data-question="1">
          <div class="question-label">How compliant are your procurement systems with 21 CFR Part 11?</div>
          <div class="options">
            <div class="option" onclick="selectOption(4, 1, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Not compliant - no electronic signature controls</div>
            </div>
            <div class="option" onclick="selectOption(4, 1, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Partially compliant - some controls in place</div>
            </div>
            <div class="option" onclick="selectOption(4, 1, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Mostly compliant - documented procedures</div>
            </div>
            <div class="option" onclick="selectOption(4, 1, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Fully compliant with validated systems</div>
            </div>
          </div>
        </div>
        <div class="question" data-question="2">
          <div class="question-label">How do you enforce regulatory clauses in supplier contracts?</div>
          <div class="options">
            <div class="option" onclick="selectOption(4, 2, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Manual review of each contract</div>
            </div>
            <div class="option" onclick="selectOption(4, 2, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Standard templates with periodic audits</div>
            </div>
            <div class="option" onclick="selectOption(4, 2, 3)">
              <div class="option-radio"></div>
              <div class="option-text">CLM with clause library and tracking</div>
            </div>
            <div class="option" onclick="selectOption(4, 2, 4)">
              <div class="option-radio"></div>
              <div class="option-text">AI-enforced clause compliance with alerts</div>
            </div>
          </div>
        </div>
        <div class="nav-buttons">
          <button class="btn btn-secondary" onclick="prevSection(4)">← Back</button>
          <button class="btn btn-primary" onclick="nextSection(4)" id="nextBtn4" disabled>Continue →</button>
        </div>
      </div>
    </div>
    
    <!-- Section 5: Supplier Risk -->
    <div class="section-card" data-section="5">
      <div class="section-header" onclick="toggleSection(5)">
        <div class="section-icon red">🛡️</div>
        <div class="section-info">
          <h3>Supplier Risk Management</h3>
          <p>Risk monitoring and mitigation</p>
        </div>
        <div class="section-status" id="status5"></div>
      </div>
      <div class="section-body">
        <div class="question" data-question="1">
          <div class="question-label">How do you currently monitor supplier risk?</div>
          <div class="options">
            <div class="option" onclick="selectOption(5, 1, 1)">
              <div class="option-radio"></div>
              <div class="option-text">Reactive - address issues as they arise</div>
            </div>
            <div class="option" onclick="selectOption(5, 1, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Annual supplier reviews and scorecards</div>
            </div>
            <div class="option" onclick="selectOption(5, 1, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Quarterly monitoring with risk dashboards</div>
            </div>
            <div class="option" onclick="selectOption(5, 1, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Continuous AI-powered risk intelligence</div>
            </div>
          </div>
        </div>
        <div class="question" data-question="2">
          <div class="question-label">What is your alternate supplier strategy for critical categories?</div>
          <div class="options">
            <div class="option" onclick="selectOption(5, 2, 1)">
              <div class="option-radio"></div>
              <div class="option-text">No formal alternate supplier program</div>
            </div>
            <div class="option" onclick="selectOption(5, 2, 2)">
              <div class="option-radio"></div>
              <div class="option-text">Some alternates identified, not qualified</div>
            </div>
            <div class="option" onclick="selectOption(5, 2, 3)">
              <div class="option-radio"></div>
              <div class="option-text">Qualified alternates for most critical items</div>
            </div>
            <div class="option" onclick="selectOption(5, 2, 4)">
              <div class="option-radio"></div>
              <div class="option-text">Active dual-sourcing with continuous qualification</div>
            </div>
          </div>
        </div>
        <div class="nav-buttons">
          <button class="btn btn-secondary" onclick="prevSection(5)">← Back</button>
          <button class="btn btn-primary" onclick="completeAssessment()" id="nextBtn5" disabled>View My Results →</button>
        </div>
      </div>
    </div>
    
  </div>
</section>

<!-- Results Section -->
<section class="results-section" id="resultsSection">
  <div class="container">
    <div class="results-card">
      <div class="results-header">
        <h2>Your Maturity Assessment Results</h2>
        <p>Based on your responses across 5 critical dimensions</p>
      </div>
      <div class="results-body">
        
        <div class="score-container">
          <div class="score-circle" id="scoreCircle">
            <div class="score-inner">
              <div class="score-value" id="totalScore">0</div>
              <div class="score-label">of 40</div>
            </div>
          </div>
        </div>
        
        <div class="maturity-badge">
          <span class="maturity-level" id="maturityLevel">Beginner</span>
        </div>
        
        <div class="dimensions">
          <h4>Dimension Breakdown</h4>
          <div class="dimension">
            <div class="dimension-header">
              <span class="dimension-name">Process Maturity</span>
              <span class="dimension-score" id="dim1Score">0/8</span>
            </div>
            <div class="dimension-bar">
              <div class="dimension-fill" id="dim1Fill" style="width: 0%"></div>
            </div>
          </div>
          <div class="dimension">
            <div class="dimension-header">
              <span class="dimension-name">Technology Maturity</span>
              <span class="dimension-score" id="dim2Score">0/8</span>
            </div>
            <div class="dimension-bar">
              <div class="dimension-fill" id="dim2Fill" style="width: 0%"></div>
            </div>
          </div>
          <div class="dimension">
            <div class="dimension-header">
              <span class="dimension-name">Data & Analytics</span>
              <span class="dimension-score" id="dim3Score">0/8</span>
            </div>
            <div class="dimension-bar">
              <div class="dimension-fill" id="dim3Fill" style="width: 0%"></div>
            </div>
          </div>
          <div class="dimension">
            <div class="dimension-header">
              <span class="dimension-name">Regulatory Readiness</span>
              <span class="dimension-score" id="dim4Score">0/8</span>
            </div>
            <div class="dimension-bar">
              <div class="dimension-fill" id="dim4Fill" style="width: 0%"></div>
            </div>
          </div>
          <div class="dimension">
            <div class="dimension-header">
              <span class="dimension-name">Supplier Risk Management</span>
              <span class="dimension-score" id="dim5Score">0/8</span>
            </div>
            <div class="dimension-bar">
              <div class="dimension-fill" id="dim5Fill" style="width: 0%"></div>
            </div>
          </div>
        </div>
        
        <div class="recommendations">
          <h4>Priority Recommendations</h4>
          <div id="recommendationsList"></div>
        </div>
        
        <div class="benchmark">
          <h4>How You Compare</h4>
          <div class="benchmark-row">
            <span class="benchmark-label">Your Score</span>
            <div class="benchmark-bar">
              <div class="benchmark-fill you" id="benchmarkYou" style="width: 0%"></div>
            </div>
            <span class="benchmark-value" id="benchmarkYouVal">0%</span>
          </div>
          <div class="benchmark-row">
            <span class="benchmark-label">Industry Avg</span>
            <div class="benchmark-bar">
              <div class="benchmark-fill avg" style="width: 48%"></div>
            </div>
            <span class="benchmark-value">48%</span>
          </div>
          <div class="benchmark-row">
            <span class="benchmark-label">Leaders</span>
            <div class="benchmark-bar">
              <div class="benchmark-fill leaders" style="width: 85%"></div>
            </div>
            <span class="benchmark-value">85%</span>
          </div>
        </div>
        
      </div>
    </div>
     <div class="cta-section" style="text-align:center; margin-top:30px;"> 
     <p class="cta-description">Get a custom roadmap based on your results — and see what similar teams focused on first.</p> </br>
     <a href="https://www.zycus.com/contact-us" class="cta-button">Book a 30-Min Strategy Session</a></br>
     <p class="cta-disclaimer">No pitch. Just a procurement expert walking through your priorities and what's realistic for your timeline.</p> 
     </div>
  </div>
 
</section>

<!-- Footer -->
<!--<footer>-->
<!--  <div class="container">-->
<!--    <div class="brand">-->
<!--      <img src="/wp-content/uploads/2025/01/zycus-new-logo.webp">-->
<!--    </div>-->
<!--    <p class="foot-text">© 2025 Zycus Inc. All rights reserved.</p>-->
<!--  </div>-->
<!--</footer>-->

<!-- Lead Capture Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-content">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3>Unlock Your Results</h3>
      <p>Get your personalized maturity score and recommendations</p>
    </div>
    <div class="modal-body">
         <?php echo do_shortcode('[gravityform id="292" title="false" description="false" ajax="true" ajax="true"]'); ?>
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
// State
const answers = { 1: {}, 2: {}, 3: {}, 4: {}, 5: {} };
const sectionComplete = { 1: false, 2: false, 3: false, 4: false, 5: false };

function selectOption(section, question, value) {
  answers[section][question] = value;
  
  // Update UI
  const sectionCard = document.querySelector(`[data-section="${section}"]`);
  const questionEl = sectionCard.querySelectorAll('.question')[question - 1];
  questionEl.querySelectorAll('.option').forEach((opt, i) => {
    opt.classList.toggle('selected', i === value - 1);
  });
  
  // Check if section complete
  if (Object.keys(answers[section]).length === 2) {
    sectionComplete[section] = true;
    document.getElementById(`status${section}`).classList.add('done');
    document.getElementById(`status${section}`).textContent = '✓';
    document.getElementById(`nextBtn${section}`).disabled = false;
  }
  
  updateProgress();
}

function toggleSection(section) {
  document.querySelectorAll('.section-card').forEach(card => {
    card.classList.remove('active');
  });
  document.querySelector(`[data-section="${section}"]`).classList.add('active');
}

function nextSection(current) {
  if (current < 5) {
    toggleSection(current + 1);
    // Scroll to the next section card
    const nextCard = document.querySelector(`[data-section="${current + 1}"]`);
    if (nextCard) {
      nextCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
}

function prevSection(current) {
  if (current > 1) {
    toggleSection(current - 1);
    // Scroll to the previous section card
    const prevCard = document.querySelector(`[data-section="${current - 1}"]`);
    if (prevCard) {
      prevCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
}

function updateProgress() {
  const completed = Object.values(sectionComplete).filter(Boolean).length;
  const percent = (completed / 5) * 100;
  
  document.getElementById('progressFill').style.width = percent + '%';
  document.getElementById('progressLabel').textContent = `Section ${Math.min(completed + 1, 5)} of 5`;
  document.getElementById('progressPercent').textContent = Math.round(percent) + '% Complete';
}

function completeAssessment() {
  openModal();
}

function openModal() {
  document.getElementById('leadModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('leadModal').classList.remove('active');
  document.body.style.overflow = 'auto';
}

document.getElementById('leadModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// function submitLead(event) {
//   event.preventDefault();
  
//   const email = document.getElementById('email').value;
//   if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
//     alert('Please enter a valid email address.');
//     return;
//   }
  
//   const leadData = {
//     firstName: document.getElementById('firstName').value,
//     lastName: document.getElementById('lastName').value,
//     email: email,
//     company: document.getElementById('company').value,
//     title: document.getElementById('title').value || '',
//     source: 'Maturity Assessment',
//     timestamp: new Date().toISOString()
//   };
  
//   console.log('Lead captured:', leadData);
//   closeModal();
//   showResults();
// }



function showResults() {
  // Calculate scores
  const dimScores = {};
  for (let i = 1; i <= 5; i++) {
    dimScores[i] = (answers[i][1] || 0) + (answers[i][2] || 0);
  }
  const totalScore = Object.values(dimScores).reduce((a, b) => a + b, 0);
  const percentage = Math.round((totalScore / 40) * 100);
  
  // Determine maturity level
  let level, levelClass;
  if (percentage < 30) { level = 'Beginner'; levelClass = 'beginner'; }
  else if (percentage < 50) { level = 'Developing'; levelClass = 'developing'; }
  else if (percentage < 70) { level = 'Established'; levelClass = 'established'; }
  else if (percentage < 85) { level = 'Advanced'; levelClass = 'advanced'; }
  else { level = 'Leading'; levelClass = 'leading'; }
  
  // Hide assessment, show results
  document.getElementById('assessmentSection').style.display = 'none';
  document.getElementById('progressContainer').style.display = 'none';
  document.getElementById('resultsSection').classList.add('visible');
  
  // Animate score circle
  setTimeout(() => {
    document.getElementById('scoreCircle').style.background = 
      `conic-gradient(var(--blue-293) ${percentage * 3.6}deg, #e1e8f0 0deg)`;
    document.getElementById('totalScore').textContent = totalScore;
  }, 100);
  
  // Set maturity level
  const levelEl = document.getElementById('maturityLevel');
  levelEl.textContent = level;
  levelEl.className = 'maturity-level ' + levelClass;
  
  // Set dimension scores
  const dimNames = ['Process Maturity', 'Technology Maturity', 'Data & Analytics', 'Regulatory Readiness', 'Supplier Risk Management'];
  for (let i = 1; i <= 5; i++) {
    document.getElementById(`dim${i}Score`).textContent = `${dimScores[i]}/8`;
    setTimeout(() => {
      document.getElementById(`dim${i}Fill`).style.width = `${(dimScores[i] / 8) * 100}%`;
    }, 100 + i * 100);
  }
  
  // Generate recommendations
  const recs = [];
  if (dimScores[5] < 5) recs.push({ priority: 'high', text: 'Implement Supplier Risk Monitoring – Your reactive approach leaves you vulnerable to supply disruptions.' });
  if (dimScores[2] < 5) recs.push({ priority: 'high', text: 'Modernize Procurement Technology – Current systems limit efficiency and visibility.' });
  if (dimScores[4] < 5) recs.push({ priority: 'high', text: 'Strengthen Regulatory Compliance – Healthcare regulations require robust audit trails.' });
  if (dimScores[3] < 5) recs.push({ priority: 'medium', text: 'Improve Spend Visibility – Better classification enables strategic sourcing.' });
  if (dimScores[1] < 5) recs.push({ priority: 'medium', text: 'Standardize Procurement Processes – Consistency reduces maverick spend.' });
  if (recs.length === 0) recs.push({ priority: 'low', text: 'Continue Optimization – Focus on AI and advanced analytics adoption.' });
  
  document.getElementById('recommendationsList').innerHTML = recs.slice(0, 4).map(r => `
    <div class="recommendation">
      <span class="recommendation-priority ${r.priority}">${r.priority}</span>
      <span class="recommendation-text">${r.text}</span>
    </div>
  `).join('');
  
  // Set benchmark
  setTimeout(() => {
    document.getElementById('benchmarkYou').style.width = percentage + '%';
    document.getElementById('benchmarkYouVal').textContent = percentage + '%';
  }, 500);
  
  window.scrollTo({ top: 0, behavior: 'smooth' });
}



</script>

<script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 292) {
        console.log("GF 292 confirmation callback fired!");

        closeModal();
        showResults();
    }
});
</script>
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 


<?php
get_footer(); // This includes the footer.php file
?>