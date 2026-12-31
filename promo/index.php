/**
 * Plugin Name: SOZO Skin Promo Engine - Full Clean Admin & UI
 * Description: Bulk upload gambar promo, Master Shortcode, Modular Shortcode, Category Shortcode, Strict CSS & Exact WA Link
 */

if (!defined('ABSPATH')) exit;

// ============ 1. REGISTER CUSTOM POST TYPE & TAXONOMY ============
add_action('init', function() {
    $labels = array(
        'name'          => 'Promo SOZO',
        'singular_name' => 'Promo',
        'menu_name'     => 'Promo SOZO',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-tickets-alt',
        'supports'           => array('title'),
        'capabilities'       => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap'       => true,
    );
    register_post_type('sozo_promo', $args);

    register_taxonomy('promo_category', 'sozo_promo', array(
        'label'             => 'Kategori Promo',
        'labels'            => array(
            'name'          => 'Kategori Promo',
            'singular_name' => 'Kategori Promo',
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'kategori-promo'),
    ));
});

// ============ 2. BERSIHKAN SUBMENU YANG TIDAK TERPAKAI ============
add_action('admin_menu', function() {
    remove_submenu_page('edit.php?post_type=sozo_promo', 'edit.php?post_type=sozo_promo');
}, 999);


// ============ 3. NATIVE GALLERY FIELD DI KATEGORI ============
add_action('promo_category_add_form_fields', 'sozo_promo_taxonomy_add_meta_fields', 10, 2);
add_action('promo_category_edit_form_fields', 'sozo_promo_taxonomy_edit_meta_fields', 10, 2);

function sozo_promo_taxonomy_add_meta_fields($taxonomy) {
    ?>
    <div class="form-field term-group">
        <label for="sozo_promo_gallery">Gambar Promo (Upload Banyak Sekaligus)</label>
        <input type="hidden" id="sozo_promo_gallery" name="sozo_promo_gallery" value="">
        <div id="sozo-gallery-preview" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:10px;"></div>
        <button type="button" class="button button-secondary" id="sozo-upload-gallery-btn">Pilih / Upload Gambar Promo</button>
    </div>
    <?php
}

function sozo_promo_taxonomy_edit_meta_fields($term, $taxonomy) {
    $gallery_ids = get_term_meta($term->term_id, 'sozo_promo_gallery', true);
    ?>
    <tr class="form-field term-group-wrap">
        <th scope="row"><label for="sozo_promo_gallery">Gambar Promo (Upload Banyak Sekaligus)</label></th>
        <td>
            <input type="hidden" id="sozo_promo_gallery" name="sozo_promo_gallery" value="<?php echo esc_attr($gallery_ids); ?>">
            <div id="sozo-gallery-preview" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                <?php
                if (!empty($gallery_ids)) {
                    $ids = explode(',', $gallery_ids);
                    foreach ($ids as $id) {
                        $url = wp_get_attachment_image_url($id, 'thumbnail');
                        if ($url) {
                            echo '<div style="position:relative;" data-id="' . esc_attr($id) . '"><img src="' . esc_url($url) . '" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ccc;"><span class="sozo-remove-img" style="position:absolute;top:-5px;right:-5px;background:red;color:#fff;border-radius:50%;width:18px;height:18px;text-align:center;line-height:16px;cursor:pointer;font-size:11px;font-weight:bold;">&times;</span></div>';
                        }
                    }
                }
                ?>
            </div>
            <button type="button" class="button button-secondary" id="sozo-upload-gallery-btn">Pilih / Upload Gambar Promo</button>
        </td>
    </tr>
    <?php
}

add_action('created_promo_category', 'sozo_save_taxonomy_custom_meta', 10, 2);
add_action('edited_promo_category', 'sozo_save_taxonomy_custom_meta', 10, 2);

function sozo_save_taxonomy_custom_meta($term_id, $tt_id) {
    if (isset($_POST['sozo_promo_gallery'])) {
        update_term_meta($term_id, 'sozo_promo_gallery', sanitize_text_field($_POST['sozo_promo_gallery']));
    }
}

add_action('admin_enqueue_scripts', function($hook) {
    if ('edit-tags.php' === $hook || 'term.php' === $hook) {
        wp_enqueue_media();
        add_action('admin_footer', function() {
            ?>
            <script>
            jQuery(document).ready(function($){
                var frame;
                $('#sozo-upload-gallery-btn').on('click', function(e){
                    e.preventDefault();
                    if (frame) { frame.open(); return; }
                    frame = wp.media({
                        title: 'Pilih / Upload Gambar Promo',
                        button: { text: 'Gunakan Gambar Ini' },
                        multiple: true
                    });
                    frame.on('select', function(){
                        var selection = frame.state().get('selection');
                        var ids = $('#sozo_promo_gallery').val() ? $('#sozo_promo_gallery').val().split(',') : [];
                        
                        selection.map(function(attachment){
                            attachment = attachment.toJSON();
                            if (ids.indexOf(attachment.id.toString()) === -1) {
                                ids.push(attachment.id);
                                var thumb = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                                $('#sozo-gallery-preview').append('<div style="position:relative;" data-id="'+attachment.id+'"><img src="'+thumb+'" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ccc;"><span class="sozo-remove-img" style="position:absolute;top:-5px;right:-5px;background:red;color:#fff;border-radius:50%;width:18px;height:18px;text-align:center;line-height:16px;cursor:pointer;font-size:11px;font-weight:bold;">&times;</span></div>');
                            }
                        });
                        $('#sozo_promo_gallery').val(ids.join(','));
                    });
                    frame.open();
                });

                $(document).on('click', '.sozo-remove-img', function(){
                    var parent = $(this).parent();
                    var id = parent.data('id').toString();
                    var ids = $('#sozo_promo_gallery').val().split(',');
                    ids = ids.filter(function(val){ return val !== id; });
                    $('#sozo_promo_gallery').val(ids.join(','));
                    parent.remove();
                });
            });
            </script>
            <?php
        });
    }
});


// ============ 4. HELPER GLOBAL ============
function sozo_get_wa_link() {
    return "https://api.whatsapp.com/send?phone=6285175225664&text=Halo%2C%20saya%20mau%20booking%20promo%20treatment%20%20di%20Sozo%20%5Bsrc%3AORG-Promo%5D";
}

function sozo_render_category_gallery_slider($category_slug, $custom_wa_link = '') {
    $images = array();
    $is_general = ($category_slug === 'general-promo');
    $term = get_term_by('slug', $category_slug, 'promo_category');
    $category_name = $term && !is_wp_error($term) ? $term->name : 'Promo';
    $wa_link = $custom_wa_link ? $custom_wa_link : sozo_get_wa_link();

    // Data statis khusus General Promo
    if ($is_general) {
        $images = array(
            array('url' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-28-at-15.25.53.webp', 'alt' => 'General Promo SOZO Skin'),
            array('url' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/08/WhatsApp-Image-2026-08-28-at-15.25.53-1.webp', 'alt' => 'General Promo SOZO Skin'),
            array('url' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/SEO-Banner-SKIN-Agustus-2026-16x9-8.webp', 'alt' => 'General Promo SOZO Skin'),
            array('url' => 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/SEO-Banner-SKIN-Agustus-2026-16x9-15.webp', 'alt' => 'General Promo SOZO Skin'),
        );
    } else {
        if ($term) {
            $gallery_ids = get_term_meta($term->term_id, 'sozo_promo_gallery', true);
            if (!empty($gallery_ids)) {
                $ids = explode(',', $gallery_ids);
                foreach ($ids as $id) {
                    $url = wp_get_attachment_image_url($id, 'full');
                    $alt = get_post_meta($id, '_wp_attachment_image_alt', true);
                    if ($url) {
                        $images[] = array(
                            'url' => $url,
                            'alt' => $alt ? $alt : 'Promo SOZO Skin'
                        );
                    }
                }
            }
        }
    }

    if (empty($images)) {
        return '<p class="sz-promo-empty">Belum ada promo aktif untuk kategori ini.</p>';
    }

    ob_start();
    ?>
    <div class="sz-promo-slider-container <?php echo $is_general ? 'sz-slider-general' : ''; ?>">
        <?php if (!$is_general): ?>
        <button class="sz-promo-nav-btn prev" aria-label="Promo sebelumnya" type="button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <?php endif; ?>

        <div class="sz-promo-grid">
            <?php 
            $i = 0;
            foreach ($images as $img) : 
            $i++;
            $image_alt = !empty($img['alt']) && $img['alt'] !== 'Promo SOZO Skin' && $img['alt'] !== 'General Promo SOZO Skin'
                ? $img['alt']
                : 'Promo ' . $category_name . ' pilihan ' . $i;
            $card_class = $is_general ? 'sz-promo-card sz-card-banner' : 'sz-promo-card';
            ?>
                <article class="<?php echo esc_attr($card_class); ?>">
                    <button class="sz-promo-image-trigger" type="button" aria-label="Perbesar gambar <?php echo esc_attr($image_alt); ?>" data-image-src="<?php echo esc_url($img['url']); ?>" data-image-alt="<?php echo esc_attr($image_alt); ?>">
                        <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy">
                    </button>
                    <a class="sz-promo-claim-btn" href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer">
                        Klaim Promo
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if (!$is_general): ?>
        <button class="sz-promo-nav-btn next" aria-label="Promo berikutnya" type="button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
        </button>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}


// ============ 4B. PROMO PERIODE (Year End -> 1.1 -> New Year) ============
// Hero dan daftar harga (tab) berganti otomatis per periode (WIB).
// Semua periode yang belum lewat ikut dicetak di HTML; yang aktif dipilih di
// browser pengunjung (JS bagian 8), jadi tetap tepat waktu walau halaman
// tersimpan di cache LiteSpeed. Server juga menandai periode aktif (class is-on)
// sebagai tampilan awal. Setiap ganti isi: Purge All di LiteSpeed Cache.
function sozo_promo_phases() {
    $up = 'https://asset.sozoskinclinic.com/wp-content/uploads/2026/12/';
    return array(
        array(
            'id'         => 'yeg',
            'start'      => '2026-12-24T00:00:00+07:00',
            'end'        => '2026-12-31T23:59:59+07:00',
            'variant'    => '',
            'title'      => 'Last Call! Promo Akhir Tahun Diskon s.d. 70%',
            'date_label' => '24–31 Desember 2026',
            'highlight'  => 'Treatment mulai 199RB',
            'lockup'     => $up . 'yead-end-glow-nobg.webp',
            'lockup_alt' => 'Year End Glow, Steal The Show',
            'lockup_w'   => 0,
            'lockup_h'   => 0,
            // Foto model background transparan (896x1120, badan menempel di sisi kanan gambar).
            'model'      => $up . 'Gemini_Generated_Image_a82e148689212d45.webp',
            'model_w'    => 896,
            'model_h'    => 1120,
            'data'       => 'sozo_yeg_data',
            'note'       => '<strong>Harga spesial kunjungan pertama di Sozo.</strong> Minimum transaksi Rp250.000, maksimal 2 treatment berbeda, DP Rp50.000.',
            'foot'       => '* Hanya tersedia di outlet tertentu. Harga belum termasuk service charge 5% (maks. Rp150.000). Tidak dapat digabung dengan promo lain.',
            'claim_note' => '<strong>Promo Year End Glow:</strong> Berlaku untuk booking dan transaksi 24–31 Desember 2026, hanya untuk customer yang belum pernah transaksi di SOZO. Minimum transaksi Rp250.000, maksimal 2 treatment yang berbeda, dan DP Rp50.000 saat membuat appointment. Tidak dapat digabungkan dengan promo lainnya.',
        ),
        array(
            'id'         => 'p11',
            'start'      => '2027-01-01T00:00:00+07:00',
            'end'        => '2027-01-03T23:59:59+07:00',
            'variant'    => 'p11',
            'title'      => 'Promo 1.1 New Year Deals, Treatment Mulai 199RB',
            'date_label' => '31 Desember 2026 – 3 Januari 2027',
            'highlight'  => 'Untuk pasien lama &amp; baru · Cicilan 0%',
            'lockup'     => $up . 'sozo-promo-11-lockup.webp',
            'lockup_alt' => 'Sozo New Year Promo, New Year Deals 1.1 Promonya Fantastis',
            'lockup_w'   => 780,
            'lockup_h'   => 712,
            'model'      => '',
            'data'       => 'sozo_p11_data',
            'note'       => '<strong>Promo 1.1 untuk pasien lama &amp; baru.</strong> Booking s.d. 3 Januari 2027, transaksi s.d. 5 Januari 2027.',
            'foot'       => '* Hanya tersedia di outlet tertentu, konfirmasi ketersediaan cabang saat booking. Tidak dapat digabung dengan promo, voucher, atau diskon lainnya.',
            'claim_note' => '<strong>Promo 1.1 New Year Deals:</strong> Berlaku untuk booking 31 Desember 2026–3 Januari 2027 dan transaksi 31 Desember 2026–5 Januari 2027, untuk pasien lama dan baru di seluruh klinik SOZO Skin. Tidak dapat digabungkan dengan promo, voucher, atau diskon lainnya dan tidak dapat diuangkan. Perubahan jadwal booking setelah periode promo tidak menggunakan harga promo. Treatment bertanda (*) hanya tersedia di outlet tertentu.',
        ),
        array(
            'id'         => 'ny',
            'start'      => '2027-01-04T00:00:00+07:00',
            'end'        => '2027-01-31T23:59:59+07:00',
            'variant'    => 'ny',
            'title'      => 'Promo Januari 2027, Treatment Favorit Mulai 399RB',
            'date_label' => '1–31 Januari 2027',
            'highlight'  => 'Cicilan 0% · Cashback s.d. 500RB',
            'lockup'     => $up . 'sozo-ny-new-year-lockup.webp',
            'lockup_alt' => 'New Year, New Beauty',
            'lockup_w'   => 1100,
            'lockup_h'   => 410,
            'model'      => $up . 'sozo-ny-hero-model.webp',
            'model_w'    => 2560,
            'model_h'    => 1428,
            'data'       => '',
            'note'       => '',
            'foot'       => '',
            'claim_note' => '<strong>Cashback s.d. Rp500.000:</strong> Pakai kode SOZOSPECIAL saat bayar dengan Indodana PayLater, periode 1–31 Januari 2027. S&amp;K berlaku.',
        ),
    );
}

// Periode aktif menurut jam server (dipakai sebagai tampilan awal saja).
function sozo_promo_phase_now() {
    $now = time();
    foreach (sozo_promo_phases() as $p) {
        if ($now >= strtotime($p['start']) && $now <= strtotime($p['end'])) return $p;
    }
    return null;
}

// Periode yang belum lewat (ikut dicetak supaya bisa dipilih di browser).
function sozo_promo_phases_upcoming() {
    $now = time();
    return array_values(array_filter(sozo_promo_phases(), function($p) use ($now) {
        return strtotime($p['end']) >= $now;
    }));
}

function sozo_promo_phase_attrs($p) {
    $cur = sozo_promo_phase_now();
    $on  = $cur && $cur['id'] === $p['id'];
    return ' data-szp-start="' . esc_attr($p['start']) . '" data-szp-end="' . esc_attr($p['end']) . '" data-szp="' . esc_attr($p['id']) . '"' . ($on ? ' data-szp-on="1"' : '');
}

// Masih ada promo periode (Year End/1.1/New Year) yang perlu tampil?
function sozo_yeg_is_active() {
    return count(sozo_promo_phases_upcoming()) > 0;
}

// Format item: [nama, harga asli (ribu, 0 = tanpa harga coret), harga promo (ribu), isi paket, 1 = unggulan]
function sozo_yeg_data() {
    return [
        ['id' => 'skin', 'tab' => 'Skin', 'title' => 'Promo Skin Treatment', 'groups' => [
            ['Harga di bawah 200RB', [
                ['Pink Lips Laser', 499, 199], ['IPL Glow', 399, 199], ['Whitening Peel', 299, 199]]],
            ['Harga di bawah 500RB', [
                ['Picolux Laser', 1199, 399, '', 1], ['Korean LHALA Peel', 789, 299], ['DPL Face Glow*', 499, 249], ['Sakura Pink Lips', 999, 399, 'Baby Pink Lips, Pink Lips Laser'],
                ['Sozo Signature Facial', 699, 399], ['Botox 10 Unit', 0, 499], ['Immune Glow Infusion', 599, 399], ['Meso Pigment', 629, 399],
                ['2in1 Instant Glow', 698, 398, 'IPL Glow, Skin Bright Facial'], ['2in1 Glow Facial', 798, 398, 'Pink Lips Laser, Skin Bright Facial'],
                ['2in1 Face Glow', 898, 398, 'IPL Glow, Pink Lips Laser'], ['2in1 LHALA Brightening Combo', 1188, 449, 'IPL Glow, LHALA Peel'],
                ['Radiance Bright Kit', 649, 445, 'Facial Wash, Serum, Night Cream, Moisturizer, Sunscreen'],
                ['3in1 Brightening Combo', 897, 499, 'Diamond Peel, IPL Glow, Glow Peel'],
                ['Korean LHALA Body', 1599, 499, 'Pilih 1 area: Underarm, Inner Thigh, Neck, Knee, Elbow']]],
            ['Harga di bawah 1JT', [
                ['Combo Glow Infusion + IPL Glow', 998, 549], ['2in1 Glow Laser', 1498, 599, 'Picolux Laser, Glow Peel'],
                ['Dazzling Glow', 1746, 599, 'Massage, Rejuve Laser, Glow Peel', 1],
                ['3in1 LHALA KoreanGlow', 2926, 699, 'Korean LHALA Peel, Glow Facial, Rejuve Laser', 1],
                ['Body Rejuve Laser', 1998, 699], ['Diamond Laser Facial', 1499, 699], ['Premium Glow Infusion', 1199, 949]]],
            ['Skinbooster mulai 800RB-an', [
                ['3-in-1 Dermaglow', 2999, 899], ['Luminous DNA Glow', 2698, 1299], ['Whitening Booster', 3598, 1699],
                ['Vitaran H Single', 2500, 1799], ['Rejuran Healer', 6499, 3599], ['Xela Rederm', 8598, 4399]]],
            ['Paket Glowing dari Dalam', [
                ['Lightening Supplements', 989, 399, '30 kapsul'], ['Signature Skin Brightening', 1149, 799, 'Immune Glow Infusion, Lightening Supplements 30 kapsul']]],
            ['Paket 3x Treatment', [
                ['Pink Lips Laser 3x', 1497, 499], ['IPL Glow 3x', 1197, 499], ['Skin Bright Facial 3x', 897, 567],
                ['Hair Removal Underarm 3x', 747, 299], ['Hair Removal Underarm + Glow 3x', 1347, 499], ['Hair Removal Brazilian V 3x', 1497, 699],
                ['Hair Removal Legs 3x', 2397, 949], ['Whitening Peel 3x', 897, 567], ['Diamond Peel 3x', 597, 567], ['Glow Peel 3x', 897, 537]]]
        ]],
        ['id' => 'slimming', 'tab' => 'Slimming', 'title' => 'Promo Slimming & Contouring', 'groups' => [
            ['Harga di bawah 200RB', [['Radiofrequency Face', 499, 199], ['Radiofrequency Body', 999, 199, '', 1]]],
            ['Harga di bawah 500RB', [
                ['Ultrasculpt*', 899, 349], ['CaloBurn*', 999, 299, '', 1], ['HIFU*', 999, 449, 'Pilih Double Chin, Neck, atau Eye'], ['HIFU Bra Fat*', 1199, 449]]],
            ['Paket 3x Treatment', [
                ['RF Body 3x', 3297, 499, '', 1], ['RF Face 3x', 1797, 499], ['HIFU Eyelift 3x', 2999, 999], ['HIFU Full Face 3x', 4497, 2299],
                ['HIFU Double Chin 3x', 3000, 1299], ['Liftera Eyelift 3x', 4499, 1499], ['Ultrasculpt 3x', 2990, 899]]],
            ['Harga di bawah 1JT', [
                ['HIFU Cheek*', 1199, 849], ['HIFU Full Face*', 1499, 899], ['Liftera Upper Face*', 1499, 549], ['Liftera Eyelift*', 1499, 549],
                ['FatBurn Laser (per area)*', 1600, 649], ['Meso V Line + RF Face', 1498, 849], ['Fat Block Slimming*', 1926, 859], ['Weight Control Lite*', 1926, 839],
                ['Meso Slim Body Premium + RF Body', 2398, 849], ['Meso Slim Body Premium + Ultrasculpt*', 2298, 849],
                ['Meso Metabolic Boost + RF Body', 2498, 849], ['Meso Metabolic Boost + Ultrasculpt*', 2398, 849], ['Meso Metabolic Boost + CaloBurn*', 2498, 849],
                ['Meso Cellulift + RF Body', 2498, 849], ['Meso BloatAway + Lymph Drain*', 2398, 699]]],
            ['Harga 1JT-an', [
                ['3-in-1 Weight Control*', 2899, 1149, 'Fat Block 14, Crave Block 14, Ultrasculpt'], ['Metabolic Burn', 3998, 1249, 'Calorie Burn 14, Meso Metabolic Boost, RF Body']]]
        ]],
        ['id' => 'acne-scar', 'tab' => 'Acne & Scar', 'title' => 'Promo Acne & Scar', 'groups' => [
            ['Harga di bawah 200RB', [['IPL Acne', 399, 199]]],
            ['Harga di bawah 500RB', [['Subsisi', 299, 249], ['2in1 Acne Combo', 698, 349, 'IPL Acne, Acne Peel', 1], ['Meso Acne', 499, 399], ['PIH Laser', 1199, 449, '', 1]]],
            ['Harga di bawah 1JT', [
                ['Laser CO2*', 1499, 569, '', 1], ['PRP Face', 1499, 699],
                ['Bye Acne', 1197, 659, '2x Biolight Acne, IPL Acne, Acne Peel, Skincare Product (7)'], ['Acne Laser Facial', 1499, 699]]],
            ['Harga 1JT ke atas', [
                ['Ultimate Scar Solution', 3496, 1099], ['Rejuran Scar', 5499, 2799], ['Restylane Scar', 7798, 3799],
                ['30 Days Acne Program', 3045, 1199, 'Acne Laser, 2x Biolight Acne, 2x Acne Injection, Skincare Product (7)'],
                ['60 Days Acne Program', 3983, 2099, 'Acne Laser, 3x Biolight Acne, 2x IPL Acne, 2x Acne Peel, 4x Acne Injection, Skincare Product (7)']]],
            ['Paket 3x Treatment', [
                ['IPL Acne 3x', 1272, 499], ['Acne Injection 3x', 387, 349], ['Biolight Acne 3x', 615, 550], ['Laser CO2 3x', 4497, 1497], ['Acne Laser Facial 3x', 4497, 2247]]]
        ]],
        ['id' => 'hair-removal', 'tab' => 'Hair Removal', 'title' => 'Promo Hair Removal', 'groups' => [
            ['Harga di bawah 250RB', [
                ['Hair Removal Underarm', 249, 199], ['Hair Removal Underarm + Glow', 449, 249, 'IPL Underarm, IPL Glow'],
                ['Hair Removal Brazilian V', 499, 249], ['Hair Removal Brazilian VI', 599, 249, '', 1]]],
            ['Harga di bawah 500RB', [
                ['Hair Removal Underarm 3x', 747, 299, '', 1], ['Hair Removal Legs', 799, 349, '', 1],
                ['Basic Combo Hair Removal', 748, 399, 'Underarm, Brazilian VI'], ['Underarm + Glow Buy 1 Get 1', 898, 499],
                ['Underarm + Glow Buy 2 Get 3', 1347, 499],
                ['Underarm Brightening', 698, 349, 'IPL Glow, Underarm Peeling'], ['Intimate Glow', 898, 399, 'Brazilian VI, Intimate Peeling'],
                ['Bright & Ready', 548, 399, 'Hair Removal Underarm, Skin Bright Facial']]],
            ['Harga di bawah 1JT', [
                ['Hair Removal Double Glow', 1297, 899, 'Hair Removal Underarm + Glow, IPL Intimate Glow'],
                ['Sleek & Toned Underarms', 748, 599, 'RF Lengan Atas, Hair Removal Underarm'], ['IPL Korean Legs', 1497, 599, 'IPL Glow, Hair Removal Large, Body Whitening Peel'],
                ['2in1 LHALA Underarm Glow', 2199, 599, 'IPL Glow Body, Korean LHALA Body'], ['3in1 LHALA Underarm Glow', 2199, 799, 'IPL Glow Body, Korean LHALA Body, Hair Removal Underarm']]],
            ['Harga di bawah 1,5JT', [
                ['Hair Removal Underarm 12x', 2988, 1199, 'Paket 1 tahun'], ['2in1 LHALA Intimate Glow', 2199, 1149, 'IPL Glow Body, Korean LHALA Body, Brazilian VI']]]
        ]],
        ['id' => 'hair-grow', 'tab' => 'Hair Grow', 'title' => 'Promo Hair Grow', 'groups' => [
            ['Harga di bawah 250RB', [
                ['Trial Package', 430, 249, 'Konsultasi gratis, Biolight Hair, Hair Serum'], ['Scalp Facial Lite*', 699, 249, 'Oxy Spray, High Frequency, Phototherapy, Laser Treatment', 1]]],
            ['Harga di bawah 500RB', [
                ['Brow Grow', 899, 499, 'Microneedle Brow Grow Serum'], ['Express Hair Therapy', 699, 299, 'Massage, Custom Hair Serum (dipakai saat treatment), High Frequency, Biolight Hair'],
                ['Onsen Spa Lite*', 1000, 325, '14 langkah rejuvenasi rambut dan kulit kepala', 1]]],
            ['Hair Grow Combo', [
                ['30 Days Baby Hair Grow', 1070, 659, 'Serum, Vitamin, Biolight Hair, Konsultasi Dokter'],
                ['Hair Grow Booster Combo', 1965, 849, 'Hair Grow Booster, Biolight Hair, gratis Custom Hair Serum', 1],
                ['PRP Hair Growth Combo', 2560, 1149, 'PRP Hair, Biolight Hair, gratis Custom Hair Serum, Hair Vitamin']]]
        ]],
        ['id' => 'anti-aging', 'tab' => 'Anti Aging', 'title' => 'Promo Anti Aging', 'groups' => [
            ['Anti Wrinkles + Glow', [
                ['Botox Standard 50u', 3500, 2139, 'Gratis Rejuve Laser, IPL Glow', 1], ['Botox Standard 100u', 7000, 3800, 'Gratis 3x Rejuve Laser, IPL Glow'],
                ['Botox Premium 50u', 6000, 4039, 'Gratis 2x Rejuve Laser, IPL Glow']]],
            ['Skin Booster + Glow 4 Jutaan', [
                ['Nucleofill + 2x Rejuve Laser', 10294, 4259, 'Gratis 2x IPL Glow, Rejuve Laser', 1], ['Exosome Face + 2x Rejuve Laser', 12193, 4499, 'Gratis 2x IPL Glow, Rejuve Laser']]],
            ['Melasma mulai 700 Ribuan', [
                ['Meso Pigment Face + Rejuve Laser', 2649, 749, 'Gratis IPL Glow, Rejuve Laser', 1], ['3x Meso Pigment Face + 3x Rejuve Laser', 5892, 2599, 'Gratis 2x IPL Glow, Rejuve Laser']]]
        ]]
    ];
}

// Promo 1.1 New Year Deals (sumber: 4 poster 1.1, periode 31 Des 2026 - 3 Jan 2027)
function sozo_p11_data() {
    return [
        ['id' => 'skin', 'tab' => 'Skin', 'title' => 'Promo 1.1 Skin Treatment', 'groups' => [
            ['New Year, New Launch', [
                ['3in1 LHALA Korean Glow', 2926, 879, 'Korean LHALA Peel, Glow Facial, Rejuve Laser', 1],
                ['Radiant Skin Glow', 0, 1549, 'Premium Glow Infusion, 2x Lightening Supplements isi 30'],
                ['Vitaran H Single', 2500, 1799],
                ['Radiance Bright Kit', 649, 445, 'Facial Wash, Serum, Night Cream, Moisturizer, Sunscreen']]],
            ['Glowing Sempurna Mulai 100RB-an', [
                ['Pink Lips Laser', 499, 199, '', 1], ['IPL Glow', 399, 199, '', 1], ['2in1 Brightening Combo', 698, 299, 'IPL Glow, Glow Peel'],
                ['SOZO Signature Facial', 699, 449], ['Sakura Pink Lips', 1099, 449],
                ['Korean LHALA Body', 1599, 599, 'Per area: Underarm, Inner Thigh, Neck, Knee, Elbow'],
                ['Diamond Laser Facial', 1499, 799], ['Body Rejuve Laser', 1998, 899], ['Premium Glow Infusion', 1199, 1049],
                ['3in1 Dermaglow', 2999, 1199, 'Dermapen, Salmon DNA Skinbooster, Pico Laser Rejuve'],
                ['Premium Lightening Supplements isi 30', 1490, 1349], ['Sylfirm*', 7999, 3749]]]
        ]],
        ['id' => 'slimming', 'tab' => 'Slimming', 'title' => 'Promo 1.1 Slimming & Contouring', 'groups' => [
            ['Harga di bawah 500RB', [
                ['Radiofrequency Body', 999, 299, '', 1], ['Ultrasculpt*', 899, 349], ['CaloBurn*', 999, 349]]],
            ['Harga di bawah 1JT', [
                ['Meso V Line + RF Face', 1498, 849, '', 1], ['Meso BloatAway + Lymph Drain*', 2398, 799],
                ['Weight Control Lite*', 1926, 839], ['Fat Block Slimming*', 1926, 859],
                ['Meso Slim Body Premium + RF Body', 2398, 899], ['Meso Metabolic Boost + Ultrasculpt', 2398, 899],
                ['HIFU Full Face*', 1499, 999, '', 1], ['HIFU Arm &amp; Bra Fat*', 2499, 999]]],
            ['Kontrol Lemak dengan Hemat', [
                ['3in1 Weight Control', 2899, 1149, 'Fat Block isi 14, Crave Block isi 14, Ultrasculpt'],
                ['Metabolic Burn', 3998, 1599, 'Calorie Burn isi 14, Meso Metabolic Boost, Radiofrequency'],
                ['Weight Control Max*', 4000, 1599, 'Fat Block isi 30, Crave Block isi 30']]],
            ['Kontur Wajah 1JT-an', [
                ['Liftera Double Chin + Neck*', 3099, 1149], ['Korean V-Lift* Liftera', 2498, 1549, 'Meso V Line, Liftera2 HIFU Double Chin*'],
                ['Liftera2 HIFU Mid Lower Face (Cheek)*', 3999, 1859], ['2in1 Meso V Line + HIFU Full Face*', 2498, 1899]]],
            ['Paket Langsing di Tahun Baru', [
                ['Korean V-Lift II* Liftera', 5658, 3199, 'Meso V Line, Liftera2 HIFU Double Chin*, Botox Standard 40 Units'],
                ['Bye Bye Fat Advanced', 7993, 3599, '3x Meso Slim Body Premium, 2x Radiofrequency Body, 2x Ultrasculpt'],
                ['Body Slimming Premium I', 6595, 3699, '4x Meso Slim Body Premium, 3x RF Body'],
                ['Korean V Shape I', 5392, 3799, '2x Meso V Line, 2x RF Face, Botox Standard 40 Units'],
                ['Ultimate Slimming', 14584, 5799, '2x Meso Metabolic Boost, 2x Meso Slim Body Premium, 8x RF Body/Ultrasculpt, 4x Consultation']]]
        ]],
        ['id' => 'acne-scar', 'tab' => 'Acne & Scar', 'title' => 'Promo 1.1 Acne & Scar', 'groups' => [
            ['Solusi Tepat Sembuhkan Jerawat', [
                ['2in1 Acne Combo', 698, 349, 'IPL Acne, Acne Peel', 1], ['Acne Clear Facial + IPL Acne', 698, 448],
                ['Acne Injection + Acne Clear Facial + Biolight Acne', 627, 547], ['Meso Acne + Biolight Acne', 698, 598],
                ['Korean Back I', 1047, 599, 'IPL Acne, Backne Peel, Acne Lotion'], ['Acne Laser Facial', 1499, 799],
                ['Acne Microbotox Standard', 1898, 799, '20 unit'], ['Acne Microbotox Hydration', 2896, 1299, '20 unit'],
                ['Meso Redness Relief Advanced Combo', 2394, 1549, '2x IPL Acne, 2x Meso Redness, 2x Meso Acne'],
                ['30 Days Acne Program Ultimate', 5942, 1799, 'Acne Laser, 2x Biolight Acne, IPL Acne, 2x Acne Injection, Microbotox, FREE 7 Skin Product', 1],
                ['60 Days Acne Program Ultimate', 7396, 2149, 'Acne Laser, 3x Biolight Acne, 2x Acne Peel, 2x IPL Acne, 4x Acne Injection, Microbotox, FREE 7 Skin Product']]],
            ['Pudarkan Bekas Jerawat Kehitaman', [
                ['PIH Laser', 1199, 799], ['Korean LHALA Peel + PIH Laser', 1988, 899], ['PIH Laser + Post Acne Spots Booster', 4396, 1698]]],
            ['Ratakan Bopeng dengan Cepat', [
                ['PRP Face', 1499, 899], ['Laser CO2 + Subcision*', 1798, 948, '', 1], ['Rejuran Scar', 5499, 2799],
                ['Premium Subcision', 5947, 3190, 'Rejuran Scar, Subsisi, Mini Facial'],
                ['Premium Scar Repair PRP I', 7695, 3999, 'PRP, Biolight Rejuve, Collagen Mask, Subsisi, Rejuran Scar'],
                ['PRP Scar Repair Advanced', 7390, 4249, '4x PRP, 2x Biolight Rejuve, 2x Collagen Mask, 2x Subsisi']]]
        ]],
        ['id' => 'hair-removal', 'tab' => 'Hair Removal', 'title' => 'Promo 1.1 Hair Removal', 'groups' => [
            ['Harga di bawah 500RB', [
                ['Basic Combo Hair Removal', 748, 399, 'IPL Hair Removal Underarm, IPL Hair Removal Brazilian VI', 1],
                ['Korean Back II', 698, 449, 'IPL Glow, Body Whitening Peel'], ['Bright &amp; Ready', 548, 490, 'IPL Hair Removal Underarm, Skin Bright Facial'],
                ['Hair Removal Underarm + Glow Buy 1 Get 1', 898, 499], ['Korean Arms', 1197, 499, 'IPL Glow, Hair Removal Medium, Body Whitening Peel']]],
            ['Harga di bawah 1JT', [
                ['2in1 LHALA Underarm Glow', 2199, 599, 'IPL Glow Body, Korean LHALA Body', 1],
                ['Sleek &amp; Toned Underarms', 748, 599, 'RF Lengan Atas, IPL Hair Removal Underarm'],
                ['Korean Legs', 1497, 599, 'IPL Glow, Hair Removal Large, Body Whitening Peel'],
                ['Hair Removal Underarm + Glow Buy 2 Get 3', 1347, 719],
                ['3in1 LHALA Underarm Glow', 2199, 859, 'IPL Glow Body, Korean LHALA Body, IPL Underarm Hair Removal'],
                ['Hair Removal Double Glow', 1297, 899, 'IPL Hair Removal Underarm + Glow, IPL Intimate Glow'],
                ['Hair Removal Hands Buy 2 Get 3', 1647, 899], ['Hair Removal Underarm 1 Year', 2988, 949, '', 1]]],
            ['Harga 1JT ke atas', [
                ['2in1 LHALA Intimate Glow', 2199, 1219, 'IPL Glow Body, Korean LHALA Body, IPL Brazilian VI Hair Removal'],
                ['Hair Removal Legs Buy 2 Get 3', 2547, 1439], ['Hair Removal Underarm + Glow 1 Year', 4788, 1849],
                ['Hair Removal Medium / Brazilian V 1 Year', 5988, 2499], ['Hair Removal Large 1 Year', 9588, 4299],
                ['Botox Underarm Standard', 7000, 2799, '100 unit']]]
        ]],
        ['id' => 'hair-grow', 'tab' => 'Hair Grow', 'title' => 'Promo 1.1 Hair Grow', 'groups' => [
            ['Harga di bawah 500RB', [
                ['Scalp Clear', 378, 299, 'Medicated Dandruff Control Serum, Medicated Dandruff Control Shampoo'],
                ['Scalp Facial*', 799, 299, 'Oxy Spray, Scalp Scrub, High Frequency, Phototherapy, Laser Treatment', 1],
                ['Onsen Spa Lite*', 1000, 325], ['Express Hair Therapy', 699, 349, 'Massage, Custom Hair Serum, High Frequency, Biolight Hair'],
                ['Brow Grow', 899, 449]]],
            ['Kuatkan Rambut dari Akarnya', [
                ['Beard Grow', 999, 549], ['Hair Grow Booster Combo', 1847, 949, 'Hair Grow Booster, Biolight Hair, Custom Hair Serum', 1],
                ['Hair Grow Booster Combo For Men', 2096, 1099, 'Hair Grow Booster, Biolight Hair, Hair Loss Blocker for Men 1 bulan, FREE Custom Hair Serum'],
                ['Salmon DNA', 2199, 1399], ['PRP Hair Growth Combo', 2446, 1449, 'PRP Hair, Biolight Hair, Custom Hair Serum, Hair Vitamin', 1]]],
            ['Program Rambut 3 Bulan', [
                ['Exosome Hair Grow Combo', 8295, 4099, 'Exosome Hair Grow, Biolight Hair, FREE Custom Hair Serum, Hair Vitamin 1 bulan'],
                ['90 Days Hair Growth Program', 7538, 4199, '4x Hair Grow Booster, 4x Biolight Hair, 3x Custom Hair Serum, Hair Vitamin 3 bulan'],
                ['90 Days Hair Restoration Program', 8736, 4499, '2x Hair Grow Booster, 2x PRP Hair Grow, 4x Biolight Hair, 3x FREE Custom Hair Serum, Hair Vitamin 3 bulan']]]
        ]],
        ['id' => 'anti-aging', 'tab' => 'Anti Aging', 'title' => 'Promo 1.1 Anti Aging', 'groups' => [
            ['Awali Tahun dengan Skinbooster Premium', [
                ['Luminous DNA Glow', 2698, 1299, 'DNA Glow Skinbooster, Rejuve Laser', 1],
                ['Korean Glass Skin', 3198, 1899, 'Glass Skinbooster, Rejuve Laser'],
                ['Signature Glass Skin', 4198, 2599, 'Sozo Pink Bomb, Rejuve Laser'],
                ['Rejuran Eye + Laser Picolux', 6198, 2999],
                ['Rejuran Healer Glow Boost', 8497, 4249, 'Rejuran Healer, 2x Rejuve Laser', 1],
                ['Jalupro + Rejuve Laser', 9599, 4598, 'Jalupro, Laser Picolux'],
                ['Xela Rederm + Rejuve Laser', 9599, 4598, 'Xela Rederm, Laser Picolux'],
                ['Rejuran HB Glow Boost', 10196, 4699, 'Rejuran HB, 2x Rejuve Laser'],
                ['Juvelook + Rejuve Laser', 12197, 5898, 'Juvelook, Laser Picolux']]],
            ['Miliki Wajah Kencang &amp; Segar', [
                ['Bi-Dens', 8000, 4499, '', 1], ['UltraCol 100', 7000, 4849], ['UltraCol 200', 9000, 5449]]]
        ]]
    ];
}

function sozo_yeg_num($n) {
    return number_format($n, 0, ',', '.');
}

function sozo_yeg_includes($item) {
    return empty($item[3]) ? '' : '<p class="yeg-inc">' . esc_html(html_entity_decode($item[3])) . '</p>';
}

function sozo_yeg_price($item) {
    $old = $item[1] ? '<del class="yeg-old">' . sozo_yeg_num($item[1]) . 'RB</del>' : '';
    return '<div class="yeg-price">' . $old . '<span class="yeg-now">' . sozo_yeg_num($item[2]) . '<small>RB</small></span></div>';
}

function sozo_yeg_claim($item) {
    $name = str_replace('*', '', html_entity_decode($item[0]));
    return '<a class="yeg-claim" href="' . esc_url(sozo_get_wa_link()) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr('Klaim promo ' . $name) . '">Klaim</a>';
}

function sozo_yeg_render_banner() {
    ob_start();
    foreach (sozo_promo_phases_upcoming() as $cfg):
        $variant = $cfg['variant'] ? ' yeg-banner--' . $cfg['variant'] : ''; ?>
    <div class="yeg szp-phase"<?php echo sozo_promo_phase_attrs($cfg); ?>>
        <section class="yeg-banner<?php echo esc_attr($variant); ?>">
            <?php if (!empty($cfg['model'])): ?>
            <div class="yeg-banner__model"><img src="<?php echo esc_url($cfg['model']); ?>" alt="" width="<?php echo (int) $cfg['model_w']; ?>" height="<?php echo (int) $cfg['model_h']; ?>" fetchpriority="high" decoding="async" data-no-lazy="1" onerror="this.parentNode.remove()"></div>
            <?php endif; ?>
            <div class="yeg-wrap yeg-banner__in">
                <nav class="yeg-crumb" aria-label="Breadcrumb"><a href="https://sozoskinclinic.com/">Beranda</a><span aria-hidden="true">/</span><strong aria-current="page">Promo</strong></nav>
                <img class="yeg-lockup" src="<?php echo esc_url($cfg['lockup']); ?>" alt="<?php echo esc_attr($cfg['lockup_alt']); ?>"<?php if ($cfg['lockup_w']) echo ' width="' . (int) $cfg['lockup_w'] . '" height="' . (int) $cfg['lockup_h'] . '"'; ?> decoding="async" data-no-lazy="1">
                <h1><?php echo esc_html($cfg['title']); ?></h1>
                <div class="yeg-banner__meta"><span class="yeg-date"><?php echo esc_html($cfg['date_label']); ?></span><span class="yeg-new"><?php echo wp_kses_post($cfg['highlight']); ?></span></div>
            </div>
        </section>
    </div>
    <?php endforeach;
    return ob_get_clean();
}

// Daftar harga promo periode (tab kategori): [sozo_promo_pricelist]
add_shortcode('sozo_promo_pricelist', function() {
    ob_start();
    foreach (sozo_promo_phases_upcoming() as $phase):
        if (empty($phase['data']) || !function_exists($phase['data'])) continue;
        $categories = call_user_func($phase['data']);
        $px = $phase['id'];
        $variant = $phase['variant'] ? ' yeg--' . $phase['variant'] : ''; ?>
    <div class="yeg yeg-pl szp-phase<?php echo esc_attr($variant); ?>" id="promo-customer-baru-<?php echo esc_attr($px); ?>"<?php echo sozo_promo_phase_attrs($phase); ?>>
        <div class="yeg-tabs">
            <div class="yeg-wrap yeg-tabs__in" role="tablist" aria-label="Kategori promo">
                <?php foreach ($categories as $n => $cat): ?>
                <button class="yeg-tab" type="button" role="tab" id="yeg-tab-<?php echo esc_attr($px . '-' . $cat['id']); ?>" aria-controls="promo-<?php echo esc_attr($px . '-' . $cat['id']); ?>" data-hash="promo-<?php echo esc_attr($cat['id']); ?>" aria-selected="<?php echo $n === 0 ? 'true' : 'false'; ?>"<?php echo $n === 0 ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($cat['tab']); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php foreach ($categories as $n => $cat): ?>
        <section class="yeg-list yeg-panel" id="promo-<?php echo esc_attr($px . '-' . $cat['id']); ?>" role="tabpanel" aria-labelledby="yeg-tab-<?php echo esc_attr($px . '-' . $cat['id']); ?>"<?php echo $n === 0 ? '' : ' hidden'; ?>>
            <div class="yeg-wrap">
                <div class="yeg-head">
                    <h2><?php echo esc_html($cat['title']); ?></h2>
                    <p><?php echo wp_kses_post($phase['note']); ?></p>
                </div>
                <ul class="yeg-top">
                    <?php foreach ($cat['groups'] as $group): foreach ($group[1] as $item): if (empty($item[4])) continue; ?>
                    <li>
                        <?php if ($item[1] > $item[2]): ?><span class="yeg-save">Hemat <?php echo sozo_yeg_num($item[1] - $item[2]); ?>RB</span><?php endif; ?>
                        <h3><?php echo esc_html(html_entity_decode($item[0])); ?></h3>
                        <?php echo sozo_yeg_includes($item); ?>
                        <div class="yeg-top__foot"><?php echo sozo_yeg_price($item) . sozo_yeg_claim($item); ?></div>
                    </li>
                    <?php endforeach; endforeach; ?>
                </ul>
                <div class="yeg-groups">
                    <?php foreach ($cat['groups'] as $group): $rest = count($group[1]) - 6; ?>
                    <div class="yeg-group">
                        <h3><?php echo esc_html(html_entity_decode($group[0])); ?></h3>
                        <?php foreach ($group[1] as $item): ?>
                        <div class="yeg-row"><div><p class="yeg-name"><?php echo esc_html(html_entity_decode($item[0])); ?></p><?php echo sozo_yeg_includes($item); ?></div><?php echo sozo_yeg_price($item) . sozo_yeg_claim($item); ?></div>
                        <?php endforeach; ?>
                        <?php if ($rest > 0): ?><button class="yeg-more" type="button">Lihat <?php echo $rest; ?> promo lainnya</button><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="yeg-foot"><?php echo esc_html($phase['foot']); ?></p>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
    <?php endforeach;
    return ob_get_clean();
});


// ============ 5. SHORTCODES MODULAR ============

// 5.1. Hero Shortcode
add_shortcode('sozo_promo_hero', function() {
    if (sozo_yeg_is_active()) return sozo_yeg_render_banner();
    $wa_link = sozo_get_wa_link();
    ob_start(); ?>
    <div class="sozo-promo-wrapper">
        <section class="hero">
            <div class="wrap hero-grid">
                <div>
                    <nav class="sozo-promo-breadcrumb" aria-label="Breadcrumb">
                        <ol>
                            <li><a href="https://sozoskinclinic.com/">Beranda</a></li>
                            <li><span aria-current="page">Promo</span></li>
                        </ol>
                    </nav>
                    <span class="hero-eyebrow">Promo Bulan Ini</span>
                    <h1>Bisa cantik<br>tanpa <em>bikin ragu.</em></h1>
                    <p>Diskon treatment wajah, tubuh, dan rambut — plus cicilan 0% dan cashback hingga Rp500.000 untuk booking bulan ini.</p>
                    <div class="hero-actions">
                        <a href="#all-promos" class="btn-primary">Lihat Promo</a>
                        <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer" class="btn-ghost">Konsultasi Gratis</a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-poster">
                        <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/diskon-potongan-100rb.webp" alt="Promo SOZO Skin Potongan 100rb" width="800" height="800" fetchpriority="high" decoding="async">
                    </div>
                    <div class="hero-tag">Promo Terbatas</div>
                </div>
            </div>
        </section>
    </div>
    <?php return ob_get_clean();
});

// 5.2. Special Shortcode
add_shortcode('sozo_promo_special', function() {
    $wa_link = sozo_get_wa_link();
    ob_start(); ?>
    <div class="sozo-promo-wrapper">
        <section class="section" id="promo-special">
            <div class="wrap">
                <div class="special">
                    <div class="special-inner">
                        <div class="special-content">
                            <span class="section-eyebrow">Promo Pembayaran</span>
                            <h2>Cicilan <em>0%</em>,<br>cashback sampai 500rb</h2>
                            <p>Bayar treatment favoritmu lebih ringan pakai paylater atau kartu kredit pilihan, tanpa bunga tambahan.</p>
                            <div class="pay-logos">
                                <span>Indodana</span><span>Kredivo</span><span>Atome</span><span>SPayLater</span><span>BRI</span><span>BCA</span><span>Mandiri</span>
                            </div>
                            <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer" class="special-cta"><span class="special-cta-desktop">Klaim Promo Pembayaran</span><span class="special-cta-mobile">Ambil Promo</span></a>
                        </div>
                        <div class="special-visual">
                            <img src="https://asset.sozoskinclinic.com/wp-content/uploads/2026/09/cicilan0.webp" alt="Cicilan 0% SOZO Skin" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php return ob_get_clean();
});

// 5.3. List All Promos Shortcode
add_shortcode('sozo_promo_list', function() {
    $categories = array(
        'general-promo'    => array('title' => 'General Promo', 'id' => 'general-promo'),
        'single-treatment' => array('title' => 'Promo Single Treatment', 'id' => 'single-treatment'),
        'skin-treatment'   => array('title' => 'Skin Treatment', 'id' => 'skin-treatment'),
        'acne-scar-free'   => array('title' => 'Acne & Scar Free', 'id' => 'acne-scar-free'),
        'hair-treatment'   => array('title' => 'Hair Treatment', 'id' => 'hair-treatment'),
        'body-slimming'    => array('title' => 'Body Slimming', 'id' => 'body-slimming'),
    );
    $yeg = sozo_yeg_is_active();
    ob_start(); ?>
    <div class="sozo-promo-wrapper">
        <section class="section" id="all-promos">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow"><?php echo $yeg ? 'Promo Januari 2027' : 'Semua Promo'; ?></span>
                        <h2><?php echo $yeg ? 'Promo Member &amp; Non Member' : 'Pilih Sesuai Kebutuhanmu'; ?></h2>
                    </div>
                    <p><?php echo $yeg ? 'Promo umum dan paket perawatan bulan ini, lengkap dengan harga member dan non member.' : 'Dapatkan penawaran harga terbaik untuk perawatan impianmu bulan ini.'; ?></p>
                </div>
                <nav class="cat-nav">
                    <?php foreach ($categories as $slug => $cat): ?>
                        <a href="#<?php echo esc_attr($cat['id']); ?>"><?php echo esc_html($cat['title']); ?></a>
                    <?php endforeach; ?>
                </nav>
                <?php foreach ($categories as $slug => $cat): ?>
                    <div class="cat-block" id="<?php echo esc_attr($cat['id']); ?>">
                        <div class="cat-block-head">
                            <h3><?php echo esc_html($cat['title']); ?></h3>
                        </div>
                        <?php echo sozo_render_category_gallery_slider($slug); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <?php return ob_get_clean();
});

// 5.4. Claim Steps Shortcode
add_shortcode('sozo_promo_claim', function() {
    ob_start(); ?>
    <div class="sozo-promo-wrapper">
        <section class="section" id="claim">
            <div class="wrap">
                <div class="claim">
                    <div class="claim-inner">
                        <div class="section-head">
                            <div>
                                <span class="section-eyebrow">Gampang Kok</span>
                                <h2>Cara Klaim Promo</h2>
                            </div>
                            <p>Dari pilih promo sampai treatment, cuma 4 langkah.</p>
                        </div>
                        <div class="claim-grid">
                            <div class="claim-step">
                                <div class="claim-num">01</div>
                                <h3>Pilih Promo</h3>
                                <p>Pilih promo yang sesuai dengan kebutuhanmu.</p>
                            </div>
                            <div class="claim-step">
                                <div class="claim-num">02</div>
                                <h3>Booking via WA</h3>
                                <p>Tekan tombol Klaim Promo pada kartu untuk langsung menghubungi tim kami via WhatsApp.</p>
                            </div>
                            <div class="claim-step">
                                <div class="claim-num">03</div>
                                <h3>Datang ke Klinik</h3>
                                <p>Tunjukkan konfirmasi booking ke resepsionis di outlet SOZO Skin pilihanmu.</p>
                            </div>
                            <div class="claim-step">
                                <div class="claim-num">04</div>
                                <h3>Nikmati Treatment</h3>
                                <p>Harga promo berlaku di kasir sesuai konfirmasi booking.</p>
                            </div>
                        </div>
                        <div class="claim-note">
                            <p>* <strong>Syarat & Ketentuan:</strong> Berlaku untuk booking periode bulan ini. Harga belum termasuk service charge 5% (maks. Rp150.000). Masa berlaku paket perawatan: 6 bulan dari tanggal pembelian. Promo tersedia hanya di outlet tertentu.</p>
                            <?php foreach (sozo_promo_phases_upcoming() as $phase): if (empty($phase['claim_note'])) continue; ?>
                            <p class="szp-phase" style="margin-top: 10px !important;"<?php echo sozo_promo_phase_attrs($phase); ?>>* <?php echo wp_kses_post($phase['claim_note']); ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php return ob_get_clean();
});

// 5.5. CTA Shortcode
add_shortcode('sozo_promo_cta', function() {
    $wa_link = sozo_get_wa_link();
    ob_start(); ?>
    <div class="sozo-promo-wrapper">
        <section class="final-cta">
            <div class="wrap">
                <h2>Masih bingung pilih promo yang mana?</h2>
                <p>Konsultasi gratis dengan tim kami, kami bantu rekomendasikan treatment yang paling pas.</p>
                <a href="<?php echo esc_url($wa_link); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary">Chat via WhatsApp</a>
            </div>
        </section>
    </div>
    <?php return ob_get_clean();
});

// 5.6. Master Shortcode
add_shortcode('sozo_promo_landing', function() {
    $yeg = sozo_yeg_is_active();
    $sections = $yeg
        ? array('hero', 'pricelist', 'list', 'special', 'claim', 'cta')
        : array('hero', 'special', 'list', 'claim', 'cta');
    ob_start();
    ?>
    <div class="sozo-promo-master-container">
        <?php foreach ($sections as $section) echo do_shortcode('[sozo_promo_' . $section . ']'); ?>

    </div>
    <?php
    return ob_get_clean();
});

// 5.7. Shortcode Per Kategori Spesifik
add_shortcode('sozo_promo_kategori', function($atts) {
    $atts = shortcode_atts(array(
        'slug'        => '', 
        'title'       => '',
        'wa_link'     => '',
        'subtitle'    => 'Wujudkan Kulit Impian dengan Cicilan 0%! Klaim Promonya Sekarang, Syarat & Ketentuan Berlaku.',
        'promo_url'   => 'https://sozoskinclinic.com/promo/',
        'link_text'   => 'Lihat Promo Lengkapnya',
        'show_header' => 'true'
    ), $atts);

    if (empty($atts['slug'])) {
        return '<p style="color:red;">Error: Masukkan slug kategori. Contoh: [sozo_promo_kategori slug="skin-treatment"]</p>';
    }

    $title = $atts['title'];
    if (empty($title)) {
        $term = get_term_by('slug', $atts['slug'], 'promo_category');
        $title = $term ? $term->name : 'Promo';
    }

    $final_wa_link = !empty($atts['wa_link']) ? $atts['wa_link'] : sozo_get_wa_link();
    $show_header = filter_var($atts['show_header'], FILTER_VALIDATE_BOOLEAN);

    ob_start();
    ?>
    <div class="sozo-promo-wrapper sozo-promo-kategori-wrapper">
        <div class="cat-block" id="<?php echo esc_attr($atts['slug']); ?>" data-custom-wa="<?php echo esc_url($final_wa_link); ?>">
            <?php if ($show_header): ?>
            <div class="sz-promo-header">
                <div class="sz-promo-text">
                    <h2 class="sz-promo-title"><?php echo esc_html($title); ?></h2>
                    <p class="sz-promo-subtitle"><?php echo esc_html($atts['subtitle']); ?></p>
                </div>
                <a href="<?php echo esc_url($atts['promo_url']); ?>" target="_blank" rel="noopener" class="sz-promo-link-desktop">
                    <?php echo esc_html($atts['link_text']); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
            </div>
            <?php else: ?>
            <div class="cat-block-head">
                <h3><?php echo esc_html($title); ?></h3>
            </div>
            <?php endif; ?>

            <?php echo sozo_render_category_gallery_slider($atts['slug'], $final_wa_link); ?>

            <?php if ($show_header): ?>
            <div class="sz-promo-footer mobile-only">
                <a href="<?php echo esc_url($atts['promo_url']); ?>" target="_blank" rel="noopener" class="sz-promo-btn-mobile">
                    <?php echo esc_html($atts['link_text']); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
});


// ============ 6. INJECT STRICT CSS & FONT ============
add_action('wp_head', function() {
    if (!is_page('promo')) return;
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebPage",
          "@id": "https://sozoskinclinic.com/promo/#webpage",
          "url": "https://sozoskinclinic.com/promo/",
          "name": "Promo Sozo Skin Clinic",
          "description": "Lihat promo perawatan kulit, tubuh, dan rambut terbaru dari Sozo Skin Clinic.",
          "inLanguage": "id",
          "isPartOf": { "@id": "https://sozoskinclinic.com/#website" },
          "about": { "@id": "https://sozoskinclinic.com/#organization" },
          "breadcrumb": { "@id": "https://sozoskinclinic.com/promo/#breadcrumb" }
        },
        {
          "@type": "BreadcrumbList",
          "@id": "https://sozoskinclinic.com/promo/#breadcrumb",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Beranda",
              "item": "https://sozoskinclinic.com/"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "Promo"
            }
          ]
        }
      ]
    }
    </script>
    <?php
}, 20);

add_action('wp_head', function() {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style id="sozo-promo-inline-css">
        /* ============================================================
           Sozo Design System V1.2 (design-system/), Elementor Safe.
           Token di-scope ke wrapper promo + lightbox, tidak di :root,
           supaya tidak bentrok dengan halaman lain.
           ============================================================ */
        .sozo-promo-wrapper,
        .sz-promo-lightbox {
            --color-brand-primary: #1A2080;
            --color-brand-secondary: #D9C7B1;
            --color-brand-almond: #E9DFD5;
            --color-white: #FFFFFF;
            --color-text-primary: #171715;
            --color-text-secondary: #41413E;
            --color-text-muted: #777771;
            --color-text-on-primary: #FFFFFF;
            --color-border: #DFDBD4;
            --color-border-strong: #C8C3BA;
            --color-primary-hover: #151A6D;
            --color-secondary-hover: #CBB79F;
            --color-primary-subtle: rgba(26, 32, 128, 0.05);
            --overlay-modal: rgba(23, 23, 21, 0.88);

            --font-family-primary: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --text-h1: clamp(38px, 33.856px + 1.105vw, 48px);
            --text-h2: clamp(32px, 28.685px + 0.884vw, 40px);
            --text-h3: clamp(28px, 26.343px + 0.442vw, 32px);
            --text-h5: 20px;
            --text-body-lg: 18px;
            --text-body: 16px;
            --text-body-sm: 14px;
            --text-caption: 12px;
            --text-label: 12px;
            --leading-h1: 1.15;
            --leading-h2: 1.20;
            --leading-h3: 1.25;
            --leading-h5: 1.35;
            --leading-body: 1.60;
            --leading-body-sm: 1.55;
            --leading-caption: 1.40;
            --tracking-eyebrow: 0.12em;
            --tracking-label: 0.25em;

            --space-1: 4px;
            --space-2: 8px;
            --space-3: 12px;
            --space-4: 16px;
            --space-5: 24px;
            --space-6: 32px;
            --space-7: 40px;
            --space-8: 48px;
            --space-9: 64px;

            --container-pad: 32px;
            --grid-gap: 24px;

            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 999px;
            --shadow-sm: 0 2px 8px rgba(23, 23, 21, 0.04);
            --shadow-md: 0 8px 24px rgba(23, 23, 21, 0.07);
            --shadow-lg: 0 16px 40px rgba(23, 23, 21, 0.10);
            --focus-ring: 2px solid var(--color-brand-primary);
            --focus-ring-inverse: 2px solid var(--color-white);
            --focus-offset: 3px;

            --duration-fast: 180ms;
            --duration-card: 220ms;
            --duration-media: 400ms;
            --ease-standard: ease;
        }
        @media (max-width: 1024px) {
            .sozo-promo-wrapper { --grid-gap: 20px; }
        }
        @media (max-width: 768px) {
            .sozo-promo-wrapper { --container-pad: 20px; --grid-gap: 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .sozo-promo-wrapper,
            .sz-promo-lightbox { --duration-fast: 0ms; --duration-card: 0ms; --duration-media: 0ms; }
        }

        .sozo-promo-wrapper {
            background: var(--color-white) !important;
            color: var(--color-text-secondary) !important;
            font-family: var(--font-family-primary) !important;
            line-height: var(--leading-body) !important;
        }
        .sozo-promo-wrapper *,
        .sozo-promo-wrapper *::before,
        .sozo-promo-wrapper *::after { box-sizing: border-box !important; }
        .sozo-promo-wrapper h1,
        .sozo-promo-wrapper h2,
        .sozo-promo-wrapper h3 {
            font-family: var(--font-family-primary) !important;
            color: var(--color-brand-primary) !important;
        }
        .sozo-promo-wrapper .wrap { max-width: 1160px !important; margin: 0 auto !important; padding: 0 var(--container-pad) !important; }

        /* ---------- Breadcrumb (components/breadcrumb.md) ---------- */
        .sozo-promo-breadcrumb { display: flex !important; justify-content: flex-start !important; margin: 0 0 var(--space-5) !important; }
        .sozo-promo-breadcrumb ol {
            display: flex !important; align-items: center !important; flex-wrap: wrap !important;
            gap: var(--space-2) !important; list-style: none !important; margin: 0 !important; padding: 0 !important;
            font-size: 13px !important; line-height: var(--leading-caption) !important;
        }
        .sozo-promo-breadcrumb li { display: inline-flex !important; align-items: center !important; gap: var(--space-2) !important; margin: 0 !important; }
        .sozo-promo-breadcrumb li + li::before { content: "/" !important; color: var(--color-border-strong) !important; }
        .sozo-promo-breadcrumb a { color: var(--color-text-muted) !important; font-weight: 500 !important; text-decoration: none !important; transition: color var(--duration-fast) var(--ease-standard) !important; }
        .sozo-promo-breadcrumb a:hover { color: var(--color-brand-primary) !important; }
        .sozo-promo-breadcrumb a:focus-visible { outline: var(--focus-ring) !important; outline-offset: 2px !important; }
        .sozo-promo-breadcrumb [aria-current="page"] { color: var(--color-brand-primary) !important; font-weight: 600 !important; }

        /* ---------- Badge label section (components/badge.md, badge--label) ---------- */
        .sozo-promo-wrapper .hero-eyebrow,
        .sozo-promo-wrapper .section-head .section-eyebrow {
            display: inline-flex !important;
            align-items: center !important;
            min-height: 30px !important;
            margin: 0 0 var(--space-5) !important;
            padding: 0 18px !important;
            border-radius: var(--radius-full) !important;
            background-color: var(--color-brand-almond) !important;
            color: var(--color-brand-primary) !important;
            font-size: var(--text-label) !important;
            font-weight: 600 !important;
            line-height: var(--leading-caption) !important;
            letter-spacing: var(--tracking-label) !important;
            text-transform: uppercase !important;
        }
        .sozo-promo-wrapper .section-head .section-eyebrow { margin-bottom: var(--space-3) !important; }

        /* Eyebrow teks di atas surface biru (Almond-on-Blue tidak dipakai) */
        .sozo-promo-wrapper .section-eyebrow {
            display: block !important;
            margin: 0 0 var(--space-3) !important;
            font-size: var(--text-label) !important;
            font-weight: 600 !important;
            line-height: var(--leading-caption) !important;
            letter-spacing: var(--tracking-eyebrow) !important;
            text-transform: uppercase !important;
            color: var(--color-brand-primary) !important;
        }

        /* ---------- Button (components/button.md) ---------- */
        .sozo-promo-wrapper .btn-primary,
        .sozo-promo-wrapper .btn-ghost,
        .sozo-promo-wrapper .special-cta,
        .sozo-promo-wrapper .sz-promo-btn-mobile {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: var(--space-2) !important;
            min-height: 56px !important;
            padding: 0 28px !important;
            border: 1px solid transparent !important;
            border-radius: var(--radius-full) !important;
            font-family: var(--font-family-primary) !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            line-height: 1 !important;
            white-space: nowrap !important;
            text-decoration: none !important;
            box-shadow: none !important;
            cursor: pointer !important;
            transition:
                background-color var(--duration-fast) var(--ease-standard),
                color var(--duration-fast) var(--ease-standard),
                border-color var(--duration-fast) var(--ease-standard),
                transform var(--duration-fast) var(--ease-standard) !important;
        }
        .sozo-promo-wrapper .btn-primary,
        .sozo-promo-wrapper .sz-promo-btn-mobile {
            background: var(--color-brand-primary) !important;
            color: var(--color-text-on-primary) !important;
        }
        .sozo-promo-wrapper .btn-primary:hover,
        .sozo-promo-wrapper .sz-promo-btn-mobile:hover {
            background: var(--color-primary-hover) !important;
            color: var(--color-text-on-primary) !important;
            transform: translateY(-1px) !important;
        }
        .sozo-promo-wrapper .btn-ghost {
            background: transparent !important;
            color: var(--color-brand-primary) !important;
            border-color: var(--color-brand-primary) !important;
        }
        .sozo-promo-wrapper .btn-ghost:hover {
            background: var(--color-primary-subtle) !important;
            color: var(--color-brand-primary) !important;
            transform: translateY(-1px) !important;
        }
        /* Di atas surface biru: Secondary (Dun), bukan tombol putih */
        .sozo-promo-wrapper .special-cta {
            min-height: 48px !important;
            padding: 0 var(--space-5) !important;
            font-size: 14px !important;
            background: var(--color-brand-secondary) !important;
            color: var(--color-brand-primary) !important;
        }
        .sozo-promo-wrapper .special-cta:hover {
            background: var(--color-secondary-hover) !important;
            color: var(--color-brand-primary) !important;
            transform: translateY(-1px) !important;
        }
        .sozo-promo-wrapper .btn-primary:active,
        .sozo-promo-wrapper .btn-ghost:active,
        .sozo-promo-wrapper .special-cta:active,
        .sozo-promo-wrapper .sz-promo-btn-mobile:active { transform: translateY(0) !important; }
        .sozo-promo-wrapper .btn-primary:focus-visible,
        .sozo-promo-wrapper .btn-ghost:focus-visible,
        .sozo-promo-wrapper .sz-promo-btn-mobile:focus-visible { outline: var(--focus-ring) !important; outline-offset: var(--focus-offset) !important; }
        .sozo-promo-wrapper .special-cta:focus-visible { outline: var(--focus-ring-inverse) !important; outline-offset: var(--focus-offset) !important; }

        /* ---------- Hero ---------- */
        .sozo-promo-wrapper .hero { padding: 60px 0 70px !important; }
        .sozo-promo-wrapper .hero-grid { display: grid !important; grid-template-columns: 1fr 0.86fr !important; gap: var(--space-8) !important; align-items: center !important; }
        .sozo-promo-wrapper .hero h1 {
            font-size: var(--text-h1) !important;
            line-height: var(--leading-h1) !important;
            font-weight: 700 !important;
            margin: 0 0 var(--space-4) !important;
        }
        .sozo-promo-wrapper .hero h1 em {
            font-style: normal !important;
            font-weight: 800 !important;
            color: var(--color-brand-primary) !important;
            text-decoration: underline !important;
            text-decoration-color: var(--color-brand-secondary) !important;
            text-decoration-thickness: 4px !important;
            text-underline-offset: 6px !important;
        }
        .sozo-promo-wrapper .hero p {
            max-width: 430px !important;
            margin: 0 0 var(--space-6) !important;
            font-size: var(--text-body) !important;
            line-height: var(--leading-body) !important;
            color: var(--color-text-secondary) !important;
        }
        .sozo-promo-wrapper .hero-actions { display: flex !important; gap: var(--space-3) !important; align-items: center !important; }
        .sozo-promo-wrapper .hero-visual { position: relative !important; }
        .sozo-promo-wrapper .hero-poster { width: 100% !important; aspect-ratio: 1 / 1 !important; border-radius: var(--radius-xl) !important; overflow: hidden !important; background: var(--color-brand-almond) !important; box-shadow: var(--shadow-lg) !important; }
        .sozo-promo-wrapper .hero-poster img { display: block !important; width: 100% !important; height: 100% !important; object-fit: cover !important; }
        .sozo-promo-wrapper .hero-tag {
            position: absolute !important; top: 18px !important; left: 18px !important;
            display: inline-flex !important; align-items: center !important; min-height: 30px !important; padding: 0 var(--space-4) !important;
            border-radius: var(--radius-full) !important;
            background: var(--color-white) !important; color: var(--color-brand-primary) !important;
            font-size: var(--text-label) !important; font-weight: 600 !important; line-height: var(--leading-caption) !important;
            box-shadow: var(--shadow-md) !important;
        }

        /* ---------- Section umum ---------- */
        .sozo-promo-wrapper .section { padding: 60px 0 !important; }
        .sozo-promo-wrapper .section-head {
            display: flex !important; justify-content: space-between !important; align-items: flex-end !important;
            flex-wrap: wrap !important; gap: var(--space-5) !important; margin-bottom: var(--space-6) !important;
        }
        .sozo-promo-wrapper .section-head h2 {
            margin: 0 !important;
            font-size: var(--text-h3) !important;
            font-weight: 700 !important;
            line-height: var(--leading-h3) !important;
        }
        .sozo-promo-wrapper .section-head p {
            max-width: 320px !important;
            margin: 0 !important;
            font-size: var(--text-body-sm) !important;
            line-height: var(--leading-body-sm) !important;
            color: var(--color-text-secondary) !important;
        }

        /* ---------- Promo pembayaran (surface biru) ---------- */
        .sozo-promo-wrapper .special { background: var(--color-brand-primary) !important; border-radius: var(--radius-xl) !important; overflow: hidden !important; color: var(--color-text-on-primary) !important; box-shadow: none !important; }
        .sozo-promo-wrapper .special-inner { display: grid !important; grid-template-columns: 1.1fr 0.9fr !important; align-items: center !important; }
        .sozo-promo-wrapper .special-content { padding: 52px var(--space-8) !important; }
        .sozo-promo-wrapper .special-content .section-eyebrow { color: var(--color-text-on-primary) !important; }
        .sozo-promo-wrapper .special-content h2 {
            margin: 0 0 var(--space-4) !important;
            font-size: var(--text-h3) !important;
            font-weight: 700 !important;
            line-height: var(--leading-h3) !important;
            color: var(--color-text-on-primary) !important;
        }
        .sozo-promo-wrapper .special-content h2 em {
            font-style: normal !important;
            font-weight: 800 !important;
            color: var(--color-text-on-primary) !important;
            text-decoration: underline !important;
            text-decoration-color: var(--color-brand-secondary) !important;
            text-decoration-thickness: 3px !important;
            text-underline-offset: 5px !important;
        }
        .sozo-promo-wrapper .special-content p {
            max-width: 380px !important;
            margin: 0 0 var(--space-5) !important;
            font-size: var(--text-body-sm) !important;
            line-height: var(--leading-body) !important;
            color: var(--color-text-on-primary) !important;
        }
        .sozo-promo-wrapper .pay-logos { display: flex !important; flex-wrap: wrap !important; gap: var(--space-2) !important; margin-bottom: var(--space-5) !important; }
        .sozo-promo-wrapper .pay-logos span {
            display: inline-flex !important; align-items: center !important; min-height: 30px !important;
            padding: 0 var(--space-3) !important;
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            border-radius: var(--radius-sm) !important;
            background: rgba(255, 255, 255, 0.12) !important;
            color: var(--color-text-on-primary) !important;
            font-size: var(--text-label) !important; font-weight: 600 !important;
        }
        .sozo-promo-wrapper .special-cta-mobile { display: none !important; }
        .sozo-promo-wrapper .special-visual { height: 100% !important; min-height: 380px !important; }
        .sozo-promo-wrapper .special-visual img { display: block !important; width: 100% !important; height: 100% !important; object-fit: cover !important; }

        /* ---------- Navigasi kategori: chip (sama dengan /treatment/) ---------- */
        .sozo-promo-wrapper .cat-nav {
            display: flex !important; flex-wrap: nowrap !important; gap: var(--space-2) !important;
            overflow-x: auto !important; margin-bottom: var(--space-7) !important; padding: 2px 2px var(--space-2) !important;
            scrollbar-width: none !important; scroll-snap-type: x mandatory !important; -webkit-overflow-scrolling: touch !important;
        }
        .sozo-promo-wrapper .cat-nav::-webkit-scrollbar { display: none !important; }
        .sozo-promo-wrapper .cat-nav a {
            display: inline-flex !important; align-items: center !important; flex: 0 0 auto !important;
            min-height: 40px !important; padding: 0 var(--space-4) !important;
            border: 1px solid var(--color-border) !important; border-radius: var(--radius-full) !important;
            background: var(--color-white) !important; color: var(--color-text-secondary) !important;
            font-size: var(--text-body-sm) !important; font-weight: 500 !important; line-height: 1.2 !important;
            white-space: nowrap !important; text-decoration: none !important; box-shadow: none !important;
            scroll-snap-align: start !important;
            transition:
                border-color var(--duration-fast) var(--ease-standard),
                color var(--duration-fast) var(--ease-standard) !important;
        }
        .sozo-promo-wrapper .cat-nav a:hover { border-color: var(--color-brand-primary) !important; color: var(--color-brand-primary) !important; }
        .sozo-promo-wrapper .cat-nav a:focus-visible { outline: var(--focus-ring) !important; outline-offset: 2px !important; }

        .sozo-promo-wrapper .cat-block { margin-bottom: 44px !important; scroll-margin-top: 90px !important; }
        .sozo-promo-wrapper .cat-block:last-of-type { margin-bottom: var(--space-3) !important; }
        .sozo-promo-wrapper #all-promos { padding-bottom: var(--space-3) !important; }
        .sozo-promo-wrapper #claim { padding-top: 28px !important; }
        .sozo-promo-wrapper .cat-block-head {
            display: flex !important; align-items: baseline !important; gap: var(--space-3) !important;
            margin-bottom: var(--space-5) !important; padding-bottom: var(--space-4) !important;
            border-bottom: 1px solid var(--color-border) !important;
        }
        .sozo-promo-wrapper .cat-block-head h3 { margin: 0 !important; font-size: var(--text-h5) !important; font-weight: 600 !important; line-height: var(--leading-h5) !important; }
        .sozo-promo-wrapper .sz-promo-empty { margin: 0 !important; font-size: var(--text-body-sm) !important; color: var(--color-text-secondary) !important; }

        /* ---------- Slider + kartu promo (components/promo-card.md, EX-02 untuk banner 16:9) ----------
           4 Des 2026: desain promo bulanan berubah dari 1:1 ke landscape.
           Ukuran asli file desain 2560x1529 (rasio 5:3, bukan 16:9 persis), jadi kartu kategori pakai 5:3
           supaya gambar penuh tanpa strip putih dan tanpa terpotong. Banner General Promo tetap 16:9.
           3 kartu per baris di desktop. */
        .sz-promo-slider-container { position: relative !important; }
        .sz-promo-grid {
            display: flex !important; flex-wrap: nowrap !important; gap: 20px !important;
            overflow-x: auto !important; scroll-snap-type: x mandatory !important; scroll-behavior: smooth !important;
            padding: 10px 0 20px !important; scrollbar-width: none !important; -webkit-overflow-scrolling: touch !important;
        }
        .sz-promo-grid::-webkit-scrollbar { display: none !important; }

        .sz-promo-card {
            flex: 0 0 calc(33.333% - 14px) !important; scroll-snap-align: start !important;
            display: flex !important; flex-direction: column !important; overflow: hidden !important;
            border: 1px solid var(--color-border) !important; border-radius: var(--radius-lg) !important;
            background: var(--color-white) !important; box-shadow: none !important;
            transition:
                transform var(--duration-card) var(--ease-standard),
                box-shadow var(--duration-card) var(--ease-standard),
                border-color var(--duration-card) var(--ease-standard) !important;
        }
        .sz-promo-card:hover { transform: translateY(-2px) !important; box-shadow: var(--shadow-md) !important; border-color: var(--color-border-strong) !important; }
        .sz-promo-image-trigger {
            display: block !important; width: 100% !important; aspect-ratio: 5 / 3 !important; overflow: hidden !important;
            margin: 0 !important; padding: 0 !important; border: 0 !important; border-radius: 0 !important;
            background: var(--color-brand-almond) !important; cursor: zoom-in !important;
            appearance: none !important; -webkit-appearance: none !important;
        }
        .sz-promo-image-trigger img { display: block !important; width: 100% !important; height: 100% !important; object-fit: cover !important; transition: transform var(--duration-media) var(--ease-standard) !important; }
        .sz-promo-image-trigger:hover img { transform: scale(1.03) !important; }
        .sz-promo-image-trigger:focus-visible { outline: var(--focus-ring) !important; outline-offset: -3px !important; }
        .sz-promo-card.sz-card-banner { flex-basis: calc(33.333% - 11px) !important; }
        .sz-promo-card.sz-card-banner .sz-promo-image-trigger { aspect-ratio: 16 / 9 !important; }

        /* Tombol kartu: Button Primary sm */
        .sz-promo-claim-btn {
            display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: var(--space-2) !important;
            min-height: 40px !important; margin: var(--space-4) 20px 20px !important; padding: 0 18px !important;
            border: 1px solid var(--color-brand-primary) !important; border-radius: var(--radius-full) !important;
            background: var(--color-brand-primary) !important; color: var(--color-text-on-primary) !important;
            font-family: var(--font-family-primary) !important; font-size: 13px !important; font-weight: 600 !important; line-height: 1 !important;
            text-decoration: none !important;
            transition:
                background-color var(--duration-fast) var(--ease-standard),
                transform var(--duration-fast) var(--ease-standard) !important;
        }
        .sz-promo-claim-btn:hover { background: var(--color-primary-hover) !important; color: var(--color-text-on-primary) !important; text-decoration: none !important; transform: translateY(-1px) !important; }
        .sz-promo-claim-btn:focus-visible { outline: var(--focus-ring) !important; outline-offset: var(--focus-offset) !important; }
        .sz-promo-claim-btn svg { width: 16px !important; height: 16px !important; fill: none !important; stroke: currentColor !important; stroke-width: 1.8 !important; stroke-linecap: round !important; stroke-linejoin: round !important; }

        /* Tombol navigasi slider */
        button.sz-promo-nav-btn {
            position: absolute !important; top: 50% !important; transform: translateY(-50%) !important; z-index: 10 !important;
            display: flex !important; align-items: center !important; justify-content: center !important;
            width: 46px !important; height: 46px !important; margin: 0 !important; padding: 0 !important;
            border: 1px solid var(--color-border) !important; border-radius: var(--radius-full) !important;
            background: var(--color-white) !important; color: var(--color-brand-primary) !important;
            box-shadow: var(--shadow-md) !important; cursor: pointer !important;
            appearance: none !important; -webkit-appearance: none !important;
            transition:
                background-color var(--duration-fast) var(--ease-standard),
                border-color var(--duration-fast) var(--ease-standard) !important;
        }
        button.sz-promo-nav-btn:hover { background: var(--color-white) !important; color: var(--color-brand-primary) !important; border-color: var(--color-brand-primary) !important; }
        button.sz-promo-nav-btn:focus-visible { outline: var(--focus-ring) !important; outline-offset: var(--focus-offset) !important; }
        button.sz-promo-nav-btn svg { display: block !important; width: 24px !important; height: 24px !important; margin: 0 !important; stroke: currentColor !important; stroke-width: 2 !important; fill: none !important; }
        button.sz-promo-nav-btn.prev { left: -20px !important; }
        button.sz-promo-nav-btn.next { right: -20px !important; }

        .sz-promo-slider-container.sz-slider-general .sz-promo-grid { gap: var(--space-4) !important; }
        .sz-promo-slider-container.sz-slider-general button.sz-promo-nav-btn { display: none !important; }

        /* ---------- Lightbox (z-index di atas header Elementor, EX-03) ---------- */
        .sz-promo-lightbox {
            position: fixed !important; inset: 0 !important; z-index: 999999 !important;
            display: none !important; align-items: center !important; justify-content: center !important;
            padding: var(--space-5) !important; background: var(--overlay-modal) !important;
        }
        .sz-promo-lightbox.is-open { display: flex !important; }
        .sz-promo-lightbox-dialog { position: relative !important; display: flex !important; align-items: center !important; justify-content: center !important; max-width: 100% !important; max-height: 100% !important; }
        #szPromoLightbox .sz-promo-lightbox-dialog img {
            display: block !important; width: auto !important; height: auto !important;
            max-width: min(78vw, 1050px) !important; max-height: 78vh !important; object-fit: contain !important;
            border-radius: var(--radius-lg) !important; background: var(--color-white) !important;
        }
        #szPromoLightbox .sz-promo-lightbox-close {
            position: absolute !important; top: var(--space-3) !important; right: var(--space-3) !important;
            display: inline-flex !important; align-items: center !important; justify-content: center !important;
            width: 44px !important; min-width: 44px !important; max-width: 44px !important;
            height: 44px !important; min-height: 44px !important; max-height: 44px !important;
            margin: 0 !important; padding: 0 !important;
            border: 1px solid var(--color-white) !important; border-radius: var(--radius-full) !important;
            background: var(--color-brand-primary) !important; color: var(--color-text-on-primary) !important;
            font-family: var(--font-family-primary) !important; font-size: 26px !important; font-weight: 400 !important; line-height: 1 !important;
            box-shadow: var(--shadow-md) !important; cursor: pointer !important;
            transition: background-color var(--duration-fast) var(--ease-standard) !important;
        }
        #szPromoLightbox .sz-promo-lightbox-close:hover { background: var(--color-primary-hover) !important; }
        #szPromoLightbox .sz-promo-lightbox-close:focus-visible { outline: var(--focus-ring-inverse) !important; outline-offset: var(--focus-offset) !important; }

        /* ---------- Header shortcode kategori ---------- */
        .sozo-promo-wrapper.sozo-promo-kategori-wrapper {
            max-width: 1200px !important;
            margin: var(--space-7) auto !important;
            padding: 0 20px !important;
            background: transparent !important;
        }
        .sozo-promo-kategori-wrapper .cat-block { margin-bottom: 0 !important; }
        .sozo-promo-wrapper .sz-promo-header {
            display: flex !important; justify-content: space-between !important; align-items: center !important;
            gap: 20px !important; margin-bottom: var(--space-5) !important;
        }
        .sozo-promo-wrapper .sz-promo-text { flex: 1 !important; }
        .sozo-promo-wrapper .sz-promo-title {
            margin: 0 0 var(--space-2) !important;
            font-size: var(--text-h3) !important; font-weight: 700 !important; line-height: var(--leading-h3) !important;
        }
        .sozo-promo-wrapper .sz-promo-subtitle {
            margin: 0 !important;
            font-size: var(--text-body-sm) !important; line-height: var(--leading-body-sm) !important;
            color: var(--color-text-secondary) !important;
        }
        /* Link standalone (components/link.md) */
        .sozo-promo-wrapper .sz-promo-link-desktop {
            display: inline-flex !important; align-items: center !important; gap: var(--space-1) !important;
            color: var(--color-brand-primary) !important; font-size: var(--text-body-sm) !important; font-weight: 600 !important;
            white-space: nowrap !important; text-decoration: none !important; text-underline-offset: 4px !important;
        }
        .sozo-promo-wrapper .sz-promo-link-desktop:hover { color: var(--color-brand-primary) !important; text-decoration: underline !important; }
        .sozo-promo-wrapper .sz-promo-link-desktop:focus-visible { outline: var(--focus-ring) !important; outline-offset: var(--focus-offset) !important; }
        .sozo-promo-wrapper .sz-promo-footer.mobile-only { display: none !important; }
        .sozo-promo-wrapper .sz-promo-btn-mobile { width: 100% !important; min-height: 48px !important; font-size: 14px !important; }

        /* ---------- Cara klaim ---------- */
        .sozo-promo-wrapper .claim { background: var(--color-white) !important; border: 1px solid var(--color-border) !important; border-radius: var(--radius-xl) !important; box-shadow: none !important; }
        .sozo-promo-wrapper .claim-inner { padding: 56px var(--space-8) !important; }
        .sozo-promo-wrapper .claim-grid { display: grid !important; grid-template-columns: repeat(4, 1fr) !important; gap: 28px !important; }
        .sozo-promo-wrapper .claim-num { margin-bottom: var(--space-3) !important; font-size: 40px !important; font-weight: 800 !important; line-height: 1 !important; color: var(--color-brand-primary) !important; }
        .sozo-promo-wrapper .claim-step h3 { margin: 0 0 var(--space-2) !important; font-size: var(--text-h5) !important; font-weight: 600 !important; line-height: var(--leading-h5) !important; }
        .sozo-promo-wrapper .claim-step p { margin: 0 !important; font-size: var(--text-body-sm) !important; line-height: var(--leading-body-sm) !important; color: var(--color-text-secondary) !important; }
        .sozo-promo-wrapper .claim-note {
            margin-top: 36px !important; padding: 18px 0 0 !important;
            background: transparent !important; border: none !important; border-top: 1px dashed var(--color-border) !important;
            border-radius: 0 !important; box-shadow: none !important; display: block !important;
        }
        .sozo-promo-wrapper .claim-note p { margin: 0 !important; font-size: var(--text-caption) !important; font-weight: 500 !important; line-height: var(--leading-body) !important; color: var(--color-text-muted) !important; }
        .sozo-promo-wrapper .claim-note strong { color: var(--color-brand-primary) !important; font-weight: 600 !important; }

        /* ---------- CTA penutup ---------- */
        .sozo-promo-wrapper .final-cta { padding: var(--space-9) 0 !important; text-align: center !important; }
        .sozo-promo-wrapper .final-cta h2 { margin: 0 0 var(--space-3) !important; font-size: var(--text-h3) !important; font-weight: 700 !important; line-height: var(--leading-h3) !important; }
        .sozo-promo-wrapper .final-cta p { margin: 0 0 var(--space-6) !important; font-size: var(--text-body) !important; line-height: var(--leading-body) !important; color: var(--color-text-secondary) !important; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1024px) {
            .sz-promo-card,
            .sz-promo-card.sz-card-banner { flex: 0 0 calc(50% - 10px) !important; }
            .sozo-promo-wrapper .hero-grid,
            .sozo-promo-wrapper .special-inner { grid-template-columns: 1fr !important; }
            .sozo-promo-wrapper .claim-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .sozo-promo-wrapper .claim-inner { padding: 36px 28px !important; }
        }
        @media (max-width: 768px) {
            .sozo-promo-breadcrumb { justify-content: center !important; margin-bottom: var(--space-4) !important; }
            .sozo-promo-breadcrumb ol { justify-content: center !important; }
            .sozo-promo-wrapper .hero-actions { width: 100% !important; gap: var(--space-2) !important; }
            .sozo-promo-wrapper .hero-actions .btn-primary,
            .sozo-promo-wrapper .hero-actions .btn-ghost { flex: 1 1 0 !important; min-width: 0 !important; min-height: 48px !important; padding: 0 var(--space-2) !important; font-size: 13px !important; }
            .sozo-promo-wrapper .hero p { margin-bottom: 22px !important; }
            .sozo-promo-wrapper .special-content { padding: 36px 28px !important; }
            .sozo-promo-wrapper .special-cta-desktop { display: none !important; }
            .sozo-promo-wrapper .special-cta-mobile { display: inline !important; }
            .sozo-promo-wrapper.sozo-promo-kategori-wrapper { padding: 0 var(--space-4) !important; margin: var(--space-5) auto !important; }
            .sozo-promo-wrapper .sz-promo-header { flex-direction: column !important; align-items: flex-start !important; gap: var(--space-3) !important; margin-bottom: 20px !important; }
            .sozo-promo-wrapper .sz-promo-link-desktop,
            button.sz-promo-nav-btn { display: none !important; }
            .sozo-promo-wrapper .mobile-only,
            .sozo-promo-wrapper .sz-promo-footer.mobile-only { display: block !important; }
            .sozo-promo-wrapper .sz-promo-footer { margin-top: 10px !important; text-align: center !important; }
            .sz-promo-grid { gap: var(--space-4) !important; padding-bottom: 10px !important; }
            .sz-promo-card,
            .sz-promo-card.sz-card-banner { flex: 0 0 min(88%, 420px) !important; }
            .sozo-promo-wrapper #all-promos { padding-bottom: var(--space-2) !important; }
            .sozo-promo-wrapper .cat-block { margin-bottom: var(--space-6) !important; }
            .sozo-promo-wrapper .cat-block:last-of-type { margin-bottom: var(--space-2) !important; }
            .sozo-promo-wrapper #claim { padding-top: 20px !important; }
            .sz-promo-lightbox { padding: var(--space-4) !important; }
            #szPromoLightbox .sz-promo-lightbox-dialog img { max-width: calc(100vw - 32px) !important; max-height: calc(100dvh - 32px) !important; }
        }
        @media (max-width: 480px) {
            .sozo-promo-wrapper .claim-grid { grid-template-columns: 1fr !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            .sz-promo-card:hover,
            .sz-promo-image-trigger:hover img,
            .sozo-promo-wrapper .btn-primary:hover,
            .sozo-promo-wrapper .btn-ghost:hover,
            .sozo-promo-wrapper .special-cta:hover,
            .sz-promo-claim-btn:hover { transform: none !important; }
        }
    </style>
    <?php
});

// ============ 7. SLIDER & LIGHTBOX INTERACTIONS ============
add_action('wp_footer', function() {
    ?>
    <div class="sz-promo-lightbox" id="szPromoLightbox" aria-hidden="true">
        <div class="sz-promo-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Detail gambar promo" tabindex="-1">
            <button class="sz-promo-lightbox-close" type="button" aria-label="Tutup detail gambar promo">&times;</button>
            <img src="" alt="">
        </div>
    </div>
    <script id="sozo-promo-inline-js">
    (function() {
        if (window.__sozoPromoJSLoaded) return;
        window.__sozoPromoJSLoaded = true;
        const lightbox = document.getElementById('szPromoLightbox');
        const lightboxImage = lightbox ? lightbox.querySelector('img') : null;
        let lastImageTrigger = null;
        let previousBodyOverflow = '';

        function closePromoLightbox() {
            if (!lightbox || !lightbox.classList.contains('is-open')) return;
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousBodyOverflow;
            if (lightboxImage) {
                lightboxImage.src = '';
                lightboxImage.alt = '';
            }
            if (lastImageTrigger) lastImageTrigger.focus();
        }

        document.addEventListener('click', function(event) {
            const imageTrigger = event.target.closest('.sz-promo-image-trigger');
            if (imageTrigger && lightbox && lightboxImage) {
                lastImageTrigger = imageTrigger;
                previousBodyOverflow = document.body.style.overflow;
                lightboxImage.src = imageTrigger.dataset.imageSrc;
                lightboxImage.alt = imageTrigger.dataset.imageAlt || '';
                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                lightbox.querySelector('.sz-promo-lightbox-close').focus();
                return;
            }

            if (event.target.closest('.sz-promo-lightbox-close') || event.target === lightbox) {
                closePromoLightbox();
                return;
            }

            const navButton = event.target.closest('.sz-promo-nav-btn');
            if (navButton) {
                const grid = navButton.closest('.sz-promo-slider-container')?.querySelector('.sz-promo-grid');
                if (!grid) return;
                const direction = navButton.classList.contains('prev') ? -1 : 1;
                grid.scrollBy({ left: direction * grid.clientWidth * 0.8, behavior: 'smooth' });
                return;
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closePromoLightbox();
        });
    })();
    </script>
    <?php
});

// ============ 8. CSS & JS PROMO CUSTOMER BARU (hanya halaman /promo/) ============
add_action('wp_head', function() {
    if (!is_page('promo') || !sozo_yeg_is_active()) return;
    ?>
    <style id="sozo-yeg-css">
        .yeg {
            --navy: #1A2080;
            --navy-hover: #151A6D;
            --red: #B80F2C;
            --red-light: #DC3A4E;
            --blush: #FCF1F0;
            --blush-border: #F0D5D4;
            --text: #41413E;
            --muted: #6B6B66;
            --border: #E8E3DC;
            --pad: 32px;
            color: var(--text) !important;
            font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            font-size: 15px !important;
            line-height: 1.55 !important;
        }
        .yeg, .yeg *, .yeg *::before, .yeg *::after { box-sizing: border-box !important; }
        :where(.yeg) a { text-decoration: none !important; }
        :where(.yeg) h1, :where(.yeg) h2, :where(.yeg) h3, :where(.yeg) p, :where(.yeg) ul, :where(.yeg) li { margin: 0 !important; padding: 0 !important; }
        :where(.yeg) h1, :where(.yeg) h2, :where(.yeg) h3, :where(.yeg) p { color: inherit !important; font-family: inherit !important; letter-spacing: normal !important; text-transform: none !important; }
        :where(.yeg) ul { list-style: none !important; }
        .yeg-wrap { width: min(100% - (var(--pad) * 2), 1160px) !important; margin-inline: auto !important; }
        .yeg :focus-visible { outline: 2px solid var(--navy) !important; outline-offset: 3px !important; }

        /* ---------- Banner pendek ---------- */
        .yeg-banner {
            position: relative !important; overflow: hidden !important; color: #FFFFFF !important;
            background:
                radial-gradient(38% 85% at 60% 0%, rgba(226, 128, 24, 0.60) 0%, rgba(226, 128, 24, 0) 100%),
                radial-gradient(40% 90% at 0% 100%, rgba(84, 40, 120, 0.75) 0%, rgba(84, 40, 120, 0) 100%),
                radial-gradient(45% 70% at 42% 115%, rgba(236, 104, 130, 0.65) 0%, rgba(236, 104, 130, 0) 100%),
                linear-gradient(90deg, #6B0510 0%, #8A0A16 55%, #A01020 100%) !important;
        }
        .yeg-banner__model {
            position: absolute !important; top: 0 !important; bottom: 0 !important; right: max(0px, calc(50% - 650px)) !important;
            width: 285px !important; overflow: hidden !important;
            -webkit-mask-image: linear-gradient(270deg, transparent 0%, #000 9%) !important;
            mask-image: linear-gradient(270deg, transparent 0%, #000 9%) !important;
        }
        .yeg-banner__model img { position: absolute !important; top: -20px !important; right: 0 !important; display: block !important; width: 490px !important; max-width: none !important; height: auto !important; }
        .yeg-banner__in { position: relative !important; z-index: 1 !important; padding: 22px 0 38px !important; }
        .yeg-crumb { display: flex !important; gap: 8px !important; font-size: 13px !important; }
        .yeg-crumb a { color: rgba(255, 255, 255, 0.86) !important; }
        .yeg-lockup { display: block !important; width: auto !important; max-width: none !important; height: 168px !important; margin: -22px 0 -30px -8px !important; }
        .yeg-banner h1 { max-width: 660px !important; color: #FFFFFF !important; font-size: clamp(30px, 3.4vw, 46px) !important; font-weight: 700 !important; line-height: 1.15 !important; text-wrap: balance !important; }
        .yeg-banner__meta { display: flex !important; flex-wrap: wrap !important; align-items: center !important; gap: 10px 16px !important; margin-top: 18px !important; }
        .yeg-date { padding: 7px 18px !important; border-radius: 999px !important; background: #F9D9DA !important; color: var(--navy) !important; font-size: 14px !important; font-weight: 600 !important; }
        .yeg-new { font-size: 15px !important; font-weight: 500 !important; }

        /* ---------- Tab kategori ---------- */
        .yeg-tabs { position: sticky !important; top: var(--yeg-top, 0px) !important; z-index: 20 !important; background: #FFFFFF !important; border-bottom: 1px solid var(--border) !important; }
        .yeg-tabs__in { display: flex !important; gap: 6px !important; overflow-x: auto !important; padding: 12px 0 !important; scrollbar-width: none !important; }
        .yeg-tabs__in::-webkit-scrollbar { display: none !important; }
        .yeg-tab {
            flex: 0 0 auto !important; min-height: 44px !important; padding: 0 20px !important; border: 1px solid var(--border) !important; border-radius: 999px !important;
            background: #FFFFFF !important; color: var(--text) !important; font: 500 14px/1 "Poppins", sans-serif !important; cursor: pointer !important;
            transition: border-color 180ms ease, background-color 180ms ease !important;
        }
        .yeg-tab:hover, .yeg-tab:focus { background-color: #FFFFFF !important; border-color: var(--navy) !important; color: var(--navy) !important; }
        .yeg-tab[aria-selected="true"] { background: var(--navy) !important; border-color: var(--navy) !important; color: #FFFFFF !important; font-weight: 600 !important; }

        /* ---------- Daftar harga ---------- */
        .yeg-list { padding: 36px 0 56px !important; scroll-margin-top: calc(var(--yeg-top, 0px) + 68px) !important; }
        .yeg-panel[hidden] { display: none !important; }
        .yeg-head { display: flex !important; justify-content: space-between !important; align-items: flex-end !important; gap: 24px !important; margin-bottom: 22px !important; }
        .yeg-head h2 { color: var(--navy) !important; font-size: 28px !important; font-weight: 700 !important; line-height: 1.25 !important; }
        .yeg-head p { max-width: 420px !important; font-size: 14px !important; }
        .yeg-head strong { color: var(--navy) !important; font-weight: 600 !important; }

        .yeg-top { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 16px !important; margin-bottom: 28px !important; }
        .yeg-top li {
            display: flex !important; flex-direction: column !important; padding: 20px 22px 22px !important;
            border: 1px solid var(--blush-border) !important; border-radius: 16px !important; background: var(--blush) !important;
        }
        .yeg-save { align-self: flex-start !important; padding: 4px 12px !important; border-radius: 999px !important; background: var(--red) !important; color: #FFFFFF !important; font-size: 12px !important; font-weight: 600 !important; }
        .yeg-top h3 { margin-top: 12px !important; color: var(--navy) !important; font-size: 18px !important; font-weight: 600 !important; line-height: 1.35 !important; }
        .yeg-top__foot { display: flex !important; justify-content: space-between !important; align-items: flex-end !important; gap: 12px !important; margin-top: auto !important; padding-top: 14px !important; }
        .yeg-top .yeg-price { text-align: left !important; }
        .yeg-top .yeg-now { font-size: 32px !important; }
        .yeg-top .yeg-now small { font-size: 18px !important; }
        .yeg-top .yeg-old { font-size: 14px !important; }

        .yeg-groups { columns: 2 !important; column-gap: 24px !important; }
        .yeg-group { break-inside: avoid !important; margin-bottom: 24px !important; overflow: hidden !important; border: 1px solid var(--blush-border) !important; border-radius: 16px !important; background: #FFFFFF !important; }
        .yeg-group > h3 { padding: 13px 20px !important; background: linear-gradient(90deg, var(--red) 0%, var(--red-light) 100%) !important; color: #FFFFFF !important; font-size: 17px !important; font-weight: 600 !important; line-height: 1.35 !important; }
        .yeg-row { display: grid !important; grid-template-columns: 1fr auto auto !important; align-items: center !important; gap: 14px !important; padding: 12px 16px 12px 20px !important; }
        .yeg-row + .yeg-row { border-top: 1px solid var(--border) !important; }
        .yeg-name { color: var(--navy) !important; font-size: 15px !important; font-weight: 600 !important; line-height: 1.35 !important; }
        .yeg-inc { margin-top: 2px !important; color: var(--muted) !important; font-size: 12.5px !important; line-height: 1.45 !important; }
        .yeg-price { text-align: right !important; white-space: nowrap !important; }
        .yeg-old { display: block !important; color: var(--muted) !important; font-size: 12.5px !important; line-height: 1.3 !important; text-decoration: line-through !important; }
        .yeg-now { display: block !important; color: var(--red) !important; font-size: 20px !important; font-weight: 700 !important; line-height: 1.2 !important; }
        .yeg-now small { font-size: 13px !important; font-weight: 700 !important; }
        .yeg .yeg-claim {
            display: inline-flex !important; align-items: center !important; justify-content: center !important; min-height: 40px !important; padding: 0 18px !important; border-radius: 999px !important;
            background: var(--navy) !important; color: #FFFFFF !important; font-size: 13px !important; font-weight: 600 !important; white-space: nowrap !important; transition: background-color 180ms ease !important;
        }
        .yeg .yeg-claim:hover { background: var(--navy-hover) !important; color: #FFFFFF !important; }
        .yeg-more { display: none !important; }
        .yeg .yeg-foot { margin-top: 12px !important; color: var(--muted) !important; font-size: 13px !important; }

        @media (max-width: 1024px) {
            .yeg-groups { columns: 1 !important; }
            .yeg-banner h1 { max-width: 480px !important; }
        }
        @media (max-width: 768px) {
            .yeg { --pad: 16px; }
            .yeg-banner__model {
                right: 0 !important; bottom: auto !important; width: 170px !important; height: 210px !important;
                -webkit-mask-image: linear-gradient(0deg, transparent 0%, #000 34%) !important;
                mask-image: linear-gradient(0deg, transparent 0%, #000 34%) !important;
            }
            .yeg-banner__model img { top: 0 !important; width: 290px !important; }
            .yeg-banner__in { padding: 16px 0 24px !important; }
            .yeg-lockup { height: 126px !important; margin: 14px 0 6px -6px !important; }
            .yeg-banner h1 { font-size: clamp(26px, 7.4vw, 34px) !important; }
            .yeg-banner__meta { margin-top: 12px !important; gap: 8px 12px !important; }
            .yeg-date { padding: 6px 14px !important; font-size: 13px !important; }
            .yeg-new { font-size: 14px !important; }
            .yeg-tabs__in { width: 100% !important; padding: 8px var(--pad) !important; }
            .yeg-tab { padding: 0 16px !important; }
            .yeg-list { padding: 24px 0 40px !important; }
            .yeg-head { display: block !important; }
            .yeg-head h2 { font-size: 24px !important; }
            .yeg-head p { margin-top: 6px !important; }
            .yeg .yeg-top {
                display: flex !important; gap: 12px !important; overflow-x: auto !important; margin-inline: calc(var(--pad) * -1) !important; padding-inline: var(--pad) !important;
                scroll-snap-type: x proximity !important; scroll-padding-inline: var(--pad) !important; scrollbar-width: none !important;
            }
            .yeg-top::-webkit-scrollbar { display: none !important; }
            .yeg-top li { flex: 0 0 78% !important; padding: 16px 18px 18px !important; scroll-snap-align: start !important; }
            .yeg-group > h3 { padding: 12px 14px !important; font-size: 16px !important; }
            .yeg-row { gap: 10px !important; padding: 11px 12px 11px 14px !important; }
            .yeg-name { font-size: 14px !important; }
            .yeg-row .yeg-now { font-size: 18px !important; }
            .yeg .yeg-row .yeg-claim { padding: 0 14px !important; }
            /* Kelompok panjang dipendekkan di HP */
            .yeg-group:not(.is-open) .yeg-row:nth-of-type(n+7) { display: none !important; }
            .yeg-more { display: block !important; width: 100% !important; min-height: 48px !important; border: 0 !important; border-top: 1px solid var(--border) !important; background: var(--blush) !important; color: var(--navy) !important; font: 600 14px/1 "Poppins", sans-serif !important; cursor: pointer !important; }
            .yeg-group.is-open .yeg-more { display: none !important; }
        }

        /* ---------- Periode promo (diatur JS bagian 8) ---------- */
        .szp-phase { display: none !important; }
        .szp-phase[data-szp-on] { display: block !important; }

        /* ---------- Banner 1.1 New Year Deals ---------- */
        .yeg-banner--p11 {
            color: #1A2080 !important;
            background:
                radial-gradient(30% 80% at 82% 50%, rgba(255, 196, 168, 0.9) 0%, rgba(255, 196, 168, 0) 100%),
                radial-gradient(35% 90% at 0% 100%, rgba(157, 224, 207, 0.55) 0%, rgba(157, 224, 207, 0) 100%),
                linear-gradient(100deg, #FFF3EB 0%, #FFE3D4 50%, #FFCDB6 100%) !important;
        }
        .yeg-banner--p11 .yeg-banner__in { padding: 26px 0 44px !important; min-height: 300px !important; }
        .yeg-banner--p11 .yeg-crumb a { color: rgba(26, 32, 128, 0.72) !important; }
        .yeg-banner--p11 .yeg-lockup {
            position: absolute !important; right: -8px !important; top: 50% !important; transform: translateY(-50%) !important;
            height: 292px !important; width: auto !important; margin: 0 !important;
        }
        .yeg-banner--p11 h1 { max-width: 640px !important; margin-top: 34px !important; color: #1A2080 !important; }
        .yeg-banner--p11 .yeg-date { background: #BDEBDD !important; color: #1A2080 !important; }
        .yeg-banner--p11 .yeg-new { color: #1A2080 !important; font-weight: 600 !important; }

        /* ---------- Banner New Year, New Beauty ---------- */
        .yeg-banner--ny {
            color: #6E1765 !important;
            background: linear-gradient(120deg, #5FB3B5 0%, #9FD0C4 35%, #E9EDC2 70%, #F7F1B5 100%) !important;
        }
        .yeg-banner--ny .yeg-banner__model {
            right: 0 !important; width: min(60%, 880px) !important;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 22%) !important;
            mask-image: linear-gradient(90deg, transparent 0%, #000 22%) !important;
        }
        .yeg-banner--ny .yeg-banner__model img { top: 0 !important; right: 0 !important; width: 100% !important; height: 100% !important; object-fit: cover !important; object-position: right 22% !important; }
        .yeg-banner--ny .yeg-banner__in { padding: 22px 0 40px !important; }
        .yeg-banner--ny .yeg-crumb a { color: rgba(110, 23, 101, 0.75) !important; }
        .yeg-banner--ny .yeg-lockup { height: 132px !important; margin: 8px 0 6px -8px !important; }
        .yeg-banner--ny h1 { max-width: 640px !important; color: #6E1765 !important; }
        .yeg-banner--ny .yeg-date { background: #FFFFFF !important; color: #6E1765 !important; }
        .yeg-banner--ny .yeg-new { color: #6E1765 !important; font-weight: 600 !important; }

        /* ---------- Daftar harga 1.1 (warna poster) ---------- */
        .yeg--p11 { --red: #E44B57; --red-light: #F27A6C; --blush: #FFF4EE; --blush-border: #F9D8C9; }
        .yeg--p11 .yeg-group > h3 { background: linear-gradient(90deg, #9DE0CF 0%, #DDF4EC 100%) !important; color: #1A2080 !important; }

        @media (max-width: 1024px) {
            .yeg-banner--p11 .yeg-lockup { height: 220px !important; right: -16px !important; }
            .yeg-banner--p11 h1, .yeg-banner--ny h1 { max-width: 440px !important; }
        }
        @media (max-width: 768px) {
            .yeg-banner--p11 .yeg-banner__in { min-height: 0 !important; padding: 14px 0 24px !important; }
            .yeg-banner--p11 .yeg-lockup { position: static !important; transform: none !important; height: 150px !important; margin: 6px 0 4px -6px !important; }
            .yeg-banner--p11 h1 { margin-top: 0 !important; }
            .yeg-banner--ny .yeg-banner__model {
                width: 50% !important; height: 100% !important; bottom: 0 !important;
                -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 45%) !important;
                mask-image: linear-gradient(90deg, transparent 0%, #000 45%) !important;
            }
            .yeg-banner--ny .yeg-banner__model img { width: 100% !important; object-position: 86% 16% !important; }
            .yeg-banner--ny .yeg-banner__in { padding: 14px 0 24px !important; }
            .yeg-banner--ny .yeg-lockup { height: 92px !important; margin: 8px 0 4px -4px !important; }
            .yeg-banner--ny h1 { max-width: 60% !important; font-size: clamp(20px, 5.6vw, 28px) !important; }
            .yeg-banner--ny .yeg-banner__meta { max-width: 70% !important; }
        }

        @media (prefers-reduced-motion: reduce) { .yeg * { transition: none !important; } }
    </style>
    <?php
}, 30);

add_action('wp_footer', function() {
    if (!is_page('promo') || !sozo_yeg_is_active()) return;
    ?>
    <script id="sozo-yeg-js">
    (function() {
        // 1) Pilih periode promo yang aktif menurut jam pengunjung (aman dari cache)
        function szpApply() {
            var now = Date.now(), next = Infinity;
            document.querySelectorAll('[data-szp-start]').forEach(function(el) {
                var s = Date.parse(el.getAttribute('data-szp-start')), e = Date.parse(el.getAttribute('data-szp-end'));
                if (now >= s && now <= e) el.setAttribute('data-szp-on', '1'); else el.removeAttribute('data-szp-on');
                if (s > now) next = Math.min(next, s);
                if (e >= now) next = Math.min(next, e + 1000);
            });
            if (next !== Infinity && next - now < 86400000) setTimeout(szpApply, next - now + 500);
        }
        szpApply();

        // 2) Tab kategori per daftar harga
        document.querySelectorAll('.yeg-pl').forEach(function(root) {
            if (root.dataset.init) return;
            root.dataset.init = 'true';
            const tabs = Array.from(root.querySelectorAll('.yeg-tab'));
            const strip = root.querySelector('.yeg-tabs__in');
            if (!tabs.length || !strip) return;

            function select(tab, focus) {
                tabs.forEach(function(item) {
                    const active = item === tab;
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                    item.tabIndex = active ? 0 : -1;
                    document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
                });
                strip.scrollLeft = tab.offsetLeft - (strip.clientWidth - tab.offsetWidth) / 2;
                if (focus) tab.focus({ preventScroll: true });
                // Kalau sudah scroll jauh, kembali ke awal daftar kategori yang baru dibuka
                if (root.getBoundingClientRect().top < 0) document.getElementById(tab.getAttribute('aria-controls')).scrollIntoView();
            }

            root.addEventListener('click', function(event) {
                const tab = event.target.closest('.yeg-tab');
                if (tab) return select(tab);
                const more = event.target.closest('.yeg-more');
                if (more) more.parentNode.classList.add('is-open');
            });
            strip.addEventListener('keydown', function(event) {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                if (!step) return;
                event.preventDefault();
                select(tabs[(tabs.indexOf(document.activeElement) + step + tabs.length) % tabs.length], true);
            });

            // Tab menempel tepat di bawah header Elementor yang sticky
            let lastTop = -1;
            function syncTop() {
                let top = 0;
                document.querySelectorAll('.elementor-location-header, header .elementor-sticky--active, .elementor-location-header .elementor-sticky--active').forEach(function(el) {
                    if (getComputedStyle(el).position === 'fixed') top = Math.max(top, el.getBoundingClientRect().bottom);
                });
                top = Math.round(top);
                if (top !== lastTop) { lastTop = top; root.style.setProperty('--yeg-top', top + 'px'); }
            }
            window.addEventListener('scroll', syncTop, { passive: true });
            window.addEventListener('resize', syncTop);
            syncTop();

            // Link langsung ke kategori, contoh: /promo/#promo-slimming (hanya daftar yang aktif)
            const linked = tabs.find(function(tab) { return '#' + tab.dataset.hash === location.hash; });
            if (linked && root.hasAttribute('data-szp-on')) { select(linked); root.scrollIntoView(); }
        });
    })();
    </script>
    <?php
});
