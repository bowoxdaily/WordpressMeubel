<?php
/*
Template Name: Katalog Mebel
*/
get_header(); ?>

<main class="site-main">
    <div class="page-header" style="background-color: var(--primary-color); padding: 80px 0; text-align: center; color: var(--white);">
        <div class="container">
            <h1 style="color: var(--white); font-size: 3rem; margin-bottom: 10px;"><?php the_title(); ?></h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">Temukan berbagai koleksi terbaik kami untuk setiap sudut hunian Anda.</p>
        </div>
    </div>

    <section class="collection-section" style="padding-top: 60px;">
        <div class="container">
            
            <!-- Category Filter (Static for visuals) -->
            <div class="catalog-filters" style="display: flex; justify-content: center; gap: 15px; margin-bottom: 50px; flex-wrap: wrap;">
                <a href="#" class="btn btn-primary btn-sm">Semua</a>
                <a href="#" class="btn btn-outline btn-sm" style="color: var(--text-main); border-color: var(--border-color);">Ruang Tamu</a>
                <a href="#" class="btn btn-outline btn-sm" style="color: var(--text-main); border-color: var(--border-color);">Kamar Tidur</a>
                <a href="#" class="btn btn-outline btn-sm" style="color: var(--text-main); border-color: var(--border-color);">Ruang Makan</a>
                <a href="#" class="btn btn-outline btn-sm" style="color: var(--text-main); border-color: var(--border-color);">Aksesoris</a>
            </div>

            <div class="product-grid">
                <?php
                // Query Custom Post Type 'meubeul_product'
                $args = array(
                    'post_type'      => 'meubeul_product',
                    'posts_per_page' => -1, // Tampilkan semua di halaman katalog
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
                                <a href="https://wa.me/<?php echo esc_attr($wa_number); ?>?text=Halo,%20saya%20tertarik%20dengan%20<?php echo urlencode($title); ?>" target="_blank" class="btn btn-outline btn-sm" style="margin-top: 15px; width: 100%; border-color: var(--primary-color); color: var(--primary-color);">Pesan via WhatsApp</a>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p style="text-align:center; grid-column: 1/-1; color: var(--text-muted); font-size: 1.1rem; padding: 40px;">Belum ada produk yang ditambahkan ke katalog. Tambahkan produk melalui menu "Katalog Produk" di Dashboard.</p>';
                }
                ?>
            </div>
            
            <?php
            // Menampilkan konten dari editor jika ada
            if (trim(strip_tags(get_the_content())) != '') {
                echo '<div style="margin-top: 60px;">';
                the_content();
                echo '</div>';
            }
            ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
