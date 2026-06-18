<?php
/*
Template Name: AI Procurement Software for Enterprises
Description: Custom page template for AI Procurement Software for Enterprises
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AI Procurement Software for Enterprises | Zycus</title>
  <meta name="description" content="Zycus AI procurement software automates sourcing, invoicing & supplier management. Get end-to-end spend visibility, compliance & faster cycles. Book a demo." />
  <link rel="canonical" href="https://www.zycus.com/ai-procurement-software/" />

  <?php wp_head(); ?>

  <!-- Internal CSS — loads AFTER wp_head() so it overrides theme styles -->
  <style>
  .zycus-ai-lp h1,
  .zycus-ai-lp h2,
  .zycus-ai-lp h3,
  .zycus-ai-lp h4,
  .zycus-ai-lp h5{
font-family:  "Helvetica", Sans-serif !important;
  }
    /* Scoped under .zycus-ai-lp to beat theme specificity */
    .zycus-ai-lp,
    .zycus-ai-lp * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', Arial, sans-serif;
    }

    .zycus-ai-lp {
      background: #ffffff;
      color: #1a1a1a;
      line-height: 1.6;
    }

    .zycus-ai-lp .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
    }

    /* ============ HERO ============ */
    .zycus-ai-lp .hero {
      background: linear-gradient(135deg, #081c3a, #0036B0);
      color: white;
      padding: 80px 0;
    }

    .zycus-ai-lp .hero-wrapper {
      display: flex;
      gap: 50px;
      align-items: start;
      justify-content: space-between;
      flex-wrap: wrap;
    }

    .zycus-ai-lp .hero-content {
      flex: 1;
      min-width: 300px;
    }

    .zycus-ai-lp .hero-content h1 {
      font-size: 55px;
      line-height: 1.2;
      text-transform: none !important;
      margin-bottom: 20px;
      color: #ffffff;
    }
    .zycus-ai-lp .hero-content img{
        margin-bottom: 42px;
    }
    .zycus-ai-lp .hero-content p {
      font-size: 18px;
      margin-bottom: 25px !important;
      opacity: 0.95;
      color: #ffffff;
    }

    .zycus-ai-lp .hero-bullets {
      margin-bottom: 30px;
      list-style: none;
      padding: 0;
    }

    .zycus-ai-lp .hero-bullets li {
      margin-bottom: 10px;
      list-style: none;
      color: #ffffff;
    }

    .zycus-ai-lp .hero-bullets li::before {
      content: "\2713 ";
      color: #6be585;
      font-weight: bold;
      padding-right: 7px;
    }

    /* ============ FORM WRAPPER ============ */
    .zycus-ai-lp .hero-form {
      background: white;
      padding: 35px;
      border-radius: 12px;
      width: 380px;
      color: #1a1a1a;
    }

    .zycus-ai-lp .hero-form h3 {
      margin-bottom: 20px;
      font-size: 24px;
      color: #000;
    }

    /* ============ GRAVITY FORMS OVERRIDES (Form ID 433) ============ */
    .zycus-ai-lp .hero-form .gform_wrapper {
      margin: 0;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .gform_fields {
      display: block !important;
      grid-template-columns: 1fr !important;
      gap: 0 !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .gfield {
      margin-bottom: 15px !important;
      width: 100% !important;
      padding: 0 !important;
    }

    /* Hide labels — placeholder-only design */
    .zycus-ai-lp .hero-form .gform_wrapper .gfield_label,
    .zycus-ai-lp .hero-form .gform_wrapper .gfield_required,
    .zycus-ai-lp .hero-form #field_433_39 {
      display: none !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container input[type="text"],
    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container input[type="email"],
    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container input[type="tel"],
    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container select,
    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container textarea {
      width: 100% !important;
      padding: 14px !important;
      border: 1px solid #dcdcdc !important;
      border-radius: 6px !important;
      font-size: 15px !important;
      font-family: 'Inter', Arial, sans-serif !important;
      background: #fff !important;
      color: #1a1a1a !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container input:focus,
    .zycus-ai-lp .hero-form .gform_wrapper .ginput_container select:focus {
      outline: none !important;
      border-color: #0036B0 !important;
      box-shadow: 0 0 0 2px rgba(0, 54, 176, 0.1) !important;
    }

    .zycus-ai-lp .hero-form .gform_footer {
      padding: 0 !important;
      margin-top: 5px !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .gform_footer input[type="submit"],
    .zycus-ai-lp .hero-form .gform_button {
      width: 100% !important;
      padding: 18px !important;
      background: #0036B0 !important;
      border: none !important;
      color: white !important;
      font-size: 16px !important;
      border-radius: 30px !important;
      cursor: pointer !important;
      font-weight: bold !important;
      font-family: 'Inter', Arial, sans-serif !important;
      transition: background 0.2s ease;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .gform_footer input[type="submit"]:hover {
      background: #2461db !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .validation_message,
    .zycus-ai-lp .hero-form .gform_wrapper .gfield_validation_message {
      color: #d32f2f !important;
      font-size: 13px !important;
      margin-top: 5px !important;
    }

    .zycus-ai-lp .hero-form .gform_wrapper .gform_confirmation_message {
      color: #15c19f !important;
      font-weight: 600 !important;
      text-align: center !important;
      padding: 20px 0 !important;
    }

    /* ============ SECTIONS ============ */
    .zycus-ai-lp .section {
      padding: 70px 0;
    }

    .zycus-ai-lp .section-title {
      text-align: center;
      margin-bottom: 50px;
    }

    .zycus-ai-lp .section-title h2 {
      font-size: 38px;
      margin-bottom: 15px;
      color: #000;
    }

    .zycus-ai-lp .section-title p {
      color: #666;
      max-width: 800px;
      margin: auto;
    }

    .zycus-ai-lp .benefits {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .zycus-ai-lp .benefit-card {
      padding: 30px;
      border: 1px solid #0036b085;
      border-radius: 12px;
      background: #eef3fb;
    }

    .zycus-ai-lp .benefit-card h3 {
      margin-bottom: 15px;
      color: #0036B0;
    }

    .zycus-ai-lp .benefit-card p {
      color: #555;
    }

    .zycus-ai-lp .stats {
      background: #f5f7fb;
    }

    .zycus-ai-lp .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      text-align: center;
    }

    .zycus-ai-lp .stat-box {
      background: white;
      padding: 35px;
      border-radius: 10px;
    }

    .zycus-ai-lp .stat-box h3 {
      font-size: 42px;
      color: #0036B0;
      margin-bottom: 10px;
    }

    .zycus-ai-lp .stat-box p {
      color: #555;
    }

    .zycus-ai-lp .industries {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px;
      margin-top: 30px;
    }

    .zycus-ai-lp .industry {
      background: #eef3fb;
      padding: 12px 22px;
      border-radius: 30px;
      font-weight: bold;
      color: #0036B0;
    }

    .zycus-ai-lp .cta {
      background: #0036B0;
      color: white;
      text-align: center;
      padding: 80px 20px;
    }

    .zycus-ai-lp .cta h2 {
      font-size: 42px;
      margin-bottom: 20px;
      color: #fff;
    }

    .zycus-ai-lp .cta p {
      max-width: 700px;
      margin: auto;
      margin-bottom: 30px;
      font-size: 18px;
      color: #fff;
    }

    .zycus-ai-lp .cta a {
      display: inline-block;
      margin-top: 20px;
      padding: 16px 35px;
      border: none;
      background: #fff;
      color: #0036B0;
      border-radius: 30px;
      font-size: 16px;
      text-decoration: none;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.2s ease;
    }

    .zycus-ai-lp .cta a:hover {
      background: #eef3fb;
      /*color: #fff;*/
    }

    .zycus-ai-lp .site-footer {
      text-align: center;
      padding: 30px 20px;
      font-size: 14px;
      color: #777;
    }

    @media (max-width: 768px) {
      .zycus-ai-lp .hero-content h1 {
        font-size: 36px;
      }

      .zycus-ai-lp .hero-form {
        width: 100%;
      }

      .zycus-ai-lp .section-title h2 {
        font-size: 30px;
      }

      .zycus-ai-lp .cta h2 {
        font-size: 32px;
      }
    }
    
    .s-footer{
            text-align: center;
    padding: 30px 20px;
    font-size: 14px;
    color: #777;
    }
  </style>
</head>

<body>

<div class="zycus-ai-lp">

  <!-- HERO SECTION -->
  <section class="hero" id="heroform">
    <div class="container hero-wrapper">

      <div class="hero-content">
          <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" width="150" alt="logo"/>
        <h1>AI-Powered Procurement Software for Enterprise Teams</h1>

        <p>
          Streamline sourcing, procurement, invoicing, and supplier management with intelligent automation built for modern enterprises.
        </p>

        <ul class="hero-bullets">
          <li>Automate procurement workflows end-to-end</li>
          <li>Improve spend visibility and compliance</li>
          <li>Accelerate procurement cycle times</li>
          <li>Powered by AI-driven procurement intelligence</li>
        </ul>

      </div>

      <!-- GRAVITY FORM 433 -->
      <div class="hero-form">
        <h3>Request a Demo</h3>
        <?php echo do_shortcode('[gravityform id="433" title="false" description="false" ajax="true"]'); ?>
      </div>

    </div>
  </section>

  <!-- BENEFITS -->
  <section class="section">
    <div class="container">

      <div class="section-title">
        <h2>Why Enterprises Choose Zycus</h2>
        <p>
          Modern procurement teams use Zycus to automate operations, reduce costs, and improve procurement efficiency globally.
        </p>
      </div>

      <div class="benefits">

        <div class="benefit-card">
          <h3>Procurement Automation</h3>
          <p>Eliminate manual procurement tasks with AI-powered workflows and intelligent approvals.</p>
        </div>

        <div class="benefit-card">
          <h3>Source-to-Pay Visibility</h3>
          <p>Manage sourcing, suppliers, contracts, invoicing, and payments in one unified platform.</p>
        </div>

        <div class="benefit-card">
          <h3>AI Procurement Intelligence</h3>
          <p>Gain predictive procurement insights and automate decision-making with Agentic AI.</p>
        </div>

        <div class="benefit-card">
          <h3>Compliance &amp; Control</h3>
          <p>Improve procurement compliance and reduce operational bottlenecks across teams.</p>
        </div>

      </div>

    </div>
  </section>

  <!-- STATS -->
  <section class="section stats">
    <div class="container">

      <div class="section-title">
        <h2>Trusted by Global Enterprises</h2>
      </div>

      <div class="stats-grid">

        <div class="stat-box">
          <h3>60%</h3>
          <p>Faster Procurement Cycles</p>
        </div>

        <div class="stat-box">
          <h3>80%</h3>
          <p>Faster Invoice Processing</p>
        </div>

        <div class="stat-box">
          <h3>20%</h3>
          <p>Reduction in Procurement Costs</p>
        </div>

        <div class="stat-box">
          <h3>500+</h3>
          <p>Global Enterprise Customers</p>
        </div>

      </div>

    </div>
  </section>

  <!-- INDUSTRIES -->
  <section class="section">
    <div class="container">

      <div class="section-title">
        <h2>Industries We Serve</h2>
        <p>Trusted by procurement teams across multiple enterprise industries worldwide.</p>
      </div>

      <div class="industries">
        <div class="industry">Manufacturing</div>
        <div class="industry">Healthcare</div>
        <div class="industry">Retail</div>
        <div class="industry">BFSI</div>
        <div class="industry">Logistics</div>
        <div class="industry">Energy</div>
        <div class="industry">Aviation</div>
      </div>

    </div>
  </section>

  <!-- SEO CONTENT -->
  <section class="section" style="background: #eef3fb">
    <div class="container">

      <div class="section-title" style="margin-bottom: 0">
        <h2>Why Enterprises Choose AI Procurement Software</h2>
        <p>
          Zycus helps enterprises modernize procurement with AI-powered source-to-pay software, procurement orchestration, automated workflows, spend visibility, and intelligent supplier management.
        </p>
        <br>
        <p>
          Designed for global organizations, Zycus enables faster procurement operations, improved compliance, and scalable procurement transformation.
        </p>
      </div>

    </div>
  </section>

  <!-- CTA -->
  <section class="cta">
    <div class="container">
      <h2>See Zycus Procurement AI in Action</h2>
      <p>
        Schedule a personalized demo and discover how intelligent procurement automation can transform your enterprise operations.
      </p>
      <a href="#heroform">Request a Demo</a>
    </div>
  </section>

  <div class="s-footer">
    &copy; 2026 Zycus. All rights reserved.
  </div>

</div><!-- /.zycus-ai-lp -->

<?php wp_footer(); ?>

</body>
</html>