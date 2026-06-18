// <?php
// /*
// Template Name: Five Warning Signs
// Description: Custom page template for  Five Warning Signs
// */
// get_header(); // This includes the header.php file
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5 Warning Signs Your MRO Costs Are Out of Control</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            padding: 30px;
        }
        .guide {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.5);
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
        }
        .warning-icon {
            font-size: 3em;
            margin-bottom: 15px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
            line-height: 1.2;
            color: white;
        }
        .header p {
            font-size: 1.05em;
            opacity: 0.95;
        }
        .header-stat {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 10px 25px;
            border-radius: 25px;
            margin-top: 18px;
            font-weight: 700;
        }
        
        /* Content */
        .content { padding: 40px; }
        
        /* Warning Cards */
        .warning-card {
            display: flex;
            gap: 25px;
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            background: #fafbfc;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .warning-card:hover {
            border-color: #dc2626;
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(220,38,38,0.15);
        }
        .warning-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: #dc2626;
        }
        
        .warning-number {
            min-width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8em;
            font-weight: 900;
            box-shadow: 0 4px 15px rgba(220,38,38,0.4);
        }
        
        .warning-content { flex: 1; }
        .warning-title {
            font-size: 1.25em;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .warning-desc {
            color: #475569;
            font-size: 0.95em;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .warning-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: white;
            border: 2px solid #fee2e2;
            border-radius: 10px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .stat-box .num {
            font-size: 1.4em;
            font-weight: 800;
            color: #dc2626;
        }
        .stat-box .label {
            font-size: 0.8em;
            color: #64748b;
            line-height: 1.3;
        }
        
        .check-yourself {
            background: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .check-yourself strong {
            color: #991b1b;
            font-size: 0.85em;
        }
        .check-yourself p {
            color: #7f1d1d;
            font-size: 0.85em;
            margin-top: 3px;
        }
        
        /* Solution Teaser */
        .solution-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-radius: 16px;
            padding: 30px;
            margin-top: 35px;
            border: 2px solid #22c55e;
        }
        .solution-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .solution-header .icon {
            width: 45px;
            height: 45px;
            background: #22c55e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4em;
        }
        .solution-header h2 {
            color: #166534;
            font-size: 1.3em;
        }
        .solution-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .solution-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: white;
            border-radius: 8px;
            font-size: 0.9em;
            color: #1e293b;
        }
        .solution-item .check {
            color: #22c55e;
            font-weight: bold;
            font-size: 1.2em;
        }
        
        /* CTA */
        .cta-section {
            margin-top: 35px;
            padding: 35px;
            background: linear-gradient(135deg, #003DA5 0%, #002266 100%);
            border-radius: 16px;
            text-align: center;
            color: white;
        }
        .cta-section h3 {
            font-size: 1.5em;
            margin-bottom: 12px;
            color: white;
        }
        .cta-section p {
            opacity: 0.9;
            font-size: 1em;
            margin-bottom: 20px;
        }
        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .cta-btn {
            display: inline-block;
            padding: 14px 30px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .cta-btn.primary {
            background: #00C7B1;
            color: white;
        }
        .cta-btn.primary:hover { background: #00b3a0; transform: translateY(-2px); }
        .cta-btn.secondary {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }
        .cta-btn.secondary:hover { border-color: white; background: rgba(255,255,255,0.1); }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            background: #f8fafc;
            color: #64748b;
            font-size: 0.85em;
        }
        .footer strong { color: #003DA5; }
        
        @media (max-width: 700px) {
            .warning-card { flex-direction: column; gap: 15px; }
            .warning-stats { flex-direction: column; }
            .solution-list { grid-template-columns: 1fr; }
            .cta-buttons { flex-direction: column; }
            .header h1 { font-size: 1.5em; }
        }
    </style>
</head>
<body>
    <div class="guide">
        <div class="header">
            <div class="warning-icon">⚠️</div>
            <h1>5 Warning Signs Your MRO Costs Are Out of Control</h1>
            <p>A quick diagnostic for Industrial Equipment Manufacturers</p>
            <div class="header-stat">MRO = 30-40% of your indirect spend</div>
        </div>
        
        <div class="content">
            <!-- Warning 1 -->
            <div class="warning-card">
                <div class="warning-number">1</div>
                <div class="warning-content">
                    <div class="warning-title">Your "Emergency Purchase" Rate Exceeds 15%</div>
                    <div class="warning-desc">
                        When a production line goes down, price becomes irrelevant. Expedited shipping, premium sourcing, and panic buying take over. Best-in-class manufacturers keep emergency purchases under 10%—laggards run 30%+.
                    </div>
                    <div class="warning-stats">
                        <div class="stat-box">
                            <span class="num">40-100%</span>
                            <span class="label">Premium paid for<br>expedited orders</span>
                        </div>
                        <div class="stat-box">
                            <span class="num">22%</span>
                            <span class="label">Average emergency<br>rate (industry)</span>
                        </div>
                    </div>
                    <div class="check-yourself">
                        <strong>🔍 Quick Check:</strong>
                        <p>Pull last quarter's overnight shipping costs. Multiply by 3x—that's roughly your emergency purchase premium.</p>
                    </div>
                </div>
            </div>
            
            <!-- Warning 2 -->
            <div class="warning-card">
                <div class="warning-number">2</div>
                <div class="warning-content">
                    <div class="warning-title">You Have 200+ Active MRO Suppliers</div>
                    <div class="warning-desc">
                        Supplier sprawl destroys leverage. Each plant has "their guys," each maintenance supervisor has favorites. The result? You're buying the same bearings from 8 different suppliers at 8 different prices.
                    </div>
                    <div class="warning-stats">
                        <div class="stat-box">
                            <span class="num">50-75</span>
                            <span class="label">Ideal supplier count<br>per $100M spend</span>
                        </div>
                        <div class="stat-box">
                            <span class="num">500+</span>
                            <span class="label">Typical count at<br>laggard companies</span>
                        </div>
                    </div>
                    <div class="check-yourself">
                        <strong>🔍 Quick Check:</strong>
                        <p>Run an AP report: unique vendors with "industrial," "supply," or "parts" in their name. That's your MRO supplier count.</p>
                    </div>
                </div>
            </div>
            
            <!-- Warning 3 -->
            <div class="warning-card">
                <div class="warning-number">3</div>
                <div class="warning-content">
                    <div class="warning-title">Same Parts, Different Prices Across Plants</div>
                    <div class="warning-desc">
                        Without centralized visibility, each facility negotiates independently. Plant A pays $45 for a bearing that Plant B gets for $32. Nobody knows because nobody's looking.
                    </div>
                    <div class="warning-stats">
                        <div class="stat-box">
                            <span class="num">15-35%</span>
                            <span class="label">Typical price variance<br>across locations</span>
                        </div>
                        <div class="stat-box">
                            <span class="num">$0</span>
                            <span class="label">Cost to fix with<br>spend visibility</span>
                        </div>
                    </div>
                    <div class="check-yourself">
                        <strong>🔍 Quick Check:</strong>
                        <p>Pick 10 common MRO items. Compare prices paid across facilities in the last 6 months. Prepare to be surprised.</p>
                    </div>
                </div>
            </div>
            
            <!-- Warning 4 -->
            <div class="warning-card">
                <div class="warning-number">4</div>
                <div class="warning-content">
                    <div class="warning-title">Maintenance Buys From "Their Guys" Regardless of Contracts</div>
                    <div class="warning-desc">
                        Corporate negotiates a great deal with Grainger. But maintenance still calls their local rep because "they know what we need." Maverick buying bypasses your negotiated savings.
                    </div>
                    <div class="warning-stats">
                        <div class="stat-box">
                            <span class="num">40-70%</span>
                            <span class="label">Typical maverick<br>spend rate</span>
                        </div>
                        <div class="stat-box">
                            <span class="num">10-25%</span>
                            <span class="label">Premium paid vs.<br>contracted pricing</span>
                        </div>
                    </div>
                    <div class="check-yourself">
                        <strong>🔍 Quick Check:</strong>
                        <p>Compare actual PO vendors vs. your preferred supplier list. The gap is your maverick spend rate.</p>
                    </div>
                </div>
            </div>
            
            <!-- Warning 5 -->
            <div class="warning-card">
                <div class="warning-number">5</div>
                <div class="warning-content">
                    <div class="warning-title">You Can't Answer "What's Our MRO Spend?" Within 10%</div>
                    <div class="warning-desc">
                        If you can't measure it, you can't manage it. MRO spend hides in P-cards, petty cash, blanket POs, and miscoded invoices. The CFO asks "how much do we spend on MRO?" and everyone shrugs.
                    </div>
                    <div class="warning-stats">
                        <div class="stat-box">
                            <span class="num">30-40%</span>
                            <span class="label">Of indirect spend<br>is typically MRO</span>
                        </div>
                        <div class="stat-box">
                            <span class="num">15-22%</span>
                            <span class="label">Savings available<br>with visibility</span>
                        </div>
                    </div>
                    <div class="check-yourself">
                        <strong>🔍 Quick Check:</strong>
                        <p>Ask 3 people for total MRO spend. If answers vary by more than 15%, you have a visibility problem.</p>
                    </div>
                </div>
            </div>
            
            <!-- Solution Teaser -->
            <div class="solution-section">
                <div class="solution-header">
                    <div class="icon">✓</div>
                    <h2>The Good News: These Are Solvable Problems</h2>
                </div>
                <div class="solution-list">
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>Spend analytics creates instant visibility</span>
                    </div>
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>Supplier consolidation captures volume leverage</span>
                    </div>
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>Guided buying drives contract compliance</span>
                    </div>
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>VMI programs reduce emergency purchases</span>
                    </div>
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>Catalog management standardizes pricing</span>
                    </div>
                    <div class="solution-item">
                        <span class="check">✓</span>
                        <span>Most manufacturers see 12-18% savings</span>
                    </div>
                </div>
            </div>
            
            <!-- CTA -->
            <div class="cta-section">
                <h3>📊 How Many Warning Signs Apply to You?</h3>
                <p>Get a free MRO spend analysis to quantify your specific savings opportunity</p>
                <div class="cta-buttons">
                    <a href="https://www.zycus.com/resources/tool/indirect-spend-health-check-calculator" class="cta-btn primary">Get Free MRO Analysis →</a>
                    <a href="https://www.zycus.com/knowledge-hub/ebooks/indirect-procurement-for-manufacturers" class="cta-btn secondary">Download Full eBook</a>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <strong>Powered by Zycus</strong> — AI-Powered Procurement for Mid-Market Manufacturers<br>
            www.zycus.com | Trusted by 350+ manufacturers worldwide
        </div>
    </div>
</body>
</html>
