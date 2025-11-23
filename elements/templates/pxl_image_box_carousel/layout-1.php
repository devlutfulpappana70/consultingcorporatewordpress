<?php
$arrows = $widget->get_setting('arrows', false);  
$pagination = $widget->get_setting('pagination', false);
$pagination_type = $widget->get_setting('pagination_type', 'bullets');
$pause_on_hover = $widget->get_setting('pause_on_hover', false);
$autoplay = $widget->get_setting('autoplay', false);
$autoplay_speed = $widget->get_setting('autoplay_speed', 5000);
$infinite = $widget->get_setting('infinite', false);  
$speed = $widget->get_setting('speed', 500);
$drap = $widget->get_setting('drap', false);  
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => 1, 
    'slide_mode'                    => 'fade', 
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
];
$widget->add_render_attribute( 'carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]); 

if ( ! empty( $settings['wg_btn_link']['url'] ) ) {
    $widget->add_render_attribute( 'button', 'href', $settings['wg_btn_link']['url'] );

    if ( $settings['wg_btn_link']['is_external'] ) {
        $widget->add_render_attribute( 'button', 'target', '_blank' );
    }

    if ( $settings['wg_btn_link']['nofollow'] ) {
        $widget->add_render_attribute( 'button', 'rel', 'nofollow' );
    }
} ?>
<?php if(isset($settings['image_box']) && !empty($settings['image_box']) && count($settings['image_box'])): 
    $image_size = !empty($settings['img_size']) ? $settings['img_size'] : 'full'; ?>
    <div class="pxl-swiper-slider pxl-image-box pxl-image-box-carousel1 pxl-swiper-boxshadow <?php echo esc_attr($settings['l_style']); ?>" <?php if($drap !== false) : ?>data-cursor-drap="<?php echo esc_html__('DRAG', 'berich'); ?>"<?php endif; ?>>
        <div class="pxl-carousel-inner">
            <div <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['image_box'] as $key => $value):
                        $title = isset($value['title']) ? $value['title'] : '';
                        $sub_title = isset($value['sub_title']) ? $value['sub_title'] : '';
                        $desc = isset($value['desc']) ? $value['desc'] : '';
                        $image = isset($value['image']) ? $value['image'] : '';
                        
                        $btn_text1 = isset($value['btn_text1']) ? $value['btn_text1'] : '';
                        $btn_link1 = isset($value['btn_link1']) ? $value['btn_link1'] : '';
                        $link_key = $widget->get_repeater_setting_key( 'btn_link1', 'value', $key );
                        if ( ! empty( $value['btn_link1']['url'] ) ) {
                            $widget->add_render_attribute( $link_key, 'href', $value['btn_link1']['url'] );

                            if ( $value['btn_link1']['is_external'] ) {
                                $widget->add_render_attribute( $link_key, 'target', '_blank' );
                            }

                            if ( $value['btn_link1']['nofollow'] ) {
                                $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                            }
                        }
                        $link_attributes = $widget->get_render_attribute_string( $link_key );

                        $btn_text2 = isset($value['btn_text2']) ? $value['btn_text2'] : '';
                        $btn_link2 = isset($value['btn_link2']) ? $value['btn_link2'] : '';
                        $link_key2 = $widget->get_repeater_setting_key( 'btn_link2', 'value', $key );
                        if ( ! empty( $value['btn_link2']['url'] ) ) {
                            $widget->add_render_attribute( $link_key2, 'href', $value['btn_link2']['url'] );

                            if ( $value['btn_link2']['is_external'] ) {
                                $widget->add_render_attribute( $link_key2, 'target', '_blank' );
                            }

                            if ( $value['btn_link2']['nofollow'] ) {
                                $widget->add_render_attribute( $link_key2, 'rel', 'nofollow' );
                            }
                        }
                        $link_attributes2 = $widget->get_render_attribute_string( $link_key2 ); ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner pxl-flex <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <?php if(!empty($image['id'])) { 
                                    $img = pxl_get_image_by_size( array(
                                        'attach_id'  => $image['id'],
                                        'thumb_size' => $image_size,
                                        'class' => 'no-lazyload',
                                    ));
                                    $thumbnail_url = $img['url']; ?>
                                    <div class="pxl-item--left">
                                        <div class="pxl-item--image bg-image" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>);"></div>
                                    </div>
                                <?php } ?>

                                <div class="pxl-item--content">
                                    <h3 class="pxl-item--title <?php echo esc_attr($settings['pxl_animate_title']); ?>">
                                        <?php if($settings['title_style'] == 'style-shape') : ?>
                                            <span class="pxl-heading--shape pxl-mr-16"></span>
                                        <?php endif; ?>
                                        <?php if($settings['title_style'] == 'style-shape2') : ?>
                                            <span class="pxl-heading--shape2 pxl-mr-23"></span>
                                        <?php endif; ?>
                                        <span class="pxl-heading--text"><?php echo pxl_print_html($title); ?></span>
                                    </h3>
                                    <?php if(!empty($sub_title)) : ?>
                                        <div class="pxl-item--subtitle"><?php echo pxl_print_html($sub_title); ?></div>
                                    <?php endif; ?>
                                    <div class="pxl-item--description"><?php echo pxl_print_html($desc); ?></div>
                                    <div class="pxl-item--buttons pxl-flex">
                                        <?php if(!empty($btn_text1)) : ?>
                                            <a class="pxl-item--buton btn-text-more1" <?php echo implode( ' ', [ $link_attributes ] ); ?>>
                                                <span class="pxl-item--text"><?php echo esc_attr($btn_text1); ?></span>
                                                <i class="caseicon-long-arrow-right-three pxl-ml-10"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if(!empty($btn_text2)) : ?>
                                            <a class="pxl-item--buton btn-text-more2" <?php echo implode( ' ', [ $link_attributes2 ] ); ?>>
                                                <span class="pxl-item--text"><?php echo esc_attr($btn_text2); ?></span>
                                                <i class="caseicon-long-arrow-right-three pxl-ml-10"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                           </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php if($pagination !== false): ?>
                <div class="pxl-swiper-dots style-1"></div>
            <?php endif; ?>

            <?php if($arrows !== false): ?>
                <div class="pxl-swiper-arrow-wrap style-2 pxl-hover-wrap">
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-prev pxl-active pxl-hover-item"><i class="caseicon-long-arrow-right-three rtl-icon"></i></div>
                    <div class="pxl-swiper-arrow pxl-swiper-arrow-next pxl-hover-item"><i class="caseicon-long-arrow-right-three rtl-icon"></i></div>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
<?php endif; ?>
