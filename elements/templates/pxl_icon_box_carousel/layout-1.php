<?php
$col_xs = $widget->get_setting('col_xs', '');
$col_sm = $widget->get_setting('col_sm', '');
$col_md = $widget->get_setting('col_md', '');
$col_lg = $widget->get_setting('col_lg', '');
$col_xl = $widget->get_setting('col_xl', '');
$col_xxl = $widget->get_setting('col_xxl', '');
if($col_xxl == 'inherit') {
    $col_xxl = $col_xl;
}
$slides_to_scroll = $widget->get_setting('slides_to_scroll');
$arrows = $widget->get_setting('arrows', false);  
$infinite = $widget->get_setting('infinite', false);
$pagination = $widget->get_setting('pagination', false);
$pagination_type = $widget->get_setting('pagination_type','bullets');
$pause_on_hover = $widget->get_setting('pause_on_hover', false);
$autoplay = $widget->get_setting('autoplay', false);
$autoplay_speed = $widget->get_setting('autoplay_speed', '5000');
$speed = $widget->get_setting('speed', '500');
$drap = $widget->get_setting('drap', false);  
$opts = [
    'slide_direction'               => 'horizontal',
    'slide_percolumn'               => 1, 
    'slide_mode'                    => 'slide', 
    'slides_to_show'                => (int)$col_xl,
    'slides_to_show_xxl'            => (int)$col_xxl, 
    'slides_to_show_lg'             => (int)$col_lg, 
    'slides_to_show_md'             => (int)$col_md, 
    'slides_to_show_sm'             => (int)$col_sm, 
    'slides_to_show_xs'             => (int)$col_xs, 
    'slides_to_scroll'              => (int)$slides_to_scroll,
    'arrow'                         => (bool)$arrows,
    'pagination'                    => (bool)$pagination,
    'pagination_type'               => $pagination_type,
    'autoplay'                      => (bool)$autoplay,
    'pause_on_hover'                => (bool)$pause_on_hover,
    'pause_on_interaction'          => true,
    'delay'                         => (int)$autoplay_speed,
    'loop'                          => (bool)$infinite,
    'speed'                         => (int)$speed
];
$widget->add_render_attribute( 'carousel', [
    'class'         => 'pxl-swiper-container',
    'dir'           => is_rtl() ? 'rtl' : 'ltr',
    'data-settings' => wp_json_encode($opts)
]);
$is_new = \Elementor\Icons_Manager::is_migration_allowed();
if(isset($settings['icon_box']) && !empty($settings['icon_box']) && count($settings['icon_box'])): ?>
    <div class="pxl-swiper-slider pxl-iconbox-carousel pxl-iconbox-carousel1 pxl-swiper-boxshadow" <?php if($drap !== false) : ?>data-cursor-drap="<?php echo esc_html__('DRAG', 'berich'); ?>"<?php endif; ?>>
        <div class="pxl-carousel-inner">

            <div <?php pxl_print_html($widget->get_render_attribute_string( 'carousel' )); ?>>
                <div class="pxl-swiper-wrapper">
                    <?php foreach ($settings['icon_box'] as $key => $value):
                        $pxl_icon = isset($value['pxl_icon']) ? $value['pxl_icon'] : '';
                        $title = isset($value['title']) ? $value['title'] : '';
                        $desc = isset($value['desc']) ? $value['desc'] : '';
                        $icon_type = isset($value['icon_type']) ? $value['icon_type'] : '';
                        $pxl_icon = isset($value['pxl_icon']) ? $value['pxl_icon'] : '';
                        $icon_image = isset($value['icon_image']) ? $value['icon_image'] : '';
                        $btn_text = isset($value['btn_text']) ? $value['btn_text'] : '';  ?>
                        <div class="pxl-swiper-slide">
                            <div class="pxl-item--inner elementor-repeater-item-<?php echo esc_attr($value['_id']); ?> <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                                <div class="pxl-item--holder">
                                    <?php if ( $icon_type == 'icon' && !empty($pxl_icon['value']) ) : ?>
                                        <div class="pxl-item--icon">
                                            <?php \Elementor\Icons_Manager::render_icon( $pxl_icon, [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ( $icon_type == 'image' && !empty($icon_image['id']) ) : ?>
                                        <div class="pxl-item--icon">
                                            <?php $img_icon  = pxl_get_image_by_size( array(
                                                    'attach_id'  => $icon_image['id'],
                                                    'thumb_size' => 'full',
                                                ) );
                                                $thumbnail_icon    = $img_icon['thumbnail'];
                                            echo pxl_print_html($thumbnail_icon); ?>
                                        </div>
                                    <?php endif; ?>
                                    <h3 class="pxl-item--title el-empty"><?php echo pxl_print_html($title); ?></h3>
                                    <div class="pxl-item--desc el-empty"><?php echo pxl_print_html($desc); ?></div>
                                </div>
                                <?php if ( ! empty( $btn_text ) ) {
                                $link_key = $widget->get_repeater_setting_key( 'btn_link', 'value', $key );
                                if ( ! empty( $value['btn_link']['url'] ) ) {
                                    $widget->add_render_attribute( $link_key, 'href', $value['btn_link']['url'] );

                                    if ( $value['btn_link']['is_external'] ) {
                                        $widget->add_render_attribute( $link_key, 'target', '_blank' );
                                    }

                                    if ( $value['btn_link']['nofollow'] ) {
                                        $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                                    }
                                }
                                $link_attributes = $widget->get_render_attribute_string( $link_key ); ?>
                                    <div class="pxl-item--link">
                                        <a <?php echo implode( ' ', [ $link_attributes ] ); ?>><span><?php echo esc_attr($btn_text); ?></span><i class="flaticon-right-arrows pxl-ml-12 rtl-icon"></i></a>
                                    </div>
                                <?php } ?>
                           </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
        
        <?php if($pagination !== false): ?>
            <div class="pxl-swiper-dots style-1"></div>
        <?php endif; ?>

        <?php if($arrows !== false): ?>
            <div class="pxl-swiper-arrow-wrap style-5">
                <div class="pxl-swiper-arrow pxl-swiper-arrow-prev"><i class="flaticon-right-arrows pxl-reverse-ltr rtl-icon"></i></div>
                <div class="pxl-swiper-arrow pxl-swiper-arrow-next"><i class="flaticon-right-arrows rtl-icon"></i></div>
            </div>
        <?php endif; ?>
        
    </div>
<?php endif; ?>
