<?php get_header(); ?>
<main class="site-main container" style="padding-top: 40px; padding-bottom: 40px;">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
    endif;
    ?>
</main>
<?php get_footer(); ?>
