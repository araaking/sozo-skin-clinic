<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('custom_siloam_blog_shortcode')) {
    // Mendaftarkan Shortcode [custom_blog_siloam_style]
    function custom_siloam_blog_shortcode($atts) {
        $atts = shortcode_atts(array(
            'posts'         => 8,
            'section_title' => 'Berita & Healthpedia',
            'section_desc'  => 'Temukan informasi kesehatan dan kecantikan yang bermanfaat untuk hidup lebih sehat melalui artikel blog kami.',
            'blog_url'      => 'https://sozoskinclinic.com/blog/'
        ), $atts);

        // Query artikel terbaru
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => $atts['posts'],
            'post_status'    => 'publish'
        );
        $query = new WP_Query($args);

        if (!$query->have_posts()) {
            return '<p style="text-align:center !important;">Belum ada artikel yang diterbitkan.</p>';
        }

        // Daftar Kategori & URL Direct
        $categories = array(
            'hair'             => array('name' => 'Hair', 'url' => 'https://sozoskinclinic.com/blog/category/hair/'),
            'slimming'         => array('name' => 'Slimming', 'url' => 'https://sozoskinclinic.com/blog/category/slimming/'),
            'skin'             => array('name' => 'Skin', 'url' => 'https://sozoskinclinic.com/blog/category/skin/'),
            'gaya-hidup-sehat' => array('name' => 'Gaya Hidup Sehat', 'url' => 'https://sozoskinclinic.com/blog/category/gaya-hidup-sehat/')
        );

        ob_start();
        ?>

        <!-- Import Font Poppins -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <style>
            /* --- RESET & SECTION BASE --- */
            .sozo-siloam-blog-section,
            .sozo-siloam-blog-section * {
                box-sizing: border-box !important;
            }

            .sozo-siloam-blog-section {
                font-family: 'Poppins', sans-serif !important;
                padding: 40px 0 !important;
                width: 100% !important;
                background: transparent !important;
            }

            .sozo-siloam-blog-container {
                max-width: 1200px !important;
                margin: 0 auto !important;
                display: grid !important;
                grid-template-columns: 320px 1fr !important;
                gap: 40px !important;
                align-items: start !important;
            }

            /* --- SIDEBAR KIRI --- */
            .sozo-siloam-sidebar h2 {
                font-family: 'Poppins', sans-serif !important;
                font-size: 2.2rem !important;
                font-weight: 800 !important;
                color: #1A2080 !important;
                margin: 0 0 16px 0 !important;
                padding: 0 !important;
                line-height: 1.2 !important;
                border: none !important;
            }

            .sozo-siloam-sidebar p {
                font-family: 'Poppins', sans-serif !important;
                font-size: 0.95rem !important;
                color: #475569 !important;
                line-height: 1.6 !important;
                margin: 0 0 24px 0 !important;
                padding: 0 !important;
            }

            .sozo-siloam-link-all {
                display: inline-flex !important;
                align-items: center !important;
                gap: 8px !important;
                color: #1A2080 !important;
                font-weight: 600 !important;
                font-size: 0.95rem !important;
                text-decoration: none !important;
                transition: transform 0.3s ease, color 0.3s ease !important;
                margin-bottom: 35px !important;
                background: none !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
            }

            .sozo-siloam-link-all:hover {
                transform: translateX(4px) !important;
                color: #11155a !important;
                text-decoration: none !important;
            }

            .sozo-siloam-popular-wrapper {
                display: block !important;
            }

            .sozo-siloam-popular-title {
                font-size: 0.85rem !important;
                font-weight: 600 !important;
                color: #888888 !important;
                margin-bottom: 12px !important;
            }

            .sozo-siloam-popular-tags {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
            }

            .sozo-siloam-tag {
                display: inline-block !important;
                padding: 6px 16px !important;
                border: 1px solid #1A2080 !important;
                border-radius: 50px !important;
                color: #1A2080 !important;
                font-size: 0.8rem !important;
                font-weight: 500 !important;
                text-decoration: none !important;
                background: #ffffff !important;
                transition: all 0.3s ease !important;
                line-height: 1.4 !important;
            }

            .sozo-siloam-tag:hover {
                background-color: #1A2080 !important;
                color: #ffffff !important;
                text-decoration: none !important;
            }

            /* --- KONTEN KANAN --- */
            .sozo-siloam-main {
                overflow: hidden !important;
                display: flex !important;
                flex-direction: column !important;
                gap: 20px !important;
            }

            /* Category Link Tabs */
            .sozo-siloam-tabs {
                display: flex !important;
                gap: 10px !important;
                overflow-x: auto !important;
                padding-bottom: 8px !important;
                scrollbar-width: thin !important;
                margin: 0 !important;
                list-style: none !important;
            }

            .sozo-siloam-tabs::-webkit-scrollbar {
                height: 4px !important;
            }

            .sozo-siloam-tabs::-webkit-scrollbar-thumb {
                background: #cbd5e1 !important;
                border-radius: 4px !important;
            }

            .sozo-tab-link {
                display: inline-block !important;
                padding: 8px 20px !important;
                border-radius: 50px !important;
                border: 1px solid #1A2080 !important;
                background: #ffffff !important;
                color: #1A2080 !important;
                font-family: 'Poppins', sans-serif !important;
                font-size: 0.85rem !important;
                font-weight: 600 !important;
                white-space: nowrap !important;
                text-decoration: none !important;
                transition: all 0.3s ease !important;
                line-height: 1.4 !important;
            }

            .sozo-tab-link:hover {
                background-color: #1A2080 !important;
                color: #ffffff !important;
                text-decoration: none !important;
            }

            /* Scrollable Cards Wrapper */
            .sozo-siloam-scroll-wrapper {
                display: flex !important;
                gap: 20px !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory !important;
                padding: 10px 5px 20px 5px !important;
                scrollbar-width: thin !important;
                scrollbar-color: #1A2080 #E9DFD5 !important;
                margin: 0 !important;
            }

            .sozo-siloam-scroll-wrapper::-webkit-scrollbar {
                height: 6px !important;
            }

            .sozo-siloam-scroll-wrapper::-webkit-scrollbar-track {
                background: #E9DFD5 !important;
                border-radius: 10px !important;
            }

            .sozo-siloam-scroll-wrapper::-webkit-scrollbar-thumb {
                background: #1A2080 !important;
                border-radius: 10px !important;
            }

            /* Card Style */
            .sozo-siloam-card {
                flex: 0 0 280px !important;
                max-width: 280px !important;
                scroll-snap-align: start !important;
                background: #ffffff !important;
                border-radius: 16px !important;
                overflow: hidden !important;
                border: 1px solid #e2e8f0 !important;
                box-shadow: 0 4px 20px rgba(0,0,0,0.03) !important;
                transition: all 0.3s ease !important;
                display: flex !important;
                flex-direction: column !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .sozo-siloam-card:hover {
                transform: translateY(-6px) !important;
                box-shadow: 0 12px 30px rgba(26, 32, 128, 0.12) !important;
                border-color: #1A2080 !important;
            }

            .sozo-siloam-thumb {
                width: 100% !important;
                height: 180px !important;
                overflow: hidden !important;
                background: #f1f5f9 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .sozo-siloam-thumb a {
                display: block !important;
                width: 100% !important;
                height: 100% !important;
            }

            .sozo-siloam-thumb img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                transition: transform 0.4s ease !important;
                margin: 0 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .sozo-siloam-card:hover .sozo-siloam-thumb img {
                transform: scale(1.06) !important;
            }

            .sozo-siloam-body {
                padding: 20px !important;
                display: flex !important;
                flex-direction: column !important;
                flex-grow: 1 !important;
                justify-content: space-between !important;
                background: transparent !important;
            }

            .sozo-siloam-title {
                font-family: 'Poppins', sans-serif !important;
                font-size: 1rem !important;
                font-weight: 700 !important;
                line-height: 1.4 !important;
                margin: 0 0 16px 0 !important;
                padding: 0 !important;
                border: none !important;
            }

            .sozo-siloam-title a {
                color: #1A2080 !important;
                text-decoration: none !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 3 !important;
                -webkit-box-orient: vertical !important;
                overflow: hidden !important;
                background: none !important;
                box-shadow: none !important;
            }

            .sozo-siloam-title a:hover {
                opacity: 0.8 !important;
                text-decoration: none !important;
            }

            .sozo-siloam-readmore {
                color: #1A2080 !important;
                font-weight: 600 !important;
                font-size: 0.85rem !important;
                text-decoration: none !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 6px !important;
                transition: gap 0.3s ease !important;
                background: none !important;
                padding: 0 !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }

            .sozo-siloam-readmore:hover {
                gap: 10px !important;
                text-decoration: none !important;
            }

            /* --- RESPONSIVE MOBILE FIX --- */
            @media (max-width: 991px) {
                .sozo-siloam-blog-section {
                    padding: 30px 0 !important;
                }

                .sozo-siloam-blog-container {
                    grid-template-columns: 1fr !important;
                    gap: 20px !important;
                    padding: 0 20px !important;
                }

                .sozo-siloam-sidebar h2 {
                    font-size: 1.8rem !important;
                }

                .sozo-siloam-link-all {
                    margin-bottom: 10px !important;
                }

                .sozo-siloam-popular-wrapper {
                    display: none !important;
                }

                .sozo-siloam-tabs {
                    margin: 0 -20px !important;
                    padding: 0 20px 8px 20px !important;
                }

                .sozo-siloam-scroll-wrapper {
                    margin: 0 -20px !important;
                    padding: 10px 20px 20px 20px !important;
                }
            }
        </style>

        <div class="sozo-siloam-blog-section">
            <div class="sozo-siloam-blog-container">
                
                <!-- Kolom Kiri -->
                <div class="sozo-siloam-sidebar">
                    <h2><?php echo esc_html($atts['section_title']); ?></h2>
                    <p><?php echo esc_html($atts['section_desc']); ?></p>
                    
                    <a href="<?php echo esc_url($atts['blog_url']); ?>" class="sozo-siloam-link-all">
                        Lihat Semua Artikel 
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>

                    <div class="sozo-siloam-popular-wrapper">
                        <div class="sozo-siloam-popular-title">Atau Telusuri Topik Populer</div>
                        <div class="sozo-siloam-popular-tags">
                            <?php foreach ($categories as $cat) : ?>
                                <a href="<?php echo esc_url($cat['url']); ?>" class="sozo-siloam-tag">
                                    <?php echo esc_html($cat['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="sozo-siloam-main">
                    <!-- Tab Tautan Kategori Langsung Redirect -->
                    <div class="sozo-siloam-tabs">
                        <?php foreach ($categories as $cat) : ?>
                            <a href="<?php echo esc_url($cat['url']); ?>" class="sozo-tab-link">
                                <?php echo esc_html($cat['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Horizontal Scroll Cards -->
                    <div class="sozo-siloam-scroll-wrapper">
                        <?php while($query->have_posts()) : $query->the_post(); ?>
                            <div class="sozo-siloam-card">
                                <div class="sozo-siloam-thumb">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if(has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium_large'); ?>
                                        <?php else : ?>
                                            <img src="https://via.placeholder.com/300x200" alt="<?php the_title_attribute(); ?>">
                                        <?php endif; ?>
                                    </a>
                                </div>
                                
                                <div class="sozo-siloam-body">
                                    <h3 class="sozo-siloam-title">
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    
                                    <a href="<?php the_permalink(); ?>" class="sozo-siloam-readmore">
                                        Selengkapnya 
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                </div>

            </div>
        </div>

        <?php
        return ob_get_clean();
    }
    add_shortcode('custom_blog_siloam_style', 'custom_siloam_blog_shortcode');
}

if (!function_exists('sozo_homepage_shortcode')) {
    add_shortcode('sozo', 'sozo_homepage_shortcode');

    function sozo_homepage_shortcode() {
        ob_start();
        ?>
<!-- Font resmi Sozo: Poppins 400-800 + Playfair Display Italic untuk aksen angka proof strip -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,600;1,700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* ============================================================
       HERO SECTION V2-A — FULL-WIDTH CAROUSEL + INTEGRATED PROOF STRIP
       Token Sozo Design System V1.1 (Elementor Safe)
       ============================================================ */
    .sozo-hero-v2a {
        --color-brand-primary: #1A2080;
        --color-brand-almond: #E9DFD5;
        --color-white: #FFFFFF;
        --hero-bg-top: #3C0A13;
        --hero-bg-mid: #440B13;
        --hero-bg-bottom: #3E0911;
        --hero-border: rgba(233, 223, 213, 0.26);

        --font-family-primary: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        --font-family-editorial: "Playfair Display", Georgia, "Times New Roman", serif;
        --container-max: 1280px;
        --container-pad: 32px;
        --radius-full: 999px;
        --duration-fast: 180ms;
        --ease-standard: ease;

        width: 100% !important;
        background-color: var(--hero-bg-bottom) !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        color: var(--color-white) !important;
        line-height: 1.5 !important;
    }

    @media (max-width: 768px) {
        .sozo-hero-v2a {
            --container-pad: 20px;
        }
    }

    .sozo-hero-v2a,
    .sozo-hero-v2a *,
    .sozo-hero-v2a *::before,
    .sozo-hero-v2a *::after {
        box-sizing: border-box !important;
    }

    .sozo-hero-v2a a {
        text-decoration: none !important;
    }

    /* ============ FULL-WIDTH CAROUSEL STAGE ============ */
    .sozo-hero-v2a .v2a-stage {
        position: relative !important;
        width: 100% !important;
        overflow: hidden !important;
        background: linear-gradient(180deg, var(--hero-bg-top) 0%, var(--hero-bg-mid) 50%, var(--hero-bg-bottom) 100%) !important;
    }

    .sozo-hero-v2a .v2a-track {
        display: flex !important;
        width: 100% !important;
        transition: transform 0.95s cubic-bezier(0.22, 1, 0.36, 1) !important;
        will-change: transform !important;
    }

    .sozo-hero-v2a .v2a-slide {
        flex: 0 0 100% !important;
        width: 100% !important;
        min-height: clamp(540px, 43vw, 680px) !important;
        position: relative !important;
        overflow: hidden !important;
    }

    /* ---- SLIDE 1: HERO UTAMA SEO (FULL-BLEED) ---- */
    .sozo-hero-v2a .v2a-slide--hero {
        display: flex !important;
        align-items: center !important;
        padding: 50px 0 74px 0 !important;
        background: linear-gradient(180deg, var(--hero-bg-top) 0%, var(--hero-bg-mid) 50%, var(--hero-bg-bottom) 100%) !important;
    }

    .sozo-hero-v2a .v2a-hero-media {
        position: absolute !important;
        top: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: min(100%, 1440px) !important;
        z-index: 0 !important;
        pointer-events: none !important;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 18%, #000 100%) !important;
        mask-image: linear-gradient(to right, transparent 0%, #000 18%, #000 100%) !important;
    }

    .sozo-hero-v2a .v2a-hero-bg-img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        object-position: right 16% !important;
        display: block !important;
    }

    .sozo-hero-v2a .v2a-hero-scrim {
        position: absolute !important;
        inset: 0 !important;
        z-index: 1 !important;
        pointer-events: none !important;
        background: linear-gradient(
            90deg,
            rgba(60, 10, 19, 0.90) 0%,
            rgba(62, 9, 17, 0.66) 40%,
            rgba(62, 9, 17, 0.16) 60%,
            rgba(62, 9, 17, 0) 78%
        ) !important;
    }

    .sozo-hero-v2a .v2a-inner {
        position: relative !important;
        z-index: 2 !important;
        width: min(100% - (var(--container-pad) * 2), var(--container-max)) !important;
        margin-inline: auto !important;
    }

    .sozo-hero-v2a .v2a-hero-content {
        max-width: 650px !important;
        text-align: left !important;
    }

    .sozo-hero-v2a .v2a-lockup-wrap {
        margin: 0 0 12px 0 !important;
    }

    .sozo-hero-v2a .v2a-lockup {
        display: block !important;
        height: 168px !important;
        width: auto !important;
        max-width: 340px !important;
        object-fit: contain !important;
        object-position: left center !important;
        margin: -34px 0 -36px -6px !important;
        filter: drop-shadow(0 6px 16px rgba(24, 3, 8, 0.30)) !important;
    }

    .sozo-hero-v2a .v2a-title {
        margin: 0 0 14px 0 !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        font-size: clamp(30px, 3.2vw, 44px) !important;
        font-weight: 700 !important;
        line-height: 1.18 !important;
        color: var(--color-white) !important;
        text-wrap: balance;
    }

    .sozo-hero-v2a .v2a-desc {
        margin: 0 0 28px 0 !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        font-size: 16px !important;
        font-weight: 400 !important;
        line-height: 1.7 !important;
        color: rgba(255, 245, 240, 0.88) !important;
    }

    .sozo-hero-v2a .v2a-cta {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 14px !important;
    }

    .sozo-hero-v2a .v2a-btn {
        flex: 0 0 auto !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        min-height: 48px !important;
        padding: 0 28px !important;
        border: 1px solid transparent !important;
        border-radius: var(--radius-full) !important;
        font-family: var(--font-family-primary) !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition:
            background-color var(--duration-fast) var(--ease-standard),
            border-color var(--duration-fast) var(--ease-standard),
            transform var(--duration-fast) var(--ease-standard) !important;
    }

    .sozo-hero-v2a .v2a-btn:hover {
        transform: translateY(-1px) !important;
    }

    .sozo-hero-v2a .v2a-btn__icon {
        width: 16px !important;
        height: 16px !important;
        flex: none !important;
        stroke: currentColor !important;
        fill: none !important;
    }

    .sozo-hero-v2a .v2a-btn--primary,
    .sozo-hero-v2a .v2a-btn--primary:visited {
        background-color: var(--color-white) !important;
        color: var(--color-brand-primary) !important;
    }

    .sozo-hero-v2a .v2a-btn--primary:hover {
        background-color: var(--color-brand-almond) !important;
        color: var(--color-brand-primary) !important;
    }

    .sozo-hero-v2a .v2a-btn--outline,
    .sozo-hero-v2a .v2a-btn--outline:visited {
        background-color: transparent !important;
        border-color: rgba(255, 255, 255, 0.72) !important;
        color: var(--color-white) !important;
    }

    .sozo-hero-v2a .v2a-btn--outline:hover {
        background-color: rgba(255, 255, 255, 0.14) !important;
        border-color: var(--color-white) !important;
    }

    /* ---- SLIDE 2 & 3: PROMO BANNER FULL-BLEED (DESKTOP 21:9 + MOBILE 1:1 VIA <picture>) ---- */
    .sozo-hero-v2a .v2a-slide--banner {
        display: block !important;
        background: linear-gradient(135deg, #680D1B 0%, #470914 58%, #B44D6D 100%) !important;
    }

    .sozo-hero-v2a .v2a-banner-link {
        position: relative !important;
        z-index: 1 !important;
        display: block !important;
        width: 100% !important;
        height: 100% !important;
        min-height: clamp(540px, 43vw, 680px) !important;
        padding: 0 !important;
    }

    .sozo-hero-v2a .v2a-banner-picture {
        display: block !important;
        width: 100% !important;
        height: 100% !important;
    }

    .sozo-hero-v2a .v2a-banner-img {
        position: absolute !important;
        inset: 0 !important;
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        object-position: center 50% !important;
        display: block !important;
    }

    .sozo-hero-v2a .v2a-banner-img--top {
        object-position: center 30% !important;
    }

    .sozo-hero-v2a .v2a-slide--cimahi {
        background: linear-gradient(90deg, #0075FF 0%, #0038D8 28%, #0012AA 52%, #0058D0 74%, #00AEE0 100%) !important;
    }

    @media (max-width: 440px) {
        /* Naikkan sedikit gambar supaya tanggal tidak tertutup titik slider */
        .sozo-hero-v2a .v2a-slide--cimahi .v2a-banner-img {
            object-position: center 62% !important;
        }
    }

    /* Tablet: slide lebih tinggi dari rasio gambar, jadi tampilkan utuh menempel di bawah */
    @media (min-width: 769px) and (max-width: 1100px) {
        /* Latar = 2% baris teratas gambar yang ditarik, supaya warna sambungan sama persis */
        .sozo-hero-v2a .v2a-slide--cimahi {
            background: url("https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/grand-opening-cimahi-scaled.webp") center top / 100% 5000% no-repeat #0012AA !important;
        }

        .sozo-hero-v2a .v2a-banner-img--cimahi {
            top: auto !important;
            height: auto !important;
            aspect-ratio: 2560 / 1097 !important;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 3%) !important;
            mask-image: linear-gradient(to bottom, transparent 0%, #000 3%) !important;
        }
    }

    @media (min-width: 769px) {
        /* Crop condong ke atas supaya kepala model tidak terpotong di layar lebar */
        .sozo-hero-v2a .v2a-banner-img--cimahi {
            object-position: center 15% !important;
        }
    }

    @media (min-width: 769px) {
        .sozo-hero-v2a .v2a-slide--promo-grid {
            background: radial-gradient(ellipse 85% 90% at 50% 45%, #731331 0%, #5B0C21 58%, #470818 100%) !important;
        }

        .sozo-hero-v2a .v2a-slide--promo-grid .v2a-banner-link {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 16px 64px 40px 64px !important;
        }

        .sozo-hero-v2a .v2a-slide--promo-grid .v2a-banner-picture {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
        }

        .sozo-hero-v2a .v2a-slide--promo-grid .v2a-banner-img--top {
            position: static !important;
            inset: auto !important;
            width: auto !important;
            height: auto !important;
            max-width: min(100%, 1380px) !important;
            max-height: calc(clamp(540px, 43vw, 680px) - 56px) !important;
            object-fit: contain !important;
            object-position: center center !important;
            -webkit-mask-image:
                linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%),
                linear-gradient(to bottom, transparent 0%, #000 5%, #000 88%, transparent 100%) !important;
            -webkit-mask-composite: source-in !important;
            mask-image:
                linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%),
                linear-gradient(to bottom, transparent 0%, #000 5%, #000 88%, transparent 100%) !important;
            mask-composite: intersect !important;
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .sozo-hero-v2a .v2a-slide--promo-grid .v2a-banner-link {
            padding: 12px 54px 36px 54px !important;
        }

        .sozo-hero-v2a .v2a-slide--promo-grid .v2a-banner-img--top {
            max-height: calc(clamp(380px, 43vw, 460px) - 48px) !important;
        }
    }

    /* ---- CAROUSEL ARROWS & OVERLAY DOTS (KONTRAS AMAN DI SLIDE GELAP & TERANG) ---- */
    .sozo-hero-v2a .v2a-arrow {
        position: absolute !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        z-index: 6 !important;
        width: 42px !important;
        height: 42px !important;
        border-radius: 50% !important;
        border: 1px solid rgba(255, 255, 255, 0.34) !important;
        background: rgba(36, 4, 12, 0.52) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        box-shadow: 0 6px 18px rgba(23, 23, 21, 0.22) !important;
        color: var(--color-white) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        padding: 0 !important;
        transition: background-color var(--duration-fast) var(--ease-standard), color var(--duration-fast) var(--ease-standard) !important;
    }

    .sozo-hero-v2a .v2a-arrow:hover {
        background: var(--color-white) !important;
        color: var(--color-brand-primary) !important;
    }

    .sozo-hero-v2a .v2a-arrow--prev { left: 20px !important; }
    .sozo-hero-v2a .v2a-arrow--next { right: 20px !important; }

    .sozo-hero-v2a .v2a-dots {
        position: absolute !important;
        left: 50% !important;
        bottom: 12px !important;
        transform: translateX(-50%) !important;
        z-index: 6 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        padding: 6px 12px !important;
        border-radius: var(--radius-full) !important;
        background: rgba(36, 4, 12, 0.58) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
    }

    .sozo-hero-v2a .v2a-dot {
        width: 8px !important;
        height: 8px !important;
        border-radius: var(--radius-full) !important;
        border: none !important;
        background-color: rgba(255, 255, 255, 0.48) !important;
        padding: 0 !important;
        cursor: pointer !important;
        transition: width 0.25s ease, background-color 0.25s ease !important;
    }

    .sozo-hero-v2a .v2a-dot.is-active {
        width: 26px !important;
        background-color: var(--color-white) !important;
    }

    /* ============================================================
       PROOF STRIP INTEGRATED (3 Item di Dalam Slide 1, Gaya V1)
       ============================================================ */
    .sozo-hero-v2a .v2a-proof {
        list-style: none !important;
        display: flex !important;
        align-items: flex-start !important;
        gap: 24px !important;
        flex-wrap: nowrap !important;
        margin: 34px 0 0 0 !important;
        padding: 24px 0 0 0 !important;
        border-top: 1px solid var(--hero-border) !important;
        max-width: 650px !important;
    }

    .sozo-hero-v2a .v2a-proof__item {
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
        flex: 0 1 auto !important;
    }

    .sozo-hero-v2a .v2a-proof__item + .v2a-proof__item {
        padding-left: 24px !important;
        border-left: 1px solid rgba(252, 224, 216, 0.18) !important;
    }

    .sozo-hero-v2a .v2a-proof__link {
        display: flex !important;
        flex-direction: column !important;
        gap: 6px !important;
        color: inherit !important;
        transition: opacity var(--duration-fast) var(--ease-standard) !important;
    }

    .sozo-hero-v2a .v2a-proof__value {
        display: inline-flex !important;
        align-items: baseline !important;
        gap: 5px !important;
        line-height: 1.05 !important;
        white-space: nowrap !important;
    }

    .sozo-hero-v2a .v2a-proof__num {
        font-family: var(--font-family-editorial) !important;
        font-style: italic !important;
        font-weight: 700 !important;
        font-size: clamp(27px, 2.3vw, 34px) !important;
        line-height: 0.98 !important;
        letter-spacing: -0.02em !important;
        color: #FCE0D8 !important;
        text-shadow: 0 2px 16px rgba(252, 224, 216, 0.25) !important;
        transition: color var(--duration-fast) var(--ease-standard) !important;
    }

    .sozo-hero-v2a .v2a-proof__link:hover .v2a-proof__num {
        color: var(--color-white) !important;
    }

    .sozo-hero-v2a .v2a-proof__unit {
        font-family: var(--font-family-primary) !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        color: rgba(255, 245, 240, 0.92) !important;
    }

    .sozo-hero-v2a .v2a-proof__label {
        font-family: var(--font-family-primary) !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        letter-spacing: 0.055em !important;
        text-transform: uppercase !important;
        line-height: 1.38 !important;
        color: rgba(255, 245, 240, 0.68) !important;
        white-space: nowrap !important;
    }

    /* ============================================================
       RESPONSIVE (1420 / 1024 / 768 / 380)
       ============================================================ */
    @media (min-width: 769px) and (max-width: 1420px) {
        .sozo-hero-v2a .v2a-slide--hero .v2a-inner {
            padding-inline: 44px !important;
        }
    }

    @media (max-width: 1024px) {
        .sozo-hero-v2a .v2a-slide,
        .sozo-hero-v2a .v2a-banner-link {
            min-height: clamp(380px, 43vw, 460px) !important;
        }

        .sozo-hero-v2a .v2a-hero-content {
            max-width: 560px !important;
        }

        .sozo-hero-v2a .v2a-proof {
            gap: 16px !important;
        }

        .sozo-hero-v2a .v2a-proof__item + .v2a-proof__item {
            padding-left: 16px !important;
        }

        .sozo-hero-v2a .v2a-proof__num {
            font-size: 24px !important;
        }

        .sozo-hero-v2a .v2a-proof__unit {
            font-size: 12.5px !important;
        }

        .sozo-hero-v2a .v2a-proof__label {
            font-size: 10px !important;
            white-space: normal !important;
        }
    }

    @media (max-width: 768px) {
        .sozo-hero-v2a .v2a-slide {
            min-height: 0 !important;
        }

        .sozo-hero-v2a .v2a-slide--hero {
            display: block !important;
            padding: 0 !important;
        }

        .sozo-hero-v2a .v2a-hero-media {
            position: absolute !important;
            top: 0 !important;
            right: 0 !important;
            bottom: auto !important;
            width: 100% !important;
            height: clamp(245px, 64vw, 330px) !important;
            -webkit-mask-image: none !important;
            mask-image: none !important;
        }

        .sozo-hero-v2a .v2a-hero-bg-img {
            object-position: 95% 10% !important;
        }

        .sozo-hero-v2a .v2a-hero-scrim {
            inset: 0 0 -2px 0 !important;
            background:
                linear-gradient(
                    to bottom,
                    rgba(60, 10, 19, 0) 0%,
                    rgba(60, 10, 19, 0) 52%,
                    rgba(62, 9, 17, 0.80) 78%,
                    #3E0911 94%,
                    #3E0911 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(60, 10, 19, 0.88) 0%,
                    rgba(62, 9, 17, 0.56) 44%,
                    rgba(62, 9, 17, 0) 64%
                ) !important;
        }

        .sozo-hero-v2a .v2a-inner {
            padding: 20px 0 54px 0 !important;
        }

        .sozo-hero-v2a .v2a-hero-content {
            max-width: 100% !important;
        }

        .sozo-hero-v2a .v2a-lockup-wrap {
            max-width: 54% !important;
            margin: 0 0 8px 0 !important;
        }

        .sozo-hero-v2a .v2a-lockup {
            height: clamp(82px, 22vw, 120px) !important;
            max-width: 100% !important;
            margin: -18px 0 -20px -4px !important;
        }

        .sozo-hero-v2a .v2a-title {
            max-width: 54% !important;
            margin: 0 0 6px 0 !important;
            font-size: clamp(17px, 4.4vw, 22px) !important;
            line-height: 1.2 !important;
        }

        .sozo-hero-v2a .v2a-desc {
            max-width: 52% !important;
            margin: 0 0 16px 0 !important;
            font-size: clamp(11px, 2.7vw, 12.5px) !important;
            line-height: 1.45 !important;
        }

        .sozo-hero-v2a .v2a-cta {
            gap: 8px !important;
            justify-content: flex-start !important;
        }

        .sozo-hero-v2a .v2a-btn {
            height: 32px !important;
            min-height: 32px !important;
            padding: 0 14px !important;
            font-size: 10.5px !important;
            gap: 5px !important;
        }

        .sozo-hero-v2a .v2a-btn__icon {
            width: 11px !important;
            height: 11px !important;
        }

        .sozo-hero-v2a .v2a-cta .v2a-btn--primary,
        .sozo-hero-v2a .v2a-cta .v2a-btn--outline {
            flex: 0 1 auto !important;
            min-width: 0 !important;
        }

        .sozo-hero-v2a .v2a-banner-link {
            position: absolute !important;
            inset: 0 !important;
            display: block !important;
            min-height: 0 !important;
            height: 100% !important;
            padding: 0 !important;
            overflow: hidden !important;
        }

        .sozo-hero-v2a .v2a-banner-picture {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
        }

        .sozo-hero-v2a .v2a-banner-img {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: center 42% !important;
        }

        .sozo-hero-v2a .v2a-banner-img--top {
            object-position: center 28% !important;
        }

        .sozo-hero-v2a .v2a-arrow {
            display: flex !important;
            top: auto !important;
            bottom: 9px !important;
            transform: none !important;
            width: 28px !important;
            height: 28px !important;
            background: rgba(36, 4, 12, 0.58) !important;
            border: 1px solid rgba(255, 255, 255, 0.30) !important;
            box-shadow: 0 3px 10px rgba(20, 2, 7, 0.28) !important;
        }

        .sozo-hero-v2a .v2a-arrow svg {
            width: 13px !important;
            height: 13px !important;
        }

        .sozo-hero-v2a .v2a-arrow--prev { left: 14px !important; }
        .sozo-hero-v2a .v2a-arrow--next { right: 14px !important; }

        .sozo-hero-v2a .v2a-dots {
            bottom: 12px !important;
            padding: 5px 10px !important;
        }

        /* Proof strip 3 kolom menyatu di bawah CTA dalam Slide 1 */
        .sozo-hero-v2a .v2a-proof {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 10px !important;
            margin: 22px 0 0 0 !important;
            padding: 18px 0 0 0 !important;
            max-width: 100% !important;
        }

        .sozo-hero-v2a .v2a-proof__item + .v2a-proof__item {
            padding-left: 10px !important;
        }

        .sozo-hero-v2a .v2a-proof__link {
            gap: 4px !important;
        }

        .sozo-hero-v2a .v2a-proof__value {
            flex-wrap: wrap !important;
            white-space: normal !important;
            column-gap: 4px !important;
            row-gap: 2px !important;
        }

        .sozo-hero-v2a .v2a-proof__num {
            font-size: clamp(17px, 4.8vw, 23px) !important;
        }

        .sozo-hero-v2a .v2a-proof__unit {
            font-size: clamp(9.5px, 2.6vw, 11.5px) !important;
        }

        .sozo-hero-v2a .v2a-proof__label {
            font-size: 9.5px !important;
            letter-spacing: 0.03em !important;
            line-height: 1.32 !important;
            white-space: normal !important;
        }
    }

    @media (min-width: 481px) and (max-width: 768px) {
        .sozo-hero-v2a .v2a-banner-img {
            object-fit: contain !important;
            object-position: center center !important;
        }
    }

    @media (max-width: 380px) {
        .sozo-hero-v2a .v2a-title {
            font-size: 16px !important;
        }

        .sozo-hero-v2a .v2a-desc {
            font-size: 10.5px !important;
        }

        .sozo-hero-v2a .v2a-btn {
            height: 30px !important;
            min-height: 30px !important;
            font-size: 10px !important;
            padding: 0 11px !important;
            gap: 4px !important;
        }

        .sozo-hero-v2a .v2a-proof {
            gap: 8px !important;
        }

        .sozo-hero-v2a .v2a-proof__item + .v2a-proof__item {
            padding-left: 8px !important;
        }

        .sozo-hero-v2a .v2a-proof__num {
            font-size: 17px !important;
        }

        .sozo-hero-v2a .v2a-proof__unit {
            font-size: 9.5px !important;
        }

        .sozo-hero-v2a .v2a-proof__label {
            font-size: 9px !important;
        }
    }

    /* ============================================================
       SLIDE KOREAN LHALA PEEL (latar cerah, teks dari HTML)
       ============================================================ */
    .sozo-hero-v2a .v2a-slide--lhala {
        display: flex !important;
        align-items: center !important;
        padding: 50px 0 74px 0 !important;
        background: #F4F8FA !important;
    }

    .sozo-hero-v2a .v2a-lhala__media {
        position: absolute !important;
        inset: 0 !important;
        z-index: 0 !important;
        display: block !important;
        pointer-events: none !important;
    }

    .sozo-hero-v2a .v2a-lhala__img {
        display: block !important;
        width: 100% !important;
        height: 100% !important;
        max-width: none !important;
        object-fit: cover !important;
        object-position: right 30% !important;
    }

    .sozo-hero-v2a .v2a-lhala__content {
        max-width: 560px !important;
        text-align: left !important;
    }

    .sozo-hero-v2a .v2a-lhala__logo {
        display: block !important;
        width: auto !important;
        height: 30px !important;
        max-width: none !important;
        margin: 0 0 22px -4px !important;
    }

    .sozo-hero-v2a .v2a-lhala__title {
        margin: 0 0 14px 0 !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        font-size: clamp(34px, 3.9vw, 56px) !important;
        font-weight: 700 !important;
        line-height: 1.12 !important;
        letter-spacing: -0.02em !important;
        color: var(--color-brand-primary) !important;
        text-wrap: balance;
    }

    .sozo-hero-v2a .v2a-lhala__desc {
        margin: 0 0 26px 0 !important;
        padding: 0 !important;
        max-width: 500px !important;
        font-family: var(--font-family-primary) !important;
        font-size: 17px !important;
        font-weight: 400 !important;
        line-height: 1.6 !important;
        color: #475569 !important;
        text-wrap: balance;
    }

    .sozo-hero-v2a .v2a-lhala__price {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: baseline !important;
        column-gap: 14px !important;
        margin: 0 0 26px 0 !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        color: var(--color-brand-primary) !important;
    }

    .sozo-hero-v2a .v2a-lhala__from {
        flex: 0 0 100% !important;
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.4 !important;
    }

    .sozo-hero-v2a .v2a-lhala__now {
        font-size: clamp(46px, 5vw, 72px) !important;
        font-weight: 700 !important;
        line-height: 1.05 !important;
        letter-spacing: -0.03em !important;
    }

    .sozo-hero-v2a .v2a-lhala__now sup {
        position: relative !important;
        top: -0.1em !important;
        margin-left: 2px !important;
        font-size: 0.42em !important;
        font-weight: 600 !important;
        line-height: 0 !important;
        vertical-align: super !important;
    }

    .sozo-hero-v2a .v2a-lhala__old {
        font-size: clamp(18px, 1.7vw, 24px) !important;
        font-weight: 500 !important;
        color: #64748B !important;
        text-decoration: line-through !important;
    }

    .sozo-hero-v2a .v2a-lhala__btn,
    .sozo-hero-v2a .v2a-lhala__btn:visited {
        background-color: var(--color-brand-primary) !important;
        color: var(--color-white) !important;
    }

    .sozo-hero-v2a .v2a-lhala__btn:hover {
        background-color: #2A33A3 !important;
        color: var(--color-white) !important;
    }

    .sozo-hero-v2a .v2a-lhala__btn:focus-visible {
        outline: 2px solid var(--color-brand-primary) !important;
        outline-offset: 3px !important;
    }

    .sozo-hero-v2a .v2a-lhala__note {
        margin: 12px 0 0 0 !important;
        padding: 0 !important;
        font-family: var(--font-family-primary) !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        color: #64748B !important;
    }

    @media (min-width: 769px) and (max-width: 1420px) {
        .sozo-hero-v2a .v2a-slide--lhala .v2a-inner {
            padding-inline: 44px !important;
        }
    }

    /* Layar lebar: foto rata kanan selebar rasio aslinya (680px tinggi) supaya botol tidak terpotong */
    @media (min-width: 1588px) {
        .sozo-hero-v2a .v2a-lhala__media {
            left: auto !important;
            width: 1587px !important;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 18%) !important;
            mask-image: linear-gradient(to right, transparent 0%, #000 18%) !important;
        }
    }

    /* Tablet: kolom teks dipersempit supaya tidak menyentuh botol */
    @media (max-width: 1100px) {
        .sozo-hero-v2a .v2a-lhala__content {
            max-width: 36vw !important;
        }

        .sozo-hero-v2a .v2a-lhala__desc {
            font-size: 15px !important;
        }
    }

    @media (max-width: 768px) {
        .sozo-hero-v2a .v2a-slide--lhala {
            padding: 0 !important;
        }

        .sozo-hero-v2a .v2a-slide--lhala .v2a-inner {
            padding: 14px 0 44px 0 !important;
        }

        .sozo-hero-v2a .v2a-lhala__logo {
            height: 18px !important;
            margin: 0 0 10px -2px !important;
        }

        .sozo-hero-v2a .v2a-lhala__title {
            margin-bottom: 8px !important;
            font-size: clamp(21px, 6vw, 30px) !important;
        }

        .sozo-hero-v2a .v2a-lhala__desc {
            margin-bottom: 14px !important;
            font-size: clamp(12px, 3.2vw, 14px) !important;
            line-height: 1.5 !important;
        }

        .sozo-hero-v2a .v2a-lhala__price {
            column-gap: 8px !important;
            margin-bottom: 14px !important;
        }

        .sozo-hero-v2a .v2a-lhala__from {
            font-size: 12px !important;
        }

        .sozo-hero-v2a .v2a-lhala__now {
            font-size: clamp(33px, 9.6vw, 46px) !important;
        }

        .sozo-hero-v2a .v2a-lhala__old {
            font-size: 14px !important;
        }

        .sozo-hero-v2a .v2a-lhala__btn {
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 16px !important;
            font-size: 12px !important;
        }

        .sozo-hero-v2a .v2a-lhala__note {
            margin-top: 8px !important;
            font-size: 11px !important;
        }
    }

    /* HP: foto 1:1, teks di separuh kiri */
    @media (max-width: 600px) {
        .sozo-hero-v2a .v2a-lhala__content {
            max-width: 49% !important;
        }

        .sozo-hero-v2a .v2a-lhala__img {
            object-position: right 20% !important;
        }
    }

    @media (max-width: 380px) {
        .sozo-hero-v2a .v2a-lhala__price {
            column-gap: 5px !important;
        }

        .sozo-hero-v2a .v2a-lhala__now {
            font-size: 31px !important;
        }

        .sozo-hero-v2a .v2a-lhala__old {
            font-size: 12px !important;
        }
    }

    /* ============================================================
       NEW YEAR, NEW BEAUTY (mulai 1 Jan 2027) - slide 1, 4, 5
       ============================================================ */
    .sozo-hero-v2a .v2a-slide--ny,
    .sozo-hero-v2a .v2a-slide--ps,
    .sozo-hero-v2a .v2a-slide--tm {
        display: flex !important;
        align-items: center !important;
        padding: 40px 0 74px 0 !important;
    }

    /* ---- SLIDE 1: NEW YEAR ---- */
    .sozo-hero-v2a .v2a-slide--ny { background: linear-gradient(120deg, #5FB3B5 0%, #9FD0C4 35%, #E9EDC2 70%, #F7F1B5 100%) !important; }
    .sozo-hero-v2a .v2a-ny__media { position: absolute !important; top: 0 !important; right: 0 !important; bottom: 0 !important; width: min(100%, 1440px) !important; z-index: 0 !important; pointer-events: none !important; -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 14%) !important; mask-image: linear-gradient(to right, transparent 0%, #000 14%) !important; }
    .sozo-hero-v2a .v2a-ny__img { display: block !important; width: 100% !important; height: 100% !important; max-width: none !important; object-fit: cover !important; object-position: right 20% !important; }
    .sozo-hero-v2a .v2a-ny__scrim { position: absolute !important; inset: 0 !important; z-index: 1 !important; pointer-events: none !important; background: linear-gradient(90deg, rgba(255,250,253,.62) 0%, rgba(255,250,253,.40) 38%, rgba(255,250,253,0) 58%) !important; }
    .sozo-hero-v2a .v2a-ny__content { max-width: 620px !important; text-align: left !important; }
    .sozo-hero-v2a .v2a-ny__lockup { display: block !important; width: clamp(260px, 26vw, 380px) !important; height: auto !important; max-width: none !important; margin: 0 0 14px -8px !important; filter: drop-shadow(0 6px 14px rgba(110,23,101,.18)) !important; }
    .sozo-hero-v2a .v2a-ny__title { margin: 0 0 12px 0 !important; padding: 0 !important; font-family: var(--font-family-primary) !important; font-size: clamp(30px, 3.2vw, 44px) !important; font-weight: 700 !important; line-height: 1.18 !important; color: #6E1765 !important; }
    .sozo-hero-v2a .v2a-ny__desc { margin: 0 0 24px 0 !important; font-family: var(--font-family-primary) !important; font-size: 16px !important; font-weight: 500 !important; line-height: 1.6 !important; color: #4A3A55 !important; }
    .sozo-hero-v2a .v2a-ny__cta { display: flex !important; flex-wrap: wrap !important; gap: 12px !important; }
    .sozo-hero-v2a .v2a-ny__btn { display: inline-flex !important; align-items: center !important; gap: 8px !important; min-height: 48px !important; padding: 0 26px !important; border-radius: 999px !important; border: 1px solid transparent !important; font-family: var(--font-family-primary) !important; font-size: 14px !important; font-weight: 600 !important; line-height: 1 !important; white-space: nowrap !important; }
    .sozo-hero-v2a .v2a-ny__btn--primary, .sozo-hero-v2a .v2a-ny__btn--primary:visited { background: linear-gradient(100deg, #6E1765, #9C3290) !important; color: #FFFFFF !important; box-shadow: 0 8px 20px rgba(110,23,101,.25) !important; }
    .sozo-hero-v2a .v2a-ny__btn--outline, .sozo-hero-v2a .v2a-ny__btn--outline:visited { background: rgba(255,255,255,.55) !important; border-color: #6E1765 !important; color: #6E1765 !important; }
    .sozo-hero-v2a .v2a-ny__proof { display: flex !important; margin: 26px 0 0 0 !important; padding: 16px 0 0 0 !important; border-top: 1px solid rgba(110,23,101,.18) !important; list-style: none !important; }
    .sozo-hero-v2a .v2a-ny__proof li { margin: 0 !important; padding: 0 22px !important; border-left: 1px solid rgba(110,23,101,.18) !important; list-style: none !important; }
    .sozo-hero-v2a .v2a-ny__proof li:first-child { padding-left: 0 !important; border-left: 0 !important; }
    .sozo-hero-v2a .v2a-ny__proof a { display: block !important; }
    .sozo-hero-v2a .v2a-ny__big { display: block !important; font-family: var(--font-family-editorial) !important; font-style: italic !important; font-weight: 700 !important; font-size: 26px !important; line-height: 1.1 !important; color: #8E2A84 !important; }
    .sozo-hero-v2a .v2a-ny__small { display: block !important; margin-top: 4px !important; font-family: var(--font-family-primary) !important; font-size: 10.5px !important; font-weight: 600 !important; letter-spacing: .06em !important; text-transform: uppercase !important; color: #5B4A66 !important; }

    /* ---- SLIDE 4: PROMO SPECIAL JANUARI ---- */
    .sozo-hero-v2a .v2a-slide--ps,
    .sozo-hero-v2a .v2a-slide--tm {
        background:
            linear-gradient(rgba(255,255,255,.18) 1px, transparent 1px) 0 0 / 48px 48px,
            linear-gradient(90deg, rgba(255,255,255,.18) 1px, transparent 1px) 0 0 / 48px 48px,
            linear-gradient(120deg, #6DB8BA 0%, #A9D3C9 30%, #D9D3EC 62%, #F6EFB8 100%) !important;
    }
    .sozo-hero-v2a .v2a-slide--ps .v2a-inner { display: grid !important; grid-template-columns: 300px 1fr !important; gap: 36px !important; align-items: center !important; }
    .sozo-hero-v2a .v2a-ps__flower { position: absolute !important; z-index: 1 !important; height: auto !important; max-width: none !important; pointer-events: none !important; filter: drop-shadow(0 10px 18px rgba(110,23,101,.15)) !important; }
    .sozo-hero-v2a .v2a-ps__lockup { display: block !important; width: 100% !important; max-width: 280px !important; height: auto !important; margin: 0 0 6px -6px !important; }
    .sozo-hero-v2a .v2a-ps__pill, .sozo-hero-v2a .v2a-tm__pill { display: inline-block !important; padding: 6px 14px !important; border-radius: 999px !important; background: rgba(255,255,255,.78) !important; color: #6E1765 !important; font-family: var(--font-family-primary) !important; font-size: 12px !important; font-weight: 700 !important; line-height: 1 !important; letter-spacing: .08em !important; }
    .sozo-hero-v2a .v2a-ps__title, .sozo-hero-v2a .v2a-tm__title { margin: 10px 0 6px 0 !important; font-family: var(--font-family-primary) !important; font-size: clamp(28px, 3vw, 42px) !important; font-weight: 700 !important; line-height: 1.15 !important; color: #6E1765 !important; }
    .sozo-hero-v2a .v2a-ps__title em, .sozo-hero-v2a .v2a-tm__title em { font-family: var(--font-family-editorial) !important; font-style: italic !important; font-weight: 700 !important; font-size: 1.07em !important; color: #8E2A84 !important; }
    .sozo-hero-v2a .v2a-ps__sub, .sozo-hero-v2a .v2a-tm__sub { margin: 0 !important; font-family: var(--font-family-primary) !important; font-size: 15px !important; font-weight: 500 !important; line-height: 1.55 !important; color: #3F3350 !important; }
    .sozo-hero-v2a .v2a-tm__sub b { color: #8E2A84 !important; }
    .sozo-hero-v2a .v2a-ps__btn, .sozo-hero-v2a .v2a-ps__btn:visited, .sozo-hero-v2a .v2a-tm__btn, .sozo-hero-v2a .v2a-tm__btn:visited { display: inline-flex !important; align-items: center !important; gap: 8px !important; min-height: 46px !important; margin-top: 18px !important; padding: 0 24px !important; border-radius: 999px !important; background: linear-gradient(100deg, #6E1765, #9C3290) !important; color: #FFFFFF !important; font-family: var(--font-family-primary) !important; font-size: 14px !important; font-weight: 600 !important; line-height: 1 !important; box-shadow: 0 8px 20px rgba(110,23,101,.25) !important; }
    .sozo-hero-v2a .v2a-ps__note, .sozo-hero-v2a .v2a-tm__note { margin: 10px 0 0 0 !important; font-family: var(--font-family-primary) !important; font-size: 11px !important; font-weight: 500 !important; line-height: 1.4 !important; color: #5B4A66 !important; }
    .sozo-hero-v2a .v2a-ps__grid { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 14px !important; }
    .sozo-hero-v2a .v2a-ps__card { position: relative !important; padding: 16px 16px 14px !important; border-radius: 18px !important; background: rgba(255,255,255,.80) !important; border: 1px solid rgba(255,255,255,.9) !important; box-shadow: 0 10px 24px rgba(110,23,101,.12) !important; }
    .sozo-hero-v2a .v2a-ps__tag { position: absolute !important; top: -9px !important; right: 12px !important; padding: 3px 9px !important; border-radius: 999px !important; background: #FFE3A3 !important; color: #6E1765 !important; font-family: var(--font-family-primary) !important; font-size: 10px !important; font-weight: 700 !important; line-height: 1.3 !important; }
    .sozo-hero-v2a .v2a-ps__name { margin: 0 !important; font-family: var(--font-family-primary) !important; font-size: 15px !important; font-weight: 700 !important; line-height: 1.25 !important; color: #3B1438 !important; }
    .sozo-hero-v2a .v2a-ps__desc { margin: 4px 0 10px 0 !important; min-height: 32px !important; font-family: var(--font-family-primary) !important; font-size: 11.5px !important; line-height: 1.4 !important; color: #6A5A72 !important; }
    .sozo-hero-v2a .v2a-ps__price { display: flex !important; align-items: center !important; gap: 8px !important; margin: 0 !important; font-family: var(--font-family-primary) !important; }
    .sozo-hero-v2a .v2a-ps__price s { font-size: 12px !important; font-weight: 500 !important; color: #8A7A92 !important; }
    .sozo-hero-v2a .v2a-ps__price b { display: inline-block !important; padding: 5px 12px !important; border-radius: 999px !important; background: linear-gradient(100deg, #7E1F74, #B0459F) !important; color: #FFFFFF !important; font-size: 16px !important; font-weight: 700 !important; line-height: 1 !important; }

    /* ---- SLIDE 5: TEBUS MURAH PRODUK NEW YEAR ---- */
    .sozo-hero-v2a .v2a-tm__media { position: absolute !important; inset: 0 !important; z-index: 0 !important; overflow: hidden !important; container-type: size !important; }
    .sozo-hero-v2a .v2a-tm__frame { position: absolute !important; right: 0 !important; top: 50% !important; width: max(100cqw, calc(100cqh * 2.3333)) !important; aspect-ratio: 2560 / 1097 !important; transform: translateY(-50%) !important; }
    .sozo-hero-v2a .v2a-tm__frame img { display: block !important; width: 100% !important; height: 100% !important; max-width: none !important; }
    .sozo-hero-v2a .v2a-tm__frame--m { display: none !important; }
    .sozo-hero-v2a .v2a-tm__tag { position: absolute !important; transform: translate(-50%, -100%) !important; margin-top: -10px !important; display: flex !important; flex-direction: column !important; align-items: center !important; padding: 6px 12px 7px !important; border-radius: 12px !important; background: rgba(255,255,255,.94) !important; box-shadow: 0 8px 18px rgba(110,23,101,.18) !important; white-space: nowrap !important; font-family: var(--font-family-primary) !important; font-size: 10.5px !important; font-weight: 500 !important; line-height: 1.25 !important; color: #5B4A66 !important; }
    .sozo-hero-v2a .v2a-tm__tag::after { content: "" !important; position: absolute !important; left: 50% !important; bottom: -5px !important; width: 10px !important; height: 10px !important; background: inherit !important; transform: translateX(-50%) rotate(45deg) !important; }
    .sozo-hero-v2a .v2a-tm__tag s { font-size: 10px !important; color: #9A8AA2 !important; }
    .sozo-hero-v2a .v2a-tm__tag b { font-size: 16px !important; font-weight: 700 !important; line-height: 1.15 !important; color: #8E2A84 !important; }
    .sozo-hero-v2a .v2a-tm__tag i { font-style: normal !important; }
    .sozo-hero-v2a .v2a-tm__content { position: relative !important; z-index: 2 !important; max-width: 470px !important; }

    @media (min-width: 769px) and (max-width: 1420px) {
        .sozo-hero-v2a .v2a-slide--ny .v2a-inner,
        .sozo-hero-v2a .v2a-slide--ps .v2a-inner,
        .sozo-hero-v2a .v2a-slide--tm .v2a-inner { padding-inline: 44px !important; }
        .sozo-hero-v2a .v2a-ny__proof li { padding: 0 16px !important; }
        .sozo-hero-v2a .v2a-ny__big { font-size: 22px !important; white-space: nowrap !important; }
        .sozo-hero-v2a .v2a-ny__small { font-size: 9.5px !important; letter-spacing: .04em !important; white-space: nowrap !important; }
    }
    @media (max-width: 1100px) {
        .sozo-hero-v2a .v2a-ny__content { max-width: 47vw !important; }
        .sozo-hero-v2a .v2a-ny__title { font-size: clamp(26px, 2.9vw, 34px) !important; }
        .sozo-hero-v2a .v2a-ny__proof li { padding: 0 14px !important; }
        .sozo-hero-v2a .v2a-ny__big { font-size: 22px !important; }
        .sozo-hero-v2a .v2a-slide--ps .v2a-inner { grid-template-columns: 230px 1fr !important; gap: 18px !important; }
        .sozo-hero-v2a .v2a-ps__desc { display: none !important; }
        .sozo-hero-v2a .v2a-ps__title, .sozo-hero-v2a .v2a-tm__title { font-size: clamp(24px, 2.8vw, 32px) !important; }
        .sozo-hero-v2a .v2a-tm__content { max-width: 33vw !important; }
        .sozo-hero-v2a .v2a-tm__sub { font-size: 14px !important; }
        .sozo-hero-v2a .v2a-tm__tag i { display: none !important; }
    }
    @media (max-width: 768px) {
        .sozo-hero-v2a .v2a-slide--ny,
        .sozo-hero-v2a .v2a-slide--ps,
        .sozo-hero-v2a .v2a-slide--tm { aspect-ratio: 1 / 1.05 !important; padding: 0 !important; align-items: flex-start !important; }
        .sozo-hero-v2a .v2a-slide--ny .v2a-inner,
        .sozo-hero-v2a .v2a-slide--ps .v2a-inner,
        .sozo-hero-v2a .v2a-slide--tm .v2a-inner { padding: 16px 0 44px 0 !important; }
        /* slide 1 */
        .sozo-hero-v2a .v2a-ny__media { left: 0 !important; right: auto !important; width: 132% !important; -webkit-mask-image: none !important; mask-image: none !important; }
        .sozo-hero-v2a .v2a-ny__img { object-position: 100% 10% !important; }
        .sozo-hero-v2a .v2a-ny__scrim { background: linear-gradient(90deg, rgba(255,250,253,.78) 0%, rgba(255,250,253,.5) 42%, rgba(255,250,253,0) 58%) !important; }
        .sozo-hero-v2a .v2a-ny__content { max-width: 54% !important; }
        .sozo-hero-v2a .v2a-ny__lockup { width: 100% !important; max-width: 210px !important; margin: 0 0 8px -4px !important; }
        .sozo-hero-v2a .v2a-ny__title { font-size: clamp(19px, 5.4vw, 26px) !important; margin-bottom: 6px !important; }
        .sozo-hero-v2a .v2a-ny__desc { font-size: 12px !important; margin-bottom: 12px !important; }
        .sozo-hero-v2a .v2a-ny__btn { min-height: 36px !important; padding: 0 14px !important; font-size: 12px !important; }
        .sozo-hero-v2a .v2a-ny__btn--outline, .sozo-hero-v2a .v2a-ny__proof { display: none !important; }
        /* slide 4 */
        .sozo-hero-v2a .v2a-slide--ps .v2a-inner { grid-template-columns: 1fr !important; gap: 10px !important; }
        .sozo-hero-v2a .v2a-ps__flower, .sozo-hero-v2a .v2a-ps__btn, .sozo-hero-v2a .v2a-ps__note, .sozo-hero-v2a .v2a-ps__desc { display: none !important; }
        .sozo-hero-v2a .v2a-ps__lockup { max-width: 190px !important; }
        .sozo-hero-v2a .v2a-ps__grid { grid-template-columns: 1fr 1fr !important; gap: 8px !important; }
        .sozo-hero-v2a .v2a-ps__card:nth-child(n+5) { display: none !important; }
        .sozo-hero-v2a .v2a-ps__card { padding: 10px 10px 9px !important; border-radius: 14px !important; }
        .sozo-hero-v2a .v2a-ps__name { font-size: 12px !important; }
        .sozo-hero-v2a .v2a-ps__price b { font-size: 13px !important; padding: 4px 9px !important; }
        .sozo-hero-v2a .v2a-ps__price s { font-size: 10.5px !important; }
        .sozo-hero-v2a .v2a-ps__title, .sozo-hero-v2a .v2a-tm__title { font-size: clamp(20px, 5.8vw, 26px) !important; margin: 6px 0 4px 0 !important; }
        .sozo-hero-v2a .v2a-ps__sub, .sozo-hero-v2a .v2a-tm__sub { font-size: 11.5px !important; }
        .sozo-hero-v2a .v2a-ps__pill, .sozo-hero-v2a .v2a-tm__pill { font-size: 9.5px !important; padding: 4px 9px !important; }
        /* slide 5 */
        .sozo-hero-v2a .v2a-slide--tm { aspect-ratio: 1 / 1 !important; }
        .sozo-hero-v2a .v2a-tm__frame--d { display: none !important; }
        .sozo-hero-v2a .v2a-tm__frame--m { display: block !important; top: 0 !important; width: 100% !important; height: 100% !important; aspect-ratio: auto !important; transform: none !important; }
        .sozo-hero-v2a .v2a-tm__content { max-width: 100% !important; }
        .sozo-hero-v2a .v2a-tm__title br { display: none !important; }
        .sozo-hero-v2a .v2a-tm__sub { margin-bottom: 0 !important; }
        .sozo-hero-v2a .v2a-tm__btn { min-height: 32px !important; margin-top: 8px !important; padding: 0 13px !important; font-size: 11.5px !important; }
        .sozo-hero-v2a .v2a-tm__note { display: none !important; }
        .sozo-hero-v2a .v2a-tm__tag { padding: 3px 7px 4px !important; border-radius: 8px !important; margin-top: -6px !important; }
        .sozo-hero-v2a .v2a-tm__tag s, .sozo-hero-v2a .v2a-tm__tag i { display: none !important; }
        .sozo-hero-v2a .v2a-tm__tag b { font-size: 11px !important; }
    }

</style>

<section class="sozo-hero-v2a" id="sozoHeroV2A">

    <!-- Full-Width Carousel Stage (5 Slide) -->
    <div class="v2a-stage" role="region" aria-label="Promo dan Layanan Unggulan Sozo Skin Clinic">
        <div class="v2a-track" id="v2aTrack">

            <!-- SLIDE 1 (s.d. 31 Des 2026): Hero Utama SEO + Year End Glow -->
            <div class="v2a-slide v2a-slide--hero" data-end="2026-12-31T23:59:59+07:00">
                <div class="v2a-hero-media">
                    <img class="v2a-hero-bg-img"
                         src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/hero-homepage-scaled.webp"
                         alt="Year End Glow Promo Diskon hingga 70% di Sozo Skin Clinic"
                         decoding="async"
                         fetchpriority="high"
                         width="1024"
                         height="576">
                    <div class="v2a-hero-scrim" aria-hidden="true"></div>
                </div>

                <div class="v2a-inner">
                    <div class="v2a-hero-content">
                        <div class="v2a-lockup-wrap">
                            <img class="v2a-lockup"
                                 src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/yead-end-glow-nobg.webp"
                                 alt="Year End Glow - Steal The Show"
                                 decoding="async"
                                 fetchpriority="high">
                        </div>

                        <h1 class="v2a-title">Klinik Kecantikan Terdekat Dari Rumahmu</h1>
                        <p class="v2a-desc">Atasi Berbagai Masalah Kulit dan Wajah</p>

                        <div class="v2a-cta">
                            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="v2a-btn v2a-btn--primary">
                                <span>Klaim Promo s.d 70%</span>
                                <svg class="v2a-btn__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg>
                            </a>

                            <a href="#treatment" class="v2a-btn v2a-btn--outline">
                                Lihat Treatment
                            </a>
                        </div>

                        <ul class="v2a-proof" aria-label="Keunggulan Sozo Skin Clinic">
                            <li class="v2a-proof__item">
                                <a href="#sozoPromoSection" class="v2a-proof__link">
                                    <span class="v2a-proof__value">
                                        <span class="v2a-proof__unit">Promo Mulai</span>
                                        <span class="v2a-proof__num">199rb</span>
                                    </span>
                                    <span class="v2a-proof__label">Year End Diskon s.d. 70%</span>
                                </a>
                            </li>
                            <li class="v2a-proof__item">
                                <a href="https://sozoskinclinic.com/lokasi/" class="v2a-proof__link">
                                    <span class="v2a-proof__value">
                                        <span class="v2a-proof__num">85+</span>
                                        <span class="v2a-proof__unit">Lokasi Klinik</span>
                                    </span>
                                    <span class="v2a-proof__label">Tersebar di 30+ Kota</span>
                                </a>
                            </li>
                            <li class="v2a-proof__item">
                                <a href="/tim-dokter-sozo-skin/" class="v2a-proof__link">
                                    <span class="v2a-proof__value">
                                        <span class="v2a-proof__num">100+</span>
                                        <span class="v2a-proof__unit">Dokter Ahli</span>
                                    </span>
                                    <span class="v2a-proof__label">Konsultasi Dokter Gratis</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <!-- SLIDE 1 (mulai 1 Jan 2027): Hero Utama SEO + New Year, New Beauty -->
            <div class="v2a-slide v2a-slide--ny" data-start="2027-01-01T00:00:00+07:00">
                <div class="v2a-ny__media">
                    <img class="v2a-ny__img" src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-hero-model.webp" alt="Promo New Year New Beauty Sozo Skin Clinic, cicilan 0% dan cashback" width="2560" height="1428" decoding="async">
                </div>
                <div class="v2a-ny__scrim" aria-hidden="true"></div>
                <div class="v2a-inner">
                    <div class="v2a-ny__content">
                        <img class="v2a-ny__lockup" src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-new-year-lockup.webp" alt="New Year, New Beauty" width="1100" height="410" decoding="async">
                        <h1 class="v2a-ny__title">Klinik Kecantikan Terdekat Dari Rumahmu</h1>
                        <p class="v2a-ny__desc">Atasi Berbagai Masalah Kulit dan Wajah</p>
                        <div class="v2a-ny__cta">
                            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="v2a-ny__btn v2a-ny__btn--primary"><span>Klaim Promo New Year</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
                            <a href="#treatment" class="v2a-ny__btn v2a-ny__btn--outline">Lihat Treatment</a>
                        </div>
                        <ul class="v2a-ny__proof" aria-label="Keunggulan Sozo Skin Clinic">
                            <li><a href="#sozoPromoSection"><span class="v2a-ny__big">Cicilan 0%</span><span class="v2a-ny__small">Paylater &amp; kartu kredit</span></a></li>
                            <li><a href="#sozoPromoSection"><span class="v2a-ny__big">Cashback 500rb</span><span class="v2a-ny__small">Pakai kode SOZOSPECIAL*</span></a></li>
                            <li><a href="https://sozoskinclinic.com/lokasi/"><span class="v2a-ny__big">85+</span><span class="v2a-ny__small">Klinik di 30+ kota</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: Korean LHALA Peel (foto polos via <picture>, teks & harga dari HTML) -->
            <div class="v2a-slide v2a-slide--lhala">
                <picture class="v2a-lhala__media">
                    <source media="(max-width: 600px)"
                            srcset="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/lhalapeel-mobile.webp">
                    <img class="v2a-lhala__img"
                         src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/lhalapeel-desktop-scaled.webp"
                         alt="Korean LHALA Peel di Sozo Skin Clinic"
                         width="2560"
                         height="1097"
                         decoding="async"
                         loading="lazy">
                </picture>

                <div class="v2a-inner">
                    <div class="v2a-lhala__content">
                        <img class="v2a-lhala__logo"
                             src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/LOGO_SOZO-SKIN-WEB.webp"
                             alt="Sozo Skin Clinic"
                             width="500"
                             height="110"
                             decoding="async"
                             loading="lazy">
                        <h2 class="v2a-lhala__title">Korean LHALA Peel</h2>
                        <p class="v2a-lhala__desc">Kusamnya terangkat, untuk wajah tampak lebih cerah</p>

                        <p class="v2a-lhala__price">
                            <span class="v2a-lhala__from">Mulai dari</span>
                            <span class="v2a-lhala__now">399RB<sup>*</sup></span>
                            <del class="v2a-lhala__old">789RB</del>
                        </p>

                        <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="v2a-btn v2a-lhala__btn">
                            <span>Booking Sekarang</span>
                            <svg class="v2a-btn__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>

                        <p class="v2a-lhala__note">*S&amp;K berlaku</p>
                    </div>
                </div>
            </div>

            <!-- SLIDE 3: Grand Opening Cimahi, s.d. 4 Januari 2027 (Desktop 21:9 + Mobile 1:1 via <picture>) -->
            <div class="v2a-slide v2a-slide--banner v2a-slide--cimahi" data-end="2027-01-04T23:59:59+07:00">
                <a href="https://sozoskinclinic.com/lokasi/sozo-cimahi/" class="v2a-banner-link" aria-label="Promo Grand Opening Sozo Skin Clinic Cimahi">
                    <picture class="v2a-banner-picture">
                        <source media="(max-width: 768px)"
                                srcset="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/cimahi-mobila.webp">
                        <img class="v2a-banner-img v2a-banner-img--cimahi"
                             src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/grand-opening-cimahi-scaled.webp"
                             alt="Grand Opening Sozo Skin Clinic Cimahi Diskon s.d. 80% Khusus Customer Baru, Mulai 149RB, 22 Desember 2026 - 4 Januari 2027"
                             width="2560"
                             height="1097"
                             decoding="async"
                             loading="lazy">
                    </picture>
                </a>
            </div>

            <!-- SLIDE 4: Promo New Customer Mulai 199RB (Desktop 21:9 + Mobile 1:1 via <picture>) -->
            <div class="v2a-slide v2a-slide--banner v2a-slide--promo-grid" data-end="2026-12-31T23:59:59+07:00">
                <a href="#sozoPromoSection" class="v2a-banner-link" aria-label="Promo New Customer Mulai 199RB Sozo Skin Clinic">
                    <picture class="v2a-banner-picture">
                        <source media="(max-width: 768px)"
                                srcset="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/Reformat_promo_banner_flyer_2c6178f0.webp">
                        <img class="v2a-banner-img v2a-banner-img--top"
                             src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/Create_website_hero_banner_104348c6-scaled.webp"
                             alt="Promo New Customer Sozo Skin Clinic Mulai 199RB - Pink Lips Laser, IPL Glow, Sozo Signature Facial, Laser Picolux, Botox 10 Unit, 3in1 LHALA KoreanGlow"
                             width="2560"
                             height="1097"
                             decoding="async"
                             loading="lazy">
                    </picture>
                </a>
            </div>


            <!-- SLIDE 4 (mulai 1 Jan 2027): Promo Special Januari (HTML) -->
            <div class="v2a-slide v2a-slide--ps" data-start="2027-01-01T00:00:00+07:00">
                <img class="v2a-ps__flower" src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-flower-pink.webp" alt="" aria-hidden="true" style="width:90px;left:24%;top:-24px" loading="lazy">
                <img class="v2a-ps__flower" src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-flower-orange.webp" alt="" aria-hidden="true" style="width:120px;right:2%;bottom:6%" loading="lazy">
                <div class="v2a-inner">
                    <div class="v2a-ps__intro">
                        <img class="v2a-ps__lockup" src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-new-year-lockup.webp" alt="New Year, New Beauty" width="1100" height="410" loading="lazy" decoding="async">
                        <span class="v2a-ps__pill">PROMO SPECIAL JANUARI</span>
                        <h2 class="v2a-ps__title">Treatment <em>Favorit</em> Mulai 399rb</h2>
                        <p class="v2a-ps__sub">Periode 1&ndash;31 Januari 2027. Bisa cicilan 0%.</p>
                        <a href="#sozoPromoSection" class="v2a-ps__btn">Lihat Semua Promo <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
                        <p class="v2a-ps__note">*Harga non-member. S&amp;K berlaku.</p>
                    </div>
                    <div class="v2a-ps__grid">
                            <div class="v2a-ps__card"><span class="v2a-ps__tag">Best Seller</span><p class="v2a-ps__name">Korean LHALA Peel</p><p class="v2a-ps__desc">Kusam terangkat, wajah tampak cerah</p><p class="v2a-ps__price"><s>789RB</s><b>399RB</b></p></div>
                            <div class="v2a-ps__card"><p class="v2a-ps__name">Korean LHALA Body</p><p class="v2a-ps__desc">Ketiak, leher, siku, lutut, paha dalam (per area)</p><p class="v2a-ps__price"><s>1.599RB</s><b>599RB</b></p></div>
                            <div class="v2a-ps__card"><p class="v2a-ps__name">3in1 LHALA Acne</p><p class="v2a-ps__desc">IPL Acne + LHALA Peel + Acne Solution</p><p class="v2a-ps__price"><s>1.298RB</s><b>699RB</b></p></div>
                            <div class="v2a-ps__card"><p class="v2a-ps__name">2in1 LHALA Brightening</p><p class="v2a-ps__desc">LHALA Peel + IPL Glow + free Super Serum</p><p class="v2a-ps__price"><s>1.354RB</s><b>777RB</b></p></div>
                            <div class="v2a-ps__card"><p class="v2a-ps__name">Diamond Laser Facial</p><p class="v2a-ps__desc">Facial laser untuk kulit halus &amp; bersih</p><p class="v2a-ps__price"><s>1.499RB</s><b>999RB</b></p></div>
                            <div class="v2a-ps__card"><p class="v2a-ps__name">2in1 Meso V Line + RF Face</p><p class="v2a-ps__desc">Wajah tirus V-shape tanpa operasi</p><p class="v2a-ps__price"><s>1.498RB</s><b>1.099RB</b></p></div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 5: Tebus Murah Produk (Desktop 21:9 + Mobile 1:1 via <picture>) -->
            <div class="v2a-slide v2a-slide--banner" data-end="2026-12-31T23:59:59+07:00">
                <a href="#sozoPromoSection" class="v2a-banner-link" aria-label="Promo Tebus Murah Produk Skincare Dokter Sozo Skin Clinic">
                    <picture class="v2a-banner-picture">
                        <source media="(max-width: 768px)"
                                srcset="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/Skincare_product_hero_banner_design_7170025e.webp">
                        <img class="v2a-banner-img"
                             src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/Skincare_product_hero_banner_design_94d89e77-1-scaled.webp"
                             alt="Tebus Murah Produk Skincare Sozo Skin Clinic Diskon hingga 50% - Rice Cleanser 76rb, White Silk Serum 149rb, Scalp Clear 339rb"
                             width="2560"
                             height="1097"
                             decoding="async"
                             loading="lazy">
                    </picture>
                </a>
            </div>


            <!-- SLIDE 5 (mulai 1 Jan 2027): Tebus Murah Produk New Year (foto + teks & label harga HTML) -->
            <div class="v2a-slide v2a-slide--tm" data-start="2027-01-01T00:00:00+07:00">
                <div class="v2a-tm__media">
                    <div class="v2a-tm__frame v2a-tm__frame--d">
                        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-tebus-murah-desktop.webp" alt="Tebus murah produk skincare Sozo: Gentle Rice Cleanser, White Silk Serum, Scalp Clear, Supplement" width="2560" height="1097" loading="lazy" decoding="async">
                        <span class="v2a-tm__tag" style="left:54.3%;top:23.5%"><s>88rb</s><b>76rb</b><i>Rice Cleanser</i></span>
                        <span class="v2a-tm__tag" style="left:62.9%;top:34%"><s>167rb</s><b>149rb</b><i>White Silk Serum</i></span>
                        <span class="v2a-tm__tag" style="left:74.4%;top:20.5%"><s>378rb</s><b>339rb</b><i>Scalp Clear</i></span>
                        <span class="v2a-tm__tag" style="left:85.1%;top:26.5%"><s>1,49jt</s><b>1,39jt</b><i>Supplement</i></span>
                    </div>
                    <div class="v2a-tm__frame v2a-tm__frame--m">
                        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-ny-tebus-murah-mobile.webp" alt="" width="1600" height="1600" loading="lazy" decoding="async">
                        <span class="v2a-tm__tag" style="left:22.9%;top:45%"><b>76rb</b></span>
                        <span class="v2a-tm__tag" style="left:37.4%;top:52.5%"><b>149rb</b></span>
                        <span class="v2a-tm__tag" style="left:56.4%;top:43%"><b>339rb</b></span>
                        <span class="v2a-tm__tag" style="left:74.8%;top:47.3%"><b>1,39jt</b></span>
                    </div>
                </div>
                <div class="v2a-inner">
                    <div class="v2a-tm__content">
                        <span class="v2a-tm__pill">SOZO SKIN &middot; PROMO NEW YEAR</span>
                        <h2 class="v2a-tm__title">Tebus Murah<br> Produk <em>Skincare</em></h2>
                        <p class="v2a-tm__sub">Mulai <b>76rb</b> untuk transaksi treatment/produk min. 1 juta.</p>
                        <a href="#sozoPromoSection" class="v2a-tm__btn">Klaim Promo Sekarang <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
                        <p class="v2a-tm__note">Periode 1&ndash;31 Januari 2027. S&amp;K berlaku.</p>
                    </div>
                </div>
            </div>

        </div>

        <button type="button" class="v2a-arrow v2a-arrow--prev" id="v2aPrev" aria-label="Slide sebelumnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button type="button" class="v2a-arrow v2a-arrow--next" id="v2aNext" aria-label="Slide berikutnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>

        <div class="v2a-dots" id="v2aDots" role="tablist" aria-label="Navigasi Slide Hero">
            <button type="button" class="v2a-dot is-active" data-slide="0" aria-label="Slide 1: Year End Glow" aria-selected="true"></button>
            <button type="button" class="v2a-dot" data-slide="1" aria-label="Slide 2: New Year, New Beauty" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="2" aria-label="Slide 3: Korean LHALA Peel" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="3" aria-label="Slide 4: Grand Opening Sozo Cimahi" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="4" aria-label="Slide 5: Promo New Customer Mulai 199RB" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="5" aria-label="Slide 6: Promo Special Januari" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="6" aria-label="Slide 7: Tebus Murah Produk" aria-selected="false"></button>
            <button type="button" class="v2a-dot" data-slide="7" aria-label="Slide 8: Tebus Murah Produk New Year" aria-selected="false"></button>
        </div>
    </div>

</section>

<script>
    (function() {
        function initHeroV2A() {
            const root = document.getElementById('sozoHeroV2A');
            if (!root || root.dataset.init) return;
            root.dataset.init = 'true';

            const track = document.getElementById('v2aTrack');
            const prevBtn = document.getElementById('v2aPrev');
            const nextBtn = document.getElementById('v2aNext');

            // Jadwal otomatis: slide ber-data-end dibuang setelah tanggalnya lewat,
            // slide ber-data-start dibuang sebelum tanggalnya tiba (beserta titik navigasinya)
            (function() {
                const now = Date.now();
                const slides = Array.prototype.slice.call(root.querySelectorAll('#v2aTrack > .v2a-slide'));
                const dotsAll = Array.prototype.slice.call(root.querySelectorAll('.v2a-dot'));
                slides.forEach(function(slide, pos) {
                    const end = slide.dataset.end ? Date.parse(slide.dataset.end) : null;
                    const start = slide.dataset.start ? Date.parse(slide.dataset.start) : null;
                    if ((end !== null && now > end) || (start !== null && now < start)) {
                        if (dotsAll[pos]) dotsAll[pos].remove();
                        slide.remove();
                    }
                });
                const first = root.querySelector('.v2a-dot');
                if (first) { first.classList.add('is-active'); first.setAttribute('aria-selected', 'true'); }
            })();
            root.querySelectorAll('.v2a-dot').forEach(function(dot, i) {
                dot.dataset.slide = i;
                dot.setAttribute('aria-label', dot.getAttribute('aria-label').replace(/^Slide \d+/, 'Slide ' + (i + 1)));
            });

            const dots = root.querySelectorAll('.v2a-dot');
            const stage = root.querySelector('.v2a-stage');
            const total = dots.length;
            let idx = 0;
            let timer = null;

            function goTo(n) {
                idx = (n + total) % total;
                track.style.transform = 'translateX(-' + (idx * 100) + '%)';
                dots.forEach(function(dot, i) {
                    const active = i === idx;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-selected', active ? 'true' : 'false');
                });
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(function() { goTo(idx + 1); }, 9000);
            }

            function stopAuto() {
                if (timer) { clearInterval(timer); timer = null; }
            }

            if (prevBtn) prevBtn.addEventListener('click', function() { goTo(idx - 1); startAuto(); });
            if (nextBtn) nextBtn.addEventListener('click', function() { goTo(idx + 1); startAuto(); });
            dots.forEach(function(dot) {
                dot.addEventListener('click', function() {
                    goTo(parseInt(dot.dataset.slide, 10));
                    startAuto();
                });
            });

            if (stage) {
                stage.addEventListener('mouseenter', stopAuto);
                stage.addEventListener('mouseleave', startAuto);

                let startX = 0;
                stage.addEventListener('touchstart', function(e) {
                    startX = e.changedTouches[0].screenX;
                    stopAuto();
                }, { passive: true });
                stage.addEventListener('touchend', function(e) {
                    const diff = startX - e.changedTouches[0].screenX;
                    if (Math.abs(diff) > 35) goTo(diff > 0 ? idx + 1 : idx - 1);
                    startAuto();
                }, { passive: true });
            }

            root.querySelectorAll('a[href="#sozoPromoSection"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const promoSection = document.getElementById('sozoPromoSection');
                    if (promoSection) {
                        e.preventDefault();
                        promoSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            root.querySelectorAll('a[href="#treatment"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const targetSection = document.querySelector('.clinic-services-wrapper');
                    if (targetSection) {
                        e.preventDefault();
                        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            startAuto();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initHeroV2A);
        } else {
            initHeroV2A();
        }
    })();
</script>

<style>
  /* Base Variables & Layout */
  .clinic-services-wrapper {
    --primary-color: #1A2080;
    --primary-hover: #151A6D;
    --bg-light: #FAF8F5;
    --text-dark: #171715;
    --text-muted: #555550;
    --border-color: #DFDBD4;
    --card-bg: #ffffff;
    
    font-family: 'Poppins', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    width: 100% !important;
    background: #FFFFFF !important;
    padding: 56px 20px !important;
    box-sizing: border-box !important;
  }

  .clinic-container {
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
  }

  /* RESET */
  .clinic-services-wrapper * {
    box-sizing: border-box !important;
  }
  
  .clinic-services-wrapper h2, 
  .clinic-services-wrapper h3, 
  .clinic-services-wrapper p {
    margin: 0;
    padding: 0;
    line-height: normal;
  }

  .clinic-services-wrapper a {
    text-decoration: none;
    box-shadow: none;
  }

  .clinic-services-wrapper button {
    outline: none;
    box-shadow: none;
  }

  /* Header */
  .clinic-services-wrapper .clinic-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    text-align: left;
  }

  .clinic-services-wrapper .clinic-header-text {
    flex: 1;
  }

  .clinic-services-wrapper .clinic-title {
    color: var(--primary-color) !important;
    font-size: 28px !important;
    font-weight: 700 !important;
    margin: 0 0 8px 0 !important;
    letter-spacing: -0.5px !important;
    line-height: 1.3 !important;
  }

  .clinic-services-wrapper .clinic-subtitle {
    color: var(--text-muted) !important;
    font-size: 15px !important;
    margin: 0 !important;
    line-height: 1.5 !important;
  }

  .clinic-services-wrapper .header-view-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--primary-color) !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease;
    white-space: nowrap;
  }

  .clinic-services-wrapper .header-view-all:hover {
    color: var(--primary-hover) !important;
    transform: translateX(4px);
  }

  /* Filter Section */
  .clinic-services-wrapper .clinic-filters-container {
    margin-bottom: 32px;
  }

  .clinic-services-wrapper .clinic-filters {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .clinic-services-wrapper .filter-btn {
    background-color: var(--card-bg) !important;
    border: 1px solid var(--border-color) !important;
    color: var(--text-muted) !important;
    padding: 9px 18px;
    border-radius: 30px !important;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    font-family: inherit;
    box-shadow: 0 2px 6px rgba(26, 32, 128, 0.04);
  }

  .clinic-services-wrapper .filter-btn:hover {
    background-color: #f1f5f9 !important;
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
    border-radius: 30px !important;
  }

  .clinic-services-wrapper .filter-btn.active {
    background-color: var(--primary-color) !important;
    color: #ffffff !important;
    border-color: var(--primary-color) !important;
    box-shadow: 0 4px 12px rgba(26, 32, 128, 0.2) !important;
    border-radius: 30px !important;
  }

  /* Grid Layout - Desktop */
  .clinic-services-wrapper .clinic-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }

  /* Service Card */
  .clinic-services-wrapper .service-card {
    position: relative;
    background: var(--card-bg) !important;
    border: 1px solid var(--border-color) !important;
    border-radius: 16px !important;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px -4px rgba(26, 32, 128, 0.06) !important;
    cursor: pointer;
  }

  .clinic-services-wrapper .service-card:hover {
    box-shadow: 0 14px 28px rgba(26, 32, 128, 0.12) !important;
    transform: translateY(-4px);
    border-color: #93C5FD !important;
  }

  /* Card Image */
  .clinic-services-wrapper .service-image {
    position: relative;
    width: 100%;
    aspect-ratio: 4/3;
    overflow: hidden;
    background-color: var(--bg-light);
  }

  .clinic-services-wrapper .service-image img {
    width: 100% !important;
    height: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
    object-fit: cover;
    transition: transform 0.5s ease;
    display: block;
  }

  .clinic-services-wrapper .service-card:hover .service-image img {
    transform: scale(1.05);
  }

  .clinic-services-wrapper .service-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(4px);
    color: var(--primary-color);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    line-height: 1;
  }

  /* Card Info */
  .clinic-services-wrapper .service-info {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  .clinic-services-wrapper .service-name {
    color: var(--primary-color) !important;
    font-size: 18px !important;
    font-weight: 700 !important;
    margin: 0 0 8px 0 !important;
    line-height: 1.3 !important;
  }

  /* Anchor Text pada Judul + Stretched Link ke Seluruh Card */
  .clinic-services-wrapper .service-name a {
    color: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    text-decoration: none !important;
    transition: color 0.2s ease;
  }

  .clinic-services-wrapper .service-card:hover .service-name a {
    color: var(--primary-hover) !important;
    text-decoration: underline !important;
    text-underline-offset: 3px;
  }

  .clinic-services-wrapper .service-name a::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 2;
  }

  .clinic-services-wrapper .service-desc {
    color: var(--text-muted) !important;
    font-size: 14px !important;
    line-height: 1.5 !important;
    margin: 0 0 20px 0 !important;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Visual CTA Button inside Card */
  .clinic-services-wrapper .detail-btn {
    width: 100%;
    box-sizing: border-box;
    background-color: transparent !important;
    color: var(--primary-color) !important;
    border: 1px solid var(--primary-color) !important;
    border-radius: 8px !important;
    padding: 10px 16px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.3s ease;
    white-space: nowrap;
    margin-top: auto;
  }

  .clinic-services-wrapper .detail-btn svg {
    display: none !important;
  }

  .clinic-services-wrapper .service-card:hover .detail-btn {
    background-color: var(--primary-color) !important;
    color: #ffffff !important;
  }

  /* View All Button (Bottom) */
  .clinic-services-wrapper .clinic-view-all-container {
    text-align: center;
    margin-top: 40px;
  }

  .clinic-services-wrapper .view-all-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background-color: var(--primary-color) !important;
    color: #ffffff !important;
    padding: 12px 28px !important;
    border: 2px solid var(--primary-color) !important;
    border-radius: 30px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease;
    box-shadow: 0 4px 14px rgba(26, 32, 128, 0.2) !important;
    white-space: nowrap;
  }

  .clinic-services-wrapper .view-all-btn:hover {
    background-color: #ffffff !important;
    color: var(--primary-color) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(26, 32, 128, 0.15) !important;
  }

  /* Pagination Styles */
  .clinic-services-wrapper .clinic-pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 32px;
  }

  .clinic-services-wrapper .page-btn {
    width: 36px !important;
    height: 36px !important;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px !important;
    border: 1px solid var(--border-color) !important;
    background: var(--card-bg) !important;
    color: var(--text-muted) !important;
    font-weight: 600 !important;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
    padding: 0 !important;
    margin: 0 !important;
  }

  .clinic-services-wrapper .page-btn:hover {
    border-color: var(--primary-color) !important;
    color: var(--primary-color) !important;
  }

  .clinic-services-wrapper .page-btn.active {
    background: var(--primary-color) !important;
    color: #fff !important;
    border-color: var(--primary-color) !important;
  }

  /* RESPONSIVE */
  @media (max-width: 1024px) {
    .clinic-services-wrapper {
      padding: 50px 20px !important;
    }
    .clinic-services-wrapper .clinic-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (max-width: 768px) {
    .clinic-services-wrapper {
      padding: 40px 16px !important;
    }

    .clinic-services-wrapper .clinic-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 20px;
    }

    .clinic-services-wrapper .clinic-title {
      font-size: 22px !important;
    }
    
    .clinic-services-wrapper .clinic-subtitle {
      font-size: 13.5px !important;
    }

    .clinic-services-wrapper .clinic-filters-container {
      margin-bottom: 20px;
      margin-left: -16px;
      margin-right: -16px;
    }

    .clinic-services-wrapper .clinic-filters {
      flex-wrap: nowrap;
      justify-content: flex-start;
      overflow-x: auto;
      padding: 0 16px 8px 16px;
      -webkit-overflow-scrolling: touch; 
      scrollbar-width: none; 
    }
    .clinic-services-wrapper .clinic-filters::-webkit-scrollbar {
      display: none; 
    }

    .clinic-services-wrapper .filter-btn {
      flex: 0 0 auto; 
      font-size: 13px !important;
      padding: 7px 15px !important;
    }

    .clinic-services-wrapper .clinic-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 12px; 
    }

    .clinic-services-wrapper .service-card {
      border-radius: 14px !important;
    }

    .clinic-services-wrapper .service-image {
      aspect-ratio: 1/1; 
    }

    .clinic-services-wrapper .service-info {
      padding: 12px 10px !important;
    }

    .clinic-services-wrapper .service-name {
      font-size: 13.5px !important; 
      margin-bottom: 4px !important;
    }

    .clinic-services-wrapper .service-desc {
      font-size: 11.5px !important; 
      margin-bottom: 10px !important;
      -webkit-line-clamp: 2; 
      line-height: 1.4 !important;
    }

    .clinic-services-wrapper .detail-btn {
      font-size: 11px !important; 
      padding: 6px 4px !important; 
      border-radius: 6px !important; 
      gap: 4px !important; 
      white-space: nowrap !important; 
      letter-spacing: -0.2px !important;
    }
    
    .clinic-services-wrapper .detail-btn svg {
      width: 12px !important; 
      height: 12px !important; 
      flex-shrink: 0 !important;
    }
    
    .clinic-services-wrapper .service-badge {
      font-size: 9px !important; 
      padding: 3px 8px !important; 
      top: 8px !important; 
      left: 8px !important;
    }
    
    /* Mobile Pagination Sizing */
    .clinic-services-wrapper .clinic-pagination {
      margin-top: 20px !important;
      gap: 6px !important;
    }

    .clinic-services-wrapper .page-btn {
      width: 30px !important;
      height: 30px !important;
      font-size: 12px !important;
      border-radius: 6px !important;
    }

    /* Mobile View All Button */
    .clinic-services-wrapper .clinic-view-all-container {
      margin-top: 16px !important;
    }
    
    .clinic-services-wrapper .view-all-btn {
      width: auto !important;
      min-width: 220px !important;
      max-width: 90% !important;
      font-size: 12.5px !important; 
      padding: 8px 18px !important; 
      border-radius: 24px !important; 
      gap: 6px !important; 
      white-space: nowrap !important;
    }

    .clinic-services-wrapper .view-all-btn svg {
      width: 14px !important; 
      height: 14px !important; 
      flex-shrink: 0 !important;
    }
  }
</style>

<div class="clinic-services-wrapper">
  <div class="clinic-container">
    
    <div class="clinic-header">
      <div class="clinic-header-text">
        <h2 class="clinic-title">Temukan Perawatan Wajah dan Kulit Terbaik dari Sozo Skin Clinic</h2>
        <p class="clinic-subtitle">Pilih perawatan terbaik untuk kebutuhan kulit dan tubuh Anda.</p>
      </div>
      <a href="https://sozoskinclinic.com/treatment/" class="header-view-all">
        Lihat Semua Perawatan
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
      </a>
    </div>

    <!-- Filter Section -->
    <div class="clinic-filters-container">
      <div class="clinic-filters">
        <button class="filter-btn active" data-filter="all" onclick="filterServices('all')">Semua</button>
        <button class="filter-btn" data-filter="injectable" onclick="filterServices('injectable')">Cosmetic Injectable</button>
        <button class="filter-btn" data-filter="facial" onclick="filterServices('facial')">Facial & Skin</button>
        <button class="filter-btn" data-filter="hair" onclick="filterServices('hair')">Hair</button>
        <button class="filter-btn" data-filter="slimming" onclick="filterServices('slimming')">Slimming</button>
        <button class="filter-btn" data-filter="acne" onclick="filterServices('acne')">Acne & Scar</button>
      </div>
    </div>

    <!-- Services Grid -->
    <div class="clinic-grid" id="servicesGrid">
      
      <!-- ================== INJECTABLE ================== -->
      <div class="service-card" data-category="injectable">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/skinbooster-home.webp" alt="Skin Booster" decoding="async" width="600" height="450">
          <span class="service-badge">Injectable</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/injectable-treatment/skin-booster-treatment/">Skin Booster</a></h3>
          <p class="service-desc">Menyuntikkan zat-zat aktif ke dalam lapisan kulit. Meningkatkan kelembapan, elastisitas, dan kecerahan kulit.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="injectable">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/zotox-home.webp" alt="Botox Treatment" decoding="async" width="600" height="450">
          <span class="service-badge">Injectable</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/injectable-treatment/zo-tox-treatment/">Botox Treatment</a></h3>
          <p class="service-desc">Mengatasi tanda penuaan seperti kerutan dan garis halus. Mengontrol produksi minyak dan mengecilkan pori-pori.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="injectable">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/infus-whitening-home.webp" alt="Infus Whitening" decoding="async" width="600" height="450">
          <span class="service-badge">Injectable</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/injectable-treatment/infus-whitening-treatment/">Infus Whitening</a></h3>
          <p class="service-desc">Pemberian vitamin dan mineral langsung ke aliran darah. Imun tubuh meningkat dan kulit lebih cerah.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="injectable">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/threadlift-home.webp" alt="Threadlift" decoding="async" width="600" height="450">
          <span class="service-badge">Injectable</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/injectable-treatment/threadlift-treatment/">Threadlift</a></h3>
          <p class="service-desc">Mengencangkan kulit wajah dan memperbaiki garis halus menggunakan benang medis khusus dan jarum halus.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="injectable">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/filler-home.webp" alt="Filler" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Injectable</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/injectable-treatment/filler-treatment/">Filler</a></h3>
          <p class="service-desc">Penyuntikan cairan seperti asam hialuronat, kolagen, atau zat sintetis ke dalam jaringan lunak kulit.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <!-- ================== FACIAL & SKIN ================== -->
      <div class="service-card" data-category="facial">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/laser-home.webp" alt="Laser Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Facial & Skin</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/laser-treatment/">Laser Treatment</a></h3>
          <p class="service-desc">Menggunakan energi cahaya berintensitas tinggi untuk mengangkat sel kulit mati dan mempercepat regenerasi kulit.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="facial">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/ipl-home.webp" alt="IPL Face" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Facial & Skin</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/ipl-treatment/">IPL Face</a></h3>
          <p class="service-desc">Memanfaatkan energi cahaya untuk membuat wajah lebih halus, cerah, dan membasmi jerawat.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="facial">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/facial-home.webp" alt="Facial Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Facial & Skin</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/facial-treatment/">Facial Treatment</a></h3>
          <p class="service-desc">Pengelupasan sel kulit mati, pemberian nutrisi, serta pelembapan untuk membuat kulit wajah lebih sehat.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="facial">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/dermapeel-home-1.webp" alt="Peeling Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Facial & Skin</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/derma-peel-treatment/">Peeling Treatment</a></h3>
          <p class="service-desc">Menggunakan larutan kimia untuk mengangkat lapisan kulit terluar. Kulit baru yang muncul lebih halus dan cerah.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <!-- ================== HAIR ================== -->
      <div class="service-card" data-category="hair">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/hair-home.webp" alt="Hair Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Hair</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/hair-treatment/">Hair Treatment</a></h3>
          <p class="service-desc">Teknik microneedling untuk mempercepat pertumbuhan rambut, mengurangi kerontokan.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="hair">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/hair-removal-home-1.webp" alt="Hair Removal" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Hair</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/hair-removal-treatment/">Hair Removal</a></h3>
          <p class="service-desc">Metode penghilangan bulu menggunakan teknologi sinar laser yang aman, hasil tahan lama.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <!-- ================== ACNE & SCAR ================== -->
      <div class="service-card" data-category="acne">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/10/Acne-Clear-Facial-2.webp" alt="Acne Solution" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Acne & Scar</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/acne-treatment/">Acne Solution</a></h3>
          <p class="service-desc">Berbagai solusi untuk mengatasi jerawat yang disesuaikan dengan kondisi kulit Anda.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="acne">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/10/Rejuran-Scar-scaled.webp" alt="Scar Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Acne & Scar</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/skin-treatment/scar-treatment/">Scar Treatment</a></h3>
          <p class="service-desc">Menangani berbagai jenis bopeng, keloid, dan bekas luka lainnya di area wajah maupun tubuh.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>

      <!-- ================== SLIMMING ================== -->
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/slimming-home.webp" alt="Slimming Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/slimming-treatment/">Slimming Treatment</a></h3>
          <p class="service-desc">Solusi sempurna menghilangkan lemak di area tubuh tertentu seperti dagu, lengan, perut, dan paha.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/rf.webp" alt="Radiofrequency Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/radiofrequency-treatment/">Radiofrequency Treatment</a></h3>
          <p class="service-desc">Mempercepat regenerasi kulit dan mengencangkan kulit kendur, memberikan tampilan awet muda.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/meso.webp" alt="Meso Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/meso-treatment/">Meso Treatment</a></h3>
          <p class="service-desc">Menurunkan berat badan, mengurangi lemak tubuh, dan mengatasi selulit di dagu, lengan, perut, dan paha.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/hifu.webp" alt="Hifu Treatment" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://sozoskinclinic.com/hifu-treatment/">Hifu Treatment</a></h3>
          <p class="service-desc">Menghasilkan kulit yang lebih kencang dan halus. Mengurangi kerutan dan mengencangkan kulit kendur.</p>
          <span class="detail-btn">
            Lihat Selengkapnya
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/ultrasculpt.webp" alt="UltraSculpt" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic">UltraSculpt</a></h3>
          <p class="service-desc">Mengencangkan tubuh dengan teknologi elektro current dalam pengencangan dan pembentukan otot.</p>
          <span class="detail-btn">
            Reservasi Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/Fatburn-Laser.webp" alt="FatBurn Laser" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic">FatBurn Laser</a></h3>
          <p class="service-desc">Menggabungkan 3 teknologi untuk menghancurkan lemak, membentuk lekuk tubuh, dan mengencangkan kulit.</p>
          <span class="detail-btn">
            Konsultasi Dokter
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </span>
        </div>
      </div>
      
      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/Lymph-Drain.webp" alt="Lymph Drain" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic">Lymph Drain</a></h3>
          <p class="service-desc">Meningkatkan aliran sistem limfatik, penting untuk menjaga keseimbangan cairan dan membuang racun.</p>
          <span class="detail-btn">
            Reservasi Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </span>
        </div>
      </div>

      <div class="service-card" data-category="slimming">
        <div class="service-image">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/07/Caloburn.webp" alt="CaloBurn" loading="lazy" decoding="async" width="600" height="450">
          <span class="service-badge">Slimming</span>
        </div>
        <div class="service-info">
          <h3 class="service-name"><a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic">CaloBurn</a></h3>
          <p class="service-desc">Menggunakan selimut hangat yang menembus kulit. Meningkatkan suhu tubuh dan sirkulasi darah.</p>
          <span class="detail-btn">
            Reservasi Sekarang
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          </span>
        </div>
      </div>

    </div>

    <!-- Pagination Container -->
    <div class="clinic-pagination" id="paginationControls"></div>

    <!-- View All Section -->
    <div class="clinic-view-all-container">
      <a href="https://sozoskinclinic.com/treatment/" class="view-all-btn">
        Lihat Semua Perawatan
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
      </a>
    </div>

  </div>
</div>

<script>
  let currentCategory = 'all';
  let currentPage = 1;
  let resizeTimer; 
  let currentWindowWidth = window.innerWidth; 

  function renderCards(isInitial = false) {
    const isMobile = window.innerWidth <= 768;
    const itemsPerPage = isMobile ? 4 : 8; 
    
    const allCards = Array.from(document.querySelectorAll('.service-card'));
    
    const filteredCards = currentCategory === 'all' 
      ? allCards 
      : allCards.filter(card => card.getAttribute('data-category') === currentCategory);

    const totalPages = Math.ceil(filteredCards.length / itemsPerPage);
    
    if (currentPage > totalPages) currentPage = totalPages || 1;

    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;

    allCards.forEach(card => {
      card.style.display = 'none';
      card.style.opacity = '0';
    });

    filteredCards.slice(startIndex, endIndex).forEach(card => {
      card.style.display = 'flex';
      if (isInitial) {
        card.style.opacity = '1';
      } else {
        card.style.transition = 'opacity 0.3s ease';
        requestAnimationFrame(() => {
          card.style.opacity = '1';
        });
      }
    });

    renderPagination(totalPages);
  }

  function renderPagination(totalPages) {
    const container = document.getElementById('paginationControls');
    container.innerHTML = '';

    if (totalPages <= 1) return; 

    for (let i = 1; i <= totalPages; i++) {
      const btn = document.createElement('button');
      btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
      btn.innerText = i;
      btn.onclick = () => {
        currentPage = i;
        renderCards(false);
        document.getElementById('servicesGrid').scrollIntoView({ behavior: 'smooth', block: 'start' });
      };
      container.appendChild(btn);
    }
  }

  function filterServices(category) {
    currentCategory = category;
    currentPage = 1; 

    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.filter-btn[data-filter="${category}"]`).classList.add('active');

    renderCards(false);
  }

  window.addEventListener('resize', () => {
    if (window.innerWidth !== currentWindowWidth) {
      currentWindowWidth = window.innerWidth; 
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => renderCards(false), 250);
    }
  });
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => renderCards(true));
  } else {
    renderCards(true);
  }
</script>

<style>
/* ===== BASE ===== */
.custom-ba-wrapper {
  width: 100% !important;
  max-width: 100% !important;
  margin: 0 auto !important;
  padding: 52px 20px !important;
  position: relative !important;
  overflow: hidden !important;
  box-sizing: border-box !important;
  background: #FAF8F5 !important;
  border-top: 1px solid #ECE8E2 !important;
  border-bottom: 1px solid #ECE8E2 !important;
}

.custom-ba-slider {
  position: relative !important;
  overflow: hidden !important;
  border-radius: 16px !important;
  background: transparent !important;
  padding: 0 !important;
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
}

.custom-ba-track {
  display: flex !important;
  transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1) !important;
  will-change: transform !important;
  gap: 16px !important;
}

.custom-ba-slide {
  flex: 0 0 calc(33.333% - (32px / 3)) !important;
  min-width: 0 !important;
  padding: 0 !important;
}

.custom-ba-slide img {
  display: block !important;
  width: 100% !important;
  height: auto !important;
  object-fit: initial !important;
  border-radius: 14px !important;
  box-shadow: 0 8px 20px -4px rgba(26, 32, 128, 0.08) !important;
}

/* ===== ARROWS ===== */
.custom-ba-btn {
  position: absolute !important;
  top: 50% !important;
  transform: translateY(-50%) !important;
  width: 44px !important;
  height: 44px !important;
  border-radius: 50% !important;
  background: rgba(255, 255, 255, 0.9) !important;
  backdrop-filter: blur(8px) !important;
  border: 1px solid rgba(26, 32, 128, 0.1) !important;
  color: #1A2080 !important;
  font-size: 20px !important;
  cursor: pointer !important;
  z-index: 10 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  transition: all 0.25s ease !important;
  box-shadow: 0 4px 12px rgba(26, 32, 128, 0.1) !important;
  padding: 0 !important;
  line-height: 1 !important;
}

.custom-ba-btn:hover {
  background: #1A2080 !important;
  color: #ffffff !important;
  transform: translateY(-50%) scale(1.08) !important;
  box-shadow: 0 6px 20px rgba(26, 32, 128, 0.2) !important;
}

.custom-ba-prev {
  left: 12px !important;
}
.custom-ba-next {
  right: 12px !important;
}

/* ===== DOTS ===== */
.custom-ba-dots {
  display: flex !important;
  justify-content: center !important;
  gap: 8px !important;
  padding: 24px 0 0 0 !important;
}

.custom-ba-dot {
  width: 8px !important;
  height: 8px !important;
  border-radius: 50% !important;
  background: #CBD5E1 !important;
  border: none !important;
  padding: 0 !important;
  cursor: pointer !important;
  transition: all 0.3s ease !important;
}

.custom-ba-dot.active {
  background: #1A2080 !important;
  width: 24px !important;
  border-radius: 12px !important;
}

/* ===== TABLET (2 Items) ===== */
@media (max-width: 992px) {
  .custom-ba-wrapper {
    padding: 50px 20px !important;
  }
  .custom-ba-slide {
    flex: 0 0 calc(50% - 8px) !important;
  }
  .custom-ba-btn {
    width: 38px !important;
    height: 38px !important;
    font-size: 16px !important;
  }
}

/* ===== MOBILE ===== */
@media (max-width: 576px) {
  .custom-ba-wrapper {
    padding: 40px 16px !important;
  }
  .custom-ba-slide {
    flex: 0 0 100% !important;
    max-width: 100% !important;
  }
  .custom-ba-slide img {
    width: 100% !important;
    height: auto !important;
    object-fit: initial !important;
  }
  .custom-ba-btn {
    display: none !important;
  }
}
</style>

<!-- ===== HTML ===== -->
<div class="custom-ba-wrapper">
  <div class="custom-ba-slider" role="region" aria-label="Before After Gallery">
    
    <div class="custom-ba-track" id="baTrack">
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/BA-hair-grow.webp" 
             alt="Before After Hair Grow" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/BA-pink-lips.webp" 
             alt="Before After Pink Lips" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/BA-underarm.webp" 
             alt="Before After Underarm" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2025/11/BA-Zotox.webp" 
             alt="Before After Zotox" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/BA-skin-booster.webp" 
             alt="Before After Skin Booster" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
      <div class="custom-ba-slide">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/06/BA-Laser-1.webp" 
             alt="Before After Laser" width="800" height="450" 
             loading="lazy" decoding="async" />
      </div>
      
    </div>

    <button class="custom-ba-btn custom-ba-prev" id="baPrev" aria-label="Previous Slide">❮</button>
    <button class="custom-ba-btn custom-ba-next" id="baNext" aria-label="Next Slide">❯</button>
    
    <div class="custom-ba-dots" id="baDots" role="group" aria-label="Slide Navigation"></div>
    
  </div>
</div>

<script>
(function() {
  'use strict';

  function fixElementorAccessibility() {
    const prevBtns = document.querySelectorAll('.elementor-swiper-button-prev');
    const nextBtns = document.querySelectorAll('.elementor-swiper-button-next');
    
    prevBtns.forEach(btn => {
      if (!btn.getAttribute('aria-label')) {
        btn.setAttribute('aria-label', 'Previous slide');
      }
    });
    
    nextBtns.forEach(btn => {
      if (!btn.getAttribute('aria-label')) {
        btn.setAttribute('aria-label', 'Next slide');
      }
    });
  }

  const track = document.getElementById('baTrack');
  if (!track) return;
  const slides = track.querySelectorAll('.custom-ba-slide');
  const total = slides.length;
  if (total === 0) return;

  const prevBtn = document.getElementById('baPrev');
  const nextBtn = document.getElementById('baNext');
  const dotsContainer = document.getElementById('baDots');
  
  let currentIndex = 0;
  let autoplayInterval = null;
  let slidesPerView = 3;

  function getSlidesPerView() {
    const w = window.innerWidth;
    if (w < 576) return 1;
    if (w < 992) return 2;
    return 3;
  }

  function updateSlidesPerView() {
    slidesPerView = getSlidesPerView();
    return slidesPerView;
  }

  let maxIndex = total - slidesPerView;

  function updateMaxIndex() {
    maxIndex = total - slidesPerView;
    if (currentIndex > maxIndex) currentIndex = maxIndex;
    if (currentIndex < 0) currentIndex = 0;
  }

  function buildDots() {
    dotsContainer.innerHTML = '';
    const totalDots = total - slidesPerView + 1;
    for (let i = 0; i < totalDots; i++) {
      const dot = document.createElement('button');
      const isActive = (i === 0);
      dot.className = 'custom-ba-dot' + (isActive ? ' active' : '');
      dot.setAttribute('aria-label', 'Slide group ' + (i + 1));
      dot.setAttribute('aria-current', isActive ? 'true' : 'false');
      dot.dataset.index = i;
      dot.addEventListener('click', function() {
        goTo(parseInt(this.dataset.index));
      });
      dotsContainer.appendChild(dot);
    }
  }

  function goTo(index) {
    updateSlidesPerView();
    updateMaxIndex();
    if (index < 0) index = 0;
    if (index > maxIndex) index = maxIndex;
    currentIndex = index;
    
    const slideWidth = slides[0].getBoundingClientRect().width;
    const gap = 16;
    const moveAmount = (slideWidth + gap) * currentIndex;
    
    track.style.transform = 'translateX(-' + moveAmount + 'px)';
    
    const dots = dotsContainer.querySelectorAll('.custom-ba-dot');
    dots.forEach((dot, i) => {
      const isActive = (i === currentIndex);
      dot.classList.toggle('active', isActive);
      dot.setAttribute('aria-current', isActive ? 'true' : 'false');
    });
  }

  function nextSlide() {
    updateSlidesPerView();
    updateMaxIndex();
    if (currentIndex >= maxIndex) {
      goTo(0);
    } else {
      goTo(currentIndex + 1);
    }
  }

  function prevSlide() {
    updateSlidesPerView();
    updateMaxIndex();
    if (currentIndex <= 0) {
      goTo(maxIndex);
    } else {
      goTo(currentIndex - 1);
    }
  }

  let resizeTimer;
  function handleResize() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      slidesPerView = getSlidesPerView();
      buildDots();
      updateMaxIndex();
      goTo(currentIndex);
      resetAutoplay();
    }, 250);
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      nextSlide();
      resetAutoplay();
    });
  }
  
  if (prevBtn) {
    prevBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      prevSlide();
      resetAutoplay();
    });
  }

  document.addEventListener('keydown', function(e) {
    const slider = document.querySelector('.custom-ba-slider');
    if (!slider || !document.contains(slider)) return;
    if (e.key === 'ArrowRight') { nextSlide(); resetAutoplay(); }
    if (e.key === 'ArrowLeft') { prevSlide(); resetAutoplay(); }
  });

  let touchStartX = 0;
  let touchEndX = 0;
  const sliderEl = document.querySelector('.custom-ba-slider');

  if (sliderEl) {
    sliderEl.addEventListener('touchstart', function(e) {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    sliderEl.addEventListener('touchend', function(e) {
      touchEndX = e.changedTouches[0].screenX;
      const diff = touchStartX - touchEndX;
      if (Math.abs(diff) > 30) {
        if (diff > 0) { nextSlide(); } 
        else { prevSlide(); }
        resetAutoplay();
      }
    }, { passive: true });

    sliderEl.addEventListener('mouseenter', function() {
      if (autoplayInterval) {
        clearInterval(autoplayInterval);
        autoplayInterval = null;
      }
    });

    sliderEl.addEventListener('mouseleave', function() {
      if (!autoplayInterval) {
        startAutoplay();
      }
    });
  }

  function startAutoplay() {
    if (autoplayInterval) clearInterval(autoplayInterval);
    autoplayInterval = setInterval(nextSlide, 4000);
  }

  function resetAutoplay() {
    if (autoplayInterval) {
      clearInterval(autoplayInterval);
      autoplayInterval = null;
    }
    startAutoplay();
  }

  window.addEventListener('resize', handleResize);

  fixElementorAccessibility();
  updateSlidesPerView();
  buildDots();
  updateMaxIndex();
  goTo(0);
  startAutoplay();
})();
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  /* Base Section */
  .sozo-location-wrapper {
    --primary-color: #1A2080;
    --text-dark: #171715;
    --text-muted: #555550;
    --border-color: #DFDBD4;
    
    font-family: 'Poppins', 'Inter', -apple-system, sans-serif !important;
    width: 100% !important;
    background: #FFFFFF !important;
    padding: 60px 20px !important;
    box-sizing: border-box !important;
  }

  .sozo-location-wrapper * {
    box-sizing: border-box !important;
  }

  .sozo-location-container {
    max-width: 1200px !important;
    margin: 0 auto !important;
  }

  /* Title & Subtitle Header */
  .sozo-location-header {
    margin-bottom: 36px !important;
    text-align: left !important;
  }

  .sozo-location-title {
    color: var(--primary-color) !important;
    font-size: clamp(26px, 3.5vw, 36px) !important;
    font-weight: 800 !important;
    line-height: 1.25 !important;
    margin: 0 0 8px 0 !important;
    letter-spacing: -0.5px !important;
  }

  .sozo-location-subtitle {
    color: var(--text-muted) !important;
    font-size: 15.5px !important;
    line-height: 1.6 !important;
    margin: 0 !important;
  }

  /* Top Body Layout (Slider + Stats) */
  .sozo-location-body {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 48px !important;
  }

  /* Slider Area (Kiri) */
  .sozo-loc-slider-wrap {
    flex: 1.2 !important;
    position: relative !important;
    overflow: hidden !important;
    width: 100% !important;
  }

  .sozo-loc-track {
    display: flex !important;
    gap: 16px !important;
    overflow-x: auto !important;
    scroll-snap-type: x mandatory !important;
    scroll-behavior: smooth !important;
    scrollbar-width: none !important;
    -ms-overflow-style: none !important;
    padding: 6px 0 !important;
  }

  .sozo-loc-track::-webkit-scrollbar {
    display: none !important;
  }

  .sozo-loc-slide {
    flex: 0 0 calc(50% - 8px) !important;
    scroll-snap-align: start !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    aspect-ratio: 4 / 3 !important;
    background-color: #f1f5f9 !important;
    box-shadow: 0 8px 20px -4px rgba(26, 32, 128, 0.08) !important;
  }

  .sozo-loc-slide img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.5s ease !important;
  }

  .sozo-loc-slide:hover img {
    transform: scale(1.05) !important;
  }

  /* Slider Nav Buttons */
  .sozo-loc-btn {
    position: absolute !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 40px !important;
    height: 40px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(4px) !important;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    color: var(--primary-color) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    z-index: 10 !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12) !important;
    padding: 0 !important;
  }

  .sozo-loc-btn:hover {
    background: var(--primary-color) !important;
    color: #ffffff !important;
  }

  .sozo-loc-prev { left: 8px !important; }
  .sozo-loc-next { right: 8px !important; }

  /* Info / Stats (Kanan) */
  .sozo-location-info {
    flex: 0.8 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
  }

  .sozo-loc-stats-grid {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 24px !important;
    width: 100% !important;
    margin-bottom: 32px !important;
  }

  .sozo-loc-stat-card {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
  }

  .sozo-loc-stat-number {
    font-size: clamp(38px, 4.5vw, 48px) !important;
    font-weight: 800 !important;
    color: var(--primary-color) !important;
    line-height: 1.1 !important;
    margin-bottom: 6px !important;
  }

  .sozo-loc-stat-label {
    font-size: 14.5px !important;
    font-weight: 600 !important;
    color: var(--text-dark) !important;
    line-height: 1.3 !important;
  }

  .sozo-loc-cta {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    background-color: var(--primary-color) !important;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    font-size: 15.5px !important;
    padding: 14px 34px !important;
    border-radius: 50px !important;
    width: 100% !important;
    max-width: 320px !important;
    transition: all 0.3s ease !important;
    border: 2px solid var(--primary-color) !important;
    box-shadow: 0 6px 18px rgba(26, 32, 128, 0.2) !important;
  }

  .sozo-loc-cta:hover {
    background-color: transparent !important;
    color: var(--primary-color) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 20px rgba(26, 32, 128, 0.15) !important;
  }

  /* Divider */
  .sozo-loc-divider {
    height: 1px !important;
    background: #E2E8F0 !important;
    margin: 48px 0 !important;
    width: 100% !important;
  }

  /* Quick Links Kota (selaras lokasi/index.php — 1 baris penuh di desktop 1200px) */
  .sozo-location-wrapper .sozo-loc-quick-links {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: flex-start !important;
    gap: 6px !important;
    margin: 0 0 24px 0 !important;
  }

  .sozo-location-wrapper .sozo-loc-quick-chip {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 6px 11.5px !important;
    border: 1px solid #DFDBD4 !important;
    border-radius: 50px !important;
    background-color: #FFFFFF !important;
    color: #41413E !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    line-height: 1.2 !important;
    transition: all 0.2s ease !important;
  }

  .sozo-location-wrapper .sozo-loc-quick-chip svg {
    width: 11px !important;
    height: 11px !important;
    fill: #1A2080 !important;
    flex-shrink: 0 !important;
  }

  .sozo-location-wrapper .sozo-loc-quick-chip:hover {
    border-color: #1A2080 !important;
    color: #1A2080 !important;
    background-color: #E9DFD5 !important;
    transform: translateY(-1px) !important;
  }

  /* ==================== DESKTOP LIST (2 KOLOM — STYLE lokasi/index.php) ==================== */
  .sozo-location-wrapper .sozo-map-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    column-gap: 32px !important;
    row-gap: 0 !important;
    margin-bottom: 28px !important;
    align-content: start !important;
    border-top: 1px solid #DFDBD4 !important;
  }

  .sozo-location-wrapper .sozo-map-card {
    position: relative !important;
    background: transparent !important;
    border: none !important;
    border-bottom: 1px solid #DFDBD4 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    padding: 20px 0 !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: stretch !important;
    gap: 20px !important;
    transition: none !important;
  }

  .sozo-location-wrapper .sozo-card-media {
    width: 172px !important;
    height: 172px !important;
    flex-shrink: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background-color: #E9DFD5 !important;
    position: relative !important;
  }

  .sozo-location-wrapper .sozo-card-media img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.45s ease !important;
  }

  .sozo-location-wrapper .sozo-map-card:hover .sozo-card-media img {
    transform: scale(1.04) !important;
  }

  .sozo-location-wrapper .sozo-card-content {
    padding: 2px 0 !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    min-width: 0 !important;
  }

  .sozo-location-wrapper .sozo-region-badge {
    align-self: flex-start !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    font-size: 10.5px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    color: #1A2080 !important;
    background: #E9DFD5 !important;
    padding: 4px 10px !important;
    border-radius: 50px !important;
    margin: 0 0 8px 0 !important;
    line-height: 1.2 !important;
  }

  .sozo-location-wrapper .sozo-region-badge svg {
    width: 10px !important;
    height: 10px !important;
    fill: #1A2080 !important;
  }

  .sozo-location-wrapper .sozo-badge-row {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    column-gap: 6px !important;
  }

  .sozo-location-wrapper .sozo-new-badge {
    display: inline-flex !important;
    align-items: center !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    color: #FFFFFF !important;
    background: #1A2080 !important;
    padding: 4px 10px !important;
    border-radius: 50px !important;
    margin: 0 0 8px 0 !important;
  }

  .sozo-location-wrapper .sozo-card-content h3 {
    color: #1A2080 !important;
    font-size: 16px !important;
    line-height: 1.35 !important;
    margin: 0 0 6px 0 !important;
    font-weight: 700 !important;
  }

  .sozo-location-wrapper .sozo-card-content h3 a.sozo-branch-link {
    color: #1A2080 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }

  .sozo-location-wrapper .sozo-card-content h3 a.sozo-branch-link:hover {
    color: #151A6D !important;
    text-decoration: underline !important;
  }

  .sozo-location-wrapper .sozo-card-content h3 a.sozo-branch-link::after {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    z-index: 1 !important;
  }

  .sozo-location-wrapper .sozo-address {
    color: #41413E !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
    margin: 0 0 16px 0 !important;
    flex-grow: 1 !important;
    font-weight: 400 !important;
  }

  .sozo-location-wrapper .sozo-action-buttons {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 14px !important;
  }

  .sozo-location-wrapper .sozo-btn {
    position: relative !important;
    z-index: 2 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
  }

  .sozo-location-wrapper .sozo-btn svg {
    width: 14px !important;
    height: 14px !important;
    flex-shrink: 0 !important;
  }

  .sozo-location-wrapper .sozo-btn-wa {
    width: auto !important;
    padding: 10px 20px !important;
    background-color: #1A2080 !important;
    color: #FFFFFF !important;
    border: 1.5px solid #1A2080 !important;
    box-shadow: 0 4px 12px rgba(26, 32, 128, 0.16) !important;
  }

  .sozo-location-wrapper .sozo-btn-wa:hover {
    background-color: #151A6D !important;
    border-color: #151A6D !important;
    color: #FFFFFF !important;
    transform: translateY(-1px) !important;
  }

  .sozo-location-wrapper .sozo-btn-wa svg {
    fill: #FFFFFF !important;
    stroke: none !important;
  }

  .sozo-location-wrapper .sozo-btn-maps {
    width: auto !important;
    padding: 0 !important;
    background-color: transparent !important;
    color: #1A2080 !important;
    border: none !important;
  }

  .sozo-location-wrapper .sozo-btn-maps:hover {
    text-decoration: underline !important;
    color: #151A6D !important;
  }

  .sozo-location-wrapper .sozo-btn-maps svg {
    fill: none !important;
    stroke: #1A2080 !important;
    stroke-width: 2 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
  }

  /* Pagination (Minimalist Circular ala lokasi/index.php) */
  .sozo-location-wrapper .sozo-pagination {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 6px !important;
    margin: 18px 0 !important;
  }

  .sozo-location-wrapper .sozo-page-btn {
    width: 34px !important;
    height: 34px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 50% !important;
    border: none !important;
    background: transparent !important;
    color: #41413E !important;
    font-weight: 600 !important;
    font-size: 13.5px !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    padding: 0 !important;
    margin: 0 !important;
    font-family: inherit !important;
  }

  .sozo-location-wrapper .sozo-page-btn:hover:not(.active) {
    background: #E9DFD5 !important;
    color: #1A2080 !important;
  }

  .sozo-location-wrapper .sozo-page-btn.active {
    background: #1A2080 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 10px rgba(26, 32, 128, 0.22) !important;
  }

  /* Bottom View All Button */
  .sozo-location-wrapper .sozo-view-all-container {
    display: flex !important;
    justify-content: center !important;
    margin-top: 8px !important;
  }

  .sozo-location-wrapper .sozo-btn-view-all {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 11px 26px !important;
    background-color: #1A2080 !important;
    color: #FFFFFF !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    border-radius: 50px !important;
    border: 1.5px solid #1A2080 !important;
    transition: all 0.2s ease !important;
    white-space: nowrap !important;
  }

  .sozo-location-wrapper .sozo-btn-view-all:hover {
    background-color: #151A6D !important;
    border-color: #151A6D !important;
    color: #FFFFFF !important;
    transform: translateY(-1px) !important;
  }

  /* Tablet */
  @media (max-width: 1024px) {
    .sozo-location-wrapper .sozo-card-media {
      width: 138px !important;
      height: 138px !important;
    }
    .sozo-location-wrapper .sozo-map-card {
      gap: 16px !important;
    }
  }

  @media (max-width: 991px) {
    .sozo-location-wrapper {
      padding: 48px 20px !important;
    }
    .sozo-location-body {
      flex-direction: column !important;
      gap: 28px !important;
    }
    .sozo-loc-slider-wrap,
    .sozo-location-info {
      width: 100% !important;
    }
  }

  /* Mobile: Flat Compact List (persis lokasi/index.php) */
  @media (max-width: 768px) {
    .sozo-location-wrapper {
      padding: 28px 16px !important;
    }
    .sozo-location-header {
      margin-bottom: 18px !important;
      text-align: left !important;
    }
    .sozo-location-title {
      font-size: 20px !important;
      margin-bottom: 6px !important;
    }
    .sozo-location-subtitle {
      font-size: 12.5px !important;
      line-height: 1.5 !important;
    }
    .sozo-loc-slide {
      flex: 0 0 82% !important;
      border-radius: 14px !important;
    }
    .sozo-loc-btn {
      display: none !important;
    }
    .sozo-loc-stats-grid {
      gap: 12px !important;
      margin-bottom: 16px !important;
    }
    .sozo-loc-stat-number {
      font-size: 28px !important;
      margin-bottom: 4px !important;
    }
    .sozo-loc-stat-label {
      font-size: 12px !important;
    }
    .sozo-loc-cta {
      max-width: 220px !important;
      font-size: 12px !important;
      padding: 9px 18px !important;
      border-radius: 24px !important;
    }
    .sozo-loc-divider {
      margin: 22px 0 16px 0 !important;
    }

    /* Quick Links Horizontal Scroll di Mobile */
    .sozo-location-wrapper .sozo-loc-quick-links {
      flex-wrap: nowrap !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      scrollbar-width: none !important;
      margin: 0 -16px 14px -16px !important;
      padding: 0 16px 4px 16px !important;
      gap: 6px !important;
    }
    .sozo-location-wrapper .sozo-loc-quick-links::-webkit-scrollbar {
      display: none !important;
    }
    .sozo-location-wrapper .sozo-loc-quick-chip {
      font-size: 11.5px !important;
      padding: 6px 12px !important;
    }

    /* Flat Compact List 1 Kolom (persis lokasi/index.php) */
    .sozo-location-wrapper .sozo-map-grid {
      display: flex !important;
      flex-direction: column !important;
      gap: 0 !important;
      margin-bottom: 14px !important;
      border-top: 1px solid #DFDBD4 !important;
    }
    .sozo-location-wrapper .sozo-map-card {
      padding: 14px 2px !important;
      gap: 13px !important;
      align-items: flex-start !important;
    }
    .sozo-location-wrapper .sozo-card-media {
      width: 68px !important;
      height: 68px !important;
      border-radius: 8px !important;
    }
    .sozo-location-wrapper .sozo-card-content {
      padding: 0 !important;
    }
    .sozo-location-wrapper .sozo-region-badge {
      display: none !important;
    }
    .sozo-location-wrapper .sozo-new-badge {
      font-size: 10.5px !important;
      padding: 3px 9px !important;
      margin-bottom: 6px !important;
    }
    .sozo-location-wrapper .sozo-card-content h3 {
      font-size: 14px !important;
      margin: 0 0 4px 0 !important;
      line-height: 1.3 !important;
    }
    .sozo-location-wrapper .sozo-address {
      font-size: 11.5px !important;
      line-height: 1.45 !important;
      margin: 0 0 10px 0 !important;
    }
    .sozo-location-wrapper .sozo-action-buttons {
      justify-content: flex-start !important;
      gap: 14px !important;
    }
    .sozo-location-wrapper .sozo-btn-wa {
      padding: 5px 14px !important;
      font-size: 11px !important;
      font-weight: 700 !important;
      border-radius: 50px !important;
      background: transparent !important;
      color: #1A2080 !important;
      border: 1.5px solid #1A2080 !important;
      box-shadow: none !important;
    }
    .sozo-location-wrapper .sozo-btn-wa svg {
      display: none !important;
    }
    .sozo-location-wrapper .sozo-btn-wa:hover {
      background: #1A2080 !important;
      color: #FFFFFF !important;
    }
    .sozo-location-wrapper .sozo-btn-maps {
      font-size: 11.5px !important;
      font-weight: 700 !important;
    }
    .sozo-location-wrapper .sozo-btn-maps svg {
      display: none !important;
    }
    .sozo-location-wrapper .sozo-pagination {
      margin: 10px 0 14px 0 !important;
      gap: 4px !important;
    }
    .sozo-location-wrapper .sozo-page-btn {
      width: 30px !important;
      height: 30px !important;
      font-size: 12px !important;
    }
    .sozo-location-wrapper .sozo-btn-view-all {
      font-size: 12px !important;
      padding: 8px 20px !important;
      border-radius: 24px !important;
    }
  }
</style>

<div class="sozo-location-wrapper">
  <div class="sozo-location-container">
    
    <!-- Title & Subtitle Header -->
    <div class="sozo-location-header">
      <h2 class="sozo-location-title">Temukan & Kunjungi Klinik Kecantikan Terdekat Sozo</h2>
      <p class="sozo-location-subtitle">Klinik kecantikan terdekat dari Rumahmu. Tersebar di seluruh kota besar di Indonesia.</p>
    </div>

    <!-- Top Section: Slider & Stats -->
    <div class="sozo-location-body">
      
      <!-- Slider Area (Kiri) -->
      <div class="sozo-loc-slider-wrap">
        <button type="button" class="sozo-loc-btn sozo-loc-prev" id="sozoLocPrev" aria-label="Previous Location"><i class="fa-solid fa-chevron-left"></i></button>
        
        <div class="sozo-loc-track" id="sozoLocTrack">
          <!-- Slide 1 (Outdoor) -->
          <div class="sozo-loc-slide">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/sozo-klinik-outdoor.webp" alt="Gedung Outdoor Sozo Skin Clinic" loading="lazy" decoding="async" width="600" height="450">
          </div>
          <!-- Slide 2 (Resepsionis) -->
          <div class="sozo-loc-slide">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/sozo-resepsionis.webp" alt="Resepsionis Sozo Skin Clinic" loading="lazy" decoding="async" width="600" height="450">
          </div>
          <!-- Slide 3 (Fasilitas Semarang) -->
          <div class="sozo-loc-slide">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/fasilitas-sozo-skin-clinic-semarang.webp" alt="Fasilitas Sozo Skin Clinic Semarang" loading="lazy" decoding="async" width="600" height="450">
          </div>
          <!-- Slide 4 (Waiting Room) -->
          <div class="sozo-loc-slide">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/sozo-waiting-room.webp" alt="Ruang Tunggu Sozo Skin Clinic" loading="lazy" decoding="async" width="600" height="450">
          </div>
        </div>

        <button type="button" class="sozo-loc-btn sozo-loc-next" id="sozoLocNext" aria-label="Next Location"><i class="fa-solid fa-chevron-right"></i></button>
      </div>

      <!-- Stats & CTA (Kanan) -->
      <div class="sozo-location-info">
        <div class="sozo-loc-stats-grid">
          <div class="sozo-loc-stat-card">
            <div class="sozo-loc-stat-number">85+</div>
            <div class="sozo-loc-stat-label">Lokasi Klinik Kecantikan</div>
          </div>
          <div class="sozo-loc-stat-card">
            <div class="sozo-loc-stat-number">30+</div>
            <div class="sozo-loc-stat-label">Kota di Indonesia</div>
          </div>
        </div>

        <a href="https://sozoskinclinic.com/lokasi/" class="sozo-loc-cta">
          Cari Lokasi Klinik
        </a>
      </div>

    </div>

    <!-- Divider Pemisah -->
    <div class="sozo-loc-divider"></div>

    <!-- Quick Links 12 Kota Populer (selaras lokasi/index.php) -->
    <div class="sozo-loc-quick-links" aria-label="Kota Populer Sozo Skin Clinic">
      <a href="https://sozoskinclinic.com/lokasi/jakarta/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Jakarta</a>
      <a href="https://sozoskinclinic.com/lokasi/tangerang/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Tangerang</a>
      <a href="https://sozoskinclinic.com/lokasi/depok/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Depok</a>
      <a href="https://sozoskinclinic.com/lokasi/bogor/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bogor</a>
      <a href="https://sozoskinclinic.com/lokasi/bekasi/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bekasi</a>
      <a href="https://sozoskinclinic.com/lokasi/bandung/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bandung</a>
      <a href="https://sozoskinclinic.com/lokasi/surabaya/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Surabaya</a>
      <a href="https://sozoskinclinic.com/lokasi/semarang/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Semarang</a>
      <a href="https://sozoskinclinic.com/lokasi/jogja/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Jogja</a>
      <a href="https://sozoskinclinic.com/lokasi/malang/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Malang</a>
      <a href="https://sozoskinclinic.com/lokasi/medan/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Medan</a>
      <a href="https://sozoskinclinic.com/lokasi/makassar/" class="sozo-loc-quick-chip"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Makassar</a>
    </div>

    <!-- Bottom Section: Flat Clinic Directory Grid (selaras lokasi/index.php) -->
    <div id="sozoClinicGrid" class="sozo-map-grid"></div>

    <!-- Pagination -->
    <div id="sozoClinicPagination" class="sozo-pagination"></div>

    <!-- Bottom Action Button -->
    <div class="sozo-view-all-container">
      <a href="https://sozoskinclinic.com/lokasi/" class="sozo-btn-view-all">
        Lihat Semua 85+ Klinik
      </a>
    </div>

  </div>
</div>

<script>
(function() {
  function initLocationSlider() {
    const track = document.getElementById("sozoLocTrack");
    const btnPrev = document.getElementById("sozoLocPrev");
    const btnNext = document.getElementById("sozoLocNext");

    if (!track || !btnPrev || !btnNext) return;
    if (track.dataset.sliderBound) return;
    track.dataset.sliderBound = "true";

    function scrollLocation(direction) {
      const slide = track.querySelector(".sozo-loc-slide");
      if (slide) {
        const moveAmount = slide.offsetWidth + 16;
        track.scrollBy({ left: direction * moveAmount, behavior: "smooth" });
      }
    }

    btnPrev.addEventListener("click", function(e) {
      e.preventDefault();
      e.stopPropagation();
      scrollLocation(-1);
    });

    btnNext.addEventListener("click", function(e) {
      e.preventDefault();
      e.stopPropagation();
      scrollLocation(1);
    });
  }

  // isNew: label "Cabang Baru". promoEnd: seluruh label (termasuk "Cabang Baru") hilang otomatis lewat waktu ini.
  // showFrom: kartu cabang yang belum buka disembunyikan, muncul otomatis mulai waktu ini.
  // hideFrom: kartu pengisi sementara, keluar otomatis mulai waktu ini.
  const clinicsData = [
    {"name": "Sozo Skin Clinic - Bali Dewi Sri", "province": "Bali", "url": "https://sozoskinclinic.com/lokasi/sozo-bali-dewi-sri/", "address": "Jl. Dewi Sri No. 8, Kel. Legian (Pemekaran Kel. Kuta), Kec. Kuta, Kab. Badung, Bali 80361", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-dewi-sri-bali-1.webp", "isNew": true, "promoText": "Diskon s.d. 70%", "promoEnd": "2027-01-21T23:59:59+08:00", "waBranch": "Sozo Skin Clinic Bali Dewi Sri", "showFrom": "2027-01-08T00:00:00+08:00"},
    {"name": "Sozo Skin Clinic - Sidoarjo", "province": "Jawa Timur", "url": "https://sozoskinclinic.com/lokasi/sozo-sidoarjo/", "address": "Jl. Pahlawan No. 139, Kel. Lemahputro, Kec. Sidoarjo, Sidoarjo, Jawa Timur 61213", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-sidoarjo-1.webp", "isNew": true, "promoText": "Diskon s.d. 80%", "promoEnd": "2027-01-08T23:59:59+07:00", "waBranch": "Sozo Skin Clinic Sidoarjo"},
    {"name": "Sozo Skin Clinic - Binjai", "province": "Sumatera Utara", "url": "https://sozoskinclinic.com/lokasi/sozo-binjai/", "address": "Jl. Soekarno Hatta (Binjai Supermall), Kel. Timbang Langkat, Kec. Binjai Timur, Binjai, Sumatera Utara 20735", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-binjai-1.webp", "isNew": true, "promoText": "Diskon s.d. 80%", "promoEnd": "2027-01-08T23:59:59+07:00", "waBranch": "Sozo Skin Clinic Binjai"},
    {"name": "Sozo Skin Clinic - Cimahi", "province": "Jawa Barat", "url": "https://sozoskinclinic.com/lokasi/sozo-cimahi/", "address": "Jl. Jend. H. Amir Machmud (Jl. Raya Barat) No. 749 C, Kel. Padasuka, Kec. Cimahi Tengah, Cimahi, Jawa Barat 40526", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-cimahi-1.webp", "isNew": true, "promoText": "Diskon s.d. 80%", "promoEnd": "2027-01-04T23:59:59+07:00", "waBranch": "Sozo Skin Clinic Cimahi"},
    {"name": "Sozo Skin Clinic - Citra Raya", "province": "Banten", "url": "https://sozoskinclinic.com/lokasi/sozo-citra-raya/", "address": "Ruko Citra Raya Blok L1 Nomor 12R, Jl. Citra Raya Boulevard, Kel. Cikupa, Kec. Cikupa, Kabupaten Tangerang, Banten 15710", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-citra-raya-1.webp", "waBranch": "Sozo Skin Clinic Citra Raya"},
    {"name": "Sozo Skin Clinic - Arteri Pondok Indah", "province": "DKI Jakarta", "url": "https://sozoskinclinic.com/lokasi/sozo-arteri-pondok-indah/", "address": "Jl. Iskandar Muda No.68A, RT.3/RW.2, Kec. Kby. Lama, Jakarta Selatan, DKI Jakarta 12240", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-arteri-depan.webp"},
    {"name": "Sozo Skin Clinic - Bali", "province": "Bali", "url": "https://sozoskinclinic.com/lokasi/sozo-bali-renon/", "address": "Jl. Raya Puputan No.190 A, Renon, Denpasar Selatan, Kota Denpasar, Bali 80226", "image": "https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bali-depan.webp", "hideFrom": "2027-01-08T00:00:00+08:00"}
  ];

  let currentPage = 1;
  let resizeTimer;
  let currentWindowWidth = window.innerWidth;
  const gridContainer = document.getElementById("sozoClinicGrid");
  const paginationContainer = document.getElementById("sozoClinicPagination");

  function getItemsPerPage() {
    return window.innerWidth <= 768 ? 3 : 6;
  }

  function renderClinics() {
    if (!gridContainer || !paginationContainer) return;
    const itemsPerPage = getItemsPerPage();
    gridContainer.innerHTML = "";

    const openClinics = clinicsData.filter(c => (!c.showFrom || Date.now() >= Date.parse(c.showFrom)) && (!c.hideFrom || Date.now() < Date.parse(c.hideFrom)));
    const totalPages = Math.ceil(openClinics.length / itemsPerPage);
    if (currentPage > totalPages) currentPage = totalPages || 1;

    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const visibleClinics = openClinics.slice(startIndex, endIndex);

    visibleClinics.forEach(clinic => {
      const searchQuery = encodeURIComponent(clinic.name + ", " + clinic.address);
      const mapRedirectUrl = `https://www.google.com/maps/search/?api=1&query=${searchQuery}`;
      const waLink = clinic.waBranch
        ? `https://api.whatsapp.com/send?phone=6285175225664&text=${encodeURIComponent(`Halo, saya mau booking promo treatment di ${clinic.waBranch} [src:ORG-General]`)}`
        : `https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D`;
      const promoActive = clinic.promoText && Date.now() <= Date.parse(clinic.promoEnd);
      const newBadge = clinic.isNew && promoActive
        ? `<span class="sozo-new-badge">Cabang Baru · ${clinic.promoText}</span>`
        : "";

      const card = document.createElement("article");
      card.className = "sozo-map-card";
      card.innerHTML = `
        <div class="sozo-card-media">
          <img src="${clinic.image}" alt="Tampak depan ${clinic.name}" loading="lazy" decoding="async" width="400" height="400">
        </div>
        <div class="sozo-card-content">
          <div class="sozo-badge-row">
            <span class="sozo-region-badge">
              <svg viewBox="0 0 384 512" aria-hidden="true"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>
              ${clinic.province}
            </span>
            ${newBadge}
          </div>
          <h3><a href="${clinic.url}" class="sozo-branch-link">${clinic.name}</a></h3>
          <p class="sozo-address">${clinic.address}</p>
          <div class="sozo-action-buttons">
            <a href="${waLink}" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="sozo-btn sozo-btn-wa">
              <svg viewBox="0 0 448 512" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
              <span>Reservasi</span>
            </a>
            <a href="${mapRedirectUrl}" target="_blank" rel="noopener noreferrer" class="sozo-btn sozo-btn-maps">
              <svg viewBox="0 0 24 24" aria-hidden="true"><polygon points="1 6 8 2 16 6 23 2 23 18 16 22 8 18 1 22 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></svg>
              <span>Lihat Maps</span>
            </a>
          </div>
        </div>
      `;
      gridContainer.appendChild(card);
    });

    renderPagination(totalPages);
  }

  function renderPagination(totalPages) {
    paginationContainer.innerHTML = "";

    if (totalPages <= 1) {
      paginationContainer.style.display = "none";
      return;
    }

    paginationContainer.style.display = "flex";

    for (let i = 1; i <= totalPages; i++) {
      const btn = document.createElement("button");
      btn.className = `sozo-page-btn ${i === currentPage ? 'active' : ''}`;
      btn.innerText = i;
      btn.onclick = () => {
        currentPage = i;
        renderClinics();
        gridContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
      };
      paginationContainer.appendChild(btn);
    }
  }

  function initAll() {
    initLocationSlider();
    renderClinics();
  }

  window.addEventListener('resize', () => {
    if (window.innerWidth !== currentWindowWidth) {
      currentWindowWidth = window.innerWidth;
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(renderClinics, 250);
    }
  });

  if (document.readyState === "complete" || document.readyState === "interactive") {
    initAll();
  }
  document.addEventListener("DOMContentLoaded", initAll);
  setTimeout(initAll, 500);

  if (typeof window !== 'undefined') {
    window.addEventListener('elementor/frontendInit', function () {
      if (window.elementorFrontend && window.elementorFrontend.hooks) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/html.default', initAll);
      }
    });
  }
})();
</script>

<!-- ========================================================
     SOZO SKIN CLINIC - PROMO SECTION + PURE IMAGE LIGHTBOX
     Fully Brand-Compliant with Design System V1 (Elementor Ready)
======================================================== -->

<!-- Load Font Resmi SOZO: Poppins -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="sozo-promo-section" id="sozoPromoSection">
  <div class="sozo-promo-container">
    
    <!-- Header Section -->
    <div class="sozo-promo-header">
      <div class="sozo-promo-header__text">
        <h2 class="sozo-promo-title">Promo Klinik Kecantikan SOZO Bulan Ini</h2>
        <p class="sozo-promo-subtitle">Wujudkan Kulit Impian dengan Cicilan 0%! Klaim Promonya Sekarang, Syarat & Ketentuan Berlaku.</p>
      </div>
      <div class="sozo-promo-header__action">
        <a href="https://sozoskinclinic.com/promo/" class="sozo-link-more" target="_blank" rel="noopener noreferrer">
          <span>Lihat Promo Lengkapnya</span>
          <svg class="sozo-arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>
    </div>

    <!-- Carousel Section -->
    <div class="sozo-carousel-wrapper">
      
      <!-- Tombol Panah Kiri -->
      <button type="button" class="sozo-carousel-arrow sozo-carousel-arrow--prev" aria-label="Promo Sebelumnya">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
      </button>

      <!-- Track Carousel -->
      <div class="sozo-carousel-track">
        
        <!-- CARD 1 -->
        <article class="sozo-promo-card">
          <div class="sozo-promo-card__media" role="button" tabindex="0" title="Klik untuk memperbesar gambar">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-28-at-15.25.53-1.webp" alt="Promo Potongan 100rb Treatment Pertama SOZO" loading="lazy">
            <div class="sozo-media-zoom-hint">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
              </svg>
            </div>
          </div>
          <div class="sozo-promo-card__action">
            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" class="sozo-btn-cta" target="_blank" rel="noopener noreferrer" data-wa-src="organic">
              Ambil Promo
            </a>
          </div>
        </article>

        <!-- CARD 2 -->
        <article class="sozo-promo-card">
          <div class="sozo-promo-card__media" role="button" tabindex="0" title="Klik untuk memperbesar gambar">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/SEO-Banner-SKIN-Agustus-2026-16x9-8.webp" alt="Promo Cicilan 0 Persen Cashback SOZO" loading="lazy">
            <div class="sozo-media-zoom-hint">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
              </svg>
            </div>
          </div>
          <div class="sozo-promo-card__action">
            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" class="sozo-btn-cta" target="_blank" rel="noopener noreferrer" data-wa-src="organic">
              Ambil Promo
            </a>
          </div>
        </article>

        <!-- CARD 3 -->
        <article class="sozo-promo-card">
          <div class="sozo-promo-card__media" role="button" tabindex="0" title="Klik untuk memperbesar gambar">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/SEO-Banner-SKIN-Agustus-2026-16x9-15.webp" alt="Promo Skinbooster Diskon 50 Persen SOZO" loading="lazy">
            <div class="sozo-media-zoom-hint">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
              </svg>
            </div>
          </div>
          <div class="sozo-promo-card__action">
            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" class="sozo-btn-cta" target="_blank" rel="noopener noreferrer" data-wa-src="organic">
              Ambil Promo
            </a>
          </div>
        </article>

        <!-- CARD 4 -->
        <article class="sozo-promo-card">
          <div class="sozo-promo-card__media" role="button" tabindex="0" title="Klik untuk memperbesar gambar">
            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-28-at-15.25.53.webp" alt="Promo Spesial SOZO Skin Clinic" loading="lazy">
            <div class="sozo-media-zoom-hint">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                <line x1="11" y1="8" x2="11" y2="14"></line>
                <line x1="8" y1="11" x2="14" y2="11"></line>
              </svg>
            </div>
          </div>
          <div class="sozo-promo-card__action">
            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" class="sozo-btn-cta" target="_blank" rel="noopener noreferrer" data-wa-src="organic">
              Ambil Promo
            </a>
          </div>
        </article>

      </div>

      <!-- Tombol Panah Kanan -->
      <button type="button" class="sozo-carousel-arrow sozo-carousel-arrow--next" aria-label="Promo Berikutnya">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
      </button>

    </div>

    <!-- Paginasi Dots -->
    <div class="sozo-carousel-dots" id="sozoCarouselDots" role="tablist"></div>

  </div>
</div>

<!-- ========================================================
     MODAL LIGHTBOX (MURNI GAMBAR / IMAGE-ONLY)
======================================================== -->
<div class="sozo-lightbox-backdrop" id="sozoLightboxModal" aria-hidden="true" role="dialog">
  <div class="sozo-lightbox-container">
    
    <!-- Tombol Tutup Bulat (X) -->
    <button type="button" class="sozo-lightbox-close" id="sozoLightboxClose" aria-label="Tutup Tampilan Gambar">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>

    <!-- Murni Gambar Tanpa Teks Apapun -->
    <div class="sozo-lightbox-media">
      <img id="sozoLightboxImg" src="" alt="Detail Promo SOZO" loading="eager">
    </div>

  </div>
</div>

<style>
/* ========================================================
   SOZO TOKENS & STYLING LENGKAP DENGAN !IMPORTANT
======================================================== */
.sozo-promo-section {
  --sozo-primary: #1A2080 !important;
  --sozo-primary-hover: #151A6D !important;
  --sozo-border: #DFDBD4 !important;
  --sozo-text-dark: #171715 !important;
  --sozo-text-muted: #555550 !important;
  --sozo-white: #FFFFFF !important;
  --sozo-radius-card: 16px !important;
  --sozo-radius-pill: 999px !important;
  --sozo-font: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;

  font-family: var(--sozo-font) !important;
  background-color: #FAF8F5 !important;
  border-top: 1px solid #ECE8E2 !important;
  border-bottom: 1px solid #ECE8E2 !important;
  padding: 48px 16px !important;
  box-sizing: border-box !important;
  width: 100% !important;
  position: relative !important;
}

.sozo-promo-container {
  max-width: 1280px !important;
  margin: 0 auto !important;
  position: relative !important;
}

/* Header Area */
.sozo-promo-header {
  display: flex !important;
  justify-content: space-between !important;
  align-items: flex-start !important;
  gap: 24px !important;
  margin-bottom: 28px !important;
}

.sozo-promo-title {
  font-family: var(--sozo-font) !important;
  font-size: clamp(20px, 2.5vw, 28px) !important;
  font-weight: 700 !important;
  color: #1A2080 !important;
  line-height: 1.25 !important;
  margin: 0 0 8px 0 !important;
}

.sozo-promo-subtitle {
  font-family: var(--sozo-font) !important;
  font-size: clamp(13px, 1.2vw, 15px) !important;
  font-weight: 400 !important;
  color: #555550 !important;
  line-height: 1.5 !important;
  margin: 0 !important;
}

.sozo-promo-header__action {
  flex-shrink: 0 !important;
  padding-top: 4px !important;
}

.sozo-link-more {
  display: inline-flex !important;
  align-items: center !important;
  gap: 8px !important;
  font-family: var(--sozo-font) !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  color: #1A2080 !important;
  text-decoration: none !important;
  transition: opacity 0.2s ease, transform 0.2s ease !important;
}

.sozo-link-more:hover {
  text-decoration: underline !important;
  transform: translateX(2px) !important;
  color: #151A6D !important;
}

.sozo-arrow-icon {
  transition: transform 0.2s ease !important;
}

.sozo-link-more:hover .sozo-arrow-icon {
  transform: translateX(3px) !important;
}

/* Carousel Track & Cards */
.sozo-carousel-wrapper {
  position: relative !important;
  width: 100% !important;
}

.sozo-carousel-track {
  display: flex !important;
  gap: 20px !important;
  overflow-x: auto !important;
  scroll-snap-type: x mandatory !important;
  scroll-behavior: smooth !important;
  -webkit-overflow-scrolling: touch !important;
  scrollbar-width: none !important;
  padding: 6px 2px 14px 2px !important;
}

.sozo-carousel-track::-webkit-scrollbar {
  display: none !important;
}

.sozo-promo-card {
  flex: 0 0 calc((100% - 40px) / 3) !important;
  min-width: 0 !important;
  scroll-snap-align: start !important;
  background: #FFFFFF !important;
  border: 1px solid #DFDBD4 !important;
  border-radius: 16px !important;
  overflow: hidden !important;
  display: flex !important;
  flex-direction: column !important;
  box-shadow: 0 2px 10px rgba(23, 23, 21, 0.04) !important;
  transition: transform 0.3s ease, box-shadow 0.3s ease !important;
  box-sizing: border-box !important;
}

.sozo-promo-card:hover {
  transform: translateY(-4px) !important;
  box-shadow: 0 8px 24px rgba(23, 23, 21, 0.08) !important;
}

/* Card Media (Image Clickable) */
.sozo-promo-card__media {
  position: relative !important;
  width: 100% !important;
  aspect-ratio: 16 / 9 !important;
  background-color: #f7f6f4 !important;
  overflow: hidden !important;
  cursor: zoom-in !important; /* Memberi indikasi kursor zoom ke user */
}

.sozo-promo-card__media img {
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  display: block !important;
  transition: transform 0.4s ease !important;
}

.sozo-promo-card:hover .sozo-promo-card__media img {
  transform: scale(1.03) !important;
}

/* Zoom Hint Icon Overlay */
.sozo-media-zoom-hint {
  position: absolute !important;
  top: 10px !important;
  right: 10px !important;
  width: 32px !important;
  height: 32px !important;
  background: rgba(255, 255, 255, 0.85) !important;
  backdrop-filter: blur(4px) !important;
  border-radius: 50% !important;
  color: #1A2080 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  opacity: 0 !important;
  transform: scale(0.85) !important;
  transition: all 0.25s ease !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.12) !important;
}

.sozo-promo-card__media:hover .sozo-media-zoom-hint {
  opacity: 1 !important;
  transform: scale(1) !important;
}

/* Card Button Action */
.sozo-promo-card__action {
  padding: 16px 20px 20px !important;
  background: #FFFFFF !important;
  margin-top: auto !important;
}

.sozo-btn-cta {
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 100% !important;
  height: 46px !important;
  background-color: #1A2080 !important;
  color: #FFFFFF !important;
  font-family: var(--sozo-font) !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  text-decoration: none !important;
  border-radius: 999px !important;
  border: none !important;
  transition: background-color 0.2s ease, transform 0.15s ease !important;
  box-sizing: border-box !important;
}

.sozo-btn-cta:hover {
  background-color: #151A6D !important;
  color: #FFFFFF !important;
}

.sozo-btn-cta:active {
  transform: scale(0.98) !important;
}

/* Panah Navigasi Carousel */
.sozo-carousel-arrow {
  position: absolute !important;
  top: 50% !important;
  transform: translateY(-50%) !important;
  width: 44px !important;
  height: 44px !important;
  background: #FFFFFF !important;
  border: 1px solid #DFDBD4 !important;
  border-radius: 50% !important;
  color: #1A2080 !important;
  box-shadow: 0 4px 14px rgba(23, 23, 21, 0.12) !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer !important;
  z-index: 5 !important;
  transition: all 0.25s ease !important;
  padding: 0 !important;
}

.sozo-carousel-arrow:hover {
  background: #1A2080 !important;
  color: #FFFFFF !important;
  border-color: #1A2080 !important;
}

.sozo-carousel-arrow--prev {
  left: -18px !important;
}

.sozo-carousel-arrow--next {
  right: -18px !important;
}

.sozo-carousel-arrow.is-disabled {
  opacity: 0.25 !important;
  pointer-events: none !important;
}

/* Dots Paginasi */
.sozo-carousel-dots {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 8px !important;
  margin-top: 24px !important;
}

.sozo-dot {
  width: 7px !important;
  height: 7px !important;
  background-color: #DFDBD4 !important;
  border-radius: 50% !important;
  border: none !important;
  padding: 0 !important;
  cursor: pointer !important;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.sozo-dot.is-active {
  width: 28px !important;
  height: 7px !important;
  border-radius: 999px !important;
  background-color: #1A2080 !important;
}

/* ========================================================
   LIGHTBOX MURNI GAMBAR (SOZO DESIGN SYSTEM V1)
======================================================== */
.sozo-lightbox-backdrop {
  position: fixed !important;
  inset: 0 !important;
  background-color: rgba(15, 18, 38, 0.88) !important; /* Tint lembut Resolution Blue pekat */
  backdrop-filter: blur(8px) !important;
  -webkit-backdrop-filter: blur(8px) !important;
  z-index: 9999999 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 24px !important;
  opacity: 0 !important;
  visibility: hidden !important;
  transition: opacity 0.25s ease, visibility 0.25s ease !important;
  box-sizing: border-box !important;
}

.sozo-lightbox-backdrop.is-open {
  opacity: 1 !important;
  visibility: visible !important;
}

.sozo-lightbox-container {
  position: relative !important;
  max-width: 90vw !important;
  max-height: 90vh !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  transform: scale(0.94) !important;
  transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.sozo-lightbox-backdrop.is-open .sozo-lightbox-container {
  transform: scale(1) !important;
}

/* Tombol Tutup Floating */
.sozo-lightbox-close {
  position: absolute !important;
  top: -18px !important;
  right: -18px !important;
  width: 40px !important;
  height: 40px !important;
  background: #FFFFFF !important;
  border: 1px solid #DFDBD4 !important;
  border-radius: 50% !important;
  color: #1A2080 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer !important;
  z-index: 10 !important;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2) !important;
  transition: all 0.2s ease !important;
  padding: 0 !important;
}

.sozo-lightbox-close:hover {
  background: #1A2080 !important;
  color: #FFFFFF !important;
  transform: scale(1.08) !important;
}

/* Wrapper Gambar & Gambar Lightbox */
.sozo-lightbox-media {
  background: #FFFFFF !important;
  border-radius: 16px !important;
  overflow: hidden !important;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35) !important;
  line-height: 0 !important;
}

.sozo-lightbox-media img {
  display: block !important;
  max-width: min(86vw, 1080px) !important;
  max-height: 84vh !important;
  width: auto !important;
  height: auto !important;
  object-fit: contain !important;
  border-radius: 16px !important;
}

/* Responsif Mobile & Tablet */
@media (max-width: 1024px) {
  .sozo-promo-card {
    flex: 0 0 calc((100% - 20px) / 2) !important;
  }
}

@media (max-width: 768px) {
  .sozo-promo-header {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 12px !important;
  }
  
  .sozo-promo-card {
    flex: 0 0 86% !important;
  }

  .sozo-carousel-arrow {
    display: none !important;
  }

  .sozo-lightbox-close {
    top: -14px !important;
    right: -10px !important;
    width: 36px !important;
    height: 36px !important;
  }
}
</style>

<script>
(function() {
  function initSozoPromo() {
    const root = document.getElementById('sozoPromoSection');
    const lightbox = document.getElementById('sozoLightboxModal');
    if (!root || !lightbox) return;

    const track = root.querySelector('.sozo-carousel-track');
    const cards = root.querySelectorAll('.sozo-promo-card');
    const prevBtn = root.querySelector('.sozo-carousel-arrow--prev');
    const nextBtn = root.querySelector('.sozo-carousel-arrow--next');
    const dotsContainer = root.querySelector('#sozoCarouselDots');

    const lightboxClose = document.getElementById('sozoLightboxClose');
    const lightboxImg = document.getElementById('sozoLightboxImg');

    if (!track || !cards.length) return;

    /* 1. Carousel Scroll & Pagination */
    function getCardWidth() {
      const card = cards[0];
      const gap = 20;
      return card.offsetWidth + gap;
    }

    function createDots() {
      dotsContainer.innerHTML = '';
      const maxScroll = track.scrollWidth - track.clientWidth;
      if (maxScroll <= 10) return;

      const visibleCards = Math.round(track.clientWidth / getCardWidth()) || 1;
      const totalSteps = Math.max(2, cards.length - visibleCards + 1);

      for (let i = 0; i < totalSteps; i++) {
        const dot = document.createElement('button');
        dot.className = 'sozo-dot' + (i === 0 ? ' is-active' : '');
        dot.setAttribute('aria-label', 'Lihat slide ' + (i + 1));
        dot.addEventListener('click', function() {
          const target = (maxScroll / (totalSteps - 1)) * i;
          track.scrollTo({ left: target, behavior: 'smooth' });
        });
        dotsContainer.appendChild(dot);
      }
    }

    function updateActiveState() {
      const maxScroll = track.scrollWidth - track.clientWidth;
      const currentScroll = track.scrollLeft;
      const dots = dotsContainer.querySelectorAll('.sozo-dot');

      if (maxScroll > 10 && dots.length > 0) {
        const progress = Math.min(Math.max(currentScroll / maxScroll, 0), 1);
        const activeIdx = Math.round(progress * (dots.length - 1));

        dots.forEach((dot, idx) => {
          dot.classList.toggle('is-active', idx === activeIdx);
        });
      }

      if (prevBtn && nextBtn) {
        prevBtn.classList.toggle('is-disabled', currentScroll <= 5);
        nextBtn.classList.toggle('is-disabled', currentScroll >= maxScroll - 5);
      }
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function() {
        track.scrollBy({ left: -getCardWidth(), behavior: 'smooth' });
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        track.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
      });
    }

    let isScrolling = false;
    track.addEventListener('scroll', function() {
      if (!isScrolling) {
        window.requestAnimationFrame(function() {
          updateActiveState();
          isScrolling = false;
        });
        isScrolling = true;
      }
    });

    window.addEventListener('resize', function() {
      createDots();
      updateActiveState();
    });

    createDots();
    updateActiveState();

    /* 2. Lightbox Murni Gambar */
    function openLightbox(imgUrl, imgAlt) {
      lightboxImg.src = imgUrl;
      lightboxImg.alt = imgAlt || 'Preview Promo SOZO';
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden'; // Nonaktifkan scroll halaman utama saat popup aktif
    }

    function closeLightbox() {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      setTimeout(() => {
        lightboxImg.src = '';
      }, 250);
    }

    // Klik gambar kartu untuk membuka Lightbox
    cards.forEach(card => {
      const media = card.querySelector('.sozo-promo-card__media');
      const img = media ? media.querySelector('img') : null;
      if (media && img) {
        media.addEventListener('click', () => openLightbox(img.src, img.alt));
        media.addEventListener('keydown', (e) => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            openLightbox(img.src, img.alt);
          }
        });
      }
    });

    // Tombol close (X)
    if (lightboxClose) {
      lightboxClose.addEventListener('click', closeLightbox);
    }

    // Klik backdrop/area gelap luar untuk menutup
    lightbox.addEventListener('click', function(e) {
      if (e.target === lightbox || e.target.classList.contains('sozo-lightbox-container')) {
        closeLightbox();
      }
    });

    // Tekan ESC pada keyboard untuk menutup
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
        closeLightbox();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSozoPromo);
  } else {
    initSozoPromo();
  }
})();
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- ==================== SECTION DOKTER ==================== -->
<style>
  .sozo-doc2,
  .sozo-doc2 * {
    box-sizing: border-box !important;
    font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  }

  .sozo-doc2 {
    --doc-navy: #1A2080;
    --doc-text: #555550;
    width: 100% !important;
    padding: 80px 32px !important;
    background: #FFFFFF !important;
    color: var(--doc-text) !important;
  }

  .sozo-doc2__inner {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto !important;
    grid-template-areas:
      "head more"
      "list list" !important;
    align-items: end !important;
    column-gap: 40px !important;
    row-gap: 36px !important;
    max-width: 1200px !important;
    margin: 0 auto !important;
  }

  .sozo-doc2__head {
    grid-area: head !important;
  }

  .sozo-doc2__title {
    margin: 0 0 12px 0 !important;
    padding: 0 !important;
    max-width: 20ch !important;
    font-size: clamp(26px, 2.6vw, 34px) !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    letter-spacing: -0.02em !important;
    text-align: left !important;
    text-transform: none !important;
    color: var(--doc-navy) !important;
    text-wrap: balance;
  }

  .sozo-doc2__desc {
    margin: 0 !important;
    padding: 0 !important;
    max-width: 52ch !important;
    font-size: 16px !important;
    font-weight: 400 !important;
    line-height: 1.65 !important;
    text-align: left !important;
    color: var(--doc-text) !important;
    text-wrap: pretty;
  }

  .sozo-doc2__more {
    grid-area: more !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 48px !important;
    padding: 0 26px !important;
    border: 1.5px solid var(--doc-navy) !important;
    border-radius: 999px !important;
    background: transparent !important;
    color: var(--doc-navy) !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    text-decoration: none !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
  }

  .sozo-doc2__more:hover {
    background: var(--doc-navy) !important;
    color: #FFFFFF !important;
  }

  .sozo-doc2__list {
    grid-area: list !important;
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 32px !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  .sozo-doc2__item {
    position: relative !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
  }

  .sozo-doc2__photo {
    aspect-ratio: 1 / 1 !important;
    margin: 0 0 20px 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background: #E9E8F0 !important;
  }

  .sozo-doc2__photo img {
    display: block !important;
    width: 100% !important;
    max-width: none !important;
    height: 100% !important;
    margin: 0 !important;
    border-radius: 0 !important;
    object-fit: cover !important;
    object-position: center top !important;
  }

  .sozo-doc2__name {
    margin: 0 0 2px 0 !important;
    padding: 0 !important;
    font-size: 19px !important;
    font-weight: 600 !important;
    line-height: 1.35 !important;
    letter-spacing: -0.01em !important;
    text-align: left !important;
    text-transform: none !important;
    color: var(--doc-navy) !important;
  }

  .sozo-doc2__name a {
    color: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    text-decoration: none !important;
  }

  /* Seluruh kartu bisa diketuk lewat satu link di nama */
  .sozo-doc2__name a::after {
    content: "" !important;
    position: absolute !important;
    inset: 0 !important;
    border-radius: 16px !important;
  }

  .sozo-doc2__item:hover .sozo-doc2__name a {
    text-decoration: underline !important;
    text-decoration-thickness: 1.5px !important;
    text-underline-offset: 4px !important;
  }

  .sozo-doc2__name a:focus-visible {
    outline: none !important;
  }

  .sozo-doc2__name a:focus-visible::after,
  .sozo-doc2__more:focus-visible {
    outline: 2px solid var(--doc-navy) !important;
    outline-offset: 4px !important;
  }

  .sozo-doc2__role,
  .sozo-doc2__skill,
  .sozo-doc2__str {
    margin: 0 !important;
    padding: 0 !important;
    font-size: 15px !important;
    font-weight: 400 !important;
    line-height: 1.6 !important;
    text-align: left !important;
    color: var(--doc-text) !important;
  }

  .sozo-doc2__role {
    font-weight: 500 !important;
    color: #2B2B29 !important;
  }

  .sozo-doc2__skill {
    margin-top: 10px !important;
    text-wrap: pretty;
  }

  .sozo-doc2__str {
    margin-top: 4px !important;
    font-size: 13px !important;
    font-variant-numeric: tabular-nums !important;
    color: #6B6B66 !important;
  }

  @media (max-width: 1024px) {
    .sozo-doc2__list {
      gap: 20px !important;
    }

    .sozo-doc2__name {
      font-size: 17px !important;
    }

    .sozo-doc2__role,
    .sozo-doc2__skill {
      font-size: 14px !important;
    }
  }

  @media (max-width: 768px) {
    .sozo-doc2 {
      padding: 28px 16px !important;
    }

    .sozo-doc2__inner {
      grid-template-columns: minmax(0, 1fr) !important;
      grid-template-areas:
        "head"
        "list"
        "more" !important;
      row-gap: 16px !important;
    }

    .sozo-doc2__title {
      margin-bottom: 8px !important;
      max-width: none !important;
      font-size: 22px !important;
    }

    .sozo-doc2__desc {
      font-size: 14px !important;
      line-height: 1.6 !important;
    }

    /* Slider geser: kartu berikutnya sengaja mengintip di tepi kanan */
    .sozo-doc2__list {
      display: flex !important;
      gap: 14px !important;
      margin: 0 -16px !important;
      padding: 0 16px !important;
      overflow-x: auto !important;
      overflow-y: hidden !important;
      scroll-snap-type: x mandatory !important;
      scroll-padding-left: 16px !important;
      -webkit-overflow-scrolling: touch !important;
      scrollbar-width: none !important;
    }

    .sozo-doc2__list::-webkit-scrollbar {
      display: none !important;
    }

    .sozo-doc2__item {
      flex: 0 0 72% !important;
      max-width: 300px !important;
      scroll-snap-align: start !important;
    }

    .sozo-doc2__photo {
      margin-bottom: 14px !important;
      border-radius: 14px !important;
    }

    .sozo-doc2__name {
      font-size: 16px !important;
    }

    .sozo-doc2__name a:focus-visible::after {
      outline-offset: -2px !important;
    }

    .sozo-doc2__skill {
      margin-top: 6px !important;
    }

    .sozo-doc2__str {
      margin-top: 4px !important;
      font-size: 12.5px !important;
    }

    .sozo-doc2__more {
      margin-top: 4px !important;
    }
  }
</style>

<section class="sozo-doc2" aria-labelledby="sozoDocTitle">
  <div class="sozo-doc2__inner">
    <div class="sozo-doc2__head">
      <h2 class="sozo-doc2__title" id="sozoDocTitle">Ditangani Langsung Oleh Dokter Berpengalaman</h2>
      <p class="sozo-doc2__desc">Kenalan dulu dengan dokter komite Sozo. Pendidikan dan pengalamannya bisa kamu baca di profil masing-masing.</p>
    </div>

    <ul class="sozo-doc2__list">
      <li class="sozo-doc2__item">
        <div class="sozo-doc2__photo">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr-eli.webp" alt="dr. Elisabeth Ryan, Sp.D.V.E" width="1024" height="1024" loading="lazy" decoding="async">
        </div>
        <div>
          <h3 class="sozo-doc2__name"><a href="https://sozoskinclinic.com/tim-dokter-sozo-skin/elisabeth-ryan/">dr. Elisabeth Ryan, Sp.D.V.E</a></h3>
          <p class="sozo-doc2__role">Dermatologi &amp; Estetika</p>
          <p class="sozo-doc2__skill">Keahlian: Trikoskopi, Bedah Kulit &amp; Estetika</p>
          <p class="sozo-doc2__str">STR UI00001652595312</p>
        </div>
      </li>
      <li class="sozo-doc2__item">
        <div class="sozo-doc2__photo">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr.-Gesha-Kautzar-Putri-M.Biomed-AAM.webp" alt="dr. Gesha Kautzar Putri, M.Biomed (AAM)" width="1024" height="1024" loading="lazy" decoding="async">
        </div>
        <div>
          <h3 class="sozo-doc2__name"><a href="https://sozoskinclinic.com/tim-dokter-sozo-skin/gesha-kautzar-putri/">dr. Gesha Kautzar P, M.Biomed</a></h3>
          <p class="sozo-doc2__role">Anti-Aging &amp; Estetika</p>
          <p class="sozo-doc2__skill">Keahlian: Threadlift &amp; Laser</p>
          <p class="sozo-doc2__str">STR KT00000123255767</p>
        </div>
      </li>
      <li class="sozo-doc2__item">
        <div class="sozo-doc2__photo">
          <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/07/dr.-Audi-Sugiharto-Sp.D.V.E.webp" alt="dr. Audi Sugiharto, Sp.D.V.E" width="1024" height="1024" loading="lazy" decoding="async">
        </div>
        <div>
          <h3 class="sozo-doc2__name"><a href="https://sozoskinclinic.com/tim-dokter-sozo-skin/audi-sugiharto/">dr. Audi Sugiharto, Sp.D.V.E</a></h3>
          <p class="sozo-doc2__role">Dermatologi &amp; Estetika</p>
          <p class="sozo-doc2__skill">Keahlian: Bedah Kulit &amp; Bedah Kecantikan</p>
          <p class="sozo-doc2__str">STR VP00000073538568</p>
        </div>
      </li>
    </ul>

    <a class="sozo-doc2__more" href="https://sozoskinclinic.com/tim-dokter-sozo-skin/">Lihat Semua Dokter</a>
  </div>
</section>

<!-- SYSTEM PRELOAD FONTAWESOME (Menghindari Render-Blocking CSS) -->
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>

<!-- ==================== SECTION KEUNGGULAN + ANGKA ==================== -->
<style>
  .sozo-why2,
  .sozo-why2 * {
    box-sizing: border-box !important;
  }

  .sozo-why2 {
    --why-navy: #1A2080;
    --why-text: #555550;
    --why-line: #DFDBD4;
    width: 100% !important;
    padding: 80px 32px !important;
    background: #FAF8F5 !important;
    border-top: 1px solid #ECE8E2 !important;
    font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    color: var(--why-text) !important;
  }

  .sozo-why2__grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    grid-template-rows: auto auto 1fr !important;
    grid-template-areas:
      "media head"
      "media list"
      "media cta"
      "stats stats" !important;
    column-gap: 64px !important;
    max-width: 1200px !important;
    margin: 0 auto !important;
  }

  .sozo-why2__media {
    grid-area: media !important;
    min-height: 480px !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    position: relative !important;
  }

  .sozo-why2__media img {
    position: absolute !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center 35% !important;
    display: block !important;
  }

  .sozo-why2__head {
    grid-area: head !important;
    margin: 0 0 12px 0 !important;
  }

  .sozo-why2__desc {
    margin: 0 !important;
    padding: 0 !important;
    max-width: 52ch !important;
    font-family: inherit !important;
    font-size: 16px !important;
    font-weight: 400 !important;
    line-height: 1.65 !important;
    color: var(--why-text) !important;
    text-wrap: pretty;
  }

  .sozo-why2__title {
    margin: 0 0 12px 0 !important;
    padding: 0 !important;
    font-family: inherit !important;
    font-size: clamp(26px, 2.6vw, 34px) !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    letter-spacing: -0.02em !important;
    color: var(--why-navy) !important;
    text-wrap: balance;
  }

  .sozo-why2__list {
    grid-area: list !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  .sozo-why2__item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 18px !important;
    margin: 0 !important;
    padding: 18px 0 !important;
    border-bottom: 1px solid var(--why-line) !important;
    list-style: none !important;
  }

  .sozo-why2__item svg {
    flex: none !important;
    width: 26px !important;
    height: 26px !important;
    margin-top: 1px !important;
    fill: none !important;
    stroke: var(--why-navy) !important;
    stroke-width: 1.7 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
  }

  .sozo-why2__item strong {
    display: block !important;
    margin: 0 0 2px 0 !important;
    font-size: 17px !important;
    font-weight: 600 !important;
    line-height: 1.4 !important;
    color: var(--why-navy) !important;
  }

  .sozo-why2__item span {
    display: block !important;
    font-size: 15px !important;
    line-height: 1.55 !important;
    color: var(--why-text) !important;
  }

  .sozo-why2__cta {
    grid-area: cta !important;
    align-self: start !important;
    justify-self: start !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 48px !important;
    margin-top: 28px !important;
    padding: 0 28px !important;
    border-radius: 999px !important;
    background: var(--why-navy) !important;
    color: #FFFFFF !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    text-decoration: none !important;
    transition: background-color 0.2s ease !important;
  }

  .sozo-why2__cta:hover {
    background: #151A6D !important;
  }

  .sozo-why2__cta:focus-visible {
    outline: 2px solid var(--why-navy) !important;
    outline-offset: 3px !important;
  }

  .sozo-why2__stats {
    grid-area: stats !important;
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    margin: 56px 0 0 0 !important;
    padding: 0 !important;
  }

  .sozo-why2__stat {
    display: flex !important;
    flex-direction: column-reverse !important;
    margin: 0 !important;
    padding: 4px 12px !important;
    text-align: center !important;
  }

  .sozo-why2__stat + .sozo-why2__stat {
    border-left: 1px solid var(--why-line) !important;
  }

  .sozo-why2__stat dt {
    margin: 0 !important;
    font-size: 15px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
    color: var(--why-text) !important;
  }

  .sozo-why2__stat dd {
    margin: 0 !important;
    font-size: clamp(36px, 4vw, 52px) !important;
    font-weight: 700 !important;
    line-height: 1.15 !important;
    letter-spacing: -0.02em !important;
    font-variant-numeric: tabular-nums !important;
    color: var(--why-navy) !important;
  }

  @media (max-width: 1024px) {
    .sozo-why2__grid {
      grid-template-areas:
        "head head"
        "media list"
        "media cta"
        "stats stats" !important;
      column-gap: 36px !important;
    }

    .sozo-why2__head {
      margin-bottom: 28px !important;
    }

    .sozo-why2__item:first-child {
      padding-top: 0 !important;
    }

    /* Foto persegi supaya ketiga wajah tetap utuh */
    .sozo-why2__media {
      align-self: start !important;
      min-height: 0 !important;
      aspect-ratio: 1 / 1 !important;
    }
  }

  @media (max-width: 768px) {
    .sozo-why2 {
      padding: 28px 16px !important;
    }

    .sozo-why2__grid {
      grid-template-columns: minmax(0, 1fr) !important;
      grid-template-rows: none !important;
      grid-template-areas:
        "head"
        "media"
        "stats"
        "list"
        "cta" !important;
    }

    .sozo-why2__head {
      margin-bottom: 20px !important;
    }

    .sozo-why2__title {
      margin-bottom: 8px !important;
      font-size: 22px !important;
    }

    .sozo-why2__desc {
      font-size: 14px !important;
      line-height: 1.6 !important;
    }

    .sozo-why2__media {
      min-height: 0 !important;
      aspect-ratio: 4 / 3 !important;
      border-radius: 16px !important;
    }

    .sozo-why2__media img {
      object-position: center 30% !important;
    }

    .sozo-why2__stats {
      grid-template-columns: 1fr 1.6fr 1fr !important;
      margin: 20px 0 8px 0 !important;
    }

    .sozo-why2__stat {
      padding: 2px 4px !important;
    }

    .sozo-why2__stat dd {
      font-size: clamp(21px, 6.2vw, 30px) !important;
    }

    .sozo-why2__stat dt {
      font-size: 13px !important;
    }

    .sozo-why2__item {
      gap: 14px !important;
      padding: 14px 0 !important;
    }

    .sozo-why2__item:first-child {
      padding-top: 14px !important;
    }

    .sozo-why2__item:last-child {
      border-bottom: none !important;
    }

    .sozo-why2__item svg {
      width: 24px !important;
      height: 24px !important;
    }

    .sozo-why2__item strong {
      font-size: 15px !important;
    }

    .sozo-why2__item span {
      font-size: 13.5px !important;
    }

    .sozo-why2__cta {
      justify-self: stretch !important;
      margin-top: 12px !important;
    }
  }
</style>

<section class="sozo-why2" aria-labelledby="sozoWhyTitle">
  <div class="sozo-why2__grid">
    <div class="sozo-why2__head">
      <h2 class="sozo-why2__title" id="sozoWhyTitle">Keunggulan Sozo Dibanding Beauty Clinic Lain</h2>
      <p class="sozo-why2__desc">Kami berkomitmen memberi perawatan yang aman dan tepercaya, supaya pesona alamimu makin terpancar.</p>
    </div>

    <div class="sozo-why2__media">
      <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2024/03/tim-klinik-kecantikan-terdekat-sozo-skin-clinic-1024x1024.jpg.webp" alt="Tim dokter dan perawat Sozo Skin Clinic" width="1024" height="1024" loading="lazy" decoding="async">
    </div>

    <dl class="sozo-why2__stats">
      <div class="sozo-why2__stat"><dt>Dokter</dt><dd>100+</dd></div>
      <div class="sozo-why2__stat"><dt>Pasien</dt><dd>500.000+</dd></div>
      <div class="sozo-why2__stat"><dt>Cabang</dt><dd>85+</dd></div>
    </dl>

    <ul class="sozo-why2__list">
      <li class="sozo-why2__item">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3v5a5 5 0 0 0 10 0V3"/><path d="M4 3h2M14 3h2"/><path d="M10 13v3a5 5 0 0 0 10 0v-2"/><circle cx="20" cy="12" r="2"/></svg>
        <div><strong>Ditangani dokter</strong><span>Perawatanmu dipegang dokter berpengalaman.</span></div>
      </li>
      <li class="sozo-why2__item">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 10a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 14.286V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/><path d="M20 9a2 2 0 0 1 2 2v10.286a.71.71 0 0 1-1.212.502l-2.202-2.202A2 2 0 0 0 17.172 19H10a2 2 0 0 1-2-2v-1"/></svg>
        <div><strong>Konsultasi dokter gratis</strong><span>Tanya dulu soal kulitmu sebelum pilih treatment.</span></div>
      </li>
      <li class="sozo-why2__item">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 13.5l-7 7a2 2 0 0 1-2.8 0L3 12.8V4a1 1 0 0 1 1-1h8.8l7.7 7.7a2 2 0 0 1 0 2.8z"/><circle cx="8" cy="8" r="1.4"/></svg>
        <div><strong>Harga terjangkau</strong><span>Promo treatment mulai dari 199rb.</span></div>
      </li>
      <li class="sozo-why2__item">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.5s7.5-6.4 7.5-12a7.5 7.5 0 0 0-15 0c0 5.600 7.500 12 7.500 12z"/><circle cx="12" cy="9.500" r="2.700"/></svg>
        <div><strong>Dekat dari rumahmu</strong><span>85+ klinik tersebar di 30+ kota.</span></div>
      </li>
    </ul>

    <a class="sozo-why2__cta" href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic">Konsultasi Gratis</a>
  </div>
</section>

<style>
/* ===== PAYLATER INFINITE SLIDER ===== */
.paylater-wrapper {
  width: 100% !important;
  padding: 52px 0 !important;
  background: #FAF8F5 !important;
  border-top: 1px solid #ECE8E2 !important;
  border-bottom: 1px solid #ECE8E2 !important;
  overflow: hidden !important;
  box-sizing: border-box !important;
  font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

.paylater-title {
  color: #1A2080 !important;
  font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  font-size: clamp(22px, 2.5vw, 28px) !important;
  font-weight: 700 !important;
  letter-spacing: -0.02em !important;
  line-height: 1.3 !important;
  text-align: center !important;
  margin: 0 0 32px 0 !important;
  padding: 0 20px !important;
}

.paylater-slider {
  width: 100% !important;
  max-width: 1200px !important;
  margin: 0 auto !important;
  overflow: hidden !important;
  position: relative !important;
  cursor: grab !important;
  user-select: none !important;
  -webkit-user-select: none !important;
}

.paylater-slider:active {
  cursor: grabbing !important;
}

/* Fade Edge Mask */
.paylater-slider::before,
.paylater-slider::after {
  content: '' !important;
  position: absolute !important;
  top: 0 !important;
  bottom: 0 !important;
  width: 100px !important;
  z-index: 2 !important;
  pointer-events: none !important;
}

.paylater-slider::before {
  left: 0 !important;
  background: linear-gradient(to right, rgba(250, 248, 245, 0.96), transparent) !important;
}

.paylater-slider::after {
  right: 0 !important;
  background: linear-gradient(to left, rgba(250, 248, 245, 0.96), transparent) !important;
}

.paylater-track {
  display: flex !important;
  gap: 20px !important; /* Jarak antar elemen dirapatkan */
  width: max-content !important;
  will-change: transform !important;
  align-items: center !important;
}

.paylater-item {
  flex: 0 0 210px !important; /* Lebar wadah diperramping agar tidak banyak ruang kosong */
  height: 130px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  padding: 0 5px !important;
  box-sizing: border-box !important;
  transition: transform 0.3s ease !important;
}

.paylater-item:hover {
  transform: scale(1.08) !important;
}

.paylater-item img {
  max-width: 100% !important;
  max-height: 110px !important; /* Ukuran gambar tetap besar */
  width: auto !important;
  height: auto !important;
  object-fit: contain !important;
  pointer-events: none !important;
  display: block !important;
  margin: 0 auto !important;
}

/* Responsive Tablet & Mobile */
@media (max-width: 768px) {
  .paylater-wrapper {
    padding: 40px 0 !important;
  }
  .paylater-title {
    font-size: 22px !important;
    margin-bottom: 24px !important;
  }
  .paylater-track {
    gap: 12px !important;
  }
  .paylater-item {
    flex: 0 0 150px !important;
    height: 90px !important;
  }
  .paylater-item img {
    max-height: 70px !important;
  }
  .paylater-slider::before,
  .paylater-slider::after {
    width: 40px !important;
  }
}
</style>

<!-- ===== HTML ===== -->
<div class="paylater-wrapper">
  <h2 class="paylater-title">Bayar Pakai Paylater, Cicilan 0%</h2>
  
  <div class="paylater-slider" id="paylaterSlider">
    <div class="paylater-track" id="paylaterTrack">
      
      <div class="paylater-item">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/logo-kredivo-scaled.webp" 
             alt="Kredivo" width="300" height="120" loading="lazy" decoding="async" />
      </div>
      
      <div class="paylater-item">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/logo-shopeepaylater-scaled.webp" 
             alt="Shopee PayLater" width="300" height="120" loading="lazy" decoding="async" />
      </div>
      
      <div class="paylater-item">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/logo-atome-scaled.webp" 
             alt="Atome" width="300" height="120" loading="lazy" decoding="async" />
      </div>
      
      <div class="paylater-item">
        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/logo-indodana-scaled.webp" 
             alt="Indodana" width="300" height="120" loading="lazy" decoding="async" />
      </div>

    </div>
  </div>
</div>

<script>
(function() {
  'use strict';

  const container = document.getElementById('paylaterSlider');
  const track = document.getElementById('paylaterTrack');
  if (!container || !track) return;

  const originalItems = Array.from(track.children);
  for (let i = 0; i < 3; i++) {
    originalItems.forEach(item => {
      const clone = item.cloneNode(true);
      track.appendChild(clone);
    });
  }

  let currentX = 0;
  let speed = 0.5; // Animasi berjalan santai
  let isDragging = false;
  let startX = 0;
  let dragStartX = 0;

  function getSingleSetWidth() {
    let width = 0;
    const gap = window.innerWidth <= 768 ? 12 : 20; 
    originalItems.forEach(item => {
      width += item.offsetWidth + gap;
    });
    return width;
  }

  let singleSetWidth = getSingleSetWidth();

  window.addEventListener('resize', () => {
    singleSetWidth = getSingleSetWidth();
  });

  function animate() {
    if (!isDragging) {
      currentX -= speed;
    }

    if (currentX <= -singleSetWidth) {
      currentX += singleSetWidth;
    } else if (currentX > 0) {
      currentX -= singleSetWidth;
    }

    track.style.transform = 'translateX(' + currentX + 'px)';
    requestAnimationFrame(animate);
  }

  function onStart(e) {
    isDragging = true;
    startX = e.pageX || (e.touches && e.touches[0].pageX);
    dragStartX = currentX;
  }

  function onMove(e) {
    if (!isDragging) return;
    const x = e.pageX || (e.touches && e.touches[0].pageX);
    const diff = x - startX;
    currentX = dragStartX + diff;
  }

  function onEnd() {
    isDragging = false;
  }

  container.addEventListener('mousedown', onStart);
  window.addEventListener('mousemove', onMove);
  window.addEventListener('mouseup', onEnd);

  container.addEventListener('touchstart', onStart, { passive: true });
  window.addEventListener('touchmove', onMove, { passive: true });
  window.addEventListener('touchend', onEnd);

  animate();
})();
</script>
<?php echo custom_siloam_blog_shortcode(array()); ?>
<style>
    /* Section FAQ Sozo Hair */
    .sozo-faq-wrapper {
        padding: 64px 20px 110px 20px;
        font-family: 'Poppins', sans-serif;
        max-width: 900px;
        margin: 0 auto;
        background-color: #ffffff;
    }

    .sozo-faq-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .sozo-faq-kicker {
        display: block;
        color: #1A2080;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .sozo-faq-header h2 {
        color: #1A2080;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .sozo-faq-header p {
        color: #555e7d;
        font-size: 16px;
    }

    /* Accordion Styling */
    .sozo-faq-item {
        margin-bottom: 14px;
        border: 1px solid #DFDBD4;
        border-radius: 16px;
        overflow: hidden;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .sozo-faq-question {
        padding: 20px 25px;
        background: #ffffff;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.3s ease;
    }

    .sozo-faq-question h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1A2080;
        line-height: 1.4;
        padding-right: 20px;
    }

    .sozo-faq-icon {
        width: 20px;
        height: 20px;
        position: relative;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    .sozo-faq-icon::before,
    .sozo-faq-icon::after {
        content: '';
        position: absolute;
        background-color: #1A2080;
        transition: background-color 0.3s ease;
    }

    /* Horizontal line */
    .sozo-faq-icon::before {
        width: 100%;
        height: 2px;
        top: 50%;
        left: 0;
        transform: translateY(-50%);
    }

    /* Vertical line */
    .sozo-faq-icon::after {
        width: 2px;
        height: 100%;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
    }

    .sozo-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #FAF8F5;
    }

    .sozo-faq-answer-inner {
        padding: 0 25px 25px 25px;
        color: #555e7d;
        font-size: 14px;
        line-height: 1.7;
    }

    /* Format teks dalam jawaban */
    .sozo-faq-answer-inner h3 {
        font-size: 16px;
        color: #1A2080;
        margin-top: 0;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .sozo-faq-answer-inner p {
        margin-top: 0;
        margin-bottom: 12px;
    }

    .sozo-faq-answer-inner p:last-child {
        margin-bottom: 0;
    }

    .sozo-faq-answer-inner ul,
    .sozo-faq-answer-inner ol {
        margin-top: 0;
        margin-bottom: 15px;
        padding-left: 20px;
    }

    .sozo-faq-answer-inner li {
        margin-bottom: 8px;
    }
    
    .sozo-faq-answer-inner a {
        color: #1A2080;
        text-decoration: none;
        font-weight: 600;
    }
    
    .sozo-faq-answer-inner a:hover {
        text-decoration: underline;
    }

    /* Active State */
    .sozo-faq-item.active {
        border-color: #1A2080;
        box-shadow: 0 10px 25px rgba(26, 32, 128, 0.05);
    }

    .sozo-faq-item.active .sozo-faq-icon {
        transform: rotate(45deg);
    }

    /* Responsive Design */
    @media (max-width: 767px) {
        .sozo-faq-header h2 { font-size: 26px; }
        .sozo-faq-wrapper { padding: 50px 20px; }
        .sozo-faq-question h3 { font-size: 15px; }
        .sozo-faq-answer-inner h3 { font-size: 15px; }
    }
</style>

<section class="sozo-faq-wrapper">
    <div class="sozo-faq-header">
        <span class="sozo-faq-kicker">FAQ</span>
        <h2>Sozo Beauty Clinic Terbaik dengan Harga Terjangkau</h2>
        <p>Mau perawatan hemat tapi efektif? Daftar dan reservasi ke Sozo Skin Clinic terdekat sekarang!</p>
    </div>

    <div class="sozo-faq-container">
        
        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apa itu Sozo Skin Clinic?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Sozo Skin Clinic merupakan klinik kecantikan terdekat</h3>
                    <p>Berdiri sejak tahun 2022, dengan memberikan perawatan wajah dan kulit sesuai dengan kebutuhan anda. Sebagai klinik kecantikan, Sozo Skin Clinic menyediakan beragam pilihan beauty treatment dengan teknologi terkini untuk memberikan perawatan kulit dan wajah yang maksimal.</p>
                    <p>Dengan bekerjasama dengan dokter kecantikan yang berpengalaman serta peralatan dengan teknologi terkini, klinik kecantikan ini mampu menciptakan pengalaman terbaik untuk perawatan dan kulit wajah anda.</p>
                    <p>With harga perawatan yang terjangkau, Anda mampu mendapatkan wajah dan kulit sesuai keingin anda di Sozo Skin Clinic!</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Mengapa memilih klinik kecantikan Sozo Skin Clinic?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Klinik Kecantikan Terdekat dari Lokasi Anda</h3>
                    <p>Sozo Skin Clinic memilih lokasi klinik kecantikan yang dekat dengan tempat tinggal Anda, dapat memberikan kemudahan bagi anda untuk melakukan perawatan wajah dan kulit.</p>
                    <p>Saat ini Sozo Skin Clinic memiliki 60 cabang yang tersebar di berbagai kota besar di Indonesia, dan akan terus bertambah. Di wilayah Jabodetabek misalnya, jangkauan kami mencakup <a href="https://sozoskinclinic.com/lokasi/jakarta/">klinik kecantikan jakarta</a>, <a href="https://sozoskinclinic.com/lokasi/tangerang/">klinik kecantikan tangerang</a>, <a href="https://sozoskinclinic.com/lokasi/bekasi/">klinik kecantikan bekasi</a>, and <a href="https://sozoskinclinic.com/lokasi/depok/">klinik kecantikan depok</a>.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apa saja layanan yang ditawarkan di Sozo Skin Clinic?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Layanan di Klinik Kecantikan Terdekat dan Dokter Kecantikan Terdekat Sozo Skin Clinic</h3>
                    <p>Beberapa layanan utama yang tersedia meliputi:</p>
                    <ul>
                        <li><strong>Facial dan Perawatan Wajah:</strong> Rangkaian treatment dasar untuk menjaga kesehatan kulit. Termasuk Aquapure Facial untuk deep cleansing, melembapkan, serta mengangkat sel kulit mati agar tekstur kulit kembali halus dan sehat.</li>
                        <li><strong>Whitening dan Injeksi:</strong> Perawatan untuk mengatasi kulit kusam dari dalam. Kami menyediakan injeksi whitening dan immune glow injection atau juga dikenal sebagai <a href="https://sozoskinclinic.com/injectable-treatment/infus-whitening-treatment/infus-vitamin-c-immune-glow-injection/">infus vitamin c</a> untuk mencerahkan kulit wajah dan seluruh tubuh sekaligus meningkatkan daya tahan tubuh berkat kandungan antioksidannya.</li>
                        <li><strong>Skin Rejuvenation & Scar Treatment:</strong> Solusi bagi Anda yang memiliki masalah tekstur kulit atau bopeng bekas jerawat (acne scar). Kami menghadirkan <a href="https://sozoskinclinic.com/skin-treatment/scar-treatment/prp-treatment/">scar prp treatment</a> yang memanfaatkan plasma darah kaya trombosit untuk merangsang kolagen alami dan meregenerasi sel kulit baru.</li>
                        <li><strong>Slimming dan Pengurusan Tubuh:</strong> Program pengurusan badan dan pengurangan lemak lokal secara efektif tanpa bedah. Kami menggunakan teknologi seperti Cool Plus (pembekuan lemak) dan <a href="https://sozoskinclinic.com/hifu-treatment/">hifu treatment</a> untuk mengencangkan kulit yang kendur pasca-penurunan berat badan.</li>
                        <li><strong>Contouring Wajah (Filler & Threadlift):</strong> Prosedur estetika tanpa operasi untuk menyempurnakan bentuk wajah. Meliputi filler untuk menambah volume di area tertentu, hingga <a href="https://sozoskinclinic.com/injectable-treatment/threadlift-treatment/tanam-benang-hidung/">tanam benang hidung</a> untuk memberikan efek hidung yang lebih mancung dan proporsional secara instan.</li>
                        <li><strong>Teknologi Laser & Penghilang Bulu:</strong> Memanfaatkan teknologi IPL dan laser canggih untuk mengatasi hiperpigmentasi (flek hitam), peremajaan kulit, serta <a href="https://sozoskinclinic.com/hair-removal-treatment/laser-hair-removal-treatment/">laser hair removal</a> untuk menghilangkan bulu yang tidak diinginkan secara permanen, aman, dan tanpa rasa sakit.</li>
                        <li><strong>Perawatan Rambut & Kulit Kepala:</strong> Tidak hanya kulit wajah, kami juga memiliki program <a href="https://sozoskinclinic.com/hair-treatment/perawatan-rambut-rontok/">perawatan rambut rontok</a> yang ditujukan untuk menutrisi kulit kepala, memperkuat folikel, dan merangsang pertumbuhan rambut baru yang lebih lebat.</li>
                    </ul>
                    <p>Dengan bantuan Dokter Kecantikan Terdekat dan fasilitas Klinik Kecantikan Terdekat, Anda dapat mendapatkan pengalaman perawatan yang lebih profesional dan personal. Standar kualitas layanan dan kelengkapan treatment ini berlaku sama di seluruh cabang kami di Indonesia, hingga ke luar Pulau Jawa seperti <a href="https://sozoskinclinic.com/lokasi/medan/">klinik kecantikan medan</a> dan <a href="https://sozoskinclinic.com/lokasi/makassar/">klinik kecantikan makassar</a>.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apakah perawatan di Sozo Skin Clinic aman untuk semua jenis kulit?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Keamanan Perawatan di Klinik Kecantikan Terdekat</h3>
                    <p>Perawatan kecantikan di klinik kecantikan pasti aman untuk semua jenis kulit jika Anda memilih klinik yang tepat. Beberapa faktor penting untuk memastikan keamanan meliputi:</p>
                    <ol>
                        <li><strong>Izin Resmi:</strong> Pastikan klinik memiliki izin operasional resmi dari lembaga kesehatan, seperti BPOM dan Kementerian Kesehatan.</li>
                        <li><strong>Tenaga Ahli:</strong> Pilih klinik dengan Dokter Kecantikan Terdekat yang berpengalaman dan memiliki sertifikat profesional. Mereka harus dapat menjelaskan prosedur, manfaat, dan risiko.</li>
                        <li><strong>Sterilisasi & Produk:</strong> Peralatan harus steril, dan produk harus teruji secara dermatologis serta disetujui oleh lembaga kesehatan.</li>
                    </ol>
                    <p>Dengan memilih Klinik Kecantikan Terdekat yang memenuhi kriteria ini, Anda dapat yakin bahwa perawatan Anda aman dan efektif. Berkonsultasi dengan Dokter Kecantikan Terdekat sebelum perawatan juga sangat penting.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Keunggulan apa yang dimiliki Sozo Skin Clinic dibandingkan perawatan sendiri dirumah?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Keunggulan Klinik Kecantikan dan Dokter Kecantikan</h3>
                    <p>Klinik Kecantikan Terdekat pastinya menawarkan beberapa kelebihan dibandingkan perawatan sendiri di rumah, seperti:</p>
                    <ul>
                        <li>Dilayani oleh tenaga profesional yang berpengalaman luas dalam perawatan kulit dan kecantikan.</li>
                        <li>Konsultasi personal untuk memahami masalah kulit spesifik Anda dan memberikan solusi yang tepat.</li>
                        <li>Teknologi canggih seperti laser dan mesin kecantikan modern, yang memungkinkan perubahan kulit lebih cepat dan efektif.</li>
                        <li>Hasilnya jauh lebih signifikan dan terlihat dalam waktu singkat.</li>
                    </ul>
                    <p>Pastikan untuk mencari Beauty Clinic terdekat yang memiliki standar keamanan dan kualitas tinggi untuk mendapatkan manfaat perawatan kecantikan secara maksimal.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apakah dokter kecantikan di Sozo Skin Clinic bersertifikat dan berpengalaman?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Dokter Kecantikan Bersertifikat dan Berpengalaman</h3>
                    <p>Dokter kecantikan di klinik kecantikan Sozo Skin Clinic terdekat sudah pasti bersertifikat dan berpengalaman.</p>
                    <p>Kami menonjolkan tim dokter yang profesional dan terpercaya, yang memberikan perawatan kulit lengkap seperti anti-aging, pengencangan kulit, dan solusi berbagai masalah kulit secara efektif.</p>
                    <p>Memilih klinik kecantikan terdekat dengan reputasi baik memastikan perawatan yang aman dan hasil optimal.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apakah konsultasi di Sozo Skin Clinic harus membuat janji terlebih dulu?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Konsultasi di Klinik Kecantikan Terdekat: Cara Reservasi</h3>
                    <p>Membuat janji sebelum melakukan konsultasi di Klinik Kecantikan Terdekat sangat direkomendasikan. Proses ini memastikan bahwa dokter tersedia dan menghindari waktu tunggu yang lama. Reservasi di Sozo Skin Clinic dapat dilakukan dengan mudah dan cepat.</p>
                    <p>Anda dapat menghubungi kami melalui tombol “Reservasi Sekarang” yang tertera di website untuk menanyakan ketersediaan jadwal dan membuat reservasi untuk berkunjung.</p>
                    <p>Pilih treatment perawatan wajah dan kulit, cabang klinik kecantikan terdekat, setelah itu Anda dapat mengunjungi klinik kecantikan Sozo Skin Clinic sesuai pilihan Anda dan melakukan konsultasi pada kunjungan pertama.</p>
                    <p>Baik Anda merencanakan kunjungan ke <a href="https://sozoskinclinic.com/lokasi/bogor/">klinik kecantikan bogor</a>, <a href="https://sozoskinclinic.com/lokasi/bandung/">klinik kecantikan bandung</a>, maupun <a href="https://sozoskinclinic.com/lokasi/semarang/">klinik kecantikan semarang</a>, kami menyarankan Anda melakukan reservasi terlebih dahulu agar waktu tunggu lebih singkat pada kunjungan pertama.</p>
                    <p>Sebelum membuat jadwal reservasi pastikan Anda sudah memberikan informasi seperti nama lengkap dan nomor telepon yang terhubung dengan Whatsapp, agar tim kami dapat menghubungi Anda.</p>
                </div>
            </div>
        </div>

        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apakah terdapat promo atau diskon khusus untuk treatment di Sozo Skin Clinic?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Promo dan Diskon Khusus di Beauty Clinic Sozo</h3>
                    <p>Sozo Skin Clinic menyediakan promo dan diskon menarik untuk perawatan kulit dan wajah.</p>
                    <p>Mulai dari diskon hingga Rp100.000 untuk semua jenis perawatan, harga khusus mulai dari Rp199.000 di lebih dari 40 cabang di kota-kota besar, dan diskon khusus untuk reservasi pertama kali.</p>
                    <p>Para pelanggan juga dapat menikmati konsultasi dokter kecantikan secara gratis, metode pembayaran fleksibel, dan promo produk kecantikan.</p>
                    <p>Untuk mendapatkan update promo terbaru, pantau terus website atau media sosial Sozo Skin Clinic.</p>
                </div>
            </div>
        </div>
        
        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Apa saja tanda klinik kecantikan yang legal dan terpercaya?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Beauty Clinic yang Terpercaya dan Legal</h3>
                    <p>Berikut tanda-tanda klinik kecantikan yang dapat dipercaya:</p>
                    <ul>
                        <li><strong>Memiliki Izin Resmi dari Dinas Kesehatan.</strong> Klinik harus memiliki izin operasional, Surat Izin Praktik (SIP) dan Surat Tanda Registrasi (STR) dari dokter kecantikan yang berkompeten dan berlisensi.</li>
                        <li><strong>Dokter dan Tenaga Medis Profesional.</strong> Klinik menyediakan dokter kecantikan terdekat dan tenaga ahli bersertifikat yang menjalankan prosedur secara profesional dan sesuai standar keamanan.</li>
                        <li><strong>Transparansi Informasi dan Harga.</strong> Klinik legal memberikan informasi jelas tentang jenis perawatan dan harga yang wajar.</li>
                        <li><strong>Review dan Reputasi Positif.</strong> Klinik terpercaya memiliki ulasan positif dan rekam jejak baik dari pelanggan yang dapat dicek di Google Review atau media sosial.</li>
                        <li><strong>Penggunaan Produk Bersertifikat BPOM.</strong> Klinik menggunakan produk yang terdaftar di BPOM, menjamin keamanan bahan dan menghindari kosmetik atau obat abal-abal.</li>
                        <li><strong>Memenuhi Persyaratan Legalitas dan Operasional.</strong> Klinik harus memenuhi legalitas pendirian badan hukum, izin lingkungan, IMB, dan pengelolaan limbah medis sesuai ketentuan, serta diawasi oleh Dinas Kesehatan.</li>
                    </ul>
                    <p>Dengan memperhatikan tanda-tanda ini, Anda dapat memilih klinik kecantikan terdekat yang aman, legal, dan profesional, memastikan perawatan berkualitas tanpa risiko kesehatan.</p>
                </div>
            </div>
        </div>
        
        <div class="sozo-faq-item">
            <div class="sozo-faq-question" onclick="toggleFaq(this)">
                <h3>Di mana saja lokasi Sozo Skin Clinic?</h3>
                <div class="sozo-faq-icon"></div>
            </div>
            <div class="sozo-faq-answer">
                <div class="sozo-faq-answer-inner">
                    <h3>Temukan Lokasi Klinik Kecantikan Terdekat Sozo Skin Clinic</h3>
                    <p>Berikut adalah lokasi <a href="https://sozoskinclinic.com/lokasi/">Sozo Skin Clinic terdekat</a> yang bisa kamu temui. Jaringan cabang kami terus meluas untuk memfasilitasi kebutuhan perawatan kulit di berbagai daerah, termasuk area Jawa bagian tengah dan timur seperti <a href="https://sozoskinclinic.com/lokasi/jogja/">klinik kecantikan jogja</a>, <a href="https://sozoskinclinic.com/lokasi/surabaya/">klinik kecantikan surabaya</a>, dan <a href="https://sozoskinclinic.com/lokasi/malang/">klinik kecantikan malang</a>:</p>
                    <ul>
                        <li><strong>Jakarta Selatan:</strong> Arteri Pondok Indah, Mampang, Kemang, Tebet, Tebet Timur</li>
                        <li><strong>Jakarta Barat:</strong> Mangga Besar, Puri Indah, Tanjung Duren, Tanjung Duren 2</li>
                        <li><strong>Jakarta Pusat:</strong> Bendungan Hilir (Benhil)</li>
                        <li><strong>Jakarta Timur:</strong> Jakarta Garden City (JGC), Pondok Bambu, Rawamangun</li>
                        <li><strong>Jakarta Utara:</strong> Kelapa Gading Boulevard, PIK</li>
                        <li><strong>Tangerang & Banten:</strong> Gading Serpong, Green Lake City, Karawaci, Karawaci Palem Semi, Tangerang City, Serang, BSD, Bintaro</li>
                        <li><strong>Bogor & Sekitarnya:</strong> Bogor, Bogor Taman Yasmin, Cibinong, Kota Wisata Cibubur</li>
                        <li><strong>Depok:</strong> Cinere, Margonda Depok</li>
                        <li><strong>Bekasi:</strong> Bekasi, Bekasi Grand Galaxy, Bekasi Summarecon, Cikarang</li>
                        <li><strong>Jawa Barat:</strong> Bandung Surya Sumantri, Bandung Buah Batu, Bandung Paskal, Cirebon, Tasikmalaya, Karawang</li>
                        <li><strong>Jawa Tengah:</strong> Semarang, Solo (Surakarta)</li>
                        <li><strong>Daerah Istimewa Yogyakarta:</strong> Yogyakarta</li>
                        <li><strong>Jawa Timur:</strong> Malang, Surabaya Bukit Darmo, Surabaya Manyar, Surabaya Jemursari</li>
                        <li><strong>Bali:</strong> Kota Denpasar (Bali)</li>
                        <li><strong>Kalimantan Timur:</strong> Balikpapan, Samarinda</li>
                        <li><strong>Kalimantan Selatan:</strong> Banjarmasin</li>
                        <li><strong>Kalimantan Barat:</strong> Pontianak</li>
                        <li><strong>Sulawesi Selatan:</strong> Makassar</li>
                        <li><strong>Sulawesi Utara:</strong> Manado</li>
                        <li><strong>Kepulauan Riau:</strong> Batam</li>
                        <li><strong>Jambi:</strong> Jambi</li>
                        <li><strong>Lampung:</strong> Bandar Lampung</li>
                        <li><strong>Sumatera Utara:</strong> Medan, Medan Cemara Asri</li>
                        <li><strong>Sumatera Barat:</strong> Kota Padang</li>
                        <li><strong>Sumatera Selatan:</strong> Palembang</li>
                        <li><strong>Riau:</strong> Pekanbaru</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
    function toggleFaq(element) {
        const item = element.parentElement;
        const answer = item.querySelector('.sozo-faq-answer');
        const isActive = item.classList.contains('active');
        
        // Tutup semua FAQ yang sedang terbuka secara bersih
        document.querySelectorAll('.sozo-faq-item').forEach(el => {
            el.classList.remove('active');
            el.querySelector('.sozo-faq-answer').style.maxHeight = null;
        });

        // Toggle item aktif dengan kalkulasi tinggi dinamis
        if (!isActive) {
            item.classList.add('active');
            answer.style.maxHeight = answer.scrollHeight + "px";
        }
    }
</script>

<style>
    /* ============================================================
       SOZO COMPACT MOBILE POLISH + FLOATING PROMO COUNTDOWN BAR
       Palette: Deep Burgundy Campaign x Sozo Design System V1.1
       ============================================================ */
    @media (max-width: 768px) {
        .clinic-services-wrapper {
            padding: 28px 16px !important;
        }

        .clinic-services-wrapper .clinic-header {
            margin-bottom: 14px !important;
            gap: 8px !important;
        }

        .clinic-services-wrapper .clinic-filters-container {
            margin-bottom: 14px !important;
        }

        .custom-ba-wrapper {
            padding: 24px 16px !important;
        }

        .custom-ba-dots {
            padding-top: 14px !important;
        }

        .sozo-location-wrapper {
            padding: 28px 16px !important;
        }

        .sozo-loc-divider {
            margin: 22px 0 !important;
        }

        .sozo-promo-section {
            padding: 28px 16px !important;
        }

        .sozo-promo-header {
            margin-bottom: 16px !important;
            gap: 10px !important;
        }

        .paylater-wrapper {
            padding: 28px 0 !important;
        }

        .paylater-title {
            font-size: 20px !important;
            margin-bottom: 18px !important;
        }

        .paylater-item {
            height: 82px !important;
        }

        .sozo-siloam-blog-section {
            padding: 28px 16px !important;
        }

        .sozo-faq-wrapper {
            padding: 30px 16px 142px 16px !important;
        }

        .sozo-faq-header {
            margin-bottom: 20px !important;
        }

        .sozo-faq-header h2 {
            font-size: 22px !important;
            margin-bottom: 8px !important;
        }

        .sozo-faq-header p {
            font-size: 13px !important;
        }

        .sozo-faq-item {
            margin-bottom: 10px !important;
            border-radius: 12px !important;
        }

        .sozo-faq-question {
            padding: 14px 16px !important;
        }

        .sozo-faq-question h3 {
            font-size: 13.5px !important;
        }

        .sozo-faq-answer-inner {
            padding: 0 16px 16px 16px !important;
            font-size: 12.5px !important;
        }
    }

    /* ============ FLOATING PROMO COUNTDOWN BAR (ALA ERHA x SOZO) ============ */
    .sozo-float-promo {
        position: fixed !important;
        left: 50% !important;
        bottom: 18px !important;
        transform: translateX(-50%) translateY(16px) !important;
        width: min(calc(100% - 32px), 940px) !important;
        z-index: 9990 !important;
        border-radius: 14px !important;
        background:
            radial-gradient(circle at 14% 25%, rgba(252, 224, 216, 0.22) 0, rgba(252, 224, 216, 0) 2px),
            radial-gradient(circle at 38% 72%, rgba(255, 255, 255, 0.28) 0, rgba(255, 255, 255, 0) 2px),
            radial-gradient(circle at 76% 24%, rgba(252, 224, 216, 0.26) 0, rgba(252, 224, 216, 0) 2.5px),
            radial-gradient(circle at 90% 78%, rgba(255, 255, 255, 0.24) 0, rgba(255, 255, 255, 0) 2px),
            linear-gradient(100deg, #3A0812 0%, #5C0F22 52%, #7D1630 100%) !important;
        border: 1px solid rgba(252, 224, 216, 0.30) !important;
        box-shadow: 0 14px 36px rgba(34, 4, 11, 0.34) !important;
        color: #FFFFFF !important;
        font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        padding: 11px 16px 11px 22px !important;
        box-sizing: border-box !important;
        opacity: 0 !important;
        pointer-events: none !important;
        transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.22, 1, 0.36, 1) !important;
    }

    .sozo-float-promo.is-visible {
        opacity: 1 !important;
        transform: translateX(-50%) translateY(0) !important;
        pointer-events: auto !important;
    }

    .sozo-float-promo.is-dismissed {
        opacity: 0 !important;
        transform: translateX(-50%) translateY(20px) !important;
        pointer-events: none !important;
    }

    .sozo-float-promo *,
    .sozo-float-promo *::before,
    .sozo-float-promo *::after {
        box-sizing: border-box !important;
    }

    .sozo-float-promo__inner {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 16px !important;
    }

    .sozo-float-promo__copy {
        display: flex !important;
        flex-direction: column !important;
        gap: 2px !important;
        min-width: 0 !important;
    }

    .sozo-float-promo__title {
        font-size: 14.5px !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        color: #FFFFFF !important;
        margin: 0 !important;
        white-space: nowrap !important;
    }

    .sozo-float-promo__spark {
        color: #FCE0D8 !important;
        margin-inline: 3px !important;
    }

    .sozo-float-promo__sub {
        font-size: 11.5px !important;
        font-weight: 400 !important;
        line-height: 1.35 !important;
        color: rgba(255, 245, 240, 0.86) !important;
        margin: 0 !important;
        white-space: nowrap !important;
    }

    .sozo-float-promo__timer {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        flex: none !important;
    }

    .sozo-float-promo__box {
        min-width: 36px !important;
        height: 36px !important;
        padding: 0 6px !important;
        border-radius: 8px !important;
        background-color: #FFF7F2 !important;
        border: 1px solid #E9DFD5 !important;
        color: #5C0F22 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        font-variant-numeric: tabular-nums !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
        box-shadow: 0 2px 6px rgba(24, 3, 8, 0.16) !important;
    }

    .sozo-float-promo__sep {
        font-size: 15px !important;
        font-weight: 700 !important;
        color: #FCE0D8 !important;
        line-height: 1 !important;
    }

    .sozo-float-promo__actions {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex: none !important;
    }

    .sozo-float-promo__cta,
    .sozo-float-promo__cta:visited {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        background-color: #FFFFFF !important;
        color: #1A2080 !important;
        border: 1px solid #FFFFFF !important;
        border-radius: 999px !important;
        padding: 9px 18px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: background-color 180ms ease, transform 180ms ease !important;
    }

    .sozo-float-promo__cta:hover {
        background-color: #E9DFD5 !important;
        color: #1A2080 !important;
        transform: translateY(-1px) !important;
    }

    .sozo-float-promo__close {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        border: none !important;
        background: rgba(255, 255, 255, 0.12) !important;
        color: #FFFFFF !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        padding: 0 !important;
        flex: none !important;
        transition: background-color 180ms ease !important;
    }

    .sozo-float-promo__close:hover {
        background: rgba(255, 255, 255, 0.24) !important;
    }

    /* Mobile Floating Promo Card (Vertikal Ringkas ala ERHA Mobile) */
    @media (max-width: 768px) {
        .sozo-float-promo {
            bottom: 10px !important;
            width: calc(100% - 20px) !important;
            max-width: 400px !important;
            border-radius: 14px !important;
            padding: 11px 14px 12px 14px !important;
        }

        .sozo-float-promo__inner {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            gap: 8px !important;
        }

        .sozo-float-promo__copy {
            align-items: center !important;
            padding: 0 22px !important;
        }

        .sozo-float-promo__title {
            font-size: 13px !important;
            white-space: normal !important;
        }

        .sozo-float-promo__sub {
            font-size: 10.5px !important;
            white-space: normal !important;
        }

        .sozo-float-promo__timer {
            gap: 5px !important;
        }

        .sozo-float-promo__box {
            min-width: 32px !important;
            height: 31px !important;
            font-size: 13px !important;
            border-radius: 7px !important;
        }

        .sozo-float-promo__sep {
            font-size: 13px !important;
        }

        .sozo-float-promo__actions {
            width: 100% !important;
            justify-content: center !important;
        }

        .sozo-float-promo__cta {
            padding: 8px 20px !important;
            font-size: 11.5px !important;
        }

        .sozo-float-promo__close {
            position: absolute !important;
            top: 8px !important;
            right: 8px !important;
            width: 24px !important;
            height: 24px !important;
            background: rgba(255, 255, 255, 0.14) !important;
        }
    }

    /* ============ FLOATING WHATSAPP "BUAT JADWAL" (Design System V1.1) ============
       Muncul otomatis setelah Floating Promo Bar ditutup (klik tombol X) */
    .sozo-home-wa-float {
        position: fixed !important;
        right: 24px !important;
        bottom: 32px !important;
        z-index: 9985 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        height: 48px !important;
        padding: 0 24px !important;
        border-radius: 999px !important;
        background-color: #E9DFD5 !important;
        color: #1A2080 !important;
        font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        box-shadow: 0 16px 40px rgba(23, 23, 21, 0.14) !important;
        text-decoration: none !important;
        transition:
            opacity 220ms ease,
            visibility 220ms ease,
            transform 220ms ease,
            background-color 180ms ease,
            color 180ms ease !important;
    }

    .sozo-home-wa-float.is-hidden {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transform: translateY(10px) !important;
    }

    .sozo-home-wa-float:hover {
        background-color: #1A2080 !important;
        color: #FFFFFF !important;
        transform: translateY(-1px) !important;
    }

    .sozo-home-wa-float:focus-visible {
        outline: 2px solid #1A2080 !important;
        outline-offset: 3px !important;
    }

    .sozo-home-wa-float i {
        font-size: 18px !important;
        line-height: 1 !important;
    }

    @media (max-width: 768px) {
        .sozo-home-wa-float {
            right: 16px !important;
            bottom: 24px !important;
            gap: 6px !important;
            height: 42px !important;
            padding: 0 16px !important;
            font-size: 12px !important;
        }

        .sozo-home-wa-float i {
            font-size: 16px !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sozo-home-wa-float,
        .sozo-home-wa-float:hover {
            transform: none !important;
            transition: none !important;
        }
    }

    /* ============ FLOATING PROMO: VERSI NEW YEAR (aktif otomatis mulai 1 Jan 2027 via class .is-ny) ============ */
    .sozo-float-promo.is-ny {
        background:
            radial-gradient(circle at 12% 28%, rgba(255, 227, 163, 0.55) 0, rgba(255, 227, 163, 0) 2.5px),
            radial-gradient(circle at 36% 74%, rgba(255, 255, 255, 0.45) 0, rgba(255, 255, 255, 0) 2px),
            radial-gradient(circle at 74% 22%, rgba(255, 227, 163, 0.5) 0, rgba(255, 227, 163, 0) 2.5px),
            radial-gradient(circle at 92% 80%, rgba(255, 255, 255, 0.4) 0, rgba(255, 255, 255, 0) 2px),
            linear-gradient(100deg, #5A1253 0%, #7E2275 48%, #A8479C 100%) !important;
        border-color: rgba(255, 214, 245, 0.38) !important;
        box-shadow: 0 14px 36px rgba(74, 12, 68, 0.32) !important;
    }
    .sozo-float-promo.is-ny .sozo-float-promo__spark { color: #FFE3A3 !important; }
    .sozo-float-promo.is-ny .sozo-float-promo__sub { color: rgba(255, 240, 252, 0.9) !important; }
    .sozo-float-promo.is-ny .sozo-float-promo__box { background-color: #FFF6FD !important; border-color: #F1D4EE !important; color: #6E1765 !important; box-shadow: 0 2px 6px rgba(60, 8, 55, 0.18) !important; }
    .sozo-float-promo.is-ny .sozo-float-promo__sep { color: #FFD9F2 !important; }
    .sozo-float-promo.is-ny .sozo-float-promo__cta,
    .sozo-float-promo.is-ny .sozo-float-promo__cta:visited { color: #6E1765 !important; }
    .sozo-float-promo.is-ny .sozo-float-promo__cta:hover { background-color: #FBE7F6 !important; color: #6E1765 !important; }

</style>

<aside class="sozo-float-promo" id="sozoFloatPromo" role="region" aria-label="Promo Year End Glow Terbatas">
    <div class="sozo-float-promo__inner">
        <div class="sozo-float-promo__copy">
            <p class="sozo-float-promo__title">
                <span class="sozo-float-promo__spark" aria-hidden="true">&#10022;</span><span id="sozoFloatPromoTitle">Year End Glow Deals!</span><span class="sozo-float-promo__spark" aria-hidden="true">&#10022;</span>
            </p>
            <p class="sozo-float-promo__sub" id="sozoFloatPromoSub">Diskon s.d. 70% &middot; Treatment Mulai 199RB</p>
        </div>

        <div class="sozo-float-promo__timer" aria-label="Sisa waktu promo">
            <span class="sozo-float-promo__box" id="sozoCdDays">00</span>
            <span class="sozo-float-promo__sep" aria-hidden="true">:</span>
            <span class="sozo-float-promo__box" id="sozoCdHours">00</span>
            <span class="sozo-float-promo__sep" aria-hidden="true">:</span>
            <span class="sozo-float-promo__box" id="sozoCdMins">00</span>
            <span class="sozo-float-promo__sep" aria-hidden="true">:</span>
            <span class="sozo-float-promo__box" id="sozoCdSecs">00</span>
        </div>

        <div class="sozo-float-promo__actions">
            <a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="sozo-float-promo__cta" id="sozoFloatPromoCta">
                <span>Klaim Promo</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </a>
            <button type="button" class="sozo-float-promo__close" id="sozoFloatPromoClose" aria-label="Tutup banner promo">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>
</aside>

<!-- FLOATING WHATSAPP "BUAT JADWAL" (Muncul saat banner promo ditutup) -->
<a href="https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D"
   class="sozo-home-wa-float is-hidden"
   id="sozoHomeWaFloat"
   target="_blank"
   rel="noopener noreferrer"
   data-wa-src="organic"
   aria-label="Buat Jadwal via WhatsApp">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    <span>Buat Jadwal</span>
</a>

<script>
    (function() {
        function initSozoFloatPromo() {
            const bar = document.getElementById('sozoFloatPromo');
            const fab = document.getElementById('sozoHomeWaFloat');
            if (!bar || bar.dataset.init) return;
            bar.dataset.init = 'true';

            /* Pindahkan ke <body> agar position: fixed aman di dalam Elementor */
            if (bar.parentElement !== document.body) document.body.appendChild(bar);
            if (fab && fab.parentElement !== document.body) document.body.appendChild(fab);

            const elD = document.getElementById('sozoCdDays');
            const elH = document.getElementById('sozoCdHours');
            const elM = document.getElementById('sozoCdMins');
            const elS = document.getElementById('sozoCdSecs');
            const closeBtn = document.getElementById('sozoFloatPromoClose');

            let promoDismissed = false;
            let ticking = false;

            function updateFabVisibility() {
                ticking = false;
                if (!fab || !promoDismissed) return;
                const zone = window.innerWidth <= 768 ? 220 : 180;
                const distanceToBottom = document.documentElement.scrollHeight - (window.scrollY + window.innerHeight);
                fab.classList.toggle('is-hidden', distanceToBottom < zone);
            }

            /* Jadwal otomatis: Year End s.d. 31 Des 2026 23:59, New Year mulai 1 Jan 2027 00:00 (WIB) */
            const promoPhases = [
                { end: '2026-12-31T23:59:59+07:00', cls: '', title: 'Year End Glow Deals!', sub: 'Diskon s.d. 70% &middot; Treatment Mulai 199RB', label: 'Promo Year End Glow Terbatas' },
                { end: '2027-01-31T23:59:59+07:00', cls: 'is-ny', title: 'New Year, New Beauty!', sub: 'Cicilan 0% &middot; Cashback s.d. 500RB', label: 'Promo New Year New Beauty' }
            ];
            let targetTime = 0;
            function applyPhase() {
                const now = Date.now();
                let phase = null;
                for (let i = 0; i < promoPhases.length; i++) {
                    if (now <= Date.parse(promoPhases[i].end)) { phase = promoPhases[i]; break; }
                }
                if (!phase) { bar.style.display = 'none'; return false; }
                targetTime = Date.parse(phase.end);
                bar.classList.remove('is-ny');
                if (phase.cls) bar.classList.add(phase.cls);
                const t = document.getElementById('sozoFloatPromoTitle');
                const s = document.getElementById('sozoFloatPromoSub');
                if (t) t.innerHTML = phase.title;
                if (s) s.innerHTML = phase.sub;
                bar.setAttribute('aria-label', phase.label);
                return true;
            }
            applyPhase();

            function pad(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function updateTimer() {
                if (Date.now() > targetTime && !applyPhase()) return;
                const diff = Math.max(0, targetTime - Date.now());
                const days = Math.floor(diff / 86400000);
                const hours = Math.floor((diff % 86400000) / 3600000);
                const mins = Math.floor((diff % 3600000) / 60000);
                const secs = Math.floor((diff % 60000) / 1000);
                if (elD) elD.textContent = pad(days);
                if (elH) elH.textContent = pad(hours);
                if (elM) elM.textContent = pad(mins);
                if (elS) elS.textContent = pad(secs);
            }

            updateTimer();
            const timerId = setInterval(updateTimer, 1000);

            setTimeout(function() {
                if (!bar.classList.contains('is-dismissed')) {
                    bar.classList.add('is-visible');
                }
            }, 350);

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    promoDismissed = true;
                    bar.classList.remove('is-visible');
                    bar.classList.add('is-dismissed');
                    clearInterval(timerId);
                    if (fab) {
                        setTimeout(function() {
                            fab.classList.remove('is-hidden');
                            updateFabVisibility();
                        }, 180);
                    }
                });
            }

            window.addEventListener('scroll', function() {
                if (!promoDismissed || ticking) return;
                ticking = true;
                window.requestAnimationFrame(updateFabVisibility);
            }, { passive: true });
            window.addEventListener('resize', updateFabVisibility);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSozoFloatPromo);
        } else {
            initSozoFloatPromo();
        }
    })();
</script>
        <?php
        return ob_get_clean();
    }
}
