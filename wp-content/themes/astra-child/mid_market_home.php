<?php
/*
Template Name: Mid-Market Home
Description: Custom page template for Total Cost of Ownership Calculator
*/
 
?>
<!DOCTYPE html>
<html lang="en">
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
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Zycus Brand Colors - Blue & White */
            --primary: #0052CC;
            --primary-dark: #003D99;
            --accent: #0052CC;
            --accent-hover: #003D99;
            --accent-light: #E6F0FF;
            --surface: #F8FAFC;
            --text: #1E293B;
            --text-light: #64748B;
            --white: #FFFFFF;
            --border: #E2E8F0;
            --purple: #7C3AED;
            --purple-light: #EDE9FE;
            --blue: #0052CC;
            --blue-light: #E6F0FF;
            --green: #10B981;
            --green-light: #D1FAE5;
            --navy: #0052CC;
            --navy-dark: #003D99;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family:"Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            color: var(--text);
            line-height: 1.6;
            background: var(--white);
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--navy);
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            font-weight: 700;
            font-size: 20px;
            color: var(--white);
            text-decoration: none;
        }

        .logo span { color: var(--accent); }

        .nav-links { display: flex; gap: 16px; align-items: center; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {    background: #ffffff;   color: #3b82f6;}
        .btn-primary:hover {background: var(--accent-hover);    transform: translateY(-2px);    color: #ffffff;    border: 2px solid rgb(255 255 255); }
         .btn-primary1 {      background: #0052cc;   color: #ffffff;}
        .btn-primary1:hover {background: var(--accent-hover);    transform: translateY(-2px);    color: #ffffff;    border: 2px solid rgb(255 255 255); }
        .btn-outline1 {    background: #ffffff;    color: #07449f;    border: 2px solid #3b82f6; }
        .btn-outline { background: transparent; color: var(--primary); border: 2px solid var(--border); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-outline-light { background: transparent; color: var(--white); border: 2px solid rgba(255,255,255,0.3); }
        .btn-outline-light:hover { border-color: var(--white); background: rgba(255,255,255,0.1); }
        .btn-small { padding: 8px 16px; font-size: 13px; }

        /* Hero Section */
        .hero {
            padding: 140px 0 100px;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-dark) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(ellipse at 70% 20%, rgba(0, 82, 204, 0.2) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-badge::before {
            content: '⚡';
            color: #FFA500;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            color: var(--white);
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero-subhead {
            font-size: 20px;
            color: rgba(255,255,255,0.7);
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .hero-ctas { display: flex; gap: 16px; margin-bottom: 40px; }

        .hero-proof {
            display: flex;
            align-items: center;
            gap: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .hero-proof-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: rgba(255,255,255,0.6);
        }

        .hero-proof-icon { font-size: 18px; }

        .hero-visual { position: relative; }

        .hero-card {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .hero-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .hero-card-title { font-weight: 600; color: var(--primary); }
        .hero-card-badge { font-size: 11px; background: var(--green-light); color: var(--green); padding: 4px 8px; border-radius: 4px; font-weight: 600; }

        .metric-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
        }

        .metric-row:last-child { border-bottom: none; }
        .metric-label { font-size: 14px; color: var(--text); }
        .metric-value { "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 700; }
        .metric-good { color: var(--green); }

        .floating-card {
            position: absolute;
            background: var(--white);
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .floating-card-1 { top: -20px; right: -30px; animation-delay: 0s; }
        .floating-card-2 { bottom: 40px; left: -40px; animation-delay: 1s; }
        .floating-icon { font-size: 20px; margin-bottom: 4px; }
        .floating-text { font-size: 12px; color: var(--text-light); }
        .floating-value { font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 700; color: var(--accent); }

        /* Logo Carousel */
        .logo-carousel-section {
            padding: 40px 0;
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }

        .logo-carousel-label {
            text-align: center;
            font-size: 15px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .logo-carousel {
            display: flex;
            justify-content: center;
            gap: 48px;
            flex-wrap: wrap;
            align-items: center;
        }

        .logo-carousel img {
            opacity: 0.6;
            transition: opacity 0.3s;
            filter: grayscale(100%);
        }

        .logo-carousel img:hover {
            opacity: 1;
            filter: grayscale(0%);
        }

        .logo-placeholder {
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            font-size: 15px;
            color: var(--text-light);
            opacity: 0.6;
            transition: opacity 0.3s;
        }

        .logo-placeholder:hover { opacity: 1; }

        /* Problem Section */
        .problem-section {
            padding: 100px 0;
            background: var(--surface);
            position: relative;
        }

        .problem-header { text-align: center; margin-bottom: 60px; }
        .problem-header h2 { font-size: 40px; color: var(--primary); margin-bottom: 12px; }
        .problem-header p { font-size: 18px; color: var(--text-light); }

        .problem-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }

        .problem-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            transition: all 0.3s;
        }

        .problem-card:hover {
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transform: translateY(-4px);
        }

        .problem-icon { font-size: 40px; margin-bottom: 20px; }
        .problem-card h3 { font-size: 20px; color: var(--primary); margin-bottom: 12px; }
        .problem-card p { font-size: 14px; color: var(--text-light); line-height: 1.7; }

        /* Section Label */
        .section-label {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent);
            margin-bottom: 16px;
        }

        /* Solutions Section */
        .solutions-section { padding: 100px 0; background: var(--white); }

        .solutions-header { text-align: center; margin-bottom: 60px; }
        .solutions-header h2 { font-size: 40px; color: var(--primary); margin-bottom: 12px; }
        .solutions-header p { font-size: 18px; color: var(--text-light); }

        .solutions-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }

        .solution-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .solution-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .solution-card:hover::before { transform: scaleX(1); }
        .solution-card:hover { transform: translateY(-4px); box-shadow: 0 20px 60px rgba(0,0,0,0.1); }

        .solution-card.purple::before { background: var(--purple); }
        .solution-card.blue::before { background: var(--blue); }

        .solution-icon {
            width: 56px;
            height: 56px;
            background: var(--accent-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .solution-card.purple .solution-icon { background: var(--purple-light); }
        .solution-card.blue .solution-icon { background: var(--blue-light); }

        .solution-card h3 { font-size: 22px; color: var(--primary); margin-bottom: 12px; }
        .solution-card > p { font-size: 14px; color: var(--text-light); margin-bottom: 20px; line-height: 1.7; }

        .solution-stats { display: flex; gap: 20px; margin-bottom: 20px; padding-top: 20px; border-top: 1px solid var(--border); }

        .solution-stat {
            display: flex;
            flex-direction: column;
        }

        .solution-stat-value {
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--accent);
        }

        .solution-card.purple .solution-stat-value { color: var(--purple); }
        .solution-card.blue .solution-stat-value { color: var(--blue); }

        .solution-stat-label { font-size: 12px; color: var(--text-light); }

        .solution-proof {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px;
            margin-top: 16px;
        }

        .solution-proof-quote {
            font-size: 13px;
            color: var(--text);
            font-style: italic;
            margin-bottom: 8px;
        }

        .solution-proof-source {
            font-size: 11px;
            color: var(--text-light);
            font-weight: 600;
        }

        .solution-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            margin-top: 16px;
        }

        .solution-link:hover { gap: 10px; }
        .solution-card.purple .solution-link { color: var(--purple); }
        .solution-card.blue .solution-link { color: var(--blue); }

        /* Comparison Table Section */
        .comparison-section {
            padding: 100px 0;
            background: var(--surface);
        }

        .comparison-header { text-align: center; margin-bottom: 60px; }
        .comparison-header h2 { font-size: 40px; color: var(--primary); margin-bottom: 12px; }
        .comparison-header p { font-size: 18px; color: var(--text-light); }

        .comparison-table-wrapper {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }

        .comparison-table {
            width: 100%;
            border-collapse: collapse;
        }

        .comparison-table th,
        .comparison-table td {
            padding: 20px 24px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .comparison-table th {
            background: var(--surface);
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .comparison-table th:first-child { width: 180px; }

        .comparison-table th.highlight {
            background: var(--accent);
            color: var(--white);
        }

        .comparison-table td { font-size: 14px; color: var(--text); }

        .comparison-table tr:last-child td { border-bottom: none; }

        .comparison-table td.highlight {
            background: var(--accent-light);
            font-weight: 600;
            color: var(--primary);
        }

        .comparison-table .row-label {
            font-weight: 600;
            color: var(--primary);
        }

        .comparison-check { color: var(--green); font-weight: 700; }
        .comparison-x { color: #EF4444; }
        .comparison-partial { color: var(--text-light); }

        /* ERP Compatibility Section */
        .erp-section {
            padding: 80px 0;
            background:#f8fafc;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .erp-header { text-align: center; margin-bottom: 40px; }
        .erp-header h2 { font-size: 32px; color: var(--primary); margin-bottom: 8px; }
        .erp-header p { font-size: 16px; color: var(--text-light); }

        .erp-grid {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
        }

        .erp-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .erp-logo {
            width: 100px;
            height: 60px;
            background:White;
            border: 1px solid var(--border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-light);
            transition: all 0.3s;
        }

        .erp-item:hover .erp-logo {
            border-color: var(--accent);
            box-shadow: 0 4px 12px rgba(0, 82, 204, 0.15);
        }

        /* Industries Section */
        .industries-section { padding: 100px 0; background: var(--white); }

        .industries-header { text-align: center; margin-bottom: 60px; }
        .industries-header h2 { font-size: 40px; color: var(--primary); margin-bottom: 12px; }
        .industries-header p { font-size: 18px; color: var(--text-light); }

        .industries-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; }

        .industry-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px 20px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }

        .industry-card:hover {
            background: var(--white);
            border-color: var(--accent);
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .industry-icon { font-size: 36px; margin-bottom: 12px; }
        .industry-card h3 { font-size: 15px; color: var(--primary); margin-bottom: 4px; }
        .industry-card p { font-size: 12px; color: var(--text-light); }

        /* Differentiators Section */
        .diff-section { padding: 100px 0; background: var(--navy); }

        .diff-header { text-align: center; margin-bottom: 60px; }
        .diff-header h2 { font-size: 40px; color: var(--white); margin-bottom: 12px; }
        .diff-header p { font-size: 18px; color: rgba(255,255,255,0.6); }

        .diff-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; }

        .diff-card {
            background: rgba(255,255,255,0.05);
            border:1px solid rgb(255 255 255 / 53%);
            border-radius: 16px;
            padding: 32px;
            text-align: center;
        }

        .diff-icon {
            width: 72px;
            height: 72px;
            background: #1c6de48f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
            border: 1px solid #ffffff70;
        }

        .diff-card h3 { font-size: 20px; color: var(--white); margin-bottom: 8px; }
        .diff-card p { font-size: 14px; color: rgba(255,255,255,0.6); }

        /* Assessment CTA Section */
        .assessment-section {
            padding: 80px 0;
            background: var(--surface);
            text-align: center;
        }

        .assessment-section h2 { font-size: 32px; color: var(--primary); margin-bottom: 12px; }
        .assessment-section p { font-size: 18px; color: var(--text-light); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }

        .assessment-buttons { display: flex; gap: 16px; justify-content: center; }

        /* Testimonials Video Section */
        .testimonials-section {
            padding: 100px 0;
            background: var(--white);
        }

        .testimonials-header { text-align: center; margin-bottom: 60px; }
        .testimonials-header h2 { font-size: 40px; color: var(--primary); margin-bottom: 12px; }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
        }

        .testimonial-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .testimonial-card:hover {
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            transform: translateY(-4px);
        }

        .video-placeholder {
            position: relative;
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .video-placeholder::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(ellipse at center, rgba(0, 82, 204, 0.2) 0%, transparent 60%);
        }

        .play-button {
            width: 72px;
            height: 72px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--white);
            transition: all 0.3s;
            z-index: 1;
        }

        .testimonial-card:hover .play-button {
            transform: scale(1.1);
            box-shadow: 0 10px 30px rgba(0, 82, 204, 0.4);
        }

        .video-duration {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(0,0,0,0.7);
            color: var(--white);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        }

        .testimonial-content {
            padding: 28px;
        }

        .testimonial-logo {
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            font-size: 12px;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .testimonial-content h3 {
            font-size: 20px;
            color: var(--primary);
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .testimonial-content > p {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .testimonial-stats {
            display: flex;
            gap: 24px;
            padding: 16px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .testimonial-stat {
            display: flex;
            flex-direction: column;
        }

        .testimonial-stat .stat-value {
            font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
        }

        .testimonial-stat .stat-label {
            font-size: 12px;
            color: var(--text-light);
        }

        .testimonial-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
        }

        .testimonial-link:hover { gap: 10px; }

        .testimonial-highlights {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 16px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .highlight-item {
            font-size: 13px;
            color: var(--text);
        }

        /* Final CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--accent) 0%, #e85a3a 100%);
            text-align: center;
        }
/* Grow Section */
.grow-section {
    padding: 80px 0;
    background: var(--white);
}

.grow-header {
    text-align: center;
    margin-bottom: 48px;
}

.grow-header .section-label {
    color: var(--green);
}

.grow-header h2 {
    font-size: 36px;
    color: var(--primary);
    margin-bottom: 12px;
}

.grow-header p {
    font-size: 17px;
    color: var(--text-light);
    max-width: 600px;
    margin: 0 auto;
}

.grow-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 28px;
}

.grow-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 32px;
    display: flex;
    gap: 24px;
    align-items: flex-start;
    transition: all 0.3s;
}

.grow-card:hover {
    box-shadow: 0 10px 40px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}

.grow-icon {
    width: 56px;
    height: 56px;
    min-width: 56px;
    background: var(--accent-light);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.grow-card.purple .grow-icon {
    background: var(--purple-light);
}

.grow-content h3 {
    font-size: 20px;
    color: var(--primary);
    margin-bottom: 8px;
}

.grow-content p {
    font-size: 14px;
    color: var(--text-light);
    line-height: 1.7;
    margin-bottom: 12px;
}

.grow-tier {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: var(--accent);
    text-decoration: none;
    transition: gap 0.2s;
}

.grow-tier:hover {
    gap: 10px;
}

.grow-card.purple .grow-tier {
    color: var(--purple);
}

@media (max-width: 768px) {
    .grow-grid { grid-template-columns: 1fr; }
    .grow-card { flex-direction: column; text-align: center; }
    .grow-icon { margin: 0 auto; }
}
        .cta-section h2 { font-size: 44px; color: var(--white); margin-bottom: 16px; }
        .cta-section p { font-size: 18px; color: rgba(255,255,255,0.85); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }

        .cta-buttons { display: flex; gap: 16px; justify-content: center; }
        .btn-white { background: var(--white); color: var(--accent); }
        .btn-white:hover { background: var(--surface); transform: translateY(-2px); }
        .btn-outline-white { background: transparent; color: var(--white); border: 2px solid rgba(255,255,255,0.4); }
        .btn-outline-white:hover { border-color: var(--white); background: rgba(255,255,255,0.1); }

        /* Footer */
        footer {
            background: var(--navy-dark);
            padding: 60px 0 30px;
        }

        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 48px; margin-bottom: 48px; }

        .footer-brand .logo { color: var(--white); font-size: 24px; display: block; margin-bottom: 16px; }
        .footer-brand p { font-size: 14px; color: rgba(255,255,255,0.7); line-height: 1.7; }

        .footer-col h4 { font-size: 14px; color: var(--white); margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .footer-col a { display: block; font-size: 14px; color: rgba(255,255,255,0.7); text-decoration: none; margin-bottom: 12px; transition: color 0.2s; }
        .footer-col a:hover { color: var(--white); }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.2);
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }

        .footer-bottom a { color: rgba(255,255,255,0.6); text-decoration: none; }
        .footer-bottom a:hover { color: var(--white); }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-grid { grid-template-columns: 1fr; }
            .hero-visual { display: none; }
            .solutions-grid { grid-template-columns: 1fr; }
            .industries-grid { grid-template-columns: repeat(3, 1fr); }
            .comparison-table { font-size: 13px; }
            .comparison-table th, .comparison-table td { padding: 14px 16px; }
            .testimonials-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hero { padding: 120px 0 80px; }
            .hero h1 { font-size: 36px; }
            .hero-ctas { flex-direction: column; }
            .problem-grid { grid-template-columns: 1fr; }
            .diff-grid { grid-template-columns: 1fr; }
            .industries-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 16px; text-align: center; }
            .erp-grid { gap: 16px; }
            .comparison-table-wrapper { overflow-x: auto; }
            .assessment-buttons { flex-direction: column; align-items: center; }
            .cta-buttons { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="nav-inner">
           <a href="/" target="_blank" rel="noopener noreferrer">
              <img src="https://staging.zycus.com/wp-content/uploads/2025/11/ZYCUS-logo-white.png " alt="description_of_image" style="width:120px;height:auto;"></a>
            <div class="nav-links">
                <a href="/resources/tool/procurement-maturity-self-assessment" class="btn btn-outline-light btn-small" target="_blank" rel="noopener noreferrer">Take Assessment</a>
                <a href="/resources/tool/procurement-quick-wins-roi-calculator" class="btn btn-outline-light btn-small" target="_blank" rel="noopener noreferrer">ROI Calculator</a>
                <a href="https://staging.zycus.com/request-a-demo" class="btn btn-primary btn-small" target="_blank" rel="noopener noreferrer">Get a Demo</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <div class="hero-badge">Live in 6-8 weeks, not 12 months</div>
                    <h1>Procurement that actually gets done.</h1>
                    <p class="hero-subhead">For teams who've outgrown Excel but don't need SAP. Get enterprise-grade procurement that works on day one — without the enterprise headache.</p>
                    <div class="hero-ctas">
                        <a href="/request-a-demo" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Get a Quick Demo</a>
                        <a href="/contact-us" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer">Talk to an Expert</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-card">
                        <div class="hero-card-header">
                            <span class="hero-card-title">Your Procurement Dashboard</span>
                            <span class="hero-card-badge">Live</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Request turnaround</span>
                            <span class="metric-value metric-good">2.1 days ↓</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Contract renewals tracked</span>
                            <span class="metric-value metric-good">100%</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Touchless invoices</span>
                            <span class="metric-value metric-good">85%</span>
                        </div>
                        <div class="metric-row">
                            <span class="metric-label">Duplicate payments caught</span>
                            <span class="metric-value metric-good">$47K</span>
                        </div>
                    </div>
                    <div class="floating-card floating-card-1">
                        <div class="floating-icon">✅</div>
                        <div class="floating-text">Approved via Teams</div>
                        <div class="floating-value">Just now</div>
                    </div>
                    <div class="floating-card floating-card-2">
                        <div class="floating-icon">🔔</div>
                        <div class="floating-text">Contract renewal alert</div>
                        <div class="floating-value">30 days out</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Logo Carousel -->
    <section class="logo-carousel-section">
        <div class="container">
            <div class="logo-carousel-label">TRUSTED BY 500+ LEADING BRANDS INCLUDING EMERGING MARKET ENTERPRISES</div>
            <div class="logo-carousel">
                <img src="/wp-content/uploads/2025/09/New-Project-5.webp" alt="Client Logo" style="width:100px;height:auto;">
                <img src="/wp-content/uploads/2025/09/New-Project-4.webp" alt="Client Logo" style="width:100px;height:auto;">
                <img src="/wp-content/uploads/2025/09/New-Project-3.webp" alt="Client Logo" style="width:100px;height:auto;">
                <img src="/wp-content/uploads/2025/09/New-Project-2.webp" alt="Client Logo" style="width:100px;height:auto;">
                <img src="/wp-content/uploads/2025/01/spirent-1.webp" alt="Client Logo" style="width:100px;height:auto;">
            </div>
        </div>
    </section>

    <!-- Problem Section -->
    <section class="problem-section">
        <div class="container">
            <div class="problem-header">
                <h2>Sound familiar?</h2>
                <p>These aren't edge cases. They're every day.</p>
            </div>
            <div class="problem-grid">
                <div class="problem-card">
                    <div class="problem-icon">📧</div>
                    <h3>"Did you see my email?"</h3>
                    <p>Requests come in via email, Teams, Slack, and hallway conversations. Nothing is tracked. Things fall through the cracks. People get frustrated.</p>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">📁</div>
                    <h3>"Where's that contract?"</h3>
                    <p>It's in Google Drive. Or SharePoint. Or someone's laptop. Or maybe that one folder from 2019. Renewals get missed. Money walks out the door.</p>
                </div>
                <div class="problem-card">
                    <div class="problem-icon">⏱️</div>
                    <h3>"15 days to pay an invoice?"</h3>
                    <p>Manual data entry. Chasing approvals. Matching exceptions. Your team spends 80% of their time on tasks that should take 20%.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section class="solutions-section" id="solutions">
        <div class="container">
            <div class="solutions-header">
                <div class="section-label">Solutions</div>
                <h2>Pick your process.</h2>
                <p>You don't need everything at once. Start where it hurts most.</p>
            </div>
            <div class="solutions-grid">
                <div class="solution-card blue">
                    <div class="solution-icon">🛒</div>
                    <h3>Procure to Pay</h3>
                    <p>From purchase request to payment. Requisitions, approvals, POs, invoices — all connected, all tracked.</p>
                    <div class="solution-stats">
                        <div class="solution-stat">
                            <span class="solution-stat-value">85%</span>
                            <span class="solution-stat-label">Touchless invoices</span>
                        </div>
                        <div class="solution-stat">
                            <span class="solution-stat-value">5 days</span>
                            <span class="solution-stat-label">Avg. cycle time</span>
                        </div>
                    </div>
                    <div class="solution-proof">
                        <p class="solution-proof-quote">"85% touchless processing in 90 days. Our AP team went from firefighting to actually strategic work."</p>
                        <p class="solution-proof-source">— Manufacturing Company, $400M revenue</p>
                    </div>
                    <a href="https://www.zycus.com/solution/procure-to-pay-software" class="solution-link" target="_blank" rel="noopener noreferrer">Learn more →</a>
                </div>
                <div class="solution-card purple">
                    <div class="solution-icon">🔄</div>
                    <h3>Source to Pay</h3>
                    <p>The full picture, end to end. For teams ready to unify sourcing, contracts, purchasing, and payments.</p>
                    <div class="solution-stats">
                        <div class="solution-stat">
                            <span class="solution-stat-value">$2.1M</span>
                            <span class="solution-stat-label">Year-one savings</span>
                        </div>
                        <div class="solution-stat">
                            <span class="solution-stat-value">100%</span>
                            <span class="solution-stat-label">Spend visibility</span>
                        </div>
                    </div>
                    <div class="solution-proof">
                        <p class="solution-proof-quote">"$2.1M saved in year one across 180 communities. Finally have visibility into what we're actually spending."</p>
                        <p class="solution-proof-source">— Senior Living Operator, 180 communities</p>
                    </div>
                    <a href="https://www.zycus.com/solution/source-to-pay" class="solution-link" target="_blank" rel="noopener noreferrer">Learn more →</a>
                </div>
                 
                <div class="solution-card">
                    <div class="solution-icon">🔍</div>
                    <h3>Source to Contract</h3>
                    <p>Find suppliers, run events, negotiate deals, manage contracts. One workflow from sourcing to signature.</p>
                    <div class="solution-stats">
                        <div class="solution-stat">
                            <span class="solution-stat-value">40%</span>
                            <span class="solution-stat-label">Faster sourcing cycles</span>
                        </div>
                        <div class="solution-stat">
                            <span class="solution-stat-value">$0</span>
                            <span class="solution-stat-label">Missed renewals</span>
                        </div>
                    </div>
                    <div class="solution-proof">
                        <p class="solution-proof-quote">"Cut our sourcing cycle from 6 weeks to 3. Found $180K in contract savings we didn't know we were leaving on the table."</p>
                        <p class="solution-proof-source">— Regional Health System, 12 facilities</p>
                    </div>
                    <a href="https://www.zycus.com/solution/strategic-sourcing-suite" class="solution-link" target="_blank" rel="noopener noreferrer">Learn more →</a>
                </div>
               
                
            </div>
        </div>
    </section>

    <!-- Comparison Table Section -->
    <section class="comparison-section" id="compare">
        <div class="container">
            <div class="comparison-header">
                <div class="section-label">Compare Options</div>
                <h2>How we're different</h2>
                <p>You have options. Here's how they stack up.</p>
            </div>
            <div class="comparison-table-wrapper">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Spreadsheets</th>
                            <th>Point Solutions</th>
                            <th>Enterprise S2P</th>
                            <th class="highlight">Zycus Mid-Market</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="row-label">Go-live time</td>
                            <td>Immediate</td>
                            <td>2-4 weeks</td>
                            <td>12-18 months</td>
                            <td class="highlight">6-8 weeks</td>
                        </tr>
                        <tr>
                            <td class="row-label">Implementation cost</td>
                            <td>Free</td>
                            <td>$10K-50K</td>
                            <td>$500K+</td>
                            <td class="highlight">Included</td>
                        </tr>
                        <tr>
                            <td class="row-label">Team required</td>
                            <td>Just you</td>
                            <td>You + 1 vendor</td>
                            <td>10+ people</td>
                            <td class="highlight">Our team + you</td>
                        </tr>
                        <tr>
                            <td class="row-label">ERP integration</td>
                            <td class="comparison-x">✗ Manual</td>
                            <td class="comparison-partial">~ Some</td>
                            <td class="comparison-check">✓ Yes</td>
                            <td class="highlight">✓ Yes</td>
                        </tr>
                        <tr>
                            <td class="row-label">Scales with you</td>
                            <td class="comparison-x">✗ No</td>
                            <td class="comparison-partial">~ Limited</td>
                            <td class="comparison-check">✓ Yes</td>
                            <td class="highlight">✓ Yes</td>
                        </tr>
                        <tr>
                            <td class="row-label">Automation</td>
                            <td class="comparison-x">✗ None</td>
                            <td class="comparison-partial">~ Basic</td>
                            <td class="comparison-check">✓ Advanced</td>
                            <td class="highlight">✓ Works on day one</td>
                        </tr>
                        <tr>
                            <td class="row-label">Rip and replace later?</td>
                            <td>Yes</td>
                            <td>Probably</td>
                            <td>No</td>
                            <td class="highlight">No — you'll grow into it</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
        <!-- Testimonials Video Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="testimonials-header">
                <div class="section-label">Customer Stories</div>
                <h2>See how teams like yours transformed procurement</h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="video-placeholder">
                        <div style="position:relative;width:100%;overflow:hidden;padding-top:57.25%"><iframe style="position:absolute;top:0;left:0;bottom:0;right:0;width:100%;height:100%;border:none" allow="autoplay; fullscreen" webkitallowfullscreen mozallowfullscreen allowfullscreen src="https://videos.dyntube.com/iframes/v1VZSp7eQEKKyhshqe1gLw" title="Spirent Communications achieves Quantum Leaps in Procurement through Zycus' Merlin Agentic Platform"></iframe></div>
                        <div class="video-duration">4:32</div>
                    </div>
                    <div class="testimonial-content">
                        <div class="testimonial-logo">SPIRENT</div>
                        <h3>Spirent Communications achieves Quantum Leaps in Procurement</h3>
                        <p>Chris Donofrio, Senior Procurement Manager at Spirent, shares how the team overhauled outdated processes and embraced AI to drive strategic impact.</p>
                        <div class="testimonial-stats">
                            <div class="testimonial-stat">
                                <span class="stat-value">100+</span>
                                <span class="stat-label">Hours saved per week</span>
                            </div>
                            <div class="testimonial-stat">
                                <span class="stat-value">$M+</span>
                                <span class="stat-label">Annual savings</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="video-placeholder">
                        <div style="position:relative;width:100%;overflow:hidden;padding-top:57.25%"><iframe style="position:absolute;top:0;left:0;bottom:0;right:0;width:100%;height:100%;border:none" allow="autoplay; fullscreen" webkitallowfullscreen mozallowfullscreen allowfullscreen src="https://videos.dyntube.com/iframes/fJJ44XJ4JEKucW2EM03SA" title="AAMC Transforms Procurement with Zycus' Merlin AI-Driven Platform"></iframe></div>
                        <div class="video-duration">5:12</div>
                    </div>
                    <div class="testimonial-content">
                        <div class="testimonial-logo">AAMC</div>
                        <h3>AAMC Modernizes Procurement with a Unified, AI-Powered Platform</h3>
                        <p>Abbie Eastman, Director of Contracts & Vendor Relations at AAMC, shares how her team moved away from disconnected systems to gain visibility across contract and supplier management, reduce manual work through automation, and unlock strategic time.</p>
                        <div class="testimonial-highlights">
                            <div class="highlight-item">✓ Unified contract & supplier management</div>
                            <div class="highlight-item">✓ Streamlined sourcing & risk workflows</div>
                            <div class="highlight-item">✓ Significant cost savings through risk mitigation</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ERP Compatibility Section -->
    <section class="erp-section">
        <div class="container">
            <div class="erp-header">
                <h2>Works with your ERP</h2>
                <p>Real integrations, not custom development projects.</p>
            </div>
            <div class="erp-grid">
                <div class="erp-item">
                    <div class="erp-logo">NetSuite</div>
                </div>
                <div class="erp-item">
                    <div class="erp-logo">SAP</div>
                </div>
                <div class="erp-item">
                    <div class="erp-logo">Oracle</div>
                </div>
                <div class="erp-item">
                    <div class="erp-logo">Epicor</div>
                </div>
                <div class="erp-item">
                    <div class="erp-logo">Sage</div>
                </div>
                <div class="erp-item">
                    <div class="erp-logo">Dynamics 365</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Industries Section -->
    <section class="industries-section" id="industries">
        <div class="container">
            <div class="industries-header">
                <div class="section-label">Industries</div>
                <h2>Built for teams like yours</h2>
                <p>Industry-specific workflows. Not generic templates.</p>
            </div>
            <div class="industries-grid">
                <a href="#" class="industry-card" target="_blank" rel="noopener noreferrer">
                    <div class="industry-icon">🏥</div>
                    <h3>Healthcare</h3>
                    <p>$100M-$750M systems</p>
                </a>
                <a href="#" class="industry-card" target="_blank" rel="noopener noreferrer">
                    <div class="industry-icon">🏠</div>
                    <h3>Senior Living</h3>
                    <p>50-500 communities</p>
                </a>
                <a href="#" class="industry-card" target="_blank" rel="noopener noreferrer">
                    <div class="industry-icon">🧬</div>
                    <h3>Pharma & Biotech</h3>
                    <p>Pre-commercial to mid-cap</p>
                </a>
                <a href="#" class="industry-card" target="_blank" rel="noopener noreferrer">
                    <div class="industry-icon">🏭</div>
                    <h3>Manufacturing</h3>
                    <p>$150M-$800M manufacturers</p>
                </a>
                <a href="#" class="industry-card" target="_blank" rel="noopener noreferrer">
                    <div class="industry-icon">🏦</div>
                    <h3>Financial Services</h3>
                    <p>Regional banks & insurers</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Differentiators Section -->
    <section class="diff-section">
        <div class="container">
            <div class="diff-header">
                <h2>Enterprise DNA. Mid-market fit.</h2>
                <p>20 years of enterprise procurement experience — packaged for teams your size.</p>
            </div>
            <div class="diff-grid">
                <div class="diff-card">
                    <div class="diff-icon">⚡</div>
                    <h3>Live in 6-8 weeks</h3>
                    <p>Pre-configured templates. Our team handles setup. No 18-month projects.</p>
                </div>
                <div class="diff-card">
                    <div class="diff-icon">🔗</div>
                    <h3>Works with your ERP</h3>
                    <p>NetSuite, SAP, Oracle, Epicor — your data flows in real time.</p>
                </div>
                <div class="diff-card">
                    <div class="diff-icon">👥</div>
                    <h3>Built for small teams</h3>
                    <p>1-5 person procurement teams. No training army required. Works on day one.</p>
                </div>
            </div>
        </div>
    </section>
 <!-- Room to Grow Section -->
    <section class="grow-section">
        <div class="container">
            <div class="grow-header">
                <div class="section-label">Room to Grow</div>
                <h2>More when you're ready</h2>
                <p>Start with what you need today. These capabilities are built into the platform — unlock them when they make sense for your team.</p>
            </div>
            <div class="grow-grid">
                <div class="grow-card">
                    <div class="grow-icon">📋</div>
                    <div class="grow-content">
                        <h3>Intake Management</h3>
                        <p>One front door for every request. Smart routing. SLA tracking. Works in Teams & Slack. No more email chaos.</p>
                        <a href="https://www.zycus.com/solution/merlin-intake" class="grow-tier" target="_blank" rel="noopener noreferrer">Learn More →</a>
                    </div>
                </div>
                <div class="grow-card purple">
                    <div class="grow-icon">🤖</div>
                    <div class="grow-content">
                        <h3>AI & Autonomous Agents</h3>
                        <p>Negotiations that run while you sleep. AI-powered insights. Autonomous workflows that handle the routine so you can focus on strategy.</p>
                        <a href="https://www.zycus.com/solution/autonomous-negotiation-agents" class="grow-tier" target="_blank" rel="noopener noreferrer">Learn More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Assessment CTA Section -->
    <section class="assessment-section">
        <div class="container">
            <h2>Not sure where to start?</h2>
            <p>Take our 2-minute assessment and get a custom recommendation for your team.</p>
            <div class="assessment-buttons">
                <a href="https://www.zycus.com/resources/tool/procurement-maturity-self-assessment" class="btn btn-primary1" target="_blank" rel="noopener noreferrer">Take the Assessment</a>
                <a href="/contact-us" class="btn btn-outline1" target="_blank" rel="noopener noreferrer">Talk to Sales</a>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" target="_blank" rel="noopener noreferrer">
              <img src="https://staging.zycus.com/wp-content/uploads/2025/11/ZYCUS-logo-white.png " alt="description_of_image" style="width:120px;height:auto;"></a>
                    <p>Enterprise-grade procurement for mid-market teams. Live in weeks, not months.</p>
                </div>
                <div class="footer-col">
                    <h4>Solutions</h4>
                     <a href="https://staging.zycus.com/solution/procure-to-pay-software" target="_blank" rel="noopener noreferrer">Procure to Pay</a>
                     <a href="https://staging.zycus.com/solution/source-to-pay" target="_blank" rel="noopener noreferrer">Source to Pay</a>
                     <a href="https://staging.zycus.com/solution/strategic-sourcing-suite" target="_blank" rel="noopener noreferrer">Source to Contract</a>
                    <a href="https://staging.zycus.com/solution/source-to-pay/genai-power-procurement-apps" target="_blank" rel="noopener noreferrer"> Merli AI</a>
                    <a href="https://staging.zycus.com/solution/autonomous-negotiation-agents" target="_blank" rel="noopener noreferrer"> Merli ANA</a>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <a href="/resources/tool/procurement-quick-wins-roi-calculator" target="_blank" rel="noopener noreferrer">ROI Calculator</a>
                    <a href="/resources/tool/procurement-maturity-self-assessment" target="_blank" rel="noopener noreferrer">Maturity Assessment</a>
                    <a href="/blog" target="_blank" rel="noopener noreferrer">Blog</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© 2026 Zycus. All rights reserved.</span>
                <div><a href="https://staging.zycus.com/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy Policy </a> | <a href="https://staging.zycus.com/terms-of-use" target="_blank" rel="noopener noreferrer">Terms of use</a></div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.style.boxShadow = '0 2px 20px rgba(0,0,0,0.3)';
            } else {
                nav.style.boxShadow = 'none';
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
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
