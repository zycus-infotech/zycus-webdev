<?php
/*
Template Name: FB Indirect Proc Calculator
Description: Custom page template for displaying the F&B Indirect Procurement Savings Calculator
*/
get_header(); // This includes the header.php file
?>

<style>
/* Reset and Base Styles */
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
    overflow-x: hidden;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Raleway', sans-serif;
    font-weight: 600;
    color: #002d72;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.container-wide {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Header */
.header {
    background: white;
    padding: 20px 0;
    box-shadow: 0 2px 8px rgba(0, 45, 114, 0.08);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 24px;
    font-weight: 700;
    color: #002d72;
}

.brand-dot {
    width: 12px;
    height: 12px;
    background: #00B5AD;
    border-radius: 50%;
}

.nav-links {
    display: flex;
    gap: 30px;
}

.nav-links a {
    color: #002d72;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: color 0.3s ease;
}

.nav-links a:hover {
    color: #00B5AD;
}

/* Top Section */
.top-section {
    background: linear-gradient(135deg, rgba(0, 45, 114, 0.03) 0%, rgba(0, 181, 173, 0.03) 100%);
    padding: 160px 0 40px;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
}

.industry-label {
    display: inline-block;
    background: rgba(0, 181, 173, 0.1);
    color: #002d72;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 15px;
    letter-spacing: 0.3px;
}

.top-section h1 {
    font-size: 36px;
    line-height: 1.3;
    margin-bottom: 12px;
    color: #002d72;
}

.tool-description {
    font-size: 16px;
    color: #6B7280;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Calculator Section */
.calculator-section {
    padding: 60px 0;
    background: white;
}

.calculator-grid {
    display: grid;
    grid-template-columns: 45% 55%;
    gap: 40px;
    margin-bottom: 60px;
}

/* Input Section */
.input-section {
    position: sticky;
    top: 100px;
    height: fit-content;
}

.section-card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 45, 114, 0.1);
}

.section-header-title h2 {
    font-size: 28px;
    margin-bottom: 8px;
    color: #002d72;
}

.section-header-title p {
    font-size: 14px;
    color: #6B7280;
    margin-bottom: 30px;
}

.section-body {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.input-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.input-group label {
    font-size: 14px;
    font-weight: 500;
    color: #002d72;
}

.value-display {
    font-size: 16px;
    font-weight: 700;
    color: #00B5AD;
}

.slider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: #e5e7eb;
    outline: none;
    -webkit-appearance: none;
}

.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #00B5AD;
    cursor: pointer;
    transition: all 0.3s ease;
}

.slider::-webkit-slider-thumb:hover {
    background: #009a92;
    transform: scale(1.2);
}

.slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #00B5AD;
    cursor: pointer;
    border: none;
    transition: all 0.3s ease;
}

.slider::-moz-range-thumb:hover {
    background: #009a92;
    transform: scale(1.2);
}

.slider-labels {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #6B7280;
    margin-top: 5px;
}

.text-input {
    width: 100%;
    padding: 12px;
    border: 2px solid #e5e7eb;
    border-radius: 6px;
    font-size: 14px;
    color: #002d72;
    transition: all 0.3s ease;
}

.text-input:focus {
    outline: none;
    border-color: #00B5AD;
}

/* Results Section */
.results-section {
    display: flex;
    flex-direction: column;
}

/* Gate Card */
.gate-card {
    background: white;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 4px 12px rgba(0, 45, 114, 0.1);
    text-align: center;
}

.gate-header {
    margin-bottom: 30px;
}

.gate-icon {
    font-size: 48px;
    margin-bottom: 20px;
}

.gate-card h2 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #002d72;
}

.gate-card p {
    font-size: 14px;
    color: #6B7280;
}

.gate-body {
    max-width: 400px;
    margin: 0 auto;
}

/* Gravity Forms Styling in Gate */
.gate-body .gform_wrapper {
    margin: 0 !important;
}

.gate-body .gform_body {
    margin-bottom: 15px;
}

.gate-body .gfield {
    margin-bottom: 15px !important;
    text-align: left;
}

.gate-body .gfield_label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #002d72;
    margin-bottom: 6px;
}

.gate-body .ginput_container input {
    width: 100%;
    padding: 12px;
    border: 2px solid #e5e7eb;
    border-radius: 6px;
    font-size: 14px;
    color: #002d72;
    transition: all 0.3s ease;
}

.gate-body .ginput_container input:focus {
    outline: none;
    border-color: #00B5AD;
}

.gate-body .gform_footer {
    margin: 0 !important;
    padding: 0 !important;
}

.gate-body .validation_error {
    display: none;
}

.gate-note {
    font-size: 12px;
    color: #6B7280;
    margin-top: 15px;
}

/* Results Card */
.results-card {
    background: white;
    border-radius: 12px;
    padding: 40px;
    box-shadow: 0 4px 12px rgba(0, 45, 114, 0.1);
}

.results-card.hidden {
    display: none;
}

.results-header {
    text-align: center;
    margin-bottom: 40px;
}

.results-header h3 {
    font-size: 14px;
    font-weight: 600;
    color: #6B7280;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.total-amount {
    font-size: 56px;
    font-weight: 800;
    color: #00B5AD;
    margin-bottom: 10px;
}

.roi-subtitle {
    font-size: 14px;
    color: #6B7280;
}

.roi-subtitle span {
    font-weight: 600;
    color: #002d72;
}

/* Metrics Grid */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

.metric-card {
    background: #f9fafb;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.metric-icon {
    font-size: 32px;
    margin-bottom: 10px;
}

.metric-value {
    font-size: 24px;
    font-weight: 700;
    color: #002d72;
    margin-bottom: 5px;
}

.metric-label {
    font-size: 11px;
    font-weight: 600;
    color: #6B7280;
    letter-spacing: 0.5px;
}

/* Savings Breakdown */
.savings-breakdown {
    background: #f9fafb;
    border-radius: 8px;
    padding: 25px;
}

.savings-breakdown h4 {
    font-size: 16px;
    margin-bottom: 20px;
    color: #002d72;
}

.savings-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
}

.savings-item:last-child {
    border-bottom: none;
}

.savings-item-header {
    display: flex;
    align-items: center;
    gap: 10px;
}

.savings-item-icon {
    font-size: 20px;
}

.savings-item-title {
    font-size: 14px;
    color: #002d72;
}

.savings-item-amount {
    font-size: 16px;
    font-weight: 700;
    color: #00B5AD;
}

/* Recommendations Section */
.recommendations-section {
    margin-top: 40px;
}

.recommendations-section.hidden {
    display: none;
}

.recommendations-header {
    text-align: center;
    margin-bottom: 40px;
}

.recommendations-header h2 {
    font-size: 32px;
    margin-bottom: 10px;
    color: #002d72;
}

.recommendations-header p {
    font-size: 16px;
    color: #6B7280;
}

.recommendations-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.recommendation-card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 45, 114, 0.08);
    position: relative;
    border-left: 4px solid transparent;
    transition: all 0.3s ease;
}

.recommendation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 45, 114, 0.12);
}

.recommendation-card.priority-high {
    border-left-color: #ef4444;
}

.recommendation-card.priority-medium {
    border-left-color: #f59e0b;
}

.rec-priority-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 15px;
}

.priority-high .rec-priority-badge {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.priority-medium .rec-priority-badge {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.rec-icon {
    font-size: 36px;
    margin-bottom: 15px;
}

.recommendation-card h3 {
    font-size: 20px;
    margin-bottom: 12px;
    color: #002d72;
}

.recommendation-card p {
    font-size: 14px;
    color: #6B7280;
    line-height: 1.6;
    margin-bottom: 15px;
}

.recommendation-card strong {
    color: #002d72;
    font-weight: 600;
}

.rec-timeline {
    font-size: 12px;
    color: #00B5AD;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Benefits Section */
.benefits-section {
    padding: 80px 0;
    background: white;
}

.section-header-center {
    text-align: center;
    margin-bottom: 50px;
}

.section-header-center h2 {
    font-size: 36px;
    margin-bottom: 15px;
    color: #002d72;
}

.section-header-center p {
    font-size: 16px;
    color: #6B7280;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

.benefit-card {
    background: #f9fafb;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
}

.benefit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 45, 114, 0.1);
}

.benefit-icon {
    font-size: 56px;
    margin-bottom: 20px;
}

/* Individual icon colors - Solid Pantone brand colors */
.benefit-card:nth-child(1) .benefit-icon {
    color: #FF6B35; /* Orange - Fast Implementation */
}

.benefit-card:nth-child(2) .benefit-icon {
    color: #C2185B; /* Magenta/Pink - Measurable ROI */
}

.benefit-card:nth-child(3) .benefit-icon {
    color: #7B2CBF; /* Purple - AI-Powered */
}

.benefit-card:nth-child(4) .benefit-icon {
    color: #1E88E5; /* Blue - Complete Visibility */
}

.benefit-card h3 {
    font-size: 18px;
    margin-bottom: 12px;
    color: #002d72;
}

.benefit-card p {
    font-size: 14px;
    color: #6B7280;
    line-height: 1.6;
}

/* Merlin AI Section */
.merlin-section {
    padding: 80px 0;
    background: linear-gradient(135deg, rgba(0, 45, 114, 0.03) 0%, rgba(0, 181, 173, 0.03) 100%);
}

.merlin-header {
    text-align: center;
    margin-bottom: 50px;
}

.merlin-header h2 {
    font-size: 36px;
    margin-bottom: 15px;
    color: #002d72;
}

.merlin-header p {
    font-size: 16px;
    color: #6B7280;
}

.merlin-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.merlin-card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0, 45, 114, 0.08);
    transition: all 0.3s ease;
}

.merlin-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 45, 114, 0.12);
}

.merlin-card.merlin-primary {
    background: linear-gradient(135deg, #002d72 0%, #001a3d 100%);
    color: white;
}

.merlin-card.merlin-primary h3,
.merlin-card.merlin-primary p {
    color: white;
}

.merlin-icon {
    font-size: 56px;
    margin-bottom: 20px;
}

/* Merlin Intake Agent - Pink on dark bg */
.merlin-card.merlin-primary .merlin-icon {
    color: #E91E63; /* Pink */
}

/* Merlin Negotiation Agent - Magenta */
.merlin-card:nth-child(2) .merlin-icon {
    color: #C2185B; /* Magenta */
}

/* Merlin Contract Agent - Purple */
.merlin-card:nth-child(3) .merlin-icon {
    color: #9C27B0; /* Purple */
}

/* Merlin AP Agent - Cyan */
.merlin-card:nth-child(4) .merlin-icon {
    color: #00BCD4; /* Cyan */
}

.merlin-card h3 {
    font-size: 18px;
    margin-bottom: 12px;
    color: #002d72;
}

.merlin-card p {
    font-size: 14px;
    color: #6B7280;
    line-height: 1.6;
}

.merlin-footer {
    text-align: center;
    margin-top: 40px;
}

.merlin-link {
    color: #00B5AD;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: color 0.3s ease;
}

.merlin-link:hover {
    color: #009a92;
}

/* CTA Section */
.cta-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #002d72 0%, #001a3d 100%);
    text-align: center;
}

.cta-content h2 {
    font-size: 40px;
    margin-bottom: 15px;
    color: white;
}

.cta-content p {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 30px;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

/* Updated Button Styles */
.btn-unlock,
.gate-body .gform_button,
.btn-primary-large,
.btn-secondary-large {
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
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-unlock:hover,
.gate-body .gform_button:hover,
.btn-primary-large:hover,
.btn-secondary-large:hover {
    background-color: #0035af !important;
    color: #fff !important;
    border-color: #0035af !important;
}

.btn-unlock,
.gate-body .gform_button {
    width: 100%;
    margin-top: 10px;
}

/* Footer */
.footer {
    background: #002d72;
    padding: 40px 0;
    color: white;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-left .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 10px;
}

.footer-tagline {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.7);
}

.footer-text {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.7);
}

/* Utility Classes */
.hidden {
    display: none !important;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .calculator-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .input-section {
        position: relative;
        top: 0;
    }
}

@media (max-width: 968px) {
    .top-section h1 {
        font-size: 28px;
    }
    
    .benefits-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .merlin-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .recommendations-grid {
        grid-template-columns: 1fr;
    }
    
    .metrics-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .top-section {
    background: linear-gradient(135deg, rgba(0, 45, 114, 0.03) 0%, rgba(0, 181, 173, 0.03) 100%);
    padding: 90px 0 40px;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
}
    /* Mobile Button Styles */
    .btn-unlock,
    .gate-body .gform_button,
    .btn-primary-large,
    .btn-secondary-large {
        padding: 10px 15px !important;
        font-size: 15px !important;
    }
}

@media (max-width: 640px) {
    .nav-links {
        display: none;
    }
    
    .top-section h1 {
        font-size: 24px;
    }
    
    .tool-description {
        font-size: 14px;
    }
    
    .benefits-grid,
    .merlin-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .total-amount {
        font-size: 40px;
    }
    
    .section-card {
        padding: 20px;
    }
}
</style>

<!-- Header -->


<!-- Top Section -->
<section class="top-section">
    <div class="container">
        <div class="industry-label">Specialty Food & Beverage Manufacturing</div>
        <h1>Indirect Procurement Savings Calculator</h1>
        <p class="tool-description">Calculate your potential savings in MRO, IT, Facilities & Services procurement and discover how AI can optimize your operations</p>
    </div>
</section>

<!-- Calculator Section -->
<section class="calculator-section" id="calculator">
    <div class="container-wide">
        
        <div class="calculator-grid">
            <!-- Left Side: Input Section -->
            <div class="input-section">
                <div class="section-card">
                    <div class="section-header-title">
                        <h2>Your Indirect Spend Profile</h2>
                        <p>Enter your business metrics</p>
                    </div>
                    <div class="section-body">
                        
                        <!-- Annual Revenue -->
                        <div class="input-group">
                            <div class="input-header">
                                <label for="annualRevenue">Annual Spend ($M)</label>
                                <span class="value-display" id="revenueDisplay">$100M</span>
                            </div>
                            <input type="range" id="annualRevenue" min="10" max="1000" value="100" step="10" class="slider">
                            <div class="slider-labels">
                                <span>$10M</span>
                                <span>$1B</span>
                            </div>
                        </div>

                        <!-- Indirect Spend % -->
                        <div class="input-group">
                            <div class="input-header">
                                <label for="indirectSpend">Estimated Indirect Spend %</label>
                                <span class="value-display" id="indirectSpendDisplay">25%</span>
                            </div>
                            <input type="range" id="indirectSpend" min="10" max="40" value="25" step="1" class="slider">
                            <div class="slider-labels">
                                <span>10%</span>
                                <span>40%</span>
                            </div>
                        </div>

                        <!-- Number of Suppliers -->
                        <div class="input-group">
                            <label for="supplierCount">Number of Indirect Suppliers</label>
                            <input type="number" id="supplierCount" value="92" min="1" class="text-input" placeholder="e.g., 92">
                        </div>

                        <!-- Maverick Buying % -->
                        <div class="input-group">
                            <div class="input-header">
                                <label for="maverickBuying">Maverick Buying Estimate %</label>
                                <span class="value-display" id="maverickDisplay">50%</span>
                            </div>
                            <input type="range" id="maverickBuying" min="0" max="80" value="50" step="5" class="slider">
                            <div class="slider-labels">
                                <span>0%</span>
                                <span>80%</span>
                            </div>
                        </div>

                        <!-- Procurement FTEs -->
                        <div class="input-group">
                            <label for="procurementFTEs">Current Procurement FTEs</label>
                            <input type="number" id="procurementFTEs" value="3" min="1" step="0.1" class="text-input" placeholder="e.g., 3">
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Side: Results Section (Gated) -->
            <div class="results-section">
                
                <!-- Gated Form (Initially Visible) -->
                <div class="gate-card" id="gateCard">
                    <div class="gate-header">
                        <div class="gate-icon">🔒</div>
                        <h2>See Your Savings</h2>
                        <p>Enter your details to unlock your personalized savings analysis</p>
                    </div>
                    <div class="gate-body">
                        <?php echo do_shortcode('[gravityform id="303" title="false" description="false" ajax="true"]'); ?>
                        <p class="gate-note">Your information is secure. We'll send you a detailed report.</p>
                    </div>
                </div>

                <!-- Results Card (Hidden Initially) -->
                <div class="results-card hidden" id="resultsCard">
                    <div class="results-header">
                        <h3>YOUR SAVINGS POTENTIAL</h3>
                        <div class="total-amount" id="totalSavings">$2.2 M</div>
                        <div class="roi-subtitle">
                            <span id="savingsPercentage">8.8%</span> of Indirect Spend | Annual ROI: <span id="roiPercentage">1,450%</span>
                        </div>
                    </div>

                    <!-- Key Metrics -->
                    <div class="metrics-grid">
                        <div class="metric-card">
                            <div class="metric-icon">⏱</div>
                            <div class="metric-value" id="paybackPeriod">10.4 mo</div>
                            <div class="metric-label">PAYBACK PERIOD</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-icon">📈</div>
                            <div class="metric-value" id="threeYearROI">$6.5M</div>
                            <div class="metric-label">3-YEAR VALUE</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-icon">👤</div>
                            <div class="metric-value" id="timeSaved">0.9 FTE</div>
                            <div class="metric-label">TIME SAVED</div>
                        </div>
                    </div>

                    <!-- Savings Breakdown -->
                    <div class="savings-breakdown">
                        <h4>Savings Breakdown</h4>
                        
                        <div class="savings-item">
                            <div class="savings-item-header">
                                <span class="savings-item-icon">🎯</span>
                                <span class="savings-item-title">Maverick Buying Elimination</span>
                            </div>
                            <div class="savings-item-amount" id="maverickSavings">$750K</div>
                        </div>

                        <div class="savings-item">
                            <div class="savings-item-header">
                                <span class="savings-item-icon">💻</span>
                                <span class="savings-item-title">IT License Recovery</span>
                            </div>
                            <div class="savings-item-amount" id="itLicenseSavings">$455K</div>
                        </div>

                        <div class="savings-item">
                            <div class="savings-item-header">
                                <span class="savings-item-icon">✂️</span>
                                <span class="savings-item-title">Supplier Consolidation</span>
                            </div>
                            <div class="savings-item-amount" id="consolidationSavings">$450K</div>
                        </div>

                        <div class="savings-item">
                            <div class="savings-item-header">
                                <span class="savings-item-icon">👥</span>
                                <span class="savings-item-title">Temp Labor Optimization</span>
                            </div>
                            <div class="savings-item-amount" id="tempLaborSavings">$450K</div>
                        </div>

                        <div class="savings-item">
                            <div class="savings-item-header">
                                <span class="savings-item-icon">🤝</span>
                                <span class="savings-item-title">Tail Spend Optimization</span>
                            </div>
                            <div class="savings-item-amount" id="tailSpendSavings">$125K</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Consultative Recommendations Section -->
        <div class="recommendations-section hidden" id="recommendationsSection">
            <div class="recommendations-header">
                <h2>Your Procurement Optimization Roadmap</h2>
                <p>Based on your profile, here are the priority areas for immediate impact</p>
            </div>
            
            <div class="recommendations-grid">
                <div class="recommendation-card priority-high">
                    <div class="rec-priority-badge">HIGH PRIORITY</div>
                    <div class="rec-icon">🎯</div>
                    <h3>Eliminate Maverick Buying</h3>
                    <p>Implement Intake Orchestration to enforce contract compliance and eliminate <strong id="recMaverickPercent">50%</strong> off-contract spend, saving <strong id="recMaverickSavings">$750K</strong>.</p>
                    <div class="rec-timeline">⏱ Implementation: 2-3 months</div>
                </div>

                <div class="recommendation-card priority-high">
                    <div class="rec-priority-badge">HIGH PRIORITY</div>
                    <div class="rec-icon">💻</div>
                    <h3>IT License Optimization</h3>
                    <p>Conduct AI-powered license audit to identify duplicate and unused software, recovering <strong id="recITSavings">$455K</strong> in annual costs.</p>
                    <div class="rec-timeline">⏱ Implementation: 1-2 months</div>
                </div>

                <div class="recommendation-card priority-medium">
                    <div class="rec-priority-badge">MEDIUM PRIORITY</div>
                    <div class="rec-icon">✂️</div>
                    <h3>Supplier Consolidation</h3>
                    <p>Rationalize your supplier base from <strong id="recSupplierCount">92</strong> suppliers to reduce administrative overhead, saving <strong id="recConsolidationSavings">$450K</strong> annually.</p>
                    <div class="rec-timeline">⏱ Implementation: 3-4 months</div>
                </div>

                <div class="recommendation-card priority-medium">
                    <div class="rec-priority-badge">MEDIUM PRIORITY</div>
                    <div class="rec-icon">👥</div>
                    <h3>Optimize Temp Labor Spend</h3>
                    <p>Consolidate staffing agencies and negotiate better rates to reduce markups, saving <strong id="recTempSavings">$450K</strong> annually.</p>
                    <div class="rec-timeline">⏱ Implementation: 2-3 months</div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section" id="benefits">
    <div class="container">
        <div class="section-header-center">
            <h2>Why Choose Zycus for Indirect Procurement</h2>
            <p>Industry-leading AI platform trusted by F&B manufacturers worldwide</p>
        </div>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">⚡</div>
                <h3>Fast Implementation</h3>
                <p>Deploy in 3-6 months with proven methodologies and expert support</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">🎯</div>
                <h3>Measurable ROI</h3>
                <p>Average 8-12% cost reduction with clear payback in under 6 months</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">🤖</div>
                <h3>AI-Powered</h3>
                <p>Merlin AI agents automate tactical work, freeing your team for strategy</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">📊</div>
                <h3>Complete Visibility</h3>
                <p>Real-time dashboards and analytics for data-driven decisions</p>
            </div>
        </div>
    </div>
</section>

<!-- Merlin AI Section -->
<section class="merlin-section" id="merlin">
    <div class="container">
        <div class="merlin-header">
            <h2>Powered by Zycus Merlin AI Agents</h2>
            <p>Intelligent automation across your indirect procurement workflow</p>
        </div>
        
        <div class="merlin-grid">
            <div class="merlin-card merlin-primary">
                <div class="merlin-icon">📥</div>
                <h3>Merlin Intake Agent</h3>
                <p>Automates RFP creation and requirement gathering</p>
            </div>

            <div class="merlin-card">
                <div class="merlin-icon">💬</div>
                <h3>Merlin Negotiation Agent</h3>
                <p>AI-powered pricing analysis and negotiation support</p>
            </div>

            <div class="merlin-card">
                <div class="merlin-icon">📄</div>
                <h3>Merlin Contract Agent</h3>
                <p>Intelligent contract analysis and risk detection</p>
            </div>

            <div class="merlin-card">
                <div class="merlin-icon">💳</div>
                <h3>Merlin AP Agent</h3>
                <p>Automated invoice processing and payment optimization</p>
            </div>
        </div>

        <div class="merlin-footer">
            <a href="#" class="merlin-link">Learn More About Merlin AI →</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="cta">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Transform Your Indirect Procurement?</h2>
            <p>Schedule a personalized consultation to discuss your optimization roadmap</p>
            <div class="cta-buttons" style="margin-top:20px; !important;">
                
                <a href="https://staging.zycus.com/request-a-demo" class="btn btn-secondary-large" style="border-color:#fff !important;color:#fff !important;">
                  Schedule Free Consultation
                </a>
            </div>
        </div>
    </div>
</section>



<script>
/**
 * Zycus Indirect Spend ROI Calculator
 * WordPress Version with Gravity Forms Integration
 */

// Benchmark Constants - Based on Industry Research
const BENCHMARKS = {
    TAIL_SPEND_SAVINGS_AVG: 0.10,
    SUPPLIER_CONSOLIDATION_RATE: 0.018,
    MAVERICK_PREMIUM_AVG: 0.06,
    IT_RECOVERY_RATE_AVG: 0.13,
    IT_SPEND_PERCENTAGE: 0.28,
    TEMP_LABOR_SAVINGS_AVG: 0.15,
    TEMP_LABOR_PERCENTAGE: 0.12,
    TAIL_SPEND_SUPPLIER_THRESHOLD: 0.20,
    TAIL_SPEND_VALUE_PERCENTAGE: 0.05,
    ADMIN_TIME_SAVED_PERCENTAGE: 0.30,
    BASE_IMPLEMENTATION_COST: 75000,
    COST_SCALING_FACTOR: 25,
    COST_SCALING_CAP: 350000
};

// State
let isUnlocked = false;
let calculatedResults = null;
let userInfo = null;

// Get DOM elements
const annualRevenueSlider = document.getElementById('annualRevenue');
const indirectSpendSlider = document.getElementById('indirectSpend');
const supplierCountInput = document.getElementById('supplierCount');
const maverickBuyingSlider = document.getElementById('maverickBuying');
const procurementFTEsInput = document.getElementById('procurementFTEs');

const revenueDisplay = document.getElementById('revenueDisplay');
const indirectSpendDisplay = document.getElementById('indirectSpendDisplay');
const maverickDisplay = document.getElementById('maverickDisplay');

const gateCard = document.getElementById('gateCard');
const resultsCard = document.getElementById('resultsCard');
const recommendationsSection = document.getElementById('recommendationsSection');

// Initialize
function initCalculator() {
    annualRevenueSlider.addEventListener('input', updateDisplays);
    indirectSpendSlider.addEventListener('input', updateDisplays);
    supplierCountInput.addEventListener('input', () => {
        if (isUnlocked) calculateROI();
    });
    maverickBuyingSlider.addEventListener('input', updateDisplays);
    procurementFTEsInput.addEventListener('input', () => {
        if (isUnlocked) calculateROI();
    });
    
    updateDisplays();
    calculateROI();
}

// Update displays
function updateDisplays() {
    const revenue = parseFloat(annualRevenueSlider.value);
    const indirectSpend = parseFloat(indirectSpendSlider.value);
    const maverick = parseFloat(maverickBuyingSlider.value);
    
    revenueDisplay.textContent = `$${revenue}M`;
    indirectSpendDisplay.textContent = `${indirectSpend}%`;
    maverickDisplay.textContent = `${maverick}%`;
    
    if (isUnlocked) {
        calculateROI();
    } else {
        calculateROI();
    }
}

// Main calculation
function calculateROI() {
    const annualRevenue = parseFloat(annualRevenueSlider.value) * 1000000;
    const indirectSpendPercent = parseFloat(indirectSpendSlider.value) / 100;
    const supplierCount = parseInt(supplierCountInput.value) || 0;
    const maverickPercent = parseFloat(maverickBuyingSlider.value) / 100;
    const procurementFTEs = parseFloat(procurementFTEsInput.value) || 0;
    
    const totalIndirectSpend = annualRevenue * indirectSpendPercent;
    
    // Calculate implementation cost
    const revenueInMillions = annualRevenue / 1000000;
    const scalingCost = (revenueInMillions / 10) * BENCHMARKS.COST_SCALING_FACTOR * 1000;
    const implementationCost = Math.min(
        BENCHMARKS.BASE_IMPLEMENTATION_COST + scalingCost,
        BENCHMARKS.COST_SCALING_CAP
    );
    
    // Calculate savings
    const tailSpendSupplierCount = Math.floor(supplierCount * BENCHMARKS.TAIL_SPEND_SUPPLIER_THRESHOLD);
    const tailSpendValue = totalIndirectSpend * BENCHMARKS.TAIL_SPEND_VALUE_PERCENTAGE;
    const tailSpendSavings = tailSpendValue * BENCHMARKS.TAIL_SPEND_SAVINGS_AVG;
    
    const consolidationSavings = totalIndirectSpend * BENCHMARKS.SUPPLIER_CONSOLIDATION_RATE;
    
    const maverickSpendValue = totalIndirectSpend * maverickPercent;
    const maverickSavings = maverickSpendValue * BENCHMARKS.MAVERICK_PREMIUM_AVG;
    
    const itSpend = totalIndirectSpend * BENCHMARKS.IT_SPEND_PERCENTAGE;
    const itLicenseSavings = itSpend * BENCHMARKS.IT_RECOVERY_RATE_AVG;
    
    const tempLaborSpend = totalIndirectSpend * BENCHMARKS.TEMP_LABOR_PERCENTAGE;
    const tempLaborSavings = tempLaborSpend * BENCHMARKS.TEMP_LABOR_SAVINGS_AVG;
    
    const totalSavings = tailSpendSavings + consolidationSavings + maverickSavings + 
                        itLicenseSavings + tempLaborSavings;
    
    // Calculate metrics with DOUBLED payback period
    const savingsPercentage = (totalSavings / totalIndirectSpend) * 100;
    const firstYearNetSavings = totalSavings - implementationCost;
    const paybackMonths = (implementationCost / (totalSavings / 12)) * 2;
    const threeYearValue = (totalSavings * 3) - implementationCost;
    const fiveYearValue = (totalSavings * 5) - implementationCost;
    const timeSavedFTE = procurementFTEs * BENCHMARKS.ADMIN_TIME_SAVED_PERCENTAGE;
    
    const annualizedROI = ((totalSavings / implementationCost) - 1) * 100;
    
    // Store results
    calculatedResults = {
        totalSavings,
        savingsPercentage,
        firstYearNetSavings,
        annualizedROI,
        paybackMonths,
        threeYearValue,
        fiveYearValue,
        timeSavedFTE,
        tailSpendSavings,
        consolidationSavings,
        maverickSavings,
        itLicenseSavings,
        tempLaborSavings,
        tailSpendSupplierCount,
        maverickPercent: maverickPercent * 100,
        implementationCost
    };
    
    if (isUnlocked) {
        updateResults(calculatedResults);
        updateRecommendations(calculatedResults);
    }
}

// Update results display
function updateResults(results) {
    document.getElementById('totalSavings').textContent = formatCurrency(results.totalSavings, true);
    document.getElementById('savingsPercentage').textContent = results.savingsPercentage.toFixed(1) + '%';
    document.getElementById('roiPercentage').textContent = Math.round(results.annualizedROI) + '%';
    document.getElementById('paybackPeriod').textContent = results.paybackMonths.toFixed(1) + ' mo';
    document.getElementById('threeYearROI').textContent = formatCurrency(results.threeYearValue, true);
    document.getElementById('timeSaved').textContent = results.timeSavedFTE.toFixed(1) + ' FTE';
    
    document.getElementById('tailSpendSavings').textContent = formatCurrency(results.tailSpendSavings, true);
    document.getElementById('consolidationSavings').textContent = formatCurrency(results.consolidationSavings, true);
    document.getElementById('maverickSavings').textContent = formatCurrency(results.maverickSavings, true);
    document.getElementById('itLicenseSavings').textContent = formatCurrency(results.itLicenseSavings, true);
    document.getElementById('tempLaborSavings').textContent = formatCurrency(results.tempLaborSavings, true);
}

// Update recommendations
function updateRecommendations(results) {
    const supplierCount = parseInt(supplierCountInput.value) || 92;
    
    document.getElementById('recMaverickPercent').textContent = Math.round(results.maverickPercent) + '%';
    document.getElementById('recMaverickSavings').textContent = formatCurrency(results.maverickSavings, true);
    document.getElementById('recITSavings').textContent = formatCurrency(results.itLicenseSavings, true);
    document.getElementById('recSupplierCount').textContent = supplierCount;
    document.getElementById('recConsolidationSavings').textContent = formatCurrency(results.consolidationSavings, true);
    document.getElementById('recTempSavings').textContent = formatCurrency(results.tempLaborSavings, true);
}

// Format currency
function formatCurrency(value, compact = false) {
    if (compact) {
        if (value >= 1000000) {
            return '$' + (value / 1000000).toFixed(2) + 'M';
        } else if (value >= 1000) {
            return '$' + (value / 1000).toFixed(0) + 'K';
        }
    }
    return '$' + value.toLocaleString('en-US', { maximumFractionDigits: 0 });
}

// Listen for Gravity Forms submission for form ID 303
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 303) {
        console.log("GF 303 confirmation callback fired!");
        isUnlocked = true;
        
        gateCard.classList.add('hidden');
        resultsCard.classList.remove('hidden');
        recommendationsSection.classList.remove('hidden');
        
        calculateROI();
        updateResults(calculatedResults);
        updateRecommendations(calculatedResults);
    }
});

// Schedule consultation
function scheduleConsultation() {
    alert('Thank you for your interest! A Zycus representative will contact you shortly to schedule a consultation.');
    console.log('Consultation requested by:', userInfo);
}

// Initialize on load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCalculator);
} else {
    initCalculator();
}
</script>


<?php
get_footer(); // This includes the footer.php file
?>