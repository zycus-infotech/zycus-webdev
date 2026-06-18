<?php
/*
Template Name: Procurement Software
Description: Custom page template for Procurement Software Landing Page
*/
get_header(); // This includes the header.php file
?>


    <style>
      :root {
        --primary: #0052cc;
        --secondary: #1e3a5f;
        --accent: #ff6b35;
        --light-gray: #f8f9fa;
        --text-gray: #4a5568;
        --border-color: #e2e8f0;
        --white: #ffffff;
        --success: #28a745;
        --danger: #dc3545;
        --shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        --radius: 8px;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Inter', sans-serif;
        color: var(--text-gray);
        line-height: 1.5;
        background-color: var(--white);
        font-size: 14px;
      }

      h1,
      h2,
      h3,
      h4 {
        color: var(--secondary);
        font-weight: 700;
      }

      h1 {
        font-size: 38px;
        line-height: 1.2;
      }
      h2 {
        font-size: 28px;
        margin-bottom: 24px;
        text-align: center;
      }
      h3 {
        font-size: 18px;
        margin-bottom: 8px;
      }
      p {
        margin-bottom: 0;
      }

      .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
      }

      .section {
        padding: 40px 0;
      }

      .bg-light {
        background-color: var(--light-gray);
      }
      .bg-white {
        background-color: var(--white);
      }

      .btn {
       display: inline-block;
    padding: 10px 20px;
    border-radius: 24px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    font-size: 14px;
    margin-top: 10px;
      }

      .btn-orange {
        background-color:#0035af;
        color: white;
      }
      .btn-orange:hover {
         background-color: var(--primary);
        color: white;
        transform: translateY(-2px);
      }

      .btn-outline {
        background-color: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
      }
      .btn-outline:hover {
        background-color: var(--primary);
        color: white;
        transform: translateY(-2px);
      }

      /* Sticky Header */
      header {
        position: sticky;
        top: 0;
        background: white;
        height: 60px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        z-index: 1000;
        display: flex;
        align-items: center;
      }

      header .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
      }
.zfaq-item {
  background: #f8f9fa;
  margin-bottom: 12px;
  border-radius: var(--radius);
  border: 1px solid var(--border-color);
  overflow: hidden;
}

.zfaq-question {
  padding: 16px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: var(--secondary);
  user-select: none;
}

.zfaq-question:hover {
  background: #eef2f7;
}

.zfaq-icon {
  font-size: 20px;
  color: var(--primary);
  flex-shrink: 0;
  margin-left: 12px;
  transition: transform 0.2s ease;
}

.zfaq-item.zfaq-open .zfaq-icon {
  transform: rotate(45deg);
}

.zfaq-answer {
  display: none;
  padding: 0 16px 16px;
  color: var(--text-gray);
  font-size: 14px;
  line-height: 1.6;
}

.zfaq-item.zfaq-open .zfaq-answer {
  display: block;
}
      .logo {
        font-size: 24px;
        font-weight: 800;
        color: var(--secondary);
        text-decoration: none;
      }
      .nav-links {
        display: flex;
        gap: 32px;
        list-style: none;
      }
      .nav-links a {
        text-decoration: none;
        color: var(--text-gray);
        font-weight: 500;
        font-size: 14px;
      }
      .nav-links a:hover {
        color: var(--primary);
      }

      /* Hero */
      .hero {
        height: 520px;
        background: linear-gradient(135deg, #e6f0ff 0%, #ffffff 100%);
        display: flex;
        align-items: center;
        text-align: center;
      }
      .hero-content {
        max-width: 800px;
        margin: 0 auto;
      }
      .hero h1 {
        margin-bottom: 16px;
        color: var(--primary);
      }
      .hero p {
        font-size: 18px;
        margin-bottom: 32px;
        color: var(--secondary);
      }
      .hero-btns {
        display: flex;
        gap: 16px;
        justify-content: center;
      }

      /* Trust Bar */
      .trust-bar {
        padding: 20px 0;
        border-bottom: 1px solid var(--border-color);
      }
      .trust-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
      }
      .trust-text {
        font-weight: 600;
        color: var(--secondary);
      }
      .trust-stats {
        display: flex;
        gap: 24px;
        font-size: 13px;
      }
      .gartner-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        border: 1px solid var(--border-color);
        padding: 8px 16px;
        border-radius: 50px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-weight: 600;
        color: var(--secondary);
        font-size: 13px;
      }
      .stars {
        color: #ffb400;
        letter-spacing: 2px;
      }

      /* Grids */
      .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
      }
      .grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
      }
      .grid-6 {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
      }

      /* Cards */
      .card {
        background: white;
        padding: 18px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border: 1px solid transparent;
        transition: 0.3s ease;
      }
      .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
      }
      .icon-box {
        width: 40px;
        height: 40px;
        background: #e6f0ff;
        color: var(--primary);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        font-size: 18px;
      }
      .gform_wrapper.gravity-theme .gfield input, .gform_wrapper.gravity-theme .gfield select {
    max-width: 100%;
    border-radius: 10px;
    background: white;
    border: 1px solid #0035af;
}

      /* Top Features */
      .feature-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
      }

      /* Card Links */
      a.card-link {
        text-decoration: none;
        color: inherit;
        display: block;
      }
      a.card-link:hover {
        color: inherit;
      }
      a.card-link .card {
        height: 100%;
      }

      /* Comparison Table */
      .comparison-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
      }
      .comparison-table th,
      .comparison-table td {
        padding: 12px 20px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
      }
      .comparison-table th {
        background-color: var(--secondary);
        color: white;
      }
      .comparison-table tr:last-child td {
        border-bottom: none;
      }
      .comparison-table tr:nth-child(even) {
        background-color: #f8fafc;
      }
      .check {
        color: var(--success);
        font-weight: bold;
      }
      .cross {
        color: var(--danger);
        font-weight: bold;
      }
      .category-row {
        background-color: #e6f0ff !important;
        font-weight: 700;
        color: var(--primary);
      }

      /* Case Studies */
      .case-badge {
        display: inline-block;
        padding: 4px 8px;
        background: var(--light-gray);
        color: var(--text-gray);
        font-size: 11px;
        font-weight: 600;
        border-radius: 4px;
        padding-bottom: 12px;
      }
      .metric-text {
        font-size: 20px;
        font-weight: 700;
        color: var(--primary);
        margin: 8px 0;
      }

      /* ROI Metrics */
      .roi-card {
        text-align: center;
        padding: 16px;
      }
      .roi-number {
        font-size: 24px;
        font-weight: 800;
        color: var(--primary);
        display: block;
        padding-bottom: 4px;
      }
      .roi-label {
        font-size: 12px;
        color: var(--text-gray);
        line-height: 1.3;
      }

      /* Knowledge Hub */
      .kh-section {
        margin-bottom: 32px;
      }
      .kh-title {
        font-size: 20px;
        margin-bottom: 16px;
        color: var(--secondary);
        border-left: 4px solid var(--accent);
        padding-left: 12px;
      }
      .resource-card {
        height: 100%;
        display: flex;
        flex-direction: column;
      }
      .resource-meta {
        font-size: 12px;
        color: #718096;
        margin-top: auto;
        padding-top: 12px;
      }

      /* Blogs */
      .blog-tag {
        color: var(--accent);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
      }
      .blog-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        margin-top: auto;
        display: inline-block;
      }

      /* Compliance */
      .compliance-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 16px;
      }
      .badge-icon {
        font-size: 24px;
        color: var(--secondary);
        padding-bottom: 8px;
      }

      /* Testimonials */
      .testimonial-text {
        font-style: italic;
        padding-bottom: 16px;
        font-size: 13px;
         height: 135px;
      }
      .author {
        font-weight: 600;
        font-size: 13px;
        color: var(--secondary);
      }
      .company {
        font-size: 12px;
        color: #718096;
      }

      /* Events */
      .event-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        padding-bottom: 8px;
        color: white;
      }
      .badge-live {
        background-color: var(--danger);
      }
      .badge-person {
        background-color: var(--primary);
      }
      .badge-demand {
        background-color: var(--success);
      }
      .badge-exclusive {
        background-color: #6f42c1;
      }
      .event-date {
        font-size: 12px;
        color: #718096;
        padding: 10px 0px;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 0px;
      }

      /* Form */
      .demo-form {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        padding: 32px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
      }
      .form-group {
        padding-bottom: 16px;
      }
      .form-label {
        display: block;
        padding-bottom: 6px;
        font-weight: 500;
        font-size: 13px;
      }
      .form-input {
        width: 100%;
        padding: 10px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        font-family: inherit;
        font-size: 14px;
      }
      .form-input:focus {
        outline: none;
        border-color: var(--primary);
      }

      /* FAQ */
      .faq-container {
        max-width: 800px;
        margin: 0 auto;
      }
      details {
        background: #f8f9fa;
        margin-bottom: 12px;
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        overflow: hidden;
      }
      summary {
        padding: 16px;
        font-weight: 600;
        cursor: pointer;
        list-style: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      summary::-webkit-details-marker {
        display: none;
      }
      summary::after {
       display: none;
      }
      details[open] summary::after {
        content: '-';
      }
      details[open] {
        box-shadow: none;
      }
     .elementor-widget-n-accordion .e-n-accordion-item {
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: none !important;
     }
     
    .elementor-174884 .elementor-element.elementor-element-ebe2b13 span.e-n-accordion-item-title-icon:after {
    display: none;
     }
      .faq-content {
        padding: 0 16px 16px;
        color: var(--text-gray);
        font-size: 14px;
      }

      /* Footer */
      footer {
        background-color: var(--secondary);
        color: white;
        padding: 60px 0 20px;
      }
      .footer-col h4 {
        color: white;
        margin-bottom: 20px;
        font-size: 16px;
      }
      .footer-links {
        list-style: none;
      }
      .footer-links li {
        margin-bottom: 12px;
      }
      .footer-links a {
        color: #a0aec0;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
      }
      .footer-links a:hover {
        color: white;
      }
      .social-icons {
        display: flex;
        gap: 12px;
        margin-top: 20px;
      }
      .social-circle {
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
      }
      .social-circle:hover {
        background: var(--accent);
      }
      .copyright {
        text-align: center;
        margin-top: 60px;
        pt: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 13px;
        color: #a0aec0;
      }

      /* Responsive */
      @media (max-width: 1024px) {
        .grid-3,
        .grid-4,
        .grid-6 {
          grid-template-columns: repeat(2, 1fr);
        }
        .trust-content {
          justify-content: center;
        }
      }
      @media (max-width: 768px) {
        .grid-3,
        .grid-4,
        .grid-6 {
          grid-template-columns: 1fr;
        }
        .hero {
          height: auto;
          padding: 90px 0;
        }
        h1 {
          font-size: 24px;
        }
         h2 {
          font-size: 20px;
        }
        .nav-links {
          display: none;
        }
      }
  
  .recognition-section {
    max-width: 1200px;
    width: 100%;
    text-align: center;
    margin: 0 auto;
    padding-bottom: 50px;
  }

  .recognition-heading {
    font-size: 28px;
    color: #1e3a5f;
    margin-top: 60px;
    letter-spacing: -0.02em;
    line-height: 1.3;
  }

  .cards-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    justify-content: center;
    justify-items: center;
  }

  .cards-grid a {
    display: block;
    width: 100%;
    border-radius: 16px;
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(.22,.68,0,1.1), box-shadow 0.35s ease;
  }

  
  .cards-grid a img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  /* Entrance animations */
  .cards-grid a {
    opacity: 0;
    transform: translateY(30px);
    animation: cardReveal 0.6s cubic-bezier(.22,.68,0,1.1) forwards;
  }
  .cards-grid a:nth-child(1) { animation-delay: 0.1s; }
  .cards-grid a:nth-child(2) { animation-delay: 0.2s; }
  .cards-grid a:nth-child(3) { animation-delay: 0.3s; }
  .cards-grid a:nth-child(4) { animation-delay: 0.4s; }

  @keyframes cardReveal {
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 1024px) {
    .cards-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
    }
  }

  @media (max-width: 600px) {
    .cards-grid {
      grid-template-columns: 1fr;
      gap: 16px;
      max-width: 380px;
      margin: 0 auto;
    }
    .recognition-heading {
      margin-bottom: 32px;
    }
  }
    </style>
  </head>
  <body style="">
    <!-- 1. Sticky Navigation -->
    <!--<header>-->
    <!--  <div class="container">-->
    <!--    <a href="#" class="logo">ZYCUS</a>-->
    <!--    <ul class="nav-links">-->
    <!--      <li><a href="#solutions">Solutions</a></li>-->
    <!--      <li><a href="#features">Features</a></li>-->
    <!--      <li><a href="#customers">Customers</a></li>-->
    <!--      <li><a href="#resources">Resources</a></li>-->
    <!--      <li><a href="#contact">Contact</a></li>-->
    <!--    </ul>-->
    <!--    <a href="#demo" class="btn btn-orange">Schedule Demo</a>-->
    <!--  </div>-->
    <!--</header>-->

    <!-- 2. Hero Section -->
    <section class="hero">
      <div class="container hero-content">
        <h1>Best Procurement Software for American Manufacturing</h1>
        <p>Cut material costs by 35%, strengthen supply chain resilience, and stay 100% ITAR-compliant — all from one AI-powered platform.</p>
        <div class="hero-btns">
          <a href="https://www.zycus.com/request-a-demo" class="btn btn-orange">Book a Free Demo</a>
          <a href="https://www.zycus.com/savings-calculator/" class="btn btn-outline">Calculate Savings</a>
        </div>
      </div>
    </section>

    <!-- 3. Trust Bar -->
    <section class="trust-bar bg-light">
      <div class="container trust-content">
        <span class="trust-text">Trusted by 500+ US Manufacturers</span>
        <div class="trust-stats">
          <span><i class="fas fa-check-circle" style="color: var(--success)"></i> $2.5B+ Managed Spend</span>
          <span><i class="fas fa-check-circle" style="color: var(--success)"></i> 35% Avg Savings</span>
        </div>
        <div class="gartner-badge">
          <span class="stars">★★★★★</span>
          <span>Gartner Leader 158 Reviews Source-to-Pay</span>
        </div>
      </div>
    </section>
<section class="recognition-section">
  <h2 class="recognition-heading">Universal Recognition. Undisputed Leadership.</h2>

   <div class="cards-grid">
    <a href="/campaigns/zycus-recognized-as-a-leader-in-the-2026-gartner-magic-quadrant-for-source-to-pay-suites" target="_blank"><img src="/wp-content/uploads/2026/01/Card-1.webp" alt="Leader - Gartner Magic Quadrant Source-to-Pay Suites 2026"></a>
       <a href="https://www.zycus.com/campaigns/zycus-named-a-leader-in-the-idc-marketscape-worldwide-ai-enabled-source-to-pay-2025-vendor-assessment-applications" target="_blank"><img src="/wp-content/uploads/2026/01/Card-3.webp" alt="Leader - IDC MarketScape AI-Enabled Source-to-Pay Suites 2025"></a>
    <a href="https://www.zycus.com/campaigns/zycus-named-customers-choice-in-2025-gartner-peer-insights" target="_blank"><img src="/wp-content/uploads/2026/01/Card-4.webp" alt="Leader - Gartner Customer's Choice Source-to-Pay Suites 2025"></a>
     <a href="https://www.zycus.com/campaigns/zycus-recognized-as-a-leader-by-forrester-supplier-value-management-platforms" target="_blank"><img src="https://www.zycus.com/wp-content/uploads/2026/02/Card-2.webp" alt="Leader - Forrester Wave Supplier Value Management Platforms 2024"></a>
  </div>
</section>
    <!-- 4. Top Features -->
    <section class="section bg-white" id="features">
      <div class="container">
        <h2>Everything a Manufacturing Procurement Team Needs — In One Suite</h2>
        <div class="grid-3">
          <a href="https://www.zycus.com/solution/merlin-agentic-ai-platform" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-robot"></i></div>
            <h3>Agentic AI Platform</h3>
            <p>AI agents that autonomously source, negotiate, and execute — no hand-holding required.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/intake-management" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-bolt"></i></div>
            <h3>Built-in Intake</h3>
            <p>Capture requests from email, Slack, or Teams without switching tools.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/source-to-pay" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-sync"></i></div>
            <h3>Complete Source-to-Pay</h3>
            <p>End-to-end lifecycle in one unified suite.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/merlin-agentic-ai-platform/agentic-ai-for-procurement-analytics" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-chart-line"></i></div>
            <h3>Real-Time Analytics</h3>
            <p>Instant insights with AI spend intelligence.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/merlin-agentic-ai-platform/agentic-ai-for-supply-chain-resilience" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
            <h3>AI Risk Intelligence</h3>
            <p>Predict and mitigate supply chain disruptions.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/contract-management" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-file-contract"></i></div>
            <h3>Smart Contracts</h3>
            <p>AI-driven lifecycle and compliance monitoring.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/supplier-network" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-handshake"></i></div>
            <h3>Supplier Portal</h3>
            <p>Direct connectivity for seamless collaboration.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/procurement-orchestration" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-plug"></i></div>
            <h3>Native ERP Integration</h3>
            <p>Pre-built connectors for SAP, Oracle, Infor.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/procure-to-pay/guided-buying" class="card-link"><div class="card feature-card">
            <div class="icon-box"><i class="fas fa-shopping-cart"></i></div>
            <h3>Guided Buying</h3>
            <p>Amazon-like shopping experience for users.</p>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 5. Comparison Chart -->
    <section class="section bg-light">
      <div class="container">
        <h2>Why Zycus is the Best Procurement Software</h2>
        <div style="overflow-x: auto">
          <table class="comparison-table">
            <thead>
              <tr>
                <th>Feature Category</th>
                <th>Zycus</th>
                <th>Other Vendors</th>
              </tr>
            </thead>
            <tbody>
              <tr class="category-row">
                <td colspan="3">AI &amp; Innovation</td>
              </tr>
              <tr>
                <td>Agentic AI Platform</td>
                <td class="check"><i class="fas fa-check"></i> Yes</td>
                <td class="cross"><i class="fas fa-times"></i> No</td>
              </tr>
              <tr>
                <td>Generative AI Processing</td>
                <td class="check"><i class="fas fa-check"></i> Advanced</td>
                <td class="cross"><i class="fas fa-times"></i> Limited</td>
              </tr>

              <tr class="category-row">
                <td colspan="3">User Experience</td>
              </tr>
              <tr>
                <td>Built-in Intake (Universal)</td>
                <td class="check"><i class="fas fa-check"></i> Native</td>
                <td class="cross"><i class="fas fa-times"></i> 3rd Party</td>
              </tr>
              <tr>
                <td>No-Code Configuration</td>
                <td class="check"><i class="fas fa-check"></i> Yes</td>
                <td class="cross"><i class="fas fa-times"></i> No</td>
              </tr>

              
            </tbody>
          </table>
        </div>
      </div>
    </section>
 <!-- 3. Trust Bar -->
    
     <section class="section bg-light" id="demo">
      <div class="container">
        <h3 style="text-align: center;font-size: 22px;">See what earned Zycus a leader position — in a live, 30-minute walkthrough</h3>
       <div style="text-align: center;">
         <a href="https://www.zycus.com/request-a-demo" class="btn btn-orange">Book a Free Demo</a>
        </div>
      </div>
    </section>
    <!-- 6. Solution Pages -->
    <section class="section bg-white" id="solutions">
      <div class="container">
        <h2>Purpose-Built for Manufacturing Procurement Challenges</h2>
        <div class="grid-3">
          <a href="https://www.zycus.com/solution/esourcing-software" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-industry"></i></div>
            <h3>Raw Material Sourcing</h3>
            <p>Optimize direct spend with commodity tracking.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/supplier-management" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-clipboard-check"></i></div>
            <h3>Supplier Quality (SQM)</h3>
            <p>Ensure zero-defect supplies and ISO compliance.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/procure-to-pay/e-procurement/indirect-procurement" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-tools"></i></div>
            <h3>MRO Management</h3>
            <p>Streamline indirect and maintenance spend.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/supplier-risk-management" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-exclamation-triangle"></i></div>
            <h3>Risk Intelligence</h3>
            <p>Monitor supply chain vulnerabilities 24/7.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/strategic-sourcing-suite" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-search-dollar"></i></div>
            <h3>Strategic Sourcing</h3>
            <p>Data-driven sourcing for direct materials.</p>
          </div></a>
          <a href="https://www.zycus.com/solution/global-compliance" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-passport"></i></div>
            <h3>ITAR &amp; Compliance</h3>
            <p>Automated regulatory compliance checks.</p>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 7. Case Studies -->
    <section class="section bg-light" id="customers">
      <div class="container">
        <h2>Real Results from American Manufacturers</h2>
        <div class="grid-3">
          <a href="https://www.zycus.com/customers/success-story/leading-automobile-manufacturer-porsche-cars-north-america-inc-adds-wheels-to-its-procurement-automation-processes-with-zycus-solutions" class="card-link"><div class="card">
            <span class="case-badge">Automotive</span>
            <p class="metric-text">Porsche Cars North America | $8M Savings</p>
            <p>"Zycus helped us renegotiate steel contracts and save $8M in the first year."</p>
          </div></a>
          <a href="https://www.zycus.com/customers/success-story/a-leading-american-based-conglomerate-takes-the-flight-for-procurement-automation-with-zycus" class="card-link"><div class="card">
            <span class="case-badge">Aerospace</span>
            <p class="metric-text">Delta Air Lines | 100% ITAR</p>
            <p>"We passed our first ITAR audit with zero findings — Zycus handled it end-to-end."</p>
          </div></a>
          <a href="https://www.zycus.com/customers/success-story/how-belden-transform-its-source-to-pay-process" class="card-link"><div class="card">
            <span class="case-badge">Electronics</span>
            <p class="metric-text">Belden | 60% Faster</p>
            <p>"Even during chip shortages, we cut component costs by 42%."</p>
          </div></a>
           <div class="card" style="display: flex; align-items: center; justify-content: center; background: #f8f9fa">
            <a href="https://www.zycus.com/customers/success-story" style="color: var(--primary); font-weight: 600; text-decoration: none">Read more success stories →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. Calculators -->
    <section class="section bg-white" id="calculator">
      <div class="container">
        <h2>Interactive Tools &amp; Calculators</h2>
        <div class="grid-4">
          <a href="https://www.zycus.com/resources/tool/ev-manufacturing-indirect-spend-savings-calculator" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-calculator"></i></div>
            <h3>Material Cost</h3>
            <p>Estimate direct material savings.</p>
            <span class="btn btn-outline" style="margin-top: 10px; width: 100%; font-size: 12px; text-align: center;">Launch</span>
          </div></a>
          <a href="https://www.zycus.com/resources/tool/supplier-risk-assessment" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-shield-virus"></i></div>
            <h3>Supplier Risk</h3>
            <p>Assess supply chain vulnerability.</p>
            <span class="btn btn-outline" style="margin-top: 10px; width: 100%; font-size: 12px; text-align: center;">Launch</span>
          </div></a>
          <a href="https://www.zycus.com/resources/tool/procurement-quick-wins-roi-calculator" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-chart-pie"></i></div>
            <h3>ROI Estimator</h3>
            <p>Calculate your potential return.</p>
            <span class="btn btn-outline" style="margin-top: 10px; width: 100%; font-size: 12px; text-align: center;">Launch</span>
          </div></a>
          <a href="https://www.zycus.com/resources/tool/contract-leakage-calculator" class="card-link"><div class="card">
            <div class="icon-box"><i class="fas fa-file-invoice-dollar"></i></div>
            <h3>Compliance Cost</h3>
            <p>Cost of non-compliance check.</p>
            <span class="btn btn-outline" style="margin-top: 10px; width: 100%; font-size: 12px; text-align: center;">Launch</span>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 9. ROI Metrics -->
    <section class="section bg-light">
      <div class="container">
        <h2>Proven Results</h2>
        <div class="grid-6">
          <div class="roi-card">
            <span class="roi-number">35%</span>
            <span class="roi-label">Material Cost Reduction</span>
          </div>
          <div class="roi-card">
            <span class="roi-number">60%</span>
            <span class="roi-label">Faster Procurement</span>
          </div>
          <div class="roi-card">
            <span class="roi-number">$15M</span>
            <span class="roi-label">Avg Annual Savings</span>
          </div>
          <div class="roi-card">
            <span class="roi-number">99.9%</span>
            <span class="roi-label">On-Time Delivery</span>
          </div>
          <div class="roi-card">
            <span class="roi-number">100%</span>
            <span class="roi-label">Compliance Rate</span>
          </div>
          <div class="roi-card">
            <span class="roi-number">40%</span>
            <span class="roi-label">Less Disruptions</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 10. Knowledge Hub -->
    <section class="section bg-white" id="resources">
      <div class="container">
        <h2>Knowledge Hub &amp; Resources</h2>

        <div class="kh-section">
          <h3 class="kh-title">White Papers</h3>
          <div class="grid-4">
            <a href="https://www.zycus.com/knowledge-hub/whitepapers/source-to-pay-transformation-with-ai-and-rpa-a-study-by-ism-and-zycus" class="card-link"><div class="card resource-card">
              <h3>2026 Supply Chain Report</h3>
              <div class="resource-meta"><i class="fas fa-file-alt"></i> PDF Download</div>
            </div></a>
            <a href="https://www.zycus.com/knowledge-hub/whitepapers/achieving-financial-compliance-with-procurement-technology" class="card-link"><div class="card resource-card">
              <h3>ITAR Compliance Guide</h3>
              <div class="resource-meta"><i class="fas fa-file-alt"></i> PDF Download</div>
            </div></a>
            <a href="https://www.zycus.com/knowledge-hub/whitepapers/tail-spend-optimization-through-genai-automation" class="card-link"><div class="card resource-card">
              <h3>Raw Material Savings</h3>
              <div class="resource-meta"><i class="fas fa-file-alt"></i> PDF Download</div>
            </div></a>
            <a href="https://www.zycus.com/knowledge-hub/whitepapers/unlocking-deep-value-the-impact-of-agentic-ai-on-source-to-pay" class="card-link"><div class="card resource-card">
              <h3>AI in Procurement</h3>
              <div class="resource-meta"><i class="fas fa-file-alt"></i> PDF Download</div>
            </div></a>
          </div>
        </div>

        <div class="kh-section">
          <h3 class="kh-title">Industry Reports &amp; eBooks</h3>
          <div class="grid-3">
            <a href="https://www.zycus.com/knowledge-hub/ebooks/impact-of-direct-procurement-metrics" class="card-link"><div class="card resource-card">
              <h3>US Manufacturing Benchmarks 2026</h3>
              <div class="resource-meta"><i class="fas fa-chart-bar"></i> Report</div>
            </div></a>
            <a href="https://www.zycus.com/knowledge-hub/ebooks/building-blocks-for-improved-supplier-management" class="card-link"><div class="card resource-card">
              <h3>Supplier Quality Playbook</h3>
              <div class="resource-meta"><i class="fas fa-book"></i> eBook</div>
            </div></a>
            <a href="https://www.zycus.com/knowledge-hub/ebooks/hackett-group-ai-agents-in-procurement" class="card-link"><div class="card resource-card">
              <h3>Hackett Group: AI Agents in Procurement</h3>
              <div class="resource-meta"><i class="fas fa-book"></i> eBook</div>
            </div></a>
            <div class="card" style="display: flex; align-items: center; justify-content: center; background: #f8f9fa">
            <a href="https://www.zycus.com/knowledge-hub" style="color: var(--primary); font-weight: 600; text-decoration: none">Read more→</a>
          </div>
          </div>
        </div>
        </div>
      </div>
    </section>

    <!-- 11. Blog Articles -->
    <section class="section bg-light">
      <div class="container">
        <h2>Insights for Manufacturing Procurement Leaders</h2>
        <div class="grid-4">
          <a href="https://www.zycus.com/blog/procurement-technology/5-procurement-levers-to-optimize-manufacturing-supply-chain-during-a-pandemic" class="card-link"><div class="card">
            <span class="blog-tag">Trends</span>
            <h3>Rising Steel Prices 2026</h3>
            <p style="font-size: 12px;margin: 8px 0; height: 40px;">Strategies to mitigate volatility.</p>
            <span class="blog-link">Read More</span>
          </div></a>
          <a href="https://www.zycus.com/blog/artificial-intelligence/automated-negotiations-in-the-manufacturing-industry" class="card-link"><div class="card">
            <span class="blog-tag">Tech</span>
            <h3>AI Transforming Manufacturing</h3>
            <p style="font-size: 12px; margin: 8px 0;">5 ways AI cuts costs.</p>
            <span class="blog-link">Read More</span>
          </div></a>
          <a href="https://www.zycus.com/blog/indirect-procurement/guide-to-indirect-procurement" class="card-link"><div class="card">
            <span class="blog-tag">Compliance</span>
            <h3>Indirect Procurement Guide 2026</h3>
            <p style="font-size: 12px; margin: 8px 0;">Essential ITAR checklist.</p>
            <span class="blog-link">Read More</span>
          </div></a>
          <a href="https://www.zycus.com/blog/procurement-technology/transforming-mro-procurement-for-operational-excellence" class="card-link"><div class="card">
            <span class="blog-tag">Cost</span>
            <h3>MRO Spend Optimization</h3>
            <p style="font-size: 12px; margin: 8px 0; height: 40px;">Finding hidden savings.</p>
            <span class="blog-link">Read More</span>
          </div></a>
          <div class="card" style="display: flex; align-items: center; justify-content: center; background: #f8f9fa">
            <a href="https://www.zycus.com/blog" style="color: var(--primary); font-weight: 600; text-decoration: none">Read more →</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 12. Compliance -->
    <section class="section bg-white">
      <div class="container">
        <h2>Compliance &amp; Certifications</h2>
        <div class="grid-6">
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-flag-usa badge-icon"></i>
            <span>ITAR</span>
          </div></a>
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-landmark badge-icon"></i>
            <span>Buy American</span>
          </div></a>
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-shield-alt badge-icon"></i>
            <span>DFARS</span>
          </div></a>
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-certificate badge-icon"></i>
            <span>ISO 9001</span>
          </div></a>
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-plane badge-icon"></i>
            <span>AS9100</span>
          </div></a>
          <a href="#" class="card-link"><div class="compliance-card">
            <i class="fas fa-globe badge-icon"></i>
            <span>Conflict Minerals</span>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 13. Testimonials -->
    <section class="section bg-light">
      <div class="container">
        <h2>What Our Customers Say</h2>
        <div class="grid-3">
          <a href="https://www.zycus.com/customers/success-story/delta-air-lines-powers-procurement-transformation-one-way-to-procure-at-delta-with-zycus-source-to-pay-solution" class="card-link"><div class="card">
            <p class="testimonial-text">
              "We increased supply chain ROI from 3X to 12X post-transformation, with Zycus playing a pivotal role."
            </p>
            <div class="author">Niteen Suresh</div>
            <div class="company">Managing Director, Supply Chain Management, Delta Air Lines</div>
          </div></a>
          <a href="https://www.zycus.com/videos/testimonial/tenneco-procurement-transformation-zycus" class="card-link"><div class="card">
            <p class="testimonial-text">
              "Comparing now with 12 or 15 years back, it looks totally like a different planet."
            </p>
            <div class="author">Bislim Goxhufi</div>
            <div class="company">Director of Purchasing, Supplier Quality & Development, Purchasing Processes & VMM
Tenneco</div>
          </div></a>
          <a href="https://www.zycus.com/videos/testimonial/heineken-leverages-zycus-genai-source-to-pay-platform-along-with-isaas" class="card-link"><div class="card">
            <p class="testimonial-text">
              "I’m excited to share my experience with implementing Gen-AI Merlin Assist in our organization. This AI-powered tool has transformed how we manage Source-to-Pay requests, providing real-time notifications to keep us informed and enabling seamless on-the-go approvals."
            </p>
            <div class="author">Rafael Ribeiro Goncalves</div>
            <div class="company">Senior Technology Specialist, The HEINEKEN Company</div>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 14. Events -->
    <section class="section bg-white">
      <div class="container">
        <h2>Join Us: Upcoming Events &amp; Webinars</h2>
        <div class="grid-3">
          <a href="https://www.zycus.com/campaigns/mastering-intake-autonomous-negotiations-with-agentic-ai-usa" class="card-link"><div class="card">
            <span class="event-badge badge-live">Nexsus Webinar</span>
            <div class="event-date"><i class="far fa-calendar"></i> 15th February 2026</div>
            <h3>Mastering Intake & Autonomous Negotiations with Agentic AI - USA</h3>
            <p style="font-size: 12px; padding-bottom: 10px">From Request to Results, Without the Manual Hand-off</p>
              <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
          <a href="https://www.zycus.com/campaigns/mastering-intake-autonomous-negotiations-with-agentic-ai-apac" class="card-link"><div class="card">
            <span class="event-badge badge-person">Nexsus Webinar</span>
            <div class="event-date"><i class="far fa-calendar"></i> 12th February 2026</div>
            <h3>Mastering Intake & Autonomous Negotiations with Agentic AI - APAC</h3>
            <p style="font-size: 12px; padding-bottom: 10px">From Request to Results, Without the Manual Hand-off</p>
             <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
          <a href="https://www.zycus.com/campaigns/mastering-intake-autonomous-negotiations-with-agentic-ai-emea" class="card-link"><div class="card">
            <span class="event-badge badge-live">Nexsus Webinar</span>
            <div class="event-date"><i class="far fa-calendar"></i>12th February 2026</div>
            <h3>Mastering Intake & Autonomous Negotiations with Agentic AI - EMEA</h3>
            <p style="font-size: 12px; padding-bottom: 10px">From Request to Results, Without the Manual Hand-off</p>
              <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
          <a href="https://www.zycus.com/campaigns/watch-your-procurement-run-itself-ai-agents-in-action" class="card-link"><div class="card">
            <span class="event-badge badge-demand">Techwatch</span>
            <div class="event-date"><i class="far fa-calendar"></i>17th March 2026</div>
            <h3>Watch Your Procurement Run Itself: AI Agents in Action (Live Demo)</h3>
            <p style="font-size: 12px; padding-bottom: 10px; height: 45px;">Reserve your spot to see what procurement looks like when AI agents do the heavy lifting.</p>
             <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
          <a href="https://horizon.zycus.com/2026/EU/register/" class="card-link"><div class="card">
            <span class="event-badge badge-person">Upcoming</span>
            <div class="event-date"><i class="far fa-calendar"></i>10–12 March, 2026</div>
            <h3>Zycus Horizon EU 2026: Save your spot today!</h3>
            <p style="font-size: 12px; padding-bottom: 10px; height: 45px;">Everything you want to explore at Horizon 2026.</p>
             <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
          <a href="https://www.zycus.com/campaigns/procurement-ai-world-tour-brisbane" class="card-link"><div class="card">
            <span class="event-badge badge-exclusive">EXCLUSIVE</span>
            <div class="event-date"><i class="far fa-calendar"></i> 24th March 2026</div>
            <h3>Procurement Agentic AI World Tour Brisbane</h3>
            <p style="font-size: 12px; padding-bottom: 10px; height: 45px;">Invitation only event.</p>
            <span class="btn btn-outline" style="font-size: 11px; padding: 4px 12px; display: inline-block;">Register</span>
          </div></a>
        </div>
      </div>
    </section>

    <!-- 15. Demo Form (Gravity Forms) -->
    <section class="section bg-light" id="demo">
      <div class="container">
        <h2>Request Your Free Demo</h2>
        <div class="demo-form">
          <?php echo do_shortcode('[gravityform id="337" title="false" description="false" ajax="true"]'); ?>
        </div>
      </div>
    </section>

    <!-- 16. FAQ -->
    <section class="section bg-white">
  <div class="container faq-container">
    <h2>Frequently Asked Questions</h2>

    <div class="zfaq-item">
      <div class="zfaq-question">What is procurement software?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        Procurement software is a digital platform that automates and streamlines the entire purchasing lifecycle — from requisitioning and sourcing to contract management, purchase orders, invoicing, and payment. For manufacturers, it replaces manual spreadsheets, email-based approvals, and disconnected ERP workarounds with a single, unified system that gives full visibility into spend, suppliers, and compliance.
      </div>
    </div>

    <div class="zfaq-item">
      <div class="zfaq-question">How is procurement software different from ERP purchasing modules?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        ERP systems like SAP and Oracle handle transactional purchasing — raising POs, processing invoices, and recording payments. Procurement software goes further by covering strategic functions like sourcing optimization, supplier risk management, contract lifecycle management, and spend analytics. Zycus integrates natively with your existing ERP so you keep your financial system of record while adding intelligence on top.
      </div>
    </div>

    <div class="zfaq-item">
      <div class="zfaq-question">Can procurement software handle both direct and indirect spend for manufacturers?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        Yes. Zycus manages direct materials (raw materials, components, sub-assemblies) and indirect spend (MRO, facilities, IT, professional services) within a single platform. This gives manufacturers a complete view of total spend and eliminates the blind spots that typically exist between production procurement and corporate purchasing.
      </div>
    </div>

    <div class="zfaq-item">
      <div class="zfaq-question">Does Zycus support ITAR, DFARS, and Buy American compliance?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        Yes. Zycus is built with compliance-first architecture that supports ITAR (International Traffic in Arms Regulations), DFARS (Defense Federal Acquisition Regulation Supplement), Buy American Act requirements, and conflict minerals reporting. Automated compliance checks are embedded into sourcing events, supplier onboarding, and contract workflows so nothing slips through.
      </div>
    </div>

    <div class="zfaq-item">
      <div class="zfaq-question">How is Zycus different from SAP Ariba or Coupa?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        Zycus is a natively built, organically integrated Source-to-Pay platform — not a patchwork of acquisitions. This means tighter module integration, faster deployment, and lower total cost of ownership. Zycus also leads in AI innovation with its Merlin Agentic AI platform, recognized by Gartner and Forrester. For mid-market manufacturers ($100M–$750M revenue), Zycus offers enterprise-grade capabilities without the complexity and cost of legacy platforms.
      </div>
    </div>

    <div class="zfaq-item">
      <div class="zfaq-question">How is "Built-in Intake" different from other tools?<span class="zfaq-icon">+</span></div>
      <div class="zfaq-answer">
        Unlike competitors who use bolt-on third-party tools, our Intake is native to the platform. It captures demand from email, Teams, or Slack and automatically creates requisitions.
      </div>
    </div>

  </div>
</section>
<script>
  document.querySelectorAll('.zfaq-question').forEach(function(question) {
    question.addEventListener('click', function() {
      var item = this.closest('.zfaq-item');
      var isOpen = item.classList.contains('zfaq-open');
      // Close all open items
      document.querySelectorAll('.zfaq-item.zfaq-open').forEach(function(openItem) {
        openItem.classList.remove('zfaq-open');
      });
      // Open clicked item if it was closed
      if (!isOpen) {
        item.classList.add('zfaq-open');
      }
    });
  });
</script>
  </body>
  
  <!--<?php echo do_shortcode('[elementor-template id="000"]'); ?> -->

<?php
get_footer(); // This includes the footer.php file
?>
