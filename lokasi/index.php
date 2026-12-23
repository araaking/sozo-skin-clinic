<?php
/**
 * SOZO SKIN - DIREKTORI LOKASI KLINIK (/lokasi/)
 * File    : lokasi/index.php
 * Pasang  : WPCode > PHP Snippet > Run Everywhere (Auto Insert).
 *           Snippet mendaftarkan shortcode + hook canonical/redirect untuk halaman /lokasi/.
 * Pakai   : Elementor > widget "Shortcode" (bukan Text Editor), isi: [sozo_lokasi_catalog]
 * Isi     : Hook SEO (self-referencing canonical + redirect 301 ?halaman invalid + rel prev/next),
 *           JSON-LD dinamis (WebPage + BreadcrumbList), CSS !important (Elementor Safe),
 *           Hero, Search Console + Modal Provinsi, Quick Links 12 kota, Grid cabang server-side
 *           (6 cabang/halaman), Pagination <a href>, Directory 41 kota & area, Floating Promo, JS filter.
 *
 * SEO PAGINATION (Google Search Central Best Practices)
 * - Server (PHP) hanya mencetak 6 cabang sesuai ?halaman=n (seragam desktop & mobile untuk Mobile-First Indexing).
 * - Pagination memakai <a href> sequential (‹ sebelumnya, angka halaman, › berikutnya) dan selalu menautkan
 *   kembali ke halaman 1 (/lokasi/).
 * - Setiap halaman pagination memiliki URL unik (?halaman=2..N) dan self-referencing canonical via wpseo_canonical.
 * - ?halaman=1, ?halaman=0, non-numerik, atau melebihi total halaman di-redirect 301 ke /lokasi/.
 * - Filter (cari cabang & modal provinsi) berjalan di sisi klien tanpa menulis parameter ke URL.
 * - Directory Wilayah di bawah pagination menautkan seluruh 41 URL kota & sub-area secara statis (<a href>).
 * - Catatan LiteSpeed Cache: pastikan parameter 'halaman' TIDAK dimasukkan ke daftar "Drop Query Strings".
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('sozo_lok_shortcode')) {

    function sozo_lok_page_size() {
        return 6;
    }

    function sozo_lok_base_url() {
        return 'https://sozoskinclinic.com/lokasi/';
    }

    function sozo_lok_page_url($page) {
        $page = (int) $page;
        if ($page <= 1) {
            return sozo_lok_base_url();
        }
        return add_query_arg('halaman', $page, sozo_lok_base_url());
    }

    function sozo_lok_clinics() {
        return array(
            array('branch' => 'AEON Tanjung Barat', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - AEON Tanjung Barat', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-aeon-tanjung-barat/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-aeon-tanjung-barat-1.webp', 'alt' => 'Sozo Skin Clinic - AEON Tanjung Barat', 'address' => 'AEON Tanjung Barat Unit 3-23AB, Jl. Raya Tanjung Barat No. 163, RT.12/RW.4, Tanjung Barat, Kec. Jagakarsa, Kota Jakarta Selatan, DKI Jakarta 12530', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20AEON%20Tanjung%20Barat%2C%20AEON%20Tanjung%20Barat%20Unit%203-23AB%2C%20Jl.%20Raya%20Tanjung%20Barat%20No.%20163%2C%20RT.12%2FRW.4%2C%20Tanjung%20Barat%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012530'),
            array('branch' => 'Alam Sutera', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Alam Sutera', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-alam-sutera/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-alam-sutera-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Alam Sutera', 'address' => 'Ruko Jalur Sutera 25 BC-15, RT.002/RW.006, Alam Sutera, Pakualam, Kota Tangerang Selatan, Banten 15331', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Alam%20Sutera%2C%20Ruko%20Jalur%20Sutera%2025%20BC-15%2C%20RT.002%2FRW.006%2C%20Alam%20Sutera%2C%20Pakualam%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015331'),
            array('branch' => 'Arteri Pondok Indah', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Arteri Pondok Indah', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-arteri-pondok-indah/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-arteri-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Arteri Pondok Indah', 'address' => 'Jl. Iskandar Muda No.68A, RT.3/RW.2, Kec. Kby. Lama, Jakarta Selatan, DKI Jakarta 12240', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Arteri%20Pondok%20Indah%2C%20Jl.%20Iskandar%20Muda%20No.68A%2C%20RT.3%2FRW.2%2C%20Kec.%20Kby.%20Lama%2C%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012240'),
            array('branch' => 'Bali', 'province' => 'Bali', 'name' => 'Sozo Skin Clinic - Bali', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bali-renon/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bali-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bali', 'address' => 'Jl. Raya Puputan No.190 A, Renon, Denpasar Selatan, Kota Denpasar, Bali 80226', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bali%2C%20Jl.%20Raya%20Puputan%20No.190%20A%2C%20Renon%2C%20Denpasar%20Selatan%2C%20Kota%20Denpasar%2C%20Bali%2080226'),
            array('branch' => 'Bali Gatot Subroto', 'province' => 'Bali', 'name' => 'Sozo Skin Clinic - Bali Gatot Subroto', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bali-gatot-subroto/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bali-gatot-subroto-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bali Gatot Subroto', 'address' => 'Jl. Gatot Subroto Timur No. 279, Dauh Puri Kaja, Kec. Denpasar Utara, Kota Denpasar, Bali 80237', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bali%20Gatot%20Subroto%2C%20Jl.%20Gatot%20Subroto%20Timur%20No.%20279%2C%20Dauh%20Puri%20Kaja%2C%20Kec.%20Denpasar%20Utara%2C%20Kota%20Denpasar%2C%20Bali%2080237'),
            array('branch' => 'Balikpapan', 'province' => 'Kalimantan Timur', 'name' => 'Sozo Skin Clinic - Balikpapan', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-balikpapan-ruhui-rahayu/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-balikpapan-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Balikpapan', 'address' => 'Jl. Ruhui Rahayu Ring Road No. 1, Sepinggan, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur 76115', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Balikpapan%2C%20Jl.%20Ruhui%20Rahayu%20Ring%20Road%20No.%201%2C%20Sepinggan%2C%20Kec.%20Balikpapan%20Selatan%2C%20Kota%20Balikpapan%2C%20Kalimantan%20Timur%2076115'),
            array('branch' => 'Balikpapan Superblock', 'province' => 'Kalimantan Timur', 'name' => 'Sozo Skin Clinic - Balikpapan Superblock', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-balikpapan-superblock/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-balikpapan-superblock-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Balikpapan Superblock', 'address' => 'Ruko Komplek Balikpapan Super Blok (BSB) Blok E-20, Jl. Jenderal Sudirman, Gunung Bahagia, Kec. Balikpapan Selatan, Kota Balikpapan, Kalimantan Timur 76114', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Balikpapan%20Superblock%2C%20Ruko%20Komplek%20Balikpapan%20Super%20Blok%20(BSB)%20Blok%20E-20%2C%20Jl.%20Jenderal%20Sudirman%2C%20Gunung%20Bahagia%2C%20Kec.%20Balikpapan%20Selatan%2C%20Kota%20Balikpapan%2C%20Kalimantan%20Timur%2076114'),
            array('branch' => 'Bandung Buah Batu', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bandung Buah Batu', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bandung-buah-batu/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bandung-buah-batu-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bandung Buah Batu', 'address' => 'Jl. Buah Batu No. 250, Cijagra, Kec. Lengkong, Kota Bandung, Jawa Barat 40265', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bandung%20Buah%20Batu%2C%20Jl.%20Buah%20Batu%20No.%20250%2C%20Cijagra%2C%20Kec.%20Lengkong%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040265'),
            array('branch' => 'Bandung Paskal', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bandung Paskal', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bandung-paskal/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bandung-paskal-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bandung Paskal', 'address' => 'Jl. Pajajaran No. 68, Pamoyanan, Kec. Cicendo, Kota Bandung, Jawa Barat 40173', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bandung%20Paskal%2C%20Jl.%20Pajajaran%20No.%2068%2C%20Pamoyanan%2C%20Kec.%20Cicendo%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040173'),
            array('branch' => 'Bandung Summarecon', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bandung Summarecon', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bandung-summarecon/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-bandung-summarecon-1.webp', 'alt' => 'Sozo Skin Clinic - Bandung Summarecon', 'address' => 'Ruko Topaz Commercial No. 22, Summarecon Bandung, Cisaranten Kidul, Kec. Gedebage, Kota Bandung, Jawa Barat 40295', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bandung%20Summarecon%2C%20Ruko%20Topaz%20Commercial%20No.%2022%2C%20Summarecon%20Bandung%2C%20Cisaranten%20Kidul%2C%20Kec.%20Gedebage%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040295'),
            array('branch' => 'Bandung Surya Sumantri', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bandung Surya Sumantri', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bandung-surya-sumantri/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bandung-surya-sumantri-1.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bandung Surya Sumantri', 'address' => 'Jl. Prof. Surya Sumantri No. 156, Sukagalih, Kec. Sukajadi, Kota Bandung, Jawa Barat 40164', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bandung%20Surya%20Sumantri%2C%20Jl.%20Prof.%20Surya%20Sumantri%20No.%20156%2C%20Sukagalih%2C%20Kec.%20Sukajadi%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040164'),
            array('branch' => 'Banjarmasin', 'province' => 'Kalimantan Selatan', 'name' => 'Sozo Skin Clinic - Banjarmasin', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-banjarmasin/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-banjarmasin-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Banjarmasin', 'address' => 'Jl. Ahmad Yani KM 5,7 No. 7A, RT.008/RW.001, Pemurus Dalam, Kec. Banjarmasin Selatan, Kota Banjarmasin, Kalimantan Selatan 70238', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Banjarmasin%2C%20Jl.%20Ahmad%20Yani%20KM%205%2C7%20No.%207A%2C%20RT.008%2FRW.001%2C%20Pemurus%20Dalam%2C%20Kec.%20Banjarmasin%20Selatan%2C%20Kota%20Banjarmasin%2C%20Kalimantan%20Selatan%2070238'),
            array('branch' => 'Batam', 'province' => 'Kepulauan Riau', 'name' => 'Sozo Skin Clinic - Batam', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-batam/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-batam-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Batam', 'address' => 'Teluk Tering, Kec. Batam Kota, Kota Batam, Kepulauan Riau 29444', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Batam%2C%20Teluk%20Tering%2C%20Kec.%20Batam%20Kota%2C%20Kota%20Batam%2C%20Kepulauan%20Riau%2029444'),
            array('branch' => 'Bekasi', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bekasi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bekasi-jakasampurna/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bekasi-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bekasi', 'address' => 'Jl. Cemara Raya No. 1, Kavling 10D, RT.003/RW.006A, Jakasampurna, Kota Bekasi, Jawa Barat 17145', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bekasi%2C%20Jl.%20Cemara%20Raya%20No.%201%2C%20Kavling%2010D%2C%20RT.003%2FRW.006A%2C%20Jakasampurna%2C%20Kota%20Bekasi%2C%20Jawa%20Barat%2017145'),
            array('branch' => 'Bekasi Grand Galaxy', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bekasi Grand Galaxy', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bekasi-grand-galaxy/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bekasi-grand-luxury-1.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bekasi Grand Galaxy', 'address' => 'Jl. Boulevard Raya RGA No. 67, RT.001/RW.002, Jaka Setia, Kec. Bekasi Selatan, Kota Bekasi, Jawa Barat 17147', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bekasi%20Grand%20Galaxy%2C%20Jl.%20Boulevard%20Raya%20RGA%20No.%2067%2C%20RT.001%2FRW.002%2C%20Jaka%20Setia%2C%20Kec.%20Bekasi%20Selatan%2C%20Kota%20Bekasi%2C%20Jawa%20Barat%2017147'),
            array('branch' => 'Bekasi Summarecon', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bekasi Summarecon', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bekasi-summarecon/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bekasi-sumarecon-1.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bekasi Summarecon', 'address' => 'Ruko Emerald Commercial Blok UA No. 27, RT.004/RW.011, Marga Mulya, Kec. Bekasi Utara, Kota Bekasi, Jawa Barat 17123', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bekasi%20Summarecon%2C%20Ruko%20Emerald%20Commercial%20Blok%20UA%20No.%2027%2C%20RT.004%2FRW.011%2C%20Marga%20Mulya%2C%20Kec.%20Bekasi%20Utara%2C%20Kota%20Bekasi%2C%20Jawa%20Barat%2017123'),
            array('branch' => 'Bendungan Hilir', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Bendungan Hilir', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bendungan-hilir/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bendungan-hilir-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bendungan Hilir', 'address' => 'Jl. Bendungan Hilir No. 7, RT.11/RW.3, Bendungan Hilir, Kec. Tanah Abang, Kota Jakarta Pusat, DKI Jakarta 10210', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bendungan%20Hilir%2C%20Jl.%20Bendungan%20Hilir%20No.%207%2C%20RT.11%2FRW.3%2C%20Bendungan%20Hilir%2C%20Kec.%20Tanah%20Abang%2C%20Kota%20Jakarta%20Pusat%2C%20DKI%20Jakarta%2010210'),
            array('branch' => 'Binjai', 'province' => 'Sumatera Utara', 'name' => 'Sozo Skin Clinic - Binjai', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-binjai/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-binjai-1.webp', 'alt' => 'Sozo Skin Clinic - Binjai', 'address' => 'Jl. Soekarno Hatta (Binjai Supermall), Kel. Timbang Langkat, Kec. Binjai Timur, Binjai, Sumatera Utara 20735', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Binjai%2C%20Jl.%20Soekarno%20Hatta%20(Binjai%20Supermall)%2C%20Kel.%20Timbang%20Langkat%2C%20Kec.%20Binjai%20Timur%2C%20Binjai%2C%20Sumatera%20Utara%2020735'),
            array('branch' => 'Bintaro', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Bintaro', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bintaro-sektor-5/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bintaro-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bintaro', 'address' => 'Jl. Bintaro Utama 5 No. 27, Blok EA 2 Lantai 2, Bintaro Jaya, Pd. Ranji, Kec. Ciputat Timur, Kota Tangerang Selatan, Banten 15224', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bintaro%2C%20Jl.%20Bintaro%20Utama%205%20No.%2027%2C%20Blok%20EA%202%20Lantai%202%2C%20Bintaro%20Jaya%2C%20Pd.%20Ranji%2C%20Kec.%20Ciputat%20Timur%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015224'),
            array('branch' => 'Bintaro Sektor 7', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Bintaro Sektor 7', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bintaro-sektor-7/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bintaro-sektor7-1.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bintaro Sektor 7', 'address' => 'Ruko Kebayoran Arcade 1, Jl. Boulevard Bintaro Jaya Sektor 7, Pd. Jaya, Kec. Pondok Aren, Kota Tangerang Selatan, Banten 15220', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bintaro%20Sektor%207%2C%20Ruko%20Kebayoran%20Arcade%201%2C%20Jl.%20Boulevard%20Bintaro%20Jaya%20Sektor%207%2C%20Pd.%20Jaya%2C%20Kec.%20Pondok%20Aren%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015220'),
            array('branch' => 'Bogor', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bogor', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bogor-bangbarung/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bogor-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bogor', 'address' => 'Jl. Bangbarung Raya No.24, RT.02/RW.07, Bantarjati, Kec. Bogor Utara, Kota Bogor, Jawa Barat 16153', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bogor%2C%20Jl.%20Bangbarung%20Raya%20No.24%2C%20RT.02%2FRW.07%2C%20Bantarjati%2C%20Kec.%20Bogor%20Utara%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016153'),
            array('branch' => 'Bogor Taman Yasmin', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Bogor Taman Yasmin', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bogor-taman-yasmin/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bogor-taman-yasamin-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Bogor Taman Yasmin', 'address' => 'Komplek Ruko Permata Yasmin, Jl. Brigjen Saptadji Hadiprawira No. 1 & 2, Cilendek Barat, Bogor Barat, Kota Bogor, Jawa Barat 16112', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Bogor%20Taman%20Yasmin%2C%20Komplek%20Ruko%20Permata%20Yasmin%2C%20Jl.%20Brigjen%20Saptadji%20Hadiprawira%20No.%201%20%26%202%2C%20Cilendek%20Barat%2C%20Bogor%20Barat%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016112'),
            array('branch' => 'BSD', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - BSD', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-bsd/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-bsd-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - BSD', 'address' => 'Ruko Pasar Modern Timur 2, Jl. Letnan Sutopo Blok AA Nomor 25-26, Bumi Serpong Damai, Rawa Mekar Jaya, Kec. Serpong, Kota Tangerang Selatan, Banten 15318', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20BSD%2C%20Ruko%20Pasar%20Modern%20Timur%202%2C%20Jl.%20Letnan%20Sutopo%20Blok%20AA%20Nomor%2025-26%2C%20Bumi%20Serpong%20Damai%2C%20Rawa%20Mekar%20Jaya%2C%20Kec.%20Serpong%2C%20Kota%20Tangerang%20Selatan%2C%20Banten%2015318'),
            array('branch' => 'Cibinong', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cibinong', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cibinong/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/10/sozo-skin-clinic-cibinong-1.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Cibinong', 'address' => 'Jl. Raya Jakarta-Bogor KM 45 No. 43A, Pakansari, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16195', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cibinong%2C%20Jl.%20Raya%20Jakarta-Bogor%20KM%2045%20No.%2043A%2C%20Pakansari%2C%20Kec.%20Cibinong%2C%20Kabupaten%20Bogor%2C%20Jawa%20Barat%2016195'),
            array('branch' => 'Cibubur Transyogi', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cibubur Transyogi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cibubur-transyogi/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-cibubur-transyogi-1.webp', 'alt' => 'Sozo Skin Clinic - Cibubur Transyogi', 'address' => 'Cibubur Point Automotive Center, Ruko Blok A No. 9, Jl. Alternatif Cibubur, Harjamukti, Kec. Cimanggis, Kota Depok, Jawa Barat 16454', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cibubur%20Transyogi%2C%20Cibubur%20Point%20Automotive%20Center%2C%20Ruko%20Blok%20A%20No.%209%2C%20Jl.%20Alternatif%20Cibubur%2C%20Harjamukti%2C%20Kec.%20Cimanggis%2C%20Kota%20Depok%2C%20Jawa%20Barat%2016454'),
            array('branch' => 'Cikarang', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cikarang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cikarang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-cikarang-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Cikarang', 'address' => 'Ruko CBC Cikarang Blok A2, Jl. Raya Cikarang - Cibarusah, Serang, Kec. Cikarang Selatan, Kabupaten Bekasi, Jawa Barat 17530', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cikarang%2C%20Ruko%20CBC%20Cikarang%20Blok%20A2%2C%20Jl.%20Raya%20Cikarang%20-%20Cibarusah%2C%20Serang%2C%20Kec.%20Cikarang%20Selatan%2C%20Kabupaten%20Bekasi%2C%20Jawa%20Barat%2017530'),
            array('branch' => 'Ciledug Petukangan', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Ciledug Petukangan', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-ciledug-petukangan/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-ciledug-petukangan-1.webp', 'alt' => 'Sozo Skin Clinic - Ciledug Petukangan', 'address' => 'Jl. Ciledug Raya No. 1, RT.004/RW.001, Cipadu, Kec. Larangan, Kota Tangerang, Banten 15154', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Ciledug%20Petukangan%2C%20Jl.%20Ciledug%20Raya%20No.%201%2C%20RT.004%2FRW.001%2C%20Cipadu%2C%20Kec.%20Larangan%2C%20Kota%20Tangerang%2C%20Banten%2015154'),
            array('branch' => 'Cimahi', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cimahi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cimahi/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-cimahi-1.webp', 'alt' => 'Sozo Skin Clinic - Cimahi', 'address' => 'Jl. Jend. H. Amir Machmud (Jl. Raya Barat) No. 749 C, Kel. Padasuka, Kec. Cimahi Tengah, Cimahi, Jawa Barat 40526', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cimahi%2C%20Jl.%20Jend.%20H.%20Amir%20Machmud%20(Jl.%20Raya%20Barat)%20No.%20749%20C%2C%20Kel.%20Padasuka%2C%20Kec.%20Cimahi%20Tengah%2C%20Cimahi%2C%20Jawa%20Barat%2040526'),
            array('branch' => 'Cinere', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cinere', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cinere/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-cinere-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Cinere', 'address' => 'Jl. Cinere Raya No. 9, Cinere, Kec. Cinere, Kota Depok, Jawa Barat 16514', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cinere%2C%20Jl.%20Cinere%20Raya%20No.%209%2C%20Cinere%2C%20Kec.%20Cinere%2C%20Kota%20Depok%2C%20Jawa%20Barat%2016514'),
            array('branch' => 'Cirebon', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Cirebon', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cirebon/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-cirebon-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Cirebon', 'address' => 'Komplek CSB (Cirebon Super Block) Office Park Kav. No. 5, Jl. Dr. Cipto Mangunkusumo, Pekiringan, Kec. Kesambi, Kota Cirebon, Jawa Barat 45131', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Cirebon%2C%20Komplek%20CSB%20(Cirebon%20Super%20Block)%20Office%20Park%20Kav.%20No.%205%2C%20Jl.%20Dr.%20Cipto%20Mangunkusumo%2C%20Pekiringan%2C%20Kec.%20Kesambi%2C%20Kota%20Cirebon%2C%20Jawa%20Barat%2045131'),
            array('branch' => 'Citra Raya', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Citra Raya', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-citra-raya/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-citra-raya-1.webp', 'alt' => 'Sozo Skin Clinic - Citra Raya', 'address' => 'Ruko Citra Raya Blok L1 Nomor 12R, Jl. Citra Raya Boulevard, Kel. Cikupa, Kec. Cikupa, Kabupaten Tangerang, Banten 15710', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Citra%20Raya%2C%20Ruko%20Citra%20Raya%20Blok%20L1%20Nomor%2012R%2C%20Jl.%20Citra%20Raya%20Boulevard%2C%20Kel.%20Cikupa%2C%20Kec.%20Cikupa%2C%20Kabupaten%20Tangerang%2C%20Banten%2015710'),
            array('branch' => 'Gading Serpong', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Gading Serpong', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-gading-serpong/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-gading-serpong-1.webp', 'alt' => 'Sozo Skin Clinic - Gading Serpong', 'address' => 'Ruko Odessa Blok AA 2 No. 32, Jl. Gading Serpong Boulevard, Kec. Kelapa Dua, Kabupaten Tangerang, Banten 15810', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Gading%20Serpong%2C%20Ruko%20Odessa%20Blok%20AA%202%20No.%2032%2C%20Jl.%20Gading%20Serpong%20Boulevard%2C%20Kec.%20Kelapa%20Dua%2C%20Kabupaten%20Tangerang%2C%20Banten%2015810'),
            array('branch' => 'Green Lake City', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Green Lake City', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-green-lake-city/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-green-lake-city-1.webp', 'alt' => 'Sozo Skin Clinic - Green Lake City', 'address' => 'Komplek Greenlake City Ruko Cordoba Blok D, Jl. Green Lake City Boulevard, RT.006/RW.009, Petir, Kec. Cipondoh, Kota Tangerang, Banten 15147', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Green%20Lake%20City%2C%20Komplek%20Greenlake%20City%20Ruko%20Cordoba%20Blok%20D%2C%20Jl.%20Green%20Lake%20City%20Boulevard%2C%20RT.006%2FRW.009%2C%20Petir%2C%20Kec.%20Cipondoh%2C%20Kota%20Tangerang%2C%20Banten%2015147'),
            array('branch' => 'Gresik', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Gresik', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-gresik/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-gresik-1.webp', 'alt' => 'Sozo Skin Clinic - Gresik', 'address' => 'Jl. Kartini No. 98B-100, Injen Barat, Tlogobendung, Kec. Gresik, Kabupaten Gresik, Jawa Timur 61122', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Gresik%2C%20Jl.%20Kartini%20No.%2098B-100%2C%20Injen%20Barat%2C%20Tlogobendung%2C%20Kec.%20Gresik%2C%20Kabupaten%20Gresik%2C%20Jawa%20Timur%2061122'),
            array('branch' => 'Jambi', 'province' => 'Jambi', 'name' => 'Sozo Skin Clinic - Jambi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-jambi/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-jambi-1.webp', 'alt' => 'Sozo Skin Clinic - Jambi', 'address' => 'Ruko Jambi Business Center (JBC) No. E1-12 & E1, Jl. Kapten Pattimura No. 15, Simpang III Sipin, Kec. Kota Baru, Kota Jambi, Jambi 36361', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Jambi%2C%20Ruko%20Jambi%20Business%20Center%20(JBC)%20No.%20E1-12%20%26%20E1%2C%20Jl.%20Kapten%20Pattimura%20No.%2015%2C%20Simpang%20III%20Sipin%2C%20Kec.%20Kota%20Baru%2C%20Kota%20Jambi%2C%20Jambi%2036361'),
            array('branch' => 'JGC', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - JGC', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-jgc/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-jgc-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - JGC', 'address' => 'Ruko New East, Jl. Jakarta Garden City Boulevard, RT.11/RW.8, Cakung Timur, Kec. Cakung, Kota Jakarta Timur, DKI Jakarta 13910', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20JGC%2C%20Ruko%20New%20East%2C%20Jl.%20Jakarta%20Garden%20City%20Boulevard%2C%20RT.11%2FRW.8%2C%20Cakung%20Timur%2C%20Kec.%20Cakung%2C%20Kota%20Jakarta%20Timur%2C%20DKI%20Jakarta%2013910'),
            array('branch' => 'Kalideres Citra Garden', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Kalideres Citra Garden', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kalideres-citra-garden/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kalideres-citra-garden-1.webp', 'alt' => 'Sozo Skin Clinic - Kalideres Citra Garden', 'address' => 'Jl. Citra Garden VI No. 1A, RT.1/RW.5, Tegal Alur, Kec. Kalideres, Kota Jakarta Barat, DKI Jakarta 11820', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kalideres%20Citra%20Garden%2C%20Jl.%20Citra%20Garden%20VI%20No.%201A%2C%20RT.1%2FRW.5%2C%20Tegal%20Alur%2C%20Kec.%20Kalideres%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011820'),
            array('branch' => 'Karawaci', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Karawaci', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-karawaci-supermall/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-karawaci-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Karawaci', 'address' => 'Supermall Karawaci Unit FF #11, Jl. Boulevard Diponegoro No. 105, Lippo Karawaci, Bencongan Indah, Kec. Kelapa Dua, Kabupaten Tangerang, Banten 15811', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Karawaci%2C%20Supermall%20Karawaci%20Unit%20FF%20%2311%2C%20Jl.%20Boulevard%20Diponegoro%20No.%20105%2C%20Lippo%20Karawaci%2C%20Bencongan%20Indah%2C%20Kec.%20Kelapa%20Dua%2C%20Kabupaten%20Tangerang%2C%20Banten%2015811'),
            array('branch' => 'Karawaci Palem Semi', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Karawaci Palem Semi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-karawaci-palem-semi/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-karawaci-palem-semi-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Karawaci Palem Semi', 'address' => 'Ruko CBD, Jl. Palem Semi No. 32, RT.001/RW.009, Panunggangan Barat, Kec. Cibodas, Kota Tangerang, Banten 15139', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Karawaci%20Palem%20Semi%2C%20Ruko%20CBD%2C%20Jl.%20Palem%20Semi%20No.%2032%2C%20RT.001%2FRW.009%2C%20Panunggangan%20Barat%2C%20Kec.%20Cibodas%2C%20Kota%20Tangerang%2C%20Banten%2015139'),
            array('branch' => 'Karawaci Taman Permata', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Karawaci Taman Permata', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-karawaci-taman-permata/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-karawaci-taman-permata-1.webp', 'alt' => 'Sozo Skin Clinic - Karawaci Taman Permata', 'address' => 'Ruko New Asia, Lippo Village, Jl. Taman Permata No. 220, Binong, Kec. Curug, Kabupaten Tangerang, Banten 15810', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Karawaci%20Taman%20Permata%2C%20Ruko%20New%20Asia%2C%20Lippo%20Village%2C%20Jl.%20Taman%20Permata%20No.%20220%2C%20Binong%2C%20Kec.%20Curug%2C%20Kabupaten%20Tangerang%2C%20Banten%2015810'),
            array('branch' => 'Karawang', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Karawang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-karawang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-karawang-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Karawang', 'address' => 'Jl. Bharata Raya Blok J No. 3, Sukaluyu, Kec. Telukjambe Timur, Kabupaten Karawang, Jawa Barat 41361', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Karawang%2C%20Jl.%20Bharata%20Raya%20Blok%20J%20No.%203%2C%20Sukaluyu%2C%20Kec.%20Telukjambe%20Timur%2C%20Kabupaten%20Karawang%2C%20Jawa%20Barat%2041361'),
            array('branch' => 'Kelapa Gading Boulevard', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Kelapa Gading Boulevard', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kelapa-gading-boulevard/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kelapa-gading-boulevard-1.webp', 'alt' => 'Sozo Skin Clinic - Kelapa Gading Boulevard', 'address' => 'Jl. Boulevard Raya Blok H4 No. 6, RT.1/RW.2, Kelapa Gading Timur, Kec. Kelapa Gading, Kota Jakarta Utara, DKI Jakarta 14240', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kelapa%20Gading%20Boulevard%2C%20Jl.%20Boulevard%20Raya%20Blok%20H4%20No.%206%2C%20RT.1%2FRW.2%2C%20Kelapa%20Gading%20Timur%2C%20Kec.%20Kelapa%20Gading%2C%20Kota%20Jakarta%20Utara%2C%20DKI%20Jakarta%2014240'),
            array('branch' => 'Kelapa Gading Summarecon', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Kelapa Gading Summarecon', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kelapa-gading-summarecon/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kelapa-gading-summarecon-1.webp', 'alt' => 'Sozo Skin Clinic - Kelapa Gading Summarecon', 'address' => 'Jl. Boulevard Barat Raya No. 6, Blok LC 6, RT.1/RW.2, Kelapa Gading Barat, Kec. Kelapa Gading, Kota Jakarta Utara, DKI Jakarta 14240', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kelapa%20Gading%20Summarecon%2C%20Jl.%20Boulevard%20Barat%20Raya%20No.%206%2C%20Blok%20LC%206%2C%20RT.1%2FRW.2%2C%20Kelapa%20Gading%20Barat%2C%20Kec.%20Kelapa%20Gading%2C%20Kota%20Jakarta%20Utara%2C%20DKI%20Jakarta%2014240'),
            array('branch' => 'Kemang', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Kemang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kemang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kemang-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Kemang', 'address' => 'Jl. Kemang Raya No. 72, RT.4/RW.2, Bangka, Kec. Mampang Prapatan, Kota Jakarta Selatan, DKI Jakarta 12730', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kemang%2C%20Jl.%20Kemang%20Raya%20No.%2072%2C%20RT.4%2FRW.2%2C%20Bangka%2C%20Kec.%20Mampang%20Prapatan%2C%20Kota%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012730'),
            array('branch' => 'Kemanggisan', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Kemanggisan', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kemanggisan/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kemanggisan-1.webp', 'alt' => 'Sozo Skin Clinic - Kemanggisan', 'address' => 'Ruko Kemanggisan Square, Jl. Kemanggisan Raya No. B5 Unit C & D, RT.3/RW.13, Palmerah, Kec. Palmerah, Kota Jakarta Barat, DKI Jakarta 11480', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kemanggisan%2C%20Ruko%20Kemanggisan%20Square%2C%20Jl.%20Kemanggisan%20Raya%20No.%20B5%20Unit%20C%20%26%20D%2C%20RT.3%2FRW.13%2C%20Palmerah%2C%20Kec.%20Palmerah%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011480'),
            array('branch' => 'Kota Wisata Cibubur', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Kota Wisata Cibubur', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-kota-wisata-cibubur/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-kota-wisata-cibubur-1.webp', 'alt' => 'Sozo Skin Clinic - Kota Wisata Cibubur', 'address' => 'Ruko Downtown Madison Blok SHC6 No. 8, Jl. Raya Kota Wisata Cibubur, Ciangsana, Kec. Gunung Putri, Kabupaten Bogor, Jawa Barat 16969', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Kota%20Wisata%20Cibubur%2C%20Ruko%20Downtown%20Madison%20Blok%20SHC6%20No.%208%2C%20Jl.%20Raya%20Kota%20Wisata%20Cibubur%2C%20Ciangsana%2C%20Kec.%20Gunung%20Putri%2C%20Kabupaten%20Bogor%2C%20Jawa%20Barat%2016969'),
            array('branch' => 'Lampung', 'province' => 'Lampung', 'name' => 'Sozo Skin Clinic - Lampung', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-lampung/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-lampung-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Lampung', 'address' => 'Jl. Kartini No. 127 B, Kelapa Tiga, Kec. Tanjung Karang Pusat, Kota Bandar Lampung, Lampung 35127', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Lampung%2C%20Jl.%20Kartini%20No.%20127%20B%2C%20Kelapa%20Tiga%2C%20Kec.%20Tanjung%20Karang%20Pusat%2C%20Kota%20Bandar%20Lampung%2C%20Lampung%2035127'),
            array('branch' => 'Makassar', 'province' => 'Sulawesi Selatan', 'name' => 'Sozo Skin Clinic - Makassar', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-makassar-panakkukang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-makassar-1.webp', 'alt' => 'Sozo Skin Clinic - Makassar', 'address' => 'Ko. Business Centre Jade No. 1, RT.001/RW.01, Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan 90231', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Makassar%2C%20Ko.%20Business%20Centre%20Jade%20No.%201%2C%20RT.001%2FRW.01%2C%20Masale%2C%20Kec.%20Panakkukang%2C%20Kota%20Makassar%2C%20Sulawesi%20Selatan%2090231'),
            array('branch' => 'Makassar Tamalanrea', 'province' => 'Sulawesi Selatan', 'name' => 'Sozo Skin Clinic - Makassar Tamalanrea', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-makassar-tamalanrea/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-makassar-tamalanrea-1.webp', 'alt' => 'Sozo Skin Clinic - Makassar Tamalanrea', 'address' => 'Jl. Perintis Kemerdekaan, Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan 90245', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Makassar%20Tamalanrea%2C%20Jl.%20Perintis%20Kemerdekaan%2C%20Tamalanrea%20Jaya%2C%20Kec.%20Tamalanrea%2C%20Kota%20Makassar%2C%20Sulawesi%20Selatan%2090245'),
            array('branch' => 'Malang', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Malang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-malang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-malang-1.webp', 'alt' => 'Sozo Skin Clinic - Malang', 'address' => 'Jl. Pahlawan Trip No. 23, Oro-oro Dowo, Kec. Klojen, Kota Malang, Jawa Timur 65145', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Malang%2C%20Jl.%20Pahlawan%20Trip%20No.%2023%2C%20Oro-oro%20Dowo%2C%20Kec.%20Klojen%2C%20Kota%20Malang%2C%20Jawa%20Timur%2065145'),
            array('branch' => 'Mampang', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Mampang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-mampang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-mampang-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Mampang', 'address' => 'Jl. Mampang Prapatan Raya No. 99, RT.1/RW.1, Duren Tiga, Kec. Pancoran, Kota Jakarta Selatan, DKI Jakarta 12760', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Mampang%2C%20Jl.%20Mampang%20Prapatan%20Raya%20No.%2099%2C%20RT.1%2FRW.1%2C%20Duren%20Tiga%2C%20Kec.%20Pancoran%2C%20Kota%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012760'),
            array('branch' => 'Manado', 'province' => 'Sulawesi Utara', 'name' => 'Sozo Skin Clinic - Manado', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-manado/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-manado-1.webp', 'alt' => 'Sozo Skin Clinic - Manado', 'address' => 'Komp. Ruko Mega Mas Blok C1 No. 15-16, Jl. Pierre Tendean (Boulevard), Wenang Selatan, Kec. Wenang, Kota Manado, Sulawesi Utara 95111', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Manado%2C%20Komp.%20Ruko%20Mega%20Mas%20Blok%20C1%20No.%2015-16%2C%20Jl.%20Pierre%20Tendean%20(Boulevard)%2C%20Wenang%20Selatan%2C%20Kec.%20Wenang%2C%20Kota%20Manado%2C%20Sulawesi%20Utara%2095111'),
            array('branch' => 'Mangga Besar', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Mangga Besar', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-mangga-besar/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-mangga-besar-1.webp', 'alt' => 'Sozo Skin Clinic - Mangga Besar', 'address' => 'Jl. Raya Mangga Besar No. 84 13, RT.13/RW.1, Taman Sari, Kec. Taman Sari, Kota Jakarta Barat, DKI Jakarta 11150', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Mangga%20Besar%2C%20Jl.%20Raya%20Mangga%20Besar%20No.%2084%2013%2C%20RT.13%2FRW.1%2C%20Taman%20Sari%2C%20Kec.%20Taman%20Sari%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011150'),
            array('branch' => 'Margonda Depok', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Margonda Depok', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-margonda-depok/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-margonda-depok-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Margonda Depok', 'address' => 'Jl. Margonda No. 27, Pondok Cina, Kec. Beji, Kota Depok, Jawa Barat 16424', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Margonda%20Depok%2C%20Jl.%20Margonda%20No.%2027%2C%20Pondok%20Cina%2C%20Kec.%20Beji%2C%20Kota%20Depok%2C%20Jawa%20Barat%2016424'),
            array('branch' => 'Mataram', 'province' => 'Nusa Tenggara Barat', 'name' => 'Sozo Skin Clinic - Mataram', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-mataram/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-mataram-1.webp', 'alt' => 'Sozo Skin Clinic - Mataram', 'address' => 'Jl. Pejanggik No. 82C, Pejanggik, Kec. Mataram, Kota Mataram, Nusa Tenggara Barat 83122', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Mataram%2C%20Jl.%20Pejanggik%20No.%2082C%2C%20Pejanggik%2C%20Kec.%20Mataram%2C%20Kota%20Mataram%2C%20Nusa%20Tenggara%20Barat%2083122'),
            array('branch' => 'Medan', 'province' => 'Sumatera Utara', 'name' => 'Sozo Skin Clinic - Medan', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-medan-iskandar-muda/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-medan-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Medan', 'address' => 'Jl. Iskandar Muda No. 23, Darat, Kec. Medan Baru, Kota Medan, Sumatera Utara 20154', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Medan%2C%20Jl.%20Iskandar%20Muda%20No.%2023%2C%20Darat%2C%20Kec.%20Medan%20Baru%2C%20Kota%20Medan%2C%20Sumatera%20Utara%2020154'),
            array('branch' => 'Medan Cemara Asri', 'province' => 'Sumatera Utara', 'name' => 'Sozo Skin Clinic - Medan Cemara Asri', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-medan-cemara-asri/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-medan-cemara-asri-1.webp', 'alt' => 'Sozo Skin Clinic - Medan Cemara Asri', 'address' => 'Jl. Cemara Boulevard Utara No. 40 Blok A-1, Medan Estate, Kec. Percut Sei Tuan, Kabupaten Deli Serdang, Sumatera Utara 20233', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Medan%20Cemara%20Asri%2C%20Jl.%20Cemara%20Boulevard%20Utara%20No.%2040%20Blok%20A-1%2C%20Medan%20Estate%2C%20Kec.%20Percut%20Sei%20Tuan%2C%20Kabupaten%20Deli%20Serdang%2C%20Sumatera%20Utara%2020233'),
            array('branch' => 'Medan Johor', 'province' => 'Sumatera Utara', 'name' => 'Sozo Skin Clinic - Medan Johor', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-medan-johor/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-medan-johor-1.webp', 'alt' => 'Sozo Skin Clinic - Medan Johor', 'address' => 'Jl. Jenderal Besar A.H. Nasution No. 53, Pangkalan Masyhur, Kec. Medan Johor, Kota Medan, Sumatera Utara 20143', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Medan%20Johor%2C%20Jl.%20Jenderal%20Besar%20A.H.%20Nasution%20No.%2053%2C%20Pangkalan%20Masyhur%2C%20Kec.%20Medan%20Johor%2C%20Kota%20Medan%2C%20Sumatera%20Utara%2020143'),
            array('branch' => 'Padang', 'province' => 'Sumatera Barat', 'name' => 'Sozo Skin Clinic - Padang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-padang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-padang-1.webp', 'alt' => 'Sozo Skin Clinic - Padang', 'address' => 'Jl. H. Agus Salim No. 17, Sawahan, Kec. Padang Timur, Kota Padang, Sumatera Barat 25171', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Padang%2C%20Jl.%20H.%20Agus%20Salim%20No.%2017%2C%20Sawahan%2C%20Kec.%20Padang%20Timur%2C%20Kota%20Padang%2C%20Sumatera%20Barat%2025171'),
            array('branch' => 'Palembang', 'province' => 'Sumatera Selatan', 'name' => 'Sozo Skin Clinic - Palembang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-palembang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-palembang-1.webp', 'alt' => 'Sozo Skin Clinic - Palembang', 'address' => 'Jl. Jend. Basuki Rachmat No. 12 B-C, Pahlawan, Kec. Kemuning, Kota Palembang, Sumatera Selatan 30128', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Palembang%2C%20Jl.%20Jend.%20Basuki%20Rachmat%20No.%2012%20B-C%2C%20Pahlawan%2C%20Kec.%20Kemuning%2C%20Kota%20Palembang%2C%20Sumatera%20Selatan%2030128'),
            array('branch' => 'Pekanbaru', 'province' => 'Riau', 'name' => 'Sozo Skin Clinic - Pekanbaru', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pekanbaru/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-pekanbaru-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Pekanbaru', 'address' => 'Ruko Sudirman City Square, Ruko C No. 15, Jl. Jend. Sudirman Blok A6, Tangkerang Selatan, Kec. Bukit Raya, Kota Pekanbaru, Riau 28125', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Pekanbaru%2C%20Ruko%20Sudirman%20City%20Square%2C%20Ruko%20C%20No.%2015%2C%20Jl.%20Jend.%20Sudirman%20Blok%20A6%2C%20Tangkerang%20Selatan%2C%20Kec.%20Bukit%20Raya%2C%20Kota%20Pekanbaru%2C%20Riau%2028125'),
            array('branch' => 'PIK', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - PIK', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pik/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-pik-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - PIK', 'address' => 'Ruko Arcade, Jl. Pantai Indah Utara 2, RT.2/RW.7, Kapuk Muara, Kec. Penjaringan, Kota Jakarta Utara, DKI Jakarta 14460', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20PIK%2C%20Ruko%20Arcade%2C%20Jl.%20Pantai%20Indah%20Utara%202%2C%20RT.2%2FRW.7%2C%20Kapuk%20Muara%2C%20Kec.%20Penjaringan%2C%20Kota%20Jakarta%20Utara%2C%20DKI%20Jakarta%2014460'),
            array('branch' => 'Pluit', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Pluit', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pluit/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-pluit-1.webp', 'alt' => 'Sozo Skin Clinic - Pluit', 'address' => 'Ruko CBD Pluit Unit C-16, Jl. Pintu III, RT.23/RW.8, Penjaringan, Kec. Penjaringan, Kota Jakarta Utara, DKI Jakarta 14440', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Pluit%2C%20Ruko%20CBD%20Pluit%20Unit%20C-16%2C%20Jl.%20Pintu%20III%2C%20RT.23%2FRW.8%2C%20Penjaringan%2C%20Kec.%20Penjaringan%2C%20Kota%20Jakarta%20Utara%2C%20DKI%20Jakarta%2014440'),
            array('branch' => 'Pondok Bambu', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Pondok Bambu', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pondok-bambu/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-pondok-bambu-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Pondok Bambu', 'address' => 'Jl. Pahlawan Revolusi No. 2, RT.2/RW.4, Pondok Bambu, Kec. Duren Sawit, Kota Jakarta Timur, DKI Jakarta 13430', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Pondok%20Bambu%2C%20Jl.%20Pahlawan%20Revolusi%20No.%202%2C%20RT.2%2FRW.4%2C%20Pondok%20Bambu%2C%20Kec.%20Duren%20Sawit%2C%20Kota%20Jakarta%20Timur%2C%20DKI%20Jakarta%2013430'),
            array('branch' => 'Pontianak', 'province' => 'Kalimantan Barat', 'name' => 'Sozo Skin Clinic - Pontianak', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pontianak/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-pontianak-1.webp', 'alt' => 'Sozo Skin Clinic - Pontianak', 'address' => 'Jl. Sultan Abdurrahman No. 67, Sungai Bangkong, Kec. Pontianak Kota, Kota Pontianak, Kalimantan Barat 78116', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Pontianak%2C%20Jl.%20Sultan%20Abdurrahman%20No.%2067%2C%20Sungai%20Bangkong%2C%20Kec.%20Pontianak%20Kota%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078116'),
            array('branch' => 'Puri Indah', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Puri Indah', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-puri-indah/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-puri-indah-1.webp', 'alt' => 'Sozo Skin Clinic - Puri Indah', 'address' => 'Jl. Puri Indah Raya Blok T1 No. 3A, RT.1/RW.2, Kembangan Selatan, Kec. Kembangan, Kota Jakarta Barat, DKI Jakarta 11610', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Puri%20Indah%2C%20Jl.%20Puri%20Indah%20Raya%20Blok%20T1%20No.%203A%2C%20RT.1%2FRW.2%2C%20Kembangan%20Selatan%2C%20Kec.%20Kembangan%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011610'),
            array('branch' => 'Rawamangun', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Rawamangun', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-timur/rawamangun/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-rawamangun-1.webp', 'alt' => 'Sozo Skin Clinic - Rawamangun', 'address' => 'Jl. Pemuda No. 78 C, RT.1/RW.8, Jati, Kec. Pulo Gadung, Kota Jakarta Timur, DKI Jakarta 13220', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Rawamangun%2C%20Jl.%20Pemuda%20No.%2078%20C%2C%20RT.1%2FRW.8%2C%20Jati%2C%20Kec.%20Pulo%20Gadung%2C%20Kota%20Jakarta%20Timur%2C%20DKI%20Jakarta%2013220'),
            array('branch' => 'Samarinda', 'province' => 'Kalimantan Timur', 'name' => 'Sozo Skin Clinic - Samarinda', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-samarinda/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-samarinda-1.webp', 'alt' => 'Sozo Skin Clinic - Samarinda', 'address' => 'Jl. Dr. Sutomo No. 8B, Sidodadi, Kec. Samarinda Ulu, Kota Samarinda, Kalimantan Timur 75243', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Samarinda%2C%20Jl.%20Dr.%20Sutomo%20No.%208B%2C%20Sidodadi%2C%20Kec.%20Samarinda%20Ulu%2C%20Kota%20Samarinda%2C%20Kalimantan%20Timur%2075243'),
            array('branch' => 'Semarang', 'province' => 'Jawa Tengah', 'name' => 'Sozo Skin Clinic - Semarang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-semarang-tengah/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-semarang-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Semarang', 'address' => 'Jl. Mayjend Sutoyo No. 83, Karangkidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50136', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Semarang%2C%20Jl.%20Mayjend%20Sutoyo%20No.%2083%2C%20Karangkidul%2C%20Kec.%20Semarang%20Tengah%2C%20Kota%20Semarang%2C%20Jawa%20Tengah%2050136'),
            array('branch' => 'Semarang Banyumanik', 'province' => 'Jawa Tengah', 'name' => 'Sozo Skin Clinic - Semarang Banyumanik', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-semarang-banyumanik/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-semarang-banyumanik-1.webp', 'alt' => 'Sozo Skin Clinic - Semarang Banyumanik', 'address' => 'Jl. Setia Budi No. 115, Srondol Kulon, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50263', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Semarang%20Banyumanik%2C%20Jl.%20Setia%20Budi%20No.%20115%2C%20Srondol%20Kulon%2C%20Kec.%20Banyumanik%2C%20Kota%20Semarang%2C%20Jawa%20Tengah%2050263'),
            array('branch' => 'Serang', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Serang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-serang/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-serang-1.webp', 'alt' => 'Sozo Skin Clinic - Serang', 'address' => 'Jl. Jenderal Ahmad Yani No. 160, Sumurpecung, Kec. Serang, Kota Serang, Banten 42118', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Serang%2C%20Jl.%20Jenderal%20Ahmad%20Yani%20No.%20160%2C%20Sumurpecung%2C%20Kec.%20Serang%2C%20Kota%20Serang%2C%20Banten%2042118'),
            array('branch' => 'Sidoarjo', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Sidoarjo', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-sidoarjo/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/sozo-skin-clinic-sidoarjo-1.webp', 'alt' => 'Sozo Skin Clinic - Sidoarjo', 'address' => 'Jl. Pahlawan No. 139, Kel. Lemahputro, Kec. Sidoarjo, Sidoarjo, Jawa Timur 61213', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Sidoarjo%2C%20Jl.%20Pahlawan%20No.%20139%2C%20Kel.%20Lemahputro%2C%20Kec.%20Sidoarjo%2C%20Sidoarjo%2C%20Jawa%20Timur%2061213'),
            array('branch' => 'Solo', 'province' => 'Jawa Tengah', 'name' => 'Sozo Skin Clinic - Solo', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-solo/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-solo-1.webp', 'alt' => 'Sozo Skin Clinic - Solo', 'address' => 'Jl. Prof. Dr. Supomo No. 25-47, Timuran, Kec. Banjarsari, Kota Surakarta, Jawa Tengah 57139', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Solo%2C%20Jl.%20Prof.%20Dr.%20Supomo%20No.%2025-47%2C%20Timuran%2C%20Kec.%20Banjarsari%2C%20Kota%20Surakarta%2C%20Jawa%20Tengah%2057139'),
            array('branch' => 'Sunter', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Sunter', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-sunter/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-sunter-1.webp', 'alt' => 'Sozo Skin Clinic - Sunter', 'address' => 'Ruko Greenlake Sunter Blok TBS BSM, Jl. Danau Sunter Selatan, RT.4/RW.18, Sunter Agung, Kec. Tanjung Priok, Kota Jakarta Utara, DKI Jakarta 14350', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Sunter%2C%20Ruko%20Greenlake%20Sunter%20Blok%20TBS%20BSM%2C%20Jl.%20Danau%20Sunter%20Selatan%2C%20RT.4%2FRW.18%2C%20Sunter%20Agung%2C%20Kec.%20Tanjung%20Priok%2C%20Kota%20Jakarta%20Utara%2C%20DKI%20Jakarta%2014350'),
            array('branch' => 'Surabaya Bukit Darmo', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Surabaya Bukit Darmo', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-surabaya-bukit-darmo/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-surabaya-bukit-darmo-1.webp', 'alt' => 'Sozo Skin Clinic - Surabaya Bukit Darmo', 'address' => 'Office Park, Jl. Mayjend. Jonosewojo, Pradahkalikendal, Kec. Dukuhpakis, Kota Surabaya, Jawa Timur 60225', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Surabaya%20Bukit%20Darmo%2C%20Office%20Park%2C%20Jl.%20Mayjend.%20Jonosewojo%2C%20Pradahkalikendal%2C%20Kec.%20Dukuhpakis%2C%20Kota%20Surabaya%2C%20Jawa%20Timur%2060225'),
            array('branch' => 'Surabaya Jemursari', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Surabaya Jemursari', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-surabaya-jemursari/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-surabaya-jemursari-1.webp', 'alt' => 'Sozo Skin Clinic - Surabaya Jemursari', 'address' => 'Jl. Raya Jemursari No. 106A, Jemur Wonosari, Kec. Tenggilis Mejoyo, Kota Surabaya, Jawa Timur 60292', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Surabaya%20Jemursari%2C%20Jl.%20Raya%20Jemursari%20No.%20106A%2C%20Jemur%20Wonosari%2C%20Kec.%20Tenggilis%20Mejoyo%2C%20Kota%20Surabaya%2C%20Jawa%20Timur%2060292'),
            array('branch' => 'Surabaya Manyar', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Surabaya Manyar', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-surabaya-manyar/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-surabaya-manyar-1.webp', 'alt' => 'Sozo Skin Clinic - Surabaya Manyar', 'address' => 'Jl. Manyar Kertoarjo No. 10A, Mojo, Kec. Gubeng, Kota Surabaya, Jawa Timur 60285', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Surabaya%20Manyar%2C%20Jl.%20Manyar%20Kertoarjo%20No.%2010A%2C%20Mojo%2C%20Kec.%20Gubeng%2C%20Kota%20Surabaya%2C%20Jawa%20Timur%2060285'),
            array('branch' => 'Surabaya Mulyosari', 'province' => 'Jawa Timur', 'name' => 'Sozo Skin Clinic - Surabaya Mulyosari', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-surabaya-mulyosari/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-surabaya-mulyosari-1.webp', 'alt' => 'Sozo Skin Clinic - Surabaya Mulyosari', 'address' => 'Jl. Raya Mulyosari, Kalisari, Kec. Mulyorejo, Kota Surabaya, Jawa Timur 60113', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Surabaya%20Mulyosari%2C%20Jl.%20Raya%20Mulyosari%2C%20Kalisari%2C%20Kec.%20Mulyorejo%2C%20Kota%20Surabaya%2C%20Jawa%20Timur%2060113'),
            array('branch' => 'Tangerang City', 'province' => 'Banten', 'name' => 'Sozo Skin Clinic - Tangerang City', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-tangerang-city/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tangerang-city-1.webp', 'alt' => 'Sozo Skin Clinic - Tangerang City', 'address' => 'Ruko Business Park Tangcity Superblock, Jl. Perintis Kemerdekaan Blok C No. 5, RT.005/RW.005, Babakan, Kec. Tangerang, Kota Tangerang, Banten 15133', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Tangerang%20City%2C%20Ruko%20Business%20Park%20Tangcity%20Superblock%2C%20Jl.%20Perintis%20Kemerdekaan%20Blok%20C%20No.%205%2C%20RT.005%2FRW.005%2C%20Babakan%2C%20Kec.%20Tangerang%2C%20Kota%20Tangerang%2C%20Banten%2015133'),
            array('branch' => 'Tanjung Duren', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Tanjung Duren', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-barat/tanjung-duren/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tanjung-duren-1.webp', 'alt' => 'Sozo Skin Clinic - Tanjung Duren', 'address' => 'Jl. Tanjung Duren Raya No. 41 D, Tanjung Duren, Kec. Grogol Petamburan, Kota Jakarta Barat, DKI Jakarta 11470', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Tanjung%20Duren%2C%20Jl.%20Tanjung%20Duren%20Raya%20No.%2041%20D%2C%20Tanjung%20Duren%2C%20Kec.%20Grogol%20Petamburan%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011470'),
            array('branch' => 'Tanjung Duren 2', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Signature - Tanjung Duren 2', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-tanjung-duren-2/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tanjung-duren-2-1.webp', 'alt' => 'Sozo Skin Clinic - Tanjung Duren 2', 'address' => 'Jl. Tanjung Duren Raya No. 364A, RT.11/RW.2, Tanjung Duren Utara, Kec. Grogol Petamburan, Kota Jakarta Barat, DKI Jakarta 11470', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Signature%20-%20Tanjung%20Duren%202%2C%20Jl.%20Tanjung%20Duren%20Raya%20No.%20364A%2C%20RT.11%2FRW.2%2C%20Tanjung%20Duren%20Utara%2C%20Kec.%20Grogol%20Petamburan%2C%20Kota%20Jakarta%20Barat%2C%20DKI%20Jakarta%2011470'),
            array('branch' => 'Tasikmalaya', 'province' => 'Jawa Barat', 'name' => 'Sozo Skin Clinic - Tasikmalaya', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-tasikmalaya/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tasikmalaya-1.webp', 'alt' => 'Sozo Skin Clinic - Tasikmalaya', 'address' => 'Komplek Ruko Permata Regency, Jl. HZ. Mustofa, Kahuripan, Kec. Tawang, Kota Tasikmalaya, Jawa Barat 46115', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Tasikmalaya%2C%20Komplek%20Ruko%20Permata%20Regency%2C%20Jl.%20HZ.%20Mustofa%2C%20Kahuripan%2C%20Kec.%20Tawang%2C%20Kota%20Tasikmalaya%2C%20Jawa%20Barat%2046115'),
            array('branch' => 'Tebet', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Tebet', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-selatan/tebet/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tebet-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Tebet', 'address' => 'Jl. Tebet Utara Dalam No. 3A, RT.3/RW.2, Blok V Persil No. 561, Tebet Timur, Kec. Tebet, Kota Jakarta Selatan, DKI Jakarta 12820', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Tebet%2C%20Jl.%20Tebet%20Utara%20Dalam%20No.%203A%2C%20RT.3%2FRW.2%2C%20Blok%20V%20Persil%20No.%20561%2C%20Tebet%20Timur%2C%20Kec.%20Tebet%2C%20Kota%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012820'),
            array('branch' => 'Tebet Timur', 'province' => 'DKI Jakarta', 'name' => 'Sozo Skin Clinic - Tebet Timur', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-tebet-timur/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-tebet-timur-depan.webp', 'alt' => 'Tampak depan Sozo Skin Clinic - Tebet Timur', 'address' => 'Jl. Tebet Timur Raya No. 67D, RT.9/RW.3, Tebet Timur, Kec. Tebet, Kota Jakarta Selatan, DKI Jakarta 12820', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Tebet%20Timur%2C%20Jl.%20Tebet%20Timur%20Raya%20No.%2067D%2C%20RT.9%2FRW.3%2C%20Tebet%20Timur%2C%20Kec.%20Tebet%2C%20Kota%20Jakarta%20Selatan%2C%20DKI%20Jakarta%2012820'),
            array('branch' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'name' => 'Sozo Skin Clinic - Yogyakarta', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-yogyakarta/', 'img' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/11/sozo-skin-clinic-yogyakarta-1.webp', 'alt' => 'Sozo Skin Clinic - Yogyakarta', 'address' => 'Jl. Pangeran Diponegoro No. 58, Gowongan, Kec. Jetis, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55233', 'wa' => 'https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20lihat%20info%20Lokasi%20dan%20mau%20ambil%20promo%20treatment%20Sozo%20%5Bsrc%3AORG-LOK%5D', 'maps' => 'https://www.google.com/maps/search/?api=1&query=Sozo%20Skin%20Clinic%20-%20Yogyakarta%2C%20Jl.%20Pangeran%20Diponegoro%20No.%2058%2C%20Gowongan%2C%20Kec.%20Jetis%2C%20Kota%20Yogyakarta%2C%20Daerah%20Istimewa%20Yogyakarta%2055233'),
        );
    }

    // 41 URL kota & area lokasi untuk internal linking directory (4 kolom wilayah)
    function sozo_lok_area_directory() {
        return array(
            array(
                'title' => 'DKI Jakarta',
                'items' => array(
                    array('label' => 'Semua Klinik Jakarta', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/', 'parent' => true),
                    array(
                        'label'    => 'Jakarta Barat',
                        'url'      => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-barat/',
                        'children' => array(
                            array('label' => 'Mangga Besar', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-barat/mangga-besar/'),
                            array('label' => 'Puri Indah', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-barat/puri-indah/'),
                            array('label' => 'Tanjung Duren', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-barat/tanjung-duren/'),
                        ),
                    ),
                    array('label' => 'Jakarta Pusat', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-pusat/'),
                    array(
                        'label'    => 'Jakarta Selatan',
                        'url'      => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-selatan/',
                        'children' => array(
                            array('label' => 'Pondok Indah', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-selatan/pondok-indah/'),
                            array('label' => 'Tebet', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-selatan/tebet/'),
                        ),
                    ),
                    array(
                        'label'    => 'Jakarta Timur',
                        'url'      => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-timur/',
                        'children' => array(
                            array('label' => 'JGC (Jakarta Garden City)', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-timur/jgc/'),
                            array('label' => 'Rawamangun', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-timur/rawamangun/'),
                        ),
                    ),
                    array(
                        'label'    => 'Jakarta Utara',
                        'url'      => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-utara/',
                        'children' => array(
                            array('label' => 'Kelapa Gading', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-utara/kelapa-gading/'),
                            array('label' => 'PIK (Pantai Indah Kapuk)', 'url' => 'https://sozoskinclinic.com/lokasi/jakarta/jakarta-utara/pik/'),
                        ),
                    ),
                ),
            ),
            array(
                'title' => 'Bodetabek & Banten',
                'items' => array(
                    array(
                        'label'    => 'Tangerang',
                        'url'      => 'https://sozoskinclinic.com/lokasi/tangerang/',
                        'parent'   => true,
                        'children' => array(
                            array('label' => 'Gading Serpong', 'url' => 'https://sozoskinclinic.com/lokasi/tangerang/gading-serpong/'),
                            array('label' => 'Greenlake', 'url' => 'https://sozoskinclinic.com/lokasi/tangerang/greenlake/'),
                            array('label' => 'Karawaci', 'url' => 'https://sozoskinclinic.com/lokasi/tangerang/karawaci/'),
                            array('label' => 'Citra Raya', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-citra-raya/'),
                        ),
                    ),
                    array(
                        'label'    => 'Tangerang Selatan',
                        'url'      => 'https://sozoskinclinic.com/lokasi/tangerang-selatan/',
                        'parent'   => true,
                        'children' => array(
                            array('label' => 'Bintaro', 'url' => 'https://sozoskinclinic.com/lokasi/tangerang-selatan/bintaro/'),
                            array('label' => 'BSD', 'url' => 'https://sozoskinclinic.com/lokasi/tangerang-selatan/bsd/'),
                        ),
                    ),
                    array('label' => 'Bekasi', 'url' => 'https://sozoskinclinic.com/lokasi/bekasi/'),
                    array('label' => 'Cikarang', 'url' => 'https://sozoskinclinic.com/lokasi/cikarang/'),
                    array('label' => 'Depok', 'url' => 'https://sozoskinclinic.com/lokasi/depok/'),
                    array('label' => 'Bogor', 'url' => 'https://sozoskinclinic.com/lokasi/bogor/'),
                    array('label' => 'Serang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-serang/'),
                ),
            ),
            array(
                'title' => 'Jawa Barat, Tengah & Timur',
                'items' => array(
                    array('label' => 'Bandung', 'url' => 'https://sozoskinclinic.com/lokasi/bandung/'),
                    array('label' => 'Cirebon', 'url' => 'https://sozoskinclinic.com/lokasi/cirebon/'),
                    array('label' => 'Semarang', 'url' => 'https://sozoskinclinic.com/lokasi/semarang/'),
                    array('label' => 'Solo', 'url' => 'https://sozoskinclinic.com/lokasi/solo/'),
                    array('label' => 'Jogja (Yogyakarta)', 'url' => 'https://sozoskinclinic.com/lokasi/jogja/'),
                    array('label' => 'Surabaya', 'url' => 'https://sozoskinclinic.com/lokasi/surabaya/'),
                    array('label' => 'Malang', 'url' => 'https://sozoskinclinic.com/lokasi/malang/'),
                    array('label' => 'Karawang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-karawang/'),
                    array('label' => 'Tasikmalaya', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-tasikmalaya/'),
                    array('label' => 'Gresik', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-gresik/'),
                    array('label' => 'Cimahi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-cimahi/'),
                    array('label' => 'Sidoarjo', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-sidoarjo/'),
                ),
            ),
            array(
                'title' => 'Sumatera, Bali & Luar Jawa',
                'items' => array(
                    array('label' => 'Medan', 'url' => 'https://sozoskinclinic.com/lokasi/medan/'),
                    array('label' => 'Batam', 'url' => 'https://sozoskinclinic.com/lokasi/batam/'),
                    array('label' => 'Palembang', 'url' => 'https://sozoskinclinic.com/lokasi/palembang/'),
                    array('label' => 'Pekanbaru', 'url' => 'https://sozoskinclinic.com/lokasi/pekanbaru/'),
                    array('label' => 'Bali', 'url' => 'https://sozoskinclinic.com/lokasi/bali/'),
                    array('label' => 'Balikpapan', 'url' => 'https://sozoskinclinic.com/lokasi/balikpapan/'),
                    array('label' => 'Makassar', 'url' => 'https://sozoskinclinic.com/lokasi/makassar/'),
                    array('label' => 'Manado', 'url' => 'https://sozoskinclinic.com/lokasi/manado/'),
                    array('label' => 'Padang', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-padang/'),
                    array('label' => 'Jambi', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-jambi/'),
                    array('label' => 'Bandar Lampung', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-lampung/'),
                    array('label' => 'Pontianak', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-pontianak/'),
                    array('label' => 'Samarinda', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-samarinda/'),
                    array('label' => 'Banjarmasin', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-banjarmasin/'),
                    array('label' => 'Mataram', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-mataram/'),
                    array('label' => 'Binjai', 'url' => 'https://sozoskinclinic.com/lokasi/sozo-binjai/'),
                ),
            ),
        );
    }

    function sozo_lok_total_pages($total) {
        return max(1, (int) ceil($total / sozo_lok_page_size()));
    }

    function sozo_lok_current_page($total) {
        $pages = sozo_lok_total_pages($total);
        if (!isset($_GET['halaman'])) {
            return 1;
        }
        $raw = trim((string) wp_unslash($_GET['halaman']));
        if ($raw === '' || !ctype_digit($raw)) {
            return 1;
        }
        return min(max(1, (int) $raw), $pages);
    }

    function sozo_lok_page_range($current, $total) {
        $out  = array();
        $last = 0;
        for ($i = 1; $i <= $total; $i++) {
            if ($i === 1 || $i === $total || ($i >= $current - 1 && $i <= $current + 1)) {
                if ($last && $i - $last === 2) {
                    $out[] = $last + 1;
                } elseif ($last && $i - $last > 2) {
                    $out[] = '…';
                }
                $out[] = $i;
                $last  = $i;
            }
        }
        return $out;
    }

    // 1. Redirect 301 jika ?halaman invalid (mis. ?halaman=1, ?halaman=0, huruf, atau > total halaman)
    add_action('template_redirect', 'sozo_lok_guard_pagination_url');
    function sozo_lok_guard_pagination_url() {
        if (!is_page('lokasi') || !isset($_GET['halaman'])) {
            return;
        }
        $raw   = trim((string) wp_unslash($_GET['halaman']));
        $total = count(sozo_lok_clinics());
        $pages = sozo_lok_total_pages($total);

        if ($raw === '' || !ctype_digit($raw)) {
            wp_safe_redirect(sozo_lok_base_url(), 301);
            exit;
        }
        $num = (int) $raw;
        if ($num <= 1 || $num > $pages || (string) $num !== $raw) {
            wp_safe_redirect(sozo_lok_base_url(), 301);
            exit;
        }
    }

    // 2. Self-referencing canonical untuk ?halaman=2..N (Yoast SEO + WordPress core)
    add_filter('wpseo_canonical', 'sozo_lok_canonical_url', 20);
    add_filter('get_canonical_url', 'sozo_lok_canonical_url', 20);
    function sozo_lok_canonical_url($canonical) {
        if (!is_page('lokasi')) {
            return $canonical;
        }
        $total = count(sozo_lok_clinics());
        $page  = sozo_lok_current_page($total);
        return sozo_lok_page_url($page);
    }

    // 3. Link rel="prev" / rel="next" di <head>
    add_action('wp_head', 'sozo_lok_rel_prev_next', 5);
    function sozo_lok_rel_prev_next() {
        if (!is_page('lokasi')) {
            return;
        }
        $total = count(sozo_lok_clinics());
        $pages = sozo_lok_total_pages($total);
        $page  = sozo_lok_current_page($total);
        if ($page > 1) {
            echo '<link rel="prev" href="' . esc_url(sozo_lok_page_url($page - 1)) . '" />' . "\n";
        }
        if ($page < $pages) {
            echo '<link rel="next" href="' . esc_url(sozo_lok_page_url($page + 1)) . '" />' . "\n";
        }
    }

    function sozo_lok_render_card($c) {
        ?>
      <div class="sozo-map-card" data-branch-name="<?php echo esc_attr($c['branch']); ?>" data-branch-province="<?php echo esc_attr($c['province']); ?>" data-name="<?php echo esc_attr($c['name']); ?>" data-province="<?php echo esc_attr($c['province']); ?>" data-url="<?php echo esc_url($c['url']); ?>">
        <div class="sozo-card-media"><img src="<?php echo esc_url($c['img']); ?>" alt="<?php echo esc_attr($c['alt']); ?>" class="sozo-card-photo" loading="lazy" width="190" height="190"></div>
        <div class="sozo-card-content">
          <span class="sozo-region-badge"><svg aria-hidden="true"><use href="#sozo-i-pin"></use></svg><?php echo esc_html($c['province']); ?></span>
          <h3><a href="<?php echo esc_url($c['url']); ?>" class="sozo-branch-link"><?php echo esc_html($c['branch']); ?></a></h3>
          <p class="sozo-address"><?php echo esc_html($c['address']); ?></p>
          <div class="sozo-action-buttons">
            <a href="<?php echo esc_url($c['wa']); ?>" target="_blank" rel="noopener" class="sozo-btn sozo-btn-wa" data-wa-src="organic"><svg aria-hidden="true"><use href="#sozo-i-wa"></use></svg> BUAT JADWAL</a>
            <a href="<?php echo esc_url($c['maps']); ?>" target="_blank" rel="noopener" class="sozo-btn sozo-btn-maps"><svg aria-hidden="true"><use href="#sozo-i-map"></use></svg> LIHAT MAPS &gt;</a>
          </div>
        </div>
      </div>
        <?php
    }

    function sozo_lok_render_pagination($current, $total_pages) {
        if ($total_pages <= 1) {
            return;
        }
        $range = sozo_lok_page_range($current, $total_pages);
        ?>
    <nav id="sozoPagination" class="sozo-pagination" aria-label="Halaman daftar klinik">
<?php if ($current > 1) : ?>
      <a href="<?php echo esc_url(sozo_lok_page_url($current - 1)); ?>" class="sozo-page-arrow" rel="prev" aria-label="Halaman sebelumnya">&#8249;</a>
<?php else : ?>
      <span class="sozo-page-arrow disabled" aria-disabled="true" aria-label="Halaman sebelumnya">&#8249;</span>
<?php endif; ?>
<?php foreach ($range as $p) : ?>
<?php if ($p === '…') : ?>
      <span class="sozo-page-item dots" aria-hidden="true">&hellip;</span>
<?php elseif ((int) $p === $current) : ?>
      <span class="sozo-page-item active" aria-current="page" aria-label="Halaman <?php echo (int) $p; ?>"><?php echo (int) $p; ?></span>
<?php else : ?>
      <a href="<?php echo esc_url(sozo_lok_page_url($p)); ?>" class="sozo-page-item" aria-label="Halaman <?php echo (int) $p; ?>"><?php echo (int) $p; ?></a>
<?php endif; ?>
<?php endforeach; ?>
<?php if ($current < $total_pages) : ?>
      <a href="<?php echo esc_url(sozo_lok_page_url($current + 1)); ?>" class="sozo-page-arrow" rel="next" aria-label="Halaman berikutnya">&#8250;</a>
<?php else : ?>
      <span class="sozo-page-arrow disabled" aria-disabled="true" aria-label="Halaman berikutnya">&#8250;</span>
<?php endif; ?>
    </nav>
        <?php
    }

    add_shortcode('sozo_lokasi_catalog', 'sozo_lok_shortcode');

    function sozo_lok_shortcode() {
        $clinics     = sozo_lok_clinics();
        $total       = count($clinics);
        $per         = sozo_lok_page_size();
        $total_pages = sozo_lok_total_pages($total);
        $page        = sozo_lok_current_page($total);
        $start       = ($page - 1) * $per;
        $page_items  = array_slice($clinics, $start, $per);
        $current_url = sozo_lok_page_url($page);

        $schema = array(
            '@context' => 'https://schema.org',
            '@graph'   => array(
                array(
                    '@type'       => 'WebPage',
                    '@id'         => $current_url . '#webpage',
                    'url'         => $current_url,
                    'name'        => 'Lokasi Klinik Kecantikan Terdekat',
                    'description' => 'Temukan lokasi klinik Sozo Skin Clinic terdekat dari kotamu dan lihat informasi cabang di berbagai wilayah Indonesia.',
                    'inLanguage'  => 'id',
                    'isPartOf'    => array('@id' => 'https://sozoskinclinic.com/#website'),
                    'about'       => array('@id' => 'https://sozoskinclinic.com/#organization'),
                    'breadcrumb'  => array('@id' => 'https://sozoskinclinic.com/lokasi/#breadcrumb'),
                ),
                array(
                    '@type'           => 'BreadcrumbList',
                    '@id'             => 'https://sozoskinclinic.com/lokasi/#breadcrumb',
                    'itemListElement' => array(
                        array('@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => 'https://sozoskinclinic.com/'),
                        array('@type' => 'ListItem', 'position' => 2, 'name' => 'Lokasi'),
                    ),
                ),
            ),
        );

        ob_start();
        ?>
<script type="application/ld+json">
<?php echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<!-- Google Font Poppins Preconnect & Stylesheet -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

  /* Base Reset */
  .sozo-locator-wrapper-bg,
  .sozo-locator-wrapper-bg *,
  .sozo-modal-overlay,
  .sozo-modal-overlay *,
  .sozo-floating-promo,
  .sozo-floating-promo * {
    box-sizing: border-box !important;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
  }

  .sozo-locator-wrapper-bg {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
    padding: 50px 15px 70px !important;
    position: relative !important;
    overflow: hidden !important;
    background: #FFFFFF !important;
  }

  .sozo-locator-container {
    max-width: 1200px !important;
    margin: 0 auto !important;
    padding: 0 !important;
    color: #171715 !important;
    line-height: 1.5 !important;
  }

  /* --- HERO SECTION --- */
  .sozo-hero-section {
    text-align: center !important;
    padding: 0 15px 25px !important;
    max-width: 860px !important;
    margin: 0 auto !important;
  }
  .sozo-locator-breadcrumb {
    display: flex !important;
    justify-content: center !important;
    width: 100% !important;
    margin: 0 0 16px !important;
  }
  .sozo-locator-breadcrumb ol {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
    gap: 8px 10px !important;
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
  }
  .sozo-locator-breadcrumb a {
    color: #777771 !important;
    text-decoration: none !important;
    transition: color 180ms ease !important;
  }
  .sozo-locator-breadcrumb a:hover,
  .sozo-locator-breadcrumb a:focus-visible {
    color: #1A2080 !important;
    text-decoration: none !important;
  }
  .sozo-locator-breadcrumb .separator { color: #777771 !important; }
  .sozo-locator-breadcrumb [aria-current="page"] {
    color: #1A2080 !important;
    font-weight: 600 !important;
  }
  .sozo-hero-badge {
    display: inline-block !important;
    background: #E9DFD5 !important;
    color: #1A2080 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 1.2px !important;
    padding: 6px 16px !important;
    border-radius: 50px !important;
    margin-bottom: 14px !important;
  }
  .sozo-hero-title {
    font-size: clamp(25px, 4vw, 38px) !important;
    font-weight: 800 !important;
    color: #1A2080 !important;
    line-height: 1.25 !important;
    margin: 0 0 12px 0 !important;
    letter-spacing: -0.02em !important;
  }
  .sozo-hero-desc {
    font-size: clamp(14px, 1.8vw, 16px) !important;
    color: #41413E !important;
    line-height: 1.6 !important;
    margin: 0 auto !important;
    max-width: 650px !important;
  }

  /* --- SEARCH BOX --- */
  .sozo-search-wrapper {
    max-width: 860px !important;
    margin: 0 auto 28px !important;
    position: relative !important;
  }
  .sozo-tab-container {
    display: flex !important;
    justify-content: center !important;
    margin-bottom: -1px !important;
    position: relative !important;
    z-index: 2 !important;
  }
  .sozo-tab-item {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 10px 26px !important;
    background: #ffffff !important;
    border-radius: 20px 20px 0 0 !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #1A2080 !important;
    box-shadow: 0 -4px 15px rgba(26, 32, 128, 0.05) !important;
    border: 1px solid #DFDBD4 !important;
    border-bottom: 2px solid #ffffff !important;
  }
  .sozo-tab-item svg {
    width: 16px !important;
    height: 16px !important;
    fill: #1A2080 !important;
  }

  .sozo-search-card {
    background: #ffffff !important;
    border: 1px solid #DFDBD4 !important;
    border-radius: 24px !important;
    padding: 10px 12px !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    box-shadow: 0 12px 35px rgba(26, 32, 128, 0.08) !important;
  }
  .sozo-input-field {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 11px 16px !important;
    border: 1px solid #DFDBD4 !important;
    border-radius: 14px !important;
    background: #FFFFFF !important;
    transition: all 0.25s ease !important;
  }
  .sozo-trigger-field {
    flex: 0 0 240px !important;
    cursor: pointer !important;
    user-select: none !important;
  }
  .sozo-trigger-field:hover {
    border-color: #1A2080 !important;
    background: #ffffff !important;
  }
  .sozo-trigger-text {
    flex: 1 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #171715 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .sozo-icon {
    width: 15px !important;
    height: 15px !important;
    fill: #1A2080 !important;
    flex-shrink: 0 !important;
  }
  .sozo-chevron {
    width: 12px !important;
    height: 12px !important;
    fill: #777771 !important;
    flex-shrink: 0 !important;
  }

  .sozo-text-field {
    flex: 1 !important;
  }
  .sozo-text-field input {
    width: 100% !important;
    border: none !important;
    background: transparent !important;
    outline: none !important;
    font-size: 14px !important;
    color: #171715 !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 0 !important;
    font-weight: 500 !important;
  }
  .sozo-text-field:focus-within {
    border-color: #1A2080 !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(26, 32, 128, 0.08) !important;
  }

  .sozo-submit-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    background: #1A2080 !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 14px !important;
    padding: 13px 28px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: all 0.25s ease !important;
    box-shadow: 0 4px 15px rgba(26, 32, 128, 0.25) !important;
    line-height: 1 !important;
  }
  .sozo-submit-btn svg {
    width: 14px !important;
    height: 14px !important;
    fill: #ffffff !important;
  }
  .sozo-submit-btn:hover {
    background: #1A2080 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 20px rgba(26, 32, 128, 0.35) !important;
  }

  /* --- QUICK LINKS --- */
  .sozo-quick-links-wrapper {
    margin-bottom: 30px !important;
    width: 100% !important;
    overflow: hidden !important;
  }
  .sozo-quick-links {
    display: flex !important;
    gap: 10px !important;
    overflow-x: auto !important;
    padding-bottom: 8px !important;
    -webkit-overflow-scrolling: touch !important;
    scrollbar-width: none !important;
  }
  .sozo-quick-links::-webkit-scrollbar {
    display: none !important;
  }
  .sozo-quick-link-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 8px 18px !important;
    border: 1px solid #DFDBD4 !important;
    border-radius: 50px !important;
    background-color: #ffffff !important;
    color: #41413E !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    transition: all 0.25s ease !important;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03) !important;
    line-height: 1.2 !important;
    text-decoration: none !important;
  }
  .sozo-quick-link-btn svg {
    width: 13px !important;
    height: 13px !important;
    fill: #1A2080 !important;
  }
  .sozo-quick-link-btn:hover {
    border-color: #1A2080 !important;
    color: #1A2080 !important;
    background-color: #E9DFD5 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(26, 32, 128, 0.1) !important;
  }

  /* ==================== DESKTOP LIST (2 KOLOM) ==================== */
  .sozo-map-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    column-gap: 32px !important;
    row-gap: 0 !important;
    margin-bottom: 35px !important;
    min-height: 380px !important;
    align-content: start !important;
  }
  .sozo-map-card {
    background: transparent !important;
    border-bottom: 1px solid #DFDBD4 !important;
    padding: 20px 0 !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: stretch !important;
    gap: 22px !important;
  }
  /* Sebelum JS aktif, tampilkan halaman 1 saja (6 kartu). Kartu lain tetap ada di HTML untuk crawler. */
  .sozo-card-media {
    width: 190px !important;
    height: 190px !important;
    flex-shrink: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background-color: #E9DFD5 !important;
    position: relative !important;
  }
  .sozo-card-photo {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
  }
  .sozo-card-placeholder {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    background: #1A2080 !important;
    color: #ffffff !important;
  }
  .sozo-card-placeholder svg {
    width: 40px !important;
    height: 40px !important;
    fill: #ffffff !important;
    margin-bottom: 6px !important;
  }
  .sozo-card-placeholder span {
    font-size: 12px !important;
    font-weight: 700 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    color: #ffffff !important;
  }
  .sozo-card-content {
    padding: 4px 0 !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    min-width: 0 !important;
  }
  .sozo-region-badge {
    align-self: flex-start !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    color: #1A2080 !important;
    background: #E9DFD5 !important;
    padding: 4px 10px !important;
    border-radius: 50px !important;
    margin-bottom: 10px !important;
  }
  .sozo-region-badge svg {
    width: 11px !important;
    height: 11px !important;
    fill: #1A2080 !important;
  }
  .sozo-card-content h3 {
    color: #1A2080 !important;
    font-size: 16.5px !important;
    line-height: 1.35 !important;
    margin: 0 0 8px 0 !important;
    font-weight: 700 !important;
  }
  .sozo-card-content h3 a {
    color: #1A2080 !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }
  .sozo-card-content h3 a:hover {
    color: #0E1356 !important;
    text-decoration: underline !important;
  }
  /* Seluruh card bisa diklik: link judul diperluas ke area card */
  .sozo-map-card {
    position: relative !important;
  }
  .sozo-card-content h3 a.sozo-branch-link::after {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    left: 0 !important;
    z-index: 1 !important;
  }
  /* Tombol WA & Maps tetap di atas overlay supaya bisa diklik sendiri */
  .sozo-card-content .sozo-btn {
    position: relative !important;
    z-index: 2 !important;
  }
  .sozo-address {
    color: #41413E !important;
    font-size: 13.5px !important;
    line-height: 1.6 !important;
    margin: 0 0 20px 0 !important;
    flex-grow: 1 !important;
    font-weight: 400 !important;
  }
  
  /* Action Buttons Desktop */
  .sozo-action-buttons {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 16px !important;
  }
  .sozo-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    padding: 11px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    transition: all 0.25s ease !important;
    width: 100% !important;
    line-height: 1.2 !important;
  }
  .sozo-btn svg {
    width: 15px !important;
    height: 15px !important;
  }
  .sozo-btn-wa {
    width: auto !important;
    padding: 11px 22px !important;
    background-color: #1A2080 !important;
    color: #ffffff !important;
    border: 1.5px solid transparent !important;
    box-shadow: 0 4px 12px rgba(26, 32, 128, 0.18) !important;
  }
  .sozo-btn-wa svg {
    fill: #ffffff !important;
  }
  .sozo-btn-wa:hover {
    background-color: #1A2080 !important;
    color: #ffffff !important;
  }
  .sozo-btn-maps {
    width: auto !important;
    padding: 0 !important;
    background-color: transparent !important;
    color: #1A2080 !important;
    border: none !important;
  }
  .sozo-btn-maps svg {
    stroke: #1A2080 !important;
  }
  .sozo-btn-maps:hover {
    text-decoration: underline !important;
  }

  /* ==================== ERHA-STYLE MINIMALIST PAGINATION ==================== */
  .sozo-pagination {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 6px !important;
    margin: 30px 0 10px !important;
  }
  .sozo-page-item {
    min-width: 36px !important;
    height: 36px !important;
    padding: 0 6px !important;
    border-radius: 50% !important;
    background: transparent !important;
    color: #41413E !important;
    cursor: pointer !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    border: none !important;
    user-select: none !important;
    font-family: inherit !important;
    line-height: 1 !important;
    margin: 0 !important;
  }
  .sozo-page-item:focus-visible,
  .sozo-page-arrow:focus-visible {
    outline: 2px solid #1A2080 !important;
    outline-offset: 2px !important;
  }
  .sozo-page-item:hover:not(.active):not(.dots) {
    background: #E9DFD5 !important;
    color: #1A2080 !important;
  }
  .sozo-page-item.active {
    background: #1A2080 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(26, 32, 128, 0.25) !important;
  }
  .sozo-page-item.dots {
    cursor: default !important;
    color: #777771 !important;
  }
  .sozo-page-arrow {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #1A2080 !important;
    font-size: 18px !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    min-width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    transition: all 0.2s ease !important;
    user-select: none !important;
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
    font-family: inherit !important;
    line-height: 1 !important;
  }
  .sozo-page-arrow:hover {
    background: #E9DFD5 !important;
  }
  .sozo-page-arrow.disabled {
    color: #DFDBD4 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
  }

  .sozo-empty-state {
    display: none;
    text-align: center !important;
    padding: 50px 20px !important;
    background: #ffffff !important;
    border-radius: 20px !important;
    border: 1.5px dashed #DFDBD4 !important;
    margin: 20px 0 !important;
  }
  .sozo-empty-icon {
    font-size: 40px !important;
    margin-bottom: 10px !important;
  }
  .sozo-empty-state h3 {
    color: #1A2080 !important;
    margin: 0 0 6px 0 !important;
    font-size: 18px !important;
    font-weight: 700 !important;
  }
  .sozo-empty-state p {
    color: #41413E !important;
    font-size: 14px !important;
    margin: 0 0 16px 0 !important;
  }
  .sozo-btn-reset {
    background: #1A2080 !important;
    color: #ffffff !important;
    border: none !important;
    padding: 10px 22px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    font-size: 13.5px !important;
    cursor: pointer !important;
  }

  /* --- MODAL POPUP --- */
  .sozo-modal-overlay {
    display: none;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    background: rgba(16, 20, 50, 0.6) !important;
    backdrop-filter: blur(5px) !important;
    z-index: 999999 !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 15px !important;
  }
  .sozo-modal-overlay.active {
    display: flex !important;
  }
  .sozo-modal-card {
    background: #ffffff !important;
    width: 100% !important;
    max-width: 480px !important;
    border-radius: 22px !important;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25) !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    max-height: 85vh !important;
  }
  .sozo-modal-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    padding: 18px 22px !important;
    border-bottom: 1px solid #DFDBD4 !important;
  }
  .sozo-modal-header h3 {
    margin: 0 !important;
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #171715 !important;
  }
  .sozo-modal-close-btn {
    background: transparent !important;
    border: none !important;
    font-size: 26px !important;
    color: #777771 !important;
    cursor: pointer !important;
    line-height: 1 !important;
    padding: 0 !important;
  }
  .sozo-modal-close-btn:hover {
    color: #1A2080 !important;
  }

  .sozo-modal-search-wrapper {
    padding: 12px 22px !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    border-bottom: 1px solid #DFDBD4 !important;
  }
  .sozo-modal-search-wrapper svg {
    width: 15px !important;
    height: 15px !important;
    fill: #777771 !important;
  }
  .sozo-modal-search-wrapper input {
    width: 100% !important;
    border: 1px solid #DFDBD4 !important;
    padding: 10px 14px !important;
    border-radius: 10px !important;
    outline: none !important;
    font-size: 13.5px !important;
    background: #ffffff !important;
    color: #171715 !important;
    box-shadow: none !important;
    font-weight: 500 !important;
  }
  .sozo-modal-search-wrapper input:focus {
    border-color: #1A2080 !important;
  }

  .sozo-modal-list {
    padding: 8px 22px !important;
    overflow-y: auto !important;
    max-height: 320px !important;
  }
  .sozo-modal-item {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 12px 4px !important;
    border-bottom: 1px solid #DFDBD4 !important;
    cursor: pointer !important;
  }
  .sozo-modal-item:hover {
    background-color: #E9DFD5 !important;
  }
  .sozo-modal-item label {
    font-size: 14px !important;
    font-weight: 500 !important;
    cursor: pointer !important;
    flex: 1 !important;
    color: #171715 !important;
    margin: 0 !important;
  }
  .sozo-modal-item input[type="radio"] {
    accent-color: #1A2080 !important;
    width: 17px !important;
    height: 17px !important;
    cursor: pointer !important;
    margin: 0 !important;
  }

  .sozo-modal-footer {
    padding: 16px 22px !important;
    border-top: 1px solid #DFDBD4 !important;
    background: #ffffff !important;
  }
  .sozo-apply-btn {
    width: 100% !important;
    background: #1A2080 !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 12px !important;
    font-size: 14.5px !important;
    font-weight: 700 !important;
    letter-spacing: 0.03em !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 4px 12px rgba(26, 32, 128, 0.2) !important;
  }
  .sozo-apply-btn:hover {
    background: #1A2080 !important;
  }

  /* --- FLOATING PROMO BUTTON --- */
  .sozo-floating-promo {
    position: fixed !important;
    bottom: 30px !important;
    right: 30px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 9px !important;
    background: #1A2080 !important;
    color: #ffffff !important;
    padding: 9px 18px 9px 10px !important;
    border-radius: 50px !important;
    text-decoration: none !important;
    z-index: 99999 !important;
    box-shadow: 0 10px 25px rgba(26, 32, 128, 0.35) !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
  }
  .sozo-floating-promo:hover {
    background: #1A2080 !important;
    color: #ffffff !important;
    transform: translateY(-4px) scale(1.04) !important;
  }
  .sozo-promo-icon-circle {
    width: 36px !important;
    height: 36px !important;
    background: #ffffff !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
  }
  .sozo-promo-icon-circle svg {
    width: 17px !important;
    height: 17px !important;
    fill: #1A2080 !important;
  }
  .sozo-promo-label {
    font-size: 14.5px !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    line-height: 1 !important;
  }
  .sozo-promo-badge-ping {
    position: absolute !important;
    top: 2px !important;
    right: 4px !important;
    width: 11px !important;
    height: 11px !important;
    background-color: #ff3b30 !important;
    border: 2px solid #ffffff !important;
    border-radius: 50% !important;
    animation: sozoPing 1.8s cubic-bezier(0, 0, 0.2, 1) infinite !important;
  }
  @keyframes sozoPing {
    0% { transform: scale(1); opacity: 1; }
    75%, 100% { transform: scale(1.6); opacity: 0.3; }
  }

  /* Tablet: thumbnail lebih kecil supaya 2 kolom tetap lega */
  @media (max-width: 1024px) {
    .sozo-card-media {
      width: 140px !important;
      height: 140px !important;
    }
    .sozo-map-card {
      gap: 16px !important;
    }
  }

  /* ==========================================================
      MOBILE VIEW: ERHA FLAT COMPACT LIST (< 768px)
      ========================================================== */
  @media (max-width: 768px) {
    .sozo-locator-wrapper-bg {
      padding: 20px 10px 45px !important;
      background: #ffffff !important;
    }
    .sozo-hero-section {
      padding: 0 4px 16px !important;
    }
    .sozo-hero-title {
      font-size: 20px !important;
      margin-bottom: 6px !important;
    }
    .sozo-hero-desc {
      font-size: 12.5px !important;
    }
    .sozo-search-card {
      flex-direction: column !important;
      padding: 10px !important;
      gap: 8px !important;
      border-radius: 16px !important;
      box-shadow: 0 4px 18px rgba(26, 32, 128, 0.05) !important;
    }
    .sozo-trigger-field,
    .sozo-text-field,
    .sozo-submit-btn {
      width: 100% !important;
      flex: unset !important;
      padding: 9px 12px !important;
      border-radius: 10px !important;
    }

    /* Flat List Container */
    .sozo-map-grid {
      display: flex !important;
      flex-direction: column !important;
      gap: 0 !important;
      margin-bottom: 20px !important;
      min-height: auto !important;
      border-top: 1px solid #DFDBD4 !important;
    }

    /* Flat List Item */
    .sozo-map-card {
      display: flex !important;
      flex-direction: row !important;
      align-items: flex-start !important;
      padding: 16px 4px !important;
      border-radius: 0 !important;
      border: none !important;
      border-bottom: 1px solid #DFDBD4 !important;
      box-shadow: none !important;
      gap: 14px !important;
      background: transparent !important;
    }
    .sozo-map-card:hover {
      transform: none !important;
      box-shadow: none !important;
    }

    /* Thumbnail Minimalist */
    .sozo-card-media {
      width: 68px !important;
      height: 68px !important;
      flex-shrink: 0 !important;
      border-radius: 8px !important;
      overflow: hidden !important;
      background: #E9DFD5 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }
    .sozo-card-placeholder {
      border-radius: 8px !important;
    }
    .sozo-card-placeholder svg {
      width: 22px !important;
      height: 22px !important;
      margin-bottom: 2px !important;
    }
    .sozo-card-placeholder span {
      font-size: 8px !important;
      letter-spacing: 0.05em !important;
    }

    /* Detail Content Right */
    .sozo-card-content {
      padding: 0 !important;
      flex: 1 !important;
      min-width: 0 !important;
    }
    .sozo-region-badge {
      display: none !important;
    }
    .sozo-card-content h3 {
      font-size: 14.5px !important;
      font-weight: 700 !important;
      margin: 0 0 4px 0 !important;
      color: #1A2080 !important;
      line-height: 1.3 !important;
      white-space: normal !important;
    }
    .sozo-address {
      font-size: 11.5px !important;
      line-height: 1.5 !important;
      margin: 0 0 10px 0 !important;
      color: #41413E !important;
      display: block !important;
    }

    /* Action Buttons */
    .sozo-action-buttons {
      display: flex !important;
      flex-direction: row !important;
      align-items: center !important;
      justify-content: flex-start !important;
      gap: 16px !important;
    }
    .sozo-btn-wa {
      width: auto !important;
      padding: 5px 14px !important;
      font-size: 11px !important;
      font-weight: 700 !important;
      border-radius: 50px !important;
      background: transparent !important;
      color: #1A2080 !important;
      border: 1.5px solid #1A2080 !important;
      box-shadow: none !important;
      line-height: 1.2 !important;
      letter-spacing: 0.02em !important;
    }
    .sozo-btn-wa svg {
      display: none !important;
    }
    .sozo-btn-wa:hover {
      background: #1A2080 !important;
      color: #ffffff !important;
    }

    .sozo-btn-maps {
      width: auto !important;
      padding: 0 !important;
      font-size: 11.5px !important;
      font-weight: 700 !important;
      color: #1A2080 !important;
      background: transparent !important;
      border: none !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 3px !important;
      line-height: 1.2 !important;
    }
    .sozo-btn-maps svg {
      display: none !important;
    }

    /* Mobile Pagination */
    .sozo-pagination {
      gap: 3px !important;
      margin: 20px 0 10px !important;
    }
    .sozo-page-item {
      min-width: 32px !important;
      height: 32px !important;
      font-size: 13px !important;
    }
    .sozo-page-arrow {
      min-width: 32px !important;
      height: 32px !important;
      font-size: 16px !important;
    }

    /* Modal & Floating Responsive */
    .sozo-modal-overlay {
      align-items: flex-end !important;
      padding: 0 !important;
    }
    .sozo-modal-card {
      max-width: 100% !important;
      border-radius: 20px 20px 0 0 !important;
      max-height: 80vh !important;
    }
    .sozo-floating-promo {
      bottom: 20px !important;
      right: 14px !important;
      padding: 8px 14px 8px 9px !important;
    }
    .sozo-promo-icon-circle {
      width: 28px !important;
      height: 28px !important;
    }
    .sozo-promo-icon-circle svg {
      width: 13px !important;
      height: 13px !important;
    }
    .sozo-promo-label {
      font-size: 12.5px !important;
    }

    /* FIX iOS Safari auto-zoom */
    .sozo-text-field input,
    .sozo-modal-search-wrapper input,
    #sozoSearchInput,
    #sozoModalSearchInput {
      font-size: 16px !important;
    }
  }

  @supports (-webkit-touch-callout: none) {
    .sozo-text-field input,
    .sozo-modal-search-wrapper input {
      font-size: 16px !important;
    }
  }


/* ==================== PAGINATION <a> & <span> LOCK (ELEMENTOR SAFE) ==================== */
a.sozo-page-item,
a.sozo-page-item:visited,
span.sozo-page-item,
button.sozo-page-item {
  min-width: 36px !important;
  height: 36px !important;
  padding: 0 6px !important;
  border-radius: 50% !important;
  background: transparent !important;
  color: #41413E !important;
  text-decoration: none !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-weight: 600 !important;
  font-size: 14px !important;
  line-height: 1 !important;
  border: none !important;
  box-shadow: none !important;
  margin: 0 !important;
  box-sizing: border-box !important;
}
a.sozo-page-item:hover,
button.sozo-page-item:hover:not(.active):not(.dots) {
  background: #E9DFD5 !important;
  color: #1A2080 !important;
  text-decoration: none !important;
}
span.sozo-page-item.active,
button.sozo-page-item.active {
  background: #1A2080 !important;
  color: #ffffff !important;
  box-shadow: 0 4px 10px rgba(26, 32, 128, 0.25) !important;
  cursor: default !important;
}
span.sozo-page-item.dots {
  min-width: 24px !important;
  padding: 0 !important;
  cursor: default !important;
  color: #777771 !important;
  background: transparent !important;
}
a.sozo-page-arrow,
a.sozo-page-arrow:visited,
span.sozo-page-arrow,
button.sozo-page-arrow {
  min-width: 36px !important;
  height: 36px !important;
  padding: 0 !important;
  border-radius: 50% !important;
  background: transparent !important;
  color: #1A2080 !important;
  text-decoration: none !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-size: 18px !important;
  font-weight: 700 !important;
  line-height: 1 !important;
  border: none !important;
  box-shadow: none !important;
  margin: 0 !important;
}
a.sozo-page-arrow:hover,
button.sozo-page-arrow:hover:not(:disabled):not(.disabled) {
  background: #E9DFD5 !important;
  color: #1A2080 !important;
  text-decoration: none !important;
}
span.sozo-page-arrow.disabled,
button.sozo-page-arrow:disabled,
button.sozo-page-arrow.disabled {
  color: #DFDBD4 !important;
  background: transparent !important;
  cursor: not-allowed !important;
  pointer-events: none !important;
}
@media (max-width: 768px) {
  a.sozo-page-item,
  span.sozo-page-item,
  button.sozo-page-item {
    min-width: 32px !important;
    height: 32px !important;
    font-size: 13px !important;
  }
  a.sozo-page-arrow,
  span.sozo-page-arrow,
  button.sozo-page-arrow {
    min-width: 32px !important;
    height: 32px !important;
    font-size: 16px !important;
  }
}

/* ==================== 9. DIRECTORY KOTA & AREA (INTERNAL LINKING SEO) ==================== */
.sozo-area-directory {
  margin-top: 48px !important;
  padding: 36px 32px !important;
  background: #ffffff !important;
  border: 1px solid #e5e7eb !important;
  border-radius: 20px !important;
  box-shadow: 0 8px 24px rgba(26, 32, 128, 0.04) !important;
}
.sozo-area-dir-head {
  margin-bottom: 24px !important;
  padding-bottom: 18px !important;
  border-bottom: 1px solid #eef0f4 !important;
}
.sozo-area-dir-badge {
  display: inline-block !important;
  padding: 4px 12px !important;
  margin-bottom: 8px !important;
  border-radius: 999px !important;
  background: #E9DFD5 !important;
  color: #1A2080 !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  letter-spacing: 0.08em !important;
  text-transform: uppercase !important;
}
.sozo-area-dir-title {
  margin: 0 0 6px !important;
  font-size: clamp(20px, 2.4vw, 26px) !important;
  font-weight: 700 !important;
  line-height: 1.3 !important;
  color: #1A2080 !important;
}
.sozo-area-dir-desc {
  margin: 0 !important;
  font-size: 14px !important;
  line-height: 1.6 !important;
  color: #4b5563 !important;
}
.sozo-area-grid {
  display: grid !important;
  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
  gap: 24px !important;
}
.sozo-area-col {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  min-width: 0 !important;
}
.sozo-area-col-title {
  margin: 0 0 4px !important;
  padding-bottom: 8px !important;
  border-bottom: 2px solid #E9DFD5 !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  color: #1A2080 !important;
  letter-spacing: 0.01em !important;
  white-space: nowrap !important;
}
.sozo-area-list {
  list-style: none !important;
  margin: 0 !important;
  padding: 0 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 6px !important;
}
.sozo-area-list li {
  margin: 0 !important;
  padding: 0 !important;
  list-style: none !important;
}
.sozo-area-list a,
.sozo-area-list a:visited {
  display: inline-flex !important;
  align-items: center !important;
  gap: 6px !important;
  font-size: 13.5px !important;
  font-weight: 500 !important;
  line-height: 1.45 !important;
  color: #374151 !important;
  text-decoration: none !important;
  transition: color 0.18s ease, transform 0.18s ease !important;
}
.sozo-area-list a:hover {
  color: #1A2080 !important;
  text-decoration: underline !important;
  text-underline-offset: 3px !important;
}
.sozo-area-list a.is-parent {
  font-weight: 700 !important;
  color: #1A2080 !important;
}
.sozo-area-sublist {
  list-style: none !important;
  margin: 4px 0 6px 12px !important;
  padding: 0 0 0 10px !important;
  border-left: 2px solid #eef0f4 !important;
  display: flex !important;
  flex-direction: column !important;
  gap: 4px !important;
}
.sozo-area-sublist a,
.sozo-area-sublist a:visited {
  font-size: 12.5px !important;
  font-weight: 500 !important;
  color: #6b7280 !important;
}
.sozo-area-sublist a:hover {
  color: #1A2080 !important;
}
@media (max-width: 1024px) {
  .sozo-area-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 20px !important;
  }
}
@media (max-width: 640px) {
  .sozo-area-directory {
    margin-top: 32px !important;
    padding: 24px 18px !important;
    border-radius: 16px !important;
  }
  .sozo-area-grid {
    grid-template-columns: 1fr !important;
    gap: 20px !important;
  }
  .sozo-area-col-title {
    white-space: normal !important;
  }
}

</style>

<div class="sozo-locator-wrapper-bg">
  <div class="sozo-locator-container">

    <!-- ==================== 1. HERO SECTION ==================== -->
    <div class="sozo-hero-section">
      <nav class="sozo-locator-breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="https://sozoskinclinic.com/">Beranda</a></li>
          <li class="separator" aria-hidden="true">/</li>
          <li aria-current="page"><span>Lokasi</span></li>
        </ol>
      </nav>
      <span class="sozo-hero-badge">Lokasi Sozo</span>
      <h1 class="sozo-hero-title">Lokasi Klinik Kecantikan Terdekat</h1>
      <p class="sozo-hero-desc">80+ cabang tersebar di seluruh Indonesia, siap memberikan perawatan kulit terbaik untukmu</p>
    </div>

    <!-- ==================== 2. SEARCH CONSOLE ==================== -->
    <div class="sozo-search-wrapper">
      <div class="sozo-tab-container">
        <div class="sozo-tab-item active">
          <svg viewBox="0 0 24 24">
            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
          </svg>
          Cari Klinik
        </div>
      </div>

      <div class="sozo-search-card">
        <div class="sozo-input-field sozo-trigger-field" id="sozoLocationTrigger">
          <svg class="sozo-icon" viewBox="0 0 384 512">
            <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
          </svg>
          <span class="sozo-trigger-text" id="sozoSelectedLocationText">Pilih Lokasi</span>
          <svg class="sozo-chevron" viewBox="0 0 320 512">
            <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
          </svg>
        </div>

        <div class="sozo-input-field sozo-text-field">
          <svg class="sozo-icon" viewBox="0 0 512 512">
            <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
          </svg>
          <input type="text" id="sozoSearchInput" data-clarity-unmask="true" placeholder="Ketik lokasi / nama cabang klinik...">
        </div>

        <button type="button" class="sozo-submit-btn" id="sozoSubmitBtn">
          <svg viewBox="0 0 512 512">
            <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
          </svg>
          <span>Cari</span>
        </button>
      </div>
    </div>

    <!-- ==================== 3. QUICK LINKS (12 KOTA POPULER) ==================== -->
    <div class="sozo-quick-links-wrapper">
      <div class="sozo-quick-links">
        <a href="https://sozoskinclinic.com/lokasi/jakarta/" class="sozo-quick-link-btn" data-city="Jakarta"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Jakarta</a>
        <a href="https://sozoskinclinic.com/lokasi/tangerang/" class="sozo-quick-link-btn" data-city="Tangerang"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Tangerang</a>
        <a href="https://sozoskinclinic.com/lokasi/depok/" class="sozo-quick-link-btn" data-city="Depok"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Depok</a>
        <a href="https://sozoskinclinic.com/lokasi/bogor/" class="sozo-quick-link-btn" data-city="Bogor"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bogor</a>
        <a href="https://sozoskinclinic.com/lokasi/bekasi/" class="sozo-quick-link-btn" data-city="Bekasi"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bekasi</a>
        <a href="https://sozoskinclinic.com/lokasi/bandung/" class="sozo-quick-link-btn" data-city="Bandung"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Bandung</a>
        <a href="https://sozoskinclinic.com/lokasi/surabaya/" class="sozo-quick-link-btn" data-city="Surabaya"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Surabaya</a>
        <a href="https://sozoskinclinic.com/lokasi/semarang/" class="sozo-quick-link-btn" data-city="Semarang"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Semarang</a>
        <a href="https://sozoskinclinic.com/lokasi/jogja/" class="sozo-quick-link-btn" data-city="Jogja"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Jogja</a>
        <a href="https://sozoskinclinic.com/lokasi/malang/" class="sozo-quick-link-btn" data-city="Malang"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Malang</a>
        <a href="https://sozoskinclinic.com/lokasi/medan/" class="sozo-quick-link-btn" data-city="Medan"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Medan</a>
        <a href="https://sozoskinclinic.com/lokasi/makassar/" class="sozo-quick-link-btn" data-city="Makassar"><svg viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg>Makassar</a>
      </div>
    </div>

    <!-- ==================== 4. CLINIC GRID (SERVER-SIDE 6 CABANG/HALAMAN) ==================== -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
      <symbol id="sozo-i-pin" viewBox="0 0 384 512"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></symbol>
      <symbol id="sozo-i-wa" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157.1zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></symbol>
      <symbol id="sozo-i-map" viewBox="0 0 24 24" fill="none" stroke-width="2"><polygon points="1 6 8 2 16 6 23 2 23 18 16 22 8 18 1 22 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></symbol>
    </svg>

    <div id="sozoClinicGrid" class="sozo-map-grid">
<?php
        foreach ($page_items as $c) {
            sozo_lok_render_card($c);
        }
        ?>
    </div>

    <!-- ==================== 5. PAGINATION (<a href> SERVER-SIDE) ==================== -->
<?php sozo_lok_render_pagination($page, $total_pages); ?>

    <!-- ==================== 6. EMPTY STATE ==================== -->
    <div id="sozoEmptyState" class="sozo-empty-state">
      <div class="sozo-empty-icon">&#128205;</div>
      <h3>Klinik belum ditemukan di lokasi "<span id="sozoSearchKeyword"></span>"</h3>
      <p>Coba kata kunci lain atau pilih provinsi dari daftar lokasi.</p>
      <button type="button" class="sozo-btn-reset" id="sozoResetBtn">Reset Pencarian</button>
    </div>

    <!-- ==================== 7. DIRECTORY KOTA & AREA (41 INTERNAL LINKS) ==================== -->
    <section class="sozo-area-directory" aria-labelledby="sozo-area-dir-title">
      <div class="sozo-area-dir-head">
        <span class="sozo-area-dir-badge">Jaringan Cabang</span>
        <h2 class="sozo-area-dir-title" id="sozo-area-dir-title">Jelajahi Lokasi Klinik Sozo per Kota &amp; Area</h2>
        <p class="sozo-area-dir-desc">Pilih kota atau area terdekat untuk melihat daftar lengkap cabang, alamat, dan jadwal operasional Sozo Skin Clinic.</p>
      </div>

      <div class="sozo-area-grid">
<?php foreach (sozo_lok_area_directory() as $group) : ?>
        <div class="sozo-area-col">
          <h3 class="sozo-area-col-title"><?php echo esc_html($group['title']); ?></h3>
          <ul class="sozo-area-list">
<?php foreach ($group['items'] as $item) : ?>
            <li>
              <a href="<?php echo esc_url($item['url']); ?>"<?php echo !empty($item['parent']) ? ' class="is-parent"' : ''; ?>><?php echo esc_html($item['label']); ?></a>
<?php if (!empty($item['children'])) : ?>
              <ul class="sozo-area-sublist">
<?php foreach ($item['children'] as $child) : ?>
                <li><a href="<?php echo esc_url($child['url']); ?>"><?php echo esc_html($child['label']); ?></a></li>
<?php endforeach; ?>
              </ul>
<?php endif; ?>
            </li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endforeach; ?>
      </div>
    </section>

  </div>
</div>

<!-- ==================== 8. LOCATION MODAL ==================== -->
<div class="sozo-modal-overlay" id="sozoLocationModal">
  <div class="sozo-modal-card">
    <div class="sozo-modal-header">
      <h3>Pilih Lokasi</h3>
      <button type="button" class="sozo-modal-close-btn" id="sozoModalClose">&times;</button>
    </div>

    <div class="sozo-modal-search-wrapper">
      <svg viewBox="0 0 512 512">
        <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
      </svg>
      <input type="text" id="sozoModalSearchInput" data-clarity-unmask="true" placeholder="Cari Provinsi / Kota...">
    </div>

    <div class="sozo-modal-list" id="sozoModalLocationList"></div>

    <div class="sozo-modal-footer">
      <button type="button" class="sozo-apply-btn" id="sozoModalApplyBtn">TERAPKAN</button>
    </div>
  </div>
</div>

<!-- ==================== 9. FLOATING PROMO BUTTON ==================== -->
<a href="https://sozoskinclinic.com/promo/" target="_blank" rel="noopener noreferrer" class="sozo-floating-promo" id="sozoFloatingPromoBtn" aria-label="Lihat Promo Klinik Sozo">
  <div class="sozo-promo-icon-circle">
    <svg viewBox="0 0 512 512">
      <path d="M437.33 128h-38.62C407.38 113.67 416 93.9 416 72c0-39.7-32.3-72-72-72-43.6 0-77.94 36.63-88 77.29C245.94 36.63 211.6 0 168 0c-39.7 0-72 32.3-72 72 0 21.9 8.62 41.67 17.29 56H74.67C33.43 128 0 161.43 0 202.67V240c0 8.84 7.16 16 16 16h216V128h-32c-22.06 0-40-17.94-40-40s17.94-40 40-40c26.96 0 53.64 29.82 56 80h32c2.36-50.18 29.04-80 56-80 22.06 0 40 17.94 40 40s-17.94 40-40 40h-32v128h216c8.84 0 16-7.16 16-16v-37.33C480 161.43 446.57 128 437.33 128zM32 288v176c0 26.51 21.49 48 48 48h152V288H32zm248 224h152c26.51 0 48-21.49 48-48V288H280v224z"/>
    </svg>
  </div>
  <span class="sozo-promo-label">Promo</span>
  <span class="sozo-promo-badge-ping"></span>
</a>

<!-- Data JSON seluruh cabang untuk filter & pencarian instan di sisi klien -->
<script type="application/json" id="sozo-locator-data"><?php echo wp_json_encode($clinics, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>

<script data-no-optimize="1" data-no-defer="1">
(function() {
  'use strict';

  var ITEMS_PER_PAGE = <?php echo (int) sozo_lok_page_size(); ?>;

  function initSozoLocator() {
    var gridContainer = document.getElementById("sozoClinicGrid");
    var paginationContainer = document.getElementById("sozoPagination");
    var dataEl = document.getElementById("sozo-locator-data");
    var locationTrigger = document.getElementById("sozoLocationTrigger");
    if (!gridContainer || !dataEl || !locationTrigger || gridContainer.classList.contains("is-ready")) return Boolean(gridContainer);

    var provinces = [
      "Semua Lokasi", "DKI Jakarta", "Jawa Barat", "Banten", "Jawa Tengah",
      "DI Yogyakarta", "Jawa Timur", "Bali", "Nusa Tenggara Barat",
      "Sumatera Utara", "Sumatera Selatan", "Riau", "Kepulauan Riau",
      "Jambi", "Kalimantan Barat", "Kalimantan Selatan", "Kalimantan Timur",
      "Sulawesi Utara", "Sulawesi Selatan", "Lainnya"
    ];

    var allClinics = [];
    try {
      allClinics = JSON.parse(dataEl.textContent || "[]");
    } catch (e) {
      allClinics = [];
    }

    var searchInput = document.getElementById("sozoSearchInput");
    var submitBtn = document.getElementById("sozoSubmitBtn");
    var emptyState = document.getElementById("sozoEmptyState");
    var searchKeywordText = document.getElementById("sozoSearchKeyword");
    var resetBtn = document.getElementById("sozoResetBtn");

    var selectedLocationText = document.getElementById("sozoSelectedLocationText");
    var locationModal = document.getElementById("sozoLocationModal");
    var modalClose = document.getElementById("sozoModalClose");
    var modalList = document.getElementById("sozoModalLocationList");
    var modalSearchInput = document.getElementById("sozoModalSearchInput");
    var modalApplyBtn = document.getElementById("sozoModalApplyBtn");
    var floatingPromoBtn = document.getElementById("sozoFloatingPromoBtn");

    var initialGridHtml = gridContainer.innerHTML;
    var initialPagerHtml = paginationContainer ? paginationContainer.innerHTML : "";

    var filterPage = 1;
    var selectedProvince = "Semua Lokasi";
    var tempSelectedProvince = "Semua Lokasi";
    var searchDebounceTimer = null;

    function trackEvent(eventName, params) {
      params = params || {};
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push(Object.assign({ event: eventName }, params));
      if (typeof window.clarity === "function") {
        window.clarity("event", eventName);
        Object.keys(params).forEach(function(k) {
          if (params[k] !== undefined && params[k] !== null && params[k] !== "") {
            window.clarity("set", k, String(params[k]));
          }
        });
      }
    }

    function esc(str) {
      return String(str == null ? "" : str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
    }

    function bindCardTracking(scope) {
      Array.prototype.forEach.call(scope.querySelectorAll(".sozo-map-card"), function(card) {
        var cleanName = card.getAttribute("data-branch-name") || "";
        var clinicProvince = card.getAttribute("data-branch-province") || "";
        var url = card.getAttribute("data-url") || "";
        var titleLink = card.querySelector(".sozo-branch-link");
        var waBtn = card.querySelector(".sozo-btn-wa");
        var mapsBtn = card.querySelector(".sozo-btn-maps");

        if (titleLink) {
          titleLink.addEventListener("click", function() {
            trackEvent("branch_title_click", {
              clicked_branch_name: cleanName,
              clicked_branch_province: clinicProvince,
              destination_url: url
            });
          });
        }
        if (waBtn) {
          waBtn.addEventListener("click", function() {
            trackEvent("branch_wa_click", {
              clicked_branch_name: cleanName,
              clicked_branch_province: clinicProvince
            });
          });
        }
        if (mapsBtn) {
          mapsBtn.addEventListener("click", function() {
            trackEvent("branch_maps_click", {
              clicked_branch_name: cleanName,
              clicked_branch_province: clinicProvince
            });
          });
        }
      });
    }

    function buildCardHtml(c) {
      return '' +
        '<div class="sozo-map-card" data-branch-name="' + esc(c.branch) + '" data-branch-province="' + esc(c.province) + '" data-name="' + esc(c.name) + '" data-province="' + esc(c.province) + '" data-url="' + esc(c.url) + '">' +
          '<div class="sozo-card-media"><img src="' + esc(c.img) + '" alt="' + esc(c.alt) + '" class="sozo-card-photo" loading="lazy" width="190" height="190"></div>' +
          '<div class="sozo-card-content">' +
            '<span class="sozo-region-badge"><svg aria-hidden="true"><use href="#sozo-i-pin"></use></svg>' + esc(c.province) + '</span>' +
            '<h3><a href="' + esc(c.url) + '" class="sozo-branch-link">' + esc(c.branch) + '</a></h3>' +
            '<p class="sozo-address">' + esc(c.address) + '</p>' +
            '<div class="sozo-action-buttons">' +
              '<a href="' + esc(c.wa) + '" target="_blank" rel="noopener" class="sozo-btn sozo-btn-wa" data-wa-src="organic"><svg aria-hidden="true"><use href="#sozo-i-wa"></use></svg> BUAT JADWAL</a>' +
              '<a href="' + esc(c.maps) + '" target="_blank" rel="noopener" class="sozo-btn sozo-btn-maps"><svg aria-hidden="true"><use href="#sozo-i-map"></use></svg> LIHAT MAPS &gt;</a>' +
            '</div>' +
          '</div>' +
        '</div>';
    }

    function isFiltered() {
      return Boolean((searchInput && searchInput.value.trim()) || selectedProvince !== "Semua Lokasi");
    }

    function restoreServerView() {
      gridContainer.style.display = "";
      gridContainer.innerHTML = initialGridHtml;
      bindCardTracking(gridContainer);
      if (emptyState) emptyState.style.display = "none";
      if (paginationContainer) {
        paginationContainer.innerHTML = initialPagerHtml;
        paginationContainer.style.display = initialPagerHtml.trim() ? "flex" : "none";
      }
    }

    function pageRange(current, total) {
      var out = [];
      var last = 0;
      for (var i = 1; i <= total; i++) {
        if (i === 1 || i === total || (i >= current - 1 && i <= current + 1)) {
          if (last && i - last === 2) out.push(last + 1);
          else if (last && i - last > 2) out.push("…");
          out.push(i);
          last = i;
        }
      }
      return out;
    }

    function renderFilterPagination(totalPages) {
      if (!paginationContainer) return;
      paginationContainer.innerHTML = "";
      if (totalPages <= 1) {
        paginationContainer.style.display = "none";
        return;
      }
      paginationContainer.style.display = "flex";

      function mkBtn(label, targetPage, opts) {
        var b = document.createElement("button");
        b.type = "button";
        b.className = opts.arrow
          ? ("sozo-page-arrow" + (opts.disabled ? " disabled" : ""))
          : ("sozo-page-item" + (opts.active ? " active" : ""));
        b.innerHTML = label;
        b.setAttribute("aria-label", opts.aria);
        if (opts.active) b.setAttribute("aria-current", "page");
        if (opts.disabled) b.disabled = true;
        b.addEventListener("click", function() {
          if (opts.disabled || opts.active) return;
          filterPage = targetPage;
          renderFiltered();
          window.scrollTo({ top: gridContainer.offsetTop - 120, behavior: "smooth" });
        });
        return b;
      }

      paginationContainer.appendChild(mkBtn("&#8249;", filterPage - 1, { arrow: true, aria: "Halaman sebelumnya", disabled: filterPage === 1 }));
      pageRange(filterPage, totalPages).forEach(function(p) {
        if (p === "…") {
          var dots = document.createElement("span");
          dots.className = "sozo-page-item dots";
          dots.setAttribute("aria-hidden", "true");
          dots.innerHTML = "&hellip;";
          paginationContainer.appendChild(dots);
        } else {
          paginationContainer.appendChild(mkBtn(String(p), p, { aria: "Halaman " + p, active: p === filterPage }));
        }
      });
      paginationContainer.appendChild(mkBtn("&#8250;", filterPage + 1, { arrow: true, aria: "Halaman berikutnya", disabled: filterPage === totalPages }));
    }

    function renderFiltered() {
      if (!isFiltered()) {
        restoreServerView();
        return;
      }
      var query = (searchInput ? searchInput.value : "").toLowerCase().trim();
      var matched = allClinics.filter(function(c) {
        var matchProv = (selectedProvince === "Semua Lokasi") || (c.province === selectedProvince);
        var matchText = !query ||
          c.name.toLowerCase().indexOf(query) !== -1 ||
          c.address.toLowerCase().indexOf(query) !== -1 ||
          c.province.toLowerCase().indexOf(query) !== -1;
        return matchProv && matchText;
      });

      if (matched.length === 0) {
        gridContainer.style.display = "none";
        if (paginationContainer) paginationContainer.style.display = "none";
        if (emptyState) emptyState.style.display = "block";
        if (searchKeywordText) {
          var label = query || selectedProvince;
          searchKeywordText.textContent = label;
        }
        return;
      }

      var totalPages = Math.max(1, Math.ceil(matched.length / ITEMS_PER_PAGE));
      if (filterPage > totalPages) filterPage = totalPages;
      var start = (filterPage - 1) * ITEMS_PER_PAGE;
      var slice = matched.slice(start, start + ITEMS_PER_PAGE);

      if (emptyState) emptyState.style.display = "none";
      gridContainer.style.display = "";
      gridContainer.innerHTML = slice.map(buildCardHtml).join("");
      bindCardTracking(gridContainer);
      renderFilterPagination(totalPages);
    }

    function executeFilter(isImmediate) {
      filterPage = 1;
      renderFiltered();
      clearTimeout(searchDebounceTimer);
      var query = (searchInput ? searchInput.value : "").trim();
      var runTrack = function() {
        if (query.length > 0 || selectedProvince !== "Semua Lokasi") {
          trackEvent("locator_search", {
            search_query: query,
            selected_province: selectedProvince
          });
        }
      };
      if (isImmediate) runTrack();
      else searchDebounceTimer = setTimeout(runTrack, 700);
    }

    function populateModalList(filterTerm) {
      if (!modalList) return;
      modalList.innerHTML = "";
      var term = (filterTerm || "").toLowerCase();
      provinces.filter(function(p) { return p.toLowerCase().indexOf(term) !== -1; }).forEach(function(prov) {
        var item = document.createElement("div");
        item.className = "sozo-modal-item";
        var id = "prov_" + prov.replace(/\s+/g, "");
        var isChecked = tempSelectedProvince === prov ? "checked" : "";
        item.innerHTML = '<label for="' + id + '">' + esc(prov) + '</label><input type="radio" id="' + id + '" name="sozo_modal_prov" value="' + esc(prov) + '" ' + isChecked + '>';
        item.addEventListener("click", function() {
          var radio = item.querySelector("input");
          if (radio) radio.checked = true;
          tempSelectedProvince = prov;
        });
        modalList.appendChild(item);
      });
    }

    locationTrigger.addEventListener("click", function() {
      tempSelectedProvince = selectedProvince;
      populateModalList("");
      if (locationModal) locationModal.classList.add("active");
      if (modalSearchInput) {
        modalSearchInput.value = "";
        modalSearchInput.focus();
      }
      trackEvent("modal_location_open");
    });

    if (modalClose) {
      modalClose.addEventListener("click", function() {
        if (locationModal) locationModal.classList.remove("active");
      });
    }

    if (locationModal) {
      locationModal.addEventListener("click", function(e) {
        if (e.target === locationModal) locationModal.classList.remove("active");
      });
    }

    if (modalSearchInput) {
      modalSearchInput.addEventListener("input", function(e) {
        populateModalList(e.target.value);
      });
    }

    if (modalApplyBtn) {
      modalApplyBtn.addEventListener("click", function() {
        selectedProvince = tempSelectedProvince;
        if (selectedLocationText) {
          selectedLocationText.textContent = selectedProvince === "Semua Lokasi" ? "Pilih Lokasi" : selectedProvince;
        }
        if (locationModal) locationModal.classList.remove("active");
        executeFilter(true);
        trackEvent("filter_province_apply", { selected_province: selectedProvince });
      });
    }

    Array.prototype.forEach.call(document.querySelectorAll(".sozo-quick-link-btn"), function(btn) {
      btn.addEventListener("click", function() {
        var city = btn.getAttribute("data-city") || btn.textContent.trim();
        trackEvent("quick_link_click", { quick_city: city });
      });
    });

    if (searchInput) {
      searchInput.addEventListener("input", function() { executeFilter(false); });
      searchInput.addEventListener("keypress", function(e) {
        if (e.key === "Enter") executeFilter(true);
      });
    }
    if (submitBtn) {
      submitBtn.addEventListener("click", function() { executeFilter(true); });
    }
    if (resetBtn) {
      resetBtn.addEventListener("click", function() {
        if (searchInput) searchInput.value = "";
        selectedProvince = "Semua Lokasi";
        if (selectedLocationText) selectedLocationText.textContent = "Pilih Lokasi";
        restoreServerView();
        trackEvent("reset_search_click");
      });
    }
    if (floatingPromoBtn) {
      floatingPromoBtn.addEventListener("click", function() {
        trackEvent("floating_promo_click", { destination: "promo_page" });
      });
    }

    bindCardTracking(gridContainer);
    gridContainer.classList.add("is-ready");
    return true;
  }

  var attempts = 0;
  function run() {
    if (initSozoLocator()) return;
    if (attempts++ < 30) setTimeout(run, 200);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", run);
  else run();

  window.addEventListener("elementor/frontend/init", function() {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction("frontend/element_ready/shortcode.default", run);
      window.elementorFrontend.hooks.addAction("frontend/element_ready/html.default", run);
    }
  });
})();
</script>
        <?php
        return ob_get_clean();
    }
}
