<?php
/*
Template Name: Zycus Brand Landing
Description: Custom page template for Zycus Brand Landing
*/
?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
// Disable WordPress emoji — stops it converting emojis to <img> tags
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Capture wp_head and strip all CSS — keeps Rank Math meta intact
ob_start();
wp_head();
$head = ob_get_clean();

// Remove stylesheet link tags
$head = preg_replace('/<link[^>]+rel=["\']stylesheet["\'][^>]*\/?>/i', '', $head);
// Remove inline style blocks
$head = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $head);
// Remove emoji script tag specifically
$head = preg_replace('/<script[^>]*>.*?emoji.*?<\/script>/is', '', $head);

echo $head;
?>

<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/zycus_lp/tailwind.min.css">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/zycus_lp/g_form.css">
<?php
?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="icon" type="image/webp" href="https://www.zycus.com/wp-content/uploads/2025/02/fav-icon.webp">


    <style>
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            color: #2d2d2d;
            background: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Helvetica', Arial, sans-serif;
        }

        /* Hero grid texture */
        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
            pointer-events: none;
        }

        /* Entrance animation */
        .fade-in {
            opacity: 0;
            transform: translateY(12px);
            animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .fade-in.delay-1 { animation-delay: 0.08s; }
        .fade-in.delay-2 { animation-delay: 0.16s; }
        .fade-in.delay-3 { animation-delay: 0.24s; }
        .fade-in.delay-4 { animation-delay: 0.32s; }
        .fade-in.delay-5 { animation-delay: 0.4s; }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo marquee */
        .logos-marquee {
            mask-image: linear-gradient(90deg, transparent 0%, black 6%, black 94%, transparent 100%);
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, black 6%, black 94%, transparent 100%);
        }
        .logos-track { animation: scroll-logos 50s linear infinite; }
        .logos-track:hover { animation-play-state: paused; }
        @keyframes scroll-logos {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        @media (prefers-reduced-motion: reduce) {
            .logos-track { animation: none; }
        }

        /* Live pulse */
        @keyframes livePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }
        .live-dot { animation: livePulse 1.8s ease-in-out infinite; }

        /* Product surface — floating 3D-rotated card */
        .product-surface {
            position: absolute;
            right: -80px;
            bottom: -100px;
            width: 520px;
            transform: perspective(1200px) rotateY(-12deg) rotateX(6deg) rotateZ(2deg);
            transform-origin: top left;
            z-index: 0;
            opacity: 0;
            animation: surfaceFloat 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards;
            filter: drop-shadow(0 24px 40px rgba(0, 20, 60, 0.35));
        }
        @keyframes surfaceFloat {
            0% { opacity: 0; transform: perspective(1200px) rotateY(-12deg) rotateX(6deg) rotateZ(2deg) translateY(40px); }
            100% { opacity: 1; transform: perspective(1200px) rotateY(-12deg) rotateX(6deg) rotateZ(2deg) translateY(0); }
        }
        .surface-card {
            background: #003DA5;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 20px;
        }
        .surface-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            margin-bottom: 16px;
        }
        .surface-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }
        .surface-dot {
            width: 8px;
            height: 8px;
            background: #fff;
            border-radius: 50%;
        }
        .surface-tag {
            font-size: 11px;
            font-weight: 600;
            color: #003DA5;
            background: #fff;
            padding: 4px 10px;
            border-radius: 30px;
        }
        .surface-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            margin-bottom: 8px;
            border-left: 2px solid #fff;
        }
        .surface-row-icon {
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            flex-shrink: 0;
        }
        .surface-row-body { flex: 1; min-width: 0; }
        .surface-row-title {
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .surface-row-meta {
            color: rgba(255, 255, 255, 0.6);
            font-size: 10px;
        }
        .surface-row-status {
            font-size: 10px;
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        /* Solution grid (brand-landing variant) */
        .solution-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 12px;
        }
        .solution-tile {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .solution-icon {
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        .solution-name {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .solution-tag {
            color: rgba(255, 255, 255, 0.6);
            font-size: 10px;
        }
        .surface-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            color: rgba(255, 255, 255, 0.7);
            font-size: 11px;
        }
        .surface-footer-dot {
            width: 6px;
            height: 6px;
            background: #fff;
            border-radius: 50%;
        }

        @media (max-width: 1080px) {
            .product-surface { width: 440px; right: -120px; }
        }
        @media (max-width: 960px) {
            .product-surface { display: none; }
        }

        /* Modal & form states */
        .modal-overlay { display: none; }
        .modal-overlay.open { display: flex; }
        .form-success { display: none; }
        .form-success.show { display: block; }
        .form-error-msg { display: none; }
        .form-error-msg.show { display: block; }

        /* Stat card hover */
        .stat-card {
            transition: border-color 0.25s ease, transform 0.25s ease;
        }
        .stat-card:hover {
            border-color: #003DA5;
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="font-body text-ink">

    <!-- NAV -->
    <nav class="absolute top-0 left-0 right-0 z-20 py-6">
        <div class="max-w-7xl mx-auto px-6 md:px-8 flex items-center">
            <a href="https://www.zycus.com" class="fade-in">
                <img src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo-190x38.webp" alt="Zycus" class="h-8 brightness-0 invert">
            </a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="bg-brand text-white pt-32 pb-24 md:pt-36 md:pb-28 relative overflow-hidden">
        <div class="hero-grid"></div>

        <div class="max-w-7xl mx-auto px-6 md:px-8 relative z-10">
            <div class="grid lg:grid-cols-[1.15fr_1fr] gap-10 lg:gap-14 items-start">

                <!-- LEFT: copy -->
                <div>
                    <span class="fade-in inline-flex items-center gap-2.5 text-white text-xs font-semibold tracking-[0.18em] uppercase mb-7 py-2 px-4 bg-white/10 border border-white/20 rounded-btn">
                        <span class="w-2 h-2 bg-white rounded-full live-dot"></span>
                        One Platform · Every Procurement Function
                    </span>

                    <h1 class="fade-in delay-1 font-heading text-4xl md:text-5xl lg:text-6xl font-bold leading-[1.05] tracking-tight text-white mb-6">
                        What brings you to Zycus?
                        <span class="block text-white/70 mt-2">Let's find the right place to start.</span>
                    </h1>

                    <p class="fade-in delay-2 text-lg leading-relaxed text-white/75 mb-9 max-w-xl">
                        Zycus is the procurement platform 1,400+ enterprises run on, from intake to AP. Whether you're modernizing the full S2P stack, fixing intake adoption, automating P2P, or evaluating Agentic AI, there's a Zycus solution shaped for it. Tell us where you are and we'll show you what fits.
                    </p>

                    <ul class="fade-in delay-3 space-y-3 mb-10">
                        <li class="flex items-center gap-3 text-base text-white/95 font-medium">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-white flex items-center justify-center">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#003DA5" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            Pick one module or run the full S2P suite
                        </li>
                        <li class="flex items-center gap-3 text-base text-white/95 font-medium">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-white flex items-center justify-center">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#003DA5" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            All natively connected, no integrations to maintain
                        </li>
                        <li class="flex items-center gap-3 text-base text-white/95 font-medium">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-white flex items-center justify-center">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#003DA5" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            Recognized as a Leader by Gartner, Forrester, and IDC
                        </li>
                    </ul>
                </div>

                <!-- RIGHT: form + floating product surface -->
                <div class="relative">

                    <!-- Floating product surface — peeks behind the form -->
                    <div class="product-surface" aria-hidden="true">
                        <div class="surface-card">
                            <div class="surface-header">
                                <div class="surface-title">
                                    <span class="surface-dot live-dot"></span>
                                    The Zycus Suite
                                </div>
                                <span class="surface-tag">4 solutions</span>
                            </div>

                            <div class="solution-grid">
                            <div class="solution-tile">
                                <div class="solution-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                                </div>
                                <div class="solution-name">Merlin Intake</div>
                                <div class="solution-tag">In Teams + Slack</div>
                            </div>
                            <div class="solution-tile">
                                <div class="solution-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/></svg>
                                </div>
                                <div class="solution-name">Source-to-Pay</div>
                                <div class="solution-tag">Full suite</div>
                            </div>
                            <div class="solution-tile">
                                <div class="solution-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                                </div>
                                <div class="solution-name">Procure-to-Pay</div>
                                <div class="solution-tag">Touchless AP</div>
                            </div>
                            <div class="solution-tile">
                                <div class="solution-icon">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                                </div>
                                <div class="solution-name">Merlin Agentic AI</div>
                                <div class="solution-tag">12 agents live</div>
                            </div>
                        </div>

                        <div class="surface-footer">
                            <span class="surface-footer-dot live-dot"></span>
                            <span>All on one platform · One data layer · 1,400+ enterprises</span>
                        </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="fade-in delay-2 bg-white rounded-2xl p-7 md:p-8 relative z-10 scroll-mt-24" id="primaryFormCard">
                        <div class="font-heading text-xl md:text-2xl font-bold text-brand mb-1">Find your starting point</div>
                        <div class="text-sm text-ink/65 mb-6">Tell us where you're focused, and we'll tailor the 30-minute demo.</div>
<div class="zycus-form">
                                               <?php echo do_shortcode('[gravityform id="458" title="false" description="false" ajax="true"]'); ?>
</div>

                            <div class="text-center text-xs text-ink/55 mt-3">Your inbox stays clean. We respond in under 4 hours.</div>

                        <div class="form-success text-center py-4" id="formSuccess">
                            <div class="w-16 h-16 bg-brand rounded-full mx-auto mb-5 flex items-center justify-center">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <h3 class="font-heading text-xl font-bold text-brand mb-3">Thanks — we'll be in touch shortly.</h3>
                            <p class="text-sm text-ink/70 leading-relaxed mb-5">A solution architect will reach out within 4 hours.<br>But you don't have to wait.</p>
                            <a href="#" id="bookNowLink" class="inline-block px-7 py-3 bg-brand hover:bg-brand/90 text-white rounded-btn font-semibold text-sm transition-colors">Book your slot now</a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Customer logo band -->
            <div class="fade-in delay-5 mt-16 pt-8 border-t border-white/10">
                <div class="text-xs font-semibold tracking-[0.2em] uppercase text-white/50 mb-6 text-center">Trusted by enterprise procurement teams</div>
                <div class="logos-marquee overflow-hidden">
                    <div class="logos-track flex gap-16 items-center w-max">
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">BROADRIDGE</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">KEYSIGHT</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">TENNECO</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">Kerzner</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">TKC HOLDINGS</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">SPIRENT</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">DEACERO</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">MUFG</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">WSAUDIOLOGY</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap">ABDUL LATIF JAMEEL</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">BROADRIDGE</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">KEYSIGHT</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">TENNECO</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">Kerzner</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">TKC HOLDINGS</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">SPIRENT</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">DEACERO</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">MUFG</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">WSAUDIOLOGY</span>
                        <span class="text-lg font-bold text-white/60 whitespace-nowrap" aria-hidden="true">ABDUL LATIF JAMEEL</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROOF / STATS -->
    <section class="py-20 md:py-28 bg-brand-light">
        <div class="max-w-7xl mx-auto px-6 md:px-8">
            <div class="text-center mb-16">
                <div class="fade-in text-xs font-semibold tracking-[0.2em] uppercase text-brand mb-4">The Zycus footprint, in three numbers</div>
                <h2 class="fade-in delay-1 font-heading text-3xl md:text-4xl lg:text-5xl font-bold text-ink tracking-tight leading-[1.1] max-w-3xl mx-auto">
                    One platform. Every procurement function. Built for enterprise.
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-5">
                <div class="stat-card fade-in delay-2 bg-white p-8 md:p-9 rounded-2xl border border-brand/10">
                    <div class="text-xs font-semibold tracking-[0.12em] uppercase text-ink/50 mb-5">01 · Scale</div>
                    <div class="font-heading text-6xl md:text-7xl font-bold text-brand leading-none tracking-tight mb-5 flex items-baseline gap-1" data-target="1400">0<span class="text-4xl md:text-5xl">+</span></div>
                    <div class="text-base text-ink/75 leading-relaxed"><strong>Enterprise procurement teams</strong> across financial services, manufacturing, energy, hospitality, and tech. From mid-market to Fortune 500.</div>
                </div>
                <div class="stat-card fade-in delay-3 bg-white p-8 md:p-9 rounded-2xl border border-brand/10">
                    <div class="text-xs font-semibold tracking-[0.12em] uppercase text-ink/50 mb-5">02 · Suite breadth</div>
                    <div class="font-heading text-6xl md:text-7xl font-bold text-brand leading-none tracking-tight mb-5 flex items-baseline gap-1" data-target="7">0</div>
                    <div class="text-base text-ink/75 leading-relaxed"><strong>Organically built S2P modules.</strong> Sourcing. Contracts. Suppliers. eProcurement. eInvoicing. AP. Spend analysis. All natively connected.</div>
                </div>
                <div class="stat-card fade-in delay-4 bg-white p-8 md:p-9 rounded-2xl border border-brand/10">
                    <div class="text-xs font-semibold tracking-[0.12em] uppercase text-ink/50 mb-5">03 · Analyst position</div>
                    <div class="font-heading text-5xl md:text-6xl font-bold text-brand leading-none tracking-tight mb-5">Leader</div>
                    <div class="text-base text-ink/75 leading-relaxed"><strong>In the 2026 Gartner Magic Quadrant</strong> for Source-to-Pay Suites. Recognized by Forrester, IDC, and The Hackett Group.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUOTE + CTA -->
    <section class="py-20 md:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-8 grid lg:grid-cols-[1.15fr_1fr] gap-12 lg:gap-14 items-center">

            <div class="fade-in">
                <div class="font-heading text-7xl md:text-8xl font-bold text-brand leading-none mb-2">"</div>
                <p class="font-heading text-2xl md:text-3xl font-medium text-ink leading-snug tracking-tight mb-7 -mt-4">
                    We didn't know where to start. The Zycus team mapped our procurement maturity, recommended Merlin Intake as the wedge, and rolled out the full S2P suite in 14 months. Every conversation since has felt like working with one company, one team, one platform.
                </p>
                <div class="flex items-center gap-4 pt-5 border-t border-brand/10">
                    <div class="w-12 h-12 bg-brand text-white rounded-full flex items-center justify-center font-semibold text-base">CP</div>
                    <div>
                        <span class="block text-sm font-semibold text-ink">Chief Procurement Officer</span>
                        <span class="block text-sm text-ink/60">Fortune 500 enterprise</span>
                    </div>
                </div>
            </div>

            <div class="fade-in delay-2 bg-brand text-white p-10 md:p-12 rounded-2xl text-center">
                <h3 class="font-heading text-2xl md:text-3xl font-bold leading-tight tracking-tight mb-4">Still deciding where to start?</h3>
                <p class="text-base text-white/80 leading-relaxed mb-7">30 minutes with a solution architect. Bring your situation. We'll show you the Zycus path that fits.</p>
                <button class="inline-block px-9 py-4 bg-white text-brand font-semibold text-sm rounded-btn hover:bg-brand-light transition-colors" id="openModalBtn">Request a Demo!</button>
                <span class="block text-xs text-white/60 mt-5">No NDA · No slides · No commitment</span>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-brand text-white/75 py-8">
        <div class="max-w-7xl mx-auto px-6 md:px-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
            <div class="font-medium">© 2026 Zycus Inc. All rights reserved.</div>
            <div class="flex flex-wrap gap-2.5 justify-center">
                <span class="px-3 py-1 border border-white/20 rounded-full text-[10px] font-semibold tracking-[0.12em]">SOC 2 TYPE II</span>
                <span class="px-3 py-1 border border-white/20 rounded-full text-[10px] font-semibold tracking-[0.12em]">ISO 27001</span>
                <span class="px-3 py-1 border border-white/20 rounded-full text-[10px] font-semibold tracking-[0.12em]">GDPR</span>
            </div>
        </div>
    </footer>

    <script>

        // Book my demo — smooth scroll to hero form
        const openModalBtn = document.getElementById('openModalBtn');
        if (openModalBtn) {
            openModalBtn.addEventListener('click', () => {
                const target = document.getElementById('primaryFormCard');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    const emailField = document.getElementById('emailField');
                    if (emailField) {
                        setTimeout(() => emailField.focus({ preventScroll: true }), 600);
                    }
                }
            });
        }

    </script>
<?php
ob_start();
wp_footer();
$footer = ob_get_clean();
// Keep only script tags, strip everything else
preg_match_all('/<script[\s\S]*?<\/script>/i', $footer, $matches);
echo implode("\n", $matches[0]);
?>
</body>
</html>
<?php
// get_footer(); // This includes the footer.php file
?>
