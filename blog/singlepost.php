/**
 * ==========================================================
 * SOZO SKIN - SINGLE POST LAYOUT + INLINE CSS + SCHEMA (V2)
 * File      : blog/new-singlepost.php
 * Shortcode : [sozoskin_single]
 * Pasang    : WPCode > PHP Snippet > Run Everywhere (Auto Insert)
 *             (Matikan snippet lama singlepost.php + CSS terpisahnya
 *              sebelum mengaktifkan file ini supaya tidak dobel.)
 *
 * Includes:
 * - Single-file PHP + CSS + JS + JSON-LD (tidak perlu snippet CSS terpisah)
 * - Sozo Design System V1.2 tokens (Resolution Blue #1A2080, Dun #D9C7B1,
 *   Almond #E9DFD5, Isabelline #DFDBD4, Warm Surface #F7F5F1, Poppins 400-800)
 * - Editorial reading typography & rhythm terinspirasi Natural Farm
 *   (16px body, line-height 1.62, 16px paragraph spacing, 20-22px H2, 18px H3,
 *   heading compact tanpa dekorasi berlebih, measure 740px)
 * - Featured image optimized with srcset/sizes + LCP fetchpriority="high"
 * - Auto Table of Contents from H2/H3 (sticky desktop, collapsible mobile)
 * - Medical editorial byline + Reviewers registry + Editor meta box
 * - References accordion + Post tags + Editorial trust panel
 * - Sidebar kanan: CTA banner + Artikel terbaru + Promo banner Cicilan 0%
 * - Mobile floating promo banner -> fallback Floating WhatsApp Sozo pill
 * - Related articles (Sozo Base Card)
 * - JSON-LD schema (Article + BreadcrumbList, pointer @id ke #organization & #website)
 * - Yoast schema disabled only on single post
 * ==========================================================
 */

/**
 * ==========================================================
 * 1. Disable Yoast JSON-LD schema on single posts only
 * ==========================================================
 */
if (!function_exists('sz_disable_yoast_schema_on_single_post')) {
    add_filter('wpseo_json_ld_output', 'sz_disable_yoast_schema_on_single_post');

    function sz_disable_yoast_schema_on_single_post($data) {
        if (is_singular('post')) {
            return false;
        }

        return $data;
    }
}

/**
 * ==========================================================
 * 1B. Print single-post CSS & Poppins font di <head> (zero FOUC)
 *     Sekaligus guard static supaya tidak tercetak dua kali
 *     kalau dipanggil ulang sebagai fallback di dalam shortcode
 *     (mis. saat Elementor Theme Builder preview).
 * ==========================================================
 */
if (!function_exists('sz_single_enqueue_head_styles')) {
    add_action('wp_head', 'sz_single_enqueue_head_styles', 20);

    function sz_single_enqueue_head_styles() {
        if (is_singular('post')) {
            sz_single_print_styles();
        }
    }
}

if (!function_exists('sz_single_print_styles')) {
    function sz_single_print_styles() {
        static $printed = false;
        if ($printed) {
            return;
        }
        $printed = true;
        ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style id="sz-single-post-v2-css">
/* ==========================================================
   SOZO SKIN CLINIC - SINGLE POST (Design System V1.2)
   Token di-scope ke wrapper supaya tidak bocor ke tema lain.
   Tipografi konten mengikuti ritme editorial bersih (16px body,
   spacing 16px, H2 20-22px, H3 18px) dengan palet resmi Sozo.
   ========================================================== */

.sz-single-wrapper,
.sz-related-section,
.sz-mobile-cta-float,
.sz-custom-wa-float {
    /* Brand Colors (LOCKED) */
    --color-brand-primary: #1A2080;
    --color-brand-secondary: #D9C7B1;
    --color-brand-almond: #E9DFD5;
    --color-white: #FFFFFF;

    /* Semantic Role Colors */
    --color-text-primary: #171715;
    --color-text-secondary: #41413E;
    --color-text-muted: #777771;
    --color-text-on-primary: #FFFFFF;
    --color-border: #DFDBD4;
    --color-border-strong: #C8C3BA;
    --color-primary-hover: #151A6D;
    --color-primary-subtle: rgba(26, 32, 128, 0.05);
    --color-surface-warm: #F7F5F1;

    /* Typography (dikoreksi untuk x-height Poppins yang lebar supaya optik setara Natural Farm) */
    --font-family-primary: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --byline-gap: var(--space-1);
    --text-body: 15px;
    --text-body-sm: 14px;
    --text-caption: 12px;
    --text-label: 12px;
    --leading-body: 1.65;
    --leading-caption: 1.40;
    --tracking-eyebrow: 0.12em;
    --tracking-badge: 0.02em;

    /* Spacing (4px base) */
    --space-1: 4px;
    --space-2: 8px;
    --space-3: 12px;
    --space-4: 16px;
    --space-5: 24px;
    --space-6: 32px;
    --space-7: 40px;
    --space-8: 48px;
    --space-9: 64px;

    /* Layout Columns (simetris kiri-kanan supaya kolom artikel dead-center) */
    --sz-content-w: 740px;
    --sz-toc-w: 232px;
    --sz-sidebar-w: 232px;
    --sz-layout-gap: 24px;
    --container-max: 1280px;
    --container-pad: 24px;

    /* Shape & Elevation (neutral shadows only, DEC-23) */
    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 16px;
    --radius-full: 999px;
    --shadow-sm: 0 2px 8px rgba(23, 23, 21, 0.04);
    --shadow-md: 0 8px 24px rgba(23, 23, 21, 0.07);
    --shadow-lg: 0 16px 40px rgba(23, 23, 21, 0.10);

    /* Focus & Motion */
    --focus-ring: 2px solid var(--color-brand-primary);
    --focus-ring-inverse: 2px solid var(--color-white);
    --focus-offset: 3px;
    --duration-fast: 180ms;
    --duration-card: 220ms;
    --duration-media: 400ms;
    --ease-standard: ease;

    box-sizing: border-box !important;
    font-family: var(--font-family-primary) !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.sz-single-wrapper *,
.sz-single-wrapper *::before,
.sz-single-wrapper *::after,
.sz-related-section *,
.sz-related-section *::before,
.sz-related-section *::after,
.sz-mobile-cta-float *,
.sz-custom-wa-float * {
    box-sizing: border-box !important;
    font-family: var(--font-family-primary) !important;
}

/* ==========================================================
   2. Page Canvas & Main Wrapper
   ========================================================== */

body.single-post,
body.single {
    background: #FFFFFF !important;
    background-color: #FFFFFF !important;
}

body.single-post #page,
body.single-post .site,
body.single-post #content,
body.single-post .site-content,
body.single-post .site-main {
    background: transparent !important;
}

.sz-single-wrapper {
    width: 100% !important;
    max-width: var(--container-max) !important;
    margin: 0 auto !important;
    padding: var(--space-6) var(--container-pad) var(--space-9) !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    /* clip mencegah scroll horizontal tanpa mematikan position: sticky */
    overflow-x: clip !important;
}

.sz-single-wrapper.sz-no-toc .sz-single-header,
.sz-single-wrapper.sz-no-toc .sz-single-hero-img {
    max-width: calc(var(--sz-content-w) + var(--sz-layout-gap) + var(--sz-sidebar-w)) !important;
}

.sz-single-wrapper.sz-no-toc .sz-single-header-inner,
.sz-single-wrapper.sz-no-toc .sz-single-hero-inner {
    max-width: var(--sz-content-w) !important;
}

/* ==========================================================
   3. Header, Breadcrumb & Meta
   ========================================================== */

.sz-single-header {
    width: 100% !important;
    max-width: var(--sz-content-w) !important;
    margin: 0 auto var(--space-5) auto !important;
    text-align: left !important;
}

/* Breadcrumb (design-system/components/breadcrumb.md) */
.sz-breadcrumb {
    margin: 0 0 var(--space-4) 0 !important;
}

.sz-breadcrumb-list {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: var(--space-2) !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
    font-size: 13px !important;
    line-height: var(--leading-caption) !important;
}

.sz-breadcrumb-list li {
    display: inline-flex !important;
    align-items: center !important;
    gap: var(--space-2) !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
}

.sz-breadcrumb-list li + li::before {
    content: "/" !important;
    color: var(--color-border-strong) !important;
}

.sz-breadcrumb a {
    color: var(--color-text-muted) !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-breadcrumb a:hover {
    color: var(--color-brand-primary) !important;
}

.sz-breadcrumb-list li:last-child a {
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
}

/* Meta Top: Category Badge (badge--brand) + Date + Read Time */
.sz-single-meta-top {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 10px !important;
    margin: 0 0 var(--space-3) 0 !important;
    font-size: 13px !important;
    line-height: var(--leading-caption) !important;
}

.sz-single-meta-top .sz-cat-link {
    display: inline-flex !important;
    align-items: center !important;
    min-height: 28px !important;
    padding: 0 12px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-almond) !important;
    color: var(--color-brand-primary) !important;
    font-size: var(--text-label) !important;
    font-weight: 600 !important;
    letter-spacing: var(--tracking-badge) !important;
    text-decoration: none !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-single-meta-top .sz-cat-link:hover {
    background-color: var(--color-brand-secondary) !important;
    color: var(--color-brand-primary) !important;
}

.sz-single-meta-top time,
.sz-single-meta-top .sz-read-time {
    color: var(--color-text-muted) !important;
    font-size: 13px !important;
    font-weight: 500 !important;
}

.sz-dot {
    color: var(--color-border-strong) !important;
    user-select: none;
}

/* Article H1 */
.sz-single-wrapper .sz-single-title {
    margin: 0 0 var(--space-4) 0 !important;
    padding: 0 !important;
    font-size: clamp(24px, 2.3vw, 30px) !important;
    font-weight: 700 !important;
    line-height: 1.26 !important;
    letter-spacing: -0.015em !important;
    color: var(--color-brand-primary) !important;
    text-wrap: balance;
}

/* ==========================================================
   4. Editorial Byline (Surface Warm, WCAG AA >= 9.41:1)
   ========================================================== */

.sz-editorial-byline {
    display: block !important;
    text-align: left !important;
    padding: 10px 14px !important;
    border: 1px solid var(--color-border) !important;
    background-color: var(--color-surface-warm) !important;
    border-radius: var(--radius-md) !important;
    margin: 0 !important;
}

.sz-byline-info {
    font-size: var(--text-caption) !important;
    line-height: 1.55 !important;
    color: var(--color-text-secondary) !important;
}

.sz-byline-row {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 4px 8px !important;
}

.sz-byline-item {
    display: inline-flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: var(--byline-gap) !important;
}

.sz-byline-check {
    display: inline-flex !important;
    align-items: center !important;
    color: var(--color-brand-primary) !important;
    flex-shrink: 0 !important;
}

.sz-byline-info a {
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    text-underline-offset: 3px !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-byline-info a:hover {
    color: var(--color-primary-hover) !important;
    text-decoration: underline !important;
}

.sz-byline-separator {
    color: var(--color-border-strong) !important;
    user-select: none;
}

.sz-byline-updated {
    color: var(--color-text-secondary) !important;
    font-weight: 500 !important;
}

/* ==========================================================
   5. Hero Featured Image
   ========================================================== */

.sz-single-wrapper .sz-single-hero-img {
    width: 100% !important;
    max-width: var(--sz-content-w) !important;
    margin: 0 auto var(--space-6) auto !important;
    padding: 0 !important;
}

.sz-single-hero-inner {
    border-radius: var(--radius-lg) !important;
    overflow: hidden !important;
    background-color: var(--color-brand-almond) !important;
    border: 1px solid var(--color-border) !important;
}

.sz-single-hero-img img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 16 / 9 !important;
    max-height: 416px !important;
    object-fit: cover !important;
    display: block !important;
    margin: 0 !important;
}

/* ==========================================================
   6. Article 3-Column Editorial Grid (Desktop-First)
   ========================================================== */

.sz-article-layout {
    width: 100% !important;
    margin: 0 auto !important;
    display: grid !important;
    align-items: start !important;
    justify-content: center !important;
    column-gap: var(--sz-layout-gap) !important;
    row-gap: var(--space-6) !important;
}

.sz-article-layout > * {
    min-width: 0 !important;
}

/* 3 Kolom simetris (TOC + Artikel 740px + Sidebar) */
.sz-article-layout.sz-has-toc {
    grid-template-columns: minmax(190px, var(--sz-toc-w)) minmax(0, var(--sz-content-w)) minmax(190px, var(--sz-sidebar-w)) !important;
}

/* Tanpa TOC: 2 Kolom (Artikel 740px + Sidebar) */
.sz-article-layout:not(.sz-has-toc) {
    max-width: calc(var(--sz-content-w) + var(--sz-layout-gap) + var(--sz-sidebar-w)) !important;
    grid-template-columns: minmax(0, var(--sz-content-w)) minmax(200px, var(--sz-sidebar-w)) !important;
}

.sz-single-article {
    min-width: 0 !important;
    width: 100% !important;
}

/* ==========================================================
   7. Table of Contents (Sticky Desktop, Clean Collapsible Mobile)
   ========================================================== */

.sz-toc-sidebar {
    width: 100% !important;
    position: sticky !important;
    top: 112px !important;
    align-self: start !important;
    margin: 0 !important;
}

.sz-toc-details {
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    background-color: var(--color-white) !important;
    overflow: hidden !important;
}

.sz-toc-summary {
    padding: 12px 16px !important;
    background-color: var(--color-surface-warm) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
    color: var(--color-brand-primary) !important;
    cursor: pointer !important;
    list-style: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-toc-summary:hover {
    background-color: var(--color-brand-almond) !important;
}

.sz-toc-summary::-webkit-details-marker {
    display: none !important;
}

.sz-toc-summary::after {
    content: "" !important;
    margin-left: auto !important;
    width: 7px !important;
    height: 7px !important;
    border-right: 2px solid var(--color-brand-primary) !important;
    border-bottom: 2px solid var(--color-brand-primary) !important;
    transform: rotate(45deg) translateY(-2px) !important;
    transition: transform var(--duration-fast) var(--ease-standard) !important;
    flex-shrink: 0 !important;
}

.sz-toc-details[open] .sz-toc-summary::after {
    transform: rotate(-135deg) translateY(-1px) !important;
}

.sz-toc-icon {
    display: inline-flex !important;
    align-items: center !important;
    color: var(--color-brand-primary) !important;
    flex-shrink: 0 !important;
}

.sz-toc-list {
    margin: 0 !important;
    padding: 8px !important;
    list-style: none !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 2px !important;
    border-top: 1px solid var(--color-border) !important;
    max-height: calc(100vh - 200px) !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
}

.sz-toc-list::-webkit-scrollbar {
    width: 4px;
}
.sz-toc-list::-webkit-scrollbar-track {
    background: transparent;
}
.sz-toc-list::-webkit-scrollbar-thumb {
    background: var(--color-border-strong);
    border-radius: var(--radius-full);
}

.sz-toc-item {
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
}

.sz-toc-item a {
    display: block !important;
    padding: 7px 10px !important;
    border-radius: var(--radius-sm) !important;
    color: var(--color-text-secondary) !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    text-decoration: none !important;
    transition:
        color var(--duration-fast) var(--ease-standard),
        background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-toc-item a:hover {
    color: var(--color-brand-primary) !important;
    background-color: var(--color-surface-warm) !important;
}

.sz-toc-item a.is-active {
    color: var(--color-brand-primary) !important;
    background-color: var(--color-brand-almond) !important;
    font-weight: 600 !important;
    box-shadow: inset 3px 0 0 var(--color-brand-primary) !important;
}

.sz-toc-item.sz-toc-level-3 a {
    padding-left: 20px !important;
    font-size: 12.5px !important;
    font-weight: 400 !important;
}

/* ==========================================================
   8. Article Editorial Content (Natural Farm Optical Rhythm + Sozo V1.2)
   - Desktop: body 15px (lh 1.65), H2 20px, H3 17px
   - Mobile : body 14px (lh 1.62 ≈ 22.7px), H2 17.5px, H3 15.5px
   ========================================================== */

.sz-single-content {
    width: 100% !important;
    font-size: var(--text-body) !important;
    font-weight: 400 !important;
    line-height: var(--leading-body) !important;
    color: var(--color-text-secondary) !important;
    overflow-wrap: break-word !important;
    word-wrap: break-word !important;
}

.sz-single-content > *:first-child {
    margin-top: 0 !important;
}

.sz-single-content p {
    margin: 0 0 14px 0 !important;
    padding: 0 !important;
    font-size: var(--text-body) !important;
    font-weight: 400 !important;
    line-height: var(--leading-body) !important;
    color: var(--color-text-secondary) !important;
    text-align: left !important;
    text-wrap: pretty;
}

.sz-single-content strong,
.sz-single-content b {
    font-weight: 600 !important;
    color: var(--color-text-primary) !important;
}

.sz-single-content em,
.sz-single-content i {
    font-style: italic !important;
}

.sz-single-content h2 {
    margin: 28px 0 var(--space-2) 0 !important;
    padding: 0 !important;
    border: 0 !important;
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: -0.01em !important;
    color: var(--color-brand-primary) !important;
    scroll-margin-top: 120px !important;
    text-wrap: balance;
}

.sz-single-content h2 strong,
.sz-single-content h2 b {
    color: inherit !important;
    font-weight: 700 !important;
}

.sz-single-content h3 {
    margin: 22px 0 6px 0 !important;
    padding: 0 !important;
    font-size: 17px !important;
    font-weight: 600 !important;
    line-height: 1.4 !important;
    letter-spacing: -0.005em !important;
    color: var(--color-text-primary) !important;
    scroll-margin-top: 120px !important;
    text-wrap: balance;
}

.sz-single-content h3 strong,
.sz-single-content h3 b {
    color: inherit !important;
    font-weight: 700 !important;
}

.sz-single-content h4,
.sz-single-content h5,
.sz-single-content h6 {
    margin: 18px 0 6px 0 !important;
    padding: 0 !important;
    font-size: 15.5px !important;
    font-weight: 600 !important;
    line-height: 1.45 !important;
    color: var(--color-text-primary) !important;
}

.sz-single-content a,
.sz-single-content a:visited {
    color: var(--color-brand-primary) !important;
    font-weight: 500 !important;
    text-decoration: underline !important;
    text-decoration-color: rgba(26, 32, 128, 0.35) !important;
    text-underline-offset: 3px !important;
    text-decoration-thickness: 1px !important;
    transition:
        color var(--duration-fast) var(--ease-standard),
        text-decoration-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-single-content a:hover {
    color: var(--color-primary-hover) !important;
    text-decoration-color: var(--color-primary-hover) !important;
}

.sz-single-content ul,
.sz-single-content ol {
    margin: 0 0 14px 0 !important;
    padding-left: 22px !important;
}

.sz-single-content ul {
    list-style-type: disc !important;
}

.sz-single-content ol {
    list-style-type: decimal !important;
}

.sz-single-content li {
    margin: 0 0 5px 0 !important;
    padding-left: 2px !important;
    font-size: var(--text-body) !important;
    line-height: var(--leading-body) !important;
    color: var(--color-text-secondary) !important;
}

.sz-single-content li:last-child {
    margin-bottom: 0 !important;
}

.sz-single-content li::marker {
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
}

.sz-single-content li > ul,
.sz-single-content li > ol {
    margin-top: 6px !important;
    margin-bottom: 4px !important;
}

.sz-single-content hr {
    border: 0 !important;
    border-top: 1px solid var(--color-border) !important;
    margin: var(--space-6) 0 !important;
}

/* Blockquote: Callout editorial lembut Sozo */
.sz-single-content blockquote {
    margin: var(--space-5) 0 !important;
    padding: 16px 20px !important;
    border: 0 !important;
    border-left: 3px solid var(--color-brand-primary) !important;
    border-radius: 0 var(--radius-md) var(--radius-md) 0 !important;
    background-color: var(--color-surface-warm) !important;
    font-size: var(--text-body) !important;
    font-weight: 500 !important;
    line-height: var(--leading-body) !important;
    color: var(--color-text-primary) !important;
}

.sz-single-content blockquote p:last-child {
    margin-bottom: 0 !important;
}

/* Tables (Sozo Brand: Resolution Blue header + Dun accent + warm zebra rows) */
.sz-single-content figure.wp-block-table {
    width: 100% !important;
    max-width: 100% !important;
    margin: var(--space-5) 0 !important;
    padding: 0 !important;
    text-align: left !important;
}

.sz-single-content .sz-table-box {
    width: 100% !important;
    max-width: 100% !important;
    margin: var(--space-5) 0 !important;
}

.sz-single-content figure.wp-block-table .sz-table-box {
    margin: 0 !important;
}

.sz-single-content .sz-table-scroll-wrap {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-md) !important;
    background-color: var(--color-white) !important;
    box-shadow: var(--shadow-sm) !important;
}

.sz-single-content .sz-table-scroll-wrap::-webkit-scrollbar {
    height: 5px;
}

.sz-single-content .sz-table-scroll-wrap::-webkit-scrollbar-track {
    background: var(--color-surface-warm);
}

.sz-single-content .sz-table-scroll-wrap::-webkit-scrollbar-thumb {
    background: var(--color-border-strong);
    border-radius: var(--radius-full);
}

.sz-single-content table {
    width: 100% !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    margin: var(--space-5) 0 !important;
    font-size: 14px !important;
    line-height: 1.55 !important;
    background-color: var(--color-white) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-md) !important;
    overflow: hidden !important;
    box-shadow: var(--shadow-sm) !important;
}

.sz-single-content .sz-table-scroll-wrap table {
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

.sz-single-content th,
.sz-single-content thead th,
.sz-single-content thead td,
.sz-single-content tr.sz-tr-header td,
.sz-single-content tr.sz-tr-header th {
    background-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    font-size: var(--text-body-sm) !important;
    font-weight: 600 !important;
    line-height: 1.4 !important;
    padding: 13px 16px !important;
    text-align: left !important;
    vertical-align: middle !important;
    border: 0 !important;
    border-bottom: 2px solid var(--color-brand-secondary) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.16) !important;
}

.sz-single-content th:last-child,
.sz-single-content thead th:last-child,
.sz-single-content thead td:last-child,
.sz-single-content tr.sz-tr-header td:last-child,
.sz-single-content tr.sz-tr-header th:last-child {
    border-right: 0 !important;
}

/* Override .sz-single-content strong/a agar teks di header tabel tetap putih kontras */
.sz-single-content th strong,
.sz-single-content th b,
.sz-single-content th p,
.sz-single-content th a,
.sz-single-content thead th strong,
.sz-single-content thead th b,
.sz-single-content thead th p,
.sz-single-content thead th a,
.sz-single-content thead td strong,
.sz-single-content thead td b,
.sz-single-content thead td p,
.sz-single-content thead td a,
.sz-single-content tr.sz-tr-header td strong,
.sz-single-content tr.sz-tr-header td b,
.sz-single-content tr.sz-tr-header td p,
.sz-single-content tr.sz-tr-header td a {
    color: var(--color-text-on-primary) !important;
    margin: 0 !important;
}

.sz-single-content th a,
.sz-single-content thead th a,
.sz-single-content thead td a,
.sz-single-content tr.sz-tr-header td a {
    text-decoration-color: rgba(255, 255, 255, 0.65) !important;
}

.sz-single-content td {
    padding: 13px 16px !important;
    text-align: left !important;
    vertical-align: top !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    border: 0 !important;
    border-bottom: 1px solid var(--color-border) !important;
    border-right: 1px solid var(--color-border) !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-single-content td:last-child {
    border-right: 0 !important;
}

.sz-single-content tbody tr:last-child td {
    border-bottom: 0 !important;
}

.sz-single-content tbody tr:not(.sz-tr-header):nth-child(even) td {
    background-color: var(--color-surface-warm) !important;
}

.sz-single-content tbody tr:not(.sz-tr-header):hover td {
    background-color: var(--color-brand-almond) !important;
}

.sz-single-content tbody tr:not(.sz-tr-header) td:first-child,
.sz-single-content tbody tr:not(.sz-tr-header) td:first-child strong,
.sz-single-content tbody tr:not(.sz-tr-header) td:first-child b {
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
}

.sz-single-content td p {
    margin: 0 0 var(--space-2) 0 !important;
    font-size: inherit !important;
    line-height: inherit !important;
}

.sz-single-content td p:last-child {
    margin-bottom: 0 !important;
}

/* WordPress Classic & Block Editor Image Alignment Fix */
.sz-single-content img,
.sz-single-content .aligncenter,
.sz-single-content .alignleft,
.sz-single-content .alignright {
    display: block !important;
    float: none !important;
    max-width: 100% !important;
    width: auto !important;
    height: auto !important;
    margin: var(--space-5) auto !important;
    border-radius: var(--radius-md) !important;
}

.sz-single-content figure:not(.wp-block-table),
.sz-single-content figure.aligncenter:not(.wp-block-table),
.sz-single-content div.wp-caption,
.sz-single-content div.wp-caption.aligncenter {
    display: block !important;
    float: none !important;
    max-width: 100% !important;
    margin: var(--space-5) auto !important;
    text-align: center !important;
}

.sz-single-content figure img,
.sz-single-content div.wp-caption img {
    display: block !important;
    float: none !important;
    max-width: 100% !important;
    width: auto !important;
    height: auto !important;
    margin: 0 auto !important;
    border-radius: var(--radius-md) !important;
}

.sz-single-content figcaption,
.sz-single-content div.wp-caption .wp-caption-text {
    margin-top: var(--space-2) !important;
    font-size: 13px !important;
    line-height: 1.5 !important;
    color: var(--color-text-muted) !important;
    text-align: center !important;
}

/* ==========================================================
   9. References Accordion, Tags & Editorial Trust Panel
   ========================================================== */

.sz-references-accordion {
    margin: var(--space-6) 0 0 0 !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    background-color: var(--color-white) !important;
    overflow: hidden !important;
}

.sz-references-accordion summary {
    padding: 14px 18px !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    color: var(--color-brand-primary) !important;
    cursor: pointer !important;
    list-style: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-references-accordion summary:hover {
    background-color: var(--color-surface-warm) !important;
}

.sz-references-accordion summary::-webkit-details-marker {
    display: none !important;
}

.sz-references-accordion summary::after {
    content: "+" !important;
    font-size: 20px !important;
    color: var(--color-brand-primary) !important;
    font-weight: 400 !important;
    line-height: 1 !important;
}

.sz-references-accordion[open] summary::after {
    content: "−" !important;
}

.sz-references-accordion summary span {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 26px !important;
    height: 26px !important;
    padding: 0 8px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-almond) !important;
    color: var(--color-brand-primary) !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    margin-left: auto !important;
    font-variant-numeric: tabular-nums;
}

.sz-references-accordion ol {
    margin: 0 !important;
    padding: 12px 20px 18px 38px !important;
    border-top: 1px solid var(--color-border) !important;
    font-size: 13.5px !important;
    line-height: 1.6 !important;
    color: var(--color-text-secondary) !important;
}

.sz-references-accordion li {
    margin-bottom: 6px !important;
    word-break: break-word !important;
}

.sz-references-accordion li:last-child {
    margin-bottom: 0 !important;
}

.sz-references-accordion a {
    color: var(--color-brand-primary) !important;
    text-decoration: underline !important;
    text-underline-offset: 3px !important;
}

/* Tags (chip style selaras blog/homeblog.php) */
.sz-post-tags {
    margin: var(--space-5) 0 0 0 !important;
    display: flex !important;
    flex-wrap: wrap !important;
    gap: var(--space-2) !important;
}

.sz-post-tags a {
    display: inline-flex !important;
    align-items: center !important;
    min-height: 32px !important;
    padding: 0 14px !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    text-decoration: none !important;
    transition:
        border-color var(--duration-fast) var(--ease-standard),
        background-color var(--duration-fast) var(--ease-standard),
        color var(--duration-fast) var(--ease-standard) !important;
}

.sz-post-tags a:hover {
    border-color: var(--color-brand-primary) !important;
    background-color: var(--color-primary-subtle) !important;
    color: var(--color-brand-primary) !important;
}

/* Editorial Trust Panel (Surface Warm, WCAG AA) */
.sz-trust-panel {
    margin: var(--space-7) 0 0 0 !important;
    background-color: var(--color-surface-warm) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    padding: 24px !important;
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 28px !important;
    position: relative !important;
}

.sz-trust-panel::after {
    content: "" !important;
    position: absolute !important;
    top: 24px !important;
    bottom: 24px !important;
    left: 50% !important;
    width: 1px !important;
    background-color: var(--color-border) !important;
}

.sz-trust-col h4 {
    margin: 0 0 14px 0 !important;
    font-size: var(--text-label) !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    text-transform: uppercase !important;
    letter-spacing: var(--tracking-eyebrow) !important;
    color: var(--color-brand-primary) !important;
}

.sz-trust-profile {
    display: flex !important;
    align-items: flex-start !important;
    gap: 14px !important;
}

.sz-trust-profile img {
    width: 52px !important;
    height: 52px !important;
    border-radius: var(--radius-full) !important;
    object-fit: cover !important;
    /* bias ke atas supaya kepala dokter tidak terpotong di foto portrait */
    object-position: center 25% !important;
    background-color: var(--color-white) !important;
    border: 2px solid var(--color-white) !important;
    box-shadow: var(--shadow-sm) !important;
    flex-shrink: 0 !important;
    margin: 0 !important;
}

.sz-trust-profile-info {
    min-width: 0 !important;
}

.sz-trust-profile-info h3 {
    margin: 0 0 4px 0 !important;
    font-size: 15.5px !important;
    line-height: 1.35 !important;
    font-weight: 700 !important;
}

.sz-trust-profile-info h3 a {
    color: var(--color-text-primary) !important;
    text-decoration: none !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-trust-profile-info h3 a:hover {
    color: var(--color-brand-primary) !important;
}

.sz-trust-profile-info p {
    margin: 0 0 10px 0 !important;
    font-size: 13px !important;
    line-height: 1.5 !important;
    color: var(--color-text-secondary) !important;
}

.sz-profile-link {
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--color-brand-primary) !important;
    text-decoration: none !important;
    text-underline-offset: 3px !important;
}

.sz-profile-link:hover {
    color: var(--color-primary-hover) !important;
    text-decoration: underline !important;
}

/* ==========================================================
   10. Right Sidebar — CTA Banner + Artikel Terbaru + Promo
   ========================================================== */

.sz-side-sidebar {
    display: flex !important;
    flex-direction: column !important;
    gap: 20px !important;
    width: 100% !important;
    margin: 0 !important;
}

/* CTA Banner: Surface Resolution Blue + High-Contrast White Pill Button (13.44:1) */
.sz-cta-banner {
    background-color: var(--color-brand-primary) !important;
    border-radius: var(--radius-lg) !important;
    padding: 22px 18px !important;
    text-align: center !important;
    color: var(--color-text-on-primary) !important;
    box-shadow: var(--shadow-md) !important;
}

.sz-cta-banner-title {
    margin: 0 0 8px 0 !important;
    font-size: 15.5px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    color: var(--color-text-on-primary) !important;
}

.sz-cta-banner-text {
    margin: 0 0 16px 0 !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
    color: rgba(255, 255, 255, 0.92) !important;
}

.sz-cta-banner-button,
.sz-cta-banner-button:visited {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    width: 100% !important;
    min-height: 44px !important;
    padding: 10px 16px !important;
    border: 1px solid var(--color-white) !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-white) !important;
    color: var(--color-brand-primary) !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    text-align: center !important;
    text-decoration: none !important;
    box-shadow: 0 4px 12px rgba(23, 23, 21, 0.16) !important;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        border-color var(--duration-fast) var(--ease-standard),
        color var(--duration-fast) var(--ease-standard),
        transform var(--duration-fast) var(--ease-standard),
        box-shadow var(--duration-fast) var(--ease-standard) !important;
}

.sz-cta-banner-button span,
.sz-cta-banner-button svg {
    color: inherit !important;
}

.sz-cta-banner-button svg {
    flex-shrink: 0 !important;
    width: 16px !important;
    height: 16px !important;
}

.sz-cta-banner-button:hover {
    background-color: var(--color-brand-almond) !important;
    border-color: var(--color-brand-almond) !important;
    color: var(--color-primary-hover) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 16px rgba(23, 23, 21, 0.22) !important;
}

.sz-cta-banner-button:active {
    transform: translateY(0) !important;
}

.sz-cta-banner-button:focus-visible {
    outline: var(--focus-ring-inverse) !important;
    outline-offset: var(--focus-offset) !important;
}

/* Artikel Terbaru Card */
.sz-recent-posts {
    background-color: var(--color-white) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    padding: 16px !important;
}

.sz-recent-posts-title {
    margin: 0 !important;
    font-size: var(--text-body-sm) !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    color: var(--color-brand-primary) !important;
}

.sz-recent-posts-title::before {
    content: "" !important;
    display: block !important;
    width: 24px !important;
    height: 2px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-secondary) !important;
    margin-bottom: 8px !important;
}

.sz-recent-posts-list {
    margin: 12px 0 0 0 !important;
    padding: 0 !important;
    list-style: none !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
}

.sz-recent-post-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
}

.sz-recent-post-thumb {
    flex-shrink: 0 !important;
    display: block !important;
    width: 48px !important;
    height: 48px !important;
    border-radius: var(--radius-sm) !important;
    overflow: hidden !important;
    background-color: var(--color-brand-almond) !important;
}

.sz-recent-post-thumb img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    margin: 0 !important;
}

.sz-recent-post-body {
    min-width: 0 !important;
}

.sz-recent-post-body time {
    display: block !important;
    font-size: 11px !important;
    font-weight: 500 !important;
    line-height: 1.35 !important;
    color: var(--color-text-muted) !important;
    margin-bottom: 2px !important;
}

.sz-recent-post-body h4 {
    margin: 0 !important;
    font-size: 12.5px !important;
    line-height: 1.35 !important;
    font-weight: 600 !important;
}

.sz-recent-post-body h4 a {
    color: var(--color-text-primary) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-recent-post-body h4 a:hover {
    color: var(--color-brand-primary) !important;
}

/* Promo Banner Gambar (Cicilan 0%) */
.sz-sidebar-promo-banner {
    background-color: var(--color-white) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    overflow: hidden !important;
    line-height: 0 !important;
    transition:
        transform var(--duration-card) var(--ease-standard),
        box-shadow var(--duration-card) var(--ease-standard),
        border-color var(--duration-card) var(--ease-standard) !important;
}

.sz-sidebar-promo-banner:hover {
    transform: translateY(-2px) !important;
    box-shadow: var(--shadow-md) !important;
    border-color: var(--color-border-strong) !important;
}

.sz-sidebar-promo-link {
    display: block !important;
    line-height: 0 !important;
    text-decoration: none !important;
}

.sz-sidebar-promo-link img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 4 / 5 !important;
    object-fit: cover !important;
    margin: 0 !important;
    transition: transform var(--duration-media) var(--ease-standard) !important;
}

.sz-sidebar-promo-banner:hover .sz-sidebar-promo-link img {
    transform: scale(1.03) !important;
}

/* ==========================================================
   11. Related Articles (Editorial Carousel) & Kategori Artikel
   ========================================================== */

.sz-related-section {
    background-color: var(--color-white) !important;
    border-top: 1px solid var(--color-border) !important;
    padding: var(--space-8) var(--container-pad) var(--space-9) !important;
}

.sz-related-container {
    max-width: 960px !important;
    margin: 0 auto !important;
}

.sz-related-header,
.sz-cat-header {
    text-align: left !important;
    padding-bottom: 12px !important;
    margin-bottom: 20px !important;
    border-bottom: 1px solid var(--color-border) !important;
}

.sz-related-container h2 {
    margin: 0 !important;
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    color: var(--color-brand-primary) !important;
    text-align: left !important;
}

.sz-related-slider-wrap {
    position: relative !important;
}

.sz-article-grid {
    display: flex !important;
    flex-wrap: nowrap !important;
    gap: 20px !important;
    overflow-x: auto !important;
    scroll-snap-type: x mandatory !important;
    scroll-behavior: smooth !important;
    scrollbar-width: none !important;
    -webkit-overflow-scrolling: touch !important;
    padding: 2px 0 4px 0 !important;
}

.sz-article-grid::-webkit-scrollbar {
    display: none !important;
}

.sz-card {
    position: relative !important;
    flex: 0 0 calc((100% - 40px) / 3) !important;
    scroll-snap-align: start !important;
    display: flex !important;
    flex-direction: column !important;
    background-color: transparent !important;
    border: 0 !important;
    text-decoration: none !important;
}

.sz-card-img {
    display: block !important;
    width: 100% !important;
    aspect-ratio: 16 / 9 !important;
    border-radius: var(--radius-md) !important;
    overflow: hidden !important;
    background-color: var(--color-brand-almond) !important;
}

.sz-card-img img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    margin: 0 !important;
    transition: transform var(--duration-media) var(--ease-standard) !important;
}

.sz-card:hover .sz-card-img img {
    transform: scale(1.03) !important;
}

.sz-card-body {
    display: flex !important;
    flex-direction: column !important;
    flex-grow: 1 !important;
    padding: 12px 0 0 0 !important;
}

.sz-card-cat {
    display: inline-flex !important;
    align-items: center !important;
    width: fit-content !important;
    padding: 3px 10px !important;
    margin: 0 0 8px 0 !important;
    border-radius: var(--radius-sm) !important;
    background-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    line-height: 1.4 !important;
    letter-spacing: var(--tracking-badge) !important;
}

.sz-card-body h3 {
    margin: 0 0 8px 0 !important;
    font-size: 15px !important;
    line-height: 1.4 !important;
    font-weight: 700 !important;
}

.sz-card-body h3 a {
    color: var(--color-text-primary) !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-card-body h3 a::after {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
}

.sz-card:hover .sz-card-body h3 a {
    color: var(--color-brand-primary) !important;
}

.sz-card:focus-within {
    outline: var(--focus-ring) !important;
    outline-offset: var(--focus-offset) !important;
    border-radius: var(--radius-md) !important;
}

.sz-card-body h3 a:focus-visible {
    outline: none !important;
}

.sz-meta {
    margin-top: auto !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    line-height: 1.45 !important;
    color: var(--color-text-muted) !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    gap: 4px 6px !important;
}

.sz-meta-author {
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
}

.sz-meta-dot {
    color: var(--color-border-strong) !important;
}

/* Tombol navigasi carousel Artikel Terkait (Desktop) */
.sz-rel-nav {
    position: absolute !important;
    top: 72px !important;
    z-index: 4 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 36px !important;
    height: 36px !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: var(--radius-full) !important;
    background-color: rgba(23, 23, 21, 0.62) !important;
    color: var(--color-white) !important;
    cursor: pointer !important;
    box-shadow: var(--shadow-md) !important;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        opacity var(--duration-fast) var(--ease-standard),
        transform var(--duration-fast) var(--ease-standard) !important;
}

.sz-rel-nav.prev {
    left: 10px !important;
}

.sz-rel-nav.next {
    right: 10px !important;
}

.sz-rel-nav:hover {
    background-color: var(--color-brand-primary) !important;
    transform: scale(1.05) !important;
}

.sz-rel-nav.is-hidden {
    opacity: 0 !important;
    pointer-events: none !important;
}

.sz-rel-nav svg {
    width: 18px !important;
    height: 18px !important;
    display: block !important;
}

/* Kategori Artikel (4 Kartu: Acne, Slimming, Hair, Skin) */
.sz-cat-section {
    margin-top: var(--space-7) !important;
}

.sz-cat-section.sz-cat-only {
    margin-top: 0 !important;
}

.sz-cat-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: var(--space-4) !important;
}

.sz-cat-card {
    display: flex !important;
    flex-direction: column !important;
    background-color: var(--color-white) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-md) !important;
    overflow: hidden !important;
    text-decoration: none !important;
    box-shadow: var(--shadow-sm) !important;
    transition:
        transform var(--duration-card) var(--ease-standard),
        box-shadow var(--duration-card) var(--ease-standard),
        border-color var(--duration-card) var(--ease-standard) !important;
}

.sz-cat-card:hover {
    transform: translateY(-2px) !important;
    box-shadow: var(--shadow-md) !important;
    border-color: var(--color-brand-primary) !important;
}

.sz-cat-card-media {
    width: 100% !important;
    aspect-ratio: 4 / 3 !important;
    overflow: hidden !important;
    background-color: var(--color-brand-almond) !important;
}

.sz-cat-card-media img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    margin: 0 !important;
    transition: transform var(--duration-media) var(--ease-standard) !important;
}

.sz-cat-card:hover .sz-cat-card-media img {
    transform: scale(1.04) !important;
}

.sz-cat-card-label {
    padding: 11px 10px !important;
    background-color: var(--color-white) !important;
    color: var(--color-brand-primary) !important;
    font-size: var(--text-body-sm) !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    text-align: center !important;
}

/* ==========================================================
   12. Floating Mobile Promo Banner & Floating WhatsApp (Sozo V1.2)
   ========================================================== */

.sz-mobile-cta-float {
    display: none !important;
    position: fixed !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 999999 !important;
    border-radius: 0 !important;
    overflow: visible !important;
    box-shadow: 0 -6px 24px rgba(23, 23, 21, 0.14) !important;
    background-color: var(--color-white) !important;
}

.sz-mobile-cta-link {
    display: block !important;
    line-height: 0 !important;
    overflow: hidden !important;
    background-color: var(--color-white) !important;
}

.sz-mobile-cta-link img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    margin: 0 !important;
}

.sz-mobile-cta-close {
    position: absolute !important;
    top: -18px !important;
    right: 12px !important;
    width: 36px !important;
    height: 36px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-text-primary) !important;
    color: var(--color-white) !important;
    border: 2px solid var(--color-white) !important;
    font-size: 20px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    padding: 0 !important;
    box-shadow: var(--shadow-md) !important;
    z-index: 2 !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-mobile-cta-close::after {
    content: "" !important;
    position: absolute !important;
    inset: -6px !important;
}

.sz-mobile-cta-close:hover {
    background-color: var(--color-brand-primary) !important;
}

.sz-mobile-cta-float.is-dismissed {
    display: none !important;
}

/* Floating WhatsApp Pill "Buat Jadwal" (Desktop selalu tampil; Mobile tampil setelah promo ditutup) */
.sz-custom-wa-float {
    position: fixed !important;
    bottom: 28px !important;
    right: 24px !important;
    z-index: 999998 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    min-height: 48px !important;
    padding: 0 22px !important;
    border: 2px solid var(--color-white) !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    box-shadow: var(--shadow-lg) !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transform: translateY(16px) !important;
    transition:
        opacity var(--duration-card) var(--ease-standard),
        visibility var(--duration-card) var(--ease-standard),
        transform var(--duration-card) var(--ease-standard),
        background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-custom-wa-float svg {
    flex-shrink: 0 !important;
    width: 18px !important;
    height: 18px !important;
}

.sz-custom-wa-float:hover {
    background-color: var(--color-primary-hover) !important;
    color: var(--color-text-on-primary) !important;
    transform: translateY(-1px) !important;
}

.sz-custom-wa-float.is-visible {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateY(0) !important;
}

@media (max-width: 768px) {
    .sz-custom-wa-float {
        bottom: 20px !important;
        right: 16px !important;
        min-height: 44px !important;
        padding: 0 18px !important;
        font-size: 13px !important;
    }
}

/* ==========================================================
   13. Accessibility Focus Rings
   ========================================================== */

.sz-single-wrapper a:focus-visible,
.sz-single-wrapper summary:focus-visible,
.sz-single-wrapper button:focus-visible,
.sz-related-section a:focus-visible,
.sz-related-section button:focus-visible,
.sz-mobile-cta-float button:focus-visible,
.sz-mobile-cta-float a:focus-visible,
.sz-custom-wa-float:focus-visible {
    outline: var(--focus-ring) !important;
    outline-offset: var(--focus-offset) !important;
}

/* ==========================================================
   14. Responsive Breakpoints (Sozo V1.2: 1024 / 768 / 480)
   ========================================================== */

/* Tablet: 769px – 1024px */
@media (max-width: 1024px) {
    .sz-single-wrapper {
        padding: var(--space-5) var(--container-pad) var(--space-8) !important;
    }

    .sz-single-wrapper:not(.sz-no-toc) .sz-single-header,
    .sz-single-wrapper:not(.sz-no-toc) .sz-single-hero-img {
        max-width: 100% !important;
    }

    .sz-single-wrapper.sz-no-toc .sz-single-header,
    .sz-single-wrapper.sz-no-toc .sz-single-hero-img {
        max-width: var(--sz-content-w) !important;
    }

    .sz-article-layout.sz-has-toc {
        grid-template-columns: 220px minmax(0, 1fr) !important;
        column-gap: var(--space-5) !important;
    }

    .sz-article-layout:not(.sz-has-toc) {
        max-width: var(--sz-content-w) !important;
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .sz-article-layout > .sz-side-sidebar {
        grid-column: 1 / -1 !important;
        margin-top: var(--space-4) !important;
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 20px !important;
        align-items: start !important;
    }

    .sz-card {
        flex: 0 0 calc((100% - 20px) / 2) !important;
    }

    .sz-rel-nav {
        top: 86px !important;
    }
}

/* Mobile: <= 768px (Compact editorial scale selaras Natural Farm mobile) */
@media (max-width: 768px) {
    .sz-single-wrapper,
    .sz-related-section {
        --container-pad: 16px;
    }

    .sz-single-wrapper {
        padding: 16px var(--container-pad) var(--space-7) !important;
    }

    .sz-single-header {
        margin-bottom: var(--space-4) !important;
    }

    .sz-breadcrumb {
        margin-bottom: 10px !important;
    }

    .sz-breadcrumb-list {
        font-size: 11.5px !important;
        gap: 6px !important;
    }

    .sz-single-meta-top {
        gap: 6px !important;
        margin-bottom: 10px !important;
        font-size: 11.5px !important;
    }

    .sz-single-meta-top .sz-cat-link {
        min-height: 24px !important;
        padding: 0 10px !important;
        font-size: 11px !important;
    }

    .sz-single-meta-top time,
    .sz-single-meta-top .sz-read-time {
        font-size: 11.5px !important;
    }

    .sz-single-wrapper .sz-single-title {
        font-size: 20px !important;
        line-height: 1.3 !important;
        margin-bottom: 10px !important;
    }

    .sz-editorial-byline {
        padding: 9px 12px !important;
    }

    .sz-byline-info {
        font-size: 11.5px !important;
        line-height: 1.5 !important;
    }

    .sz-byline-separator {
        display: none !important;
    }

    .sz-byline-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 2px !important;
    }

    .sz-single-wrapper .sz-single-hero-img {
        margin-bottom: var(--space-4) !important;
    }

    .sz-single-hero-inner {
        border-radius: var(--radius-md) !important;
    }

    .sz-single-hero-img img {
        max-height: none !important;
    }

    .sz-article-layout,
    .sz-article-layout.sz-has-toc,
    .sz-article-layout:not(.sz-has-toc) {
        grid-template-columns: minmax(0, 1fr) !important;
        row-gap: var(--space-4) !important;
    }

    /* Mobile TOC: ringkas & terlipat default seperti Natural Farm */
    .sz-toc-sidebar {
        position: static !important;
        top: auto !important;
        margin: 0 !important;
    }

    .sz-toc-details {
        border-radius: var(--radius-md) !important;
    }

    .sz-toc-summary {
        min-height: 40px !important;
        padding: 8px 14px !important;
        background-color: var(--color-white) !important;
        font-size: 13px !important;
    }

    .sz-toc-list {
        max-height: none !important;
        overflow-y: visible !important;
        background-color: var(--color-surface-warm) !important;
    }

    .sz-toc-item a {
        font-size: 12.5px !important;
        padding: 6px 10px !important;
    }

    .sz-toc-item.sz-toc-level-3 a {
        font-size: 12px !important;
    }

    /* Tipografi body mobile compact (Poppins 14px ≈ optik Mulish 16px Natural Farm) */
    .sz-single-content,
    .sz-single-content p,
    .sz-single-content li {
        font-size: var(--text-body-sm) !important;
        line-height: 1.62 !important;
    }

    .sz-single-content p {
        margin-bottom: 14px !important;
    }

    .sz-single-content ul,
    .sz-single-content ol {
        margin-bottom: 14px !important;
        padding-left: 20px !important;
    }

    .sz-single-content li {
        margin-bottom: 4px !important;
    }

    .sz-single-content h2 {
        font-size: 17.5px !important;
        line-height: 1.35 !important;
        margin: 24px 0 var(--space-2) 0 !important;
        scroll-margin-top: 96px !important;
    }

    .sz-single-content h3 {
        font-size: 15.5px !important;
        line-height: 1.38 !important;
        margin: 18px 0 6px 0 !important;
        scroll-margin-top: 96px !important;
    }

    .sz-single-content h4,
    .sz-single-content h5,
    .sz-single-content h6 {
        font-size: 14.5px !important;
        margin: 16px 0 6px 0 !important;
    }

    .sz-single-content blockquote {
        margin: 18px 0 !important;
        padding: 12px 14px !important;
        font-size: var(--text-body-sm) !important;
        line-height: 1.6 !important;
    }

    .sz-single-content img,
    .sz-single-content figure:not(.wp-block-table) {
        margin: 18px auto !important;
    }

    /* Mobile Table: Compact scrollable Sozo table */
    .sz-single-content figure.wp-block-table,
    .sz-single-content .sz-table-box {
        margin: 18px 0 !important;
    }

    .sz-single-content figure.wp-block-table .sz-table-box {
        margin: 0 !important;
    }

    .sz-single-content .sz-table-box::after {
        content: "Geser tabel ke samping →" !important;
        display: block !important;
        margin-top: 5px !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        line-height: 1.4 !important;
        color: var(--color-text-muted) !important;
        text-align: right !important;
    }

    .sz-single-content .sz-table-scroll-wrap table {
        width: max-content !important;
        min-width: 100% !important;
        font-size: 12.5px !important;
        line-height: 1.48 !important;
    }

    .sz-single-content th,
    .sz-single-content thead th,
    .sz-single-content thead td,
    .sz-single-content tr.sz-tr-header td,
    .sz-single-content tr.sz-tr-header th {
        padding: 9px 11px !important;
        font-size: 12px !important;
        line-height: 1.35 !important;
        min-width: 108px !important;
        max-width: 175px !important;
    }

    .sz-single-content td {
        padding: 9px 11px !important;
        font-size: 12.5px !important;
        line-height: 1.48 !important;
        min-width: 108px !important;
        max-width: 185px !important;
    }

    .sz-single-content tbody tr:not(.sz-tr-header) td:first-child,
    .sz-single-content th:first-child,
    .sz-single-content thead td:first-child,
    .sz-single-content tr.sz-tr-header td:first-child {
        min-width: 96px !important;
        max-width: 135px !important;
    }

    .sz-references-accordion summary {
        padding: 12px 14px !important;
        font-size: 13.5px !important;
    }

    .sz-references-accordion ol {
        font-size: 12.5px !important;
    }

    .sz-post-tags a {
        min-height: 28px !important;
        padding: 0 12px !important;
        font-size: 12px !important;
    }

    .sz-trust-panel {
        grid-template-columns: minmax(0, 1fr) !important;
        margin-top: var(--space-6) !important;
        padding: 18px 16px !important;
        gap: 18px !important;
    }

    .sz-trust-panel::after {
        display: none !important;
    }

    .sz-trust-col + .sz-trust-col {
        padding-top: 18px !important;
        border-top: 1px solid var(--color-border) !important;
    }

    .sz-trust-profile-info h3 {
        font-size: 14.5px !important;
    }

    .sz-trust-profile-info p,
    .sz-profile-link {
        font-size: 12.5px !important;
    }

    .sz-article-layout > .sz-side-sidebar {
        display: flex !important;
        flex-direction: column !important;
        gap: 16px !important;
        margin-top: var(--space-2) !important;
    }

    .sz-cta-banner {
        padding: 20px 16px !important;
    }

    .sz-cta-banner-title {
        font-size: 15px !important;
    }

    .sz-cta-banner-text {
        font-size: 12.5px !important;
    }

    .sz-cta-banner-button {
        min-height: 44px !important;
        font-size: 13px !important;
    }

    .sz-sidebar-promo-banner {
        max-width: 300px !important;
        width: 100% !important;
        margin: 0 auto !important;
    }

    .sz-related-section {
        padding: var(--space-6) var(--container-pad) 92px !important;
    }

    .sz-related-header,
    .sz-cat-header {
        padding-bottom: 10px !important;
        margin-bottom: var(--space-4) !important;
    }

    .sz-related-container h2 {
        font-size: 17.5px !important;
    }

    .sz-rel-nav {
        display: none !important;
    }

    .sz-article-grid {
        gap: 14px !important;
    }

    .sz-card {
        flex: 0 0 80% !important;
    }

    .sz-card-body {
        padding: 10px 0 0 0 !important;
    }

    .sz-card-cat {
        font-size: 10.5px !important;
        padding: 2px 8px !important;
        margin-bottom: 6px !important;
    }

    .sz-card-body h3 {
        font-size: 14px !important;
        margin-bottom: 6px !important;
    }

    .sz-meta {
        font-size: 11.5px !important;
    }

    .sz-cat-section {
        margin-top: var(--space-6) !important;
    }

    .sz-cat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
    }

    .sz-cat-card-label {
        padding: 9px 8px !important;
        font-size: 13px !important;
    }

    .sz-mobile-cta-float.is-visible {
        display: block !important;
        animation: sz-mobile-cta-in 260ms ease-out;
    }
}

@media (max-width: 480px) {
    .sz-single-wrapper .sz-single-title {
        font-size: 19px !important;
    }
}

@keyframes sz-mobile-cta-in {
    from {
        transform: translateY(100%);
    }
    to {
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .sz-single-wrapper,
    .sz-related-section,
    .sz-mobile-cta-float,
    .sz-custom-wa-float {
        --duration-fast: 0ms;
        --duration-card: 0ms;
        --duration-media: 0ms;
    }

    .sz-card:hover,
    .sz-card:hover .sz-card-img img,
    .sz-cat-card:hover,
    .sz-cat-card:hover .sz-cat-card-media img,
    .sz-rel-nav:hover,
    .sz-sidebar-promo-banner:hover,
    .sz-sidebar-promo-banner:hover .sz-sidebar-promo-link img,
    .sz-cta-banner-button:hover,
    .sz-custom-wa-float:hover {
        transform: none !important;
    }

    .sz-mobile-cta-float.is-visible {
        animation: none !important;
    }
}
</style>
        <?php
    }
}

/**
 * ==========================================================
 * 1C. Unescape inline formatting tags yang ter-escape di editor
 *     (mis. copy-paste <strong>...</strong> ke Visual Editor
 *     Gutenberg sehingga tersimpan sebagai &lt;strong&gt;...&lt;/strong&gt;)
 * ==========================================================
 */
if (!function_exists('sz_unescape_inline_formatting_tags')) {
    function sz_unescape_inline_formatting_tags($html) {
        if (!is_string($html) || strpos($html, '&lt;') === false) {
            return $html;
        }

        $parts = preg_split(
            '/(<pre\b[^>]*>.*?<\/pre>|<code\b[^>]*>.*?<\/code>|<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>)/is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $idx => $part) {
            if ($idx % 2 === 1) {
                continue;
            }

            while (true) {
                $replaced = preg_replace(
                    '/&lt;(strong|b|em|i)&gt;(.*?)&lt;\/\1&gt;/is',
                    '<$1>$2</$1>',
                    $part
                );

                if ($replaced === null || $replaced === $part) {
                    break;
                }

                $part = $replaced;
            }

            $parts[$idx] = $part;
        }

        return implode('', $parts);
    }
}

/**
 * ==========================================================
 * 2. Generate TOC and inject heading IDs
 * ==========================================================
 */
if (!function_exists('sz_generate_toc_and_inject_ids')) {
    function sz_generate_toc_and_inject_ids($html_content) {
        $toc_items = array();

        if (trim((string) $html_content) === '' || !class_exists('DOMDocument')) {
            return array($html_content, $toc_items);
        }

        $dom = new DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div>' . $html_content . '</div>');
        libxml_clear_errors();

        $xpath    = new DOMXPath($dom);
        $headings = $xpath->query('//h2 | //h3');

        $used_slugs = array();

        foreach ($headings as $heading) {
            $text = trim($heading->textContent);

            if ($text === '') {
                continue;
            }

            $existing_id = $heading->getAttribute('id');
            $slug        = $existing_id !== '' ? sanitize_title($existing_id) : sanitize_title($text);

            if ($slug === '') {
                $slug = 'section';
            }

            $base_slug = $slug;
            $i         = 2;

            while (in_array($slug, $used_slugs, true)) {
                $slug = $base_slug . '-' . $i;
                $i++;
            }

            $used_slugs[] = $slug;

            $heading->setAttribute('id', $slug);

            $toc_items[] = array(
                'id'    => $slug,
                'text'  => $text,
                'level' => (strtolower($heading->tagName) === 'h3') ? 3 : 2,
            );
        }

        // Enhance tabel artikel: deteksi header Classic Editor & bungkus scroll container rapi
        sz_enhance_dom_tables($dom, $xpath);

        $wrapper = $dom->getElementsByTagName('div')->item(0);

        if (!$wrapper) {
            return array($html_content, $toc_items);
        }

        $new_html = '';

        foreach ($wrapper->childNodes as $child) {
            $new_html .= $dom->saveHTML($child);
        }

        return array($new_html, $toc_items);
    }
}

/**
 * ==========================================================
 * 2A. Enhance article tables for brand styling & compact horizontal scroll
 *     - Tabel Classic Editor tanpa <thead> yang baris pertamanya seluruhnya
 *       <th> atau bold penuh (<td><strong>...</strong></td>): otomatis
 *       ditandai class sz-tr-header agar header ikut Resolution Blue.
 *     - Setiap <table> dibungkus .sz-table-box > .sz-table-scroll-wrap
 *       supaya di mobile tetap tampil sebagai tabel kompak yang bisa
 *       di-scroll mulus ke samping dengan petunjuk scroll yang diam di tempat.
 * ==========================================================
 */
if (!function_exists('sz_enhance_dom_tables')) {
    function sz_enhance_dom_tables($dom, $xpath) {
        $tables = $xpath->query('//table');
        if (!$tables || $tables->length === 0) {
            return;
        }

        $table_list = array();
        foreach ($tables as $t) {
            $table_list[] = $t;
        }

        foreach ($table_list as $table) {
            $thead_row = $xpath->query('./thead/tr[1]', $table)->item(0);

            if (!$thead_row) {
                $first_row = $xpath->query('./tbody/tr[1]', $table)->item(0);
                if (!$first_row) {
                    $first_row = $xpath->query('./tr[1]', $table)->item(0);
                }

                if ($first_row) {
                    $first_cells = $xpath->query('./th | ./td', $first_row);
                    $all_th      = ($first_cells && $first_cells->length >= 2);
                    $all_bold    = ($first_cells && $first_cells->length >= 2);

                    if ($first_cells) {
                        foreach ($first_cells as $fc) {
                            $tag = strtolower($fc->tagName);
                            if ($tag !== 'th') {
                                $all_th = false;
                            }

                            $full_text = trim(preg_replace('/\s+/u', ' ', $fc->textContent));
                            if ($full_text === '') {
                                continue;
                            }

                            if ($tag !== 'th') {
                                $bold_nodes = $xpath->query('.//strong | .//b', $fc);
                                $bold_text  = '';
                                if ($bold_nodes) {
                                    foreach ($bold_nodes as $bn) {
                                        $bold_text .= ' ' . $bn->textContent;
                                    }
                                }
                                $bold_text = trim(preg_replace('/\s+/u', ' ', $bold_text));
                                if ($bold_text !== $full_text) {
                                    $all_bold = false;
                                }
                            }
                        }
                    }

                    if ($all_th || $all_bold) {
                        $row_class = trim($first_row->getAttribute('class'));
                        $first_row->setAttribute('class', trim($row_class . ' sz-tr-header'));
                    }
                }
            }

            $parent       = $table->parentNode;
            $parent_class = ($parent instanceof DOMElement) ? $parent->getAttribute('class') : '';

            if ($parent && strpos($parent_class, 'sz-table-scroll-wrap') === false) {
                $box = $dom->createElement('div');
                $box->setAttribute('class', 'sz-table-box');

                $scroll_wrap = $dom->createElement('div');
                $scroll_wrap->setAttribute('class', 'sz-table-scroll-wrap');

                $parent->insertBefore($box, $table);
                $box->appendChild($scroll_wrap);
                $scroll_wrap->appendChild($table);
            }
        }
    }
}

/**
 * ==========================================================
 * 2B. Reviewer meta helper — ambil custom field per post dengan fallback
 *
 * Custom fields (semua optional, set per post di panel Custom Fields):
 *   sozo_reviewer_key           -> pilih dari registry: 'elisabeth' | 'gesha' | 'audi' | 'putri' | 'syerli'
 *   sozo_reviewer_display_name  -> override nama UI (byline + trust panel)
 *   sozo_reviewer_display_url   -> override link UI
 *   sozo_reviewer_display_role  -> override jabatan/judul di UI
 *   sozo_reviewer_schema_name   -> override nama + gelar untuk JSON-LD
 *   sozo_reviewer_schema_url    -> override URL profile untuk JSON-LD
 *   sozo_reviewer_schema_role   -> override jobTitle untuk JSON-LD
 * ==========================================================
 */
if (!function_exists('sz_reviewer_meta')) {
    function sz_reviewer_meta($post_id, $key, $fallback) {
        $val = trim((string) get_post_meta($post_id, $key, true));
        return $val !== '' ? $val : $fallback;
    }
}

/**
 * ==========================================================
 * 2C. Reviewers registry — dokter yang tersedia sebagai reviewer
 * ==========================================================
 */
if (!function_exists('sz_get_reviewers_registry')) {
    function sz_get_reviewers_registry() {
        return array(
            'elisabeth' => array(
                'display_name' => 'dr. Elisabeth Ryan, Sp.D.V.E',
                'display_url'  => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/elisabeth-ryan/',
                'display_role' => 'Dermatologi, Venereologi, & Estetika',
                'schema_name'  => 'dr. Elisabeth Ryan, Sp.D.V.E',
                'schema_url'   => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/elisabeth-ryan/',
                'schema_role'  => 'Dermatologi, Venereologi, & Estetika',
                'expertise'    => array('Trikoskopi', 'Bedah Kulit', 'Estetika Medis'),
                'image_url'    => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr-eli.webp',
                'credentials'  => array(
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'license',
                        'name'               => 'Surat Tanda Registrasi (STR)',
                        'identifier'         => 'STRUI00001652595312',
                        'recognizedBy'       => array(
                            '@type' => 'Organization',
                            'name'  => 'Konsil Kedokteran Indonesia',
                        ),
                    ),
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'degree',
                        'name'               => 'Spesialis Kulit dan Kelamin (Sp.DVE)',
                        'recognizedBy'       => array(
                            '@type' => 'Organization',
                            'name'  => 'Universitas Indonesia',
                            'url'   => 'https://www.ui.ac.id/',
                        ),
                    ),
                ),
                'alumni' => array(
                    array('@type' => 'CollegeOrUniversity', 'name' => 'Universitas Kristen Krida Wacana',         'url' => 'https://www.ukrida.ac.id/'),
                    array('@type' => 'CollegeOrUniversity', 'name' => 'Research Institute for Tropical Medicine', 'url' => 'https://www.ritm.gov.ph/'),
                    array('@type' => 'CollegeOrUniversity', 'name' => 'Medical University of Warsaw',             'url' => 'https://www.wum.edu.pl/'),
                    array('@type' => 'CollegeOrUniversity', 'name' => 'Universitas Indonesia',                    'url' => 'https://www.ui.ac.id/'),
                ),
            ),
            'gesha' => array(
                'display_name' => 'dr. Gesha Kautzar Putri, M.Biomed (AAM)',
                'display_url'  => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/gesha-kautzar-putri/',
                'display_role' => 'Anti-Aging & Estetika',
                'schema_name'  => 'dr. Gesha Kautzar Putri, M.Biomed (AAM)',
                'schema_url'   => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/gesha-kautzar-putri/',
                'schema_role'  => 'Anti-Aging & Estetika',
                'expertise'    => array('Botox', 'Threadlift', 'Filler', 'Laser', 'Skinbooster'),
                'image_url'    => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr.-Gesha-Kautzar-Putri-M.Biomed-AAM.webp',
                'credentials'  => array(
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'license',
                        'name'               => 'Surat Tanda Registrasi (STR)',
                        'identifier'         => 'KT00000123255767',
                        'recognizedBy'       => array(
                            '@type' => 'Organization',
                            'name'  => 'Konsil Kedokteran Indonesia',
                        ),
                    ),
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'degree',
                        'name'               => 'Magister Biomedis Anti-Aging Medicine (M.Biomed AAM)',
                    ),
                ),
                'alumni' => array(),
            ),
            'audi' => array(
                'display_name' => 'dr. Audi Sugiharto, Sp.D.V.E',
                'display_url'  => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/audi-sugiharto/',
                'display_role' => 'Dermatologi, Venereologi, & Estetika',
                'schema_name'  => 'dr. Audi Sugiharto, Sp.D.V.E',
                'schema_url'   => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/audi-sugiharto/',
                'schema_role'  => 'Dermatologi, Venereologi, & Estetika',
                'expertise'    => array('Bedah Kulit', 'Bedah Kecantikan', 'Estetika Medis'),
                'image_url'    => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr.-Audi-Sugiharto-Sp.D.V.E.webp',
                'credentials'  => array(
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'license',
                        'name'               => 'Surat Tanda Registrasi (STR)',
                        'identifier'         => 'VP00000073538568',
                        'recognizedBy'       => array(
                            '@type' => 'Organization',
                            'name'  => 'Konsil Kedokteran Indonesia',
                        ),
                    ),
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'degree',
                        'name'               => 'Spesialis Kulit dan Kelamin (Sp.D.V.E)',
                    ),
                ),
                'alumni' => array(),
            ),
            'putri' => array(
                'display_name' => 'dr. Putri Rizkya',
                'display_url'  => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/dr-rr-putri-rizkya/',
                'display_role' => 'Anti-Aging & Estetika',
                'schema_name'  => 'dr. RR. Putri Rizkya',
                'schema_url'   => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/dr-rr-putri-rizkya/',
                'schema_role'  => 'Anti-Aging & Estetika',
                'expertise'    => array('Injeksi', 'Kontur Wajah', 'Laser', 'Skin Booster'),
                'image_url'    => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dokter-putri.webp',
                'credentials'  => array(),
                'alumni'       => array(
                    array(
                        '@type' => 'CollegeOrUniversity',
                        'name'  => 'Universitas Hang Tuah, Surabaya',
                    ),
                ),
            ),
            'syerli' => array(
                'display_name' => 'dr. Syerli Rahmadeni',
                'display_url'  => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/dr-syerli-rahmadeni/',
                'display_role' => 'Anti-Aging & Estetika',
                'schema_name'  => 'dr. Syerli Rahmadeni',
                'schema_url'   => 'https://sozoskinclinic.com/tim-dokter-sozo-skin/dr-syerli-rahmadeni/',
                'schema_role'  => 'Anti-Aging & Estetika',
                'expertise'    => array('Estetika Wajah', 'Peremajaan', 'Kontur Wajah'),
                'image_url'    => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr-sherly.webp',
                'credentials'  => array(
                    array(
                        '@type'              => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'license',
                        'name'               => 'Surat Tanda Registrasi (STR)',
                        'identifier'         => '1321100222169296',
                        'recognizedBy'       => array(
                            '@type' => 'Organization',
                            'name'  => 'Konsil Kedokteran Indonesia',
                        ),
                    ),
                ),
                'alumni'       => array(
                    array(
                        '@type' => 'CollegeOrUniversity',
                        'name'  => 'Universitas Baiturrahmah, Padang',
                    ),
                ),
            ),
        );
    }
}

/**
 * ==========================================================
 * 2D. Reviewer meta box — dropdown UI di post editor
 * ==========================================================
 */
if (!function_exists('sz_add_reviewer_meta_box')) {
    add_action('add_meta_boxes', 'sz_add_reviewer_meta_box');

    function sz_add_reviewer_meta_box() {
        add_meta_box(
            'sz_reviewer_meta',
            'Peninjau Medis',
            'sz_render_reviewer_meta_box',
            'post',
            'side',
            'high'
        );
    }
}

if (!function_exists('sz_render_reviewer_meta_box')) {
    function sz_render_reviewer_meta_box($post) {
        wp_nonce_field('sz_save_reviewer', 'sz_reviewer_nonce');

        $current_key = (string) get_post_meta($post->ID, 'sozo_reviewer_key', true);
        $registry    = sz_get_reviewers_registry();
        ?>
        <label for="sozo_reviewer_key" style="display:block; margin:0 0 6px; font-weight:600;">
            Pilih Dokter Reviewer:
        </label>

        <select name="sozo_reviewer_key" id="sozo_reviewer_key" style="width:100%;">
            <option value="">— Default (Tim Medis) —</option>

            <?php foreach ($registry as $key => $doc) : ?>
                <option value="<?php echo esc_attr($key); ?>" <?php selected($current_key, $key); ?>>
                    <?php echo esc_html($doc['display_name']); ?> — <?php echo esc_html($doc['display_role']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p class="description" style="margin-top:10px;">
            Byline &amp; panel peninjau medis otomatis ter-update sesuai pilihan.
        </p>

        <details style="margin-top:10px; font-size:12px; color:#666;">
            <summary style="cursor:pointer;">Atau isi manual via Custom Fields</summary>
            <p style="margin-top:6px;">
                Name: <code>sozo_reviewer_key</code><br>
                Value: <code>elisabeth</code> / <code>gesha</code> / <code>audi</code> / <code>putri</code> / <code>syerli</code>
            </p>
        </details>
        <?php
    }
}

if (!function_exists('sz_save_reviewer_meta_box')) {
    add_action('save_post_post', 'sz_save_reviewer_meta_box');

    function sz_save_reviewer_meta_box($post_id) {
        if (!isset($_POST['sz_reviewer_nonce']) || !wp_verify_nonce($_POST['sz_reviewer_nonce'], 'sz_save_reviewer')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (wp_is_post_revision($post_id)) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $registry_keys = array_keys(sz_get_reviewers_registry());
        $submitted     = isset($_POST['sozo_reviewer_key']) ? sanitize_key($_POST['sozo_reviewer_key']) : '';

        if ($submitted !== '' && !in_array($submitted, $registry_keys, true)) {
            return;
        }

        if ($submitted === '') {
            delete_post_meta($post_id, 'sozo_reviewer_key');
        } else {
            update_post_meta($post_id, 'sozo_reviewer_key', $submitted);
        }
    }
}

/**
 * ==========================================================
 * 3. Shortcode [sozoskin_single]
 * ==========================================================
 */
if (!function_exists('sz_single_post_shortcode')) {
    add_shortcode('sozoskin_single', 'sz_single_post_shortcode');

    function sz_single_post_shortcode() {
        if (!is_singular('post')) {
            return '<p style="text-align:center;">Shortcode ini khusus untuk halaman Single Post.</p>';
        }

        ob_start();

        // Fallback cetak CSS kalau wp_head belum memanggil (mis. Elementor preview)
        sz_single_print_styles();

        $post_id   = get_the_ID();
        $permalink = get_permalink($post_id);

        /**
         * ======================================================
         * Article data
         * ======================================================
         */
        $categories = get_the_category($post_id);
        $cat_name   = !empty($categories) ? $categories[0]->name : 'Artikel';
        $cat_link   = !empty($categories) ? get_category_link($categories[0]->term_id) : home_url('/artikel/');

        $post_title = get_the_title($post_id);

        $content_raw   = get_post_field('post_content', $post_id);
        $content_plain = wp_strip_all_tags(strip_shortcodes($content_raw));

        if (has_excerpt($post_id)) {
            $description = wp_strip_all_tags(get_the_excerpt($post_id));
        } else {
            $description = wp_trim_words($content_plain, 28, '...');
        }

        preg_match_all('/\p{L}+/u', $content_plain, $matches);
        $word_count   = isset($matches[0]) ? count($matches[0]) : 0;
        $reading_time = max(1, (int) ceil($word_count / 200));

        $date_published_iso     = get_the_date('c', $post_id);
        $date_modified_iso      = get_the_modified_date('c', $post_id);
        $date_published_display = get_the_date('j F Y', $post_id);
        $date_modified_display  = get_the_modified_date('j F Y', $post_id);

        /**
         * ======================================================
         * Featured image
         * ======================================================
         */
        $thumb_id   = get_post_thumbnail_id($post_id);
        $thumb_data = $thumb_id ? wp_get_attachment_image_src($thumb_id, 'full') : false;
        $thumb_url  = $thumb_data ? $thumb_data[0] : '';

        /**
         * ======================================================
         * Content + TOC
         * ======================================================
         */
        $content_html = apply_filters('the_content', get_the_content(null, false, $post_id));
        $content_html = sz_unescape_inline_formatting_tags($content_html);
        list($content_html, $toc_items) = sz_generate_toc_and_inject_ids($content_html);
        $has_toc = count($toc_items) >= 2;

        /**
         * ======================================================
         * Author and reviewer data
         * ======================================================
         */
        $post_author_id = (int) get_post_field('post_author', $post_id);
        $author_name    = get_the_author_meta('display_name', $post_author_id);
        if (empty($author_name)) {
            $author_name = 'Tim Editorial Sozo Skin Clinic';
        }

        $author_url = get_author_posts_url($post_author_id);
        if (empty($author_url)) {
            $author_url = home_url('/editorial-board/');
        }

        $author_avatar = get_avatar_url($post_author_id, array('size' => 112));
        if (empty($author_avatar)) {
            $author_avatar = 'https://sozoskinclinic.com/wp-content/uploads/2026/04/sozologo.avif';
        }

        $author_role = get_the_author_meta('job_title', $post_author_id);
        if (empty($author_role)) {
            $author_role = 'Medical Content Specialist';
        }

        $reviewers_registry = sz_get_reviewers_registry();
        $reviewer_key       = trim((string) get_post_meta($post_id, 'sozo_reviewer_key', true));

        if ($reviewer_key !== '' && isset($reviewers_registry[$reviewer_key])) {
            $r = $reviewers_registry[$reviewer_key];

            $reviewer_display_name = sz_reviewer_meta($post_id, 'sozo_reviewer_display_name', $r['display_name']);
            $reviewer_display_url  = sz_reviewer_meta($post_id, 'sozo_reviewer_display_url',  $r['display_url']);
            $reviewer_display_role = sz_reviewer_meta($post_id, 'sozo_reviewer_display_role', $r['display_role']);
            $reviewer_image_url    = sz_reviewer_meta($post_id, 'sozo_reviewer_image_url',    $r['image_url']);
        } else {
            $reviewer_display_name = sz_reviewer_meta($post_id, 'sozo_reviewer_display_name', 'Tim Medis Sozo Skin Clinic');
            $reviewer_display_url  = sz_reviewer_meta($post_id, 'sozo_reviewer_display_url',  home_url('/editorial-board/'));
            $reviewer_display_role = sz_reviewer_meta($post_id, 'sozo_reviewer_display_role', 'Medical Reviewer');
            $reviewer_image_url    = sz_reviewer_meta($post_id, 'sozo_reviewer_image_url',    'https://sozoskinclinic.com/wp-content/uploads/2026/04/sozologo.avif');
        }

        $reviewer_profile_label = (strpos($reviewer_display_url, '/tim-dokter-sozo-skin/') !== false)
            ? 'Lihat Profil Dokter'
            : 'Lihat Standar Editorial';

        $last_reviewed_raw = trim((string) get_post_meta($post_id, 'sozo_last_reviewed', true));

        if ($last_reviewed_raw !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $last_reviewed_raw)) {
            $last_reviewed_display = date_i18n('j F Y', strtotime($last_reviewed_raw));
        } else {
            $last_reviewed_display = $date_modified_display;
        }

        /**
         * ======================================================
         * References (custom field: sozo_references, one URL per line)
         * ======================================================
         */
        $references_raw = trim((string) get_post_meta($post_id, 'sozo_references', true));
        $references     = array();

        if ($references_raw !== '') {
            $reference_lines = preg_split('/\r\n|\r|\n/', $references_raw);

            foreach ($reference_lines as $line) {
                $line = trim($line);

                if ($line !== '' && filter_var($line, FILTER_VALIDATE_URL)) {
                    $references[] = esc_url_raw($line);
                }
            }
        }

        /**
         * ======================================================
         * Related posts query (ambil hingga 6 artikel untuk carousel)
         * ======================================================
         */
        $related_posts = get_posts(array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'category__in'        => wp_get_post_categories($post_id),
            'post__not_in'        => array($post_id),
            'posts_per_page'      => 6,
            'ignore_sticky_posts' => true,
        ));

        if (count($related_posts) < 3) {
            $exclude_ids = array($post_id);
            foreach ($related_posts as $rp) {
                $exclude_ids[] = $rp->ID;
            }
            $fallback_posts = get_posts(array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'post__not_in'        => $exclude_ids,
                'posts_per_page'      => 6 - count($related_posts),
                'ignore_sticky_posts' => true,
            ));
            $related_posts = array_merge($related_posts, $fallback_posts);
        }

        /**
         * ======================================================
         * Kategori Artikel (Acne, Slimming, Hair, Skin)
         * Ganti URL gambar di bawah jika ingin memakai ilustrasi khusus.
         * ======================================================
         */
        $article_categories = array(
            array(
                'slug'  => 'acne',
                'label' => 'Acne',
                'img'   => 'https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/Landing-Page-Refreshment-Facial-Treatment_Acne-Clear-Facial.webp',
            ),
            array(
                'slug'  => 'slimming',
                'label' => 'Slimming',
                'img'   => 'https://asset.sozoskinclinic.com/wp-content/uploads/2025/08/DSC05449-edit-RF-Body-sozo-signature-1.webp',
            ),
            array(
                'slug'  => 'hair',
                'label' => 'Hair',
                'img'   => 'https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/Landing-Page-Hair_Hair-Grow-Booster-1.webp',
            ),
            array(
                'slug'  => 'skin',
                'label' => 'Skin',
                'img'   => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/LP-Facial-Terdekat-V2-Hero-Image.webp',
            ),
        );

        /**
         * ======================================================
         * Sidebar kanan: CTA Banner + Artikel Terbaru + Promo
         * ======================================================
         */
        $sidebar_cta_heading     = 'Ada Pertanyaan Seputar Kulitmu?';
        $sidebar_cta_text        = 'Konsultasikan langsung dengan tim kami, gratis dan tanpa antre.';
        $sidebar_cta_button_text = 'Konsultasi Sekarang';
        $sidebar_cta_button_url  = 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skin%20di%20Sozo%20%5Bsrc%3ABLOG-Skin%5D';
        $sidebar_promo_img_url   = 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/cicilan0.webp';
        $sidebar_promo_img_alt   = 'Promo Cicilan 0% Sozo Skin Clinic';

        $sidebar_recent_query = new WP_Query(array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => 3,
            'post__not_in'        => array($post_id),
            'orderby'             => 'date',
            'order'               => 'DESC',
            'no_found_rows'       => true,
            'ignore_sticky_posts' => true,
        ));

        $tags = get_the_tags($post_id);
        ?>

        <main class="sz-single-wrapper<?php echo $has_toc ? '' : ' sz-no-toc'; ?>" id="post-<?php echo esc_attr($post_id); ?>">

            <header class="sz-single-header">
                <div class="sz-single-header-inner">

                    <nav class="sz-breadcrumb" aria-label="Breadcrumb">
                        <ol class="sz-breadcrumb-list">
                            <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
                            <li><a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($cat_name); ?></a></li>
                        </ol>
                    </nav>

                    <div class="sz-single-meta-top">
                        <a href="<?php echo esc_url($cat_link); ?>" class="sz-cat-link">
                            <?php echo esc_html($cat_name); ?>
                        </a>
                        <span class="sz-dot" aria-hidden="true">&bull;</span>
                        <time datetime="<?php echo esc_attr($date_published_iso); ?>">
                            <?php echo esc_html($date_published_display); ?>
                        </time>
                        <span class="sz-dot" aria-hidden="true">&bull;</span>
                        <span class="sz-read-time">
                            <?php echo esc_html($reading_time); ?> mnt baca
                        </span>
                    </div>

                    <h1 class="sz-single-title">
                        <?php echo esc_html($post_title); ?>
                    </h1>

                    <div class="sz-editorial-byline" aria-label="Informasi Editorial">
                        <div class="sz-byline-info">
                            <div class="sz-byline-row">
                                <span class="sz-byline-item">
                                    Ditulis oleh
                                    <a href="<?php echo esc_url($author_url); ?>">
                                        <?php echo esc_html($author_name); ?>
                                    </a>
                                </span>

                                <span class="sz-byline-separator" aria-hidden="true">&middot;</span>

                                <span class="sz-byline-item">
                                    <span class="sz-byline-check" aria-hidden="true">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                            <polyline points="22 4 12 14.01 9 11.01"/>
                                        </svg>
                                    </span>
                                    Ditinjau medis oleh
                                    <a href="<?php echo esc_url($reviewer_display_url); ?>">
                                        <?php echo esc_html($reviewer_display_name); ?>
                                    </a>
                                </span>

                                <span class="sz-byline-separator" aria-hidden="true">&middot;</span>

                                <span class="sz-byline-item sz-byline-updated">
                                    Diperbarui <?php echo esc_html($last_reviewed_display); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            <?php if ($thumb_id && $thumb_url) : ?>
                <figure class="sz-single-hero-img">
                    <div class="sz-single-hero-inner">
                        <?php
                        echo wp_get_attachment_image(
                            $thumb_id,
                            'full',
                            false,
                            array(
                                'alt'           => $post_title,
                                'fetchpriority' => 'high',
                                'decoding'      => 'async',
                                'data-no-lazy'  => '1',
                                'class'         => 'skip-lazy',
                                'sizes'         => '(min-width: 768px) 740px, 100vw',
                            )
                        );
                        ?>
                    </div>
                </figure>
            <?php endif; ?>

            <div class="sz-article-layout<?php echo $has_toc ? ' sz-has-toc' : ''; ?>">

                <?php if ($has_toc) : ?>
                    <aside class="sz-toc-sidebar">
                        <nav class="sz-toc" aria-label="Daftar Isi Artikel">
                            <details class="sz-toc-details" open>
                                <summary class="sz-toc-summary">
                                    <span class="sz-toc-icon" aria-hidden="true">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="8" y1="6" x2="21" y2="6"/>
                                            <line x1="8" y1="12" x2="21" y2="12"/>
                                            <line x1="8" y1="18" x2="21" y2="18"/>
                                            <line x1="3" y1="6" x2="3.01" y2="6"/>
                                            <line x1="3" y1="12" x2="3.01" y2="12"/>
                                            <line x1="3" y1="18" x2="3.01" y2="18"/>
                                        </svg>
                                    </span>
                                    <span>Daftar Isi</span>
                                </summary>

                                <ol class="sz-toc-list">
                                    <?php foreach ($toc_items as $item) : ?>
                                        <li class="sz-toc-item sz-toc-level-<?php echo esc_attr($item['level']); ?>">
                                            <a href="#<?php echo esc_attr($item['id']); ?>">
                                                <?php echo esc_html($item['text']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </details>
                        </nav>
                    </aside>
                <?php endif; ?>

                <article class="sz-single-article">
                    <div class="sz-single-content">
                        <?php echo $content_html; ?>
                    </div>

                    <?php if (!empty($references)) : ?>
                        <details class="sz-references-accordion">
                            <summary>
                                Sumber Referensi Medis
                                <span><?php echo esc_html(count($references)); ?></span>
                            </summary>

                            <ol>
                                <?php foreach ($references as $reference_url) : ?>
                                    <li>
                                        <a href="<?php echo esc_url($reference_url); ?>" target="_blank" rel="nofollow noopener">
                                            <?php echo esc_html($reference_url); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </details>
                    <?php endif; ?>

                    <?php if ($tags && !is_wp_error($tags)) : ?>
                        <div class="sz-post-tags" aria-label="Tag Artikel">
                            <?php
                            foreach ($tags as $tag) {
                                echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">#' . esc_html($tag->name) . '</a>';
                            }
                            ?>
                        </div>
                    <?php endif; ?>

                    <aside class="sz-trust-panel" aria-label="Tim Editorial Kami">
                        <div class="sz-trust-col">
                            <h4>Penulis Artikel</h4>

                            <div class="sz-trust-profile">
                                <img src="<?php echo esc_url($author_avatar); ?>" alt="<?php echo esc_attr($author_name); ?>" width="52" height="52" loading="lazy" decoding="async">

                                <div class="sz-trust-profile-info">
                                    <h3>
                                        <a href="<?php echo esc_url($author_url); ?>">
                                            <?php echo esc_html($author_name); ?>
                                        </a>
                                    </h3>

                                    <p><?php echo esc_html($author_role); ?></p>

                                    <a href="<?php echo esc_url($author_url); ?>" class="sz-profile-link">
                                        Lihat Profil Penulis &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="sz-trust-col">
                            <h4>Peninjau Medis</h4>

                            <div class="sz-trust-profile">
                                <img src="<?php echo esc_url($reviewer_image_url); ?>" alt="<?php echo esc_attr($reviewer_display_name); ?>" width="52" height="52" loading="lazy" decoding="async">

                                <div class="sz-trust-profile-info">
                                    <h3>
                                        <a href="<?php echo esc_url($reviewer_display_url); ?>">
                                            <?php echo esc_html($reviewer_display_name); ?>
                                        </a>
                                    </h3>

                                    <p><?php echo esc_html($reviewer_display_role); ?></p>

                                    <a href="<?php echo esc_url($reviewer_display_url); ?>" class="sz-profile-link">
                                        <?php echo esc_html($reviewer_profile_label); ?> &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </aside>
                </article>

                <aside class="sz-side-sidebar" aria-label="Konsultasi dan Artikel Terbaru">

                    <div class="sz-cta-banner">
                        <h3 class="sz-cta-banner-title"><?php echo esc_html($sidebar_cta_heading); ?></h3>
                        <p class="sz-cta-banner-text"><?php echo esc_html($sidebar_cta_text); ?></p>

                        <a href="<?php echo esc_url($sidebar_cta_button_url); ?>" target="_blank" rel="noopener" class="sz-cta-banner-button">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.882-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.015-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.81 11.81 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.8 11.8 0 0 0-3.48-8.413Z"/>
                            </svg>
                            <span><?php echo esc_html($sidebar_cta_button_text); ?></span>
                        </a>
                    </div>

                    <?php if ($sidebar_recent_query && $sidebar_recent_query->have_posts()) : ?>
                        <div class="sz-recent-posts">
                            <h3 class="sz-recent-posts-title">Artikel Terbaru</h3>

                            <ul class="sz-recent-posts-list">
                                <?php
                                while ($sidebar_recent_query->have_posts()) :
                                    $sidebar_recent_query->the_post();

                                    $rp_thumb_id = get_post_thumbnail_id(get_the_ID());
                                    ?>
                                    <li class="sz-recent-post-item">
                                        <a href="<?php the_permalink(); ?>" class="sz-recent-post-thumb" aria-label="Baca artikel: <?php echo esc_attr(get_the_title()); ?>" tabindex="-1">
                                            <?php if ($rp_thumb_id) : ?>
                                                <?php
                                                echo wp_get_attachment_image(
                                                    $rp_thumb_id,
                                                    'thumbnail',
                                                    false,
                                                    array(
                                                        'alt'      => get_the_title(),
                                                        'loading'  => 'lazy',
                                                        'decoding' => 'async',
                                                    )
                                                );
                                                ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url($author_avatar); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
                                            <?php endif; ?>
                                        </a>
                                        <div class="sz-recent-post-body">
                                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                                <?php echo esc_html(get_the_date('j F Y')); ?>
                                            </time>
                                            <h4>
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php echo esc_html(get_the_title()); ?>
                                                </a>
                                            </h4>
                                        </div>
                                    </li>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                                ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="sz-sidebar-promo-banner">
                        <a href="<?php echo esc_url($sidebar_cta_button_url); ?>" target="_blank" rel="noopener" class="sz-sidebar-promo-link" aria-label="<?php echo esc_attr($sidebar_promo_img_alt); ?>">
                            <img src="<?php echo esc_url($sidebar_promo_img_url); ?>" alt="<?php echo esc_attr($sidebar_promo_img_alt); ?>" width="245" height="306" loading="lazy" decoding="async">
                        </a>
                    </div>

                </aside>

            </div>

            <?php if ($has_toc) : ?>
                <script>
                (function () {
                    var tocDetails = document.querySelector('.sz-toc-details');
                    var tocLinks = document.querySelectorAll('.sz-toc-list a');

                    if (tocDetails) {
                        var mobileQuery = window.matchMedia('(max-width: 768px)');

                        function syncTocOpenState() {
                            if (mobileQuery.matches) {
                                tocDetails.removeAttribute('open');
                            } else {
                                tocDetails.setAttribute('open', '');
                            }
                        }

                        syncTocOpenState();

                        if (typeof mobileQuery.addEventListener === 'function') {
                            mobileQuery.addEventListener('change', syncTocOpenState);
                        } else if (typeof mobileQuery.addListener === 'function') {
                            mobileQuery.addListener(syncTocOpenState);
                        }
                    }

                    if (!tocLinks.length || !('IntersectionObserver' in window)) {
                        return;
                    }

                    var headingMap = {};

                    tocLinks.forEach(function (link) {
                        var href = link.getAttribute('href') || '';
                        var id = href.replace('#', '');
                        var heading = document.getElementById(id);

                        if (heading) {
                            headingMap[id] = link;
                        }
                    });

                    function setActive(link) {
                        tocLinks.forEach(function (item) {
                            item.classList.remove('is-active');
                            item.removeAttribute('aria-current');
                        });

                        link.classList.add('is-active');
                        link.setAttribute('aria-current', 'true');
                    }

                    var observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            var link = headingMap[entry.target.id];

                            if (!link) {
                                return;
                            }

                            if (entry.isIntersecting) {
                                setActive(link);
                            }
                        });
                    }, {
                        rootMargin: '-120px 0px -68% 0px',
                        threshold: 0
                    });

                    Object.keys(headingMap).forEach(function (id) {
                        var heading = document.getElementById(id);

                        if (heading) {
                            observer.observe(heading);
                        }
                    });
                })();
                </script>
            <?php endif; ?>

            <div class="sz-mobile-cta-float" id="sz-mobile-cta-float">
                <button type="button" class="sz-mobile-cta-close" aria-label="Tutup banner">&times;</button>
                <a href="<?php echo esc_url($sidebar_cta_button_url); ?>" target="_blank" rel="noopener" class="sz-mobile-cta-link" aria-label="<?php echo esc_attr($sidebar_cta_heading); ?>">
                    <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/banner-blog-cta.webp" alt="<?php echo esc_attr($sidebar_cta_heading); ?>" width="720" height="180" loading="lazy" decoding="async">
                </a>
            </div>

            <a href="<?php echo esc_url($sidebar_cta_button_url); ?>" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="sz-custom-wa-float" id="sz-custom-wa-float" aria-label="Buat Jadwal via WhatsApp">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.882-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.015-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.82 9.82 0 0 1 2.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.81 11.81 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.88 11.88 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.8 11.8 0 0 0-3.48-8.413Z"/>
                </svg>
                <span>Buat Jadwal</span>
            </a>

            <script>
            (function () {
                var floatBanner = document.getElementById('sz-mobile-cta-float');
                var waFloat = document.getElementById('sz-custom-wa-float');
                var storageKey = 'sz_mobile_cta_dismissed';

                if (waFloat && waFloat.dataset.init) {
                    return;
                }
                if (waFloat) {
                    waFloat.dataset.init = 'true';
                }

                /* Pindahkan ke <body> agar position: fixed aman dari ancestor transform */
                if (floatBanner && floatBanner.parentElement !== document.body) {
                    document.body.appendChild(floatBanner);
                }
                if (waFloat && waFloat.parentElement !== document.body) {
                    document.body.appendChild(waFloat);
                }

                var isBannerDismissed = false;
                try {
                    if (sessionStorage.getItem(storageKey) === '1') {
                        isBannerDismissed = true;
                    }
                } catch (e) {}

                var mqDesktop = window.matchMedia ? window.matchMedia('(min-width: 769px)') : null;

                function syncFloatingState() {
                    var isDesktop = mqDesktop ? mqDesktop.matches : window.innerWidth >= 769;

                    if (isDesktop) {
                        if (floatBanner) {
                            floatBanner.classList.remove('is-visible');
                        }
                        if (waFloat) {
                            waFloat.classList.add('is-visible');
                        }
                        return;
                    }

                    if (isBannerDismissed) {
                        if (floatBanner) {
                            floatBanner.classList.remove('is-visible');
                            floatBanner.classList.add('is-dismissed');
                        }
                        if (waFloat) {
                            waFloat.classList.add('is-visible');
                        }
                    } else {
                        if (waFloat) {
                            waFloat.classList.remove('is-visible');
                        }
                        if (floatBanner && !floatBanner.classList.contains('is-dismissed')) {
                            floatBanner.classList.add('is-visible');
                        }
                    }
                }

                if (floatBanner) {
                    var closeBtn = floatBanner.querySelector('.sz-mobile-cta-close');
                    if (closeBtn) {
                        closeBtn.addEventListener('click', function () {
                            isBannerDismissed = true;
                            floatBanner.classList.remove('is-visible');
                            floatBanner.classList.add('is-dismissed');

                            try {
                                sessionStorage.setItem(storageKey, '1');
                            } catch (e) {}

                            setTimeout(function () {
                                if (waFloat) {
                                    waFloat.classList.add('is-visible');
                                }
                            }, 200);
                        });
                    }
                }

                syncFloatingState();

                if (mqDesktop && mqDesktop.addEventListener) {
                    mqDesktop.addEventListener('change', syncFloatingState);
                } else {
                    window.addEventListener('resize', syncFloatingState);
                }
            })();
            </script>

        </main>

        <section class="sz-related-section" aria-label="Artikel Terkait dan Kategori Artikel">
            <div class="sz-related-container">

                <?php if (!empty($related_posts)) : ?>
                    <div class="sz-related-block" aria-labelledby="sz-related-title">
                        <div class="sz-related-header">
                            <h2 id="sz-related-title">Artikel Terkait</h2>
                        </div>

                        <div class="sz-related-slider-wrap" id="sz-related-slider">
                            <button type="button" class="sz-rel-nav prev is-hidden" aria-label="Artikel sebelumnya">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="15 18 9 12 15 6"/>
                                </svg>
                            </button>

                            <div class="sz-article-grid" id="sz-related-track">
                                <?php
                                foreach ($related_posts as $rel_post) :
                                    $rel_id         = $rel_post->ID;
                                    $rel_title      = get_the_title($rel_id);
                                    $rel_link       = get_permalink($rel_id);
                                    $rel_thumb_id   = get_post_thumbnail_id($rel_id);
                                    $rel_thumb_data = $rel_thumb_id ? wp_get_attachment_image_src($rel_thumb_id, 'medium_large') : false;

                                    $rel_thumb = $rel_thumb_data ? $rel_thumb_data[0] : 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/LP-Facial-Terdekat-V2-Hero-Image.webp';
                                    $rel_w     = $rel_thumb_data ? (int) $rel_thumb_data[1] : 600;
                                    $rel_h     = $rel_thumb_data ? (int) $rel_thumb_data[2] : 338;

                                    $rel_cats     = get_the_category($rel_id);
                                    $rel_cat_name = !empty($rel_cats) ? $rel_cats[0]->name : 'Artikel';

                                    $rel_author_id   = (int) get_post_field('post_author', $rel_id);
                                    $rel_author_name = get_the_author_meta('display_name', $rel_author_id);
                                    if (empty($rel_author_name)) {
                                        $rel_author_name = 'Tim Editorial Sozo';
                                    }
                                    ?>

                                    <article class="sz-card">
                                        <a href="<?php echo esc_url($rel_link); ?>" class="sz-card-img" aria-label="Baca artikel: <?php echo esc_attr($rel_title); ?>" tabindex="-1">
                                            <?php if ($rel_thumb_id) : ?>
                                                <?php
                                                echo wp_get_attachment_image(
                                                    $rel_thumb_id,
                                                    'medium_large',
                                                    false,
                                                    array(
                                                        'alt'      => $rel_title,
                                                        'loading'  => 'lazy',
                                                        'decoding' => 'async',
                                                        'sizes'    => '(min-width: 1025px) 310px, (min-width: 769px) 46vw, 80vw',
                                                    )
                                                );
                                                ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url($rel_thumb); ?>" alt="<?php echo esc_attr($rel_title); ?>" width="<?php echo esc_attr($rel_w); ?>" height="<?php echo esc_attr($rel_h); ?>" loading="lazy" decoding="async">
                                            <?php endif; ?>
                                        </a>

                                        <div class="sz-card-body">
                                            <span class="sz-card-cat"><?php echo esc_html($rel_cat_name); ?></span>

                                            <h3>
                                                <a href="<?php echo esc_url($rel_link); ?>">
                                                    <?php echo esc_html($rel_title); ?>
                                                </a>
                                            </h3>

                                            <div class="sz-meta">
                                                <span>Ditulis oleh <span class="sz-meta-author"><?php echo esc_html($rel_author_name); ?></span></span>
                                                <span class="sz-meta-dot" aria-hidden="true">&bull;</span>
                                                <time datetime="<?php echo esc_attr(get_the_date('c', $rel_id)); ?>">
                                                    <?php echo esc_html(get_the_date('j F Y', $rel_id)); ?>
                                                </time>
                                            </div>
                                        </div>
                                    </article>

                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="sz-rel-nav next" aria-label="Artikel berikutnya">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <script>
                    (function () {
                        var wrap = document.getElementById('sz-related-slider');
                        var track = document.getElementById('sz-related-track');
                        if (!wrap || !track) return;

                        var prevBtn = wrap.querySelector('.sz-rel-nav.prev');
                        var nextBtn = wrap.querySelector('.sz-rel-nav.next');

                        function updateNav() {
                            var maxScroll = track.scrollWidth - track.clientWidth;
                            if (prevBtn) {
                                prevBtn.classList.toggle('is-hidden', track.scrollLeft <= 4);
                            }
                            if (nextBtn) {
                                nextBtn.classList.toggle('is-hidden', maxScroll <= 4 || track.scrollLeft >= maxScroll - 4);
                            }
                        }

                        function scrollStep(direction) {
                            var firstCard = track.querySelector('.sz-card');
                            var step = firstCard ? (firstCard.getBoundingClientRect().width + 20) : 320;
                            track.scrollBy({ left: direction * step, behavior: 'smooth' });
                        }

                        if (prevBtn) {
                            prevBtn.addEventListener('click', function () { scrollStep(-1); });
                        }
                        if (nextBtn) {
                            nextBtn.addEventListener('click', function () { scrollStep(1); });
                        }

                        track.addEventListener('scroll', updateNav, { passive: true });
                        window.addEventListener('resize', updateNav);
                        updateNav();
                    })();
                    </script>
                <?php endif; ?>

                <div class="sz-cat-section<?php echo empty($related_posts) ? ' sz-cat-only' : ''; ?>" aria-labelledby="sz-cat-title">
                    <div class="sz-cat-header">
                        <h2 id="sz-cat-title">Kategori Artikel</h2>
                    </div>

                    <div class="sz-cat-grid">
                        <?php
                        foreach ($article_categories as $cat_item) :
                            $cat_term = get_category_by_slug($cat_item['slug']);
                            $cat_url  = ($cat_term && !is_wp_error($cat_term))
                                ? get_category_link($cat_term->term_id)
                                : home_url('/blog/category/' . $cat_item['slug'] . '/');
                            ?>
                            <a href="<?php echo esc_url($cat_url); ?>" class="sz-cat-card">
                                <div class="sz-cat-card-media">
                                    <img src="<?php echo esc_url($cat_item['img']); ?>" alt="Artikel kategori <?php echo esc_attr($cat_item['label']); ?> Sozo Skin Clinic" width="400" height="300" loading="lazy" decoding="async">
                                </div>
                                <div class="sz-cat-card-label">
                                    <?php echo esc_html($cat_item['label']); ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </section>

        <?php

        /**
         * ======================================================
         * JSON-LD Schema (Article + BreadcrumbList)
         * Satu @graph per artikel:
         * - Article        : headline, image, dates, author minimal, publisher ref
         * - BreadcrumbList : Blog > Kategori > Judul
         * #organization dan #website hanya direferensikan lewat @id
         * (deklarasi penuh di homepage, AGENTS.md §2).
         * ======================================================
         */
        $breadcrumb_items = array(
            array(
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Blog',
                'item'     => home_url('/blog/'),
            ),
            array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => $cat_name,
                'item'     => esc_url_raw($cat_link),
            ),
            array(
                '@type'    => 'ListItem',
                'position' => 3,
                'name'     => $post_title,
                'item'     => esc_url_raw($permalink),
            ),
        );

        $blog_posting = array(
            '@type'            => 'Article',
            '@id'              => trailingslashit($permalink) . '#article',
            'mainEntityOfPage' => esc_url_raw($permalink),
            'url'              => esc_url_raw($permalink),
            'headline'         => $post_title,
            'description'      => $description,
            'inLanguage'       => 'id-ID',
            'isPartOf'         => array(
                '@id' => home_url('/#website'),
            ),
            'datePublished'    => $date_published_iso,
            'dateModified'     => $date_modified_iso,
            'articleSection'   => $cat_name,
            'author'           => array(
                '@type' => 'Person',
                'name'  => $author_name,
                'url'   => esc_url_raw($author_url),
            ),
            'publisher'        => array(
                '@id' => home_url('/#organization'),
            ),
        );

        if (!empty($thumb_url)) {
            $blog_posting['image'] = esc_url_raw($thumb_url);
        }

        $schema_graph = array(
            $blog_posting,
            array(
                '@type'           => 'BreadcrumbList',
                '@id'             => trailingslashit($permalink) . '#breadcrumb',
                'itemListElement' => $breadcrumb_items,
            ),
        );

        $schema = array(
            '@context' => 'https://schema.org',
            '@graph'   => $schema_graph,
        );
        ?>

        <script type="application/ld+json">
            <?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
        </script>

        <?php

        return ob_get_clean();
    }
}
