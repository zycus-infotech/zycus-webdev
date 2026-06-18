<?php
/*
Template Name: NetSuit procurement
Description: Custom page template for displaying the NetSuit procurement Solutions
*/
get_header();
?>

<style>
/* ========================================
   Zycus Landing Page - Complete Styles
   Font: Helvetica System Stack
   ======================================== */

/* Reset & Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    /* Zycus Brand Colors */
    --primary-blue: #1e40af;
    --primary-blue-dark: #1e3a8a;
    --accent-blue: #3b82f6;
    --light-blue: #60a5fa;
    --pale-blue: #dbeafe;
    
    /* Monochrome Scale */
    --black: #000000;
    --gray-900: #111827;
    --gray-800: #1f2937;
    --gray-700: #374151;
    --gray-600: #4b5563;
    --gray-500: #6b7280;
    --gray-400: #9ca3af;
    --gray-300: #d1d5db;
    --gray-200: #e5e7eb;
    --gray-100: #f3f4f6;
    --gray-50: #f9fafb;
    --white: #ffffff;
    
    /* Typography - Helvetica System Stack */
    --font-primary: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    
    /* Spacing */
    --section-padding: 140px;
    --container-max-width: 1400px;
    
    /* Transitions */
    --transition-fast: 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: var(--font-primary);
    color: var(--gray-900);
    line-height: 1.6;
    background: var(--white);
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    font-weight: 400;
}

h1, h2, h3, h4, h5, h6 {
    font-family: var(--font-primary);
    font-weight: 700;
    line-height: 1.1;
    color: var(--black);
    letter-spacing: -0.02em;
}

a {
    text-decoration: none;
    color: inherit;
    transition: var(--transition-base);
}

img {
    max-width: 100%;
    height: auto;
    display: block;
}

ul {
    list-style: none;
}

/* Container */
.container {
    max-width: var(--container-max-width);
    margin: 0 auto;
    padding: 0 40px;
}

/* Gradient Text */
.gradient-text {
    background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Buttons - Minimalist & Bold */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 36px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 15px;
    letter-spacing: 0.02em;
    transition: all var(--transition-base);
    cursor: pointer;
    border: none;
    text-transform: uppercase;
    position: relative;
    overflow: hidden;
}

.btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.1);
    transition: left var(--transition-base);
}

.btn:hover::after {
    left: 0;
}

.btn span, .btn i {
    position: relative;
    z-index: 1;
}
ol, ul {
    margin: 0 0 1.5em 0em;
}
.btn-primary {
    background: var(--primary-blue);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--primary-blue-dark);
    color: var(--white);
}

.btn-outline {
    background: transparent;
    color: var(--primary-blue);
    border: 2px solid var(--primary-blue);
}

.btn-outline:hover {
    background: var(--primary-blue);
    color: var(--white);
}

.btn-white {
    background: var(--white);
    color: var(--primary-blue);
}

.btn-white:hover {
    background: var(--gray-100);
}

.btn-block {
    width: 100%;
    justify-content: center;
}

/* Navigation - Minimal */
.nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background: var(--white);
    border-bottom: 1px solid var(--gray-200);
    transition: all var(--transition-base);
}

.nav.scrolled {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.nav-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 0;
}

.nav-logo {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.logo-text {
    color: var(--primary-blue);
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 48px;
}

.nav-links a {
    font-weight: 500;
    font-size: 14px;
    color: var(--gray-700);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    position: relative;
}

.nav-links a::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary-blue);
    transition: width var(--transition-base);
}

.nav-links a:hover {
    color: var(--primary-blue);
}

.nav-links a:hover::after {
    width: 100%;
}

.nav-cta {
    padding: 12px 24px;
    background: var(--primary-blue);
    color: var(--white) !important;
    border-radius: 5px;
}

.nav-cta:hover {
    background: var(--primary-blue-dark);
}

.nav-cta::after {
    display: none;
}

.mobile-toggle {
    display: none;
    flex-direction: column;
    gap: 6px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px;
}

.mobile-toggle span {
    width: 28px;
    height: 2px;
    background: var(--black);
    transition: var(--transition-base);
}

/* Hero Section - Bold & Asymmetric */
.hero {
    position: relative;
    min-height: 100vh;
    padding: 150px 0 60px;
    overflow: hidden;
    background: var(--white);
    display: flex;
    align-items: center;
}

.hero-background {
    position: absolute;
    top: 0;
    right: 0;
    width: 50%;
    height: 100%;
    background: linear-gradient(135deg, var(--pale-blue) 0%, var(--white) 100%);
    z-index: 0;
}

.gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.2;
}

.orb-1 {
    width: 600px;
    height: 600px;
    background: var(--accent-blue);
    top: -20%;
    right: -15%;
}

.orb-2 {
    width: 400px;
    height: 400px;
    background: var(--primary-blue);
    bottom: -10%;
    right: 10%;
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
    padding: 6px 16px;
    background: var(--black);
    color: var(--white);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 24px;
    border-radius: 5px;
}

.hero-badge i {
    color: var(--accent-blue);
}

.hero-title {
    font-size: 56px;
    font-weight: 700;
    line-height: 1.1;
    padding-bottom: 20px;
    color: var(--black);
}

.hero-subtitle {
    font-size: 20px;
    color: var(--gray-600);
    padding-bottom: 32px;
    line-height: 1.5;
    font-weight: 400;
}

.hero-benefits {
    display: grid;
    gap: 16px;
    padding-bottom: 32px;
}

.hero-benefits li {
    display: grid;
    grid-template-columns: 48px 1fr;
    gap: 16px;
    align-items: center;
}

.benefit-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-blue);
    color: var(--white);
    font-size: 20px;
    border-radius: 5px;
}

.benefit-text {
    font-size: 16px;
    color: var(--gray-700);
    font-weight: 400;
}

.benefit-text strong {
    color: var(--black);
    font-weight: 700;
}

/* Hero Form - Clean */
.hero-form {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-card {
    position: relative;
    z-index: 1;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border: 2px solid var(--black);
    padding: 32px;
    max-width: 430px;
    width: 100%;
    box-shadow: 8px 8px 0 rgba(30, 64, 175, 0.15);
    border-radius: 5px;
}

.form-card h3 {
    font-size: 28px;
    font-weight: 700;
    padding-bottom: 8px;
    color: var(--black);
}

.form-subtitle {
    font-size: 14px;
    color: var(--gray-600);
    padding-bottom: 24px;
}

/* Gravity Forms Styling */
.form-card .gform_wrapper {
    margin: 0 !important;
}

.form-card .gform_body {
    padding-bottom: 30px !important;
}

.form-card .gfield {
    padding-bottom: 20px !important;
    padding: 0 !important;
}

.form-card .gfield_label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--primary-blue);
    padding-bottom: 12px !important;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.form-card .gfield_required {
    color: #ef4444;
    margin-left: 2px;
}

.form-card .ginput_container input[type="text"],
.form-card .ginput_container input[type="email"],
.form-card .ginput_container input[type="tel"] {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--gray-300);
    background: var(--white);
    font-size: 15px;
    font-family: var(--font-primary);
    transition: border-color var(--transition-base);
    border-radius: 5px;
}

.form-card .ginput_container input:focus {
    outline: none;
    border-color: var(--primary-blue);
}

.form-card .gform_footer {
    margin: 0 !important;
    padding: 0 !important;
}

.form-card .gform_button {
    width: 100%;
    background: var(--primary-blue);
    color: var(--white);
    padding: 18px 36px;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--transition-base);
    text-transform: uppercase;
    letter-spacing: 0.02em;
}

.form-card .gform_button:hover {
    background: var(--primary-blue-dark);
    color: var(--white);
}

/* Gravity Forms Confirmation Message */
.form-card .gform_confirmation_message {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 2px solid #6ee7b7;
    border-radius: 5px;
    padding: 30px;
    text-align: center;
    color: #065f46;
    font-size: 16px;
    line-height: 1.6;
}

.form-card .gform_confirmation_message h3 {
    color: #065f46 !important;
    font-size: 24px;
    padding-bottom: 10px;
}

.form-cta-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
    color: var(--primary-blue);
    font-weight: 700;
    font-size: 15px;
    text-decoration: none;
    transition: all var(--transition-base);
}

.form-cta-link:hover {
    color: var(--primary-blue-dark);
    gap: 14px;
}

/* Hero Download Link */
.hero-download-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 32px;
    color: var(--primary-blue);
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    padding-bottom: 4px;
    transition: all var(--transition-base);
}

.hero-download-link:hover {
    border-bottom-color: var(--primary-blue);
    gap: 14px;
}

/* Section Styles */
.section {
    padding: var(--section-padding) 0;
    position: relative;
}

.section-header {
    max-width: 900px;
    margin: 0 auto 100px;
}

.section-title {
    font-size: 45px;
    font-weight: 700;
    padding-bottom: 24px;
    color: var(--black);
    text-align: center;
}

.section-subtitle {
    font-size: 20px;
    color: var(--gray-600);
    line-height: 1.6;
    text-align: center;
}

/* Problems Section */
.problems {
    background: var(--gray-50);
}

.problems-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1px;
    background: var(--gray-900);
    border: 1px solid var(--gray-900);
}

.problem-card {
    background: var(--white);
    padding: 48px;
    transition: all var(--transition-base);
    position: relative;
}

.problem-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 0;
    background: var(--primary-blue);
    transition: height var(--transition-base);
}

.problem-card:hover {
    background: var(--gray-50);
}

.problem-card:hover::before {
    height: 100%;
}

.problem-icon {
    font-size: 48px;
    padding-bottom: 32px;
    line-height: 1;
}

.problem-card h3 {
    font-size: 24px;
    padding-bottom: 16px;
    color: var(--black);
    font-weight: 700;
}

.problem-card p {
    font-size: 16px;
    color: var(--gray-600);
    line-height: 1.6;
}

/* Timeline Section */
.timeline {
    background: var(--white);
}

.timeline-wrapper {
    max-width: 1200px;
    margin: 0 auto;
}

.timeline-phases {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 60px;
    position: relative;
}

.timeline-phases::before {
    content: '';
    position: absolute;
    top: 30px;
    left: 8%;
    right: 8%;
    height: 2px;
    background: var(--gray-900);
}

.timeline-phase {
    position: relative;
}

.phase-marker {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 32px;
    background: var(--white);
    border: 3px solid var(--gray-900);
    border-radius: 5px;
    position: relative;
    z-index: 1;
}

.phase-number {
    font-size: 20px;
    font-weight: 700;
    color: var(--black);
}

.phase-content {
    text-align: center;
}

.phase-icon {
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-blue);
    color: var(--white);
    font-size: 28px;
    margin: 0 auto 24px;
    border-radius: 5px;
}

.phase-content h4 {
    font-size: 24px;
    padding-bottom: 12px;
    color: var(--black);
    font-weight: 700;
}

.phase-subtitle {
    font-size: 12px;
    color: var(--primary-blue);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    padding-bottom: 24px;
}

.phase-content ul {
    text-align: left;
    padding-bottom: 24px;
}

.phase-content ul li {
    font-size: 15px;
    color: var(--gray-600);
    padding-bottom: 12px;
    padding-left: 18px;
    position: relative;
}

.phase-content ul li::before {
    content: '—';
    position: absolute;
    left: 0;
    color: var(--primary-blue);
    font-weight: 700;
}

.phase-badge {
    display: inline-block;
    padding: 9px 20px;
    background: var(--black);
    color: var(--white);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-radius: 5px;
}

/* Journey Section */
.journey {
    background: var(--gray-50);
}

.journey-steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2px;
    margin-bottom: 100px;
    background: var(--gray-900);
    border: 2px solid var(--gray-900);
}

.journey-step {
    background: var(--white);
    padding: 40px 32px;
    text-align: center;
    transition: all var(--transition-base);
}

.journey-step:hover {
    background: var(--primary-blue);
    color: var(--white);
}

.step-number {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--black);
    color: var(--white);
    font-weight: 700;
    font-size: 24px;
    margin: 0 auto 20px;
    border-radius: 5px;
}

.journey-step h4 {
    font-size: 22px;
    padding-bottom: 12px;
    font-weight: 700;
}

.journey-step p {
    font-size: 15px;
    line-height: 1.5;
    color: var(--gray-600);
}

.journey-step:hover h4,
.journey-step:hover p {
    color: var(--white);
}

/* Resources Grid */
.resources-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 60px;
}

.resource-category {
    background: var(--white);
    padding: 48px;
    border: 2px solid var(--gray-900);
    border-radius: 5px;
}

.category-header {
    display: flex;
    align-items: center;
    gap: 20px;
    padding-bottom: 40px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--gray-200);
}

.category-icon {
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-blue);
    color: var(--white);
    font-size: 28px;
    flex-shrink: 0;
    border-radius: 5px;
}

.category-header h3 {
    font-size: 24px;
    color: var(--black);
    font-weight: 700;
}

.resource-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
    background: var(--gray-200);
}

.resource-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 24px;
    background: var(--white);
    transition: all var(--transition-base);
    position: relative;
}

.resource-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 0;
    background: var(--primary-blue);
    transition: width var(--transition-base);
}

.resource-item:hover {
    padding-left: 32px;
}

.resource-item:hover::before {
    width: 4px;
}

.resource-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--black);
    color: var(--white);
    font-size: 20px;
    flex-shrink: 0;
    border-radius: 5px;
}

.resource-content {
    flex: 1;
}

.resource-content h5 {
    font-size: 16px;
    font-weight: 700;
    padding-bottom: 4px;
    color: var(--black);
}

.resource-content p {
    font-size: 14px;
    color: var(--gray-600);
    line-height: 1.5;
}

.resource-arrow {
    color: var(--gray-400);
    font-size: 18px;
    transition: all var(--transition-base);
}

.resource-item:hover .resource-arrow {
    color: var(--primary-blue);
    transform: translateX(6px);
}

/* Results Section */
.results {
    background: var(--white);
}

.results-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 60px;
}

.result-card {
    background: var(--gray-50);
    padding: 56px;
    border: 2px solid var(--gray-900);
    border-radius: 5px;
    transition: all var(--transition-base);
    position: relative;
}

.result-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 0;
    background: var(--primary-blue);
    transition: height var(--transition-base);
    border-radius: 5px 5px 0 0;
}

.result-card:hover::before {
    height: 8px;
}

.result-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding-bottom: 40px;
    margin-bottom: 32px;
    border-bottom: 2px solid var(--gray-900);
}

.result-header h3 {
    font-size: 28px;
    color: var(--black);
    font-weight: 700;
    flex: 1;
}

.result-revenue {
    padding: 8px 20px;
    background: var(--black);
    color: var(--white);
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
    border-radius: 5px;
}

.result-challenge,
.result-solution {
    padding: 32px;
    margin-bottom: 32px;
    border-left: 4px solid;
    border-radius: 5px;
}

.result-challenge {
    background: var(--white);
    border-color: var(--gray-900);
}

.result-solution {
    background: var(--white);
    border-color: var(--primary-blue);
}

.challenge-badge,
.solution-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 16px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}

.challenge-badge {
    color: var(--gray-900);
}

.solution-badge {
    color: var(--primary-blue);
}

.result-challenge p,
.result-solution p {
    font-size: 16px;
    color: var(--gray-700);
    line-height: 1.6;
}

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2px;
    background: var(--gray-900);
    border: 2px solid var(--gray-900);
    border-radius: 5px;
    overflow: hidden;
}

.metric {
    background: var(--white);
    padding: 28px;
    text-align: center;
    transition: all var(--transition-base);
}

.metric:hover {
    background: var(--primary-blue);
}

.metric-value {
    font-size: 40px;
    font-weight: 700;
    color: var(--black);
    padding-bottom: 8px;
    line-height: 1;
}

.metric:hover .metric-value {
    color: var(--white);
}

.metric-label {
    font-size: 13px;
    color: var(--gray-600);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.metric:hover .metric-label {
    color: var(--white);
}

/* Contact Section */
.contact-section {
    background: var(--gray-50);
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
}

.contact-content h2 {
    font-size: 45px;
    font-weight: 700;
    padding-bottom: 32px;
    color: var(--black);
    line-height: 1.1;
}

.contact-description {
    font-size: 20px;
    color: var(--gray-600);
    padding-bottom: 48px;
    line-height: 1.6;
}

.contact-benefits {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.contact-benefit {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

.contact-benefit i {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-blue);
    color: var(--white);
    font-size: 24px;
    flex-shrink: 0;
    border-radius: 5px;
}

.contact-benefit strong {
    display: block;
    font-size: 18px;
    font-weight: 700;
    padding-bottom: 4px;
    color: var(--black);
}

.contact-benefit p {
    font-size: 15px;
    color: var(--gray-600);
}

/* Contact Form Wrapper */
.contact-form-wrapper {
    background: var(--white);
    padding: 56px;
    border: 2px solid var(--gray-900);
    border-radius: 5px;
}

/* Gravity Forms in Contact Section */
.contact-form-wrapper .gform_wrapper {
    margin: 0 !important;
}

.contact-form-wrapper .gform_body {
    margin-bottom: 0 !important;
}

.contact-form-wrapper .gfield {
    padding-bottom: 32px !important;
    padding: 0 !important;
}

.contact-form-wrapper .gfield_label {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: var(--black) !important;
    text-transform: uppercase !important;
    letter-spacing: 0.1em !important;
    padding-bottom: 12px !important;
}

.contact-form-wrapper .gfield_required {
    color: #ef4444;
}

.contact-form-wrapper .ginput_container input[type="text"],
.contact-form-wrapper .ginput_container input[type="email"],
.contact-form-wrapper .ginput_container input[type="tel"],
.contact-form-wrapper .ginput_container textarea {
    width: 100%;
    padding: 16px;
    border: 2px solid var(--gray-200);
    font-size: 16px;
    font-family: var(--font-primary);
    color: var(--gray-900);
    transition: all var(--transition-base);
    background: var(--white);
    border-radius: 5px;
}

.contact-form-wrapper .ginput_container input:focus,
.contact-form-wrapper .ginput_container textarea:focus {
    outline: none;
    border-color: var(--primary-blue);
}

.contact-form-wrapper .ginput_container textarea {
    resize: vertical;
    min-height: 120px;
}

.contact-form-wrapper .gform_footer {
    margin: 0 !important;
    padding: 0 !important;
}

.contact-form-wrapper .gform_button {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 18px 36px;
    border-radius: 5px;
    background: var(--primary-blue);
    color: var(--white);
    font-weight: 600;
    font-size: 15px;
    letter-spacing: 0.02em;
    transition: all var(--transition-base);
    cursor: pointer;
    border: none;
    text-transform: uppercase;
}

.contact-form-wrapper .gform_button:hover {
    background: var(--primary-blue-dark);
    color: var(--white);
}

/* Confirmation for Contact Form */
.contact-form-wrapper .gform_confirmation_message {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 2px solid #6ee7b7;
    border-radius: 5px;
    padding: 40px;
    text-align: center;
    color: #065f46;
    font-size: 16px;
    line-height: 1.6;
}

.contact-form-wrapper .gform_confirmation_message h3 {
    color: #065f46 !important;
    font-size: 28px;
    padding-bottom: 12px;
}

/* Footer */
.footer {
    background: var(--black);
    color: var(--gray-400);
    padding: 100px 0 40px;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 60px;
    margin-bottom: 80px;
}

.footer-column h4 {
    font-size: 14px;
    font-weight: 700;
    color: var(--white);
    padding-bottom: 24px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}

.footer-column ul {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.footer-column a {
    font-size: 15px;
    color: var(--gray-400);
    transition: color var(--transition-fast);
}

.footer-column a:hover {
    color: var(--white);
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 40px;
    border-top: 1px solid var(--gray-800);
}

.footer-bottom p {
    font-size: 14px;
    color: var(--gray-500);
}

.footer-links {
    display: flex;
    gap: 32px;
}

.footer-links a {
    font-size: 14px;
    color: var(--gray-500);
    transition: color var(--transition-fast);
}

.footer-links a:hover {
    color: var(--white);
}

/* Responsive Design */
@media (max-width: 1024px) {
    :root {
        --section-padding: 100px;
    }
    
    .container {
        padding: 0 32px;
    }
    
    .hero-title {
        font-size: 48px;
    }
    
    .section-title {
        font-size: 44px;
    }
    
    .problems-grid,
    .timeline-phases,
    .resources-grid,
    .results-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .contact-grid {
        gap: 60px;
    }
}

@media (max-width: 768px) {
    :root {
        --section-padding: 80px;
    }
    
    .container {
        padding: 0 24px;
    }
    
    .nav-links {
        position: fixed;
        top: 70px;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 24px;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transform: translateY(-100%);
        opacity: 0;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    
    .nav-links.active {
        display: flex;
        transform: translateY(0);
        opacity: 1;
        pointer-events: all;
    }
    
    body.menu-open {
        overflow: hidden;
    }
    
    .mobile-toggle {
        display: flex;
    }
    
    .hero {
        padding: 120px 0 80px;
    }
    
    .hero-grid {
        grid-template-columns: 1fr;
        gap: 60px;
    }
    
    .hero-title {
        font-size: 36px;
    }
    
    .hero-subtitle {
        font-size: 18px;
    }
    
    .section-title {
        font-size: 32px;
    }
    
    .section-subtitle {
        font-size: 16px;
    }
    
    .problems-grid,
    .timeline-phases,
    .journey-steps,
    .resources-grid,
    .results-grid,
    .footer-grid,
    .contact-grid {
        grid-template-columns: 1fr;
    }
    
    .timeline-phases::before {
        display: none;
    }
    
    .footer-bottom {
        flex-direction: column;
        gap: 24px;
        text-align: center;
    }
    
    .contact-form-wrapper {
        padding: 40px;
    }
    
    .contact-content h2 {
        font-size: 36px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 20px;
    }
    
    .hero-title {
        font-size: 28px;
    }
    
    .section-title {
        font-size: 28px;
    }
    
    .btn {
        padding: 16px 28px;
        font-size: 14px;
    }
    
    .result-card,
    .contact-form-wrapper {
        padding: 32px;
    }
}
</style>

<!-- Navigation -->
<!--<nav class="nav" id="nav">-->
<!--    <div class="container">-->
<!--        <div class="nav-content">-->
<!--            <div class="nav-logo">-->
<!--                <span class="logo-text">ZYCUS</span>-->
<!--            </div>-->
<!--            <div class="nav-links">-->
<!--                <a href="#problems">Challenges</a>-->
<!--                <a href="#timeline">Integration</a>-->
<!--                <a href="#journey">Resources</a>-->
<!--                <a href="#results">Results</a>-->
<!--                <a href="#contact" class="nav-cta">Get Started</a>-->
<!--            </div>-->
<!--            <button class="mobile-toggle" id="mobileToggle">-->
<!--                <span></span>-->
<!--                <span></span>-->
<!--                <span></span>-->
<!--            </button>-->
<!--        </div>-->
<!--    </div>-->
<!--</nav>-->

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero-background">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
    </div>
    
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-bolt"></i>
                    <span>Recognized Leader by Gartner & Forrester</span>
                </div>
                
                <h1 class="hero-title">
                    NetSuite Wasn't Built for <span class="gradient-text">Procurement.</span></br> We Are.
                </h1>
                
                <p class="hero-subtitle">
                   NetSuite is powerful, but procurement needs specialized AI.</br> Zycus integrates seamlessly - eliminating data silos and delivering an experience your team will actually want to use.
                </p>
                
                <ul class="hero-benefits">
                    <li>
                        <div class="benefit-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="benefit-text">
                            <strong>2-4 Week</strong> NetSuite Integration
                        </div>
                    </li>
                    <li>
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="benefit-text">
                            <strong>5-15%</strong> Average Cost Savings
                        </div>
                    </li>
                    <li>
                        <div class="benefit-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <div class="benefit-text">
                            <strong>Modular</strong> Deployment - Start Where It Hurts
                        </div>
                    </li>
                </ul>
                
                <a href="https://www.zycus.com/knowledge-hub/ebooks/netsuite-integration" class="hero-download-link" target="_blank">
                    <i class="fas fa-download"></i>
                    <span>Download NetSuite Integration Guide</span>
                </a>
            </div>

            <div class="hero-form" id="heroFormCard">
                <div class="form-card">
                    <h3>See It in Action</h3>
                    <p class="form-subtitle">See how Zycus integrates with your NetSuite</p>
                    
                    <?php echo do_shortcode('[gravityform id="305" title="false" description="false" ajax="true"]'); ?>
                    
                   </div>
            </div>
        </div>
    </div>
</section>

<!-- Problem Section -->
<section class="section problems" id="problems">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Why NetSuite Alone Isn't Enough</h2>
            <p class="section-subtitle">NetSuite is powerful for ERP, but lacks critical procurement capabilities that leave money on the table.</p>
        </div>
        
        <div class="problems-grid">
            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <h3>No Strategic Sourcing</h3>
                <p>NetSuite lacks RFx management, e-auctions, and supplier comparison—leaving 5-15% savings on the table annually.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
                <h3>Manual Contract Management</h3>
                <p>Contracts in email/SharePoint create compliance risk, missed renewals, and zero spend visibility.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-unlock"></i>
                </div>
                <h3>Maverick Spend</h3>
                <p>Without guided buying or intake controls, 30-40% of purchases bypass procurement entirely.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Manual 3-Way Matching</h3>
                <p>NetSuite's basic PO-to-bill matching requires manual intervention, slowing AP by 50%+.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>Limited Spend Analytics</h3>
                <p>NetSuite reports transactions, not procurement intelligence. No supplier performance or savings tracking.</p>
            </div>

            <div class="problem-card">
                <div class="problem-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>Zero AI/Automation</h3>
                <p>No AI-powered contract analysis, supplier recommendations, or automated PO routing.</p>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="section timeline" id="timeline">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Your 5-Week NetSuite Integration Timeline</h2>
            <p class="section-subtitle">Fast deployment without disrupting your operations. Here's exactly what happens each week.</p>
        </div>
        
        <div class="timeline-wrapper">
            <div class="timeline-phases">
                <div class="timeline-phase">
                    <div class="phase-marker">
                        <span class="phase-number">1</span>
                    </div>
                    <div class="phase-content">
                        <div class="phase-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Week 1</h4>
                        <p class="phase-subtitle">Discovery Complete</p>
                        <ul>
                            <li>Review NetSuite configuration</li>
                            <li>Define data flows</li>
                            <li>Map fields (vendors, POs, invoices)</li>
                            <li>Identify integration points</li>
                        </ul>
                        <div class="phase-badge">✓ Discovery Complete</div>
                    </div>
                </div>

                <div class="timeline-phase">
                    <div class="phase-marker">
                        <span class="phase-number">2-3</span>
                    </div>
                    <div class="phase-content">
                        <div class="phase-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h4>Weeks 2-3</h4>
                        <p class="phase-subtitle">Integration Built</p>
                        <ul>
                            <li>Build integration connectors</li>
                            <li>Configure workflows</li>
                            <li>Test bi-directional sync</li>
                            <li>Sandbox environment testing</li>
                        </ul>
                        <div class="phase-badge">✓ Integration Built</div>
                    </div>
                </div>

                <div class="timeline-phase">
                    <div class="phase-marker">
                        <span class="phase-number">4</span>
                    </div>
                    <div class="phase-content">
                        <div class="phase-icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <h4>Week 4</h4>
                        <p class="phase-subtitle">UAT Passed</p>
                        <ul>
                            <li>User acceptance testing</li>
                            <li>Team training sessions</li>
                            <li>Process validation</li>
                            <li>Real data testing</li>
                        </ul>
                        <div class="phase-badge">✓ UAT Passed</div>
                    </div>
                </div>

                <div class="timeline-phase">
                    <div class="phase-marker">
                        <span class="phase-number">5</span>
                    </div>
                    <div class="phase-content">
                        <div class="phase-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h4>Week 5</h4>
                        <p class="phase-subtitle">Live in Production</p>
                        <ul>
                            <li>Production cutover</li>
                            <li>Go-live support</li>
                            <li>Performance monitoring</li>
                            <li>Optimization adjustments</li>
                        </ul>
                        <div class="phase-badge">✓ Live in Production</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Journey Section -->
<section class="section journey" id="journey">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Your NetSuite Procurement Transformation Journey</h2>
            <p class="section-subtitle">We've mapped out a complete path to help you transform procurement. From understanding the gaps to going live, access the right resources at every step.</p>
        </div>

        <div class="journey-steps">
            <div class="journey-step">
                <div class="step-number">1</div>
                <h4>Discover</h4>
                <p>Understand NetSuite's procurement limitations and assess your readiness</p>
            </div>
            <div class="journey-step">
                <div class="step-number">2</div>
                <h4>Evaluate</h4>
                <p>Calculate ROI, build business case, and get stakeholder buy-in</p>
            </div>
            <div class="journey-step">
                <div class="step-number">3</div>
                <h4>Plan</h4>
                <p>Prepare for integration, map processes, and define success metrics</p>
            </div>
            <div class="journey-step">
                <div class="step-number">4</div>
                <h4>Transform</h4>
                <p>Integrate with NetSuite and start capturing value in weeks</p>
            </div>
        </div>

        <div class="resources-grid">
            <!-- Discover Resources -->
            <div class="resource-category">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h3>Step 1: Discover Resources</h3>
                </div>
                
                <div class="resource-list">
                    <a href="https://www.zycus.com/knowledge-hub/ebooks/netsuite-procurement-gap" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="resource-content">
                            <h5>The NetSuite Procurement Gap eBook</h5>
                            <p>25-page guide on why NetSuite alone isn't enough for procurement</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/knowledge-hub/ebooks/netsuite-procurement-partner" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-list-check"></i>
                        </div>
                        <div class="resource-content">
                            <h5>5 Signs Your NetSuite Needs a Partner</h5>
                            <p>Self-assessment guide for growing companies</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/resources/tool/procurement-maturity-scorecard" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="resource-content">
                            <h5>Procurement Maturity Scorecard</h5>
                            <p>5-minute assessment to identify gaps and get improvement roadmap</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Evaluate Resources -->
            <div class="resource-category">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3>Step 2: Evaluate Resources</h3>
                </div>
                
                <div class="resource-list">
                    <a href="https://www.zycus.com/resources/tool/procurement-quick-wins-roi-calculator" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="resource-content">
                            <h5>Procurement ROI Calculator</h5>
                            <p>Calculate 5-year TCO and potential savings vs. enterprise platforms</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/knowledge-hub/ebooks/netsuite-cfo-procurement-roi" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="resource-content">
                            <h5>CFO's Procurement ROI Playbook</h5>
                            <p>Financial framework, KPIs, and business case templates</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <!--<a href="#" class="resource-item">-->
                    <!--    <div class="resource-icon">-->
                    <!--        <i class="fas fa-scale-balanced"></i>-->
                    <!--    </div>-->
                    <!--    <div class="resource-content">-->
                    <!--        <h5>Vendor Comparison Guide</h5>-->
                    <!--        <p>Evaluate Zycus vs. enterprise platforms for NetSuite integration</p>-->
                    <!--    </div>-->
                    <!--    <div class="resource-arrow">-->
                    <!--        <i class="fas fa-arrow-right"></i>-->
                    <!--    </div>-->
                    <!--</a>-->
                </div>
            </div>

            <!-- Plan Resources -->
            <div class="resource-category">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-map"></i>
                    </div>
                    <h3>Step 3: Plan Resources</h3>
                </div>
                
                <div class="resource-list">
                    <a href="https://www.zycus.com/knowledge-hub/ebooks/netsuite-integration" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <div class="resource-content">
                            <h5>NetSuite + Zycus Integration Guide</h5>
                            <p>Complete technical overview: timeline, architecture, data flows</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/wp-content/uploads/2026/01/NetSuite_Integration_Checklist.xlsx" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="resource-content">
                            <h5>NetSuite Integration Checklist</h5>
                            <p>Prepare your team and NetSuite environment for integration</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/knowledge-hub/ebooks/stakeholder-alignment-workshop" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="resource-content">
                            <h5>Stakeholder Alignment Template</h5>
                            <p>Get buy-in from Procurement, Finance, IT, and Executive teams</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Transform Resources -->
            <div class="resource-category">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3>Step 4: Transform Resources</h3>
                </div>
                
                <div class="resource-list">
                    <a href="https://staging.zycus.com/request-a-demo" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <div class="resource-content">
                            <h5>Live Demo & Consultation</h5>
                            <p>See Zycus + NetSuite in action with our integration experts</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://www.zycus.com/customers/success-story/netsuite-procurement-success" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="resource-content">
                            <h5>Customer Success Stories</h5>
                            <p>Real results from mid-market companies like yours</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>

                    <a href="https://staging.zycus.com/knowledge-hub/ebooks/first-30-days-with-zycus" class="resource-item" target="_blank">
                        <div class="resource-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="resource-content">
                            <h5>First 30 days with Zycus</h5>
                            <p>Dedicated support for your 5-week integration journey</p>
                        </div>
                        <div class="resource-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories Section -->
<section class="section results" id="results">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Real Results from NetSuite Companies</h2>
            <p class="section-subtitle">See how mid-market companies achieved rapid ROI with our NetSuite-integrated procurement platform.</p>
        </div>
        
        <div class="results-grid">
            <div class="result-card">
                <div class="result-header">
                    <h3>Mid-Market Tech Company</h3>
                    <span class="result-revenue">$180M Revenue</span>
                </div>
                
                <div class="result-challenge">
                    <div class="challenge-badge">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Challenge</span>
                    </div>
                    <p>6-month Coupa integration quoted at $300K+. Manual procurement processes causing 35% budget overruns and missed savings opportunities.</p>
                </div>

                <div class="result-solution">
                    <div class="solution-badge">
                        <i class="fas fa-check-circle"></i>
                        <span>Solution</span>
                    </div>
                    <p>Zycus NetSuite integration in 4 weeks with Source-to-Contract module. AI-powered sourcing and contract management.</p>
                </div>

                <div class="metrics-grid">
                    <div class="metric">
                        <div class="metric-value">$2.3M</div>
                        <div class="metric-label">Year 1 Savings</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">4 Weeks</div>
                        <div class="metric-label">Integration Time</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">50%</div>
                        <div class="metric-label">Cost vs. Coupa</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">90%</div>
                        <div class="metric-label">User Adoption</div>
                    </div>
                </div>
            </div>

            <div class="result-card">
                <div class="result-header">
                    <h3>Manufacturing Company</h3>
                    <span class="result-revenue">$240M Revenue</span>
                </div>
                
                <div class="result-challenge">
                    <div class="challenge-badge">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Challenge</span>
                    </div>
                    <p>NetSuite couldn't handle complex procurement workflows. 40% maverick spend and no contract visibility across 200+ suppliers.</p>
                </div>

                <div class="result-solution">
                    <div class="solution-badge">
                        <i class="fas fa-check-circle"></i>
                        <span>Solution</span>
                    </div>
                    <p>Started with P2P, added CLM 6 months later. Modular approach allowed phased rollout without disruption.</p>
                </div>

                <div class="metrics-grid">
                    <div class="metric">
                        <div class="metric-value">18%</div>
                        <div class="metric-label">Cost Reduction</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">5 Weeks</div>
                        <div class="metric-label">First Module Live</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">85%</div>
                        <div class="metric-label">Maverick Spend Cut</div>
                    </div>
                    <div class="metric">
                        <div class="metric-value">100%</div>
                        <div class="metric-label">Contract Visibility</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="section contact-section" id="contact">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-content">
                <h2>Let's Transform Your Procurement</h2>
                <p class="contact-description">Ready to see how Zycus integrates with your NetSuite environment in just 2-4 weeks? Get in touch with our team.</p>
                
                <div class="contact-benefits">
                    <div class="contact-benefit">
                        <i class="fas fa-calendar-check"></i>
                        <div>
                            <strong>Quick Response</strong>
                            <p>We'll respond within 24 hours</p>
                        </div>
                    </div>
                    <div class="contact-benefit">
                        <i class="fas fa-video"></i>
                        <div>
                            <strong>Personalized Demo</strong>
                            <p>See Zycus + NetSuite in action</p>
                        </div>
                    </div>
                    <div class="contact-benefit">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <strong>ROI Assessment</strong>
                            <p>Calculate your potential savings</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrapper" id="contactFormCard">
                <?php echo do_shortcode('[gravityform id="306" title="false" description="false" ajax="true"]'); ?>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<!--<footer class="footer">-->
<!--    <div class="container">-->
<!--        <div class="footer-grid">-->
<!--            <div class="footer-column">-->
<!--                <h4>Product</h4>-->
<!--                <ul>-->
<!--                    <li><a href="#">Source-to-Contract</a></li>-->
<!--                    <li><a href="#">Procure-to-Pay</a></li>-->
<!--                    <li><a href="#">Contract Management</a></li>-->
<!--                    <li><a href="#">Supplier Management</a></li>-->
<!--                    <li><a href="#">Spend Analysis</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--            <div class="footer-column">-->
<!--                <h4>Solutions</h4>-->
<!--                <ul>-->
<!--                    <li><a href="#">NetSuite Integration</a></li>-->
<!--                    <li><a href="#">Mid-Market</a></li>-->
<!--                    <li><a href="#">Manufacturing</a></li>-->
<!--                    <li><a href="#">Professional Services</a></li>-->
<!--                    <li><a href="#">Technology</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--            <div class="footer-column">-->
<!--                <h4>Resources</h4>-->
<!--                <ul>-->
<!--                    <li><a href="#">Blog</a></li>-->
<!--                    <li><a href="#">Case Studies</a></li>-->
<!--                    <li><a href="#">Ebooks & Guides</a></li>-->
<!--                    <li><a href="#">Webinars</a></li>-->
<!--                    <li><a href="#">ROI Calculator</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--            <div class="footer-column">-->
<!--                <h4>Company</h4>-->
<!--                <ul>-->
<!--                    <li><a href="#">About Us</a></li>-->
<!--                    <li><a href="#">Careers</a></li>-->
<!--                    <li><a href="#">Contact</a></li>-->
<!--                    <li><a href="#">Support</a></li>-->
<!--                    <li><a href="#">Partners</a></li>-->
<!--                </ul>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="footer-bottom">-->
<!--            <p>© 2024 Zycus. All rights reserved.</p>-->
<!--            <div class="footer-links">-->
<!--                <a href="#">Privacy Policy</a>-->
<!--                <a href="#">Terms of Service</a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</footer>-->

<!-- JavaScript -->
<script>
// Initialize on DOM load
document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initSmoothScroll();
    initMobileMenu();
    initGravityFormsCallback();
});

// Navigation functionality
function initNavigation() {
    const nav = document.getElementById('nav');
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        // Add shadow on scroll
        if (currentScroll > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
}

// Smooth scroll for anchor links
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // Skip if href is just "#"
            if (href === '#') {
                e.preventDefault();
                return;
            }
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const navHeight = document.getElementById('nav').offsetHeight;
                const targetPosition = target.offsetTop - navHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Mobile menu functionality
function initMobileMenu() {
    const toggle = document.getElementById('mobileToggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            toggle.classList.toggle('active');
            navLinks.classList.toggle('active');
            document.body.classList.toggle('menu-open');
            
            // Animate hamburger
            const spans = toggle.querySelectorAll('span');
            if (toggle.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translateY(8px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translateY(-8px)';
            } else {
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });
        
        // Close menu when clicking on a link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                toggle.classList.remove('active');
                navLinks.classList.remove('active');
                document.body.classList.remove('menu-open');
                
                const spans = toggle.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            });
        });
    }
}

// Gravity Forms Confirmation Callback
function initGravityFormsCallback() {
    jQuery(document).on('gform_confirmation_loaded', function(e, formId){
        if (formId == 306) {
            console.log("GF 306 confirmation callback fired!");
            
            // Scroll to the confirmation message smoothly
            setTimeout(function() {
                // Try hero form first
                var heroFormCard = document.getElementById('heroFormCard');
                var contactFormCard = document.getElementById('contactFormCard');
                
                var targetCard = heroFormCard || contactFormCard;
                
                if (targetCard) {
                    targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 100);
        }
    });
}

// Add parallax effect to hero gradient orbs
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const orbs = document.querySelectorAll('.gradient-orb');
    
    orbs.forEach((orb, index) => {
        const speed = 0.1 + (index * 0.05);
        orb.style.transform = `translateY(${scrolled * speed}px)`;
    });
});
</script>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer();
?>