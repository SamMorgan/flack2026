<?php get_header(); ?>
 
    <?php if (have_posts()) : while (have_posts()) : the_post();?>
        <div>
            <?php if( have_rows('featured_projects') ):?>
                <div class="home-slider-wrap">
                <home-slider class="swiper">
                    <div class="swiper-wrapper">
                        <?php $slide_index = 0; while( have_rows('featured_projects') ) : the_row();
                            $project = get_sub_field('project');
                            $image = get_sub_field('image');
                            $src = ! empty($image['sizes']['2048x2048']) ? $image['sizes']['2048x2048'] : $image['url'];
                            $img_attr = $slide_index === 0
                                ? 'src="' . esc_url($src) . '"'
                                : 'data-src="' . esc_url($src) . '"';
                            $slide_index++; ?>
                            <div class="swiper-slide">
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                                <div class="imgwrap" style="aspect-ratio:<?php echo $image['width'].'/'.$image['height'];?>">
                                    <img <?php echo $img_attr; ?> alt="<?php echo esc_attr($image['alt']); ?>" decoding="async">
                                    <a href="<?php echo get_permalink($project->ID);?>" class="med-text">
                                        <h2><?php echo $project->post_title;?></h2>
                                    </a>
                                </div>    
                            </div>
                        <?php endwhile;?>
                    </div>
                    <div class="swiper-pagination"></div>
                </home-slider>
                </div>
            <?php endif;?>

            <home-marquee>
                <div class="mono">
                    <?php the_field('acknowledgement');?>
                </div>
            </home-marquee>
        </div>
    <?php endwhile; endif; ?>
        
<?php get_footer(); ?>