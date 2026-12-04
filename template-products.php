<?php
    /* Template Name: Products */ 
    get_header(); ?>
    <?php $products = get_field('products');
    if( $products ): ?>
    <div class="product-index">
    <?php foreach( $products as $post ): ?>
        <div class="product-card allcaps">
        <a href="<?php the_permalink();?>" class="tooltip">
            <lazy-img class="imgwrap">
                <?php
                    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                    if ( $thumb ) {
                        echo '<img data-src="'.esc_url($thumb[0]).'" width="'.$thumb[1].'" height="'.$thumb[2].'" alt="'.esc_attr(get_the_title()).'" decoding="async">';
                    }
                ?>
            </lazy-img>
            <h3><?php the_title();?></h3>
        </a>
        </div>          
    <?php endforeach; ?>
    </div>
    <?php wp_reset_postdata();
    endif;?>
<?php get_footer(); ?>