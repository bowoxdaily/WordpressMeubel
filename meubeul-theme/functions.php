<?php
function meubeul_enqueue_styles() {
    wp_enqueue_style('meubeul-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:wght@400;600;700&display=swap', false);
    
    // Add filemtime to automatically bust cache when style.css changes
    $theme_version = filemtime(get_stylesheet_directory() . '/style.css');
    wp_enqueue_style('meubeul-style', get_stylesheet_uri(), array(), $theme_version);
}
add_action('wp_enqueue_scripts', 'meubeul_enqueue_styles');

function meubeul_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'meubeul')
    ));
}
add_action('after_setup_theme', 'meubeul_theme_setup');

// Customizer Settings
function meubeul_customize_register( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'hero_section' , array(
        'title'      => __( 'Pengaturan Hero (Banner)', 'meubeul' ),
        'priority'   => 30,
    ));
    
    // Hero Title
    $wp_customize->add_setting( 'hero_title' , array(
        'default'   => 'Harmoni dalam<br>Setiap Ruangan',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control( 'hero_title', array(
        'label'    => __( 'Judul Banner', 'meubeul' ),
        'section'  => 'hero_section',
        'type'     => 'textarea',
    ));

    // Hero Subtitle
    $wp_customize->add_setting( 'hero_subtitle' , array(
        'default'   => 'Koleksi Eksklusif',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control( 'hero_subtitle', array(
        'label'    => __( 'Sub Judul Banner', 'meubeul' ),
        'section'  => 'hero_section',
        'type'     => 'text',
    ));

    // Hero Background
    $wp_customize->add_setting( 'hero_bg' , array(
        'default'   => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1770&q=80',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_bg', array(
        'label'    => __( 'Gambar Latar Banner', 'meubeul' ),
        'section'  => 'hero_section',
    )));

    // CTA WhatsApp Number
    $wp_customize->add_section( 'contact_section' , array(
        'title'      => __( 'Pengaturan Kontak & WA', 'meubeul' ),
        'priority'   => 40,
    ));
    $wp_customize->add_setting( 'whatsapp_number' , array(
        'default'   => '6281234567890',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control( 'whatsapp_number', array(
        'label'    => __( 'Nomor WhatsApp (Cth: 62812...)', 'meubeul' ),
        'section'  => 'contact_section',
        'type'     => 'text',
    ));

    // Layanan Section
    $wp_customize->add_section( 'services_section' , array(
        'title'      => __( 'Pengaturan Layanan Kami', 'meubeul' ),
        'priority'   => 35,
    ));

    for ( $i = 1; $i <= 3; $i++ ) {
        // Service Title
        $wp_customize->add_setting( 'service_title_'.$i , array(
            'default'   => 'Layanan ' . $i,
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( 'service_title_'.$i, array(
            'label'    => __( 'Judul Layanan ' . $i, 'meubeul' ),
            'section'  => 'services_section',
            'type'     => 'text',
        ));

        // Service Desc
        $wp_customize->add_setting( 'service_desc_'.$i , array(
            'default'   => 'Deskripsi layanan ' . $i . ' Anda...',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( 'service_desc_'.$i, array(
            'label'    => __( 'Deskripsi Layanan ' . $i, 'meubeul' ),
            'section'  => 'services_section',
            'type'     => 'textarea',
        ));

        // Service Image
        $wp_customize->add_setting( 'service_img_'.$i , array(
            'default'   => '',
            'transport' => 'refresh',
        ));
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'service_img_'.$i, array(
            'label'    => __( 'Gambar Layanan ' . $i, 'meubeul' ),
            'section'  => 'services_section',
        )));
    }
}
add_action( 'customize_register', 'meubeul_customize_register' );

// ==========================================
// CUSTOM POST TYPE: PRODUK KATALOG
// ==========================================
function meubeul_register_cpt_product() {
    $labels = array(
        'name'                  => _x( 'Produk', 'Post Type General Name', 'meubeul' ),
        'singular_name'         => _x( 'Produk', 'Post Type Singular Name', 'meubeul' ),
        'menu_name'             => __( 'Katalog Produk', 'meubeul' ),
        'all_items'             => __( 'Semua Produk', 'meubeul' ),
        'add_new_item'          => __( 'Tambah Produk Baru', 'meubeul' ),
        'add_new'               => __( 'Tambah Baru', 'meubeul' ),
        'edit_item'             => __( 'Edit Produk', 'meubeul' ),
        'update_item'           => __( 'Update Produk', 'meubeul' ),
    );
    $args = array(
        'label'                 => __( 'Produk', 'meubeul' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail' ),
        'public'                => true,
        'has_archive'           => true,
        'menu_icon'             => 'dashicons-cart',
    );
    register_post_type( 'meubeul_product', $args );

    // Register Taxonomy (Categories)
    register_taxonomy(
        'meubeul_category',
        'meubeul_product',
        array(
            'label' => __( 'Kategori Produk' ),
            'rewrite' => array( 'slug' => 'kategori-produk' ),
            'hierarchical' => true,
        )
    );
}
add_action( 'init', 'meubeul_register_cpt_product', 0 );

// Meta Box for Price and Badge
function meubeul_add_product_metabox() {
    add_meta_box( 'meubeul_product_meta', 'Detail Produk', 'meubeul_product_meta_callback', 'meubeul_product', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'meubeul_add_product_metabox' );

function meubeul_product_meta_callback( $post ) {
    wp_nonce_field( 'meubeul_save_product_meta', 'meubeul_product_meta_nonce' );
    $price = get_post_meta( $post->ID, '_meubeul_price', true );
    $badge = get_post_meta( $post->ID, '_meubeul_badge', true );
    echo '<p><label for="meubeul_price">Harga (misal: Rp 4.500.000):</label><br>';
    echo '<input type="text" id="meubeul_price" name="meubeul_price" value="' . esc_attr( $price ) . '" style="width:100%; padding:5px;"></p>';
    echo '<p><label for="meubeul_badge">Badge (misal: Baru, Laris, Diskon):</label><br>';
    echo '<input type="text" id="meubeul_badge" name="meubeul_badge" value="' . esc_attr( $badge ) . '" style="width:100%; padding:5px;"></p>';
}

function meubeul_save_product_meta( $post_id ) {
    if ( ! isset( $_POST['meubeul_product_meta_nonce'] ) || ! wp_verify_nonce( $_POST['meubeul_product_meta_nonce'], 'meubeul_save_product_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( isset( $_POST['meubeul_price'] ) ) {
        update_post_meta( $post_id, '_meubeul_price', sanitize_text_field( $_POST['meubeul_price'] ) );
    }
    if ( isset( $_POST['meubeul_badge'] ) ) {
        update_post_meta( $post_id, '_meubeul_badge', sanitize_text_field( $_POST['meubeul_badge'] ) );
    }
}
add_action( 'save_post', 'meubeul_save_product_meta' );

?>
