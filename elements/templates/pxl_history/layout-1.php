<?php
if (is_rtl()) {
    $carousel_dir = 'true';
} else {
    $carousel_dir = 'false';
}
$widget->add_render_attribute( 'carousel', [
    'data-arrows' => 'true',
    'data-dots' => false,
    'data-pauseOnHover' => false,
    'data-autoplay' => false,
    'data-autoplaySpeed' => 5000,
    'data-infinite' => true,
    'data-speed' => 500,
    'data-colxs' => 2,
    'data-colsm' => 2,
    'data-colmd' => 2,
    'data-collg' => 2,
    'data-colxl' => 2,
    'data-dir' => $carousel_dir,
    'data-slidesToScroll' => 2,
    'data-vertical'=> 'true'
] );
if(isset($settings['history']) && !empty($settings['history']) && count($settings['history'])): ?>
    <div class="pxl-history pxl-history1">
        <div class="pxl-slick-slider" <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); ?>>
            <?php $i=0; foreach ($settings['history'] as $key => $value):
                $i++; $oddEven =($i % 2) ? 'odd':'even';
                $title = isset($value['title']) ? $value['title'] : '';
                $year = isset($value['year']) ? $value['year'] : '';
                $desc = isset($value['desc']) ? $value['desc'] : '';
                $image = isset($value['image']) ? $value['image'] : '';
                ?>
                <div class="slick-slide">
                    <div class="pxl-item--inner pxl-item--<?php echo ''.$oddEven; ?> <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                        <div class="pxl-item--year pxl-empty"><?php echo pxl_print_html($year); ?></div>
                        <div class="pxl-item--holder pxl-flex">
                            <?php if(!empty($image['id'])) { 
                                $img = pxl_get_image_by_size( array(
                                    'attach_id'  => $image['id'],
                                    'thumb_size' => '354x264',
                                    'class' => 'no-lazyload',
                                ));
                                $thumbnail = $img['thumbnail'];?>
                                <div class="pxl-item--image">
                                    <?php echo wp_kses_post($thumbnail); ?>
                                </div>
                            <?php } ?>
                            <div class="pxl-item--meta">
                                <div class="pxl-meta--inner">
                                    <h5 class="pxl-item--title"><?php echo pxl_print_html($title); ?></h5>
                                    <div class="pxl-item--desc"><?php echo pxl_print_html($desc); ?></div>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
