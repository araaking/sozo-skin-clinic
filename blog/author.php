/**
 * ==========================================================
 * SOZO SKIN - AUTHOR PROFILE & ARCHIVE TEMPLATE (ALL-IN-ONE)
 * File      : blog/author.php
 * Shortcode : [sozoskin_author] (opsional untuk Elementor)
 *
 * Cara Pakai di WPCode:
 * 1. Buat snippet baru di WPCode.
 * 2. Code Type: PHP Snippet.
 * 3. Location: Run Everywhere (Auto Insert).
 * 4. Paste seluruh isi file ini, lalu aktifkan snippet.
 *
 * Includes:
 * - Sozo Design System V1.2 tokens (Resolution Blue #1A2080,
 *   Dun #D9C7B1, Almond #E9DFD5, Isabelline #DFDBD4, Warm #F7F5F1)
 * - CSS & font Poppins dicetak di <head> khusus halaman author
 *   (zero FOUC, dengan guard static untuk fallback shortcode)
 * - Breadcrumb 2 level (Blog / Nama Penulis) + ellipsis mobile
 * - Author profile card compact (Surface Warm, WCAG AAA contrast)
 * - Grid artikel Base Card V1.2 (responsive 3 / 2 / 1 kolom)
 * - SEO Pagination lengkap dengan elipsis & aria-current="page"
 * - JSON-LD Schema (ProfilePage + Person + BreadcrumbList) aman
 *   via wp_json_encode + Yoast schema disabled pada is_author()
 * ==========================================================
 */

/**
 * ==========================================================
 * 1. Sinkronisasi Main Query WordPress (Mencegah 404 Pagination)
 * ==========================================================
 */
if (!function_exists('sz_sync_author_query_posts_per_page')) {
    add_action('pre_get_posts', 'sz_sync_author_query_posts_per_page');

    function sz_sync_author_query_posts_per_page($query) {
        if (!is_admin() && $query->is_main_query() && $query->is_author()) {
            $query->set('posts_per_page', 9);
            $query->set('post_status', 'publish');
        }
    }
}

/**
 * ==========================================================
 * 1B. Nonaktifkan JSON-LD Yoast khusus di halaman Author Archive
 *     agar tidak dobel dengan ProfilePage + Person + BreadcrumbList
 * ==========================================================
 */
if (!function_exists('sz_disable_yoast_schema_on_author')) {
    add_filter('wpseo_json_ld_output', 'sz_disable_yoast_schema_on_author');

    function sz_disable_yoast_schema_on_author($data) {
        if (is_author()) {
            return false;
        }

        return $data;
    }
}

/**
 * ==========================================================
 * 1C. Cetak CSS & Poppins di <head> khusus halaman Author
 * ==========================================================
 */
if (!function_exists('sz_author_enqueue_head_styles')) {
    add_action('wp_head', 'sz_author_enqueue_head_styles', 20);

    function sz_author_enqueue_head_styles() {
        if (is_author()) {
            sz_author_print_styles();
        }
    }
}

if (!function_exists('sz_author_print_styles')) {
    function sz_author_print_styles() {
        static $printed = false;
        if ($printed) {
            return;
        }
        $printed = true;
        ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style id="sz-author-v2-css">
/* ==========================================================
   SOZO SKIN CLINIC - AUTHOR PROFILE & ARCHIVE (Design System V1.2)
   Token di-scope ke .sz-author-wrapper agar aman di Elementor/tema.
   ========================================================== */

.sz-author-wrapper {
    /* Brand Colors (LOCKED) */
    --color-brand-primary: #1A2080;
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

    /* Typography */
    --font-family-primary: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --text-body: 15px;
    --text-body-sm: 14px;
    --text-caption: 12px;
    --text-label: 12px;
    --leading-body: 1.65;
    --leading-body-sm: 1.55;
    --leading-caption: 1.40;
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

    /* Layout */
    --container-max: 1280px;
    --container-pad: 32px;

    /* Shape & Elevation (neutral shadows only, DEC-23) */
    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 16px;
    --radius-full: 999px;
    --shadow-sm: 0 2px 8px rgba(23, 23, 21, 0.04);
    --shadow-md: 0 8px 24px rgba(23, 23, 21, 0.07);

    /* Focus & Motion */
    --focus-ring: 2px solid var(--color-brand-primary);
    --focus-offset: 3px;
    --duration-fast: 180ms;
    --duration-card: 220ms;
    --duration-media: 400ms;
    --ease-standard: ease;

    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
    padding: 0 !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    font-family: var(--font-family-primary) !important;
    font-size: var(--text-body) !important;
    line-height: var(--leading-body) !important;
    box-sizing: border-box !important;
    overflow-x: clip !important;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.sz-author-wrapper *,
.sz-author-wrapper *::before,
.sz-author-wrapper *::after {
    box-sizing: border-box !important;
    font-family: var(--font-family-primary) !important;
    overflow-wrap: break-word !important;
}

.sz-author-wrapper a {
    text-decoration: none !important;
}

.sz-author-wrapper a:focus-visible {
    outline: var(--focus-ring) !important;
    outline-offset: var(--focus-offset) !important;
}

.sz-author-wrapper img {
    max-width: 100% !important;
    height: auto !important;
    display: block !important;
    border: none !important;
}

.sz-author-container {
    width: min(100%, var(--container-max)) !important;
    margin: 0 auto !important;
    padding: 0 var(--container-pad) !important;
}

/* ==========================================================
   1. Author Hero & Breadcrumb
   ========================================================== */

.sz-author-hero {
    background-color: var(--color-white) !important;
    padding: var(--space-5) 0 var(--space-6) !important;
}

/* Breadcrumb (2 level: Blog / Nama Penulis + CSS ellipsis) */
.sz-author-breadcrumb {
    margin: 0 0 var(--space-4) 0 !important;
    max-width: 100% !important;
    overflow: hidden !important;
}

.sz-author-breadcrumb-list {
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    gap: var(--space-2) !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
    font-size: 13px !important;
    line-height: var(--leading-caption) !important;
    min-width: 0 !important;
}

.sz-author-breadcrumb-list li {
    display: inline-flex !important;
    align-items: center !important;
    gap: var(--space-2) !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
    flex-shrink: 0 !important;
    white-space: nowrap !important;
}

.sz-author-breadcrumb-list li:last-child {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
}

.sz-author-breadcrumb-list li + li::before {
    content: "/" !important;
    color: var(--color-border-strong) !important;
    flex-shrink: 0 !important;
}

.sz-author-breadcrumb a {
    color: var(--color-text-muted) !important;
    font-weight: 500 !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-breadcrumb a:hover {
    color: var(--color-brand-primary) !important;
}

.sz-author-breadcrumb-current {
    display: block !important;
    min-width: 0 !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    color: var(--color-brand-primary) !important;
    font-weight: 600 !important;
}

/* Profile Card (Surface Warm #F7F5F1, WCAG AAA) */
.sz-author-profile-card {
    display: flex !important;
    align-items: flex-start !important;
    gap: var(--space-6) !important;
    background-color: var(--color-surface-warm) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    padding: var(--space-6) !important;
    box-shadow: var(--shadow-sm) !important;
}

.sz-author-avatar-wrap {
    flex-shrink: 0 !important;
    position: relative !important;
}

.sz-author-avatar {
    width: 112px !important;
    height: 112px !important;
    border-radius: var(--radius-full) !important;
    object-fit: cover !important;
    object-position: center 25% !important;
    background-color: var(--color-white) !important;
    border: 3px solid var(--color-white) !important;
    box-shadow: var(--shadow-sm) !important;
}

.sz-author-verified-badge {
    position: absolute !important;
    bottom: 2px !important;
    right: 2px !important;
    width: 28px !important;
    height: 28px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    border: 2px solid var(--color-white) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: var(--shadow-sm) !important;
}

.sz-author-info {
    flex: 1 1 auto !important;
    min-width: 0 !important;
}

.sz-author-top-meta {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 10px !important;
    margin: 0 0 10px 0 !important;
}

.sz-author-badge {
    display: inline-flex !important;
    align-items: center !important;
    min-height: 28px !important;
    padding: 0 12px !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-brand-almond) !important;
    color: var(--color-brand-primary) !important;
    font-size: var(--text-label) !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    letter-spacing: var(--tracking-badge) !important;
}

.sz-author-dot {
    color: var(--color-border-strong) !important;
    user-select: none;
}

.sz-author-stat {
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    color: var(--color-text-secondary) !important;
}

.sz-author-name {
    margin: 0 0 10px 0 !important;
    padding: 0 !important;
    font-size: clamp(22px, 2.4vw, 30px) !important;
    font-weight: 700 !important;
    line-height: 1.24 !important;
    letter-spacing: -0.015em !important;
    color: var(--color-brand-primary) !important;
    text-wrap: balance;
}

.sz-author-bio {
    margin: 0 0 var(--space-4) 0 !important;
    padding: 0 !important;
    max-width: 68ch !important;
    font-size: 14.5px !important;
    font-weight: 400 !important;
    line-height: var(--leading-body) !important;
    color: var(--color-text-secondary) !important;
    text-wrap: pretty;
}

.sz-author-footer-meta {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 10px 18px !important;
}

.sz-author-trust-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 7px !important;
    min-height: 32px !important;
    padding: 5px 12px !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    font-size: var(--text-caption) !important;
    font-weight: 500 !important;
    line-height: var(--leading-caption) !important;
}

.sz-author-trust-pill svg {
    flex-shrink: 0 !important;
    color: var(--color-brand-primary) !important;
}

.sz-author-editorial-link {
    display: inline-flex !important;
    align-items: center !important;
    gap: var(--space-1) !important;
    color: var(--color-brand-primary) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    text-underline-offset: 4px !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-editorial-link:hover {
    color: var(--color-primary-hover) !important;
    text-decoration: underline !important;
}

/* ==========================================================
   2. Articles Archive Grid
   ========================================================== */

.sz-author-content-section {
    padding: var(--space-2) 0 var(--space-9) !important;
    background-color: var(--color-white) !important;
}

.sz-author-section-heading {
    display: flex !important;
    justify-content: space-between !important;
    align-items: baseline !important;
    flex-wrap: wrap !important;
    gap: var(--space-3) !important;
    padding-bottom: 12px !important;
    margin-bottom: var(--space-5) !important;
    border-bottom: 1px solid var(--color-border) !important;
}

.sz-author-section-heading h2 {
    margin: 0 !important;
    padding: 0 !important;
    font-size: 20px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    color: var(--color-brand-primary) !important;
}

.sz-author-page-indicator {
    font-size: var(--text-caption) !important;
    font-weight: 500 !important;
    line-height: var(--leading-caption) !important;
    color: var(--color-text-muted) !important;
    font-variant-numeric: tabular-nums;
}

.sz-author-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: var(--space-5) !important;
    width: 100% !important;
}

.sz-author-wrapper .sz-card {
    display: flex !important;
    flex-direction: column !important;
    background-color: var(--color-white) !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-lg) !important;
    overflow: hidden !important;
    box-shadow: none !important;
    transition:
        transform var(--duration-card) var(--ease-standard),
        box-shadow var(--duration-card) var(--ease-standard),
        border-color var(--duration-card) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-card:hover {
    transform: translateY(-2px) !important;
    box-shadow: var(--shadow-md) !important;
    border-color: var(--color-border-strong) !important;
}

.sz-author-wrapper .sz-card-img {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    aspect-ratio: 16 / 9 !important;
    overflow: hidden !important;
    background-color: var(--color-brand-almond) !important;
}

.sz-author-wrapper .sz-card-img img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    margin: 0 !important;
    transition: transform var(--duration-media) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-card:hover .sz-card-img img {
    transform: scale(1.03) !important;
}

.sz-author-wrapper .sz-card-body {
    display: flex !important;
    flex-direction: column !important;
    flex-grow: 1 !important;
    padding: 18px 20px !important;
}

.sz-author-wrapper .sz-card-cat-wrap {
    margin: 0 0 var(--space-2) 0 !important;
}

.sz-author-wrapper .sz-card-cat {
    display: inline-flex !important;
    align-items: center !important;
    padding: 3px 10px !important;
    border-radius: var(--radius-sm) !important;
    background-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    font-size: var(--text-label) !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    letter-spacing: var(--tracking-badge) !important;
    transition: background-color var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-card-cat:hover {
    background-color: var(--color-primary-hover) !important;
    color: var(--color-text-on-primary) !important;
}

.sz-author-wrapper .sz-card-title {
    margin: 0 0 var(--space-2) 0 !important;
    padding: 0 !important;
    font-size: 16px !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
}

.sz-author-wrapper .sz-card-title a {
    color: var(--color-text-primary) !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    text-underline-offset: 4px !important;
    transition: color var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-card:hover .sz-card-title a,
.sz-author-wrapper .sz-card-title a:hover {
    color: var(--color-brand-primary) !important;
}

.sz-author-wrapper .sz-card-excerpt {
    margin: 0 0 var(--space-4) 0 !important;
    padding: 0 !important;
    font-size: 13.5px !important;
    font-weight: 400 !important;
    line-height: var(--leading-body-sm) !important;
    color: var(--color-text-secondary) !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}

.sz-author-wrapper .sz-card-meta {
    margin-top: auto !important;
    padding-top: var(--space-3) !important;
    border-top: 1px solid var(--color-border) !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: var(--space-3) !important;
}

.sz-author-wrapper .sz-card-date {
    font-size: var(--text-caption) !important;
    font-weight: 500 !important;
    line-height: var(--leading-caption) !important;
    color: var(--color-text-muted) !important;
}

.sz-author-wrapper .sz-card-read-link {
    display: inline-flex !important;
    align-items: center !important;
    gap: var(--space-1) !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: var(--leading-caption) !important;
    color: var(--color-brand-primary) !important;
    white-space: nowrap !important;
    text-underline-offset: 4px !important;
}

.sz-author-wrapper .sz-card-read-link:hover {
    color: var(--color-primary-hover) !important;
    text-decoration: underline !important;
}

/* Empty State */
.sz-author-no-posts {
    grid-column: 1 / -1 !important;
    text-align: center !important;
    padding: var(--space-8) 20px !important;
    border-radius: var(--radius-lg) !important;
    border: 1px solid var(--color-border) !important;
    background-color: var(--color-surface-warm) !important;
}

.sz-author-no-posts p {
    margin: 0 0 var(--space-5) 0 !important;
    font-size: var(--text-body) !important;
    color: var(--color-text-secondary) !important;
}

.sz-author-wrapper .sz-btn-outline {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 44px !important;
    padding: 0 var(--space-5) !important;
    border: 1px solid var(--color-brand-primary) !important;
    border-radius: var(--radius-full) !important;
    background-color: var(--color-white) !important;
    color: var(--color-brand-primary) !important;
    font-size: var(--text-body-sm) !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    white-space: nowrap !important;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        transform var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-btn-outline:hover {
    background-color: var(--color-primary-subtle) !important;
    transform: translateY(-1px) !important;
}

/* ==========================================================
   3. SEO Pagination (selaras blog/homeblog.php)
   ========================================================== */

.sz-author-wrapper .sz-pagination-wrapper {
    margin-top: var(--space-7) !important;
    display: flex !important;
    justify-content: center !important;
}

.sz-author-wrapper .sz-pagination {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    align-items: center !important;
    gap: var(--space-2) !important;
}

.sz-author-wrapper .sz-page {
    min-width: 40px !important;
    height: 40px !important;
    padding: 0 10px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border: 1px solid var(--color-border) !important;
    border-radius: var(--radius-md) !important;
    background-color: var(--color-white) !important;
    color: var(--color-text-secondary) !important;
    font-size: var(--text-body-sm) !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    font-variant-numeric: tabular-nums;
    transition:
        border-color var(--duration-fast) var(--ease-standard),
        color var(--duration-fast) var(--ease-standard) !important;
}

.sz-author-wrapper .sz-page:hover {
    border-color: var(--color-brand-primary) !important;
    color: var(--color-brand-primary) !important;
}

.sz-author-wrapper .sz-page.active {
    background-color: var(--color-brand-primary) !important;
    border-color: var(--color-brand-primary) !important;
    color: var(--color-text-on-primary) !important;
    pointer-events: none !important;
}

.sz-author-wrapper .sz-dots {
    padding: 0 6px !important;
    color: var(--color-text-muted) !important;
    font-weight: 600 !important;
}

.sz-author-wrapper .sz-arrow {
    color: var(--color-brand-primary) !important;
}

/* ==========================================================
   4. Responsive Breakpoints (Sozo V1.2: 1024 / 768 / 480)
   ========================================================== */

/* Tablet: 769px – 1024px */
@media (max-width: 1024px) {
    .sz-author-profile-card {
        padding: var(--space-5) !important;
        gap: var(--space-5) !important;
    }

    .sz-author-avatar {
        width: 96px !important;
        height: 96px !important;
    }

    .sz-author-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 20px !important;
    }
}

/* Mobile: <= 768px (Compact Editorial Scale) */
@media (max-width: 768px) {
    .sz-author-wrapper {
        --container-pad: 16px;
    }

    .sz-author-hero {
        padding: var(--space-4) 0 var(--space-5) !important;
    }

    .sz-author-breadcrumb {
        margin-bottom: var(--space-3) !important;
    }

    .sz-author-breadcrumb-list {
        font-size: var(--text-caption) !important;
        gap: 6px !important;
    }

    .sz-author-profile-card {
        flex-direction: column !important;
        align-items: center !important;
        text-align: center !important;
        padding: 20px 16px !important;
        gap: var(--space-4) !important;
    }

    .sz-author-avatar {
        width: 84px !important;
        height: 84px !important;
    }

    .sz-author-verified-badge {
        width: 24px !important;
        height: 24px !important;
    }

    .sz-author-top-meta {
        justify-content: center !important;
        gap: var(--space-2) !important;
        margin-bottom: var(--space-2) !important;
    }

    .sz-author-badge {
        min-height: 26px !important;
        padding: 0 10px !important;
    }

    .sz-author-stat {
        font-size: var(--text-caption) !important;
    }

    .sz-author-name {
        font-size: 20px !important;
        line-height: 1.28 !important;
        margin-bottom: var(--space-2) !important;
    }

    .sz-author-bio {
        font-size: var(--text-body-sm) !important;
        line-height: 1.62 !important;
        margin: 0 auto var(--space-4) auto !important;
    }

    .sz-author-footer-meta {
        justify-content: center !important;
        gap: var(--space-2) var(--space-4) !important;
    }

    .sz-author-content-section {
        padding: var(--space-1) 0 var(--space-8) !important;
    }

    .sz-author-section-heading {
        padding-bottom: 10px !important;
        margin-bottom: var(--space-4) !important;
    }

    .sz-author-section-heading h2 {
        font-size: 17.5px !important;
    }

    .sz-author-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: var(--space-4) !important;
    }

    .sz-author-wrapper .sz-card-body {
        padding: 14px 16px !important;
    }

    .sz-author-wrapper .sz-card-title {
        font-size: 15px !important;
    }

    .sz-author-wrapper .sz-card-excerpt {
        font-size: 13px !important;
        margin-bottom: var(--space-3) !important;
    }

    .sz-author-wrapper .sz-pagination-wrapper {
        margin-top: var(--space-6) !important;
    }
}

@media (max-width: 480px) {
    .sz-author-name {
        font-size: 19px !important;
    }

    .sz-author-wrapper .sz-page {
        min-width: 36px !important;
        height: 36px !important;
        padding: 0 var(--space-2) !important;
        font-size: 13px !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sz-author-wrapper {
        --duration-fast: 0ms;
        --duration-card: 0ms;
        --duration-media: 0ms;
    }

    .sz-author-wrapper .sz-card:hover,
    .sz-author-wrapper .sz-card:hover .sz-card-img img,
    .sz-author-wrapper .sz-btn-outline:hover {
        transform: none !important;
    }
}
</style>
        <?php
    }
}

/**
 * ==========================================================
 * 2. Auto Override Template Author WordPress
 * ==========================================================
 */
if (!function_exists('sz_author_template_override')) {
    add_filter('template_include', 'sz_author_template_override', 99);

    function sz_author_template_override($template) {
        if (is_author()) {
            get_header();
            sz_render_author_page_content();
            get_footer();
            exit;
        }

        return $template;
    }
}

/**
 * ==========================================================
 * 3. Shortcode Fallback untuk Elementor: [sozoskin_author]
 * ==========================================================
 */
if (!function_exists('sz_author_shortcode_callback')) {
    add_shortcode('sozoskin_author', 'sz_author_shortcode_callback');

    function sz_author_shortcode_callback($atts = array()) {
        $atts = shortcode_atts(array(
            'id'     => '',
            'author' => '',
        ), (array) $atts, 'sozoskin_author');

        $override_id = 0;
        if ($atts['id'] !== '' && is_numeric($atts['id'])) {
            $override_id = (int) $atts['id'];
        } elseif ($atts['author'] !== '') {
            $u = get_user_by('slug', sanitize_title($atts['author']));
            if (!$u) {
                $u = get_user_by('login', sanitize_user($atts['author']));
            }
            if ($u) {
                $override_id = (int) $u->ID;
            }
        }

        ob_start();
        sz_render_author_page_content($override_id);
        return ob_get_clean();
    }
}

/**
 * ==========================================================
 * 4. Helper Format Tanggal & Pagination SEO
 * ==========================================================
 */
if (!function_exists('sz_author_get_date_display')) {
    function sz_author_get_date_display($post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }

        $u_time = (int) get_the_modified_time('U', $post_id);
        $p_time = (int) get_the_time('U', $post_id);

        if (($u_time - $p_time) > 86400) {
            return 'Diperbarui: ' . get_the_modified_date('j M Y', $post_id);
        }

        return get_the_date('j M Y', $post_id);
    }
}

if (!function_exists('sz_author_render_pagination')) {
    function sz_author_render_pagination($max, $current) {
        if ($max <= 1) {
            return '';
        }

        $html = '<nav class="sz-pagination" aria-label="Navigasi Halaman Artikel Penulis">';

        if ($current > 1) {
            $html .= '<a href="' . esc_url(get_pagenum_link($current - 1)) . '" class="sz-page sz-arrow" aria-label="Halaman Sebelumnya">&#10094;</a>';
        }

        for ($i = 1; $i <= $max; $i++) {
            if ($i === 1 || $i === $max || ($i >= $current - 1 && $i <= $current + 1)) {
                $cls          = ($i === $current) ? ' active' : '';
                $current_attr = ($i === $current) ? ' aria-current="page"' : '';
                $html        .= '<a href="' . esc_url(get_pagenum_link($i)) . '" class="sz-page' . $cls . '"' . $current_attr . '>' . $i . '</a>';
            } elseif ($i === 2 && $current > 3) {
                $html .= '<span class="sz-dots" aria-hidden="true">...</span>';
            } elseif ($i === $max - 1 && $current < $max - 2) {
                $html .= '<span class="sz-dots" aria-hidden="true">...</span>';
            }
        }

        if ($current < $max) {
            $html .= '<a href="' . esc_url(get_pagenum_link($current + 1)) . '" class="sz-page sz-arrow" aria-label="Halaman Selanjutnya">&#10095;</a>';
        }

        $html .= '</nav>';
        return $html;
    }
}

/**
 * ==========================================================
 * 5. Render Utama Halaman Author (HTML + Schema JSON-LD)
 * ==========================================================
 */
if (!function_exists('sz_render_author_page_content')) {
    function sz_render_author_page_content($author_id_override = 0) {
        $author = null;
        if ($author_id_override > 0) {
            $author = get_userdata((int) $author_id_override);
        }
        if (!$author || !isset($author->ID)) {
            $author = get_queried_object();
        }
        if (!$author || !isset($author->ID)) {
            $author_id = (int) get_query_var('author');
            $author    = $author_id ? get_userdata($author_id) : null;
        }
        if (!$author || !isset($author->ID)) {
            return;
        }

        // Fallback cetak CSS di sini jika dipanggil via shortcode di halaman non-is_author()
        sz_author_print_styles();

        $author_id    = (int) $author->ID;
        $display_name = $author->display_name;
        $bio          = trim((string) get_the_author_meta('description', $author_id));
        $avatar_url   = get_avatar_url($author_id, array('size' => 240));
        if (empty($avatar_url)) {
            $avatar_url = 'https://sozoskinclinic.com/wp-content/uploads/2026/04/sozologo.avif';
        }

        $website    = trim((string) $author->user_url);
        $author_url = trailingslashit(get_author_posts_url($author_id));
        $post_count = (int) count_user_posts($author_id, 'post', true);

        if ($bio === '') {
            $bio = 'Penulis dan tim editorial medis di Sozo Skin Clinic. Berdedikasi menyajikan informasi berbasis riset klinis dan panduan kesehatan kulit, rambut, serta estetika yang terpercaya dan ditinjau oleh tim dokter spesialis.';
        }

        $role_badge = trim((string) get_the_author_meta('job_title', $author_id));
        if ($role_badge === '') {
            $role_badge = 'Medical Content Specialist';
        }

        $paged = get_query_var('paged') ? (int) get_query_var('paged') : (get_query_var('page') ? (int) get_query_var('page') : 1);
        $paged = max(1, $paged);

        $posts_per_page = 9;

        $author_query = new WP_Query(array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'author'              => $author_id,
            'posts_per_page'      => $posts_per_page,
            'paged'               => $paged,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
        ));

        $max_pages = max(1, (int) $author_query->max_num_pages);
        $page_url  = ($paged > 1) ? trailingslashit(get_pagenum_link($paged)) : $author_url;

        $default_fallback_thumb = 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/LP-Facial-Terdekat-V2-Hero-Image.webp';
        ?>

        <main class="sz-author-wrapper" id="sz-author-profile">

            <!-- 1. AUTHOR PROFILE HERO SECTION -->
            <section class="sz-author-hero">
                <div class="sz-author-container">

                    <nav class="sz-author-breadcrumb" aria-label="Breadcrumb">
                        <ol class="sz-author-breadcrumb-list">
                            <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
                            <li>
                                <span class="sz-author-breadcrumb-current" aria-current="page" title="<?php echo esc_attr($display_name); ?>">
                                    <?php echo esc_html($display_name); ?>
                                </span>
                            </li>
                        </ol>
                    </nav>

                    <div class="sz-author-profile-card">
                        <div class="sz-author-avatar-wrap">
                            <img
                                src="<?php echo esc_url($avatar_url); ?>"
                                alt="<?php echo esc_attr($display_name); ?>"
                                class="sz-author-avatar"
                                width="112"
                                height="112"
                                fetchpriority="high"
                                decoding="async"
                            >
                            <span class="sz-author-verified-badge" aria-hidden="true" title="Kontributor Editorial Terverifikasi">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </span>
                        </div>

                        <div class="sz-author-info">
                            <div class="sz-author-top-meta">
                                <span class="sz-author-badge"><?php echo esc_html($role_badge); ?></span>
                                <span class="sz-author-dot" aria-hidden="true">&bull;</span>
                                <span class="sz-author-stat"><?php echo esc_html($post_count); ?> Artikel Diterbitkan</span>
                            </div>

                            <h1 class="sz-author-name"><?php echo esc_html($display_name); ?></h1>
                            <p class="sz-author-bio"><?php echo esc_html(wp_strip_all_tags($bio)); ?></p>

                            <div class="sz-author-footer-meta">
                                <div class="sz-author-trust-pill">
                                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    </svg>
                                    <span>Ditinjau oleh Tim Dokter Sozo Skin Clinic</span>
                                </div>

                                <a href="<?php echo esc_url(home_url('/editorial-board/')); ?>" class="sz-author-editorial-link">
                                    Standar Editorial <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- 2. ARTICLE ARCHIVE SECTION -->
            <section class="sz-author-content-section" aria-labelledby="sz-author-articles-title">
                <div class="sz-author-container">

                    <div class="sz-author-section-heading">
                        <h2 id="sz-author-articles-title">Artikel oleh <?php echo esc_html($display_name); ?></h2>
                        <span class="sz-author-page-indicator">Halaman <?php echo esc_html($paged); ?> dari <?php echo esc_html($max_pages); ?></span>
                    </div>

                    <div class="sz-author-grid">
                        <?php
                        if ($author_query->have_posts()) :
                            while ($author_query->have_posts()) :
                                $author_query->the_post();
                                $post_id      = get_the_ID();
                                $thumb_id     = get_post_thumbnail_id($post_id);
                                $cats         = get_the_category($post_id);
                                $cat_name     = !empty($cats) ? $cats[0]->name : 'Artikel';
                                $cat_link     = !empty($cats) ? get_category_link($cats[0]->term_id) : home_url('/blog/');
                                $title        = get_the_title($post_id);
                                $excerpt      = wp_trim_words(wp_strip_all_tags(get_the_excerpt($post_id)), 15, '...');
                                $date_display = sz_author_get_date_display($post_id);
                                $date_iso     = get_the_date('c', $post_id);
                                ?>
                                <article class="sz-card">
                                    <a href="<?php the_permalink(); ?>" class="sz-card-img" aria-label="Baca artikel: <?php echo esc_attr($title); ?>" tabindex="-1">
                                        <?php if ($thumb_id) : ?>
                                            <?php
                                            echo wp_get_attachment_image(
                                                $thumb_id,
                                                'medium_large',
                                                false,
                                                array(
                                                    'alt'      => $title,
                                                    'loading'  => 'lazy',
                                                    'decoding' => 'async',
                                                    'sizes'    => '(min-width: 1025px) 390px, (min-width: 769px) 46vw, 100vw',
                                                )
                                            );
                                            ?>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url($default_fallback_thumb); ?>" alt="<?php echo esc_attr($title); ?>" width="640" height="360" loading="lazy" decoding="async">
                                        <?php endif; ?>
                                    </a>

                                    <div class="sz-card-body">
                                        <div class="sz-card-cat-wrap">
                                            <a href="<?php echo esc_url($cat_link); ?>" class="sz-card-cat"><?php echo esc_html($cat_name); ?></a>
                                        </div>

                                        <h3 class="sz-card-title">
                                            <a href="<?php the_permalink(); ?>"><?php echo esc_html($title); ?></a>
                                        </h3>

                                        <p class="sz-card-excerpt"><?php echo esc_html($excerpt); ?></p>

                                        <div class="sz-card-meta">
                                            <time class="sz-card-date" datetime="<?php echo esc_attr($date_iso); ?>">
                                                <?php echo esc_html($date_display); ?>
                                            </time>
                                            <a href="<?php the_permalink(); ?>" class="sz-card-read-link">
                                                Baca <span aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <div class="sz-author-no-posts">
                                <p>Belum ada artikel yang diterbitkan oleh penulis ini.</p>
                                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="sz-btn-outline">Lihat Semua Artikel</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- 3. SEO PAGINATION -->
                    <?php if ($max_pages > 1) : ?>
                        <div class="sz-pagination-wrapper">
                            <?php echo sz_author_render_pagination($max_pages, $paged); ?>
                        </div>
                    <?php endif; ?>

                </div>
            </section>

        </main>

        <?php
        /**
         * ======================================================
         * JSON-LD Schema (ProfilePage + Person + BreadcrumbList)
         * Pointer @id mengarah ke #website dan #organization di homepage.
         * ======================================================
         */
        $clean_bio  = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($bio)));
        $person_id  = $author_url . '#person';
        $webpage_id = $page_url . '#webpage';
        $crumb_id   = $page_url . '#breadcrumb';

        $person_node = array(
            '@type'       => 'Person',
            '@id'         => esc_url_raw($person_id),
            'name'        => $display_name,
            'url'         => esc_url_raw($author_url),
            'jobTitle'    => $role_badge,
            'description' => $clean_bio,
            'image'       => esc_url_raw($avatar_url),
            'worksFor'    => array(
                '@id' => home_url('/#organization'),
            ),
        );

        if ($website !== '' && filter_var($website, FILTER_VALIDATE_URL)) {
            $person_node['sameAs'] = array(esc_url_raw($website));
        }

        $profile_page_node = array(
            '@type'       => 'ProfilePage',
            '@id'         => esc_url_raw($webpage_id),
            'url'         => esc_url_raw($page_url),
            'name'        => $display_name . ' - Profil Penulis Sozo Skin Clinic',
            'description' => $clean_bio,
            'inLanguage'  => 'id-ID',
            'isPartOf'    => array(
                '@id' => home_url('/#website'),
            ),
            'about'       => array(
                '@id' => home_url('/#organization'),
            ),
            'mainEntity'  => array(
                '@id' => esc_url_raw($person_id),
            ),
            'breadcrumb'  => array(
                '@id' => esc_url_raw($crumb_id),
            ),
        );

        $breadcrumb_node = array(
            '@type'           => 'BreadcrumbList',
            '@id'             => esc_url_raw($crumb_id),
            'itemListElement' => array(
                array(
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Blog',
                    'item'     => esc_url_raw(home_url('/blog/')),
                ),
                array(
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => $display_name,
                    'item'     => esc_url_raw($page_url),
                ),
            ),
        );

        $schema = array(
            '@context' => 'https://schema.org',
            '@graph'   => array(
                $profile_page_node,
                $person_node,
                $breadcrumb_node,
            ),
        );
        ?>
        <script type="application/ld+json">
            <?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
        </script>
        <?php
    }
}
