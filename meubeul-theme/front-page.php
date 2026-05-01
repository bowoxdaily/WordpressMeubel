<?php get_header(); ?>

<?php
// Cek apakah halaman ini adalah "Static Page" dan memiliki konten khusus (Elementor / Gutenberg)
$is_elementor = class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID());
$has_content = trim(strip_tags(get_the_content())) != '';

if ( is_page() && ($is_elementor || $has_content) ) :
    echo '<main class="site-main">';
    while ( have_posts() ) : the_post();
        the_content();
    endwhile;
    echo '</main>';
else : 

    // Mengambil pengaturan dari Customizer (atau gunakan nilai default)
    $hero_title = get_theme_mod('hero_title', 'Harmoni dalam<br>Setiap Ruangan');
    $hero_subtitle = get_theme_mod('hero_subtitle', 'Koleksi Eksklusif');
    $hero_bg = get_theme_mod('hero_bg', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1770&q=80');
    $whatsapp_number = get_theme_mod('whatsapp_number', '6281234567890');
?>

<main id="beranda">
    <!-- Hero Section -->
    <section class="hero-section" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <span class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></span>
            <h1 class="hero-title"><?php echo wp_kses_post($hero_title); ?></h1>
            <p class="hero-desc">Temukan mahakarya desain interior yang memadukan keindahan, fungsi, dan kenyamanan sempurna untuk hunian Anda.</p>
            <div class="hero-actions">
                <a href="#koleksi" class="btn btn-primary">Lihat Koleksi</a>
                <a href="#tentang" class="btn btn-outline">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section container">
        <div class="feature-item">
            <div class="feature-icon">✨</div>
            <h3>Kualitas Premium</h3>
            <p>Dibuat dengan bahan pilihan terbaik dan pengerjaan yang detail.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🛡️</div>
            <h3>Garansi 5 Tahun</h3>
            <p>Jaminan kualitas dan ketahanan untuk ketenangan Anda.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🚚</div>
            <h3>Pengiriman Gratis</h3>
            <p>Layanan antar dan perakitan gratis untuk wilayah tertentu.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" style="padding: 60px 0; background-color: var(--white);" id="layanan">
        <div class="container">
            <div class="section-header">
                <h2>Layanan Kami</h2>
                <p>Solusi lengkap untuk kebutuhan interior dan eksterior rumah Anda</p>
            </div>
            
            <div class="product-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                <?php for ( $i = 1; $i <= 3; $i++ ) : 
                    $default_titles = ['Pembuatan Meubeul', 'Pembuatan Kusen & Pintu', 'Layanan Reparasi Custom'];
                    $default_descs = [
                        'Kami melayani pembuatan mebel custom mulai dari sofa, meja makan, lemari, hingga kitchen set.',
                        'Melayani pesanan kusen, pintu, dan jendela dari kayu jati, mahoni, dan jenis kayu berkualitas lainnya.',
                        'Kami menyediakan layanan reparasi mebel lama Anda agar kembali terlihat memukau seperti baru.'
                    ];
                    $default_imgs = [
                        'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1581858326451-9310a012a61e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                    ];

                    $s_title = get_theme_mod('service_title_'.$i, $default_titles[$i-1]);
                    $s_desc  = get_theme_mod('service_desc_'.$i, $default_descs[$i-1]);
                    $s_img   = get_theme_mod('service_img_'.$i, $default_imgs[$i-1]);
                    if(empty($s_img)) $s_img = $default_imgs[$i-1];
                ?>
                <div class="product-card" style="box-shadow: none; border: 1px solid var(--border-color);">
                    <div class="product-img" style="height: 250px;">
                        <img src="<?php echo esc_url($s_img); ?>" alt="<?php echo esc_attr($s_title); ?>">
                    </div>
                    <div class="product-info" style="text-align: left; padding: 24px;">
                        <h3 style="margin-bottom: 12px; font-size: 1.4rem;"><?php echo esc_html($s_title); ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px;"><?php echo esc_html($s_desc); ?></p>
                        <a href="https://wa.me/<?php echo esc_attr($whatsapp_number); ?>?text=Halo,%20saya%20ingin%20konsultasi%20<?php echo urlencode($s_title); ?>" target="_blank" class="btn btn-outline btn-sm" style="color: var(--primary-color); border-color: var(--primary-color);">Konsultasi</a>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Collection Section -->
    <section class="collection-section" id="koleksi">
        <div class="container">
            <div class="section-header">
                <h2>Koleksi Terpopuler</h2>
                <p>Pilihan favorit pelanggan untuk mempercantik rumah</p>
            </div>
            
            <div class="product-grid">
                <?php
                // Query Custom Post Type 'meubeul_product'
                $args = array(
                    'post_type'      => 'meubeul_product',
                    'posts_per_page' => 3, // Hanya tampilkan 3 produk terbaru di beranda
                    'post_status'    => 'publish',
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        $price = get_post_meta(get_the_ID(), '_meubeul_price', true);
                        $badge = get_post_meta(get_the_ID(), '_meubeul_badge', true);
                        // Gunakan gambar default jika tidak ada thumbnail
                        $img_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                        $title = get_the_title();
                        $wa_number = get_theme_mod('whatsapp_number', '6281234567890');
                        ?>
                        <div class="product-card">
                            <div class="product-img">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                                <?php if($badge): ?>
                                    <div class="product-badge"><?php echo esc_html($badge); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h3><?php echo esc_html($title); ?></h3>
                                <?php if($price): ?>
                                    <p class="price"><?php echo esc_html($price); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p style="text-align:center; grid-column: 1/-1; color: var(--text-muted);">Belum ada produk unggulan. Tambahkan produk melalui menu "Katalog Produk".</p>';
                }
                ?>
            </div>
            
            <div class="text-center" style="margin-top: 40px;">
                <a href="#" class="btn btn-outline" style="color: var(--primary-color); border-color: var(--primary-color);">Lihat Semua Katalog</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="tentang">
        <div class="container about-grid">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1618220179428-22790b46a0eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Tentang Toko Mebel">
            </div>
            <div class="about-content">
                <span class="subtitle">Kisah Kami</span>
                <h2>Seni Mengukir Kenyamanan Sejak 1998</h2>
                <p>Kami bermula dari bengkel kecil yang didorong oleh passion terhadap keindahan kayu. Kini, kami telah bertransformasi menjadi penyedia mebel terkemuka yang tak hanya menjual produk, melainkan menghadirkan jiwa ke dalam setiap ruangan.</p>
                <p>Setiap potongan mebel kami dikurasi dengan standar estetika tertinggi, dipadukan dengan teknik perajin tradisional dan inovasi modern untuk menghasilkan karya seni yang dapat Anda gunakan setiap hari.</p>
                <ul class="about-list">
                    <li>✓ Desain Timeless & Elegan</li>
                    <li>✓ Material Berkelanjutan (Eco-friendly)</li>
                    <li>✓ Kustomisasi Sesuai Ruang Anda</li>
                </ul>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Wujudkan Ruang Impian Anda Hari Ini</h2>
            <p>Konsultasikan kebutuhan interior Anda dengan tim ahli kami dan dapatkan penawaran khusus.</p>
            <a href="https://wa.me/<?php echo esc_attr($whatsapp_number); ?>" target="_blank" class="btn btn-primary" style="background-color: var(--white); color: var(--primary-color); border: none;">Hubungi Kami via WhatsApp</a>
        </div>
    </section>
</main>

<?php endif; ?>

<?php get_footer(); ?>
