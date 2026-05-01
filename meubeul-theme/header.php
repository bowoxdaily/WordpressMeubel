<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
                <?php endif; ?>
            </div>
            <nav class="main-nav">
                <?php 
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'items_wrap' => '<ul>%3$s</ul>'
                    )); 
                } else {
                ?>
                    <ul>
                        <li><a href="#layanan">Layanan</a></li>
                        <li><a href="#koleksi">Koleksi</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                <?php } ?>
            </nav>
            <a href="#koleksi" class="btn btn-primary btn-sm">Belanja Sekarang</a>
        </div>
    </header>
