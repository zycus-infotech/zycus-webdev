<?php
/*
Template Name:  Palo Alto Page
Description: Custom page template for Palo Alto Page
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

<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/zycus_lp/palo-toronto.css">

<?php
?>

<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<!-- Animated Particles Background -->
<div class="particles">
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
</div>

<!-- ========== NAVIGATION ========== -->
<nav class="nav" id="nav">
  <div class="nav-inner">
    <a href="#" class="nav-logo">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" loading="lazy">
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#research">The Data</a></li>
      <li><a href="#speakers">Speakers</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#agenda">Agenda</a></li>
      <li><a href="#room">Who's Coming</a></li>
    </ul>
    <a href="#register" class="nav-cta">Reserve Your Seat</a>
    <button class="nav-mobile-toggle" id="navToggle" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ========== HERO ========== -->
<section class="hero" id="hero">
  <!-- Rotating video montage — crossfades between 4 clips (all Pexels, free license) -->
  <div class="hero-video-wrap" id="videoWrap">
    <!-- Clip 1: Golden Gate Bridge aerial drone — iconic California landmark -->
    <video class="hero-vid active" autoplay muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/14623516/4k-footage-4k-resolution-4k-video-bay-bridge-14623516.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/14623516/14623516-uhd_2560_1440_30fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 2: Venice Beach drone at sunset — colorful California coast with palm trees -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/14461280/pexels-photo-14461280.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/14461280/14461280-uhd_2560_1440_30fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 3: Thought leader presenting at conference — speaker on stage with senior audience -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/8244250/pexels-photo-8244250.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/8244250/8244250-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 4: Sophisticated wine tasting & networking — cocktails and conversation -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/8764592/pexels-photo-8764592.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/8764592/8764592-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
  </div>
  <!-- Large PALO ALTO watermark -->
  <!--<div class="hero-location-watermark" aria-hidden="true">PALO ALTO</div>-->

  <div class="container">
    <div class="hero-content">
      <div class="hero-tour-badge reveal">
        <span class="dot"></span>
        Procurement AI World Tour 2026
      </div>
      <div class="hero-location-callout reveal reveal-delay-1">
        <span class="loc-dot"></span> Palo Alto, California
      </div>
      <h1 class="reveal reveal-delay-1">
        Agentic AI in Procurement:<br><span class="gradient-text">From Insights to Action</span>
      </h1>
      <p class="hero-sub reveal reveal-delay-2">
        Join procurement leaders for an evening of expert perspectives, live demonstrations, and peer discussion on how AI is reshaping the function.
      </p>
      <div class="hero-divider reveal reveal-delay-2"></div>
      <!-- Speaker chips — visible above the fold -->
      <div class="hero-speakers reveal reveal-delay-3" style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-bottom:28px;">
        <a href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(237,241,249,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(237,241,249,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica', Arial, sans-serif; font-size:13px; font-weight:700; color:#fff;">Arthur Raguette</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">Chief Evangelist, Procurement AI, Zycus</div>
          </div>
        </a>
        <a href="https://www.linkedin.com/in/alexabradley/" target="_blank" rel="noopener" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(237,241,249,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(237,241,249,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica', Arial, sans-serif; font-size:13px; font-weight:700; color:#fff;">Alexa Bradley</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">VP Sales, Zycus</div>
          </div>
        </a>
        <a href="#speakers" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(237,241,249,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(237,241,249,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica', Arial, sans-serif; font-size:13px; font-weight:700; color:#fff;">Ronit Wadhwa</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">Sr. Solution Architect, Zycus</div>
          </div>
        </a>
      </div>

      <div class="hero-meta reveal reveal-delay-4">
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          June 30, 2026
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          4:00 &ndash; 7:00 PM PDT
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Palo Alto, California
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Invite Only &middot; RSVP
        </div>
      </div>

      <div class="hero-divider reveal reveal-delay-4"></div>
      <!-- CTA group with $0 price anchor -->
      <div class="hero-cta-group reveal reveal-delay-5" style="margin-bottom:28px;">
        <div class="btn-primary-wrap">
          <div class="price-tag">
            $0
            <div class="price-tag-label">Free<br>Event</div>
          </div>
          <a href="#register" class="btn-primary">
            Reserve Your Seat
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
        <a href="#agenda" class="btn-secondary">See the Agenda</a>
      </div>

      <!-- Free perks — compact, below CTA -->
      <div class="reveal reveal-delay-5" style="display:flex; justify-content:center; gap:24px; flex-wrap:wrap;">
        <div style="font-family:'Helvetica', Arial, sans-serif; font-size:12px; font-weight:500; color:rgba(255,255,255,0.5); letter-spacing:0.5px;">
          Uber Vouchers &middot; Cocktails &amp; Dinner &middot; Hackett Report Take-Home
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SPEAKERS & PEERS ========== -->
<section class="speakers" id="speakers">
  <div class="container">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">The Room</span>
      <h2 class="section-title">Who You'll Be In The Room With</h2>
      <p class="section-desc centered">Not keynotes. Not lectures. A curated room of practitioners and thought leaders who will challenge your assumptions and keep the conversation honest.</p>
    </div>

    <!-- Speakers — full-width row -->
    <div class="speakers-grid reveal">
      <div class="speaker-card featured">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Arthur Raguette</div>
        <div class="speaker-role">Chief Evangelist, Procurement AI, Zycus</div>
        <a href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener" class="speaker-linkedin"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>LinkedIn</a>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Alexa Bradley</div>
        <div class="speaker-role">VP Sales</div>
        <div class="speaker-company">Zycus</div>
        <a href="https://www.linkedin.com/in/alexabradley/" target="_blank" rel="noopener" class="speaker-linkedin"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>LinkedIn</a>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Ronit Wadhwa</div>
        <div class="speaker-role">Senior Solution Architect</div>
        <div class="speaker-company">Zycus</div>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar mystery">
          <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div class="speaker-name" style="color:var(--amber);">To Be Announced</div>
        <div class="speaker-role" style="color:rgba(237,241,249,0.6);">Guest Industry Speaker</div>
        <div class="speaker-company" style="color:var(--text-muted);">Reveal coming soon</div>
      </div>
    </div>

    <!-- Divider -->
    <div class="section-divider reveal">
      <span class="section-divider-label">Peers Already Confirmed</span>
    </div>

    <!-- Peers — 3-column compact grid -->
    <div class="reveal">
      <div class="peers-grid">
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Chief Procurement Officer</div>
            <div class="peer-company">Fortune 100 Technology Conglomerate</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">SVP, Procurement Transformation</div>
            <div class="peer-company">$30B Global Financial Services Firm</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">VP, Strategic Sourcing &amp; AI</div>
            <div class="peer-company">Fortune 500 Healthcare Leader</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Head of Procurement &amp; Supply Chain</div>
            <div class="peer-company">Series E AI Infrastructure Unicorn</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Director, Indirect Procurement</div>
            <div class="peer-company">$12B Advanced Manufacturing Corp</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">CPO</div>
            <div class="peer-company">PE-backed Portfolio Company (SaaS)</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden" style="border-style:dashed; background:transparent;">
          <div class="peer-avatar-placeholder" style="border-style:dashed; background:rgba(237,241,249,0.05); border-color:rgba(237,241,249,0.2);">
            <svg viewBox="0 0 24 24" style="stroke:rgba(237,241,249,0.5);"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </div>
          <div class="peer-info">
            <div class="peer-title" style="color:var(--teal);">Your Seat</div>
            <div class="peer-company" style="color:rgba(237,241,249,0.5);">Will you be in the room?</div>
          </div>
          <a href="#register" style="font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:var(--teal); text-decoration:none; white-space:nowrap;">RSVP &rarr;</a>
        </div>
      </div>
      <div style="text-align:center;">
        <button class="peers-toggle" id="peersToggle" onclick="togglePeers()">
          <span>See 4 more</span>
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
      </div>
    </div>

  </div>
</section>

<!-- ========== RESEARCH + VALUE PROPS ========== -->
<section class="research" id="research">
  <div class="container">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">The Palo Alto Briefing</span>
      <h2 class="section-title">An Executive Briefing.<br><span class="title-light">Not a Conference.</span></h2>
      <p class="section-desc centered">A curated, invite-only evening for senior procurement leaders &mdash; anchored by the new Hackett Group Agentic AI in Procurement Adoption Index 2026, the only primary research benchmarking how procurement organizations are navigating the shift to autonomous AI workflows.</p>
    </div>

    <div class="research-cards reveal">
      <!-- Card 1: Research -->
      <div class="research-card">
        <span class="rc-badge rc-badge--research">Anchored in Research</span>
        <h3>The Hackett Index, Interpreted Live</h3>
        <p>The new Hackett Group Agentic AI Adoption Index 2026 &mdash; 200+ procurement organizations benchmarked. The Hackett Group walks the room through what the data actually means for organizations like yours.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">200+</div>
          <div class="rc-stat-label">organizations<br>benchmarked</div>
        </div>
      </div>

      <!-- Card 2: Invite-Only -->
      <div class="research-card">
        <span class="rc-badge rc-badge--invite">Invite-Only</span>
        <h3>A Closed Room of Peers</h3>
        <p>Not a webinar. Not a conference. A curated session with CPOs, VPs, and senior procurement leaders who run real organizations at scale &mdash; engineered for candid peer dialogue.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">30</div>
          <div class="rc-stat-label">senior procurement<br>leaders only</div>
        </div>
      </div>

      <!-- Card 3: Actionable -->
      <div class="research-card">
        <span class="rc-badge rc-badge--action">Actionable</span>
        <h3>Walk Out With Your Benchmark</h3>
        <p>Know exactly where your organization sits on the Agentic AI maturity curve. Leave with a physical copy of the Hackett Index 2026 and a clear read on what to do next.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">86%</div>
          <div class="rc-stat-label">of CPOs ready for<br>autonomous AI agents</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== AGENDA ========== -->
<section class="agenda" id="agenda">
  <div class="container">
    <div class="agenda-header reveal">
      <span class="section-label">The Run of Show</span>
      <h2 class="section-title">Procurement's AI Playbook Starts Here.</h2>
      <p class="section-desc centered">Three hours engineered for senior leaders &mdash; no filler, no pitch decks, just the conversations that shape what comes next.</p>
    </div>
    <div class="timeline">
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:00 PM</div>
          <div class="timeline-title">Walk In, Grab a Drink, Meet Your Peers</div>
          <div class="timeline-desc">Arrive to craft cocktails and curated introductions. No lanyards, no awkward milling &mdash; we handle the intros.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:15 PM</div>
          <div class="timeline-title">Why We're Here (And Why Now)</div>
          <div class="timeline-desc">The procurement AI landscape just shifted. A fast framing of what's changed, what's at stake, and what the next 18 months look like.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:30 PM</div>
          <div class="timeline-title">The Data Nobody's Talking About</div>
          <div class="timeline-desc">The Hackett Index deep-dive. 200+ organizations benchmarked. Where's the real adoption? Where are the gaps? Numbers, not narratives.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">5:00 PM</div>
          <div class="timeline-title">See It Work &mdash; Live</div>
          <div class="timeline-desc">Zycus Merlin AI in action. No slides. No scripted demo. Real scenarios, real-time. Bring your skepticism &mdash; we prefer it.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">5:30 PM</div>
          <div class="timeline-title">Your Turn &mdash; The Real Conversation</div>
          <div class="timeline-desc">Peer roundtable. No moderators running a script. You drive the topics. AI governance, change management, autonomous agents &mdash; whatever's keeping you up at night.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">6:15 PM</div>
          <div class="timeline-title">Cocktails, Connections, and What's Next</div>
          <div class="timeline-desc">The best conversations happen after the formal ones end. Open bar, chef's bites, and the venue's signature experience. Stay as long as you like.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== REGISTRATION ========== -->
<section class="registration" id="register">
  <div class="container">
    <div class="reg-wrapper">
      <div class="reg-left reveal">
        <span class="section-label">Reserve Your Seat</span>
        <h2 class="section-title">This Is Your Invitation</h2>
        <p class="section-desc">We're not trying to fill a ballroom. We're assembling the right people for one evening of real conversation about procurement AI &mdash; in one of Silicon Valley's most remarkable private venues.</p>

        <div class="reg-urgency">
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="amber">30 seats only &mdash; curated for senior procurement leaders</span>
          </div>
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            <span class="teal">$0 to attend &mdash; Hackett Index report included</span>
          </div>
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>CPOs from Fortune 500s already confirmed</span>
          </div>
        </div>
      </div>

      <div class="reg-form-card reveal reveal-delay-2">
        <div class="reg-form-title">Claim Your Seat</div>
        <div class="reg-form-subtitle">June 30, 2026 &middot; 4:00 &ndash; 7:00 PM PDT &middot; Palo Alto, California</div>
        <div class="zycus-form">
                                               <?php echo do_shortcode('[gravityform id="464" title="false" description="false" ajax="true"]'); ?>
</div>
        <div class="form-notes">
          <div class="form-note">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            You'll receive a calendar invite within 24 hours
          </div>
          <div class="form-note">
            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            By invitation. Your data stays with Zycus.
          </div>
        </div>

        <!-- Success State (hidden by default) -->
        <div id="formSuccess" style="display:none; text-align:center; padding:40px 0;">
          <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#EDF1F9" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <h3 style="font-family:'Helvetica', Arial, sans-serif; color:#fff; margin:16px 0 8px; font-size:20px; font-weight:800;">You're In.</h3>
          <p style="color:rgba(255,255,255,0.7); font-size:14px; line-height:1.6;">Check your inbox for a calendar invite within 24 hours.<br>We'll share the venue details the week of June 10.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FLOATING CTA ========== -->
<div class="floating-cta" id="floatingCta">
  <a href="#register">
    Reserve Your Seat
    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
  </a>
</div>

<!-- ========== WORLD TOUR CITIES ========== -->

<section class="tour-section">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:48px;">
      <span class="section-label">AI World Tour 2026</span>
      <h2 style="font-family:'Helvetica', Arial, sans-serif; font-size:clamp(1.6rem,3vw,2.4rem); font-weight:900; color:#fff; letter-spacing:-0.5px;">Join Us Across the Globe</h2>
    </div>
    <div class="tour-grid reveal">

      <!-- Chicago — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1494522855154-9297ac14b55f?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Chicago</div>
          <div class="tour-date">Mar 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Boston — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Boston</div>
          <div class="tour-date">Apr 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Charlotte — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1560184897-ae75f418493e?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Charlotte</div>
          <div class="tour-date">May 19, 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Amsterdam — upcoming -->
      <div class="tour-card upcoming">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1512470876-1d03be809328?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Amsterdam</div>
          <div class="tour-date">May 28, 2026</div>
          <span class="tour-status tour-status--soon">EMEA</span>
        </div>
      </div>

      <!-- Toronto — upcoming -->
      <div class="tour-card upcoming">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1517935706615-2717063c2225?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Toronto</div>
          <div class="tour-date">Jun 25, 2026</div>
          <span class="tour-status tour-status--soon">Coming Soon</span>
        </div>
      </div>

      <!-- Palo Alto — YOU ARE HERE -->
      <div class="tour-card active">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Palo Alto</div>
          <div class="tour-date">Jun 18, 2026</div>
          <span class="tour-status tour-status--here">You Are Here</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-logo">
        <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" loading="lazy">
      </div>
      <div class="footer-text">&copy; 2026 Zycus Inc. All rights reserved. &middot; Deep Value Procurement AI</div>
      <div class="footer-links">
        <a href="https://www.zycus.com/privacy-policy" target="_blank" rel="noopener">Privacy Policy</a>
        <a href="https://www.zycus.com" target="_blank" rel="noopener">zycus.com</a>
      </div>
    </div>
  </div>
</footer>

<!-- ========== JAVASCRIPT ========== -->
<script>
// ---- Peers toggle ----
function togglePeers() {
  const hidden = document.querySelectorAll('.peer-card.peer-hidden');
  const btn = document.getElementById('peersToggle');
  const isExpanded = btn.classList.contains('expanded');
  hidden.forEach(c => c.style.display = isExpanded ? 'none' : 'flex');
  btn.classList.toggle('expanded');
  btn.querySelector('span').textContent = isExpanded ? 'See 4 more' : 'Show less';
}

(function() {
  'use strict';

  // ---- Intersection Observer for scroll animations ----
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  // ---- Sticky nav background on scroll ----
  const nav = document.getElementById('nav');
  let lastScroll = 0;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 80) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
    lastScroll = y;
  }, { passive: true });

  // ---- Mobile nav toggle ----
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
  }
  // Close mobile nav on link click
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
  });

  // ---- Floating CTA visibility ----
  const floatingCta = document.getElementById('floatingCta');
  const hero = document.getElementById('hero');
  const regSection = document.getElementById('register');

  const floatObserver = new IntersectionObserver((entries) => {
    // Show floating CTA when hero is NOT visible
    const heroVisible = entries.find(e => e.target === hero);
    if (heroVisible) {
      if (heroVisible.isIntersecting) {
        floatingCta.classList.remove('visible');
      } else {
        floatingCta.classList.add('visible');
      }
    }
  }, { threshold: 0.1 });

  if (hero) floatObserver.observe(hero);

  // Hide floating CTA when registration section is visible
  const regObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        floatingCta.classList.remove('visible');
      }
    });
  }, { threshold: 0.3 });

  if (regSection) regObserver.observe(regSection);

  // ---- Form validation ----
  const form = document.getElementById('regForm');
  const submitBtn = document.getElementById('submitBtn');
  const formSuccess = document.getElementById('formSuccess');

  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      let valid = true;

      // Full Name
      const name = document.getElementById('fullName');
      const nameError = document.getElementById('nameError');
      if (!name.value.trim() || name.value.trim().length < 2) {
        name.classList.add('error');
        nameError.style.display = 'block';
        valid = false;
      } else {
        name.classList.remove('error');
        nameError.style.display = 'none';
      }

      // Work Email
      const email = document.getElementById('workEmail');
      const emailError = document.getElementById('emailError');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      const freeEmails = ['gmail.com','yahoo.com','hotmail.com','outlook.com','aol.com','icloud.com','mail.com'];
      const domain = email.value.split('@')[1];
      if (!emailRegex.test(email.value) || (domain && freeEmails.includes(domain.toLowerCase()))) {
        email.classList.add('error');
        emailError.style.display = 'block';
        emailError.textContent = domain && freeEmails.includes(domain.toLowerCase()) ? 'Please use your work email' : 'Please enter a valid work email';
        valid = false;
      } else {
        email.classList.remove('error');
        emailError.style.display = 'none';
      }

      // Company
      const company = document.getElementById('company');
      const companyError = document.getElementById('companyError');
      if (!company.value.trim()) {
        company.classList.add('error');
        companyError.style.display = 'block';
        valid = false;
      } else {
        company.classList.remove('error');
        companyError.style.display = 'none';
      }

      if (valid) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Confirming...';
        // Simulate submission
        setTimeout(() => {
          form.style.display = 'none';
          formSuccess.style.display = 'block';
        }, 1200);
      }
    });

    // Clear error on input
    form.querySelectorAll('input, select').forEach(input => {
      input.addEventListener('input', () => {
        input.classList.remove('error');
        const errorEl = input.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.style.display = 'none';
      });
    });
  }

  // ---- Video montage crossfade rotation ----
  const heroVids = document.querySelectorAll('.hero-vid');
  let currentVid = 0;
  const VID_DISPLAY_TIME = 6000; // 6 seconds per clip

  if (heroVids.length > 1) {
    // Start playing all videos (muted, so autoplay is allowed)
    heroVids.forEach(v => { v.play().catch(() => {}); });

    setInterval(() => {
      heroVids[currentVid].classList.remove('active');
      currentVid = (currentVid + 1) % heroVids.length;
      heroVids[currentVid].classList.add('active');
    }, VID_DISPLAY_TIME);
  }

  // ---- Smooth scroll for anchor links ----
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = nav.offsetHeight + 16;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

})();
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