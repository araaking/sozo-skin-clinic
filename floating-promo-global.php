<?php
/**
 * ==========================================================
 * SOZO SKIN - GLOBAL FLOATING PROMO COUNTDOWN & WA GUARD
 * File      : floating-promo-global.php
 * Pasang    : WPCode > PHP Snippet > Run Everywhere (Auto Insert)
 * Kontrol   : Toggle ON/OFF langsung dari WPCode (lalu Purge All LiteSpeed Cache),
 *             atau ubah 'enabled' => false di sozo_gpromo_config().
 * Auto-stop : Otomatis berhenti tampil melewati 'end_datetime' (WIB).
 * Jadwal    : 'phases' = urutan promo. Pergantian dilakukan di browser (JS) agar
 *             tetap tepat waktu walau halaman tersimpan di cache LiteSpeed.
 *             Year End s.d. 31 Des 2026 23:59 -> New Year 1 Jan 00:00 s.d. 31 Jan 2027 23:59.
 *
 * Aturan URL WhatsApp:
 * - 100% mengikuti kolom "Opening Message WA" pada page-website.csv
 *   (mencakup path URL Live dan URL Plan sekaligus).
 * - Halaman dengan nilai "-" di CSV atau halaman di luar CSV otomatis
 *   fallback ke link WA Global (ORG-General).
 *
 * Pengecualian (Exclude):
 * - Semua halaman blog (/blog/, single post is_singular('post'),
 *   arsip kategori/tag/author/tanggal) dikecualikan.
 * - Semua URL berawalan /ads/ (termasuk /ads dan /ads/*) dikecualikan
 *   agar halaman landing ads tidak tercampur dengan banner/WA organik.
 * - Halaman yang sudah memasang #sozoFloatPromo manual di HTML Elementor
 *   dideteksi otomatis oleh JS sehingga banner global batal tampil (anti-dobel).
 * - Semua tombol floating WA / "Buat Jadwal" lain disembunyikan saat banner
 *   aktif, lalu saat ditutup (X) hanya 1 tombol "Buat Jadwal" yang tampil.
 * ==========================================================
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('sozo_gpromo_config')) {
    function sozo_gpromo_config() {
        return array(
            'enabled'         => true,
            'title'           => 'Year End Glow Deals!',
            'subtitle'        => 'Diskon s.d. 70% · Treatment Mulai 199RB',
            'cta_label'       => 'Klaim Promo',
            'aria_label'      => 'Promo Year End Glow Terbatas',
            // end_datetime = akhir promo TERAKHIR (banner berhenti total setelah ini).
            'end_datetime'    => '2027-01-31T23:59:59+07:00',
            // Urutan promo. Teks di atas (title/subtitle) = fase pertama.
            // 'theme' => '' (merah Year End) atau 'ny' (ungu New Year).
            'phases'          => array(
                array(
                    'end'      => '2026-12-31T23:59:59+07:00',
                    'theme'    => '',
                    'title'    => 'Year End Glow Deals!',
                    'subtitle' => 'Diskon s.d. 70% · Treatment Mulai 199RB',
                    'aria'     => 'Promo Year End Glow Terbatas',
                ),
                array(
                    'end'      => '2027-01-31T23:59:59+07:00',
                    'theme'    => 'ny',
                    'title'    => 'New Year, New Beauty!',
                    'subtitle' => 'Cicilan 0% · Cashback s.d. 500RB',
                    'aria'     => 'Promo New Year New Beauty',
                ),
            ),
            'default_wa_url'  => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20General%20di%20Sozo%20%5Bsrc%3AORG-General%5D',
            // Tambah path di sini jika suatu saat ingin mengecualikan halaman lain
            // (format tanpa slash awal/akhir, contoh: 'product', 'checkout').
            'excluded_paths'  => array(
                'blog',
                'ads',
            ),
        );
    }
}

if (!function_exists('sozo_gpromo_current_path')) {
    /**
     * Ambil path URL aktif secara konsisten (lowercase, tanpa slash awal/akhir, tanpa query string).
     */
    function sozo_gpromo_current_path() {
        $req_uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
        if (strpos($req_uri, '//') === 0) {
            $req_uri = '/' . ltrim($req_uri, '/');
        }
        $path    = (string) wp_parse_url($req_uri, PHP_URL_PATH);

        $home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
        $home_path = trim($home_path, '/');
        $path      = trim($path, '/');

        if ($home_path !== '' && stripos($path, $home_path) === 0) {
            $path = trim(substr($path, strlen($home_path)), '/');
        }

        return strtolower($path);
    }
}

if (!function_exists('sozo_gpromo_should_render')) {
    /**
     * Guard tampil/tidaknya banner global.
     */
    function sozo_gpromo_should_render($cfg, $path) {
        if (empty($cfg['enabled'])) {
            return false;
        }

        // Auto-expire berdasarkan tanggal selesai promo (Unix timestamp independen timezone server).
        if (!empty($cfg['end_datetime'])) {
            $end_ts = strtotime($cfg['end_datetime']);
            if ($end_ts !== false && time() > $end_ts) {
                return false;
            }
        }

        // Jangan jalan di admin, AJAX, REST, feed, embed, preview, atau Elementor editor.
        if (
            is_admin()
            || wp_doing_ajax()
            || (defined('REST_REQUEST') && REST_REQUEST)
            || is_feed()
            || is_embed()
            || is_preview()
            || is_customize_preview()
            || isset($_GET['elementor-preview'])
        ) {
            return false;
        }

        if (
            class_exists('\Elementor\Plugin')
            && isset(\Elementor\Plugin::$instance->preview)
            && \Elementor\Plugin::$instance->preview->is_preview_mode()
        ) {
            return false;
        }

        // Kecualikan seluruh halaman blog (/blog/, semua single post, arsip kategori/tag/author/tanggal).
        if (
            is_singular('post')
            || is_home()
            || is_category()
            || is_tag()
            || is_author()
            || is_date()
            || is_post_type_archive('post')
            || (function_exists('is_page') && is_page('blog'))
        ) {
            return false;
        }

        // Kecualikan prefix path sesuai config (default: 'blog', 'ads').
        $paths_to_check = array($path);
        if (function_exists('is_singular') && is_singular() && function_exists('get_permalink')) {
            $permalink = get_permalink();
            if (is_string($permalink) && $permalink !== '') {
                $home_path = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
                $perm_path = trim((string) wp_parse_url($permalink, PHP_URL_PATH), '/');
                if ($home_path !== '' && stripos($perm_path, $home_path) === 0) {
                    $perm_path = trim(substr($perm_path, strlen($home_path)), '/');
                }
                $perm_path = strtolower($perm_path);
                if ($perm_path !== '' && $perm_path !== $path) {
                    $paths_to_check[] = $perm_path;
                }
            }
        }

        $excluded = isset($cfg['excluded_paths']) && is_array($cfg['excluded_paths']) ? $cfg['excluded_paths'] : array();
        foreach ($excluded as $ex) {
            $ex_norm = trim(strtolower((string) $ex), '/');
            if ($ex_norm === '') {
                continue;
            }
            foreach ($paths_to_check as $candidate_path) {
                if ($candidate_path === $ex_norm || strpos($candidate_path, $ex_norm . '/') === 0) {
                    return false;
                }
            }
        }

        return true;
    }
}

if (!function_exists('sozo_gpromo_wa_map')) {
    /**
     * Mapping persis dari page-website.csv (241 path: URL Live + URL Plan).
     * Baris dengan "-" atau sudah ORG-General tidak perlu ditulis karena otomatis fallback ke default_wa_url.
     */
    function sozo_gpromo_wa_map() {
        return array(
            // --- Hair Removal (14 path) ---
            'hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20di%20Sozo%20%5Bsrc%3AORG-HR%5D',
            'treatment/hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20di%20Sozo%20%5Bsrc%3AORG-HR%5D',
            'hair-removal-treatment/brazilian-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Brazilian%20Sozo%20%5Bsrc%3AORG-HRB%5D',
            'treatment/hair-removal-treatment/brazilian-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Brazilian%20Sozo%20%5Bsrc%3AORG-HRB%5D',
            'hair-removal-treatment/dpl-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20DPL%20Hair%20Removal%20Sozo%20%5Bsrc%3AORG-DPL-HR%5D',
            'treatment/hair-removal-treatment/dpl-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20DPL%20Hair%20Removal%20Sozo%20%5Bsrc%3AORG-DPL-HR%5D',
            'hair-removal-treatment/hair-removal-body-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Body%20di%20Sozo%20%5Bsrc%3AORG-HRBod%5D',
            'treatment/hair-removal-treatment/hair-removal-body-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Body%20di%20Sozo%20%5Bsrc%3AORG-HRBod%5D',
            'hair-removal-treatment/laser-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Hair%20Removal%20di%20Sozo%20%5Bsrc%3AORG-LHR%5D',
            'treatment/hair-removal-treatment/laser-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Hair%20Removal%20di%20Sozo%20%5Bsrc%3AORG-LHR%5D',
            'hair-removal-treatment/underarm-brightening-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Underarm%20Brightening%20di%20Sozo%20%5Bsrc%3AORG-UB%5D',
            'treatment/hair-removal-treatment/underarm-brightening-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Underarm%20Brightening%20di%20Sozo%20%5Bsrc%3AORG-UB%5D',
            'hair-removal-treatment/underarm-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Underarm%20Sozo%20%5Bsrc%3AORG-HRU%5D',
            'treatment/hair-removal-treatment/underarm-hair-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Removal%20Underarm%20Sozo%20%5Bsrc%3AORG-HRU%5D',

            // --- Hair (20 path) ---
            'hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Treatment%20di%20Sozo%20%5Bsrc%3AORG-HT%5D',
            'treatment/hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Treatment%20di%20Sozo%20%5Bsrc%3AORG-HT%5D',
            'hair-treatment/beard-grow-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Beard%20Grow%20di%20Sozo%20%5Bsrc%3AORG-Beard-Grow%5D',
            'treatment/hair-treatment/beard-grow-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Beard%20Grow%20di%20Sozo%20%5Bsrc%3AORG-Beard-Grow%5D',
            'hair-treatment/biolight-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Biolight%20Hair%20di%20Sozo%20%5Bsrc%3AORG-Bio-Hair%5D',
            'treatment/hair-treatment/biolight-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Biolight%20Hair%20di%20Sozo%20%5Bsrc%3AORG-Bio-Hair%5D',
            'hair-treatment/exosome-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Exosome%20Hair%20di%20Sozo%20%5Bsrc%3AORG-Exo-Hair%5D',
            'treatment/hair-treatment/exosome-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Exosome%20Hair%20di%20Sozo%20%5Bsrc%3AORG-Exo-Hair%5D',
            'hair-treatment/express-hair-therapy' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Express%20Hair%20Therapy%20Sozo%20%5Bsrc%3AORG-EHT%5D',
            'treatment/hair-treatment/express-hair-therapy' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Express%20Hair%20Therapy%20Sozo%20%5Bsrc%3AORG-EHT%5D',
            'hair-treatment/hair-grow-booster-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Growth%20Booster%20di%20Sozo%20%5Bsrc%3AORG-HGB%5D',
            'treatment/hair-treatment/hair-grow-booster-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Hair%20Growth%20Booster%20di%20Sozo%20%5Bsrc%3AORG-HGB%5D',
            'hair-treatment/perawatan-rambut-rontok' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Perawatan%20Rambut%20Rontok%20%5Bsrc%3AORG-PRR%5D',
            'treatment/hair-treatment/perawatan-rambut-rontok' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Perawatan%20Rambut%20Rontok%20%5Bsrc%3AORG-PRR%5D',
            'hair-treatment/prp-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20PRP%20Hair%20di%20Sozo%20%5Bsrc%3AORG-PRP-Hair%5D',
            'treatment/hair-treatment/prp-hair-treatment' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20PRP%20Hair%20di%20Sozo%20%5Bsrc%3AORG-PRP-Hair%5D',
            'hair-treatment/salmon-dna-hair' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Salmon%20DNA%20Hair%20di%20Sozo%20%5Bsrc%3AORG-SDH%5D',
            'treatment/hair-treatment/salmon-dna-hair' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Salmon%20DNA%20Hair%20di%20Sozo%20%5Bsrc%3AORG-SDH%5D',
            'hair-treatment/treatment-alis-brow-grow' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Brow%20Grow%20di%20Sozo%20%5Bsrc%3AORG-Brow-Grow%5D',
            'treatment/hair-treatment/treatment-alis-brow-grow' => 'https://api.whatsapp.com/send?phone=6285183174835&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Brow%20Grow%20di%20Sozo%20%5Bsrc%3AORG-Brow-Grow%5D',

            // --- Injectable (60 path) ---
            'injectable-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Injectable%20di%20Sozo%20%5Bsrc%3AORG-Injectable%5D',
            'treatment/injectable-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Injectable%20di%20Sozo%20%5Bsrc%3AORG-Injectable%5D',
            'injectable-treatment/filler-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Filler%20di%20Sozo%20%5Bsrc%3AORG-Filler%5D',
            'treatment/injectable-treatment/filler-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Filler%20di%20Sozo%20%5Bsrc%3AORG-Filler%5D',
            'injectable-treatment/filler-treatment/filler-dagu' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Filler%20Dagu%20di%20Sozo%20%5Bsrc%3AORG-Filler-Dagu%5D',
            'treatment/injectable-treatment/filler-treatment/filler-dagu' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Filler%20Dagu%20di%20Sozo%20%5Bsrc%3AORG-Filler-Dagu%5D',
            'injectable-treatment/filler-treatment/korean-filler' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Korean%20Filler%20di%20Sozo%20%5Bsrc%3AORG-KF%5D',
            'treatment/injectable-treatment/filler-treatment/korean-filler' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Korean%20Filler%20di%20Sozo%20%5Bsrc%3AORG-KF%5D',
            'injectable-treatment/infus-whitening-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Infusion%20di%20Sozo%20%5Bsrc%3AORG-Infusion%5D',
            'treatment/injectable-treatment/infus-whitening-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Infusion%20di%20Sozo%20%5Bsrc%3AORG-Infusion%5D',
            'injectable-treatment/infus-whitening-treatment/infus-vitamin-c-immune-glow-injection' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Vitamin%20Infusion%20di%20Sozo%20%5Bsrc%3AORG-VI%5D',
            'treatment/injectable-treatment/infus-whitening-treatment/infus-vitamin-c-immune-glow-injection' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Vitamin%20Infusion%20di%20Sozo%20%5Bsrc%3AORG-VI%5D',
            'injectable-treatment/infus-whitening-treatment/premium-glow-infusion' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Immune%20Glow%20Infusion%20Sozo%20%5Bsrc%3AORG-IGI%5D',
            'treatment/injectable-treatment/infus-whitening-treatment/premium-glow-infusion' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Immune%20Glow%20Infusion%20Sozo%20%5Bsrc%3AORG-IGI%5D',
            'injectable-treatment/skin-booster-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skinbooster%20di%20Sozo%20%5Bsrc%3AORG-Skinbooster%5D',
            'treatment/injectable-treatment/skin-booster-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skinbooster%20di%20Sozo%20%5Bsrc%3AORG-Skinbooster%5D',
            'injectable-treatment/skin-booster-treatment/aquashine-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Aquashine%20Skinbooster%20Sozo%20%5Bsrc%3AORG-Aqua%5D',
            'treatment/injectable-treatment/skin-booster-treatment/aquashine-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Aquashine%20Skinbooster%20Sozo%20%5Bsrc%3AORG-Aqua%5D',
            'injectable-treatment/skin-booster-treatment/dna-glow' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20DNA%20Glow%20Skinbooster%20Sozo%20%5Bsrc%3AORG-DGS%5D',
            'treatment/injectable-treatment/skin-booster-treatment/dna-glow' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20DNA%20Glow%20Skinbooster%20Sozo%20%5Bsrc%3AORG-DGS%5D',
            'injectable-treatment/skin-booster-treatment/exosome-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Exosome%20Face%20di%20Sozo%20%5Bsrc%3AORG-Exosome-Face%5D',
            'treatment/injectable-treatment/skin-booster-treatment/exosome-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Exosome%20Face%20di%20Sozo%20%5Bsrc%3AORG-Exosome-Face%5D',
            'injectable-treatment/skin-booster-treatment/eye-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Panda%20Eye%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PEB%5D',
            'treatment/injectable-treatment/skin-booster-treatment/eye-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Panda%20Eye%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PEB%5D',
            'injectable-treatment/skin-booster-treatment/glass-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Korean%20Glass%20Skinbooster%20%5Bsrc%3AORG-KGS%5D',
            'treatment/injectable-treatment/skin-booster-treatment/glass-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Korean%20Glass%20Skinbooster%20%5Bsrc%3AORG-KGS%5D',
            'injectable-treatment/skin-booster-treatment/jalupro-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Jalupro%20di%20Sozo%20%5Bsrc%3AORG-Jalupro%5D',
            'treatment/injectable-treatment/skin-booster-treatment/jalupro-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Jalupro%20di%20Sozo%20%5Bsrc%3AORG-Jalupro%5D',
            'injectable-treatment/skin-booster-treatment/juvelook' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Juvelook%20di%20Sozo%20%5Bsrc%3AORG-Juvelook%5D',
            'treatment/injectable-treatment/skin-booster-treatment/juvelook' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Juvelook%20di%20Sozo%20%5Bsrc%3AORG-Juvelook%5D',
            'injectable-treatment/skin-booster-treatment/nucleofil-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Nucleofill%20di%20Sozo%20%5Bsrc%3AORG-Nucleofill%5D',
            'treatment/injectable-treatment/skin-booster-treatment/nucleofil-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Nucleofill%20di%20Sozo%20%5Bsrc%3AORG-Nucleofill%5D',
            'injectable-treatment/skin-booster-treatment/pink-bomb-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Bomb%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PBB%5D',
            'treatment/injectable-treatment/skin-booster-treatment/pink-bomb-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Bomb%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PBB%5D',
            'injectable-treatment/skin-booster-treatment/pink-lips-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Lips%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PLB%5D',
            'treatment/injectable-treatment/skin-booster-treatment/pink-lips-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Lips%20Booster%20di%20Sozo%20%5Bsrc%3AORG-PLB%5D',
            'injectable-treatment/skin-booster-treatment/profhilo' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Profhilo%20di%20Sozo%20%5Bsrc%3AORG-Profhilo%5D',
            'treatment/injectable-treatment/skin-booster-treatment/profhilo' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Profhilo%20di%20Sozo%20%5Bsrc%3AORG-Profhilo%5D',
            'injectable-treatment/skin-booster-treatment/rejuran-eye' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Eye%20di%20Sozo%20%5Bsrc%3AORG-Rejuran-Eye%5D',
            'treatment/injectable-treatment/skin-booster-treatment/rejuran-eye' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Eye%20di%20Sozo%20%5Bsrc%3AORG-Rejuran-Eye%5D',
            'injectable-treatment/skin-booster-treatment/rejuran-hb-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20HB%20di%20Sozo%20%5Bsrc%3AORG-Rejuran-HB%5D',
            'treatment/injectable-treatment/skin-booster-treatment/rejuran-hb-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20HB%20di%20Sozo%20%5Bsrc%3AORG-Rejuran-HB%5D',
            'injectable-treatment/skin-booster-treatment/rejuran-healer' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Healer%20di%20Sozo%20%5Bsrc%3AORG-Rej-Heal%5D',
            'treatment/injectable-treatment/skin-booster-treatment/rejuran-healer' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Healer%20di%20Sozo%20%5Bsrc%3AORG-Rej-Heal%5D',
            'injectable-treatment/skin-booster-treatment/rejuran-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Skinbooster%20di%20Sozo%20%5Bsrc%3AORG-RS%5D',
            'treatment/injectable-treatment/skin-booster-treatment/rejuran-skin-booster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Skinbooster%20di%20Sozo%20%5Bsrc%3AORG-RS%5D',
            'injectable-treatment/skin-booster-treatment/restylane-skinbooster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Restylance%20Skinbooster%20Sozo%20%5Bsrc%3AORG-RS%5D',
            'treatment/injectable-treatment/skin-booster-treatment/restylane-skinbooster' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Restylance%20Skinbooster%20Sozo%20%5Bsrc%3AORG-RS%5D',
            'injectable-treatment/skin-booster-treatment/xela-rederm-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Xela%20Rederm%20di%20Sozo%20%5Bsrc%3AORG-Xela-Rederm%5D',
            'treatment/injectable-treatment/skin-booster-treatment/xela-rederm-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Xela%20Rederm%20di%20Sozo%20%5Bsrc%3AORG-Xela-Rederm%5D',
            'injectable-treatment/threadlift-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Threadlift%20di%20Sozo%20%5Bsrc%3AORG-Threadlift%5D',
            'treatment/injectable-treatment/threadlift-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Threadlift%20di%20Sozo%20%5Bsrc%3AORG-Threadlift%5D',
            'injectable-treatment/threadlift-treatment/tanam-benang-hidung' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Tanam%20Benang%20Hidung%20di%20Sozo%20%5Bsrc%3AORG-TBH%5D',
            'treatment/injectable-treatment/threadlift-treatment/tanam-benang-hidung' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Tanam%20Benang%20Hidung%20di%20Sozo%20%5Bsrc%3AORG-TBH%5D',
            'injectable-treatment/zo-tox-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20di%20Sozo%20%5Bsrc%3AORG-Botox%5D',
            'treatment/injectable-treatment/zo-tox-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20di%20Sozo%20%5Bsrc%3AORG-Botox%5D',
            'injectable-treatment/zo-tox-treatment/zo-tox-10u' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20Standard%20di%20Sozo%20%5Bsrc%3AORG-Botox-Std%5D',
            'treatment/injectable-treatment/zo-tox-treatment/zo-tox-10u' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20Standard%20di%20Sozo%20%5Bsrc%3AORG-Botox-Std%5D',
            'injectable-treatment/zo-tox-treatment/zo-tox-premium' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20Premium%20di%20Sozo%20%5Bsrc%3AORG-Botox-Prm%5D',
            'treatment/injectable-treatment/zo-tox-treatment/zo-tox-premium' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Botox%20Premium%20di%20Sozo%20%5Bsrc%3AORG-Botox-Prm%5D',

            // --- Skin (66 path) ---
            'skin-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skin%20di%20Sozo%20%5Bsrc%3AORG-Skin%5D',
            'treatment/skin-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skin%20di%20Sozo%20%5Bsrc%3AORG-Skin%5D',
            'skin-treatment/acne-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20di%20Sozo%20%5Bsrc%3AORG-Acne%5D',
            'treatment/skin-treatment/acne-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20di%20Sozo%20%5Bsrc%3AORG-Acne%5D',
            'skin-treatment/acne-treatment/pore-detox' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pore%20Detox%20di%20Sozo%20%5Bsrc%3AORG-Pore-Detox%5D',
            'treatment/skin-treatment/acne-treatment/pore-detox' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pore%20Detox%20di%20Sozo%20%5Bsrc%3AORG-Pore-Detox%5D',
            'skin-treatment/derma-peel-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Derma%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Derma-Peel%5D',
            'treatment/skin-treatment/derma-peel-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Derma%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Derma-Peel%5D',
            'skin-treatment/derma-peel-treatment/acne-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Acne-Peel%5D',
            'treatment/skin-treatment/derma-peel-treatment/acne-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Acne-Peel%5D',
            'skin-treatment/derma-peel-treatment/dazling-glow-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Dazzling%20Glow%20di%20Sozo%20%5Bsrc%3AORG-Dazzling%5D',
            'treatment/skin-treatment/derma-peel-treatment/dazling-glow-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Dazzling%20Glow%20di%20Sozo%20%5Bsrc%3AORG-Dazzling%5D',
            'skin-treatment/derma-peel-treatment/eternal-bloom-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Eternal%20Bloom%20Peel%20di%20Sozo%20%5Bsrc%3AORG-EBP%5D',
            'treatment/skin-treatment/derma-peel-treatment/eternal-bloom-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Eternal%20Bloom%20Peel%20di%20Sozo%20%5Bsrc%3AORG-EBP%5D',
            'skin-treatment/derma-peel-treatment/glow-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Glow%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Glow-Peel%5D',
            'treatment/skin-treatment/derma-peel-treatment/glow-peel' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Glow%20Peel%20di%20Sozo%20%5Bsrc%3AORG-Glow-Peel%5D',
            'skin-treatment/facial-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Facial%20di%20Sozo%20%5Bsrc%3AORG-Facial%5D',
            'treatment/skin-treatment/facial-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Facial%20di%20Sozo%20%5Bsrc%3AORG-Facial%5D',
            'skin-treatment/facial-treatment/acne-clear-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Clear%20Facial%20di%20Sozo%20%5Bsrc%3AORG-ACF%5D',
            'treatment/skin-treatment/facial-treatment/acne-clear-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Clear%20Facial%20di%20Sozo%20%5Bsrc%3AORG-ACF%5D',
            'skin-treatment/facial-treatment/acne-laser-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Laser%20Facial%20di%20Sozo%20%5Bsrc%3AORG-ALF%5D',
            'treatment/skin-treatment/facial-treatment/acne-laser-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Acne%20Laser%20Facial%20di%20Sozo%20%5Bsrc%3AORG-ALF%5D',
            'skin-treatment/facial-treatment/brightening-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skin%20Bright%20Facial%20di%20Sozo%20%5Bsrc%3AORG-SKF%5D',
            'treatment/skin-treatment/facial-treatment/brightening-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Skin%20Bright%20Facial%20di%20Sozo%20%5Bsrc%3AORG-SKF%5D',
            'skin-treatment/facial-treatment/collagen-mask' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Collagen%20Mask%20di%20Sozo%20%5Bsrc%3AORG-Collagen%5D',
            'treatment/skin-treatment/facial-treatment/collagen-mask' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Collagen%20Mask%20di%20Sozo%20%5Bsrc%3AORG-Collagen%5D',
            'skin-treatment/facial-treatment/diamond-laser-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Diamond%20Laser%20Facial%20di%20Sozo%20%5Bsrc%3AORG-DL%5D',
            'treatment/skin-treatment/facial-treatment/diamond-laser-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Diamond%20Laser%20Facial%20di%20Sozo%20%5Bsrc%3AORG-DL%5D',
            'skin-treatment/facial-treatment/mini-facial-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Mini%20Facial%20di%20Sozo%20%5Bsrc%3AORG-Mini-Facial%5D',
            'treatment/skin-treatment/facial-treatment/mini-facial-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Mini%20Facial%20di%20Sozo%20%5Bsrc%3AORG-Mini-Facial%5D',
            'skin-treatment/facial-treatment/signature-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Sozo%20Signature%20Facial%20Sozo%20%5Bsrc%3AORG-SSF%5D',
            'treatment/skin-treatment/facial-treatment/signature-facial' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Sozo%20Signature%20Facial%20Sozo%20%5Bsrc%3AORG-SSF%5D',
            'skin-treatment/facial-treatment/sylfirm-x' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Sylfirm%20X%20di%20Sozo%20%5Bsrc%3AORG-Sylfirm-X%5D',
            'treatment/skin-treatment/facial-treatment/sylfirm-x' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Sylfirm%20X%20di%20Sozo%20%5Bsrc%3AORG-Sylfirm-X%5D',
            'skin-treatment/ipl-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20General%20di%20Sozo%20%5Bsrc%3AORG-IPL-General%5D',
            'treatment/skin-treatment/ipl-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20General%20di%20Sozo%20%5Bsrc%3AORG-IPL-General%5D',
            'skin-treatment/ipl-treatment/ipl-acne' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20Acne%20di%20Sozo%20%5Bsrc%3AORG-IPL-Acne%5D',
            'treatment/skin-treatment/ipl-treatment/ipl-acne' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20Acne%20di%20Sozo%20%5Bsrc%3AORG-IPL-Acne%5D',
            'skin-treatment/ipl-treatment/ipl-glow' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20Glow%20di%20Sozo%20%5Bsrc%3AORG-IPL-Glow%5D',
            'treatment/skin-treatment/ipl-treatment/ipl-glow' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20IPL%20Glow%20di%20Sozo%20%5Bsrc%3AORG-IPL-Glow%5D',
            'skin-treatment/laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Laser%5D',
            'treatment/skin-treatment/laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Laser%5D',
            'skin-treatment/laser-treatment/laser-co2-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20CO2%20di%20Sozo%20%5Bsrc%3AORG-Laser-CO2%5D',
            'treatment/skin-treatment/laser-treatment/laser-co2-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20CO2%20di%20Sozo%20%5Bsrc%3AORG-Laser-CO2%5D',
            'skin-treatment/laser-treatment/laser-rejuve-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Rejuve%20di%20Sozo%20%5Bsrc%3AORG-Las-Rejuve%5D',
            'treatment/skin-treatment/laser-treatment/laser-rejuve-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Rejuve%20di%20Sozo%20%5Bsrc%3AORG-Las-Rejuve%5D',
            'skin-treatment/laser-treatment/laser-tattoo-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Tattoo%20Removal%20di%20Sozo%20%5Bsrc%3AORG-Tt%5D',
            'treatment/skin-treatment/laser-treatment/laser-tattoo-removal-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Tattoo%20Removal%20di%20Sozo%20%5Bsrc%3AORG-Tt%5D',
            'skin-treatment/laser-treatment/nano-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Nano%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Nano-Laser%5D',
            'treatment/skin-treatment/laser-treatment/nano-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Nano%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Nano-Laser%5D',
            'skin-treatment/laser-treatment/pico-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Picolux%20di%20Sozo%20%5Bsrc%3AORG-Pico%5D',
            'treatment/skin-treatment/laser-treatment/pico-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Laser%20Picolux%20di%20Sozo%20%5Bsrc%3AORG-Pico%5D',
            'skin-treatment/laser-treatment/pink-lips-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Lips%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Pink%5D',
            'treatment/skin-treatment/laser-treatment/pink-lips-laser-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pink%20Lips%20Laser%20di%20Sozo%20%5Bsrc%3AORG-Pink%5D',
            'skin-treatment/scar-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Scar%20di%20Sozo%20%5Bsrc%3AORG-Scar%5D',
            'treatment/skin-treatment/scar-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Scar%20di%20Sozo%20%5Bsrc%3AORG-Scar%5D',
            'skin-treatment/scar-treatment/pores-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pores%20di%20Sozo%20%5Bsrc%3AORG-Pores%5D',
            'treatment/skin-treatment/scar-treatment/pores-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Pores%20di%20Sozo%20%5Bsrc%3AORG-Pores%5D',
            'skin-treatment/scar-treatment/prp-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20PRP%20di%20Sozo%20%5Bsrc%3AORG-PRP%5D',
            'treatment/skin-treatment/scar-treatment/prp-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20PRP%20di%20Sozo%20%5Bsrc%3AORG-PRP%5D',
            'skin-treatment/scar-treatment/rejuran-scar-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Scars%20di%20Sozo%20%5Bsrc%3AORG-Rej-Scars%5D',
            'treatment/skin-treatment/scar-treatment/rejuran-scar-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rejuran%20Scars%20di%20Sozo%20%5Bsrc%3AORG-Rej-Scars%5D',
            'skin-treatment/scar-treatment/restylane-scar' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Restylance%20Scar%20di%20Sozo%20%5Bsrc%3AORG-Res-Scr%5D',
            'treatment/skin-treatment/scar-treatment/restylane-scar' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Restylance%20Scar%20di%20Sozo%20%5Bsrc%3AORG-Res-Scr%5D',
            'skin-treatment/scar-treatment/subsicion-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Subsisi%20di%20Sozo%20%5Bsrc%3AORG-Subsisi%5D',
            'treatment/skin-treatment/scar-treatment/subsicion-treatment' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Subsisi%20di%20Sozo%20%5Bsrc%3AORG-Subsisi%5D',

            // --- Slimming (30 path) ---
            'slimming-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Slim%20di%20Sozo%20%5Bsrc%3AORG-Slim%5D',
            'treatment/slimming-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Slim%20di%20Sozo%20%5Bsrc%3AORG-Slim%5D',
            'caloburn-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Caloburn%20di%20Sozo%20%5Bsrc%3AORG-Caloburn%5D',
            'treatment/slimming-treatment/caloburn-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Caloburn%20di%20Sozo%20%5Bsrc%3AORG-Caloburn%5D',
            'hifu-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20HIFU%20Full%20Face%20di%20Sozo%20%5Bsrc%3AORG-HIFU-FF%5D',
            'treatment/slimming-treatment/hifu-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20HIFU%20Full%20Face%20di%20Sozo%20%5Bsrc%3AORG-HIFU-FF%5D',
            'hifu-treatment/liftera-hifu' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Liftera%20di%20Sozo%20%5Bsrc%3AORG-Liftera%5D',
            'treatment/slimming-treatment/hifu-treatment/liftera-hifu' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Liftera%20di%20Sozo%20%5Bsrc%3AORG-Liftera%5D',
            'meso-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20di%20Sozo%20%5Bsrc%3AORG-Meso%5D',
            'treatment/slimming-treatment/meso-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20di%20Sozo%20%5Bsrc%3AORG-Meso%5D',
            'meso-treatment/meso-bloataway' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Bloataway%20di%20Sozo%20%5Bsrc%3AORG-Meso-Blo%5D',
            'treatment/slimming-treatment/meso-treatment/meso-bloataway' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Bloataway%20di%20Sozo%20%5Bsrc%3AORG-Meso-Blo%5D',
            'meso-treatment/meso-cellulift' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Cellulift%20di%20Sozo%20%5Bsrc%3AORG-Meso-Cel%5D',
            'treatment/slimming-treatment/meso-treatment/meso-cellulift' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Cellulift%20di%20Sozo%20%5Bsrc%3AORG-Meso-Cel%5D',
            'meso-treatment/meso-metabolic-boost' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Metabolic%20Boost%20Sozo%20%5Bsrc%3AORG-MMB%5D',
            'treatment/slimming-treatment/meso-treatment/meso-metabolic-boost' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Metabolic%20Boost%20Sozo%20%5Bsrc%3AORG-MMB%5D',
            'meso-treatment/meso-slim-body' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Slim%20Body%20di%20Sozo%20%5Bsrc%3AORG-Meso-SB%5D',
            'treatment/slimming-treatment/meso-treatment/meso-slim-body' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20Slim%20Body%20di%20Sozo%20%5Bsrc%3AORG-Meso-SB%5D',
            'meso-treatment/meso-v-line' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20V%20Line%20di%20Sozo%20%5Bsrc%3AORG-Meso-V-Line%5D',
            'treatment/slimming-treatment/meso-treatment/meso-v-line' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Meso%20V%20Line%20di%20Sozo%20%5Bsrc%3AORG-Meso-V-Line%5D',
            'radiofrequency-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Radiofrequency%20di%20Sozo%20%5Bsrc%3AORG-RF%5D',
            'treatment/slimming-treatment/radiofrequency-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Radiofrequency%20di%20Sozo%20%5Bsrc%3AORG-RF%5D',
            'radiofrequency-treatment/rf-body' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rf%20Body%20di%20Sozo%20%5Bsrc%3AORG-Rf-Body%5D',
            'treatment/slimming-treatment/radiofrequency-treatment/rf-body' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rf%20Body%20di%20Sozo%20%5Bsrc%3AORG-Rf-Body%5D',
            'radiofrequency-treatment/rf-face' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rf%20Face%20di%20Sozo%20%5Bsrc%3AORG-Rf-Face%5D',
            'treatment/slimming-treatment/radiofrequency-treatment/rf-face' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Rf%20Face%20di%20Sozo%20%5Bsrc%3AORG-Rf-Face%5D',
            'suplemen-pelangsing' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Program%20Diet%20di%20Sozo%20%5Bsrc%3AORG-Prog-Diet%5D',
            'treatment/slimming-treatment/suplemen-pelangsing' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Program%20Diet%20di%20Sozo%20%5Bsrc%3AORG-Prog-Diet%5D',
            'ultrascrupt-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Ultrasculpt%20di%20Sozo%20%5Bsrc%3AORG-Ultrasculpt%5D',
            'treatment/slimming-treatment/ultrascrupt-treatment' => 'https://api.whatsapp.com/send?phone=6285175318108&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Ultrasculpt%20di%20Sozo%20%5Bsrc%3AORG-Ultrasculpt%5D',

            // --- Lokasi (42 path) ---
            'lokasi' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D',
            'lokasi/bali' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Bali%20%5Bsrc%3AORG-BALI%5D',
            'lokasi/balikpapan' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Balikpapan%20%5Bsrc%3AORG-BPN%5D',
            'lokasi/bandung' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Bandung%20%5Bsrc%3AORG-BDG%5D',
            'lokasi/batam' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Batam%20%5Bsrc%3AORG-BTM%5D',
            'lokasi/bekasi' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Bekasi%20%5Bsrc%3AORG-BKS%5D',
            'lokasi/bogor' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Bogor%20%5Bsrc%3AORG-BGR%5D',
            'lokasi/cikarang' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Cikarang%20%5Bsrc%3AORG-CKR%5D',
            'lokasi/cirebon' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Cirebon%20%5Bsrc%3AORG-CRB%5D',
            'lokasi/depok' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Depok%20%5Bsrc%3AORG-DPK%5D',
            'lokasi/jakarta' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20%5Bsrc%3AORG-JKT%5D',
            'lokasi/jakarta/jakarta-barat' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20Barat%20%5Bsrc%3AORG-WST%5D',
            'lokasi/jakarta/jakarta-barat/mangga-besar' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Mangga%20Besar%20%5Bsrc%3AORG-MGB%5D',
            'lokasi/jakarta/jakarta-barat/puri-indah' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Puri%20Indah%20%5Bsrc%3AORG-PUR%5D',
            'lokasi/jakarta/jakarta-barat/tanjung-duren' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Tanjung%20Duren%20%5Bsrc%3AORG-TJD%5D',
            'lokasi/jakarta/jakarta-pusat' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20Pusat%20%5Bsrc%3AORG-CTL%5D',
            'lokasi/jakarta/jakarta-selatan' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20Selatan%20%5Bsrc%3AORG-STH%5D',
            'lokasi/jakarta/jakarta-selatan/pondok-indah' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Pondok%20Indah%20%5Bsrc%3AORG-ART%5D',
            'lokasi/jakarta/jakarta-selatan/tebet' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Tebet%20%5Bsrc%3AORG-TBT%5D',
            'lokasi/jakarta/jakarta-timur' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20Timur%20%5Bsrc%3AORG-EST%5D',
            'lokasi/jakarta/jakarta-timur/jgc' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20JGC%20%5Bsrc%3AORG-JGC%5D',
            'lokasi/jakarta/jakarta-timur/rawamangun' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Rawamangun%20%5Bsrc%3AORG-RMW%5D',
            'lokasi/jakarta/jakarta-utara' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jakarta%20Utara%20%5Bsrc%3AORG-NTH%5D',
            'lokasi/jakarta/jakarta-utara/kelapa-gading' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Kelapa%20Gading%20%5Bsrc%3AORG-KGD%5D',
            'lokasi/jakarta/jakarta-utara/pik' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20PIK%20%5Bsrc%3AORG-PIK%5D',
            'lokasi/jogja' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Jogja%20%5Bsrc%3AORG-JGJ%5D',
            'lokasi/makassar' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Makassar%20%5Bsrc%3AORG-MKS%5D',
            'lokasi/malang' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Malang%20%5Bsrc%3AORG-MLG%5D',
            'lokasi/manado' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Manado%20%5Bsrc%3AORG-MND%5D',
            'lokasi/medan' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Medan%20%5Bsrc%3AORG-MDN%5D',
            'lokasi/palembang' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Palembang%20%5Bsrc%3AORG-PLB%5D',
            'lokasi/pekanbaru' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Pekanbaru%20%5Bsrc%3AORG-PKB%5D',
            'lokasi/semarang' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Semarang%20%5Bsrc%3AORG-SMG%5D',
            'lokasi/solo' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Solo%20%5Bsrc%3AORG-SOL%5D',
            'lokasi/surabaya' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Surabaya%20%5Bsrc%3AORG-SBY%5D',
            'lokasi/tangerang' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Tangerang%20%5Bsrc%3AORG-TGR%5D',
            'lokasi/tangerang/gading-serpong' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Gading%20Serpong%20%5Bsrc%3AORG-GDS%5D',
            'lokasi/tangerang/greenlake' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Greenlake%20%5Bsrc%3AORG-GLK%5D',
            'lokasi/tangerang/karawaci' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Karawaci%20%5Bsrc%3AORG-KWC%5D',
            'lokasi/tangerang-selatan' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Tangerang%20Selatan%20%5Bsrc%3AORG-TGS%5D',
            'lokasi/tangerang-selatan/bintaro' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20Bintaro%20%5Bsrc%3AORG-BTR%5D',
            'lokasi/tangerang-selatan/bsd' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20sozo%20di%20Klinik%20Kecantikan%20BSD%20%5Bsrc%3AORG-BSD%5D',

            // --- Product (8 path) ---
            'product' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20Produk%20di%20Sozo%20%5Bsrc%3AORG-Produk%5D',
            'product/moisturizer-luminous-silk' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20moisturizer%20luminous%20silk%20Sozo%20%5Bsrc%3AORG-MLS%5D',
            'product/obat-cream-acne-jerawat' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20obat%20cream%20acne%20jerawat%20Sozo%20%5Bsrc%3AORG-OBAJ%5D',
            'product/pelembap-wajah' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20pelembap%20wajah%20di%20Sozo%20%5Bsrc%3AORG-pelembap%5D',
            'product/pembersih-wajah-toner' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20pembersih%20wajah%20toner%20di%20Sozo%20%5Bsrc%3AORG-PWT%5D',
            'product/serum-pencerah-wajah' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20serum%20pencerah%20wajah%20di%20Sozo%20%5Bsrc%3AORG-SPW%5D',
            'product/sunscreen' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20produk%20sunscreen%20di%20Sozo%20%5Bsrc%3AORG-sunscreen%5D',
            'product/suplement-obat-diet-slimming' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20Suplemen%20Pelangsing%20di%20Sozo%20%5Bsrc%3AORG-Sup%5D',

            // --- Promo (1 path) ---
            'promo' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20%20di%20Sozo%20%5Bsrc%3AORG-Promo%5D',
        );
    }
}

if (!function_exists('sozo_gpromo_resolve_wa_url')) {
    function sozo_gpromo_resolve_wa_url($path, $cfg) {
        $map = sozo_gpromo_wa_map();
        if ($path !== '' && isset($map[$path])) {
            return $map[$path];
        }
        return (string) $cfg['default_wa_url'];
    }
}

if (!function_exists('sozo_gpromo_render')) {
    add_action('wp_footer', 'sozo_gpromo_render', 99);

    function sozo_gpromo_render() {
        static $rendered = false;
        if ($rendered) {
            return;
        }

        $cfg  = sozo_gpromo_config();
        $path = sozo_gpromo_current_path();

        if (!sozo_gpromo_should_render($cfg, $path)) {
            return;
        }

        $rendered   = true;
        $wa_url     = sozo_gpromo_resolve_wa_url($path, $cfg);
        $title      = (string) $cfg['title'];
        $subtitle   = (string) $cfg['subtitle'];
        $cta_label  = (string) $cfg['cta_label'];
        $aria_label = (string) $cfg['aria_label'];
        $end_iso    = (string) $cfg['end_datetime'];
        ?>
<!-- ==================== SOZO GLOBAL FLOATING PROMO COUNTDOWN ==================== -->
<style id="sozoGlobalFloatPromoStyles">
  /* Ruang ekstra di bawah section FAQ agar tidak tertutup banner (hanya aktif saat banner global jalan) */
  html body.sozo-gpromo-active .sozo-faq-section,
  html body.sozo-gpromo-active .soz-faq-section,
  html body.sozo-gpromo-active .rs-faq,
  html body.sozo-gpromo-active .sb-faq {
    padding-bottom: 120px !important;
  }

  /* Sembunyikan semua floating WA lain (termasuk #rsWaFloat yang punya scroll listener sendiri) */
  body.sozo-gpromo-active [data-sozo-gpromo-dup="1"],
  body.sozo-gpromo-open .sozo-wa-float,
  body.sozo-gpromo-open .sozo-wa-float-btn,
  body.sozo-gpromo-open .sozo-floating-wa,
  body.sozo-gpromo-open .sozo-home-wa-float,
  body.sozo-gpromo-open #rsWaFloat,
  body.sozo-gpromo-open #exWaFloat,
  body.sozo-gpromo-open #sbWaFloat,
  body.sozo-gpromo-open #sozoGlobalWaFloat {
    display: none !important;
  }

  /* Floating Promo Countdown Bar (Year End Glow x Sozo) */
  .sozo-gpromo {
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

  .sozo-gpromo.is-visible {
    opacity: 1 !important;
    transform: translateX(-50%) translateY(0) !important;
    pointer-events: auto !important;
  }

  .sozo-gpromo.is-dismissed {
    opacity: 0 !important;
    transform: translateX(-50%) translateY(20px) !important;
    pointer-events: none !important;
  }

  .sozo-gpromo *,
  .sozo-gpromo *::before,
  .sozo-gpromo *::after {
    box-sizing: border-box !important;
  }

  .sozo-gpromo__inner {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 16px !important;
  }

  .sozo-gpromo__copy {
    display: flex !important;
    flex-direction: column !important;
    gap: 2px !important;
    min-width: 0 !important;
  }

  .sozo-gpromo__title {
    font-size: 14.5px !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    color: #FFFFFF !important;
    margin: 0 !important;
    white-space: nowrap !important;
  }

  .sozo-gpromo__spark {
    color: #FCE0D8 !important;
    margin-inline: 3px !important;
  }

  .sozo-gpromo__sub {
    font-size: 11.5px !important;
    font-weight: 400 !important;
    line-height: 1.35 !important;
    color: rgba(255, 245, 240, 0.86) !important;
    margin: 0 !important;
    white-space: nowrap !important;
  }

  .sozo-gpromo__timer {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    flex: none !important;
  }

  .sozo-gpromo__box {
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

  .sozo-gpromo__sep {
    font-size: 15px !important;
    font-weight: 700 !important;
    color: #FCE0D8 !important;
    line-height: 1 !important;
  }

  .sozo-gpromo__actions {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex: none !important;
  }

  .sozo-gpromo__cta,
  .sozo-gpromo__cta:visited {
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

  .sozo-gpromo__cta:hover {
    background-color: #E9DFD5 !important;
    color: #1A2080 !important;
    transform: translateY(-1px) !important;
  }

  .sozo-gpromo__close {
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

  .sozo-gpromo__close:hover {
    background: rgba(255, 255, 255, 0.24) !important;
  }

  /* Tema New Year, New Beauty (aktif otomatis mulai 1 Jan 2027 via class .is-ny) */
  .sozo-gpromo.is-ny {
    background:
      radial-gradient(circle at 12% 28%, rgba(255, 227, 163, 0.55) 0, rgba(255, 227, 163, 0) 2.5px),
      radial-gradient(circle at 36% 74%, rgba(255, 255, 255, 0.45) 0, rgba(255, 255, 255, 0) 2px),
      radial-gradient(circle at 74% 22%, rgba(255, 227, 163, 0.5) 0, rgba(255, 227, 163, 0) 2.5px),
      radial-gradient(circle at 92% 80%, rgba(255, 255, 255, 0.4) 0, rgba(255, 255, 255, 0) 2px),
      linear-gradient(100deg, #5A1253 0%, #7E2275 48%, #A8479C 100%) !important;
    border-color: rgba(255, 214, 245, 0.38) !important;
    box-shadow: 0 14px 36px rgba(74, 12, 68, 0.32) !important;
  }
  .sozo-gpromo.is-ny .sozo-gpromo__spark { color: #FFE3A3 !important; }
  .sozo-gpromo.is-ny .sozo-gpromo__sub { color: rgba(255, 240, 252, 0.9) !important; }
  .sozo-gpromo.is-ny .sozo-gpromo__box { background-color: #FFF6FD !important; border-color: #F1D4EE !important; color: #6E1765 !important; box-shadow: 0 2px 6px rgba(60, 8, 55, 0.18) !important; }
  .sozo-gpromo.is-ny .sozo-gpromo__sep { color: #FFD9F2 !important; }
  .sozo-gpromo.is-ny .sozo-gpromo__cta,
  .sozo-gpromo.is-ny .sozo-gpromo__cta:visited { color: #6E1765 !important; }
  .sozo-gpromo.is-ny .sozo-gpromo__cta:hover { background-color: #FBE7F6 !important; color: #6E1765 !important; }

  /* Floating WhatsApp "Buat Jadwal" (muncul tepat 1 tombol setelah banner ditutup) */
  .sozo-gpromo-wa,
  .sozo-gpromo-wa:visited {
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

  .sozo-gpromo-wa.is-hidden {
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transform: translateY(10px) !important;
  }

  .sozo-gpromo-wa:hover {
    background-color: #1A2080 !important;
    color: #FFFFFF !important;
    transform: translateY(-1px) !important;
  }

  .sozo-gpromo-wa:focus-visible {
    outline: 2px solid #1A2080 !important;
    outline-offset: 3px !important;
  }

  .sozo-gpromo-wa svg {
    width: 18px !important;
    height: 18px !important;
    flex: none !important;
  }

  @media (max-width: 768px) {
    html body.sozo-gpromo-active .sozo-faq-section,
    html body.sozo-gpromo-active .soz-faq-section,
    html body.sozo-gpromo-active .rs-faq,
    html body.sozo-gpromo-active .sb-faq {
      padding-bottom: 148px !important;
    }

    .sozo-gpromo {
      bottom: 10px !important;
      width: calc(100% - 20px) !important;
      max-width: 400px !important;
      border-radius: 14px !important;
      padding: 11px 14px 12px 14px !important;
    }

    .sozo-gpromo__inner {
      flex-direction: column !important;
      align-items: center !important;
      text-align: center !important;
      gap: 8px !important;
    }

    .sozo-gpromo__copy {
      align-items: center !important;
      padding: 0 22px !important;
    }

    .sozo-gpromo__title {
      font-size: 13px !important;
      white-space: normal !important;
    }

    .sozo-gpromo__sub {
      font-size: 10.5px !important;
      white-space: normal !important;
    }

    .sozo-gpromo__timer {
      gap: 5px !important;
    }

    .sozo-gpromo__box {
      min-width: 32px !important;
      height: 31px !important;
      font-size: 13px !important;
      border-radius: 7px !important;
    }

    .sozo-gpromo__sep {
      font-size: 13px !important;
    }

    .sozo-gpromo__actions {
      width: 100% !important;
      justify-content: center !important;
    }

    .sozo-gpromo__cta {
      padding: 8px 20px !important;
      font-size: 11.5px !important;
    }

    .sozo-gpromo__close {
      position: absolute !important;
      top: 8px !important;
      right: 8px !important;
      width: 24px !important;
      height: 24px !important;
      background: rgba(255, 255, 255, 0.14) !important;
    }

    .sozo-gpromo-wa,
    .sozo-gpromo-wa:visited {
      right: 16px !important;
      bottom: 24px !important;
      gap: 6px !important;
      height: 42px !important;
      padding: 0 16px !important;
      font-size: 12px !important;
    }

    .sozo-gpromo-wa svg {
      width: 16px !important;
      height: 16px !important;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .sozo-gpromo,
    .sozo-gpromo-wa,
    .sozo-gpromo-wa:hover {
      transform: none !important;
      transition: none !important;
    }
  }
</style>

<aside class="sozo-gpromo" id="sozoGlobalFloatPromo" role="region" aria-label="<?php echo esc_attr($aria_label); ?>">
  <div class="sozo-gpromo__inner">
    <div class="sozo-gpromo__copy">
      <p class="sozo-gpromo__title">
        <span class="sozo-gpromo__spark" aria-hidden="true">&#10022;</span><span id="sozoGlobalPromoTitle"><?php echo esc_html($title); ?></span><span class="sozo-gpromo__spark" aria-hidden="true">&#10022;</span>
      </p>
      <p class="sozo-gpromo__sub" id="sozoGlobalPromoSub"><?php echo esc_html($subtitle); ?></p>
    </div>

    <div class="sozo-gpromo__timer" aria-label="Sisa waktu promo">
      <span class="sozo-gpromo__box" id="sozoGlobalCdDays">00</span>
      <span class="sozo-gpromo__sep" aria-hidden="true">:</span>
      <span class="sozo-gpromo__box" id="sozoGlobalCdHours">00</span>
      <span class="sozo-gpromo__sep" aria-hidden="true">:</span>
      <span class="sozo-gpromo__box" id="sozoGlobalCdMins">00</span>
      <span class="sozo-gpromo__sep" aria-hidden="true">:</span>
      <span class="sozo-gpromo__box" id="sozoGlobalCdSecs">00</span>
    </div>

    <div class="sozo-gpromo__actions">
      <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" data-wa-src="organic" class="sozo-gpromo__cta sozo-master-cta" id="sozoGlobalFloatPromoCta">
        <span><?php echo esc_html($cta_label); ?></span>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14"></path>
          <path d="m12 5 7 7-7 7"></path>
        </svg>
      </a>
      <button type="button" class="sozo-gpromo__close" id="sozoGlobalFloatPromoClose" aria-label="Tutup banner promo">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>
</aside>

<a href="<?php echo esc_url($wa_url); ?>"
   class="sozo-gpromo-wa is-hidden sozo-master-cta"
   id="sozoGlobalWaFloat"
   target="_blank"
   rel="noopener noreferrer"
   data-wa-src="organic"
   aria-label="Buat Jadwal via WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
  </svg>
  <span>Buat Jadwal</span>
</a>

<script data-no-optimize="1">
(function() {
  function initSozoGlobalFloatPromo() {
    var bar = document.getElementById('sozoGlobalFloatPromo');
    var fab = document.getElementById('sozoGlobalWaFloat');
    var styleEl = document.getElementById('sozoGlobalFloatPromoStyles');
    if (!bar || bar.dataset.init) return;

    /* Guard client-side untuk excluded_paths (antisipasi cache/routing) */
    var excludedPaths = <?php echo wp_json_encode(isset($cfg['excluded_paths']) && is_array($cfg['excluded_paths']) ? array_values($cfg['excluded_paths']) : array()); ?>;
    var curPath = (window.location.pathname || '').replace(/^\/+|\/+$/g, '').toLowerCase();
    for (var ei = 0; ei < excludedPaths.length; ei++) {
      var ex = String(excludedPaths[ei] || '').replace(/^\/+|\/+$/g, '').toLowerCase();
      if (ex && (curPath === ex || curPath.indexOf(ex + '/') === 0)) {
        if (bar.parentNode) bar.parentNode.removeChild(bar);
        if (fab && fab.parentNode) fab.parentNode.removeChild(fab);
        if (styleEl && styleEl.parentNode) styleEl.parentNode.removeChild(styleEl);
        return;
      }
    }

    /* Guard anti-dobel: jika halaman sudah memasang #sozoFloatPromo manual, batalkan versi global */
    if (document.getElementById('sozoFloatPromo')) {
      if (bar.parentNode) bar.parentNode.removeChild(bar);
      if (fab && fab.parentNode) fab.parentNode.removeChild(fab);
      if (styleEl && styleEl.parentNode) styleEl.parentNode.removeChild(styleEl);
      return;
    }

    /* Jadwal promo per fase (dipilih di browser berdasarkan jam pengunjung, aman dari cache) */
    var phases = <?php echo wp_json_encode(isset($cfg['phases']) && is_array($cfg['phases']) ? array_values($cfg['phases']) : array()); ?>;
    if (!phases.length) {
      phases = [{ end: <?php echo wp_json_encode($end_iso); ?>, theme: '', title: '', subtitle: '', aria: '' }];
    }
    var titleEl = document.getElementById('sozoGlobalPromoTitle');
    var subEl = document.getElementById('sozoGlobalPromoSub');
    var targetTime = NaN;

    function applyPhase() {
      var now = Date.now();
      for (var pi = 0; pi < phases.length; pi++) {
        var endTs = new Date(phases[pi].end).getTime();
        if (!isNaN(endTs) && now < endTs) {
          var ph = phases[pi];
          targetTime = endTs;
          bar.classList.toggle('is-ny', ph.theme === 'ny');
          if (ph.title && titleEl) titleEl.textContent = ph.title;
          if (ph.subtitle && subEl) subEl.textContent = ph.subtitle;
          if (ph.aria) bar.setAttribute('aria-label', ph.aria);
          return true;
        }
      }
      return false;
    }

    if (!applyPhase()) {
      if (bar.parentNode) bar.parentNode.removeChild(bar);
      if (fab && fab.parentNode) fab.parentNode.removeChild(fab);
      return;
    }

    bar.dataset.init = 'true';
    document.body.classList.add('sozo-gpromo-active', 'sozo-gpromo-open');

    if (bar.parentElement !== document.body) document.body.appendChild(bar);
    if (fab && fab.parentElement !== document.body) document.body.appendChild(fab);

    function findFixedContainer(el) {
      var cur = el;
      for (var i = 0; i < 4 && cur && cur !== document.body && cur !== document.documentElement; i++) {
        if (window.getComputedStyle(cur).position === 'fixed') {
          /* Hanya ambil elemen tombol sendiri atau wrapper kecil khusus 1 tombol (jangan pernah modal/drawer) */
          if (cur === el || cur.querySelectorAll('a, button').length === 1) {
            return cur;
          }
          return null;
        }
        cur = cur.parentElement;
      }
      return null;
    }

    function hideExternalFabs() {
      var candidates = document.querySelectorAll('.sozo-wa-float, .sozo-wa-float-btn, .sozo-floating-wa, .sozo-home-wa-float, #rsWaFloat, #exWaFloat, #sbWaFloat, a[href*="whatsapp.com"], a[href*="wa.me"], button');
      candidates.forEach(function(el) {
        if (el === fab || el === bar) return;
        if (bar.contains(el)) return;
        if (el.closest('header, nav, [role="dialog"], [aria-modal="true"], .sozo-navbar, .sozo-nav-wrapper, .sozo-nav-container, .elementor-location-header, .elementor-popup-modal')) return;

        var isKnown = el.classList.contains('sozo-wa-float')
          || el.classList.contains('sozo-wa-float-btn')
          || el.classList.contains('sozo-floating-wa')
          || el.classList.contains('sozo-home-wa-float')
          || el.id === 'rsWaFloat'
          || el.id === 'exWaFloat'
          || el.id === 'sbWaFloat';

        var label = (el.getAttribute('aria-label') || el.textContent || '').trim().toLowerCase();
        var href = (el.getAttribute('href') || '').toLowerCase();
        var isWaLink = href.indexOf('whatsapp.com') !== -1 || href.indexOf('wa.me') !== -1;

        if (!isKnown && label.indexOf('buat jadwal') === -1 && !isWaLink) return;

        var fixedNode = findFixedContainer(el);
        if (!isKnown && !fixedNode) return;

        var target = fixedNode || el;
        if (target === bar || target === fab) return;
        target.setAttribute('data-sozo-gpromo-dup', '1');
        target.style.setProperty('display', 'none', 'important');
      });
    }

    var elD = document.getElementById('sozoGlobalCdDays');
    var elH = document.getElementById('sozoGlobalCdHours');
    var elM = document.getElementById('sozoGlobalCdMins');
    var elS = document.getElementById('sozoGlobalCdSecs');
    var closeBtn = document.getElementById('sozoGlobalFloatPromoClose');

    var promoDismissed = false;
    var ticking = false;

    hideExternalFabs();

    function updateFabVisibility() {
      ticking = false;
      if (!fab || !promoDismissed) return;
      var zone = window.innerWidth <= 768 ? 220 : 180;
      var distanceToBottom = document.documentElement.scrollHeight - (window.scrollY + window.innerHeight);
      fab.classList.toggle('is-hidden', distanceToBottom < zone);
    }

    function pad(n) {
      return n < 10 ? '0' + n : String(n);
    }

    function updateTimer() {
      if (Date.now() >= targetTime && !applyPhase()) {
        clearInterval(timerId);
        document.body.classList.remove('sozo-gpromo-active', 'sozo-gpromo-open');
        if (bar.parentNode) bar.parentNode.removeChild(bar);
        return;
      }
      var diff = Math.max(0, targetTime - Date.now());
      var days = Math.floor(diff / 86400000);
      var hours = Math.floor((diff % 86400000) / 3600000);
      var mins = Math.floor((diff % 3600000) / 60000);
      var secs = Math.floor((diff % 60000) / 1000);
      if (elD) elD.textContent = pad(days);
      if (elH) elH.textContent = pad(hours);
      if (elM) elM.textContent = pad(mins);
      if (elS) elS.textContent = pad(secs);
    }

    updateTimer();
    var timerId = setInterval(updateTimer, 1000);

    setTimeout(function() {
      if (document.getElementById('sozoFloatPromo')) {
        clearInterval(timerId);
        document.body.classList.remove('sozo-gpromo-active', 'sozo-gpromo-open');
        document.querySelectorAll('[data-sozo-gpromo-dup="1"]').forEach(function(n) {
          n.removeAttribute('data-sozo-gpromo-dup');
          n.style.removeProperty('display');
        });
        if (bar.parentNode) bar.parentNode.removeChild(bar);
        if (fab && fab.parentNode) fab.parentNode.removeChild(fab);
        if (styleEl && styleEl.parentNode) styleEl.parentNode.removeChild(styleEl);
        return;
      }
      hideExternalFabs();
      if (!bar.classList.contains('is-dismissed')) {
        bar.classList.add('is-visible');
      }
    }, 350);

    if (closeBtn) {
      closeBtn.addEventListener('click', function() {
        promoDismissed = true;
        bar.classList.remove('is-visible');
        bar.classList.add('is-dismissed');
        document.body.classList.remove('sozo-gpromo-open');
        clearInterval(timerId);
        hideExternalFabs();
        if (fab) {
          fab.classList.remove('is-hidden');
          updateFabVisibility();
        }
      });
    }

    window.addEventListener('scroll', function() {
      if (promoDismissed && !ticking) {
        ticking = true;
        window.requestAnimationFrame(updateFabVisibility);
      }
    }, { passive: true });

    window.addEventListener('resize', function() {
      if (promoDismissed) updateFabVisibility();
    });

    window.addEventListener('load', function() {
      hideExternalFabs();
      if (promoDismissed) updateFabVisibility();
    });

    setTimeout(hideExternalFabs, 900);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSozoGlobalFloatPromo);
  } else {
    initSozoGlobalFloatPromo();
  }
})();
</script>
        <?php
    }
}
