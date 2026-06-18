<?php
/*
Template Name: Gestión de categorías reinventada 
Description: Custom page template for Gestión de categorías reinventada 
*/
 get_header(); // This includes the header.php file
?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --blue:        #0036B0;
      --blue-dark:   #002A8A;
      --blue-light:  #EDF1F9;
      --blue-accent:  #4D7CE8;
      --navy:        #0B1F3F;
      --teal:        #00A5B5;
      --white:       #FFFFFF;
      --off-white:   #F8F9FC;
      --gray-50:     #F5F6FA;
      --gray-100:    #E8ECF2;
      --gray-300:    #B0BAC9;
      --gray-500:    #6B7A8D;
      --gray-700:    #3A4A5C;
      --gray-900:    #1A1A2E;
      --font:        'Inter', -apple-system, system-ui, sans-serif;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font);
      color: var(--gray-900);
      background: var(--white);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }
    
    

    /* ── TOP GRADIENT WASH ── */
    .page-gradient {
      background: linear-gradient(180deg, #C5D4F7 0%, #DFE8FB 18%, var(--white) 38%);
    }

    /* ── HEADER: logo only ── */
   /* ── HEADER: logo only ── */
.header {
  padding: 16px 0;
  background: transparent;
  border-bottom: 1px solid rgba(0,54,176,0.08);
}
.header__inner {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 48px;
  display: flex;
  align-items: center;
}
    .header__logo {
      font-size: 24px;
      font-weight: 800;
      color: var(--navy);
      letter-spacing: 2px;
     
      text-decoration: none;
    }

    /* ── HERO ── */
    .hero {
      max-width: 1240px;
      margin: 0 auto;
      padding: 30px 48px 48px;
      display: grid;
      grid-template-columns: 1fr 440px;
      gap: 72px;
      align-items: start;
    }
    fieldset .gfield_checkbox .gchoice {
    display: flex;
    align-items: flex-start;
    padding-top: 5px;
    padding-bottom: 2px;
}

    /* Left */
    .hero__tag {
      display: inline-block;
      font-size: 13px;
      font-weight: 700;
      color: var(--blue);
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding-bottom: 16px;
    }

    .hero__headline {
      font-size: 44px;
      font-weight: 800;
      color: var(--gray-900);
      line-height: 1.15;
      padding-bottom: 20px;
      letter-spacing: -0.5px;
    }
    fieldset .gfield_checkbox .gchoice .gfield-choice-input {
    margin-right: 7px;
    margin-top: 2px;
    transform: scale(1.25);
    width: 20%;
}
@media (max-width: 960px) {
  /* existing rules... */
  .header__inner { padding: 0 24px; }
}
@media (max-width: 600px) {
  .header__inner { padding: 0 16px; }
}
.gfield_checkbox .gfield-choice-input+label {
    text-align: left;
    line-height: 1.5;
    font-size: 12px !important;
}
.form-card .ginput_container input, .form-card .ginput_container select, .form-card .ginput_container textarea
{
    background: #fff;
    border-radius: 8px;
}
    .hero__subheadline {
      font-size: 22px;
      font-weight: 700;
      color: var(--gray-700);
      line-height: 1.35;
      padding-bottom: 24px;
    }

    .hero__description {
      font-size: 16px;
      color: var(--gray-500);
      line-height: 1.7;
      padding-bottom: 28px;
      max-width: 900px;
    }

    .hero__cta-label {
      font-size: 15px;
      font-weight: 600;
      color: var(--gray-700);
      padding-bottom: 16px;
    }

    .hero__benefits {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .hero__benefits li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 15px;
      color: var(--gray-700);
      line-height: 1.5;
    }
    .hero__benefits li .bullet {
      flex-shrink: 0;
      width: 8px;
      height: 8px;
      background: var(--blue);
      border-radius: 50%;
      margin-top: 7px;
    }

    /* Right */
    .hero__right {
      display: flex;
      flex-direction: column;
    }

    /* ── ASSET COVER WITH GRADIENT BACKGROUND + BOOK IMAGE ── */
    .asset-image {
      /*background: linear-gradient(135deg, var(--blue) 0%, #1A4FD0 40%, var(--blue-accent) 100%);*/
      border-radius: 16px 16px 0 0;
      /*padding: 10px 30px 15px;*/
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      /*min-height: 300px;*/
      position: relative;
      overflow: hidden;
    }
    .asset-image::before {
      content: '';
      position: absolute;
      top: -40%;
      right: -20%;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
      border-radius: 50%;
    }
    .asset-image::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -15%;
      width: 250px;
      height: 250px;
      background: radial-gradient(circle, rgba(0,165,181,0.12) 0%, transparent 70%);
      border-radius: 50%;
    }
    .asset-image img {
      position: relative;
      z-index: 1;
      width: auto;
      max-width: 100%;
      /*max-height: 270px;*/
      display: block;
      object-fit: contain;
      filter: drop-shadow(0 20px 40px rgba(0,0,0,0.35));
    }

    /* ── GRAVITY FORM CARD ── */
    .form-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-top: none;
      border-radius: 0 0 16px 16px;
      padding: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.06);
    }
    .form-card__title {
      font-size: 21px;
      font-weight: 700;
      color: var(--gray-900);
      padding-bottom: 20px;
    }

    /* Gravity Forms overrides */
    .form-card .gform_wrapper {
      margin: 0;
    }
    .form-card .gform_wrapper form {
      margin: 0;
    }
    .form-card .gform_fields {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }
    .form-card .gfield {
      margin: 0;
    }
    .form-card .gfield label,
    .form-card .gfield .gfield_label {
      font-size: 13px;
      font-weight: 600;
      color: var(--gray-700);
      padding-bottom: 6px;
      display: block;
      font-family: var(--font);
    }
    .form-card .ginput_container input,
    .form-card .ginput_container select,
    .form-card .ginput_container textarea {
      width: 100%;
      padding: 16px 16px;
      border: 1.5px solid var(--gray-300);
      border-radius: 5px;
      font-size: 15px;
      font-family: var(--font);
      color: var(--gray-900);
      background: var(--gray-50);
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      outline: none;
      box-sizing: border-box;
    }
    ol, ul {
    margin: 0 0 1.5em 1em;
}
    .form-card .ginput_container input::placeholder,
    .form-card .ginput_container textarea::placeholder {
      color: var(--gray-500);
      font-weight: 500;
    }
    .form-card .ginput_container input:focus,
    .form-card .ginput_container select:focus,
    .form-card .ginput_container textarea:focus {
      border-color: var(--blue);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(0,54,176,0.10);
    }
    .form-card .gform_footer,
    .form-card .gform_button_row {
      margin-top: 8px;
    }
    .form-card .gform_button,
    .form-card input[type="submit"] {
      width: 100%;
      padding: 20px !important;
     background: #0136af !important;
    color: #ffffff !important;
    border: solid 2px #ffffff !important;
      font-size: 16px;
      font-weight: 700;
      font-family: var(--font);
      border: none;
      border-radius: 8px !important;
      cursor: pointer;
      transition: background 0.2s, transform 0.1s;
      letter-spacing: 0.2px;
    }
    .form-card .gform_button:hover,
    .form-card input[type="submit"]:hover {
         background: #012a8a !important;
    color: #ffffff !important;
    }
    .form-card .gform_button:active,
    .form-card input[type="submit"]:active {
      transform: scale(0.98);
    }
    .gform_wrapper.gravity-theme .gfield input.large, .gform_wrapper.gravity-theme .gfield select.large {
    width: 100%;
    padding: 15px 15px !important;
}
    .form-card .gfield_consent_label,
    .form-card .gfield_consent_label a {
      font-size: 12px;
      color: var(--gray-500);
      line-height: 1.6;
    }
   .gform_wrapper.gravity-theme .gform_footer, .gform_wrapper.gravity-theme .gform_page_footer {
    margin: 6px 0 0;
    padding: 10px 0 !important;
}
    .form-card .gfield_consent_label a {
      color: var(--blue);
      text-decoration: none;
    }
    .form-card .gfield_consent_label a:hover {
      text-decoration: underline;
    }
    .form-card .gfield_error input,
    .form-card .gfield_error select,
    .form-card .gfield_error textarea {
      border-color: #E53E3E;
      box-shadow: 0 0 0 3px rgba(229,62,62,0.10);
    }
    .form-card .validation_message {
      font-size: 12px;
      color: #E53E3E;
      margin-top: 4px;
    }
    .form-card .gform_confirmation_message {
      text-align: center;
      padding: 24px 0;
      font-size: 16px;
      font-weight: 600;
      color: var(--blue);
      font-family: var(--font);
    }
    
    body:not(.rtl) .elementor-174880 .elementor-element.elementor-element-cda9178 {
    left: 0px;
    display: none;
}
    /* Hide default GF title/description if present */
    .form-card .gform_heading { display: none; }

    /* Hide honeypot, hidden fields, and their labels */
    .form-card .gform_validation_container,
    .form-card .gfield--type-honeypot,
    .form-card .gfield_visibility_hidden,
    .form-card .gfield--input-type-hidden,
    .form-card .field_hidden,
    .form-card .gfield[style*="display:none"],
    .form-card .gfield[style*="display: none"] { display: none !important; }

    /* Hide "This field is for validation purposes" text */
    .form-card .gform_validation_container,
    .form-card .ginput_honeypot_label { display: none !important; }

    /* Social proof */
    .proof-strip {
      background: var(--off-white);
      border-top: 1px solid var(--gray-100);
      padding: 48px 48px 56px;
      text-align: center;
    }
    .proof-strip__label {
      font-size: 13px; font-weight: 600;
      color: var(--gray-500);
      letter-spacing: 1px; text-transform: uppercase;
      padding-bottom: 36px;
    }
    
    h1, .entry-content h1
    {
       text-transform: initial; 
    }
    .elementor-kit-24369 h2 {
    text-transform: initial;
}
    .proof-strip__logos {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 20px;
      max-width: 1100px;
      margin: 0 auto;
    }
    .proof-strip__logo {
      background: var(--white);
      border-radius: 12px;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 72px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
      user-select: none;
      overflow: hidden;
    }
    .proof-strip__logo img {
      max-width: 100%;
      max-height: 36px;
      width: auto;
      height: auto;
      object-fit: contain;
      /*filter: grayscale(100%);*/
      /*opacity: 0.65;*/
      transition: filter 0.2s, opacity 0.2s;
    }
    .proof-strip__logo:hover img {
      filter: grayscale(0%);
      opacity: 1;
    }
    div#new_zycus_header {
        padding-left: 0;
        padding-right: 0;
        display: none;
    }
    .new_zyucs_designs .ekit-template-content-footer {
    max-width: 100%;
    background-color: #F8F9FA;
    display: none;
}

    /* Footer */
    .footer {
      background: var(--white);
      border-top: 1px solid var(--gray-100);
      padding: 24px 48px;
      text-align: center;
    }
    .footer__text { font-size: 13px; color: var(--gray-500); }
    .footer__text a { color: var(--gray-500); text-decoration: none; }
    .footer__text a:hover { color: var(--blue); text-decoration: underline; }

    /* Responsive */
    @media (max-width: 960px) {
      .hero { grid-template-columns: 1fr; gap: 40px; padding: 40px 24px; }
      .hero__headline { font-size: 34px; }
      .hero__subheadline { font-size: 19px; }
      .hero__right { max-width: 100%; }
      .header { padding: 16px 24px; }
    }
    @media (max-width: 600px) {
      .hero { padding: 32px 16px; }
      .header { padding: 14px 16px; }
      .hero__headline { font-size: 28px; }
      .hero__subheadline { font-size: 17px; }
      .hero__description { font-size: 15px; }
      .form-card { padding: 24px 20px; }
      .proof-strip { padding: 32px 16px; }
      .proof-strip__logos { grid-template-columns: repeat(3, 1fr); gap: 12px; }
      .proof-strip__logo { height: 56px; padding: 12px 14px; }
      .proof-strip__logo img { max-height: 28px; }
    }
  </style>
  <?php gravity_form_enqueue_scripts(395, true); ?>
</head>
<body>

  <!-- GRADIENT WASH — wraps header + hero -->
  <div class="page-gradient">

  <!-- HEADER — Zycus logo only -->
  <header class="header">
  <div class="header__inner">
    <a href="https://www.zycus.com/" class="header__logo">
      <img src="https://media.zycus.com/wp-content/uploads/2025/01/19092944/zycus-new-logo.webp" alt="Zycus" style="width:180px;">
    </a>
  </div>
</header>

  <!-- HERO -->
  <section class="hero">

    <!-- LEFT -->
    <div class="hero__left">
      <span class="hero__tag">eBook</span>
      <h1 class="hero__headline">Gestión de categorías reinventada</h1>
      <p class="hero__subheadline">
       ¿Por qué los líderes de compras deben reinventar la gestión de categorías? Porque el modelo tradicional, construido para categorías estáticas y gastos aislados, ya no puede seguir el ritmo de la demanda cambiante, la volatilidad de los proveedores y la disrupción impulsada por IA.
      </p>
      <p class="hero__description">
     Este ebook presenta un nuevo sistema operativo para compras: <b>Procurement OS 4.0.</b> Un sistema donde la gestión de categorías evoluciona desde marcos rígidos hacia  <b> una orquestación dinámica e impulsada por inteligencia.</b>
      </p>
      <p class="hero__cta-label">¿Por qué leer este ebook?</p>
      <ul class="hero__benefits">
        <li>
          <span class="bullet"></span>
        Descubra por qué el 67% de los category managers dedica su tiempo a apagar incendios en lugar de definir estrategias
        </li>
        <li>
          <span class="bullet"></span>
         Aprenda cómo las señales de IA transforman el sourcing, los proveedores y los ahorros en tiempo real
        </li>
        <li>
          <span class="bullet"></span>
          Descubra el “signal loop” que hace que la gestión de categorías sea continuamente adaptativa
        </li>
        <li>
          <span class="bullet"></span>
          Explore benchmarks que muestran dónde falla la gestión de categorías tradicional en empresas medianas
        </li>
        <li>
          <span class="bullet"></span>
          Comprenda cómo Procurement OS 4.0 conecta insights, ejecución y autonomía
        </li>
      </ul>
        <p class="hero__description">
Descargue el ebook y descubra cómo Procurement OS 4.0 está reescribiendo las reglas de la gestión de categorías.       </p>
    </div>

    <!-- RIGHT -->
    <div class="hero__right">

      <!-- Book Mockup on Gradient Background -->
      <div class="asset-image">
        <img
          src="https://media.zycus.com/wp-content/uploads/2026/05/26101406/Potrait_Book_Mockup_Thumbnail_1000x703-3.webp"
          alt="A CPO's Guide to Agentic AI in Procurement"
          loading="eager"
        >
      </div>

      <!-- Gravity Form -->
      <div class="form-card">
        <h2 class="form-card__title">Obtenga su copia ahora</h2>
        <?php
          gravity_form(
            466,        // Form ID
            false,      // Display title
            false,      // Display description
            false,      // Display inactive
            null,       // Field values
            true,       // Enable Ajax
            1           // Tab index
          );
        ?>
      </div>

    </div>
  </section>

  </div><!-- /.page-gradient -->

  <!-- SOCIAL PROOF -->
  <section class="proof-strip">
    <p class="proof-strip__label">Con la confianza de líderes de compras en</p>
    <div class="proof-strip__logos">
      <span class="proof-strip__logo" title="Heineken">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/heineken-23-1.webp" alt="Heineken" loading="lazy">
      </span>
      <span class="proof-strip__logo" title="Manufacturing">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/manufacturing-1.webp" alt="Manufacturing" loading="lazy">
      </span>
      <span class="proof-strip__logo" title="Belden">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/Belden.webp" alt="Belden" loading="lazy">
      </span>
      <span class="proof-strip__logo" title="Nippon Gases">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/Nipongas-1.webp" alt="Nippon Gases" loading="lazy">
      </span>
      <span class="proof-strip__logo" title="Delta">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/Delta-1.webp" alt="Delta" loading="lazy">
      </span>
      <span class="proof-strip__logo" title="Crown Resorts">
        <img src="https://www.zycus.com/wp-content/uploads/2025/01/crown-resorts-hospitality.webp" alt="Crown Resorts" loading="lazy">
      </span>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <p class="footer__text">
      &copy; 2026 Zycus Inc. &middot;
      <a href="/privacy-policy">Privacy Policy</a> &middot;
      <a href="/terms-of-use">Terms of Use</a>
    </p>
  </footer>

  <script>
    // Hide any GF fields that are honeypot or marked hidden
    document.addEventListener('DOMContentLoaded', function () {
      var fields = document.querySelectorAll('.form-card .gfield');
      fields.forEach(function (field) {
        // Hide by label text
        var label = field.querySelector('.gfield_label');
        if (label) {
          var txt = label.textContent.toLowerCase();
          if (txt.includes('facebook') || txt.includes('form name') || txt.includes('thank you url')) {
            field.style.display = 'none';
          }
        }
        // Hide by input type hidden
        var hiddenInput = field.querySelector('input[type="hidden"]');
        var visibleInput = field.querySelector('input:not([type="hidden"]), select, textarea');
        if (hiddenInput && !visibleInput) {
          field.style.display = 'none';
        }
        // Hide validation/honeypot container
        if (field.classList.contains('gform_validation_container')) {
          field.style.display = 'none';
        }
      });
      // Also hide the "This field is for validation" paragraph
      document.querySelectorAll('.form-card p').forEach(function (p) {
        if (p.textContent.includes('validation purposes')) {
          p.style.display = 'none';
        }
      });
    });
  </script>
<?php
get_footer(); // This includes the footer.php file
?>