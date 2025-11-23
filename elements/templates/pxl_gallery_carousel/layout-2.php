<?php
$arrows = $widget->get_setting('arrows', true);  
$pagination = $widget->get_setting('pagination', true);
$pagination_type = $widget->get_setting('pagination_type', 'fraction');
$pause_on_hover = $widget->get_setting('pause_on_hover', false);
$autoplay = $widget->get_setting('autoplay', false);
$autoplay_speed = $widget->get_setting('autoplay_speed', 5000);
$infinite = $widget->get_setting('infinite', false);  
$speed = $widget->get_setting('speed', 500);
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => 1, 
    'slide_mode'                    => 'creative', 
    'slides_to_show'                => 1, 
    'slides_to_show_xxl'            => 1, 
    'slides_to_show_lg'             => 1, 
    'slides_to_show_md'             => 1, 
    'slides_to_show_sm'             => 1, 
    'slides_to_show_xs'             => 1, 
    'slides_to_scroll'              => 1,
    'arrow'                         => (bool)$arrows,
    'pagination'                    => (bool)$pagination,
    'pagination_type'               => $pagination_type,
    'autoplay'                      => (bool)$autoplay,
    'pause_on_hover'                => (bool)$pause_on_hover,
    'pause_on_interaction'          => true,
    'delay'                         => (int)$autoplay_speed,
    'loop'                          => (bool)$infinite,
    'speed'                         => (int)$speed,
    'creative-effect'               => 'effect2'
];
$widget->add_render_attribute( 'carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
$pxl_g_id = uniqid();
if(isset($settings['gallery']) && !empty($settings['gallery']) && count($settings['gallery'])): ?>
    <div id="pxl-gallery-<?php echo esc_attr($pxl_g_id); ?>" class="pxl-swiper-slider pxl-gallery-carousel pxl-gallery-carousel2">
        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); 
                $image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['gallery'] as $key => $value):
                        $img = isset($value['img']) ? $value['img'] : ''; 
                        if(!empty($img['id'])) { 
                            $img_thumb = pxl_get_image_by_size( array(
                                'attach_id'  => $img['id'],
                                'thumb_size' => $image_size,
                                'class' => 'no-lazyload',
                            ));
                            $thumbnail = $img_thumb['thumbnail'];
                            $thumbnail_url = $img_thumb['url']; ?>
                            <div class="pxl-swiper-slide">
                                <div class="pxl-item--inner <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                    <div class="pxl-item--img bg-image" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);"></div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if($arrows !== false && $pagination !== false): ?>
                <div class="pxl-swiper-footer">
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-prev"><i class="flaticon-right-up"></i></div>
                    <div class="pxl-swiper-dots"></div>
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-next"><i class="flaticon-right-up"></i></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
